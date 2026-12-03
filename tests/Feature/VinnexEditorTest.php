<?php

namespace Tests\Feature;

use App\Support\VinnexEditor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class VinnexEditorTest extends TestCase
{
    private $editorStorage;

    protected function setUp(): void
    {
        parent::setUp();
        $this->editorStorage = sys_get_temp_dir().'/vinnex-editor-fixture-'.Str::uuid();
        config(['vinnex_editor.storage' => $this->editorStorage]);
        $this->app->instance(\App\Http\ViewComposer\NavComposer::class, new class {
            public function compose($view) {}
        });
    }

    protected function tearDown(): void
    {
        if (is_dir($this->editorStorage)) File::deleteDirectory($this->editorStorage);
        parent::tearDown();
    }

    public function test_login_and_logout_keep_the_editor_separate_from_customer_authentication(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'vinnex-test-users-');
        try {
            file_put_contents($file, json_encode(['editor' => ['password_hash' => password_hash('fixture-password', PASSWORD_BCRYPT)]]));
            config(['vinnex_editor.enabled' => true, 'vinnex_editor.users_file' => $file]);
            $this->get('/website-editor/login')->assertOk()->assertSee('Vinnex Services')->assertSee('noindex');
            $this->getJson('/website-editor/edit')->assertUnauthorized();
            $this->post('/website-editor/login', ['username' => 'editor', 'password' => 'wrong'])->assertSessionHasErrors('username');
            $this->post('/website-editor/login', ['username' => 'editor', 'password' => 'fixture-password'])
                ->assertRedirect('/')->assertSessionHas(VinnexEditor::SESSION, 'editor')->assertSessionHas('vinnex_editor_open', true);
            $this->assertGuest();
            $this->getJson('/website-editor/notes')->assertOk()->assertJsonStructure(['csrf']);
            $this->post('/website-editor/logout')->assertRedirect('/')->assertSessionMissing(VinnexEditor::SESSION);
            $this->getJson('/website-editor/edit')->assertUnauthorized();
        } finally {
            unlink($file);
        }
    }

    public function test_live_edit_validates_page_scope_and_supports_versioned_undo(): void
    {
        config(['vinnex_editor.enabled' => true, 'vinnex_editor.agent_token' => 'fixture-local-worker-token']);
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        Http::fake(['http://127.0.0.1:8787/*' => Http::sequence()
            ->push(['summary' => 'Invalid change', 'settings' => ['home_h1_1' => 'Do not publish']])
            ->push(['summary' => 'Unsafe markup', 'settings' => ['about_h1_1' => '<script>']] )
            ->push(['summary' => 'Updated About title', 'settings' => ['about_h1_1' => 'About the team', 'heading_weight' => 700]])]);
        $initial = $this->getJson('/website-editor/edit')->assertOk()->json('version');
        $apply = ['action' => 'apply', 'page' => 'about', 'instruction' => 'Change the About headline and make headings bold', 'version' => $initial];
        $this->postJson('/website-editor/edit', $apply)->assertUnprocessable();
        $this->postJson('/website-editor/edit', $apply)->assertUnprocessable();
        $result = $this->postJson('/website-editor/edit', $apply)->assertOk()->assertJsonPath('copy.about_h1_1', 'About the team')->assertJsonPath('reload', true);
        $this->assertStringContainsString('font-weight:700', $result->json('css'));
        $this->postJson('/website-editor/edit', $apply)->assertStatus(409);
        $this->postJson('/website-editor/edit', ['action' => 'undo', 'version' => $result->json('version')])->assertOk()
            ->assertJsonPath('canUndo', false)->assertJsonPath('css', '');
    }

    public function test_private_notes_accept_files_without_sending_anything_to_the_ai(): void
    {
        config(['vinnex_editor.enabled' => true]);
        Storage::fake('local');
        Http::fake();
        $this->withSession([VinnexEditor::SESSION => 'editor'])->post('/website-editor/notes', [
            'message' => 'Private fixture', 'files' => [UploadedFile::fake()->createWithContent('note.txt', 'Private test text.')],
        ], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('saved', true);
        $this->assertCount(1, Storage::disk('local')->files('vinnex-editor/uploads'));
        Http::assertNothingSent();
    }
}

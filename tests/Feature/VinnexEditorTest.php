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

    public function test_live_logo_upload_requires_a_single_named_client_and_is_undoable(): void
    {
        config(['vinnex_editor.enabled' => true]);
        Storage::fake('local');
        Http::fake();
        $url = '/website-editor/edit';
        $upload = fn ($instruction, $file) => $this->post($url, [
            'action' => 'apply', 'version' => 'initial', 'page' => 'home',
            'instruction' => $instruction, 'logo' => $file,
        ], ['Accept' => 'application/json']);
        $upload('Put logo on Dan Bunkering Ltd', UploadedFile::fake()->image('logo.jpg'))->assertUnauthorized();
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        $upload('Use for Dan Bunkering and Smart Tankers', UploadedFile::fake()->image('logo.jpg'))->assertUnprocessable();
        $upload('Put it on Dan Bunkering Ltd', UploadedFile::fake()->createWithContent('bad.png', '<svg/>'))->assertUnprocessable();
        $result = $upload('Can you put this logo in the Dan Bunkering Ltd side', UploadedFile::fake()->image('logo.jpg'))
            ->assertOk()->assertJsonPath('layoutChanged', ['home']);
        VinnexEditor::state(true);
        $path = VinnexEditor::clientLogo('Dan Bunkering Ltd', null);
        $this->assertStringStartsWith('/website-editor/logo/', $path);
        $this->get($path)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->postJson($url, ['action' => 'undo', 'version' => $result->json('version')])
            ->assertOk()->assertJsonPath('layoutChanged', ['home']);
        $this->get($path)->assertNotFound();
        Http::assertNothingSent();
    }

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
        $result = $this->postJson('/website-editor/edit', $apply)->assertOk()->assertJsonPath('copy.about_h1_1', 'About the team')
            ->assertJsonPath('layoutChanged', [])->assertJsonPath('reload', true);
        $this->assertStringContainsString('font-weight:700', $result->json('css'));
        $this->postJson('/website-editor/edit', $apply)->assertStatus(409);
        $this->postJson('/website-editor/edit', ['action' => 'undo', 'version' => $result->json('version')])->assertOk()
            ->assertJsonPath('canUndo', false)->assertJsonPath('css', '')->assertJsonPath('layoutChanged', [])
            ->assertJsonPath('copy.about_h1_1', VinnexEditor::catalog()['about_h1_1'][1]);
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

    public function test_removing_the_overview_label_keeps_the_paragraph_and_does_not_need_the_worker(): void
    {
        config(['vinnex_editor.enabled' => true]);
        Http::fake();
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        $page = fn () => $this->view('ai-editor.home-overview')->assertSee('Ship bunkering involves the process of supplying fuel');
        $original = 'Ship Bunkering Services in Nigeria';
        $page()->assertSee('data-vinnex-copy="home_overview_label">'.$original.'</span>', false);
        $result = $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => 'remove this  text Ship Bunkering Services', 'version' => 'initial',
        ])->assertOk()->assertJsonPath('copy.home_overview_label', '')->assertJsonPath('layoutChanged', []);
        VinnexEditor::state(true);
        $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => 'Remove this part '.$original, 'version' => $result->json('version'),
        ])->assertOk()->assertJsonPath('version', $result->json('version'))
            ->assertJsonPath('message', 'No live change. No editable fields were changed.');
        VinnexEditor::state(true);
        $page()->assertSee('data-vinnex-copy="home_overview_label"></span>', false);
        $this->postJson('/website-editor/edit', ['action' => 'undo', 'version' => $result->json('version')])->assertOk()
            ->assertJsonPath('copy.home_overview_label', $original);
        Http::assertNothingSent();
        $this->assertNull(VinnexEditor::exactCopyRemoval('home', 'Remove this text Ship Bunkering Services', ['home_overview_label' => 'Marine Overview']));
        $this->assertNull(VinnexEditor::exactCopyRemoval('about', 'Remove Ship Bunkering Services', []));
    }

    public function test_no_op_does_not_repeat_a_misleading_worker_summary(): void
    {
        config(['vinnex_editor.enabled' => true, 'vinnex_editor.agent_token' => 'fixture-local-worker-token']);
        Http::fake(['http://127.0.0.1:8787/*' => Http::response(['summary' => 'Removed requested wording.', 'settings' => []])]);
        $this->withSession([VinnexEditor::SESSION => 'editor'])->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => 'Trim homepage text', 'version' => 'initial',
        ])->assertOk()->assertJsonPath('version', 'initial')
            ->assertJsonPath('message', 'No live change. No editable fields were changed.');
    }

    public function test_pasted_homepage_overview_removal_hides_the_empty_area_and_supports_undo(): void
    {
        config(['vinnex_editor.enabled' => true]);
        Http::fake();
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        $label = 'Ship Bunkering Services in Nigeria';
        $apply = fn ($text, $version) => $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => 'REMOVE  '.$text, 'version' => $version,
        ])->assertOk();
        $catalog = VinnexEditor::catalog();
        $first = $catalog['home_overview_body_1'][1];
        $second = $catalog['home_overview_body_2'][1];
        $labelEdit = $apply($label, 'initial');
        $result = $apply(str_replace("'", '’', $first)."\n\n".$second, $labelEdit->json('version'))
            ->assertJsonPath('copy.home_overview_body_1', '')->assertJsonPath('copy.home_overview_body_2', '')
            ->assertJsonPath('copy.home_overview_label', '')->assertJsonPath('layoutChanged', []);
        VinnexEditor::state(true);
        $this->view('ai-editor.home-overview')->assertDontSee($first)->assertDontSee($second)
            ->assertSee('data-vinnex-hide-empty  hidden', false);
        $this->postJson('/website-editor/edit', ['action' => 'undo', 'version' => $result->json('version')])->assertOk()
            ->assertJsonPath('copy.home_overview_body_1', $first)->assertJsonPath('copy.home_overview_body_2', $second)
            ->assertJsonPath('copy.home_overview_label', '');
        Http::assertNothingSent();
    }

    public function test_free_form_prompts_reach_the_worker_and_empty_copy_does_not_break_follow_up_edits(): void
    {
        config(['vinnex_editor.enabled' => true, 'vinnex_editor.agent_token' => 'fixture-local-worker-token']);
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        $instruction = "can u remvoe the Ship Bunkring Services label pls\nleave the paragraph tho";
        Http::fake(['http://127.0.0.1:8787/*' => Http::sequence()
            ->push(['summary' => 'Removed overview label.', 'settings' => ['home_overview_label' => '[[VINNEX_EMPTY_COPY]]']])
            ->push(['summary' => 'Updated button color.', 'settings' => ['button_color' => '#004466']])]);
        $first = $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => $instruction, 'version' => 'initial',
        ])->assertOk()->assertJsonPath('copy.home_overview_label', '');
        $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => 'make the buttons dark blue', 'version' => $first->json('version'),
        ])->assertOk()->assertJsonPath('copy.home_overview_label', '');
        Http::assertSent(fn ($request) => str_ends_with($request['instruction'], $instruction));
        Http::assertSent(fn ($request) => ($request['settings']->home_overview_label ?? null) === '[[VINNEX_EMPTY_COPY]]');
        $this->postJson('/website-editor/edit', [
            'action' => 'apply', 'page' => 'home', 'instruction' => str_repeat('copy ', 1000),
            'version' => VinnexEditor::state(true)['version'],
        ])->assertUnprocessable()->assertJsonPath('error', 'This message is too long for the AI service. Split it into shorter messages. No live change was made.');
        Http::assertSentCount(2);
    }

    public function test_each_public_page_has_its_own_layout(): void
    {
        config(['vinnex_editor.enabled' => true, 'vinnex_editor.agent_token' => 'fixture-local-worker-token']);
        $this->withSession([VinnexEditor::SESSION => 'editor']);
        foreach (VinnexEditor::PAGE_SECTIONS as $page => $sections) {
            $schema = VinnexEditor::schema($page);
            $field = $page.'_sections';
            $this->assertLessThanOrEqual(64, count($schema));
            $this->assertSame($sections, $schema[$field]['builtins']);
            $this->assertSame([$field], array_keys(array_filter($schema, static fn ($entry) => $entry['type'] === 'blocks')));
        }
        $before = VinnexEditor::defaults('contact');
        $updated = [
            $before[2],
            ['kind' => 'text', 'id' => 'business-hours', 'title' => 'Business hours', 'body' => 'Open weekdays.'],
            $before[0],
        ];
        $this->assertSame($updated, VinnexEditor::value($updated, VinnexEditor::schema('contact')['contact_sections']));
        Http::fake(['http://127.0.0.1:8787/*' => Http::sequence()
            ->push(['summary' => 'Invalid cross-page update', 'settings' => ['board_sections' => []]])
            ->push(['summary' => 'Rearranged contact page', 'settings' => ['contact_sections' => $updated]])]);
        $request = ['action' => 'apply', 'page' => 'contact', 'instruction' => 'Move contact information first, add business hours, remove breadcrumbs', 'version' => 'initial'];
        $this->postJson('/website-editor/edit', $request)->assertUnprocessable();
        $result = $this->postJson('/website-editor/edit', $request)->assertOk()->assertJsonPath('reload', true)
            ->assertJsonPath('layoutChanged', ['contact']);
        VinnexEditor::state(true);
        $this->assertSame($updated, VinnexEditor::blocks('contact'));
        $this->assertSame(VinnexEditor::defaults('board'), VinnexEditor::blocks('board'));
        $this->postJson('/website-editor/edit', ['action' => 'undo', 'version' => $result->json('version')])->assertOk()
            ->assertJsonPath('layoutChanged', ['contact']);
        VinnexEditor::state(true);
        $this->assertSame($before, VinnexEditor::blocks('contact'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\VinnexEditor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

final class VinnexEditorController extends Controller
{
    public function login(Request $request)
    {
        abort_unless(config('vinnex_editor.enabled'), 404);
        if ($request->session()->has(VinnexEditor::SESSION)) {
            $request->session()->flash('vinnex_editor_open', true);
            return redirect('/');
        }
        return response()->view('ai-editor.login')->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function authenticate(Request $request)
    {
        abort_unless(config('vinnex_editor.enabled'), 404);
        $data = $request->validate(['username' => 'required|string|max:80', 'password' => 'required|string|max:255']);
        $key = 'vinnex-editor-login:'.$request->ip();
        abort_if(RateLimiter::tooManyAttempts($key, 8), 429);
        RateLimiter::hit($key, 900);
        $path = config('vinnex_editor.users_file');
        $users = is_readable($path) ? json_decode((string) file_get_contents($path), true) : [];
        $hash = $users[$data['username']]['password_hash'] ?? null;
        if (!is_string($hash) || !password_verify($data['password'], $hash)) {
            return back()->withErrors(['username' => 'Incorrect username or password.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate(true);
        $request->session()->put(VinnexEditor::SESSION, $data['username']);
        $request->session()->flash('vinnex_editor_open', true);
        return redirect('/', 303);
    }

    public function logout(Request $request)
    {
        $request->session()->forget([VinnexEditor::SESSION, 'vinnex_editor_open']);
        $request->session()->regenerate(true);
        return redirect('/', 303);
    }

    private function denied(Request $request): bool
    {
        return !config('vinnex_editor.enabled') || !$request->session()->has(VinnexEditor::SESSION);
    }

    private function reply(array $data, int $status = 200)
    {
        return response()->json($data, $status)->header('Cache-Control', 'private, no-store')->header('X-Content-Type-Options', 'nosniff');
    }

    public function notes(Request $request)
    {
        if ($this->denied($request)) return $this->reply(['error' => 'Sign in to the editor.'], 401);
        if ($request->isMethod('GET')) return $this->reply(['csrf' => $request->session()->token()]);
        $data = $request->validate(['message' => 'nullable|string|max:4000', 'files' => 'nullable|array|max:5',
            'files.*' => 'required|file|max:10240|mimes:pdf,png,jpg,jpeg,webp,docx,txt']);
        $files = $data['files'] ?? [];
        $message = trim($data['message'] ?? '');
        if ($message === '' && !$files) return $this->reply(['error' => 'Enter a note or attach a file.'], 422);
        if (array_sum(array_map(static fn ($file) => $file->getSize(), $files)) > 30 * 1024 * 1024) return $this->reply(['error' => 'Attachments cannot exceed 30 MB total.'], 422);
        $uploads = [];
        try {
            foreach ($files as $file) {
                $path = $file->store('vinnex-editor/uploads', ['disk' => 'local', 'visibility' => 'private']);
                if (!$path) throw new RuntimeException('Upload failed.');
                $uploads[] = ['path' => $path, 'name' => basename($file->getClientOriginalName())];
            }
            $entry = json_encode(['time' => now()->toIso8601String(), 'user' => $request->session()->get(VinnexEditor::SESSION),
                'message' => $message, 'attachments' => $uploads], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE)."\n";
            $directory = VinnexEditor::directory().'/history';
            if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) throw new RuntimeException('History store unavailable.');
            $path = $directory.'/'.gmdate('Y-m-d').'.jsonl';
            if (file_put_contents($path, $entry, FILE_APPEND | LOCK_EX) !== strlen($entry)) throw new RuntimeException('History save failed.');
            chmod($path, 0600);
        } catch (\Throwable $error) {
            if ($uploads) Storage::disk('local')->delete(array_column($uploads, 'path'));
            return $this->reply(['error' => 'Could not save the note or attachments.'], 500);
        }
        return $this->reply(['saved' => true, 'message' => 'Saved privately. Attachments are not sent to the AI.'], 201);
    }

    private function payload(array $state): array
    {
        return [
            'ok' => true, 'version' => $state['version'], 'canUndo' => (bool) $state['history'],
            'css' => VinnexEditor::css($state['settings']),
            'copy' => (object) array_replace(array_map(static fn ($entry) => $entry[1], VinnexEditor::catalog()),
                array_intersect_key($state['settings'], VinnexEditor::catalog())),
        ];
    }

    public function edit(Request $request, VinnexEditor $editor)
    {
        if ($this->denied($request)) return $this->reply(['error' => 'Sign in to the editor.'], 401);
        try {
            $current = VinnexEditor::state();
            if ($request->isMethod('GET')) return $this->reply($this->payload($current));
            $action = $request->input('action');
            $version = $request->input('version');
            if (!is_string($version) || $version !== $current['version']) return $this->reply(['error' => 'The site changed. Reload before applying another edit.'], 409);
            if ($action === 'undo') {
                if (!$current['history']) return $this->reply($this->payload($current) + ['message' => 'There is no change to undo.']);
                $next = VinnexEditor::update($version, static function (array $state): array {
                    $state['settings'] = array_pop($state['history']);
                    return $state;
                });
                $message = 'The last live edit was undone.';
            } elseif ($action === 'apply') {
                $page = $request->input('page');
                $instruction = $request->input('instruction');
                if (!is_string($page) || !in_array($page, VinnexEditor::PAGES, true) || !is_string($instruction) || trim($instruction) === '') {
                    return $this->reply(['error' => 'Enter a valid instruction for an editable page.'], 422);
                }
                if ($request->file('logo') !== null || $request->has('logo')) {
                    $client = $page === 'home' ? VinnexEditor::logoTarget($instruction) : null;
                    if ($client === null) throw new InvalidArgumentException('Open the homepage and name exactly one client, for example: Put this logo on Dan Bunkering Ltd');
                    $changes = [VinnexEditor::logoKey($client) => $this->saveLogo($request)];
                    $exact = ['summary' => 'Updated the logo for '.$client.'.'];
                } else {
                    $schema = VinnexEditor::schema($page, $instruction);
                    $exact = VinnexEditor::exactCopyRemoval($page, $instruction, $current['settings']);
                    $proposal = $exact ?? $editor->propose($instruction, $current['settings'], $schema);
                    $changes = [];
                    foreach ($proposal['settings'] as $key => $value) {
                        if (!isset($schema[$key])) throw new InvalidArgumentException('The edit is outside this page’s supported fields.');
                        $value = VinnexEditor::value($value, $schema[$key]);
                        if ($value !== ($current['settings'][$key] ?? $schema[$key]['default'] ?? null)) $changes[$key] = $value;
                    }
                }
                if (!$changes) return $this->reply($this->payload($current) + ['message' => 'No live change. No editable fields were changed.']);
                $next = VinnexEditor::update($version, static function (array $state) use ($changes): array {
                    $state['history'][] = $state['settings'];
                    $state['history'] = array_slice($state['history'], -15);
                    $state['settings'] = array_replace($state['settings'], $changes);
                    return $state;
                });
                $count = count($changes);
                $message = 'Published live. '.($exact ? $exact['summary'] : "Updated {$count} ".($count === 1 ? 'editable field.' : 'editable fields.'));
            } else {
                return $this->reply(['error' => 'Unsupported editor action.'], 422);
            }
            if (!$next) return $this->reply(['error' => 'The site changed. Reload before applying another edit.'], 409);
            $layouts = [];
            foreach (VinnexEditor::PAGE_SECTIONS as $scope => $sections) {
                $key = $scope.'_sections';
                $default = VinnexEditor::defaults($scope);
                if (($current['settings'][$key] ?? $default) !== ($next['settings'][$key] ?? $default)) $layouts[] = $scope;
            }
            foreach (array_keys(VinnexEditor::CLIENTS) as $client) {
                $key = VinnexEditor::logoKey($client);
                if (($current['settings'][$key] ?? null) !== ($next['settings'][$key] ?? null)) {
                    if (!in_array('home', $layouts, true)) $layouts[] = 'home';
                    break;
                }
            }
            return $this->reply($this->payload($next) + ['message' => $message, 'layoutChanged' => $layouts, 'reload' => true]);
        } catch (InvalidArgumentException $error) {
            return $this->reply(['error' => $error->getMessage().' No live change was made.'], 422);
        } catch (\Throwable $error) {
            $status = $error instanceof \Illuminate\Http\Client\RequestException ? $error->response->status() : null;
            logger()->warning('Vinnex AI editor request failed.', [
                'exception_type' => get_class($error),
                'worker_status' => $status,
            ]);
            if (in_array($status, [429, 503, 504], true)) {
                return $this->reply(['error' => 'The AI service is busy or unavailable. Your message is still here; try again shortly. No changes were published.'], 503);
            }
            return $this->reply(['error' => 'The AI editor is temporarily unavailable.'], 502);
        }
    }

    private function saveLogo(Request $request): string
    {
        $file = $request->file('logo');
        if (!$file instanceof \Illuminate\Http\UploadedFile || !$file->isValid() || $file->getSize() > 5 * 1024 * 1024) {
            throw new InvalidArgumentException('Attach one image under 5 MB');
        }
        $info = @getimagesize($file->getPathname());
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $info[0] > 2400 || $info[1] > 2400) {
            throw new InvalidArgumentException('Use a JPG, PNG or WebP image up to 2400 × 2400 pixels');
        }
        if (!function_exists('imagecreatefromstring')) throw new RuntimeException('Image processing is unavailable.');
        $image = @imagecreatefromstring(file_get_contents($file->getPathname()));
        if (!$image) throw new InvalidArgumentException('The image could not be decoded');
        imagealphablending($image, false);
        imagesavealpha($image, true);
        ob_start();
        try { $encoded = imagepng($image); } finally { $bytes = ob_get_clean(); }
        if (!$encoded || !$bytes) throw new RuntimeException('Image encoding failed.');
        $id = hash('sha256', $bytes);
        $disk = Storage::disk('local');
        $path = 'vinnex-editor/logos/'.$id.'.png';
        if (!$disk->exists($path) && !$disk->put($path, $bytes)) throw new RuntimeException('Could not store client logo.');
        return $id;
    }

    public function logo(string $id)
    {
        abort_unless(preg_match('/\A[a-f0-9]{64}\z/', $id), 404);
        $settings = VinnexEditor::state()['settings'];
        $published = false;
        foreach (array_keys(VinnexEditor::CLIENTS) as $client) {
            if (($settings[VinnexEditor::logoKey($client)] ?? null) === $id) $published = true;
        }
        $disk = Storage::disk('local');
        $path = 'vinnex-editor/logos/'.$id.'.png';
        if (!$published || !$disk->exists($path)) return response('', 404)->header('Cache-Control', 'no-store');
        return response()->file($disk->path($path), [
            'Content-Type' => 'image/png', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'no-store',
        ]);
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

final class VinnexEditor
{
    public const CLIENTS = [
        'Dan Bunkering Ltd' => null, 'Smart Tankers' => null,
        'Monjasa International Bunkering' => 'Monjasa_POS_logo_RGB_2020_Primary.svg',
        'Sonan Bunkers' => null, 'QMF Energy' => null, 'Matrixx Energy' => null, 'Sing Fuels' => null,
        'Union Maritime' => null, 'Bunker One' => null, 'Sahara Energy' => null, 'Hydrodive Nigeria Ltd' => null,
        'AA Rano' => 'aaranologo-dark2-removebg-preview-1.png', 'Sea Transport' => 'logo-seatransport.png',
        'Ibafon Energy' => null, 'Orion Marine' => null, 'AX Marine Energy' => null,
    ];

    public static function logoKey(string $client): string
    {
        return 'client_logo_'.Str::slug($client, '_');
    }

    public static function logoTarget(string $instruction): ?string
    {
        $haystack = ' '.Str::slug($instruction, ' ').' ';
        $matches = [];
        foreach (array_keys(self::CLIENTS) as $client) {
            $name = preg_replace('/ ltd$/', '', Str::slug($client, ' '));
            if (str_contains($haystack, ' '.$name.' ')) $matches[] = $client;
        }
        return count($matches) === 1 ? $matches[0] : null;
    }

    public static function clientLogo(string $client, ?string $default): ?string
    {
        $id = self::publicSettings()[self::logoKey($client)] ?? null;
        if (is_string($id) && preg_match('/\A[a-f0-9]{64}\z/', $id)) return route('vinnex-editor.logo', ['id' => $id], false);
        return $default === null ? null : '/images/client-vinnex/'.$default;
    }

    private const EMPTY_COPY_MARKER = '[[VINNEX_EMPTY_COPY]]';
    private const WORKER_GUIDANCE = 'Edit Vinnex Services only. Understand plain language, typos and shorthand in instructions or existing-text references. Preserve explicitly quoted replacement text. When unsure which field is meant, make no change. For removing all text from a copy field, use [[VINNEX_EMPTY_COPY]] as its entire value. A current value of [[VINNEX_EMPTY_COPY]] means blank.';
    private const WORKER_INSTRUCTION_BYTES = 4000;

    public const SESSION = 'vinnex_editor_user';
    public const PAGES = ['/' => 'home', 'home' => 'home', 'ship-bunker-services-in-nigeria' => 'home', 'about-us' => 'about', 'our-services' => 'services', 'board-of-directors' => 'board', 'contact-us' => 'contact'];
    public const SECTIONS = ['hero' => 'Hero banner', 'seo' => 'Ship bunkering overview (required)', 'intro' => 'About Vinnex', 'services' => 'Our services', 'clients' => 'Clients', 'contact' => 'Contact', 'brochure' => 'Brochure'];
    public const PAGE_SECTIONS = [
        'home' => self::SECTIONS,
        'about' => ['hero' => 'About page banner', 'breadcrumbs' => 'Breadcrumb navigation', 'profile' => 'Company profile, objectives, mission, vision and safety policy'],
        'services' => ['hero' => 'Services page banner', 'breadcrumbs' => 'Breadcrumb navigation', 'details' => 'Service navigation and details'],
        'board' => ['hero' => 'Board page banner', 'breadcrumbs' => 'Breadcrumb navigation', 'members' => 'Board member profiles'],
        'contact' => ['hero' => 'Contact page banner', 'breadcrumbs' => 'Breadcrumb navigation', 'details' => 'Contact information'],
    ];

    public static function page(string $path): ?string
    {
        return self::PAGES[$path] ?? null;
    }

    public static function directory(): string
    {
        return config('vinnex_editor.storage', storage_path('app/vinnex-editor'));
    }

    public static function defaults(string $page = 'home'): array
    {
        return array_map(static fn ($id) => ['kind' => 'builtin', 'id' => $id, 'title' => null, 'body' => null], array_keys(self::PAGE_SECTIONS[$page]));
    }

    public static function catalog(): array
    {
        // Keep the original public copy visible even between a code pull and
        // regeneration of Laravel's configuration cache.
        return config('vinnex_editor_copy') ?? require config_path('vinnex_editor_copy.php');
    }

    public static function schema(?string $page = null, string $instruction = ''): array
    {
        $fields = [
            'button_color' => ['label' => 'Site-wide primary button background', 'type' => 'color'],
            'link_color' => ['label' => 'Site-wide link color', 'type' => 'color'],
            'heading_color' => ['label' => 'Site-wide heading color', 'type' => 'color'],
            'body_color' => ['label' => 'Site-wide paragraph text color', 'type' => 'color'],
            'heading_weight' => ['label' => 'Site-wide heading font weight', 'type' => 'pixels', 'min' => 100, 'max' => 900],
            'body_weight' => ['label' => 'Site-wide paragraph font weight', 'type' => 'pixels', 'min' => 100, 'max' => 900],
            'button_radius' => ['label' => 'Site-wide button corner radius', 'type' => 'pixels', 'min' => 0, 'max' => 32],
        ];
        $weights = [];
        foreach (self::catalog() as $key => [$scope, $text]) {
            if ($page !== null && $page !== $scope) continue;
            $fields[$key] = ['label' => 'Vinnex '.$scope.' visible text', 'type' => 'copy', 'maxLength' => 480, 'default' => $text];
            $weights[$key.'_weight'] = ['label' => 'Font weight of: '.Str::limit($text, 95), 'type' => 'pixels', 'min' => 100, 'max' => 900];
        }
        if (isset($fields['home_overview_label'])) {
            $fields['home_overview_label']['label'] = 'Visible label immediately before the ship bunkering overview paragraph (empty text removes only the label)';
            if (isset($fields['home_overview_body_1'])) {
                $fields['home_overview_body_1']['label'] = 'First part of the homepage ship bunkering overview paragraph (starts “Ship bunkering involves”)';
                $fields['home_overview_body_2']['label'] = 'Second part of the homepage ship bunkering overview paragraph (starts “In Nigeria”)';
            }
        }
        foreach (self::PAGE_SECTIONS as $scope => $sections) {
            if ($page !== null && $scope !== $page) continue;
            $fields[$scope.'_sections'] = ['label' => 'Vinnex '.$scope.' page section layout', 'type' => 'blocks',
                'builtins' => $sections, 'default' => self::defaults($scope), 'required_ids' => $scope === 'home' ? ['seo'] : []];
        }
        if ($page === null) return $fields + $weights;
        // The existing worker accepts at most 64 fields. Keep all copy fields
        // and prefer weights for text explicitly mentioned in the instruction.
        uksort($weights, static function ($first, $second) use ($instruction) {
            $score = static function ($key) use ($instruction) {
                $copy = self::catalog()[substr($key, 0, -7)][1] ?? '';
                return ($copy !== '' && stripos($instruction, $copy) !== false ? 2 : 0) + (preg_match('/_h[1-6]_/', $key) ? 1 : 0);
            };
            return $score($second) <=> $score($first);
        });
        return $fields + array_slice($weights, 0, max(0, 64 - count($fields)), true);
    }

    public static function state(bool $reload = false): array
    {
        $request = request();
        $key = 'vinnex-editor-state';
        if (!$reload && $request->attributes->has($key)) return $request->attributes->get($key);
        $file = self::directory().'/state.json';
        $data = is_file($file) ? json_decode((string) file_get_contents($file), true, 32, JSON_THROW_ON_ERROR) : [
            'version' => 'initial', 'settings' => [], 'history' => [],
        ];
        if (!is_array($data) || !is_string($data['version'] ?? null) || !is_array($data['settings'] ?? null) || !is_array($data['history'] ?? null)) {
            throw new RuntimeException('Invalid saved editor state.');
        }
        $request->attributes->set($key, $data);
        return $data;
    }

    private static function publicSettings(): array
    {
        try {
            return self::state()['settings'];
        } catch (\Throwable $error) {
            return [];
        }
    }

    public static function text(string $key): string
    {
        return self::publicSettings()[$key] ?? (self::catalog()[$key][1] ?? '');
    }

    public static function exactCopyRemoval(string $page, string $instruction, array $settings): ?array
    {
        if (!preg_match('/\A(?:remove|delete)\s+(?:(?:this|the)\s+(?:part|label|text|heading|paragraph)\s*:?\s+)?(.+)\z/isu', trim($instruction), $match)) return null;
        $normalize = static fn (string $text) => Str::lower(trim(preg_replace('/\s+/u', ' ', str_replace(['‘', '’', '“', '”'], ["'", "'", '"', '"'], $text)) ?? '', " \t\r\n.\""));
        $target = $normalize($match[1]);
        if ($target === '') return null;
        $catalog = self::catalog();
        $keys = [];
        foreach ($catalog as $key => [$scope, $default]) {
            if ($scope !== $page) continue;
            $current = $settings[$key] ?? $default;
            if ($current !== '' && $normalize($current) === $target) $keys[] = $key;
        }
        if ($page === 'home') {
            $bodyKeys = ['home_overview_body_1', 'home_overview_body_2'];
            $parts = array_map(static fn ($key) => $settings[$key] ?? ($catalog[$key][1] ?? ''), $bodyKeys);
            if ($parts[0] !== '' && $parts[1] !== '' && $target === $normalize(implode(' ', $parts))) {
                if ($keys) return null;
                $keys = $bodyKeys;
            }
            $labelKey = 'home_overview_label';
            $default = $catalog[$labelKey][1] ?? '';
            $label = $settings[$labelKey] ?? $default;
            if (!$keys && $default !== '' && ($label === $default || $label === '') &&
                in_array($target, [$normalize($default), 'ship bunkering services'], true)) $keys = [$labelKey];
        }
        if (!$keys || (count($keys) > 1 && $keys !== ($bodyKeys ?? []))) return null;
        return ['summary' => 'Removed the matching visible text. SEO metadata was left unchanged.', 'settings' => array_fill_keys($keys, '')];
    }

    public static function blocks(string $page = 'home'): array
    {
        return self::publicSettings()[$page.'_sections'] ?? self::defaults($page);
    }

    public static function publicCss(): string
    {
        return self::css(self::publicSettings());
    }

    public static function css(array $settings): string
    {
        $rules = [
            'button_color' => ['#app .btn-primary', 'background-color'],
            'link_color' => ['#app a:not(.btn)', 'color'],
            'heading_color' => ['#app :is(h1,h2,h3,h4,h5,h6)', 'color'],
            'body_color' => ['#app p', 'color'],
            'heading_weight' => ['#app :is(h1,h2,h3,h4,h5,h6)', 'font-weight'],
            'body_weight' => ['#app p', 'font-weight'],
            'button_radius' => ['#app .btn', 'border-radius'],
        ];
        foreach (self::catalog() as $key => $copy) {
            $rules[$key.'_weight'] = ['#app [data-vinnex-copy="'.$key.'"]', 'font-weight'];
        }
        $schema = self::schema();
        $css = '';
        foreach ($rules as $key => [$selector, $property]) {
            if (!isset($settings[$key])) continue;
            try {
                $value = self::value($settings[$key], $schema[$key]);
            } catch (InvalidArgumentException $error) {
                continue;
            }
            if ($key === 'button_radius') $value .= 'px';
            $css .= $selector.'{'.$property.':'.$value.'!important}'."\n";
        }
        return $css;
    }

    public static function value($value, array $field)
    {
        if ($field['type'] === 'color' && is_string($value) && preg_match('/\A#[a-fA-F0-9]{6}\z/', $value)) return $value;
        if ($field['type'] === 'pixels' && is_int($value) && $value >= $field['min'] && $value <= $field['max']) return $value;
        if ($field['type'] === 'copy' && is_string($value) && strlen($value) <= $field['maxLength'] && preg_match('/\A[^<>\p{C}]*\z/u', $value)) return trim($value);
        if ($field['type'] === 'blocks' && is_array($value) && $value === array_values($value) && count($value) <= 20) {
            $out = [];
            $seen = [];
            foreach ($value as $block) {
                $id = is_array($block) ? ($block['id'] ?? null) : null;
                if (!is_string($id) || !preg_match('/\A[a-z][a-z0-9-]{0,39}\z/', $id) || isset($seen[$id])) throw new InvalidArgumentException('Invalid section.');
                $seen[$id] = true;
                $kind = $block['kind'] ?? null;
                if ($kind === 'builtin' && isset($field['builtins'][$id])) {
                    $out[] = ['kind' => 'builtin', 'id' => $id, 'title' => null, 'body' => null];
                } elseif (in_array($kind, ['text', 'callout'], true) && !isset($field['builtins'][$id])) {
                    $title = self::value($block['title'] ?? null, ['type' => 'copy', 'maxLength' => 90]);
                    $body = self::value($block['body'] ?? null, ['type' => 'copy', 'maxLength' => 480]);
                    if ($title === '' || $body === '') throw new InvalidArgumentException('New sections need a title and body.');
                    $out[] = compact('kind', 'id', 'title', 'body');
                } else {
                    throw new InvalidArgumentException('Unsupported section.');
                }
            }
            foreach ($field['required_ids'] as $required) {
                if (!isset($seen[$required])) throw new InvalidArgumentException('The ship bunkering overview must stay on the homepage.');
            }
            return $out;
        }
        throw new InvalidArgumentException('Invalid or unsupported editor value.');
    }

    public function propose(string $instruction, array $settings, array $schema): array
    {
        $instruction = self::WORKER_GUIDANCE."\n\n".$instruction;
        if (strlen($instruction) > self::WORKER_INSTRUCTION_BYTES) {
            throw new InvalidArgumentException('This message is too long for the AI service. Split it into shorter messages.');
        }
        $current = array_intersect_key($settings, $schema);
        foreach ($current as $key => $value) {
            if (($schema[$key]['type'] ?? null) === 'copy' && $value === '') $current[$key] = self::EMPTY_COPY_MARKER;
        }
        $token = config('vinnex_editor.agent_token');
        if (!$token) {
            $path = config('vinnex_editor.agent_env');
            $raw = is_string($path) && is_readable($path) ? file_get_contents($path, false, null, 0, 65536) : '';
            if (preg_match('/^\h*AGENT_API_TOKEN\h*=\h*(.+)$/m', (string) $raw, $match)) $token = trim(trim($match[1]), "\"'");
        }
        $port = filter_var(config('vinnex_editor.agent_port'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1024, 'max_range' => 65535]]);
        if (!$port || !is_string($token) || !preg_match('/\A[!-~]{16,256}\z/', $token)) throw new RuntimeException('AI worker is not configured.');
        $response = Http::withToken($token)->timeout(55)->withOptions(['connect_timeout' => 3, 'allow_redirects' => false, 'proxy' => ''])
            ->post('http://127.0.0.1:'.$port.'/v1/bervas-theme', [
                'instruction' => $instruction,
                'settings' => (object) $current,
                'schema' => (object) $schema,
            ])->throw();
        $proposal = $response->json();
        if (!is_array($proposal) || !is_string($proposal['summary'] ?? null) || !is_array($proposal['settings'] ?? null)) throw new RuntimeException('Invalid worker response.');
        foreach ($proposal['settings'] as $key => $value) {
            if (($schema[$key]['type'] ?? null) !== 'copy' || !is_string($value) || !str_contains($value, self::EMPTY_COPY_MARKER)) continue;
            if ($value !== self::EMPTY_COPY_MARKER) throw new InvalidArgumentException('The editor could not interpret the requested text removal.');
            $proposal['settings'][$key] = '';
        }
        $proposal['summary'] = str_replace(self::EMPTY_COPY_MARKER, '(blank)', $proposal['summary']);
        return $proposal;
    }

    public static function update(string $version, \Closure $update): ?array
    {
        $directory = self::directory();
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) throw new RuntimeException('Editor storage unavailable.');
        $lock = fopen($directory.'/state.lock', 'c');
        if (!$lock) throw new RuntimeException('Editor lock unavailable.');
        $temporary = null;
        try {
            if (!flock($lock, LOCK_EX)) throw new RuntimeException('Could not lock editor.');
            $previous = self::state(true);
            if (!hash_equals($previous['version'], $version)) return null;
            $next = $update($previous);
            if ($next === $previous) return $previous;
            $next['version'] = (string) Str::uuid();
            $encoded = json_encode($next, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $temporary = tempnam($directory, 'publish-');
            if (!$temporary || file_put_contents($temporary, $encoded) !== strlen($encoded) || !rename($temporary, $directory.'/state.json')) {
                throw new RuntimeException('Could not publish editor state.');
            }
            $temporary = null;
            return $next;
        } finally {
            if ($temporary && is_file($temporary)) unlink($temporary);
            fclose($lock);
        }
    }
}

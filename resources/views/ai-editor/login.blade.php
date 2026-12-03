<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Editor login — Vinnex Services</title>
<link rel="stylesheet" href="/ai-editor/editor.css?v=1"></head>
<body class="vinnex-login-page"><main class="vinnex-login-card">
<h1>Vinnex Services</h1><p>Website editor login</p>
@if($errors->any()) <p role="alert" class="vinnex-error">{{ $errors->first() }}</p> @endif
<form method="post" action="{{ route('vinnex-editor.login', [], false) }}">
    @csrf
    <label>Username<input name="username" autocomplete="username" required maxlength="80"></label>
    <label>Password<input name="password" type="password" autocomplete="current-password" required maxlength="255"></label>
    <button type="submit">Sign in</button>
</form>
<a href="/">Back to website</a>
</main></body></html>

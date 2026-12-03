@php
    $editorPage = \App\Support\VinnexEditor::page(request()->path());
    $editorOpen = session()->pull('vinnex_editor_open', false);
@endphp
<link rel="stylesheet" href="/ai-editor/editor.css?v=1">
<div id="vinnex-ai-editor" data-endpoint="{{ route('vinnex-editor.notes', [], false) }}" data-theme-endpoint="{{ route('vinnex-editor.edit', [], false) }}" data-page="{{ $editorPage }}">
    <button type="button" id="vinnex-ai-toggle" aria-expanded="{{ $editorOpen ? 'true' : 'false' }}" aria-controls="vinnex-ai-panel"@if($editorOpen) hidden @endif>AI Editor</button>
    <section id="vinnex-ai-panel" aria-labelledby="vinnex-ai-title"@unless($editorOpen) hidden @endunless>
      <div class="vinnex-ai-top"><strong id="vinnex-ai-title">Vinnex AI Editor</strong><button type="button" id="vinnex-ai-close" aria-label="Minimize AI Editor" title="Minimize">−</button></div>
      <div class="vinnex-ai-modes" role="group" aria-label="Editor mode">
        <button id="vinnex-ai-mode-edit" type="button" aria-pressed="true">Live edit</button>
        <button id="vinnex-ai-mode-notes" type="button" aria-pressed="false">Notes &amp; files</button>
      </div>
      <p id="vinnex-ai-note" class="vinnex-ai-note">Edit text on this page or change site-wide styles. Add, move, or remove sections from the homepage only. Changes go live immediately.</p>
      <div id="vinnex-ai-messages" role="log" aria-live="polite"></div>
      <form id="vinnex-ai-form" enctype="multipart/form-data">
        <div id="vinnex-ai-dropzone" class="vinnex-ai-composer" aria-label="Message composer; drop files here to attach">
          <div id="vinnex-ai-attachments" class="vinnex-ai-attachments" aria-live="polite"></div>
          <label class="vinnex-ai-sr-only" for="vinnex-ai-message">Message</label>
          <textarea id="vinnex-ai-message" maxlength="4000" rows="2" aria-describedby="vinnex-ai-note" placeholder="E.g. Change the homepage heading to Ship with confidence"></textarea>
          <div class="vinnex-ai-composer-actions">
            <label for="vinnex-ai-file" class="vinnex-ai-attach" title="Attach files" aria-label="Attach files" hidden>+
              <input id="vinnex-ai-file" type="file" multiple accept=".pdf,.png,.jpg,.jpeg,.webp,.docx,.txt">
            </label>
            <span class="vinnex-ai-hint">Enter to apply · Shift+Enter for new line</span>
            <button type="submit" class="vinnex-ai-send" disabled>Apply live</button>
          </div>
        </div>
        <p id="vinnex-ai-attachment-error" class="vinnex-ai-attachment-error" role="alert" hidden></p>
      </form>
      <div class="vinnex-ai-bottom">
        <button id="vinnex-ai-undo" type="button" hidden>Undo last change</button>
        <form class="vinnex-ai-logout" method="post" action="{{ route('vinnex-editor.logout', [], false) }}">
          @csrf
          <button type="submit">Log out</button>
        </form>
      </div>
    </section>
</div>
<script src="/ai-editor/editor.js?v=1" defer></script>

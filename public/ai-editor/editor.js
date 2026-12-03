(() => {
  'use strict';
  const root = document.getElementById('vinnex-ai-editor');
  if (!root) return;
  const panel = document.getElementById('vinnex-ai-panel');
  const toggle = document.getElementById('vinnex-ai-toggle');
  const minimize = document.getElementById('vinnex-ai-close');
  const form = document.getElementById('vinnex-ai-form');
  const log = document.getElementById('vinnex-ai-messages');
  const message = document.getElementById('vinnex-ai-message');
  const fileInput = document.getElementById('vinnex-ai-file');
  const dropzone = document.getElementById('vinnex-ai-dropzone');
  const previews = document.getElementById('vinnex-ai-attachments');
  const attachmentError = document.getElementById('vinnex-ai-attachment-error');
  const submit = form.querySelector('button[type="submit"]');
  const editMode = document.getElementById('vinnex-ai-mode-edit');
  const notesMode = document.getElementById('vinnex-ai-mode-notes');
  const modeNote = document.getElementById('vinnex-ai-note');
  const hint = form.querySelector('.vinnex-ai-hint');
  const undo = document.getElementById('vinnex-ai-undo');
  const style = document.getElementById('vinnex-theme-stylesheet') || document.createElement('style');
  const MAX_FILES = 5, MAX_SIZE = 10 * 1024 * 1024, MAX_TOTAL = 30 * 1024 * 1024;
  const allowed = /\.(pdf|png|jpe?g|webp|docx|txt)$/i;
  const editHelp = 'Edit this page or change site-wide styles. On Home, drop a logo and tell us which client to update.';
  let attachments = [], csrf = '', loading = false, dragDepth = 0;
  let mode = 'edit', canUndo = false, version = null;
  const inputByMode = { edit: '', notes: '' };
  const filesByMode = { edit: [], notes: [] };

  function scrollConversation() {
    log.scrollTop = log.scrollHeight;
  }

  function addMessage(text, kind) {
    const entry = document.createElement('p');
    entry.className = 'vinnex-ai-msg ' + kind;
    entry.textContent = text;
    log.appendChild(entry);
    scrollConversation();
  }
  function setPanelOpen(open, moveFocus = false) {
    panel.hidden = !open;
    toggle.hidden = open;
    toggle.setAttribute('aria-expanded', String(open));
    if (moveFocus) (open ? message : toggle).focus({ preventScroll: true });
  }
  function updateSubmit() {
    const hasContent = message.value.trim() || (mode === 'notes' && attachments.length);
    submit.disabled = loading || !csrf || !hasContent;
    editMode.disabled = notesMode.disabled = loading;
    undo.disabled = loading || !csrf;
    undo.hidden = !canUndo;
    form.setAttribute('aria-busy', String(loading));
  }
  function setMode(next) {
    if (loading || next === mode) return;
    inputByMode[mode] = message.value;
    filesByMode[mode] = attachments;
    mode = next;
    attachments = filesByMode[mode];
    message.value = inputByMode[mode];
    const editing = mode === 'edit';
    editMode.setAttribute('aria-pressed', String(editing));
    notesMode.setAttribute('aria-pressed', String(!editing));
    modeNote.textContent = editing ? editHelp : 'Save a private note or upload a file. Notes and files are not sent to the AI.';
    message.placeholder = editing ? 'Describe what you want to change' : 'Write a private note or attach files';
    submit.textContent = editing ? 'Apply live' : 'Save note';
    hint.textContent = editing ? 'Enter to apply · Shift+Enter for new line' : 'Enter to save · Shift+Enter for new line';
    fileInput.multiple = !editing;
    fileInput.accept = editing ? '.png,.jpg,.jpeg,.webp' : '.pdf,.png,.jpg,.jpeg,.webp,.docx,.txt';
    renderPreviews();
    showError();
    updateSubmit();
  }
  function showError(text = '') {
    attachmentError.textContent = text;
    attachmentError.hidden = !text;
  }
  function renderPreviews() {
    previews.replaceChildren();
    attachments.forEach((file, index) => {
      const chip = document.createElement('div');
      chip.className = 'vinnex-ai-file-chip';
      if (file.type.startsWith('image/')) {
        const thumb = document.createElement('img');
        thumb.alt = '';
        const url = URL.createObjectURL(file);
        thumb.src = url;
        thumb.addEventListener('load', () => URL.revokeObjectURL(url), { once: true });
        thumb.addEventListener('error', () => URL.revokeObjectURL(url), { once: true });
        chip.appendChild(thumb);
      } else {
        const icon = document.createElement('span');
        icon.className = 'vinnex-ai-file-icon';
        icon.textContent = '▤';
        chip.appendChild(icon);
      }
      const name = document.createElement('span');
      name.className = 'vinnex-ai-file-name';
      name.textContent = file.name;
      name.title = file.name;
      chip.appendChild(name);
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'vinnex-ai-remove-file';
      remove.textContent = '×';
      remove.setAttribute('aria-label', 'Remove ' + file.name);
      remove.disabled = loading;
      remove.addEventListener('click', () => {
        attachments.splice(index, 1);
        renderPreviews(); updateSubmit(); showError();
      });
      chip.appendChild(remove);
      previews.appendChild(chip);
    });
  }
  function addFiles(files) {
    if (loading) return;
    showError();
    if (mode === 'edit') {
      const file = files[0];
      if (root.dataset.page !== 'home') { showError('Open the homepage to update a client logo.'); return; }
      if (files.length !== 1 || !/\.(png|jpe?g|webp)$/i.test(file.name) || !file.size || file.size > 5 * 1024 * 1024) {
        showError('Attach one JPG, PNG or WebP logo under 5 MB.');
      } else {
        attachments = [file];
      }
      fileInput.value = '';
      renderPreviews(); updateSubmit();
      return;
    }
    for (const file of Array.from(files)) {
      if (!allowed.test(file.name)) { showError('Unsupported file type: ' + file.name); continue; }
      if (!file.size || file.size > MAX_SIZE) { showError('Each attachment must be under 10 MB: ' + file.name); continue; }
      if (attachments.length >= MAX_FILES) { showError('Maximum 5 attachments per message.'); break; }
      if (attachments.reduce((sum, f) => sum + f.size, 0) + file.size > MAX_TOTAL) { showError('Maximum 30 MB combined attachments.'); break; }
      if (!attachments.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified)) attachments.push(file);
    }
    fileInput.value = '';
    renderPreviews(); updateSubmit();
  }
  async function editorRequest(options = {}) {
    const response = await fetch(root.dataset.endpoint, { ...options, cache: 'no-store', credentials: 'same-origin' });
    if (response.status === 401) { csrf = ''; throw new Error('Your editor session has expired. Sign in again.'); }
    const result = await response.json().catch(() => null);
    if (!response.ok || !result) throw new Error(result?.error || 'The editor could not complete this request.');
    return result;
  }
  async function themeRequest(action, values = {}, logo = null) {
    const options = action ? {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({ action, csrf, ...values }),
    } : {};
    if (logo) {
      const data = new FormData();
      Object.entries({action, ...values}).forEach(([key, value]) => data.append(key, value));
      data.append('logo', logo);
      delete options.headers['Content-Type'];
      options.body = data;
    }
    const response = await fetch(root.dataset.themeEndpoint, { ...options, cache: 'no-store', credentials: 'same-origin' });
    if (response.status === 401) { csrf = ''; throw new Error('Your editor session has expired. Sign in again.'); }
    const result = await response.json().catch(() => null);
    if (!response.ok || result?.ok !== true) throw new Error(result?.error || 'The live editor could not complete this request.');
    if (typeof result.version === 'string') version = result.version;
    return result;
  }
  function showLiveCopy(copy) {
    if (!copy || typeof copy !== 'object' || Array.isArray(copy)) return;
    document.querySelectorAll('[data-vinnex-copy]').forEach(element => {
      const key = element.getAttribute('data-vinnex-copy');
      if (Object.prototype.hasOwnProperty.call(copy, key) && typeof copy[key] === 'string' && element.textContent !== copy[key]) {
        element.textContent = copy[key];
      }
    });
    document.querySelectorAll('[data-vinnex-hide-empty]').forEach(section => {
      section.hidden = !Array.from(section.querySelectorAll('[data-vinnex-copy]')).some(element => element.textContent.trim());
    });
  }
  function showLiveTheme(result) {
    if (typeof result.css !== 'string') throw new Error('Refresh to see the current live page.');
    style.textContent = result.css;
    if (!style.isConnected) document.head.appendChild(style);
    showLiveCopy(result.copy);
    canUndo = result.canUndo === true;
  }
  async function showPublishedChanges(result) {
    showLiveTheme(result);
    if (!Array.isArray(result.layoutChanged) || !result.layoutChanged.includes(root.dataset.page)) return;
    try {
      const current = document.querySelector('[data-vinnex-page-content]');
      if (!current) throw new Error('Page content is unavailable.');
      const url = new URL(window.location.href);
      url.hash = '';
      url.searchParams.set('_vinnex_layout', result.version);
      const response = await fetch(url, { headers: { Accept: 'text/html' }, cache: 'no-store', credentials: 'same-origin', redirect: 'error' });
      if (!response.ok) throw new Error('Could not load the published layout.');
      const updated = new DOMParser().parseFromString(await response.text(), 'text/html').querySelector('[data-vinnex-page-content]');
      if (!updated) throw new Error('Could not read the published layout.');

      // Keep existing scripts (including structured data) and move unchanged
      // elements so their event listeners and playback state survive reordering.
      updated.querySelectorAll('script').forEach(node => node.remove());
      const available = Array.from(current.children).filter(node => node.tagName !== 'SCRIPT');
      const seen = new Set();
      const nodes = Array.from(updated.children).map(node => {
        const matching = available.find(old => !seen.has(old) && old.isEqualNode(node));
        if (matching) {
          seen.add(matching);
          return matching;
        }
        return document.importNode(node, true);
      });
      let position = current.firstElementChild;
      for (const node of nodes) {
        while (position?.tagName === 'SCRIPT') position = position.nextElementSibling;
        if (node !== position) current.insertBefore(node, position);
        position = node.nextElementSibling;
      }
      available.filter(node => !seen.has(node)).forEach(node => node.remove());
    } catch (_) {
      addMessage('The edit was published, but this tab could not update its layout. Reopen the page to see it.', 'error');
    }
  }
  async function applyLive(instruction) {
    const status = document.createElement('p');
    status.className = 'vinnex-ai-msg system';
    status.textContent = 'Applying your change to the live site…';
    log.appendChild(status);
    scrollConversation();
    try {
      const result = await themeRequest('apply', { instruction, page: root.dataset.page, version }, attachments[0]);
      const notice = result.message || 'Live site updated.';
      addMessage(instruction, 'user');
      addMessage(notice, 'system');
      if (message.value.trim() === instruction) message.value = '';
      attachments = [];
      renderPreviews();
      await showPublishedChanges(result);
    } finally {
      status.remove();
    }
  }
  async function undoLive() {
    if (loading || !csrf || !canUndo) return;
    loading = true; updateSubmit();
    try {
      const result = await themeRequest('undo', { version });
      const notice = result.message || 'The last live change was undone.';
      addMessage(notice, 'system');
      await showPublishedChanges(result);
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; updateSubmit(); }
  }
  async function loadEditor() {
    if (csrf || loading) return;
    loading = true; updateSubmit();
    try {
      const result = await editorRequest();
      if (!result.csrf || typeof result.csrf !== 'string') throw new Error('The editor could not start. Refresh the page.');
      csrf = result.csrf;
      if (result.status) addMessage(result.status, 'system');
      try {
        const theme = await themeRequest();
        canUndo = theme.canUndo === true;
        showLiveCopy(theme.copy);
      } catch (error) { addMessage(error.message, 'error'); }
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; updateSubmit(); }
  }
  setPanelOpen(!panel.hidden); updateSubmit();
  if (!panel.hidden) loadEditor();
  toggle.addEventListener('click', () => { setPanelOpen(true, true); loadEditor(); });
  minimize.addEventListener('click', () => setPanelOpen(false, true));
  editMode.addEventListener('click', () => setMode('edit'));
  notesMode.addEventListener('click', () => setMode('notes'));
  undo.addEventListener('click', () => {
    if (window.confirm('Undo the last change on the live site?')) undoLive();
  });
  panel.addEventListener('keydown', event => {
    if (event.key === 'Escape') { event.preventDefault(); setPanelOpen(false, true); }
  });
  window.addEventListener('pageshow', event => { if (event.persisted) window.location.reload(); });
  message.addEventListener('input', updateSubmit);
  message.addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing && !event.ctrlKey && !event.metaKey && !event.altKey) {
      event.preventDefault();
      if (!submit.disabled) form.requestSubmit();
    }
  });
  fileInput.addEventListener('change', () => addFiles(fileInput.files));
  dropzone.addEventListener('dragenter', event => { event.preventDefault(); dragDepth++; dropzone.classList.add('vinnex-ai-dragover'); });
  dropzone.addEventListener('dragover', event => { event.preventDefault(); event.dataTransfer.dropEffect = 'copy'; });
  dropzone.addEventListener('dragleave', event => { event.preventDefault(); if (--dragDepth <= 0) { dragDepth = 0; dropzone.classList.remove('vinnex-ai-dragover'); } });
  dropzone.addEventListener('drop', event => {
    event.preventDefault(); dragDepth = 0; dropzone.classList.remove('vinnex-ai-dragover');
    if (event.dataTransfer?.files?.length) {
      addFiles(event.dataTransfer.files);
    }
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (submit.disabled) return;
    if (mode === 'edit') {
      loading = true; updateSubmit();
      try { await applyLive(message.value.trim()); }
      catch (error) { addMessage(error.message, 'error'); }
      finally { loading = false; updateSubmit(); }
      return;
    }
    const draft = message.value, selected = [...attachments];
    const data = new FormData();
    data.append('_token', csrf); data.append('message', draft);
    selected.forEach(f => data.append('files[]', f, f.name));
    loading = true; updateSubmit(); renderPreviews();
    try {
      const result = await editorRequest({ method: 'POST', body: data });
      if (result.saved !== true) throw new Error('The message could not be saved.');
      const filenames = selected.map(f => f.name).join(', ');
      addMessage([draft.trim(), filenames ? '📎 ' + filenames : ''].filter(Boolean).join('\n'), 'user');
      addMessage(result.message, 'system');
      if (message.value === draft) message.value = '';
      attachments = attachments.filter(f => !selected.includes(f));
      showError();
    } catch (error) { addMessage(error.message, 'error'); }
    finally { loading = false; renderPreviews(); updateSubmit(); }
  });
})();

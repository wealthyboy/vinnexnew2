# Vinnex website editor

The editor is mounted on Home, About, Services, Board, and Contact. It publishes
allowlisted copy and style settings and sections on each supported public page without writing
PHP, JavaScript, SEO metadata, or source templates at runtime.

The editor accepts plain-language prompts, including typos and multiline
requests. The prompt is sent to the worker without spelling corrections so
quoted replacement copy can be preserved. The worker has a 4,000-byte limit
including routing guidance; oversized prompts are rejected without publishing.

The signed-in panel opens after a successful login at `/website-editor/login`.
The Bervas-style `/assets/ai-editor/login.php` URL also redirects there if the
web server forwards that request to Laravel. Visitors see neither an editor
link nor the panel. Laravel's normal customer/admin login is unchanged.

Set `VINNEX_EDITOR_ENABLED=true` only once a Vinnex editor credential file has
been provisioned outside the public directory. The default path is
`storage/app/vinnex-editor/users.json`; its shape matches Bervas:
`{"username":{"password_hash":"<password_verify-compatible hash>"}}`.
Do not commit credentials or copy Bervas sessions, settings, uploads, or logs.
Set appropriate private file ownership/modes for the Vinnex PHP worker.

The code uses the existing loopback AI worker on port 8787. The token can be
configured as `VINNEX_EDITOR_AGENT_TOKEN`, or read from the existing private
worker configuration using `VINNEX_EDITOR_AGENT_ENV`. Keep the worker private.
No database migration or frontend build is needed. Refresh Laravel's relevant
config, route and view caches after a guarded deployment. Do not use the
repository's legacy deploy.sh: it targets another site.

Versions, undo history, notes and uploads are stored separately from Bervas.
Notes and attachments are not sent to the AI. Back up the private
`storage/app/vinnex-editor` directory with the rest of Vinnex's storage.

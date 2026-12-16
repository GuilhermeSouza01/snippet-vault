# Snippet Vault: project rules

## Environment
- Dev environment: Windows + PowerShell. Do not use bash-only syntax such as && or mkdir -p.
- Code, commits, branch names, PR titles and README in English. UI text in Brazilian Portuguese.
- UI: Blade, Tailwind, daisyUI (theme night), Alpine.

## Git rules
- NEVER push to main. Main is protected (PR + checks `lint` and `tests`).
- One branch per task: type/short-summary (e.g. feat/snippet-crud).
- Conventional commits: feat:, fix:, test:, chore:, docs:.
- Never force push, never rewrite pushed history, never change repository settings or branch protection.
- NEVER commit .env, secrets or tokens.
- Before every push run php artisan test and .\vendor\bin\pint.
- Open PRs with the GitHub CLI (gh), then STOP and wait for my review. Never merge.

## Code rules
- The snippet owner never comes from the request: create through $request->user()->snippets().
- Authorize with SnippetPolicy on every show, edit, update and destroy.
- Use Form Requests for validation and eager loading to avoid N+1.
- language is a plain string validated against Snippet::LANGUAGES (no enum yet).
- Do not add packages without explaining why first.
- If something is ambiguous, ask instead of guessing.

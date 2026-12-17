# Snippet Vault: project rules

## Environment
- Dev environment: Windows + PowerShell. Do not use bash-only syntax such as && or mkdir -p.
- Code, commits, branch names, PR titles and README in English. UI text in Brazilian Portuguese.
- UI: Blade, Tailwind, daisyUI (theme night), Alpine.

## Git rules
- At the start of each phase: make sure the working tree is clean (git status), then run git checkout main, git pull --ff-only and create the phase branch with git checkout -b type/short-summary. If the working tree is not clean, STOP and tell me.
- You MAY run: git status, git diff, git log, git branch, git checkout (only to switch to main or create/switch phase branches), git pull --ff-only, git add, git commit, git push -u origin <phase-branch>, and gh pr create when authenticated.
- Split each phase into small conventional commits (feat:, fix:, test:, chore:) on the phase branch, push the branch, and optionally open a pull request with gh. The user reviews and merges pull requests.
- Never commit or push directly to main, never merge, rebase, reset, stash, clean, force-push, delete branches, or commit .env, secrets, tokens, build artifacts or unrelated files.
- NEVER create or edit .env, secrets or tokens.
- Before finishing each phase run php artisan test and .\vendor\bin\pint (fix until green).
- At the end of each phase report: the branch name, the list of changed files, the commits created, the pull request link if opened, and the test and Pint results. Then STOP.

## Code rules
- The snippet owner never comes from the request: create through $request->user()->snippets().
- Authorize with SnippetPolicy on every show, edit, update and destroy.
- Use Form Requests for validation and eager loading to avoid N+1.
- language is a plain string validated against Snippet::LANGUAGES (no enum yet).
- Do not add packages without explaining why first.
- If something is ambiguous, ask instead of guessing.

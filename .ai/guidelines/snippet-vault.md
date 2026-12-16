# Snippet Vault: project rules

## Environment
- Dev environment: Windows + PowerShell. Do not use bash-only syntax such as && or mkdir -p.
- Code, commits, branch names, PR titles and README in English. UI text in Brazilian Portuguese.
- UI: Blade, Tailwind, daisyUI (theme night), Alpine.

## Git rules
- At the start of each phase: make sure the working tree is clean (git status), then run git checkout main, git pull --ff-only and create the phase branch with git checkout -b type/short-summary. If the working tree is not clean, STOP and tell me.
- You MAY run: git status, git diff, git log, git branch, git checkout (only to switch to main or create the phase branch), git pull --ff-only.
- Do NOT run git add, git commit, git push, git merge, git rebase, git reset, git stash, git clean or git branch -D. I do the commits and the push myself.
- Do NOT use the GitHub CLI (gh) and do not open pull requests.
- NEVER create or edit .env, secrets or tokens.
- Before finishing each phase run php artisan test and .\vendor\bin\pint (fix until green).
- At the end of each phase report: the branch name, the list of changed files, a suggested split into small conventional commits (feat:, fix:, test:, chore:) with the files of each commit, and the test and Pint results. Then STOP.

## Code rules
- The snippet owner never comes from the request: create through $request->user()->snippets().
- Authorize with SnippetPolicy on every show, edit, update and destroy.
- Use Form Requests for validation and eager loading to avoid N+1.
- language is a plain string validated against Snippet::LANGUAGES (no enum yet).
- Do not add packages without explaining why first.
- If something is ambiguous, ask instead of guessing.

# AGENTS.md

<!-- handoff:learnings:begin -->
## Session Learnings (auto-updated by handoff)

### Implicit Rules
- Stack: Laravel 12, PHP 8.2, MySQL, Tailwind/Vite, Breeze
- User writes Roman Urdu; reply in Roman Urdu
- User pasted PAT in chat → must revoke at github.com/settings/tokens
- Local DB 127.0.0.1 unusable on Vercel → needs hosted MySQL (Aiven/TiDB)
- Admin admin@admin.com/admin@12345 → change before deploy

### Key Decisions
- CLAUDE.md + .handoff excluded via .git/info/exclude → CLAUDE.md holds admin password
- Push via 'git -c credential.helper= push' → cached cred was other account kotdevgit (403)
- vercel.json env: cookie sessions, array cache, storage in /tmp → Vercel fs read-only
- vercel-php@0.7.3 runtime chosen → Vercel lacks native PHP; Railway/Render fallback if unstable

<!-- handoff:learnings:end -->

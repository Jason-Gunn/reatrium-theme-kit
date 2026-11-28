# Project Handoff — ReAtrium + AIGIS v2 + ReAtrium Theme Kit

This document summarizes the current state of the three companion WordPress plugins so a new session can pick up immediately with full context.

---

## 1. Repository Map

All three plugins live side-by-side under `C:\Users\info\OneDrive\Documents\working\projects\`:

| Folder | Plugin | Purpose |
| :--- | :--- | :--- |
| `wp-intranet` | **ReAtrium** (`reatrium.php`) | Core SMB intranet, hybrid `/intranet/` portal, isolation wall, WP 7+ AI Gateway, extensible Module SDK, and 6 core modules. |
| `aigis` | **AIGIS v2** (`ai-governance-suite.php`) | Standalone AI governance control plane ("SMB Agent 365") that auto-pairs with ReAtrium via `AIGIS_Abilities_Bridge`. |
| `reatrium-theme-kit` | **ReAtrium Theme Kit** (`reatrium-theme-kit.php`) | Standalone add-on module for color themes, dark/light/auto mode, auto-generated palettes, WP Admin/login styling, dynamic Gutenberg blocks, and intranet page templates. |

---

## 2. ReAtrium Core (`wp-intranet`) — Current State

- **Bootstrap:** `reatrium.php` loads dependencies immediately and boots `run_reatrium()` on `plugins_loaded` (priority `10`) so external community module plugins can hook `reatrium_register_modules`.
- **Module SDK:**
  - `includes/core/interface-reatrium-module.php`
  - `includes/core/class-reatrium-abstract-module.php`
  - `includes/core/class-reatrium-module-registry.php`
  - Modules declare `id()`, `name()`, `description()`, `icon()`, `version()`, `zone()`, `is_core()`, `post_types()`, `taxonomies()`, `abilities()`, `agents()`, and `register( ReAtrium_Loader $loader )`.
  - Enabled modules automatically feed CPTs/taxonomies into `ReAtrium_Isolation`, abilities into **Ask ReAtrium**, and agents into AIGIS v2 sync.
- **Built-in Modules (`includes/modules/`):**
  - `assistant` (`ReAtrium_Module_Assistant`) — Unified **Ask ReAtrium** view (`/intranet/assistant/`) orchestrating all enabled intranet WP 7+ Abilities via `using_abilities()`.
  - `announcements` (`ReAtrium_Module_Announcements`) — Pinned updates, department filter pills, read acknowledgements (`_reatrium_ack_users`), inline pin/delete, and AI "Catch Me Up" digest.
  - `knowledge_base` (`ReAtrium_Module_KB`) — Hybrid vector + lexical MySQL store (`ReAtrium_Vector_Store_MySQL::search_hybrid()`), department filter + full inline SOP `<details>` reader, AI Q&A with citations, and AI SOP Drafter with one-click Publish to Handbook.
  - `directory` (`ReAtrium_Module_Directory`) — Role-scoped team grid with avatars, department pills, live search, self-service "Edit My Profile" card, and AI Expert Finder.
  - `requests` (`ReAtrium_Module_Requests`) — Private IT/HR/Ops queue (`show_in_rest => false`), priorities, status filter pills with counts, AI triage, and staff reply notes.
  - `public_ai` (`ReAtrium_Module_Public_AI`) — Public-zone blog/FAQ drafter isolated from intranet abilities and data.
- **Portal & Permalinks (`includes/portal/class-reatrium-portal.php`):**
  - `template_redirect` runs at priority `1` (before `redirect_canonical`), includes `REQUEST_URI` fallback matching, auto-flushes missing rules, and `ReAtrium_Portal::portal_url( $view )` falls back to `?reatrium_portal=1` when Plain permalinks are active.
  - `templates/portal-shell.php` exposes 5 theme hooks: `reatrium_portal_head`, `reatrium_portal_body_classes`, `reatrium_portal_sidebar_after_nav`, `reatrium_portal_before_content`, `reatrium_portal_after_content`.
- **Sample Data (`includes/core/class-reatrium-sample-data.php`):**
  - Seeds 6 demo users (`reatrium_is_sample = '1'`), 5 announcements, 6 SOPs, and 4 requests (`_reatrium_is_sample = '1'`).
  - **ReAtrium → Overview** has one-click **Generate Sample Data** and **Wipe All Sample Data** (deletes only tagged demo items).
  - `uninstall.php` performs a full database wipe (embeddings table, CPT posts, taxonomy terms, user meta, options, transients, rewrite rules).
- **Starter Add-on Example:** `examples/reatrium-module-starter/` (working Employee Onboarding Checklists plugin).
- **Docs:** `docs/MODULE-SDK.md`, `docs/AIGIS-INTEGRATION.md`.

---

## 3. AIGIS v2 (`aigis`) — Current State

- **Version:** Bumped to `2.0.0` (`aigis_db_version = 2.1.0`), boots on `plugins_loaded` at priority `5` (before ReAtrium).
- **Bridge (`includes/core/class-aigis-abilities-bridge.php`):**
  - Hooks `reatrium_before_ai_call`, `reatrium_after_ai_call`, `reatrium_can_agent_execute_ability`, `aigis_register_agent_if_missing`, and `reatrium_generate_embedding`.
  - Enforces kill-switch (`active`/`paused`/`revoked`), monthly USD budgets (with fallback token/cost estimation via `aigis_blended_cost_per_1k_tokens`), zone/sensitivity DLP (blocks `confidential` payloads on `public` agents), prompt-injection heuristics, and PII/secrets DLP (logs to both `aigis_guardrail_triggers` and `aigis_audit_trail`).
  - Optional **Embedding Hub** (OpenAI `/v1/embeddings` or local Ollama `/api/embeddings`) upgrades ReAtrium KB to dense vector + hybrid RAG.
- **Agents UI (`includes/admin/class-aigis-page-agents.php`, `admin/views/agents/list.php`):**
  - Supports creating, editing (zone, owner, allowed/blocked abilities, PII policy, monthly budget), pausing/revoking agents, manual **Sync ReAtrium Agents Now**, and configuring the Embedding Hub.

---

## 4. ReAtrium Theme Kit (`reatrium-theme-kit`) — Current State

- Registers as a community module (`id: 'theme_kit'`, `zone: 'hybrid'`) via `reatrium_register_modules`.
- **Palette Engine (`includes/class-rtk-palette-engine.php`):**
  - 5 built-in Light + Dark presets (`reatrium`, `slate`, `forest`, `oceanic`, `high_contrast`) + filter `reatrium_register_themes`.
  - Pure-PHP HSL auto-generator (`generate_from_hex()`) creating Light/Dark tokens + complementary secondary accent from any highlight color.
  - Supports `light` / `dark` / `auto` (`prefers-color-scheme`) + per-user sidebar 🌗 toggle (`localStorage`), radius/density/font presets, optional WP Admin & `wp-login.php` styling, custom CSS, and JSON preset export/import.
- **Components:**
  - `includes/class-rtk-blocks.php` + `assets/js/blocks.js`: 5 zero-build dynamic Gutenberg blocks (`reatrium/announcements-feed`, `reatrium/handbook-list`, `reatrium/people-grid`, `reatrium/ask-box`, `reatrium/quick-request`) + `register_meta()` Block Bindings bridge.
  - `includes/class-rtk-page-templates.php` + `templates/intranet-page.php`: 3 intranet-authenticated Page Templates (`Full-Width Canvas`, `Department Hub`, `Focused Reading`).
- **Docs:** `docs/THEMING-GUIDE.md`, `docs/COMPONENTS-GUIDE.md`.

---

## 5. Verification & Suggested Next Steps

- All PHP files across `wp-intranet`, `aigis`, and `reatrium-theme-kit` pass `php -l` on PHP 8.3 with zero syntax errors.
- **Suggested next areas to build when resuming:**
  1. **End-to-end WordPress testing:** Activate all 3 plugins together in a WP 7+ instance, generate sample data, test `/intranet/assistant/` with a configured WP 7+ AI Connector, test AIGIS kill-switch/PII redaction, and test a custom Gutenberg page using the *Department Hub* template + ReAtrium blocks.
  2. **Richer Standalone Replacement Modules:** Build dedicated community-style modules to replace/expand core ones (e.g. full Document Vault, PTO/Time-Off Calendar, or HR Onboarding workflows).
  3. **AIGIS v2 Phase 3 Features:** Human-in-the-Loop (HITL) approval queue for write abilities and an Approved External AI Tools (Shadow AI) policy register.
  4. **Git Commits & Tagging:** Review `git status` across `wp-intranet`, `aigis`, and initialize a git repo for `reatrium-theme-kit` when ready to publish.

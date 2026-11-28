# ReAtrium Custom Components Guide

This guide explains how to build custom **Gutenberg blocks**, **intranet page templates**, and **custom-field / Block Bindings** integrations for ReAtrium.

---

## 1. Built-in Gutenberg Blocks (Zero-Build Dynamic Pattern)

ReAtrium Theme Kit ships 5 dynamic server-rendered blocks under the **ReAtrium Intranet** block category:

- `reatrium/announcements-feed` — Department & pinned-only filters, configurable count.
- `reatrium/handbook-list` — Department-filtered expandable SOP list.
- `reatrium/people-grid` — Role-scoped team cards filtered by department.
- `reatrium/ask-box` — Compact "Ask ReAtrium" AI prompt box posting into `/intranet/assistant/`.
- `reatrium/quick-request` — Quick Helpdesk CTA card linking to `/intranet/requests/`.

### Building Your Own Dynamic ReAtrium Block

You do not need a Node/Webpack build step. Register a PHP `render_callback` with `register_block_type()` and always check `ReAtrium_Isolation::is_intranet_user()` so private data never leaks if someone places the block on a public page:

```php
register_block_type( 'my-company/kpi-card', [
	'api_version'     => 3,
	'render_callback' => static function ( array $attrs ): string {
		if ( ! ReAtrium_Isolation::is_intranet_user() ) {
			return '';
		}
		return '<div class="reatrium-card"><h3>Q4 KPIs</h3><p>97% Retention</p></div>';
	},
] );
```

Use ReAtrium's standard CSS classes (`.reatrium-card`, `.reatrium-card-header`, `.reatrium-badge`, `.reatrium-btn`, `.reatrium-btn-primary`, `.reatrium-grid`, `.reatrium-muted`) so your component automatically adapts to every Light/Dark theme preset.

---

## 2. Custom Intranet Page Templates

Theme Kit registers 3 page templates on standard WordPress Pages:
- **ReAtrium Intranet: Full-Width Canvas** (`100%` width — dashboards & grids)
- **ReAtrium Intranet: Department Hub** (`1160px` width — department home pages)
- **ReAtrium Intranet: Focused Reading** (`780px` width — executive memos & handbooks)

When an author creates a WordPress Page and selects one of these templates:
1. Unauthenticated visitors are automatically redirected to `wp_login_url()`.
2. Authorized intranet users see the page rendered inside the full ReAtrium Portal shell (sidebar, topbar, active Theme Kit palette, and dark/light mode).

---

## 3. Custom Fields: WordPress Block Bindings & ACF / SCF

Instead of bundling a redundant custom-fields builder, Theme Kit registers ReAtrium's post and user meta keys with `show_in_rest => true` and an intranet-only `auth_callback`:

- **Announcements:** `_reatrium_pinned`, `_reatrium_announce_dept`
- **Requests:** `_reatrium_request_dept`, `_reatrium_request_status`, `_reatrium_request_priority`, `_reatrium_staff_reply`
- **Users:** `reatrium_job_title`, `reatrium_department`, `reatrium_skills`, `reatrium_location`

This means you can:
1. Bind core Gutenberg blocks (`Paragraph`, `Heading`, `Button`) directly to ReAtrium meta using **WordPress Block Bindings API** (`core/post-meta`).
2. Attach **ACF / Secure Custom Fields (SCF)** field groups directly to `reatrium_kb`, `reatrium_announce`, `reatrium_request`, or custom community module CPTs whenever your company needs structured fields (e.g. hardware asset tags, review dates, or approval sign-offs).

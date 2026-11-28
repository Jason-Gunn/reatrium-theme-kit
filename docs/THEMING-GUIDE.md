# ReAtrium Theming Guide

This guide covers how to create, register, customize, and share themes for the **ReAtrium** Employee Portal using **ReAtrium Theme Kit**.

---

## 1. CSS Design Tokens

Every ReAtrium Portal component styles itself through CSS custom properties defined on `:root`:

| Token | Role |
| :--- | :--- |
| `--ra-bg` | Main page canvas background |
| `--ra-surface` | Card, sidebar, topbar, and input surface background |
| `--ra-border` | Subtle hairline border color |
| `--ra-text` | Primary body & heading text |
| `--ra-muted` | Secondary metadata & helper text |
| `--ra-accent` | Primary brand highlight (active nav, buttons, links) |
| `--ra-accent-soft` | Tinted surface for AI boxes, active pills, active nav |
| `--ra-secondary` | Complementary accent color (generated automatically in auto-palette mode) |
| `--ra-ok-bg` / `--ra-ok-fg` | Success / active badge colors |
| `--ra-warn-bg` / `--ra-warn-fg` | Warning / pending badge colors |
| `--ra-radius` | Card border radius (`4px`, `10px`, `16px`) |
| `--ra-card-pad` | Card internal padding |
| `--ra-content-pad` | Main workspace padding |
| `--ra-font` | Active font family stack |

---

## 2. Dark, Light & Auto Modes

Theme Kit supports three modes:
- **`light`** — Forces the preset's `light` token map.
- **`dark`** — Forces the preset's `dark` token map.
- **`auto`** — Uses `@media (prefers-color-scheme: dark)` automatically.

When the per-user quick toggle is enabled, Theme Kit sets `data-ra-theme="light"` or `data-ra-theme="dark"` on `<html>` (persisted in `localStorage.getItem('reatrium_theme_mode')`) before first paint to prevent flicker.

---

## 3. Registering a Custom Theme Preset via PHP

Community theme plugins or child themes can register new presets on `reatrium_register_themes`:

```php
add_filter( 'reatrium_register_themes', function ( array $themes ): array {
	$themes['acme_midnight'] = [
		'label'       => 'Acme Midnight',
		'description' => 'Custom company palette with light & dark support.',
		'light'       => [
			'bg'          => '#f7f8fb',
			'surface'     => '#ffffff',
			'border'      => '#e2e5ef',
			'text'        => '#111827',
			'muted'       => '#6b7280',
			'accent'      => '#7c3aed',
			'accent-soft' => '#f5f3ff',
			'secondary'   => '#059669',
			'ok-bg'       => '#dcfce7',
			'ok-fg'       => '#166534',
			'warn-bg'     => '#fef3c7',
			'warn-fg'     => '#92400e',
		],
		'dark'        => [
			'bg'          => '#0b0d17',
			'surface'     => '#141829',
			'border'      => '#262d47',
			'text'        => '#f3f4f6',
			'muted'       => '#9ca3af',
			'accent'      => '#a78bfa',
			'accent-soft' => '#231b3d',
			'secondary'   => '#34d399',
			'ok-bg'       => '#0f2f1e',
			'ok-fg'       => '#86efac',
			'warn-bg'     => '#33240d',
			'warn-fg'     => '#fcd34d',
		],
	];
	return $themes;
} );
```

Once registered, the theme appears automatically in **ReAtrium → Theme Kit** and works with Portal, WP Admin, and `wp-login.php` styling.

---

## 4. Portal Template Hook Slots

ReAtrium Core's `templates/portal-shell.php` exposes 5 hook points so themes never need to edit core files:

- `reatrium_portal_head` (`$current_view`) — Inject `<style>`, `<link>`, or head scripts.
- `reatrium_portal_body_classes` (`array $classes, $current_view`) — Filter `<body>` classes.
- `reatrium_portal_sidebar_after_nav` (`$current_view`) — Render widgets below the sidebar nav (where Theme Kit places the Light/Dark toggle).
- `reatrium_portal_before_content` (`$current_view`) — Render company banners or notices above view content.
- `reatrium_portal_after_content` (`$current_view`) — Render footers or feedback links below view content.

---

## 5. Sharing Themes via JSON

In **ReAtrium → Theme Kit**, copy the JSON from **Export / Import Theme Preset (JSON)** to share a complete configuration (preset, auto-generated highlight color, mode, radius, density, font stack, and custom CSS) across sites.

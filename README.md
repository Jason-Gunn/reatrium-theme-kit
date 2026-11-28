# ReAtrium Theme Kit

A standalone, zero-build-step theming and component add-on plugin for **ReAtrium**.

## Features

- **5 Built-in Light & Dark Theme Presets:** ReAtrium Vermilion, Slate Enterprise, Forest Calm, Oceanic Teal, and High Contrast (extensible via `reatrium_register_themes`).
- **Auto-Generated Palettes:** Pick a single highlight color to automatically generate calibrated Light + Dark tokens and a complementary secondary color.
- **Dark / Light / Auto (`prefers-color-scheme`) Mode:** Plus an optional per-user 🌗 toggle in the portal sidebar.
- **Layout, Density & Typography:** Card border radius, spacing density, and privacy-friendly local font stacks.
- **Optional WP Admin & Login Branding:** Extend your intranet palette to `wp-admin` and `wp-login.php`.
- **JSON Theme Export / Import:** Share and install theme presets across sites.
- **5 Dynamic Gutenberg Blocks:** Announcements Feed, Handbook & SOPs, People Directory Grid, Ask ReAtrium AI Box, and Quick Request Card.
- **3 Intranet-Isolated Page Templates:** Full-Width Canvas, Department Hub, and Focused Reading.
- **Block Bindings & ACF Compatibility:** Exposes ReAtrium meta keys via `register_meta()` with intranet-only `auth_callback`.

## Documentation

- [Theming Guide](docs/THEMING-GUIDE.md)
- [Custom Components Guide](docs/COMPONENTS-GUIDE.md)
- [Session Handoff](HANDOFF.md)

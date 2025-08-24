
SpareParts Full Site Package (wp-content only)
---------------------------------------------

What's included:
- /wp-content/themes/spareparts-theme  (custom lightweight theme)
- /wp-content/plugins/spareparts-catalog (product catalog plugin with WhatsApp integration)
- /wp-content/mu-plugins/spareparts-hardening.php (basic hardening)
- sample-content.xml (WordPress WXR sample content for import)
- README with install instructions (this file)

Important:
- This package contains only the wp-content directory (themes/plugins/uploads) and sample content.
- You need a WordPress core installation (download from https://wordpress.org) and PHP+MySQL hosting to run this package.
- Steps to deploy:
  1) Install WordPress on your server (upload WordPress files and create DB).
  2) Replace the 'wp-content' folder in your WordPress install with the one from this package.
  3) In WP Admin -> Plugins, activate 'Spare Parts Catalog (Starter)' and the theme 'SpareParts Theme' under Appearance -> Themes.
  4) Go to Settings -> Spare Parts Catalog and set your WhatsApp number (digits only, e.g., 911234567890).
  5) Import sample-content.xml: Tools -> Import -> WordPress (install importer if needed) and import authors/media as desired.
  6) Configure permalinks to 'Post name' for clean URLs.
  7) Configure Contact form plugin of your choice (WPForms Lite) and add Google Maps iframe to Contact page.
  8) Set up HTTPS (Let’s Encrypt) and server caching (Nginx/Apache or host control panel).
  9) Run Lighthouse/GTmetrix and follow optimization steps in the README in the plugin.

Notes:
- No premium plugins used. All components are free/GPL-friendly.
- If you want a packaged full WordPress archive (core + wp-content + DB dump), provide confirmation and I will generate a zip. Note: I cannot fetch WordPress core automatically in this environment.

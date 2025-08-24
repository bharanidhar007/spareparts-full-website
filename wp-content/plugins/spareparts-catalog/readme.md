# Spare Parts Catalog (Starter)

A lightweight, theme-agnostic WordPress plugin to publish a **product catalog (no cart/checkout)** for a spare-parts company. Includes:
- Custom Post Type: `spare_part`
- Taxonomy: `part_category` (hierarchical)
- Custom attributes via native meta fields (code, model, brand, height, width)
- Archive filtering (category, code, model, brand)
- **WhatsApp inquiry button** with dynamic, pre-filled message
- Basic Product schema on single pages
- MU plugin for basic hardening/performance

## Install

1) Extract the `wp-content` folder into your WordPress root so paths match:
```
/wp-content/plugins/spareparts-catalog
/wp-content/mu-plugins/spareparts-hardening.php
```
2) Activate **Spare Parts Catalog (Starter)** in **Plugins**.
3) Go to **Settings → Spare Parts Catalog** and set your **WhatsApp Business number** (digits only, e.g., `911234567890`) and optional template.
4) Create categories under **Spare Parts → Part Categories**.
5) Add your products under **Spare Parts → Add New**.
6) Visit the catalog at: `https://your-site.com/spare-parts/`.

## Shortcode
Insert a button anywhere (page, product content, widget):
```
[sp_whatsapp_button label="Send Inquiry via WhatsApp"]
```

## Theme overrides
The plugin ships with simple templates. Your theme can override by adding files into your theme directory:
```
/your-theme/spareparts/archive-spare_part.php
/your-theme/spareparts/single-spare_part.php
```

## Notes
- This is intentionally minimal and **free-license friendly**. Enhance search with plugins like **Relevanssi (free)** or add faceted filters with **Search & Filter (free)** if needed.
- Keep product images optimized; the MU plugin sets compression and long cache headers.

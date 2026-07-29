# Qrichlaty WordPress theme

Current implementation: **v0.19.1 — complete landing page, WooCommerce multi-pack COD ordering, delivery pricing, protected thank-you page, product video showcase, FAQ, and editable footer details**.

The reviewed header uses flat, shadow-free buttons and a three-line mobile menu trigger.

The Hero content and image are editable under **Appearance → Qrichlaty → Hero**. Upload a 1600 × 1200px image with the primary subject toward the right side. The live site uses a flat `#FEFBF6` background and crops the image from `center right`.

The overlapping Benefits Bar is editable under **Appearance → Qrichlaty → Barre des avantages**. Each icon slot accepts a transparent 128 × 128px PNG.

The Packs section is editable under **Appearance → Qrichlaty → Nos Packs**. Select three variable WooCommerce products using the global `pa_poids` attribute. Names, descriptions, prices, stock, featured images, galleries, and visible product attributes come directly from WooCommerce.

The quick order is a two-step guest flow. Buyers can add more than one pack, choose a delivery zone, see the final total, and create a real WooCommerce Cash on Delivery order. The primary confirmation redirects to a protected thank-you page; WhatsApp remains a separate secondary option.

The Story section is editable under **Appearance → Qrichlaty → Histoire et tradition**, including its 1400 × 1000px image, decorative slots, and four heritage highlights.

## Theme installation

1. Copy the `qrichlaty` directory to `wp-content/themes/` or zip that directory and upload it through **Appearance → Themes**.
2. Activate **Qrichlaty**.
3. Open **Appearance → Qrichlaty** to upload artwork, enter the WhatsApp number, verify delivery fees/timings, edit the FAQ, and add footer contact/policy links.
4. Optionally assign a menu to **Navigation principale**. Without one, the theme renders the reference navigation automatically.

The WhatsApp number must include the country code and contain digits only, for example `2126XXXXXXXX`. WhatsApp buttons stay inert until it is configured; the WooCommerce order form continues to work independently.

## WooCommerce product details

Each selected product should be variable and use `pa_poids` terms such as `0.5 kg`, `1 kg`, and `2.5 kg`. Add at least three genuine product photos through the featured image and product gallery. The expandable “Détails du pack” panel uses the WooCommerce long description and visible attributes, so add verified composition, ingredients, allergens, conservation, packaging, and serving information there.

Testimonials are hidden by default. They appear only after genuine quotes are entered and the verification checkbox is enabled under **Appearance → Qrichlaty → Témoignages**.

The optional **Qrichlaty en images** section is configured under **Appearance → Qrichlaty → Vidéos produits**. Add up to three vertical MP4 videos and separate poster images. Videos never autoplay; visitors start them explicitly. Until real videos are uploaded, the frontend shows simple labeled placeholders so the section layout can be reviewed.

## Local WordPress preview

The included `.wp-env.json` mounts the theme and installs WooCommerce. Node.js LTS and Docker Desktop are installed on this workstation.

```text
npm install
npm run wp-env:start
```

WordPress will then be available at `http://localhost:8888`.

The development environment is currently initialized with the Qrichlaty theme and WooCommerce active. PHP and WP-CLI run inside Docker, so no separate native PHP installation is required.

Stop the environment when it is not needed:

```text
npm run wp-env:stop
```

## Dependency-free checkpoint preview

Open `preview/checkpoint-01.html` in a browser. It uses the real theme stylesheet and navigation script; WordPress remains the source of truth for templates and settings. Captures prefixed with `local-` are rendered from the live WordPress instance.

## Graphic slots

| Asset | Display size | Recommended export |
|---|---:|---:|
| Header logo | 180 × 60px | 600 × 200px transparent PNG |
| WhatsApp icon | 22 × 22px | SVG or 128 × 128px PNG |
| Hero image | About 690 × 560px on desktop | 1600 × 1200px, 4:3 |
| Hero decorative mini graphics | 20–24px | SVG or 128 × 128px PNG |
| Product gallery image | About 340 × 255px | 1600 × 1200px, 4:3 |
| Product card badge icon | 26 × 26px | 128 × 128px transparent PNG |
| Product reel video | About 250 × 444px on desktop | 1080 × 1920px MP4, 6–15 seconds, ideally under 5MB |
| Product reel poster | Same frame as reel video | 720 × 1280px WebP or JPEG |
| Story image | About 500 × 357px | 1400 × 1000px, 7:5 |
| Story feature icons | 42 × 42px | 128 × 128px transparent PNG |

# Qrichlaty WordPress theme

Current implementation: **Checkpoint 5 — theme foundation, sticky header, Hero, Benefits Bar, WooCommerce Packs, and Story**.

The reviewed header uses flat, shadow-free buttons and a three-line mobile menu trigger.

The Hero content and image are editable under **Appearance → Qrichlaty → Hero**. Upload a 1600 × 1200px image with the primary subject toward the right side. The live site uses a flat `#FEFBF6` background and crops the image from `center right`.

The overlapping Benefits Bar is editable under **Appearance → Qrichlaty → Barre des avantages**. Each icon slot accepts a transparent 128 × 128px PNG.

The Packs section is editable under **Appearance → Qrichlaty → Nos Packs**. Select three variable WooCommerce products using the global `pa_poids` attribute. Product names, descriptions, prices, availability, and featured images then come directly from WooCommerce.

The Story section is editable under **Appearance → Qrichlaty → Histoire et tradition**, including its 1400 × 1000px image, decorative slots, and four heritage highlights.

## Theme installation

1. Copy the `qrichlaty` directory to `wp-content/themes/` or zip that directory and upload it through **Appearance → Themes**.
2. Activate **Qrichlaty**.
3. Open **Appearance → Qrichlaty** to upload the header logo and enter the WhatsApp number.
4. Optionally assign a menu to **Navigation principale**. Without one, the theme renders the reference navigation automatically.

The WhatsApp number must include the country code and contain digits only, for example `2126XXXXXXXX`. The CTA stays inert until a number is configured.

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

## Graphic slot for this checkpoint

| Asset | Display size | Recommended export |
|---|---:|---:|
| Header logo | 180 × 60px | 600 × 200px transparent PNG |
| WhatsApp icon | 22 × 22px | SVG or 128 × 128px PNG |
| Hero image | About 690 × 560px on desktop | 1600 × 1200px, 4:3 |
| Hero decorative mini graphics | 20–24px | SVG or 128 × 128px PNG |
| Product card image | About 340 × 142px | 1200 × 500px |
| Product card badge icon | 26 × 26px | 128 × 128px transparent PNG |
| Story image | About 500 × 357px | 1400 × 1000px, 7:5 |
| Story feature icons | 42 × 42px | 128 × 128px transparent PNG |

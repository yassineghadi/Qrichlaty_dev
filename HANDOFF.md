# Qrichlaty Handoff

Last updated: 2026-07-29

## Project State

Repository: `https://github.com/yassineghadi/Qrichlaty_dev.git`

Main workspace on the original PC:

```text
C:\Users\YassineG\Documents\Qrichlaty
```

The WordPress theme source is in:

```text
qrichlaty/
```

Current implementation is `v0.19.1`: complete one-page WordPress/WooCommerce landing page, quick COD order flow, protected thank-you page, product video placeholders, FAQ, editable footer details, and mobile liquid-glass unfinished-order bar.

## Current Task

We were generating Instagram/social post images for Qrichlaty from the prompt pack now saved at:

```text
docs/social-post-prompts.md
```

Output folder:

```text
Qrichlat images/generated/social-posts/
```

Completed social post images:

```text
Qrichlat images/generated/social-posts/post1-hero-product.png
Qrichlat images/generated/social-posts/post2-slide1-the-knock.png
Qrichlat images/generated/social-posts/post2-slide2-nothing-suitable.png
Qrichlat images/generated/social-posts/post2-slide3-discovery.png
Qrichlat images/generated/social-posts/post2-slide4-ready-for-guests.png
Qrichlat images/generated/social-posts/post3-slide1-sealed-order.png
```

Next image to generate:

```text
Post 3 - Slide 2: Opening the Package
```

The previous generation call for that image was aborted before completion. Continue from `docs/social-post-prompts.md`.

## Image References

Tracked generated references that should be available after cloning:

```text
Qrichlat images/generated/mixed-pack/
Qrichlat images/generated/sweet-pack/
Qrichlat images/generated/salty-pack/
Qrichlat images/generated/site-assets/
Qrichlat images/generated/video-start-frames/
Qrichlat images/generated/social-posts/
```

The raw camera source folders are intentionally ignored because they are large, about 711 MB total:

```text
Qrichlat images/salty product images/
Qrichlat images/Sweet product images/
```

If the next PC needs all original photos, copy those two folders separately by USB, Drive, or another file transfer method. They are not required for continuing with the already generated social-post set, but they are useful for new high-fidelity product references.

## Docker / Local WordPress Preview

The local environment uses `@wordpress/env`, which runs WordPress and WooCommerce through Docker.

Required on a new laptop:

```text
Docker Desktop
Node.js + npm
Git
```

Setup on the new laptop:

```powershell
git clone https://github.com/yassineghadi/Qrichlaty_dev.git
cd Qrichlaty_dev
npm install
npm run wp-env:start
```

The Docker/wp-env config is:

```text
.wp-env.json
```

The local WordPress site should run on:

```text
http://localhost:8888
```

Useful commands:

```powershell
npm run wp-env:status
npm run wp-env:stop
npm run audit:site
```

If Docker is already running but the site is stale, restart:

```powershell
npm run wp-env:stop
npm run wp-env:start
```

## Theme Upload Zip

Latest rebuilt upload zip:

```text
dist/qrichlaty-v0.19.1-liquid-glass.zip
```

Upload it in WordPress via:

```text
Appearance -> Themes -> Add New -> Upload Theme
```

## Important Behavior Notes

- The mobile liquid-glass buy bar starts hidden.
- It appears only when the visitor has an unfinished quick-order basket and scrolls away from the quick-order area.
- It hides again when the visitor returns to the order form or removes all packs.
- The primary order path creates a WooCommerce COD order and redirects to the protected thank-you page.
- WhatsApp remains the secondary/manual order path.

## Suggested Prompt For New Codex Session

Paste this into a new Codex session on the other laptop:

```text
Read HANDOFF.md and continue the Qrichlaty project.
Current task: continue generating Instagram social post images from docs/social-post-prompts.md.
Start at Post 3 - Slide 2: Opening the Package.
Use the existing generated product/packaging references under Qrichlat images/generated.
Keep the premium Moroccan Qrichlaty style and save outputs into Qrichlat images/generated/social-posts.
```

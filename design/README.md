# Yummy visual assets

This folder contains generated visual references and starter food-photo assets for the Yummy Laravel recipe catalog.

## Contents
- `yummy-design-system.png` — generated design-system board based on `DESIGN.md`.
- `yummy-ui-mockup-showcase.png` — generated multi-screen UI/UX reference.
- `images/recipes/` — illustrative recipe photographs cropped from the generated mockup collage. Replace these with full-resolution licensed/generated originals before production.
- `images/branding/yummy-brand-reference.jpg` — temporary brand/logo visual reference crop. Recreate the logo as a proper SVG for production rather than using this crop.

## Suggested Laravel placement
Copy recipe images into `storage/app/public/recipes/` and save their relative paths (for example `recipes/creamy-tuscan-pasta.jpg`) in the `recipes.image` column. Run `php artisan storage:link` so files on the public disk can be served.

These are visual starter assets, not an automatically integrated Laravel feature.

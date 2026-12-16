# Yummy — Design System & UI/UX Specification

> **Purpose:** This document is the single source of truth for the visual design and frontend implementation of Yummy.
>
> **Visual authority:** `design/references/yummy-design-system.webp` and the selected page mockups in `design/references/`.
>
> **Implementation standard:** Laravel Blade + Tailwind CSS. Use Tailwind utility classes for layout, spacing, typography, color, borders, shadows, and responsive behavior. Do not introduce Bootstrap or a second CSS framework.

---

## 1. Product and Brand

### Product identity

- **Application name:** Yummy
- **Tagline:** Discover · Cook · Enjoy
- **Product description:** Your personal recipe catalog.
- **Visual direction:** Modern Editorial Cookbook — warm, appetizing, friendly, clean, and easy to scan.

Yummy should feel like a thoughtfully designed digital cookbook, not a generic admin dashboard. Food photography, warm neutral surfaces, editorial serif headings, and terracotta actions are the defining visual characteristics.

### Brand mark

- Use the supplied Yummy logo artwork from `design/assets/images/branding/yummy-logo.svg` when available.
- The mark combines a chef-hat / cooking utensil symbol with the Yummy wordmark.
- Prefer the original SVG asset over recreating the logo with text and a generic icon.
- Keep the logo in its original terracotta color. Do not stretch, skew, recolor, or add effects to it.
- Provide meaningful alternative text, e.g. `alt="Yummy"` when the logo is informative.
- The compact header logo should remain legible at desktop and mobile sizes.

### Brand usage

- Primary brand color: Terracotta `#D95D39`.
- Brand backgrounds: Warm Alabaster `#FAF9F6` and White `#FFFFFF`.
- Headings: Playfair Display.
- Interface text: Inter.
- Keep the visual tone warm and editorial. Avoid cold, overly technical dashboard styling, excessive gradients, and heavy shadows.

---

## 2. Color Palette

Use these exact design-system colors. Do not substitute nearby Tailwind default colors when the named Yummy token is available.

| Token | Name | Hex | Intended use |
|---|---|---:|---|
| `yummy-primary` | Primary Terracotta | `#D95D39` | Primary buttons, active states, logo accents, links |
| `yummy-primary-hover` | Deep Terracotta | `#B84727` | Hover and pressed state for primary actions |
| `yummy-background` | Warm Alabaster | `#FAF9F6` | Main page background |
| `yummy-surface` | White | `#FFFFFF` | Cards, forms, navbar, dialogs |
| `yummy-border` | Soft Sand | `#E5E0D8` | Borders, input outlines, dividers |
| `yummy-text` | Charcoal | `#1E293B` | Headings and primary text |
| `yummy-muted` | Slate | `#64748B` | Secondary text, labels, helper text |
| `yummy-danger` | Red | `#DC2626` | Destructive actions and error emphasis |

### Category badge colors

Category pills use soft pastel backgrounds and dark readable text. They identify the meal category, not the recipe difficulty.

| Category | Suggested background | Text |
|---|---|---|
| Breakfast | `#FCE8C8` | `#713F12` |
| Lunch | `#FDE7C3` | `#713F12` |
| Dinner | `#E9E3F8` | `#44336B` |
| Dessert | `#FCE1E1` | `#7F1D1D` |

### Difficulty badge colors

| Difficulty | Background | Text |
|---|---|---|
| Easy | `#DCFCE7` | `#166534` |
| Medium | `#FEF3C7` | `#92400E` |
| Hard | `#FEE2E2` | `#991B1B` |

### Feedback colors

| State | Background | Border | Text / icon |
|---|---|---|---|
| Success | `#ECFDF5` | `#A7F3D0` | `#065F46` |
| Error | `#FEF2F2` | `#FCA5A5` | `#B91C1C` |
| Warning (if needed) | `#FFFBEB` | `#FDE68A` | `#92400E` |

### Tailwind color tokens

Expose the palette as named Tailwind theme colors so templates can use semantic classes such as `bg-yummy-background`, `text-yummy-text`, `border-yummy-border`, and `bg-yummy-primary`.

**Tailwind version rule:** First inspect `package.json` and the existing Tailwind setup. Use the configuration format supported by the installed Tailwind major version. Do not blindly replace an existing config file or mix Tailwind v3 and v4 configuration syntax.

For Tailwind v3, add equivalent semantic colors under `theme.extend.colors` in the existing `tailwind.config.js` or `tailwind.config.ts`. For Tailwind v4, expose the equivalent tokens using the project's existing CSS-first theme configuration (`@theme`). Preserve all existing project configuration.

---

## 3. Typography

### Font families

- **Display / headings:** `Playfair Display`, serif.
- **Body / interface:** `Inter`, sans-serif.

Load the fonts using the project's existing font-loading approach. Provide sensible serif and sans-serif fallbacks. Avoid loading duplicate font files or adding a second font provider if fonts are already configured.

### Type scale

| Element | Font | Size | Weight | Line height |
|---|---|---:|---:|---:|
| Page H1 | Playfair Display | 32px | 700 | 1.2 |
| Section H2 | Playfair Display | 24px | 700 | 1.25 |
| Recipe card title | Playfair Display | 20px | 700 | 1.3 |
| Recipe detail title | Playfair Display | 32–40px | 700 | 1.15 |
| Body / instructions | Inter | 16px | 400 | 1.6–1.7 |
| Form labels | Inter | 14px | 600 | 1.4 |
| Buttons | Inter | 14px | 600 | 1.4 |
| Category / difficulty pills | Inter | 12px | 600 | 1.3 |
| Helper / metadata | Inter | 12–14px | 400–500 | 1.4 |

### Tailwind usage

Use the semantic font families and sizes consistently:

- Headings: `font-display`
- Body and controls: `font-sans`
- Page title: `font-display text-[32px] font-bold leading-[1.2]`
- Card title: `font-display text-xl font-bold leading-[1.3]`
- Body: `font-sans text-base leading-relaxed`
- Labels: `font-sans text-sm font-semibold`

If the project uses different font-family token names already, extend or reuse them rather than creating duplicate definitions.

---

## 4. Components

All components must be implemented as real, accessible HTML and Blade components. Do not use screenshots of controls as buttons or form elements.

Use shared Blade components/partials where appropriate so the same styles and behavior are reused across pages. Check for existing components before creating duplicates.

### 4.1 Primary button — Add / Save / Update

**Appearance:** Solid terracotta fill, white text, rounded corners, optional leading icon. This is the main call to action in the design-system reference.

**Tailwind utility direction:**

```html
inline-flex items-center justify-center gap-2
rounded-lg bg-yummy-primary px-5 py-3
text-sm font-semibold text-white
shadow-sm transition-colors
hover:bg-yummy-primary-hover
focus-visible:outline-none focus-visible:ring-2
focus-visible:ring-yummy-primary focus-visible:ring-offset-2
disabled:cursor-not-allowed disabled:opacity-50
```

Use for:
- `+ Add New Recipe`
- `Save Recipe`
- `Update Recipe`
- `Add Your First Recipe`

### 4.2 Secondary / Back button

**Appearance:** White or transparent surface, terracotta border and text, left-arrow icon. Use the same control height and corner radius as the primary button.

**Tailwind utility direction:**

```html
inline-flex items-center justify-center gap-2
rounded-lg border-2 border-yummy-primary bg-white
px-5 py-3 text-sm font-semibold text-yummy-primary
transition-colors hover:bg-orange-50
focus-visible:outline-none focus-visible:ring-2
focus-visible:ring-yummy-primary focus-visible:ring-offset-2
```

Use for:
- `Back`
- `Cancel` where a bordered action is appropriate.

### 4.3 Destructive button

**Appearance:** Solid red fill, white text, trash icon. It must be visually distinct from the primary terracotta action.

**Tailwind utility direction:**

```html
inline-flex items-center justify-center gap-2
rounded-lg bg-red-600 px-5 py-3
text-sm font-semibold text-white
transition-colors hover:bg-red-700
focus-visible:outline-none focus-visible:ring-2
focus-visible:ring-red-600 focus-visible:ring-offset-2
```

Use for confirmed destructive actions, especially the final `Delete` action in the confirmation dialog.

### 4.4 Search input

**Appearance:** White surface, subtle sand border, rounded control, search icon at the left, muted placeholder.

**Tailwind utility direction:**

```html
w-full rounded-lg border border-yummy-border bg-white
py-3 pl-10 pr-4 text-sm text-yummy-text
placeholder:text-yummy-muted
focus:border-yummy-primary focus:outline-none
focus:ring-2 focus:ring-yummy-primary/20
```

Placeholder: `Search recipes...`

### 4.5 Text input, select and textarea

**Appearance:** White surface, thin sand border, rounded corners, Inter text, clear labels above the control.

**Tailwind utility direction:**

```html
w-full rounded-lg border border-yummy-border bg-white
px-3 py-2.5 text-sm text-yummy-text
placeholder:text-yummy-muted
transition-colors
focus:border-yummy-primary focus:outline-none
focus:ring-2 focus:ring-yummy-primary/20
```

- Labels sit above their controls and use `text-sm font-semibold text-yummy-text`.
- Required fields show a small red required marker.
- Select controls use a clear chevron indicator.
- Textareas are vertically resizable only where appropriate; provide enough height for recipe instructions.
- Disabled controls must remain readable and visibly disabled.
- Every input must have a programmatically associated label.

### 4.6 Category pills

**Appearance:** Compact pastel pills with fully rounded ends. Use a distinct pastel color per category, as in the design-system image.

**Tailwind utility direction:**

```html
inline-flex items-center rounded-full
px-3 py-1.5 text-xs font-semibold
```

Apply the category-specific background and text token from the category table. Example: Breakfast uses a warm cream background; Dinner uses a soft lavender background.

### 4.7 Difficulty pills

**Appearance:** Compact, fully rounded pastel pill. Optional leading icon may be used, but the label must remain visible.

**Tailwind utility direction:**

```html
inline-flex items-center gap-1.5 rounded-full
px-3 py-1.5 text-xs font-semibold
```

Use the exact Easy / Medium / Hard semantic colors from the palette. Do not use category colors for difficulty.

### 4.8 Success alert

**Appearance:** Full-width pale green banner, green border, success icon at the left, message, and dismiss control at the right.

**Tailwind utility direction:**

```html
flex items-center gap-3 rounded-lg border
border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3
text-sm text-[#065F46]
```

Use for successful create, update, and delete operations. The dismiss control must be a real button with an accessible label.

### 4.9 Error alert

**Appearance:** Full-width pale red banner, red border, error icon, clear error heading/message, and dismiss control at the right.

**Tailwind utility direction:**

```html
flex items-start gap-3 rounded-lg border
border-[#FCA5A5] bg-[#FEF2F2] px-4 py-3
text-sm text-[#B91C1C]
```

For multiple validation errors, show a concise heading and a readable list of errors. Also display field-specific errors directly below the corresponding input.

### 4.10 Inline validation

- Invalid input: red border and visible error text below the field.
- Error text: `text-xs font-medium text-red-700`.
- Use Laravel Blade `@error('field')` to render server-side errors.
- Preserve submitted values with `old('field')`.
- Associate error text with the relevant input using `aria-describedby`; set `aria-invalid="true"` when invalid.

### 4.11 Delete confirmation dialog

- White dialog surface with rounded corners and a soft shadow.
- Red trash icon centered or prominently placed near the top.
- Playfair Display confirmation heading, e.g. `Are you sure?`
- Explain that the action cannot be undone and identify the recipe being deleted.
- Provide neutral `Cancel` and red `Delete` buttons.
- Include a close button with an accessible label.
- Use a semantic dialog implementation, manage keyboard focus, support Escape where appropriate, and return focus to the trigger after closing.
- Deletion must still be protected by server-side authorization/validation as appropriate; a client-side dialog is not a security control.
- `x-ui.confirm-dialog` names the recipe by default (`title`); pass `message` for other items, e.g. `message="Do you really want to delete this comment?"` with `confirm-label="Delete comment"`.

### 4.12 Input with icon, help text and label aside (`x-ui.input`)

`x-ui.input` accepts three optional additions, used by the account forms:

- `icon` — a Lucide icon (16px, `text-yummy-muted`) inside the left edge of the control; the input gets `pl-10`.
- `help` — muted helper text (`text-xs text-yummy-muted`) under the control, linked with `aria-describedby` (combined with the error id when invalid).
- `aside` slot — a small action on the right of the label row, e.g. `Forgot password?` (`text-yummy-primary font-semibold`).
- Password inputs never repopulate their value from old input.

### 4.13 Auth card (`x-auth.card`)

- Centered white card, `max-w-md`, `rounded-xl`, sand border, `shadow-card`, `p-6 sm:p-8`.
- Yummy logo (48px high) above the heading on `sm` and up; hidden on mobile because the header already shows it.
- Playfair Display heading (`text-[28px]`, centered) and a muted one-line subtitle.
- Full-width primary submit button with a leading icon.
- Optional footer, separated by a top border, with the alternate action (e.g. `New to Yummy? Create an account`).
- Credential errors (login) show as an error alert at the top of the card plus the inline field error; other auth forms use inline errors only (the layout's error summary is turned off with `:error-summary="false"`).

### 4.14 Account menu (`x-auth.user-menu`)

- Pill-shaped trigger with a terracotta-on-cream initials avatar, the user's first name (hidden on mobile) and a `chevron-down` icon.
- Native `<details>`/`<summary>` disclosure: keyboard accessible without JavaScript; `app.js` closes it on an outside click or Escape and returns focus to the trigger.
- Panel: name, email, role badge, then a `Log out` button (`log-out` icon) that submits a POST form.

### 4.15 Role badges

Role badges reuse the badge pill (`x-ui.badge type="role"`):

| Role | Background | Text | Token |
|---|---|---|---|
| Reader | `#F1F5F9` | `#334155` | `role-reader-*` |
| Editor | `#E9E3F8` | `#44336B` | `role-editor-*` |
| Admin | `#FCE8C8` | `#713F12` | `role-admin-*` |

### 4.16 Admin header and tabs (`x-admin.header`)

- Admins: page title `Admin` (Playfair, 32px) with a terracotta `shield-check` icon, subtitle `Manage recipes and who can edit them.`
- Editors: the same area is titled `Editor` with a `settings` icon and the subtitle `Add and edit recipes.`, so editors are never told they are admins. The browser title follows (`Admin · Recipes` / `Editor · Recipes`).
- Underlined tab nav (`aria-label="Admin sections"`): `Recipes` (`book-open`) for editors and admins; `Users` (`users`) for admins only.
- Active tab: terracotta text and a 2px terracotta bottom border, `aria-current="page"`. Each tab has a count pill (cream/terracotta when active, slate otherwise).
- Counts come from a view composer in `AppServiceProvider`; the user count is only computed for admins.

### 4.17 Admin data table

- White card (`rounded-xl`, border, `shadow-card`), header row `#FBFAF7` with 12px uppercase muted labels, rows separated by the border colour, hover row `#FDFBF8`. Visually hidden `<caption>`.
- Shown from the `md` breakpoint; below `md` each row becomes a stacked card with labelled buttons. Tablet keeps the table with horizontal scroll if needed.
- Icon-only row actions are 36px square buttons with an `aria-label` naming the item (e.g. `Edit Classic Berry Pancakes`); Delete uses the red hover and opens the existing confirmation dialog.
- Footer: `Showing X–Y of Z …` with the standard pagination links.
- Empty search: centred `search-x` icon in a cream circle, `No recipes found` / `No users found`, a short hint and a neutral `Clear search` button.

### 4.18 Avatar initials and role form

- Avatar: cream circle with up to two terracotta initials (`User::initials()`), 28px in the account menu, 36px in tables. Decorative (`aria-hidden`).
- Role form: one small form per user row (`PATCH`), a compact select with a visually hidden `Role for {name}` label and a neutral small `Save` button (`check`). Works without JavaScript.
- The signed-in admin's row shows a `You` pill and the muted text `You can't change your own role.` instead of a form.

### 4.19 Rating summary (`x-recipes.rating-summary`)

- Five Lucide `star` icons: filled terracotta (`fill-current text-yummy-primary`) up to the average rounded to the nearest half (a half star is a filled star clipped to 50% over an empty one); empty stars use the `star-empty` token (`#D6CFC4`).
- Average to one decimal in `text-yummy-text font-semibold`, then the count: `(12)` on cards (`size="sm"`, 16px stars) or `· 12 ratings` on the details page (`size="lg"`, 20px stars).
- One accessible label for the whole summary: `role="img"` with `aria-label="Rated 4.5 out of 5 from 12 ratings"`.
- No ratings: empty stars (decorative) and the muted text `No ratings yet`.

### 4.20 Rating panel and star input (`x-recipes.rating-panel`)

- White panel (`rounded-xl`, border, `shadow-card`) titled `Rate this recipe` (Playfair, 24px), `id="rate"` with `scroll-mt-24` so the sticky header does not cover it.
- Star input: a `<fieldset>` with a visually hidden `Your rating` legend and five visually hidden radio buttons in natural 1→5 order, each with a star label announced as `1 star` … `5 stars`. Works without JavaScript; arrow keys move between stars.
- Styling lives in `resources/css/app.css` (`.star-input`): the checked star and those before it are filled (`:has()`), hovering previews up to the pointer, keyboard focus shows a terracotta outline. Stars are 32px (36px on mobile).
- Not rated yet: subtitle `Tried it? Let others know how it turned out.` and a primary `Save rating` button (`check`).
- Rated: a cream pill `Your rating: 4 stars` (filled star), the user's star preselected, `Update rating`, and a muted `Remove my rating` text button (`x`, red on hover) in its own DELETE form.
- Guest: a muted line `Log in to rate this recipe and help other cooks.` and a neutral small `Log in to rate` button (`log-in`) that returns to `#rate` after logging in.
- Validation: inline error `Choose a rating from 1 to 5 stars.` under the stars (`circle-alert`), linked to the fieldset with `aria-describedby`.

### 4.21 Comments section (`x-recipes.comments`)

- White panel like the rating panel, `id="comments"` with `scroll-mt-24`; heading `Comments` (Playfair, 24px) with a terracotta `message-circle` icon and a slate count pill.
- **Form** (signed in): 36px avatar (hidden on mobile), visible label `Add a comment`, 3-row resizable textarea (placeholder `Share a tip, a swap or how it turned out…`, `maxlength="1000"`), help text `Up to 1,000 characters.` and a primary `Post comment` button (`send`), full width on mobile.
- **Guest:** the muted line `Log in to join the conversation.` and a neutral small `Log in to comment` button (`log-in`) that returns to `#comments` after logging in.
- **List:** `<ol>` newest first, 10 per page (`comments_page`, links keep `#comments`). Each item: avatar initials, name, optional cream `Recipe author` pill, relative time in a `<time>` element (exact date in `title`), `· edited` after a change, then the text (15px, line breaks kept, HTML escaped, links not made clickable).
- **Actions:** small muted text buttons under the text: `Edit` (`pencil`, author only) links to `?edit_comment={id}#comment-{id}`, which renders that comment as a form with `Cancel` / `Save changes` (`check`); `Delete` (`trash-2`, red on hover; the author or an admin) opens the confirmation dialog.
- A comment you just posted is highlighted with a `#FFFBF7` background.
- **Empty:** cream circle with `message-circle`, `No comments yet` (Playfair, 20px) and `Be the first to share a tip or how it turned out.`
- **Validation:** inline errors under the textarea (`Please write a comment before posting.`, `Comments can be up to 1,000 characters.`); edit errors use their own error bag so they show only on the comment being edited.

### 4.22 Favorite button (`x-recipes.favorite-button`)

- `variant="icon"` (recipe cards): 40px round white button (`bg-white/90`, soft shadow) in the photo's top-right corner. Outline `heart` = not saved; filled terracotta heart (`fill-current text-yummy-primary`) = saved.
- `variant="pill"` (details page, beside the badges): rounded-full bordered button `Save to favorites`; saved state is cream (`#FBF3EA`, border `#F2D3C6`) with a filled heart and the text `Saved`.
- Signed in: a small POST/DELETE form whose button has `aria-pressed` and a label naming the recipe (`Save Grilled Steak to favorites` / `Remove Grilled Steak from favorites`). Guests get a link with the same label that sends them to log in and back to the recipe.
- After toggling, the user returns to the same page at the card (`#recipe-{id}`, cards use `scroll-mt-24`) with `Saved to your favorites.` / `Removed from your favorites.`

---

## 5. Spacing, Shape and Elevation

### Spacing scale

Use a 4px base grid. The design-system reference demonstrates these spacing steps:

| Token | Value | Tailwind direction |
|---|---:|---|
| `space-1` | 4px | `1` |
| `space-2` | 8px | `2` |
| `space-4` | 16px | `4` |
| `space-6` | 24px | `6` |
| `space-8` | 32px | `8` |
| `space-12` | 48px | `12` |

Use consistent spacing rather than arbitrary one-off values. Smaller 4px and 8px gaps are appropriate inside compact controls; 16px and 24px gaps are typical between form fields and card sections; 32px and 48px are for larger page-level separation.

### Border radius

| Component | Radius | Tailwind direction |
|---|---:|---|
| Recipe cards / major panels | 12px | `rounded-xl` |
| Inputs / buttons / alerts | 8px | `rounded-lg` |
| Pills / badges | 9999px | `rounded-full` |
| Small icon containers | 8px | `rounded-lg` |

### Borders and shadows

- Standard border: `1px solid #E5E0D8` (`border-yummy-border`).
- Card shadow: `0 2px 8px rgba(30, 41, 59, 0.05)`.
- Hover shadow: `0 8px 20px rgba(30, 41, 59, 0.08)`.
- Prefer subtle borders and restrained shadows. Avoid strong black shadows and excessive elevation.

If exact shadows are not already represented in Tailwind, define reusable project-level shadow tokens using the installed Tailwind version's supported configuration.

### Layout widths and responsive grid

- Main content: centered, fluid container with comfortable horizontal padding.
- Desktop catalog: 3 columns.
- Tablet catalog: 2 columns.
- Mobile catalog: 1 column.
- Recipe detail: readable centered content width; allow the hero image to use the available content width.
- Create/edit forms: use the two-column composition shown in the selected mockup on wide screens; stack the image and fields vertically on narrow screens.
- Use responsive Tailwind breakpoints, e.g. `grid-cols-1 md:grid-cols-2 xl:grid-cols-3`, adapting the exact breakpoint to the available content width.

---

## 6. Iconography

### Icon library

Use **Lucide** outline icons consistently. Do not mix Lucide with Heroicons or emoji as interface icons.

- Use consistent Lucide outline icons throughout Yummy.
- Default stroke width: 2px.
- Standard size: 18–20px.
- Small size: 16px.
- Large size: 24–32px.
- Use Tailwind CSS for icon sizing, colors and alignment.
- Do not use emoji as UI icons.
- Do not mix Lucide with Heroicons or other icon libraries.
- Use accessible labels for icon-only buttons.
- Use consistent Lucide outline icons throughout Yummy.
- Default stroke width: approximately 1.5–2px.
- Standard control icon size: 16–20px.
- Larger feature/empty-state icons: 24–32px.
- Icons must align optically with adjacent text.
- Decorative icons should be hidden from assistive technology; meaningful icon-only buttons require accessible labels.

### Required icon mapping

| Purpose | Lucide icon |
|---|---|
| Preparation time | `clock` |
| Brand / cooking | Use supplied Yummy logo asset; otherwise `chef-hat` as a fallback |
| Category | `tag` |
| Edit | `pencil` |
| Delete | `trash-2` |
| Add / Create | `plus` |
| Back | `arrow-left` |
| Search | `search` |
| Success | `circle-check` |
| Error | `circle-alert` |
| Close / dismiss | `x` |
| View recipe | `eye` |
| Upload image | `cloud-upload` or `image-plus` |
| Change image | `image` |
| Log in | `log-in` |
| Log out | `log-out` |
| Register / create account | `user-plus` |
| Name field | `user` |
| Email field / send email | `mail` |
| Password field | `lock` |
| Reset password | `key-round` |
| Admin area | `shield-check` |
| Editor area (same pages, signed in as editor) | `settings` |
| Admin recipes tab | `book-open` |
| Users / admin users tab | `users` |
| No search results | `search-x` |
| Save role | `check` |
| Rating stars / your rating | `star` (filled with `fill-current` when active) |
| Save / update rating | `check` |
| Remove my rating | `x` |
| Comments / comment count | `message-circle` |
| Post comment | `send` |
| Favorites / save recipe | `heart` (filled with `fill-current` when saved) |
| Browse recipes | `book-open` |

Inspect existing dependencies before installing Lucide. Use the appropriate Lucide integration for the existing Laravel and frontend setup.

The Yummy brand logo must use the supplied logo asset, not a generic chef icon.

---

## 7. Recipe Card

The recipe card is a core Yummy component. It should match the right-hand Recipe Card specimen in the design-system reference and the cards shown in the selected catalog mockup.

### Structure

1. White card surface with a subtle sand border and soft shadow.
2. Large food photograph at the top.
3. Category and difficulty pills below or overlaid on the image only if the selected page reference calls for it. Never bake labels into the food image itself.
4. Recipe title in Playfair Display.
5. Preparation time with a clock icon.
6. Optional short recipe description in Inter.
7. Divider above the footer actions.
8. Footer actions: View, Edit, Delete.

### Appearance

- Card background: `#FFFFFF`.
- Border: `#E5E0D8`.
- Radius: 12px (`rounded-xl`).
- Shadow: subtle card shadow from the spacing/shape section.
- Image: full card width, consistent aspect ratio across all cards, `object-cover`.
- Keep the image free of text, category labels, difficulty tags, and watermarks. Render all metadata as real HTML overlays or content elements.
- Title: Playfair Display, 20px, bold.
- Metadata and description: Inter.
- Footer actions use Lucide icons and text labels; Delete uses the danger color.

### Tailwind utility direction

```html
overflow-hidden rounded-xl border border-yummy-border
bg-white shadow-sm transition-shadow
hover:shadow-[0_8px_20px_rgba(30,41,59,0.08)]
```

Image direction:

```html
aspect-[4/3] w-full object-cover
```

Card body direction:

```html
flex flex-col gap-3 p-4
```

### Image behavior

- Use the uploaded recipe image when one exists.
- Use a consistent fallback image/placeholder when no image exists.
- Provide descriptive `alt` text based on the recipe title.
- Avoid stretching images; use `object-cover`.
- Keep image dimensions consistent across the catalog grid to prevent layout shifts.

---

## 8. Brand and Decorative Imagery

- Use the Yummy logo from `design/assets/images/branding/`.
- Use food photography from `design/assets/images/recipes/` as sample/reference content.
- Use the empty-catalog illustration from `design/assets/images/illustrations/` if available.
- Decorative food illustrations should be subtle and must not compete with recipe content or controls.
- Food photographs should be bright, appetizing, natural, and editorial in style.
- Do not use photos with baked-in category/difficulty labels, UI controls, watermarks, or text.
- Keep all imagery responsive and correctly cropped.

---

## 9. View-by-View UI/UX Specification

The selected screenshots in `design/references/` are the visual references for these screens. Match their hierarchy, proportions, spacing, colors, and interaction states.

### 9.1 Shared application layout

- Warm Alabaster page background.
- White top navigation bar with subtle bottom border.
- Yummy logo/wordmark on the left.
- Navigation links such as Home and About where included in the selected reference.
- Primary `+ Add New Recipe` action in the header.
- Main content area with responsive page padding.
- Flash success/error messages near the top of the content.
- Consistent typography and reusable controls across all views.

### 9.2 Recipe catalog — `recipes/index.blade.php`

- Page heading: `Our Recipe Collection`.
- Supporting text: `Discover delicious recipes for every occasion`.
- Show a dismissible success/error banner when applicable.
- Search input with search icon.
- Category filter pills: All, Breakfast, Lunch, Dinner, Dessert.
- Responsive recipe card grid: 3 columns on wide desktop, 2 on tablet, 1 on mobile.
- Each card includes food photography, category, difficulty, title, prep time, short description, and View/Edit/Delete actions.
- Provide a friendly empty state with illustration, explanatory text, and `Add New Recipe` action.
- Search/filter controls must be functional, keyboard accessible, and preserve a clear active state.

### 9.3 Recipe details — `recipes/show.blade.php`

- Back to Recipes navigation.
- Large, prominent food image.
- Category and difficulty pills.
- Large Playfair Display recipe title.
- Prep time with clock icon.
- Description and clearly structured ingredients/instructions where the data model supports them.
- Edit and Delete actions.
- Keep reading width comfortable and preserve instruction line breaks.
- Do not invent fields that do not exist in the application's current data model; reflect the actual schema.

### 9.4 Add recipe — `recipes/create.blade.php`

Match the selected Add New Recipe mockup.

- Heading: `Add New Recipe`.
- Supporting line: `Share your favorite dish with the community`.
- Desktop layout: image upload panel on the left and form fields on the right.
- Image upload panel includes upload icon, drag-and-drop guidance, browse action, and supported file/size guidance based on actual server validation.
- Show a preview after the user selects an image.
- Form fields: Title, Category, Prep Time (minutes), Difficulty, Instructions.
- Required markers are visible.
- Category and difficulty are select controls styled to match the system.
- Instructions textarea has enough height for multi-line content.
- Footer actions: Cancel and Save Recipe.
- On mobile, stack image upload and fields in a single column.

### 9.5 Edit recipe — `recipes/edit.blade.php`

Match the selected Edit Recipe mockup.

- Heading: `Edit Recipe`.
- Supporting line: `Update the recipe details`.
- Show the current image preview.
- Provide a clearly labeled Change Image action.
- Prepopulate all fields with current recipe values.
- Preserve old submitted values after validation failure.
- Footer actions: Cancel and Update Recipe.
- Stack the two-column layout on mobile.

### 9.6 Delete confirmation

- Use the confirmation dialog specified in Components.
- Show the recipe title in the confirmation message.
- Require an explicit confirmation before submitting the delete action.
- Ensure the dialog is usable with keyboard and assistive technology.

### 9.6a Header by role and account pages

Reference: `design/references/auth-and-header.html`.

- **Guest header:** Home, `Log in` text link (`log-in` icon; icon-only with an accessible label on mobile) and a small primary `Register` button (`user-plus`).
- **Reader header:** Home and the account menu. No `Add New Recipe`; recipe cards and details show View only.
- **Editor / Admin header:** `Add New Recipe` plus the account menu. Edit actions are shown to editors and admins on every recipe. Delete actions are shown to admins on every recipe and to editors only on recipes they wrote (recipes with no author are admin-only).
- **Log in** (`auth/login.blade.php`): heading `Welcome back`, subtitle `Log in to rate, comment on and save your favorite recipes.`, Email, Password with `Forgot password?`, `Remember me`, `Log in` button, footer link to Register.
- **Register** (`auth/register.blade.php`): heading `Join Yummy`, Name, Email, Password (help: `At least 8 characters.`), Confirm password, `Create account` button, footer link to Log in.
- **Forgot password** (`auth/forgot-password.blade.php`): Email and `Email reset link`; success alert after sending; `Back to log in` footer.
- **Reset password** (`auth/reset-password.blade.php`): Email (prefilled), New password, Confirm new password, `Reset password` (`key-round` icon).

### 9.6b Admin area — `admin/recipes/index.blade.php`, `admin/users/index.blade.php`

Reference: `design/references/admin-area.html`.

- **Header link:** admins see an `Admin` nav link (`shield-check`), editors see `Editor` (`settings`), after Home and active on any `admin.*` page; on mobile it is an icon-only link labelled `Admin` / `Editor`.
- **`/admin`** redirects to `/admin/recipes`. Guests are sent to log in; readers get 403; `/admin/users` is admin-only (403 for editors).
- **Recipes tab:** search by title + `Add New Recipe`; table columns Recipe (thumbnail, title, prep time), Category, Difficulty, Author (`—` when none), Updated, Actions (View, Edit, Delete — Delete on every row for admins, on their own recipes for editors). Deleting from here returns to the same admin page.
- **Users tab:** search by name or email, role filter (`All roles`, Reader, Editor, Admin) and `Filter`; columns User (avatar, name, email), Role, Recipes, Joined, Change role.
- Success and error flashes use the standard alerts (e.g. `Maria Cook is now an Editor.`, `You cannot change your own role.`).

### 9.6c Star ratings — recipe cards and `recipes/show.blade.php`

Reference: `design/references/recipe-rating.html`.

- **Cards:** the rating summary sits between the title and the prep time.
- **Details:** the summary (large) sits beside the prep time; the rating panel follows the Instructions section.
- Any signed-in user (reader, editor or admin) may rate; one rating per user per recipe, saving again replaces it. Flash messages: `Thanks! You rated this recipe 4 stars.` and `Your rating was removed.`

### 9.6d Comments — `recipes/show.blade.php`

Reference: `design/references/recipe-comments.html`.

- A `N comments` link (`message-circle`) beside the prep time and rating jumps to `#comments`.
- The comments section follows the rating panel.
- Any signed-in user may comment; only the author may edit; the author or an admin may delete. Editors have no extra comment rights.
- Flash messages: `Your comment was posted.`, `Your comment was updated.`, `The comment was deleted.`

### 9.6e Favorites — cards, `recipes/show.blade.php`, `favorites/index.blade.php`

Reference: `design/references/favorites.html`.

- **Header:** signed-in users see a `Favorites` nav link (`heart`) after Home; below `md` it is an icon-only link labelled `Favorites`. The text nav (Home, Favorites, Admin/Editor) shows from `md` up so the header does not overflow on small tablets.
- **My Favorites** (`/favorites`, signed in only): heading `My Favorites`, subtitle `Recipes you've saved to cook again.`, count `N saved recipes`, the standard recipe card grid (most recently saved first, 9 per page). Empty state: `heart` in a cream circle, `No favorites yet`, `Tap the heart on any recipe to save it here.` and a primary `Browse recipes` button.
- Each user sees only their own favorites; saving twice keeps one favorite.

### 9.7 Feedback states

Implement and visually verify:
- Successful recipe creation.
- Successful recipe update.
- Successful recipe deletion.
- Validation summary error.
- Inline field validation error.
- Empty recipe catalog.
- Image upload preview and upload validation error.

---

## 10. Tailwind CSS Implementation Rules

1. Use Tailwind CSS for all normal UI styling.
2. Before changing configuration, inspect the installed Tailwind version and existing Vite/CSS setup.
3. Extend the existing theme; do not overwrite project configuration.
4. Use semantic color and font tokens rather than repeating raw hex values throughout Blade templates.
5. Prefer reusable Blade components for repeated UI patterns, for example:
   - `x-ui.button`
   - `x-ui.input`
   - `x-ui.select`
   - `x-ui.textarea`
   - `x-ui.badge`
   - `x-ui.alert`
   - `x-recipes.card`
   - `x-ui.confirm-dialog`
6. Component APIs should expose meaningful variants such as `primary`, `secondary`, `danger`, `success`, `error`, `category`, and `difficulty`.
7. Keep component behavior and accessibility in the component implementation; do not create decorative controls that do nothing.
8. Avoid large blocks of custom CSS when a Tailwind utility or reusable component can express the design.
9. Use a small amount of custom CSS only for brand-specific assets, complex reusable effects, or styles that are impractical as utilities.
10. Do not use `@apply` as a default substitute for utility classes. Use it only when it materially improves a reusable stylesheet abstraction.
11. Do not add a new UI framework or icon library without checking the current dependencies and getting approval if a dependency change is required.
12. Ensure responsive layouts and visible keyboard focus states.

---

## 11. Accessibility and Interaction

- Use semantic HTML elements and correct heading order.
- Every form field must have a visible, associated label.
- Required and invalid states must not rely on color alone.
- Buttons and links must have clear labels and visible focus indicators.
- Icon-only controls must have accessible names.
- Images must have meaningful alt text, or empty alt text when purely decorative.
- Maintain sufficient text/background contrast.
- Ensure dialogs manage focus and keyboard interaction.
- Use real buttons for actions and anchors for navigation.
- Provide disabled, hover, focus, active, loading, success, and error states where relevant.

---

## 12. Design References and Asset Directory

Keep visual references and static design assets in the repository under `design/`.

```text
design/
├── references/
│   ├── home.webp
│   ├── add-recipe.webp
│   ├── edit-recipe.webp
│   ├── view-recipe.webp
│   ├── delete-recipe.webp
│   ├── error-pop-up.webp
│   ├── successful-pop-up.webp
│   ├── no-recipe-found.webp
│   └── yummy-design-system.webp
│
└── assets/
    ├── images/
    │   ├── recipes/
    │   ├── branding/
    │   └── illustrations/
    ├── icons/
    └── styles/
        └── design-tokens.css
```

The file names above describe the intended organization. If a reference or asset has a different existing filename, preserve it or update the reference consistently; do not silently assume a missing file exists.

### Asset vs runtime upload distinction

- `design/assets/` contains design references, brand artwork, sample photography, icons, and design tokens used during implementation.
- Actual user-uploaded recipe images belong in Laravel's configured runtime storage (for example, the public storage disk), not in the design reference directory.
- Never treat a screenshot of a button, input, or card as the actual interactive component.

---

## 13. Design Acceptance Checklist

A frontend feature is ready only when the relevant items below are satisfied:

- [ ] Uses the Yummy color tokens and typography.
- [ ] Uses Tailwind CSS and the existing project setup.
- [ ] Matches the relevant selected mockup and this design specification.
- [ ] Uses the supplied brand artwork where appropriate.
- [ ] Uses real food images with consistent crop behavior.
- [ ] Uses consistent buttons, inputs, pills, alerts, and iconography.
- [ ] Includes hover, focus, active, disabled, and validation states as applicable.
- [ ] Works at desktop, tablet, and mobile widths.
- [ ] Is keyboard accessible and uses semantic markup.
- [ ] Has no broken or missing image assets.
- [ ] Has no decorative screenshot in place of a functional control.
- [ ] Relevant automated tests pass.
- [ ] The implementation has been visually checked against the reference mockup.

---

## 14. Relationship to Other Project Documents

- `AGENTS.md` defines the agent's workflow, including when to read this document, inspect references, create/review mockups, and follow test-driven development.
- `DESIGN.md` (this document) defines how Yummy must look and behave visually.
- `PLAN.md` defines the features, database structure, implementation sequence, and project acceptance criteria.

When a frontend implementation conflicts with an older generic description elsewhere in the project, use the selected Yummy references and this design system for visual decisions. Do not change business logic or database requirements solely to match a visual mockup.

# Implementation Plan: Laravel Recipe Catalog

This document outlines the step-by-step roadmap for developing the **Laravel Recipe Catalog** CRUD web application. Backend architecture, validation, and individual UI/UX views are broken down into distinct, sequential features.

---

## Development Rule: Test-Driven Development (Required for Every Feature)

Implement every feature using the following Red-Green-Refactor workflow. This applies to backend, database, validation, file storage, routing, and UI behavior—not only the final testing phase.

1. **Write tests first:** Add or update automated tests that describe the feature's expected behavior, validation rules, success paths, and relevant failure/edge cases.
2. **Run the tests and confirm they fail:** Execute the narrowest relevant test set and verify the failure is due to the missing feature (not a broken test or environment issue).
3. **Implement the feature:** Write the minimum production code needed to satisfy the tests.
4. **Run the tests again:** Confirm the new tests pass and run relevant existing tests to detect regressions.
5. **Refactor and re-test:** Improve code quality without changing behavior, then rerun the relevant tests.

Do not mark a feature complete until its tests have been written first, observed failing, then passing after implementation. Keep tests close to the feature's implementation sequence; Phase 4 is for final regression and end-to-end verification, not the first time tests are written.

## Phase 1: Project Setup & Database Layer

### Feature 1.1: Environment & Database Configuration
- [x] Initialize a fresh Laravel project (if not already created).
- [x] Configure database connection settings in the `.env` file (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
- [x] Verify database connectivity via `php artisan migrate:status`.

### Feature 1.2: `recipes` Table Migration
- [x] Generate the migration file: `php artisan make:migration create_recipes_table`.
- [x] Define the schema in the `up()` method:
  - `id` (auto-incrementing primary key)
  - `title` (`string`) – Name of the recipe
  - `category` (`string`) – Category (e.g., Breakfast, Lunch, Dinner, Dessert)
  - `prep_time` (`integer`) – Preparation time in minutes
  - `difficulty` (`string`) – Difficulty level (Easy, Medium, Hard)
  - `instructions` (`text`) – Detailed step-by-step instructions
  - `image` (`string`, nullable) – Relative path to the uploaded image stored on Laravel's `public` disk
  - `timestamps()` (`created_at` and `updated_at`)
- [x] Run `php artisan migrate` to create the table in the database.

### Feature 1.3: Recipe Image Storage
- [x] Store uploaded recipe images on Laravel's `public` disk (for example, under `storage/app/public/recipes`).
- [x] Save only the relative storage path in `recipes.image`; do not store image binary data in the database.
- [x] Configure the public storage symlink with `php artisan storage:link` and render images using the stored path and Laravel's storage URL helper.
- [x] Validate uploads as images, restrict allowed formats (JPEG, PNG, WebP), and set a reasonable maximum file size.
- [x] When replacing an image, remove the previous stored file after the new upload has been successfully stored. When deleting a recipe, remove its associated image.
- [x] Allow the image to be nullable so recipes can exist without an uploaded image; provide a consistent placeholder in the UI.

### Feature 1.4: `Recipe` Eloquent Model
- [x] Generate the model: `php artisan make:model Recipe`.
- [x] Explicitly verify table association (`recipes`).
- [x] Define the `$fillable` property to allow mass assignment for:
  ```php
  protected $fillable = [
      'title',
      'category',
      'prep_time',
      'difficulty',
      'instructions',
      'image',
  ];
  ```

---

## Phase 2: Routing, Controller & Core Business Logic

### Feature 2.1: Resourceful Routing
- [x] Open `routes/web.php`.
- [x] Register standard CRUD routes using `Route::resource('recipes', RecipeController::class);`.
- [x] *(Optional)* Redirect the root URL `/` to `recipes.index` for immediate access to the catalog.
- [x] Verify all 7 generated routes (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) using `php artisan route:list`.

### Feature 2.2: `RecipeController` & Read/Delete Operations
- [x] Generate the resource controller: `php artisan make:controller RecipeController --resource --model=Recipe`.
- [x] **`index()`**: Fetch all recipes (e.g., `Recipe::latest()->get()` or paginated) and return `recipes.index`.
- [x] **`create()`**: Return the `recipes.create` form view.
- [x] **`show(Recipe $recipe)`**: Leverage Route Model Binding to automatically fetch the recipe (or throw a 404 if non-existent) and return `recipes.show`.
- [x] **`edit(Recipe $recipe)`**: Leverage Route Model Binding to fetch the existing recipe and return `recipes.edit`.
- [x] **`destroy(Recipe $recipe)`**: Delete the record using `$recipe->delete()` and redirect to `recipes.index` with a success flash message.

### Feature 2.3: Server-Side Validation & Write Operations (`store` & `update`)
- [x] Implement validation rules in both `store(Request $request)` and `update(Request $request, Recipe $recipe)` (or extract into a `StoreRecipeRequest` / `UpdateRecipeRequest` Form Request class):
  - `title`: `required|string|max:255`
  - `category`: `required|string|max:255`
  - `prep_time`: `required|integer|min:1` (must be greater than zero)
  - `difficulty`: `required|string|in:Easy,Medium,Hard`
  - `instructions`: `required|string`
  - `image`: `nullable|image|mimes:jpg,jpeg,png,webp|max:5120` (maximum 5 MB)
- [x] **`store()`**: Store an uploaded image on the `public` disk when present, add its relative path to the validated data, save via `Recipe::create($validated)`, and redirect to `recipes.index` with a creation success flash message.
- [x] **`update()`**: If a new image is uploaded, store it and replace the old image safely; preserve the existing image when no replacement is uploaded. Update via `$recipe->update($validated)` and redirect to `recipes.show` (or `recipes.index`) with an update success flash message.

### Feature 2.4: Error Handling & Flash Notification Logic
- [x] Ensure non-existent recipe IDs trigger clean 404 pages or graceful redirects with an error flash message (using Route Model Binding / `findOrFail` / try-catch blocks where appropriate).
- [x] Standardize session flash keys across controller redirects (e.g., `session('success')` and `session('error')`).

---

## Phase 3: Frontend Layout & UI/UX Features (Blade Views)

### Feature 3.1: Master Layout & Global UI Components (`layouts/app.blade.php`)
- [x] **Layout Structure**: Create a base Blade template (`resources/views/layouts/app.blade.php`) with a responsive container, clean typography, and CSS framework integration (e.g., Tailwind CSS or Bootstrap).
- [x] **Navigation Bar**: Include a persistent top navbar with the app title/logo linking to `recipes.index` and a primary CTA button (`+ Add New Recipe`) linking to `recipes.create`.
- [x] **Flash Message Banner**: Build a dismissible alert component at the top of the main content area that renders `session('success')` (green) and `session('error')` (red) notifications.

### Feature 3.2: UI/UX – Recipe Catalog List View (`recipes/index.blade.php`)
- [x] **Page Header**: Display the catalog title and total recipe count.
- [x] **Data Presentation**: Display recipes in a responsive card grid or clean table showing a recipe image (or placeholder), `title`, `category` badge, `prep_time` (formatted as e.g. *"30 mins"*), and color-coded `difficulty` indicator (Easy = green, Medium = yellow, Hard = red).
- [x] **Empty State**: Display a friendly message and a quick-action button to add the first recipe when the database has zero records.
- [x] **Row/Card Actions**: Provide quick buttons for **View** (`recipes.show`), **Edit** (`recipes.edit`), and **Delete** (`recipes.destroy`).
- [x] **Delete Confirmation UX**: Attach a JavaScript confirmation prompt (`onsubmit="return confirm('Are you sure you want to delete this recipe?')"`) to the delete form to prevent accidental deletions.

### Feature 3.3: UI/UX – Single Recipe Detail View (`recipes/show.blade.php`)
- [x] **Header & Metadata Bar**: Prominently display the recipe image (or placeholder) and `title`, accompanied by visual pills/badges for `category`, `prep_time`, and `difficulty`.
- [x] **Instructions Reader**: Render `instructions` in a clean, readable typography block (preserving line breaks using `nl2br(e($recipe->instructions))`).
- [x] **Timestamps**: Display subtle metadata showing when the recipe was created and last updated.
- [x] **Action Toolbar**: Provide a **Back to Catalog** link, an **Edit Recipe** button, and a **Delete Recipe** button (with confirmation prompt).

### Feature 3.4: UI/UX – Create Recipe Form View (`recipes/create.blade.php`)
- [x] **Form Structure**: Build a `POST` form pointing to `route('recipes.store')` with `@csrf` protection and `enctype="multipart/form-data"`.
- [x] **Image Upload**: Include an image file input with preview, accepted formats (JPG, PNG, WebP), a 5 MB limit, and a fallback placeholder when no image is selected.
- [x] **Input Controls**:
  - `title`: Text input
  - `category`: Text input or select dropdown (Breakfast, Lunch, Dinner, Dessert, etc.)
  - `prep_time`: Number input (`min="1"`) with minutes label
  - `difficulty`: Select dropdown (`Easy`, `Medium`, `Hard`)
  - `instructions`: Multi-line `<textarea>`
  - `image`: Optional recipe image file upload
- [x] **Validation UX**:
  - Highlight invalid fields visually when errors occur.
  - Display inline error messages directly beneath each input using `@error('field_name')`.
  - Retain user-typed values on failed submission using `old('field_name')`.
- [x] **Form Actions**: Include a primary **Save Recipe** submit button and a **Cancel** link returning to `recipes.index`.

### Feature 3.5: UI/UX – Edit Recipe Form View (`recipes/edit.blade.php`)
- [x] **Form Structure**: Build a `POST` form with `@csrf`, `@method('PUT')`, `enctype="multipart/form-data"`, pointing to `route('recipes.update', $recipe)`.
- [x] **Image Management**: Show the current recipe image (or placeholder), allow selecting a replacement image, and keep the current image when no new file is selected.
- [x] **Pre-populated Input Controls**: Populate all fields using `old('field_name', $recipe->field_name)` so existing database values load initially, while failed validation edits are preserved.
- [x] **Validation UX**: Highlight invalid inputs and display field-level errors using `@error('field_name')`.
- [x] **Form Actions**: Include an **Update Recipe** submit button and a **Cancel** link returning to `recipes.show` or `recipes.index`.

---

## Phase 4: Final Regression & End-to-End Verification (After Per-Feature TDD)

### Feature 4.1: Full Regression & End-to-End Verification
- [ ] Run the complete automated test suite after all feature-level TDD cycles have passed.
- [ ] Test creating a valid recipe (including an uploaded image) and verify database persistence, image storage, and flash message display.
- [ ] Test submitting empty forms and invalid `prep_time` values (`0`, `-5`, `"abc"`) to confirm `@error` messages and `old()` input retention work properly.
- [ ] Test viewing a recipe's details page and verify formatting of instructions and metadata.
- [ ] Test editing an existing recipe and confirming updates persist; verify image replacement and preservation when no new image is uploaded.
- [ ] Test the delete confirmation dialog and verify record removal, associated image cleanup, and flash notification.
- [ ] Test navigating to a non-existent recipe URL (e.g., `/recipes/99999`) to verify graceful error handling.

---

## Phase 5: Accounts, Roles & Protected Recipe Management

Roles: **Reader** (default for everyone who registers), **Editor** (adds and edits any recipe, deletes only their own), **Admin** (everything, including deleting any recipe and managing users). Guests can browse and read recipes.

### Feature 5.1: Authentication with Laravel Fortify
- [x] Install `laravel/fortify`; enable only `registration` and `resetPasswords`; redirect to `/recipes` after login.
- [x] Blade views in Yummy style: log in, register, forgot password, reset password (`design/references/auth-and-header.html`).
- [x] Login rate limiting (5 attempts per minute per email + IP).

### Feature 5.2: Roles & Authorization
- [x] `App\Enums\UserRole` and a new `add_role_to_users_table` migration (default `reader`); `role` is not mass assignable.
- [x] New `add_user_id_to_recipes_table` migration; recipes record their author.
- [x] `RecipePolicy`: everyone may view; editors and admins may create/update; admins may delete any recipe.
- [x] Editors may delete the recipes they wrote, but not other editors' recipes or recipes without an author; Delete buttons follow the policy.
- [x] Create/edit/delete routes require login; Edit/Delete/Add buttons are shown only to permitted users.
- [x] Header shows Log in/Register for guests and an account menu (name, email, role, Log out) for users.
- [x] `AdminUserSeeder` with local accounts `admin@yummy.test`, `editor@yummy.test`, `reader@yummy.test` (password `password`).

## Phase 6: Admin Area
- [x] `/admin/recipes` table for editors and admins (search, author, date, edit/delete actions).
- [x] `/admin/users` table for admins with a role selector and search/role filter; an admin cannot change their own role (so the last admin can never be demoted).
- [x] `php artisan yummy:make-admin {email}` to promote an existing user.

## Phase 7: Star Ratings
- [x] `ratings` table (one rating 1–5 per user per recipe); average and count on cards and the details page.
- [x] Any signed-in user rates, changes or removes their own rating; guests are invited to log in and return to the rating panel.

## Phase 8: Comments
- [x] `comments` table; logged-in users comment; owners edit/delete their own; admins delete any.
- [x] Comments on the details page: newest first, 10 per page, in-place editing, guests invited to log in (`design/references/recipe-comments.html`).

## Phase 9: Favorites
- [x] `favorites` table; heart toggle on cards and details; "My Favorites" page (`design/references/favorites.html`).
- [x] Guests see the heart and are asked to log in; each user sees only their own favorites.

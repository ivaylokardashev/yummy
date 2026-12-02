# Project: Laravel Recipe Catalog – CRUD Web Application

Develop a fully functional web-based CRUD (Create, Read, Update, Delete) application using **Laravel** for managing a catalog of cooking recipes.

The application must store and retrieve recipe information from a database and provide a user-friendly interface for managing recipes.

## 1. Database Structure

Create a database migration for a table named `recipes` with the following five fields:

- `title` (string) – The title or name of the recipe.
- `category` (string) – The recipe category (e.g., Breakfast, Lunch, Dinner, Dessert).
- `prep_time` (integer) – The preparation time in minutes.
- `difficulty` (string) – The difficulty level of the recipe (Easy, Medium, Hard).
- `instructions` (text) – Detailed instructions describing how to prepare the recipe.

Use Laravel's standard `id`, `created_at`, and `updated_at` columns as appropriate.

## 2. Eloquent Model

Create an Eloquent model named `Recipe`.

- Connect the model to the `recipes` database table.
- Define the `$fillable` property with all five fields:
  `title`, `category`, `prep_time`, `difficulty`, and `instructions`.
- Ensure the model supports standard Laravel database operations.

## 3. Routing

Configure Laravel web routes using resourceful routing.

Register all standard CRUD routes for the `RecipeController`:

- `index` – Display all recipes.
- `create` – Display the form for creating a new recipe.
- `store` – Validate and save a new recipe.
- `show` – Display the details of a specific recipe.
- `edit` – Display the form for editing an existing recipe.
- `update` – Validate and update an existing recipe.
- `destroy` – Delete a recipe from the database.

Use Laravel resource routing (`Route::resource`).

## 4. Controller and Business Logic

Create a `RecipeController` containing all seven standard resource methods.

Implement the following business logic:

- **Index:** Retrieve all recipes from the database and display them in a list.
- **Create:** Display a form for adding a new recipe.
- **Store:** Validate submitted data and create a new recipe record.
- **Show:** Retrieve and display the complete details of a selected recipe.
- **Edit:** Retrieve an existing recipe and display its information in an editable form.
- **Update:** Validate the submitted data and update the existing recipe.
- **Destroy:** Delete the selected recipe from the database.

Use Laravel's Eloquent ORM for all database operations.

Ensure that the application handles requests for non-existing recipe records correctly, using Laravel's appropriate error handling (such as `findOrFail` or route model binding).

## 5. Blade Views and User Interface

Create the necessary Blade templates for the application:

- `index.blade.php` – Display a list of all recipes.
- `create.blade.php` – Form for creating a new recipe.
- `show.blade.php` – Detailed information about a selected recipe.
- `edit.blade.php` – Form for editing an existing recipe.

The interface should allow users to:

- View all available recipes.
- Open a recipe to see its complete details.
- Add a new recipe.
- Edit an existing recipe.
- Delete a recipe.

Include appropriate navigation links and action buttons.

Add a confirmation dialog before deleting a recipe to prevent accidental deletion.

## 6. Server-Side Validation

Implement server-side validation for all five fields.

Validation requirements:

- `title`: Required and must be a string.
- `category`: Required and must be a string.
- `prep_time`: Required, must be an integer, and must be greater than zero.
- `difficulty`: Required and must be a string (Easy, Medium, or Hard).
- `instructions`: Required and must be a string.

Display validation errors directly in the forms using Laravel's `@error` Blade directive.

Use Laravel's `old()` helper to preserve previously entered values when validation fails.

## 7. Flash Messages and Error Handling

Implement flash messages to provide feedback to users.

Display success messages after:

- Successfully creating a recipe.
- Successfully updating a recipe.
- Successfully deleting a recipe.

Display appropriate error messages when an operation fails.

Ensure that errors are handled gracefully, particularly when a user attempts to access, edit, update, or delete a recipe that does not exist.

## 8. Expected Result

The final application should be a complete, functional Laravel CRUD system that:

- Stores recipe data in a database.
- Supports all CRUD operations.
- Uses Laravel migrations, Eloquent models, controllers, routes, and Blade templates.
- Includes proper server-side validation.
- Preserves form input after validation errors.
- Displays validation errors and flash notifications.
- Handles missing database records correctly.
- Provides a clear and easy-to-use interface.

**Important:** Follow Laravel best practices, maintain clean and organized code, use appropriate naming conventions, and ensure that all components work together correctly.

Provide the complete implementation, including the migration, model, controller, routes, Blade views, and any additional configuration required to run the application.
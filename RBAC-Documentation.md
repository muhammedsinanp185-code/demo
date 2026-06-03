# Role-Based Login Documentation

I have successfully set up a full role-based login and authorization system in your Laravel application using **Laravel Breeze** and **Spatie Laravel-permission**.

Here is a summary of what was accomplished and saved into your project files:

## Files Modified & Created

- **`app/Models/User.php`**: Added the Spatie `HasRoles` trait.
- **`bootstrap/app.php`**: Registered the Spatie middleware guards (`role`, `permission`, `role_or_permission`).
- **`routes/web.php`**: Created protected route groups for `/admin/dashboard` and `/manager/dashboard`.
- **`app/Http/Controllers/Auth/AuthenticatedSessionController.php`**: Modified the login logic to redirect users based on their assigned role.
- **`database/seeders/RoleSeeder.php`**: Created a seeder to automatically add the roles and default users.
- **`database/seeders/DatabaseSeeder.php`**: Updated to call the new `RoleSeeder`.
- **`resources/views/admin/dashboard.blade.php`**: Created the admin-specific webpage.
- **`resources/views/manager/dashboard.blade.php`**: Created the manager-specific webpage.

---

## Validation & Testing

You can now test the implementation locally.

### How to test:
1. Start your local development server with `php artisan serve`.
2. Visit `http://localhost:8000/login`.
3. Test logging in with the seeded accounts (the password for all of them is `password`):

#### Test User Accounts
| Role | Email | Password | Expected Redirection |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` | `/admin/dashboard` |
| **Manager** | `manager@example.com` | `password` | `/manager/dashboard` |
| **User** | `user@example.com` | `password` | `/dashboard` |

Try logging in as the **User**, and then manually changing the URL in your browser to `http://localhost:8000/admin/dashboard`. You will see that Laravel automatically blocks the request with a **403 Forbidden** error because the route is fully protected by the middleware!

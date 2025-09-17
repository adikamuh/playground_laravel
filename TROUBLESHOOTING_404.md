# Troubleshooting Laravel 404 for /tasks/create

## Checklist

1. **Route Definition**
    - Confirmed: `Route::get('/tasks/create', function () { return view('tasks.create'); })->name('tasks.create');`
2. **View File Exists**
    - Confirmed: `resources/views/tasks/create.blade.php`
3. **Accessing Correct URL**
    - Try: `http://localhost:8000/tasks/create` (or your chosen port)
4. **Route List**
    - Run: `php artisan route:list` and check `/tasks/create` is present and method is GET
5. **Route Cache**
    - Run: `php artisan route:clear`
6. **No Conflicting Routes**
    - Make sure `/tasks/{id}` does not override `/tasks/create`
7. **Server Setup**
    - Use `php artisan serve` and access via shown URL
8. **.htaccess or Nginx Config**
    - Requests must route to `public/index.php`

## Next Steps

-   If `/tasks/create` is missing from `php artisan route:list`, the route is not registered.
-   If present, but still 404, check for typos, server config, or route conflicts.
-   If you want, paste the output of `php artisan route:list` here for further help.

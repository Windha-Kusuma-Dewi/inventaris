<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LendingController;
use App\Models\Item;
use App\Models\User;
use App\Models\Lending;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// LANDING
Route::get('/', function () {
    return view('landing_page');
});


// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CATEGORIES
    Route::get('admin/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('admin/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');

    // ITEMS
    Route::get('admin/items', [ItemController::class, 'index'])->name('admin.items');
    // export excel
    Route::get('/admin/items/export-csv', function () {
        $items = Item::with('category')->get();
        $filename = "item.csv";
        $headers = [
            "Content-type" => "text/csv",
            "content-Disposition" => "attachment; filename=$filename",
        ];
        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Category',
                'Name Item',
                'Total',
                'Repairing Total',
                'Last Update'
            ]);

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->category->name,
                    $item->name,
                    $item->stock,
                    $item->damaged_items,
                    $item->updated_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    })->name('admin.items.export_csv');
    Route::get('/admin/lending/{item}', [LendingController::class, 'detail'])->name('lending.detail');
    Route::get('/admin/lending/{item}/show', [LendingController::class, 'show'])->name('admin.lending.show');
    Route::post('/admin/items', [ItemController::class, 'store'])->name('admin.items.store');
    Route::get('/admin/items/{id}/edit', [ItemController::class, 'edit'])->name('admin.items.edit');
    Route::put('/admin/items/{id}', [ItemController::class, 'update'])->name('admin.items.update');

    // USERS
    Route::get('/admin/users_admin', [UserController::class, 'index'])->name('admin.users_admin');
    // export excel
    Route::get('/admin/users/export-csv', function () {
        $users = User::all();

        $filename = "admin_accounts.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');

            // HEADER
            fputcsv($file, ['Name', 'Email', 'Password']);

            foreach ($users as $user) {
                $emailPart = substr($user->email, 0, 4);
                $defaultPassword = $emailPart . $user->id;

                $password = Hash::check($defaultPassword, $user->password)
                    ? $defaultPassword
                    : '-';

                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $password
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    })->name('users.export.csv');
    Route::get('/admin/users_staff', [UserController::class, 'staff'])->name('admin.users_staff');
    Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('user.resetPassword');
    Route::post('users/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('user.delete');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');
    // ITEM
    Route::get('/staff/items', [ItemController::class, 'showItemStaff'])->name('staff.items');
    // LENDING
    Route::get('/staff/lendings', [LendingController::class, 'index'])->name('staff.lendings.index');
    // export excel lending
    Route::get('/staff/lendings/export-csv', function () {
        $lendings = Lending::with('item')->get();

        $filename = "lendings.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($lendings) {
            $file = fopen('php://output', 'w');

            // HEADER
            fputcsv($file, [
                'Item',
                'Total',
                'Name',
                'Keterangan',
                'Date',
                'Return Date',
                'Edited By'
            ]);

            foreach ($lendings as $lending) {
                fputcsv($file, [
                    $lending->item->name ?? '-',
                    $lending->total,
                    $lending->name,
                    $lending->keterangan ?? '-',
                    $lending->created_at->format('d-m-Y'),
                    $lending->returned_at
                    ? $lending->returned_at->format('d-m-Y')
                    : '-',
                    'staff'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    })->name('staff.lendings.export.csv');
    Route::post('/staff/lendings', [LendingController::class, 'store'])->name('staff.lendings.store');
    Route::patch('/staff/lendings/{id}/returned', [LendingController::class, 'returned'])->name('staff.lendings.returned');
    Route::delete('/staff/lendings/{id}', [LendingController::class, 'destroy'])->name('staff.lendings.destroy');

    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::get('staff/edit/{id}', [UserController::class, 'edit'])->name('staff.edit');
    Route::put('staff/update/{id}', [UserController::class, 'update'])->name('staff.update');
});
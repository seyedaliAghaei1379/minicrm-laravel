<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProformaInvoiceController;

//use App\Http\Controllers\ProjectController;
//use App\Http\Controllers\TaskController;

use Illuminate\Support\Facades\Route;

// صفحه اصلی
Route::get('/', function () {
    return view('welcome');
});

// داشبورد (فقط کاربران احراز هویت شده)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// پروفایل کاربر
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------------------
// Resource Routes با Role/Permission Middleware
// ----------------------------
Route::middleware(['auth'])->group(function () {

    // Customers
    Route::resource('customers', CustomerController::class);
//        ->middleware('permission:view customers|create customers|edit customers|delete customers');

    // Orders - با route های اضافی
    Route::resource('orders', OrderController::class);
//        ->middleware('permission:view orders|create orders|edit orders|delete orders');
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{id}/update-payment-status', [OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::get('/orders/{id}/print', [OrderController::class, 'printInvoice'])->name('orders.print');

    // Suppliers
    Route::resource('suppliers', SupplierController::class);
//        ->middleware('permission:view suppliers|create suppliers|edit suppliers|delete suppliers');

    // Products
    Route::resource('products', ProductController::class);
//        ->middleware('permission:view products|create products|edit products|delete products');
    Route::post('/products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('/products/{id}/update-stock', [ProductController::class, 'updateStock'])->name('products.update-stock');

    // Users
    Route::resource('users', UserController::class);
//        ->middleware('permission:view users|create users|edit users|delete users');

    // Expenses
    Route::resource('expenses', ExpenseController::class);
//        ->middleware('permission:view expenses|create expenses|edit expenses|delete expenses');

    // Inventory
    Route::resource('inventory', InventoryController::class);
//        ->middleware('permission:view inventory|create inventory|edit inventory|delete inventory');
    Route::post('/inventory/{id}/increase', [InventoryController::class, 'increaseStock'])->name('inventory.increase');
    Route::post('/inventory/{id}/decrease', [InventoryController::class, 'decreaseStock'])->name('inventory.decrease');

    // Roles & Permissions
    Route::resource('roles', RoleController::class);
//        ->middleware('permission:view roles|manage roles');

//    Route::resource('projects', ProjectController::class)->middleware('permission:view projects|create projects|edit projects|delete projects');

//    Route::prefix('projects/{project}')->group(function () {
//        Route::resource('tasks', TaskController::class)
//            ->except(['index'])
//            ->middleware('permission:view tasks|create tasks|edit tasks|delete tasks');
//        Route::get('tasks', [TaskController::class, 'index'])
//            ->name('projects.tasks.index')
//            ->middleware('permission:view tasks');
//    });
//    Route::resource('proforma-invoices', OrderController::class);

    Route::prefix('proforma-invoices')->name('proforma_invoices.')->group(function () {
        Route::get('/', [ProformaInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [ProformaInvoiceController::class, 'create'])->name('create');
        Route::post('/', [ProformaInvoiceController::class, 'store'])->name('store');
        Route::get('/{id}', [ProformaInvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProformaInvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProformaInvoiceController::class, 'update'])->name('update');
        Route::get('/{id}/print', [ProformaInvoiceController::class, 'print'])->name('print');
        Route::post('/{id}/convert', [ProformaInvoiceController::class, 'convertToOrder'])->name('convert');
        Route::post('/{id}/update-status', [ProformaInvoiceController::class, 'updateStatus'])->name('update-status'); // اضافه شده
        Route::delete('/{id}', [ProformaInvoiceController::class, 'destroy'])->name('destroy');
    });
});



require __DIR__.'/auth.php';

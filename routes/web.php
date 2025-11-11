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

    // Orders - با route های اضافی
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{id}/update-payment-status', [OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::get('/orders/{id}/print', [OrderController::class, 'printInvoice'])->name('orders.print');

    // Suppliers
    Route::resource('suppliers', SupplierController::class);

    // Products
    Route::resource('products', ProductController::class);
    Route::post('/products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('/products/{id}/update-stock', [ProductController::class, 'updateStock'])->name('products.update-stock');

    // Users
    Route::resource('users', UserController::class);

    // Expenses
    Route::resource('expenses', ExpenseController::class);

    // Inventory
    Route::resource('inventory', InventoryController::class);
    Route::post('/inventory/{id}/increase', [InventoryController::class, 'increaseStock'])->name('inventory.increase');
    Route::post('/inventory/{id}/decrease', [InventoryController::class, 'decreaseStock'])->name('inventory.decrease');

    // Roles & Permissions
    Route::resource('roles', RoleController::class);

    Route::resource('proforma_invoices', ProformaInvoiceController::class);

    Route::post('proforma_invoices/{id}/send', [ProformaInvoiceController::class, 'send'])
        ->name('proforma_invoices.send');

//    Route::post('proforma_invoices/{id}/convert_to_order', [ProformaInvoiceController::class, 'convertToOrder'])
//        ->name('proforma_invoices.convert_to_order');

    Route::post('proforma_invoices/{id}/update-status', [ProformaInvoiceController::class, 'updateStatus'])
        ->name('proforma_invoices.update-status');

    Route::get('proforma_invoices/{id}/print', [ProformaInvoiceController::class, 'print'])
        ->name('proforma_invoices.print');
});



require __DIR__.'/auth.php';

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

// ✨ کنترلرهای FIFO
use App\Http\Controllers\InventoryBatchController;
use App\Http\Controllers\WarehouseTransactionController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ReportController;

use Illuminate\Support\Facades\Route;

// ====================================
// 🏠 صفحه اصلی
// ====================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ====================================
// 👤 پروفایل کاربر
// ====================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================================
// 🔐 Resource Routes
// ====================================
Route::middleware(['auth'])->group(function () {

    // -------------------------------------
    // 👥 مشتریان (Customers)
    // -------------------------------------
    Route::resource('customers', CustomerController::class);
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::post('{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{customer}/orders', [CustomerController::class, 'orders'])
            ->name('orders');
        Route::get('{customer}/statement', [CustomerController::class, 'statement'])
            ->name('statement');
    });

    // -------------------------------------
    // 📦 سفارشات (Orders)
    // -------------------------------------
    Route::resource('orders', OrderController::class);
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::post('{order}/update-status', [OrderController::class, 'updateStatus'])
            ->name('update-status');
        Route::post('{order}/update-payment-status', [OrderController::class, 'updatePaymentStatus'])
            ->name('update-payment-status');
        Route::get('{order}/print', [OrderController::class, 'printInvoice'])
            ->name('print');

        // 🆕 متدهای Service Layer
        Route::post('{order}/confirm', [OrderController::class, 'confirm'])
            ->name('confirm');
        Route::post('{order}/process', [OrderController::class, 'process'])
            ->name('process');
        Route::post('{order}/cancel', [OrderController::class, 'cancel'])
            ->name('cancel');

        // 🆕 اطلاعات تکمیلی
        Route::get('{order}/items', [OrderController::class, 'items'])
            ->name('items');
        Route::get('{order}/billing', [OrderController::class, 'billing'])
            ->name('billing');
        Route::get('{order}/profit', [OrderController::class, 'profit'])
            ->name('profit');

        // 🆕 پرداخت
        Route::post('{order}/add-payment', [OrderController::class, 'addPayment'])
            ->name('add-payment');
    });

    // -------------------------------------
    // 🏪 تامین‌کنندگان (Suppliers)
    // -------------------------------------
    Route::resource('suppliers', SupplierController::class);
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::post('{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{supplier}/purchases', [SupplierController::class, 'purchases'])
            ->name('purchases');
    });

    // -------------------------------------
    // 📦 محصولات (Products)
    // -------------------------------------
    Route::resource('products', ProductController::class);
    Route::prefix('products')->group(function () {
        Route::get('low-stock', [ProductController::class, 'lowStock']);
        Route::get('{id}/transactions', [ProductController::class, 'transactions']);
        Route::get('{id}/batches', [ProductController::class, 'batches']);
        Route::post('{id}/calculate-cost', [ProductController::class, 'calculateCost']);
        Route::post('{id}/check-availability', [ProductController::class, 'checkAvailability']);
        Route::post('{id}/restore', [ProductController::class, 'restore']);
    });

    Route::resource('categories', ProductCategoryController::class);
    Route::post('categories/{category}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])
        ->name('categories.toggle-status');
    Route::get('api/categories/tree', [ProductCategoryController::class, 'tree'])
        ->name('categories.tree');
//    Route::prefix('products')->name('products.')->group(function () {
//        Route::post('{product}/toggle-status', [ProductController::class, 'toggleStatus'])
//            ->name('toggle-status');
//        Route::post('{product}/update-stock', [ProductController::class, 'updateStock'])
//            ->name('update-stock');
//
//        // 🆕 اطلاعات تکمیلی از Controller
//        Route::get('{product}/inventory', [ProductController::class, 'inventory'])
//            ->name('inventory');
//        Route::get('{product}/transactions', [ProductController::class, 'transactions'])
//            ->name('transactions');
//        Route::get('{product}/batches', [ProductController::class, 'batches'])
//            ->name('batches');
//        Route::get('{product}/history', [ProductController::class, 'history'])
//            ->name('history');
//
//        Route::post('{product}/duplicate', [ProductController::class, 'duplicate'])
//            ->name('duplicate');
//    });

    // -------------------------------------
    // 📂 دسته‌بندی‌ها (Categories)
    // -------------------------------------
    Route::resource('categories', CategoryController::class);
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::post('{category}/toggle-status', [CategoryController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{category}/products', [CategoryController::class, 'products'])
            ->name('products');
    });

    // -------------------------------------
    // 🏢 انبارها (Warehouses)
    // -------------------------------------
    Route::resource('warehouses', WarehouseController::class);
    Route::prefix('warehouses')->name('warehouses.')->group(function () {
        Route::post('{warehouse}/toggle-status', [WarehouseController::class, 'toggleStatus'])
            ->name('toggle-status');

        // 🆕 اطلاعات انبار
        Route::get('{warehouse}/inventory', [WarehouseController::class, 'inventory'])
            ->name('inventory');
        Route::get('{warehouse}/transactions', [WarehouseController::class, 'transactions'])
            ->name('transactions');

        // 🆕 عملیات انبار (از InventoryService)
        Route::post('{warehouse}/receive', [WarehouseController::class, 'receive'])
            ->name('receive');
        Route::post('{warehouse}/issue', [WarehouseController::class, 'issue'])
            ->name('issue');
        Route::post('{warehouse}/transfer', [WarehouseController::class, 'transfer'])
            ->name('transfer');
        Route::post('{warehouse}/adjust', [WarehouseController::class, 'adjust'])
            ->name('adjust');
    });

    // -------------------------------------
    // 📊 موجودی و بچ‌ها (Inventory & Batches)
    // -------------------------------------
    Route::resource('inventory', InventoryController::class)->only(['index', 'show']);

    // مدیریت بچ‌ها
    Route::resource('inventory-batches', InventoryBatchController::class)
        ->except(['create', 'edit']);
    Route::prefix('inventory-batches')->name('inventory-batches.')->group(function () {
        Route::get('{batch}/details', [InventoryBatchController::class, 'details'])
            ->name('details');
        Route::post('{batch}/adjust', [InventoryBatchController::class, 'adjust'])
            ->name('adjust');
        Route::get('expiring', [InventoryBatchController::class, 'expiring'])
            ->name('expiring');
        Route::get('low-stock', [InventoryBatchController::class, 'lowStock'])
            ->name('low-stock');
    });

    // -------------------------------------
    // 🔄 تراکنش‌های انبار (Warehouse Transactions)
    // -------------------------------------
    Route::resource('warehouse-transactions', WarehouseTransactionController::class);
    Route::prefix('warehouse-transactions')->name('warehouse-transactions.')->group(function () {
        // ورود به انبار
        Route::post('receive', [WarehouseTransactionController::class, 'receive'])
            ->name('receive');

        // خروج از انبار
        Route::post('issue', [WarehouseTransactionController::class, 'issue'])
            ->name('issue');

        // انتقال بین انبارها
        Route::post('transfer', [WarehouseTransactionController::class, 'transfer'])
            ->name('transfer');

        // تایید/لغو تراکنش
        Route::post('{transaction}/confirm', [WarehouseTransactionController::class, 'confirm'])
            ->name('confirm');
        Route::post('{transaction}/cancel', [WarehouseTransactionController::class, 'cancel'])
            ->name('cancel');

        // جزئیات بچ‌ها
        Route::get('{transaction}/batch-details', [WarehouseTransactionController::class, 'batchDetails'])
            ->name('batch-details');


        Route::get('/', [WarehouseTransactionController::class, 'index'])->name('index');
        Route::get('/create', [WarehouseTransactionController::class, 'create'])->name('create');
        Route::post('/', [WarehouseTransactionController::class, 'store'])->name('store');
        Route::get('/{id}', [WarehouseTransactionController::class, 'show'])->name('show');

        // عملیات ویژه
        Route::post('/{id}/reverse', [WarehouseTransactionController::class, 'reverse'])->name('reverse');

        // گزارش‌های مختلف
        Route::get('/product/{productId}/transactions', [WarehouseTransactionController::class, 'productTransactions'])->name('product-transactions');
        Route::get('/warehouse/{warehouseId}/transactions', [WarehouseTransactionController::class, 'warehouseTransactions'])->name('warehouse-transactions');
        Route::get('/batch/{batchId}/transactions', [WarehouseTransactionController::class, 'batchTransactions'])->name('batch-transactions');
        Route::get('/order/{orderId}/transactions', [WarehouseTransactionController::class, 'orderTransactions'])->name('order-transactions');

        // گزارش حرکت کالا
        Route::get('/reports/movement', [WarehouseTransactionController::class, 'movementReport'])->name('movement-report');

        // خروجی CSV
        Route::get('/export/csv', [WarehouseTransactionController::class, 'exportCsv'])->name('export-csv');
    });

    // -------------------------------------
    // 👥 کاربران (Users)
    // -------------------------------------
    Route::resource('users', UserController::class);
    Route::prefix('users')->name('users.')->group(function () {
        Route::post('{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::post('{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('reset-password');
    });

    // -------------------------------------
    // 💰 هزینه‌ها (Expenses)
    // -------------------------------------
    Route::resource('expenses', ExpenseController::class);
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::post('{expense}/approve', [ExpenseController::class, 'approve'])
            ->name('approve');
        Route::post('{expense}/reject', [ExpenseController::class, 'reject'])
            ->name('reject');
    });

    // -------------------------------------
    // 🔐 نقش‌ها و دسترسی‌ها (Roles & Permissions)
    // -------------------------------------
    Route::resource('roles', RoleController::class);

    // -------------------------------------
    // 📄 پیش‌فاکتورها (Proforma Invoices)
    // -------------------------------------
    Route::resource('proforma-invoices', ProformaInvoiceController::class);
    Route::prefix('proforma-invoices')->name('proforma-invoices.')->group(function () {
        Route::post('{proformaInvoice}/send', [ProformaInvoiceController::class, 'send'])
            ->name('send');
        Route::post('{proformaInvoice}/update-status', [ProformaInvoiceController::class, 'updateStatus'])
            ->name('update-status');
        Route::get('{proformaInvoice}/print', [ProformaInvoiceController::class, 'print'])
            ->name('print');
        Route::post('{proformaInvoice}/convert-to-order', [ProformaInvoiceController::class, 'convertToOrder'])
            ->name('convert-to-order');
    });

    // -------------------------------------
    // 📊 گزارشات (Reports)
    // -------------------------------------
    Route::prefix('reports')->name('reports.')->group(function () {
        // گزارش موجودی
        Route::get('/inventory', [ReportController::class, 'inventoryReport'])->name('inventory');
        Route::get('/inventory/export-excel', [ReportController::class, 'exportInventoryExcel'])->name('inventory.export-excel');

        // گزارش فروش
        Route::get('/sales', [ReportController::class, 'salesReport'])->name('sales');
        Route::get('/sales/export-pdf', [ReportController::class, 'exportSalesPdf'])->name('sales.export-pdf');

        // گزارش سود و زیان
        Route::get('/profit-loss', [ReportController::class, 'profitLossReport'])->name('profit-loss');

        // گزارش بچ‌های منقضی
        Route::get('/expiring-batches', [ReportController::class, 'expiringBatchesReport'])->name('expiring-batches');

        // گزارش حرکت محصولات
        Route::get('/product-movement', [ReportController::class, 'productMovementReport'])->name('product-movement');

        // گزارش مشتریان
        Route::get('/customers', [ReportController::class, 'customerReport'])->name('customers');

        // گزارش موجودی کم
        Route::get('/low-stock', [ReportController::class, 'lowStockReport'])->name('low-stock');

        // گزارش پرداخت‌ها
        Route::get('/payments', [ReportController::class, 'paymentReport'])->name('payments');
    });

    // -------------------------------------
    // 🔍 جستجو و فیلتر (Search & Filter)
    // -------------------------------------
    Route::prefix('search')->name('search.')->group(function () {
        Route::get('products', [ProductController::class, 'search'])->name('products');
        Route::get('customers', [CustomerController::class, 'search'])->name('customers');
        Route::get('orders', [OrderController::class, 'search'])->name('orders');
        Route::get('batches', [InventoryBatchController::class, 'search'])->name('batches');
    });

    // -------------------------------------
    // 🔔 اعلان‌ها (Notifications)
    // -------------------------------------
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [DashboardController::class, 'notifications'])->name('index');
        Route::post('{notification}/read', [DashboardController::class, 'markAsRead'])->name('read');
        Route::post('read-all', [DashboardController::class, 'markAllAsRead'])->name('read-all');
    });
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProformaInvoiceController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\PaymentController;

// ✨ کنترلرهای FIFO
use App\Http\Controllers\InventoryBatchController;
use App\Http\Controllers\WarehouseTransactionController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SmartPricingController;

use Illuminate\Support\Facades\Route;

// ====================================
// 🏠 صفحه اصلی
// ====================================
Route::get('/', function () {
    return view('welcome');
});

// داده‌های real-time داشبورد
Route::get('/dashboard/data', [DashboardController::class, 'getDashboardData'])
    ->middleware(['auth'])
    ->name('dashboard.data');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/test', [DashboardController::class, 'test'])
    ->name('test');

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

    Route::prefix('customers')->name('customers.')->group(function () {
        // Single Customer Operations
        Route::post('{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('{customer}/orders', [CustomerController::class, 'orders'])->name('orders');
        Route::get('{customer}/statement', [CustomerController::class, 'statement'])->name('statement');

        // AJAX Operations
        Route::post('{customer}/update-status', [CustomerController::class, 'updateStatus'])->name('update-status');
        Route::post('{customer}/add-credit', [CustomerController::class, 'addCredit'])->name('add-credit');
        Route::get('search', [CustomerController::class, 'search'])->name('search');

        // Bulk Operations
        Route::post('bulk-update', [CustomerController::class, 'bulkUpdate'])->name('bulk-update');
        Route::post('bulk-add-credit', [CustomerController::class, 'bulkAddCredit'])->name('bulk-add-credit');
        Route::post('bulk-delete', [CustomerController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('bulk-export', [CustomerController::class, 'bulkExport'])->name('bulk-export');

        // Import/Export
        Route::get('export', [CustomerController::class, 'exportCustomers'])->name('export');
        Route::get('download-sample', [CustomerController::class, 'downloadSampleForExport'])->name('sample');
        Route::post('import', [CustomerController::class, 'importCustomersAjax'])->name('import');
    });
    Route::resource('customers', CustomerController::class);

    // -------------------------------------
    // 📦 سفارشات (Orders)
    // -------------------------------------
    Route::prefix('orders')->name('orders.')->group(function () {
        // CRUD اصلی
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/edit', [OrderController::class, 'edit'])->name('edit');
        Route::put('/{order}', [OrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');

        // Workflow
        Route::post('/{order}/confirm', [OrderController::class, 'confirm'])->name('confirm');
        Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/deliver', [OrderController::class, 'deliver'])->name('deliver');

        // 🆕 مرجوعی
        Route::get('/{order}/return-form', [OrderController::class, 'returnForm'])->name('return-form');
        Route::post('/{order}/return', [OrderController::class, 'returnOrder'])->name('return');
        Route::post('/{order}/partial-return', [OrderController::class, 'partialReturn'])->name('partial-return');

        // Warehouse Operations
        Route::get('/{order}/prepare', [OrderController::class, 'prepareForm'])->name('prepare-form');
        Route::post('/{order}/prepare', [OrderController::class, 'markAsPrepared'])->name('prepare');
        Route::get('/{order}/package', [OrderController::class, 'packageForm'])->name('package-form');
        Route::post('/{order}/mark-ready', [OrderController::class, 'markAsReady'])->name('mark-ready');
        Route::get('/{order}/ship', [OrderController::class, 'shipForm'])->name('ship-form');
        Route::post('/{order}/ship', [OrderController::class, 'ship'])->name('ship');

        // 🆕 FIFO Batch Selection
        Route::get('/{order}/batch-selection', [OrderController::class, 'batchSelection'])->name('batch-selection');
        Route::post('/{order}/adjust-reservation', [OrderController::class, 'adjustReservation'])->name('adjust-reservation');

        // Payments
        Route::get('/{order}/payments', [OrderController::class, 'payments'])->name('payments');
        Route::post('/{order}/add-payment', [OrderController::class, 'addPayment'])->name('add-payment');

        // Items
        Route::get('/{order}/items', [OrderController::class, 'items'])->name('items');
        Route::get('/{order}/billing', [OrderController::class, 'billing'])->name('billing');
        Route::get('/{order}/profit', [OrderController::class, 'profit'])->name('profit');

        // History & Tracking
        Route::get('/{order}/status-history', [OrderController::class, 'statusHistory'])->name('status-history');
        Route::get('/{order}/audit-log', [OrderController::class, 'auditLog'])->name('audit-log');
        Route::get('/{order}/timeline', [OrderController::class, 'timeline'])->name('timeline');
        Route::get('/{order}/tracking', [OrderController::class, 'tracking'])->name('tracking');

        // Print & Export
        Route::get('/{order}/print', [OrderController::class, 'printInvoice'])->name('print');
        Route::get('/{order}/packing-slip', [OrderController::class, 'packingSlip'])->name('packing-slip');
        Route::get('/{order}/shipping-label', [OrderController::class, 'shippingLabel'])->name('shipping-label');
        Route::get('/{order}/barcode', [OrderController::class, 'generateBarcode'])->name('barcode');

        // Notifications
        Route::post('/{order}/send-notification', [OrderController::class, 'sendNotification'])->name('send-notification');
        Route::post('/{order}/email-invoice', [OrderController::class, 'emailInvoice'])->name('email-invoice');

        // Bulk Operations
        Route::post('/bulk-confirm', [OrderController::class, 'bulkConfirm'])->name('bulk-confirm');
        Route::post('/bulk-cancel', [OrderController::class, 'bulkCancel'])->name('bulk-cancel');
        Route::post('/bulk-ship', [OrderController::class, 'bulkShip'])->name('bulk-ship');
        Route::post('/bulk-delete', [OrderController::class, 'bulkDelete'])->name('bulk-delete');

        // Reports & Stats
        Route::get('/statistics', [OrderController::class, 'statistics'])->name('statistics');
        Route::get('/profit-analysis', [OrderController::class, 'profitAnalysis'])->name('profit-analysis');
        Route::get('/export', [OrderController::class, 'export'])->name('export');

        // Templates
        Route::post('/{order}/duplicate', [OrderController::class, 'duplicate'])->name('duplicate');
        Route::post('/{order}/save-as-template', [OrderController::class, 'saveAsTemplate'])->name('save-as-template');
        Route::get('/templates', [OrderController::class, 'templates'])->name('templates');

        // Assignment
        Route::post('/{order}/assign', [OrderController::class, 'assignToUser'])->name('assign');

        // Search
        Route::get('/search', [OrderController::class, 'search'])->name('search');
    });


    // -------------------------------------
    // 🏪 تامین‌کنندگان (Suppliers)
    // -------------------------------------
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::post('{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{supplier}/purchases', [SupplierController::class, 'purchases'])
            ->name('purchases');
    });
    Route::resource('suppliers', SupplierController::class);

    // -------------------------------------
    // 📦 محصولات (Products)
    // -------------------------------------
    Route::resource('products', ProductController::class);
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('low-stock', [ProductController::class, 'lowStock'])->name('low-stock');
        Route::get('trashed', [ProductController::class, 'trashed'])->name('trashed');
        Route::get('{id}/transactions', [ProductController::class, 'transactions'])->name('transactions');
        Route::get('{id}/batches', [ProductController::class, 'batches'])->name('batches');
        Route::post('{id}/restore', [ProductController::class, 'restore'])->name('restore');
        Route::delete('{id}/force-delete', [ProductController::class, 'forceDelete'])->name('force-delete');
        Route::post('{id}/calculate-cost', [ProductController::class, 'calculateCost'])->name('calculate-cost');
        Route::post('{id}/check-availability', [ProductController::class, 'checkAvailability'])->name('check-availability');
    });
// API برای دریافت بچ‌های محصول
    Route::get('/api/products/{product}/batches', [ProductController::class, 'getProductBatches'])
        ->middleware('auth')
        ->name('api.products.batches');
    // -------------------------------------
    // 📂 دسته‌بندی‌ها (Categories)
    // -------------------------------------
    Route::resource('categories', ProductCategoryController::class);
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::post('{category}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::get('{category}/products', [ProductCategoryController::class, 'products'])
            ->name('products');
    });


    // -------------------------------------
    // 🏢 انبارها (Warehouses)
    // -------------------------------------
    // مسیرهای انبار
    Route::prefix('warehouses')->name('warehouses.')->group(function () {
        Route::get('/', [WarehouseController::class, 'index'])->name('index');
        Route::get('/create', [WarehouseController::class, 'create'])->name('create');
        Route::post('/', [WarehouseController::class, 'store'])->name('store');
        Route::get('/{warehouse}', [WarehouseController::class, 'show'])->name('show');
        Route::get('/{warehouse}/edit', [WarehouseController::class, 'edit'])->name('edit');
        Route::put('/{warehouse}', [WarehouseController::class, 'update'])->name('update');
        Route::delete('/{warehouse}', [WarehouseController::class, 'destroy'])->name('destroy');

        Route::get('/{warehouse}/inventory', [WarehouseController::class, 'inventory'])->name('inventory');
        Route::get('/{warehouse}/inventory-report', [WarehouseController::class, 'inventoryReport'])->name('inventory-report');
        Route::get('/{warehouse}/batches', [WarehouseController::class, 'batches'])->name('batches');
        Route::get('/{warehouse}/expiring-batches', [WarehouseController::class, 'expiringBatches'])->name('expiring-batches');
        Route::get('/{warehouse}/transactions', [WarehouseController::class, 'transactions'])->name('transactions');
        Route::get('/{warehouse}/statistics', [WarehouseController::class, 'statistics'])->name('statistics');

        // عملیات موجودی
        Route::get('/{warehouse}/receive', [WarehouseController::class, 'receiveForm'])->name('receive-form');
        Route::post('/{warehouse}/receive', [WarehouseController::class, 'receive'])->name('receive');
        Route::get('/{warehouse}/issue', [WarehouseController::class, 'issueForm'])->name('issue-form');
        Route::post('/{warehouse}/issue', [WarehouseController::class, 'issue'])->name('issue');
        Route::get('/{warehouse}/transfer', [WarehouseController::class, 'transferForm'])->name('transfer-form');
        Route::post('/{warehouse}/transfer', [WarehouseController::class, 'transfer'])->name('transfer');
        Route::get('/{warehouse}/adjust', [WarehouseController::class, 'adjustForm'])->name('adjust-form');
        Route::post('/{warehouse}/adjust', [WarehouseController::class, 'adjust'])->name('adjust');

        // تغییر وضعیت
        Route::post('/{warehouse}/toggle-status', [WarehouseController::class, 'toggleStatus'])->name('toggle-status');
    });


    // -------------------------------------
    // 📊 موجودی و بچ‌ها (Inventory & Batches)
    // -------------------------------------
    Route::prefix('inventories-batches')->name('inventories-batches.')->group(function () {
        // Custom routes (باید قبل از resource باشند)
        Route::get('expiring', [InventoryBatchController::class, 'expiring'])
            ->name('expiring');
        Route::get('expired', [InventoryBatchController::class, 'expired'])
            ->name('expired');
        Route::get('low-stock', [InventoryBatchController::class, 'lowStock'])
            ->name('low-stock');

        // Batch specific routes
        Route::get('{batch}/details', [InventoryBatchController::class, 'details'])
            ->name('details');
        Route::post('{batch}/adjust', [InventoryBatchController::class, 'adjust'])
            ->name('adjust');
        Route::post('{batch}/mark-as-waste', [InventoryBatchController::class, 'markAsWaste'])
            ->name('mark-as-waste');

        // Product and Warehouse specific batches
        Route::get('product/{product}', [InventoryBatchController::class, 'productBatches'])
            ->name('product-batches');
        Route::get('warehouse/{warehouse}', [InventoryBatchController::class, 'warehouseBatches'])
            ->name('warehouse-batches');
    });

    // Resource routes
    Route::resource('inventories-batches', InventoryBatchController::class);

    // 🔄 تراکنش‌های انبار (Warehouse Transactions)
    // -------------------------------------
    Route::prefix('warehouse-transactions')->name('warehouse-transactions.')->group(function () {
        // 📋 لیست و جزئیات
        Route::get('/', [WarehouseTransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [WarehouseTransactionController::class, 'show'])->name('show');

        // 🎯 عملیات تراکنش
        Route::post('/receive', [WarehouseTransactionController::class, 'receive'])->name('receive');
        Route::post('/issue', [WarehouseTransactionController::class, 'issue'])->name('issue');
        Route::post('/transfer', [WarehouseTransactionController::class, 'transfer'])->name('transfer');

        // ✅ تایید/لغو/برگشت
        Route::post('/{transaction}/confirm', [WarehouseTransactionController::class, 'confirm'])->name('confirm');
        Route::post('/{transaction}/cancel', [WarehouseTransactionController::class, 'cancel'])->name('cancel');
        Route::post('/{transaction}/reverse', [WarehouseTransactionController::class, 'reverse'])->name('reverse');

        // 📥 خروجی CSV
        Route::get('/export', [WarehouseTransactionController::class, 'exportCsv'])->name('export');
    });


    // -------------------------------------
    // 👥 کاربران (Users)
    // -------------------------------------
    Route::prefix('users')->name('users.')->group(function () {
        Route::post('{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('toggle-status');
        Route::post('{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('reset-password');
    });
    Route::resource('users', UserController::class);

    // -------------------------------------
    // 💰 هزینه‌ها (Expenses)
    // -------------------------------------
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::post('{expense}/approve', [ExpenseController::class, 'approve'])
            ->name('approve');
        Route::post('{expense}/reject', [ExpenseController::class, 'reject'])
            ->name('reject');
    });
    Route::resource('expenses', ExpenseController::class);

    // -------------------------------------
    // 🔐 نقش‌ها و دسترسی‌ها (Roles & Permissions)
    // -------------------------------------
    Route::resource('roles', RoleController::class);

    // -------------------------------------
    // 📄 پیش‌فاکتورها (Proforma Invoices)
    // -------------------------------------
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
    Route::resource('proforma-invoices', ProformaInvoiceController::class);

    // -------------------------------------
    // 📊 گزارشات (Reports)
    // -------------------------------------
    Route::prefix('reports')->name('reports.')->group(function () {
        // گزارش موجودی
        Route::get('/', [ReportController::class, 'index'])->name('inventories');
        Route::get('/inventories', [ReportController::class, 'inventoryReport'])->name('inventories');
        Route::get('/inventories/export-excel', [ReportController::class, 'exportInventoryExcel'])->name('inventories.export-excel');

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

    Route::get('/warehouse/orders', [OrderController::class, 'warehouseOrders'])
        ->name('warehouse.orders');
    Route::get('/orders/{order}/prepare', [OrderController::class, 'prepareForm'])
        ->name('orders.prepare-form');
    Route::post('/orders/{order}/prepare', [OrderController::class, 'markAsPrepared'])
        ->name('orders.prepare');
    Route::get('/orders/{order}/package', [OrderController::class, 'packageForm'])
        ->name('orders.package-form');
    Route::post('/orders/{order}/mark-ready', [OrderController::class, 'markAsReady'])
        ->name('orders.mark-ready');
    Route::get('/orders/{order}/ship', [OrderController::class, 'shipForm'])
        ->name('orders.ship-form');
    Route::post('/orders/{order}/ship', [OrderController::class, 'markAsShipped'])
        ->name('orders.ship');
    Route::post('/orders/{order}/deliver', [OrderController::class, 'markAsDelivered'])
        ->name('orders.deliver');
    Route::get('/warehouse/dashboard', [WarehouseController::class, 'dashboard'])
        ->name('warehouse.dashboard');
    Route::get('/orders/{order}/status-history', [OrderController::class, 'statusHistory'])
        ->name('orders.status-history');
    Route::post('/orders/{order}/assign', [OrderController::class, 'assignToUser'])
        ->name('orders.assign');

    // ---------------------------------------------------------
    //  FINANCE SUMMARY (خلاصه مالی مشتری)
    // ---------------------------------------------------------
    Route::get('/customers/{customer}/finance/summary',
        [FinanceController::class, 'summary']
    )->name('finance.summary');


    // ---------------------------------------------------------
    //  CUSTOMER LEDGER (دفتر حساب مشتری)
    // ---------------------------------------------------------
    Route::get('/customers/{customer}/ledger',
        [LedgerController::class, 'customerLedger']
    )->name('ledger.customer');

    Route::get('/ledger/{ledger}',
        [LedgerController::class, 'show']
    )->name('ledger.show');

    // ---------------------------------------------------------
    //  PAYMENTS (پرداخت‌ها)
    // ---------------------------------------------------------
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/create', [PaymentController::class, 'create'])->name('create'); // اضافه شد
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}', [PaymentController::class, 'show'])->name('show');
        Route::get('/{payment}/edit', [PaymentController::class, 'edit'])->name('edit'); // اضافه شد
        Route::put('/{payment}', [PaymentController::class, 'update'])->name('update'); // اضافه شد
        Route::delete('/{payment}', [PaymentController::class, 'destroy'])->name('destroy'); // اضافه شد
    });

// ---------------------------------------------------------
//  INSTALLMENTS (اقساط)
// ---------------------------------------------------------
    Route::prefix('installments')->name('installments.')->group(function () {
        Route::get('/', [InstallmentController::class, 'index'])->name('index');
        Route::get('/create', [InstallmentController::class, 'create'])->name('create'); // اضافه شد
        Route::post('/', [InstallmentController::class, 'store'])->name('store');
        Route::get('/{installment}', [InstallmentController::class, 'show'])->name('show');
        Route::get('/{installment}/edit', [InstallmentController::class, 'edit'])->name('edit'); // اضافه شد
        Route::put('/{installment}', [InstallmentController::class, 'update'])->name('update'); // اضافه شد
        Route::delete('/{installment}', [InstallmentController::class, 'destroy'])->name('destroy'); // اضافه شد
        Route::post('/{installment}/pay', [InstallmentController::class, 'pay'])->name('pay');
    });


    // ---------------------------------------------------------
//  CUSTOMER LEDGER (دفتر حساب مشتری) - ویو
// ---------------------------------------------------------
    Route::prefix('customers/{customer}/ledger')->name('ledger.')->group(function () {
        Route::get('/', [LedgerController::class, 'customerLedger'])->name('customer');
        Route::get('/search', [LedgerController::class, 'search'])->name('search');
        Route::get('/export-excel', [LedgerController::class, 'exportExcel'])->name('export-excel');
        Route::get('/print', [LedgerController::class, 'print'])->name('print');
    });

    Route::get('/ledger/{ledger}', [LedgerController::class, 'show'])->name('ledger.show');

    Route::get('/api/customers/{customer}/orders', function (App\Models\Customer $customer) {
        return $customer->orders()->select('id', 'order_number', 'total_price')->get();
    });

    Route::prefix('smart-pricing')->name('smart-pricing.')->group(function () {
        Route::get('/', [SmartPricingController::class, 'index'])->name('index');
        Route::post('/product-stats', [SmartPricingController::class, 'getProductStats'])->name('product-stats');
        Route::post('/calculate', [SmartPricingController::class, 'calculate'])->name('calculate');
        Route::get('/get-products', [SmartPricingController::class, 'getProducts'])->name('get-products'); // اضافه شد
    });
});


require __DIR__ . '/auth.php';

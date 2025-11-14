<?php

namespace App\Http\Controllers;

use App\Models\WarehouseTransaction;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\InventoryBatch;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WarehouseTransactionController extends Controller
{
    /**
     * 📋 نمایش لیست تمام تراکنش‌ها
     */
    public function index(Request $request)
    {
        $query = WarehouseTransaction::with([
            'product',
            'warehouse',
            'batch',
            'order',
            'user'
        ]);

        // فیلتر بر اساس نوع تراکنش
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // فیلتر بر اساس محصول
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // فیلتر بر اساس انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر بر اساس بچ
        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // فیلتر بر اساس سفارش
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        // فیلتر بر اساس کاربر
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // فیلتر بر اساس بازه زمانی
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        // جستجو در شماره مرجع و یادداشت‌ها
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'LIKE', "%{$search}%")
                    ->orWhere('notes', 'LIKE', "%{$search}%");
            });
        }

        // مرتب‌سازی
        $sortBy = $request->get('sort_by', 'transaction_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $transactions = $query->paginate(50);

        // آمار کلی
        $stats = $this->calculateStats($request);

        // داده‌های مورد نیاز برای فیلترها
        $products = Product::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $types = ['in', 'out', 'transfer', 'adjustment'];

        return view('warehouse-transactions.index', compact(
            'transactions',
            'stats',
            'products',
            'warehouses',
            'types'
        ));
    }

    /**
     * 📄 نمایش جزئیات یک تراکنش
     */
    public function show($id)
    {
        $transaction = WarehouseTransaction::with([
            'product.category',
            'warehouse',
            'batch',
            'order.customer',
            'user',
            'sourceWarehouse', // برای تراکنش‌های انتقال
            'destinationWarehouse' // برای تراکنش‌های انتقال
        ])->findOrFail($id);

        // محاسبه اطلاعات بیشتر
        $transactionInfo = [
            'total_value' => $transaction->quantity * $transaction->unit_cost,
            'days_ago' => $transaction->transaction_date->diffInDays(now()),
            'can_reverse' => $this->canReverse($transaction),
        ];

        // اگر تراکنش مربوط به یک سفارش است، اطلاعات سفارش را نمایش بده
        if ($transaction->order) {
            $transactionInfo['order_details'] = [
                'order_number' => $transaction->order->order_number,
                'customer_name' => $transaction->order->customer->name ?? 'N/A',
                'order_status' => $transaction->order->status,
                'order_total' => $transaction->order->total_amount,
            ];
        }

        return view('warehouse-transactions.show', compact('transaction', 'transactionInfo'));
    }

    /**
     * 📝 فرم ایجاد تراکنش جدید (دستی)
     */
    public function create()
    {
        $products = Product::where('status', 'active')->get();
        $warehouses = Warehouse::where('status', 'active')->get();
        $types = ['in', 'out', 'adjustment'];

        return view('warehouse-transactions.create', compact('products', 'warehouses', 'types'));
    }

    /**
     * 💾 ذخیره تراکنش جدید (دستی)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'batch_id' => 'nullable|exists:inventory_batches,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'transaction_date' => 'required|date|before_or_equal:today',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // اگر نوع تراکنش 'out' است، بررسی موجودی
            if ($validated['type'] === 'out') {
                $available = $this->getAvailableQuantity(
                    $validated['product_id'],
                    $validated['warehouse_id']
                );

                if ($available < $validated['quantity']) {
                    return back()
                        ->withInput()
                        ->with('error', "موجودی کافی نیست. موجودی فعلی: {$available}");
                }
            }

            // ایجاد تراکنش
            $transaction = WarehouseTransaction::create([
                'product_id' => $validated['product_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'batch_id' => $validated['batch_id'] ?? null,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'unit_cost' => $validated['unit_cost'],
                'transaction_date' => $validated['transaction_date'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // به‌روزرسانی موجودی بر اساس نوع تراکنش
            $this->updateInventoryFromTransaction($transaction);

            DB::commit();

            return redirect()
                ->route('warehouse-transactions.show', $transaction->id)
                ->with('success', 'تراکنش با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'خطا در ثبت تراکنش: ' . $e->getMessage());
        }
    }

    /**
     * 🔄 برگشت زدن تراکنش (Reverse Transaction)
     */
    public function reverse($id)
    {
        $transaction = WarehouseTransaction::findOrFail($id);

        if (!$this->canReverse($transaction)) {
            return back()->with('error', 'این تراکنش قابل برگشت نیست.');
        }

        try {
            DB::beginTransaction();

            // ایجاد تراکنش معکوس
            $reverseType = $this->getReverseType($transaction->type);
            $reverseQuantity = $transaction->quantity;

            $reversedTransaction = WarehouseTransaction::create([
                'product_id' => $transaction->product_id,
                'warehouse_id' => $transaction->warehouse_id,
                'batch_id' => $transaction->batch_id,
                'type' => $reverseType,
                'quantity' => $reverseQuantity,
                'unit_cost' => $transaction->unit_cost,
                'transaction_date' => now(),
                'reference_number' => 'REV-' . $transaction->reference_number,
                'notes' => "تراکنش برگشتی از تراکنش #{$transaction->id}",
                'user_id' => auth()->id(),
                'parent_transaction_id' => $transaction->id,
            ]);

            // به‌روزرسانی موجودی
            $this->updateInventoryFromTransaction($reversedTransaction);

            // علامت‌گذاری تراکنش اصلی به عنوان برگشت خورده
            $transaction->update(['is_reversed' => true]);

            DB::commit();

            return redirect()
                ->route('warehouse-transactions.show', $reversedTransaction->id)
                ->with('success', 'تراکنش با موفقیت برگشت زده شد.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'خطا در برگشت تراکنش: ' . $e->getMessage());
        }
    }

    /**
     * 📊 نمایش تراکنش‌های یک محصول خاص
     */
    public function productTransactions($productId)
    {
        $product = Product::findOrFail($productId);

        $transactions = WarehouseTransaction::where('product_id', $productId)
            ->with(['warehouse', 'batch', 'order', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(50);

        // آمار محصول
        $stats = [
            'total_in' => WarehouseTransaction::where('product_id', $productId)
                ->whereIn('type', ['in', 'adjustment'])
                ->where(function($q) {
                    $q->where('type', '!=', 'adjustment')
                        ->orWhere(DB::raw('CAST(quantity AS SIGNED)'), '>', 0);
                })
                ->sum('quantity'),
            'total_out' => WarehouseTransaction::where('product_id', $productId)
                ->whereIn('type', ['out', 'adjustment'])
                ->where(function($q) {
                    $q->where('type', '!=', 'adjustment')
                        ->orWhere(DB::raw('CAST(quantity AS SIGNED)'), '<', 0);
                })
                ->sum('quantity'),
            'net_movement' => WarehouseTransaction::where('product_id', $productId)
                    ->selectRaw('
                    SUM(CASE
                        WHEN type = "in" THEN quantity
                        WHEN type = "out" THEN -quantity
                        ELSE quantity
                    END) as net
                ')
                    ->value('net') ?? 0,
        ];

        return view('warehouse-transactions.product-transactions', compact('product', 'transactions', 'stats'));
    }

    /**
     * 📊 نمایش تراکنش‌های یک انبار خاص
     */
    public function warehouseTransactions($warehouseId, Request $request)
    {
        $warehouse = Warehouse::findOrFail($warehouseId);

        $query = WarehouseTransaction::where('warehouse_id', $warehouseId)
            ->with(['product', 'batch', 'order', 'user']);

        // فیلتر بر اساس بازه زمانی
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        // فیلتر بر اساس نوع
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(50);

        // آمار انبار
        $stats = [
            'total_transactions' => $transactions->total(),
            'total_in' => WarehouseTransaction::where('warehouse_id', $warehouseId)
                ->where('type', 'in')
                ->sum('quantity'),
            'total_out' => WarehouseTransaction::where('warehouse_id', $warehouseId)
                ->where('type', 'out')
                ->sum('quantity'),
            'total_value' => WarehouseTransaction::where('warehouse_id', $warehouseId)
                ->where('type', 'in')
                ->sum(DB::raw('quantity * unit_cost')),
        ];

        return view('warehouse-transactions.warehouse-transactions', compact('warehouse', 'transactions', 'stats'));
    }

    /**
     * 📊 نمایش تراکنش‌های یک بچ خاص
     */
    public function batchTransactions($batchId)
    {
        $batch = InventoryBatch::with(['product', 'warehouse'])->findOrFail($batchId);

        $transactions = WarehouseTransaction::where('batch_id', $batchId)
            ->with(['warehouse', 'order', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->get();

        // آمار بچ
        $stats = [
            'total_transactions' => $transactions->count(),
            'total_in' => $transactions->where('type', 'in')->sum('quantity'),
            'total_out' => $transactions->where('type', 'out')->sum('quantity'),
            'current_quantity' => $batch->available_quantity,
        ];

        return view('warehouse-transactions.batch-transactions', compact('batch', 'transactions', 'stats'));
    }

    /**
     * 📊 نمایش تراکنش‌های یک سفارش خاص
     */
    public function orderTransactions($orderId)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($orderId);

        $transactions = WarehouseTransaction::where('order_id', $orderId)
            ->with(['product', 'warehouse', 'batch', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->get();

        // آمار سفارش
        $stats = [
            'total_items' => $order->items->count(),
            'total_quantity_ordered' => $order->items->sum('quantity'),
            'total_quantity_processed' => $transactions->sum('quantity'),
            'processing_percentage' => $order->items->sum('quantity') > 0
                ? ($transactions->sum('quantity') / $order->items->sum('quantity')) * 100
                : 0,
        ];

        return view('warehouse-transactions.order-transactions', compact('order', 'transactions', 'stats'));
    }

    /**
     * 📊 گزارش حرکت کالا (Movement Report)
     */
    public function movementReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $movements = WarehouseTransaction::selectRaw('
                product_id,
                warehouse_id,
                SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in,
                SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out,
                SUM(CASE
                    WHEN type = "in" THEN quantity
                    WHEN type = "out" THEN -quantity
                    ELSE 0
                END) as net_movement,
                COUNT(*) as transaction_count
            ')
            ->with(['product', 'warehouse'])
            ->whereBetween('transaction_date', [$dateFrom, $dateTo])
            ->groupBy('product_id', 'warehouse_id')
            ->having('transaction_count', '>', 0)
            ->get();

        // آمار کلی
        $stats = [
            'total_products' => $movements->unique('product_id')->count(),
            'total_warehouses' => $movements->unique('warehouse_id')->count(),
            'total_transactions' => WarehouseTransaction::whereBetween('transaction_date', [$dateFrom, $dateTo])->count(),
            'total_in' => $movements->sum('total_in'),
            'total_out' => $movements->sum('total_out'),
        ];

        return view('warehouse-transactions.movement-report', compact('movements', 'stats', 'dateFrom', 'dateTo'));
    }

    /**
     * 📤 خروجی CSV تراکنش‌ها
     */
    public function exportCsv(Request $request)
    {
        $query = WarehouseTransaction::with(['product', 'warehouse', 'batch', 'order', 'user']);

        // اعمال فیلترها (مشابه متد index)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        $filename = 'warehouse_transactions_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');

            // BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'شناسه',
                'تاریخ',
                'نوع',
                'محصول',
                'انبار',
                'شماره بچ',
                'مقدار',
                'هزینه واحد',
                'ارزش کل',
                'شماره مرجع',
                'کاربر',
                'یادداشت'
            ]);

            // Data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->transaction_date->format('Y-m-d H:i:s'),
                    $this->getTypeName($transaction->type),
                    $transaction->product->name ?? 'N/A',
                    $transaction->warehouse->name ?? 'N/A',
                    $transaction->batch->batch_number ?? 'N/A',
                    $transaction->quantity,
                    $transaction->unit_cost,
                    $transaction->quantity * $transaction->unit_cost,
                    $transaction->reference_number ?? '',
                    $transaction->user->name ?? 'N/A',
                    $transaction->notes ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * 🔧 متدهای کمکی (Helper Methods)
     */

    /**
     * محاسبه آمار کلی
     */
    private function calculateStats($request)
    {
        $query = WarehouseTransaction::query();

        // اعمال فیلترهای مشابه متد index
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        return [
            'total_transactions' => $query->count(),
            'total_in' => (clone $query)->where('type', 'in')->sum('quantity'),
            'total_out' => (clone $query)->where('type', 'out')->sum('quantity'),
            'total_value' => (clone $query)->where('type', 'in')->sum(DB::raw('quantity * unit_cost')),
            'unique_products' => (clone $query)->distinct('product_id')->count(),
            'unique_warehouses' => (clone $query)->distinct('warehouse_id')->count(),
        ];
    }

    /**
     * دریافت موجودی در دسترس
     */
    private function getAvailableQuantity($productId, $warehouseId)
    {
        $inventory = \App\Models\CurrentInventory::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        return $inventory ? $inventory->quantity : 0;
    }

    /**
     * به‌روزرسانی موجودی بر اساس تراکنش
     */
    private function updateInventoryFromTransaction($transaction)
    {
        $inventory = \App\Models\CurrentInventory::firstOrCreate(
            [
                'product_id' => $transaction->product_id,
                'warehouse_id' => $transaction->warehouse_id,
            ],
            [
                'quantity' => 0,
                'unit_cost' => $transaction->unit_cost,
            ]
        );

        $quantityChange = 0;

        switch ($transaction->type) {
            case 'in':
                $quantityChange = $transaction->quantity;
                break;
            case 'out':
                $quantityChange = -$transaction->quantity;
                break;
            case 'adjustment':
                $quantityChange = $transaction->quantity; // می‌تواند مثبت یا منفی باشد
                break;
        }

        $newQuantity = $inventory->quantity + $quantityChange;

        // محاسبه میانگین وزنی هزینه (فقط برای تراکنش‌های ورودی)
        if ($quantityChange > 0 && $newQuantity > 0) {
            $totalCost = ($inventory->quantity * $inventory->unit_cost) +
                ($quantityChange * $transaction->unit_cost);
            $newUnitCost = $totalCost / $newQuantity;
        } else {
            $newUnitCost = $inventory->unit_cost;
        }

        $inventory->update([
            'quantity' => max(0, $newQuantity), // جلوگیری از موجودی منفی
            'unit_cost' => $newUnitCost,
            'last_updated' => now(),
        ]);
    }

    /**
     * بررسی امکان برگشت تراکنش
     */
    private function canReverse($transaction)
    {
        // تراکنش‌های برگشت خورده قابل برگشت مجدد نیستند
        if ($transaction->is_reversed) {
            return false;
        }

        // تراکنش‌های قدیمی‌تر از 30 روز قابل برگشت نیستند
        if ($transaction->transaction_date < now()->subDays(30)) {
            return false;
        }

        // تراکنش‌های مربوط به سفارش‌های تکمیل شده قابل برگشت نیستند
        if ($transaction->order && $transaction->order->status === 'completed') {
            return false;
        }

        return true;
    }

    /**
     * دریافت نوع معکوس تراکنش
     */
    private function getReverseType($type)
    {
        $reverseMap = [
            'in' => 'out',
            'out' => 'in',
            'adjustment' => 'adjustment',
        ];

        return $reverseMap[$type] ?? $type;
    }

    /**
     * دریافت نام فارسی نوع تراکنش
     */
    private function getTypeName($type)
    {
        $names = [
            'in' => 'ورود',
            'out' => 'خروج',
            'transfer' => 'انتقال',
            'adjustment' => 'تعدیل',
        ];

        return $names[$type] ?? $type;
    }
}

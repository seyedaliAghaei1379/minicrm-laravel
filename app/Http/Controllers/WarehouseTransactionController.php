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
//    public function index(Request $request)
//    {
//        $query = WarehouseTransaction::with(['warehouse', 'product', 'batches']);
//
//        // فیلتر نوع
//        if ($request->filled('transaction_type')) {
//            $query->where('transaction_type', $request->type);
//        }
//
//        // فیلتر انبار
//        if ($request->filled('warehouse_id')) {
//            $query->where('warehouse_id', $request->warehouse_id);
//        }
//
//        // فیلتر محصول
//        if ($request->filled('product_id')) {
//            $query->where('product_id', $request->product_id);
//        }
//
//        // فیلتر بچ
//        if ($request->filled('batch_id')) {
//            $query->whereHas('batches', function($q) use ($request) {
//                $q->where('batch_id', $request->batch_id);
//            });
//        }
//
//        // فیلتر سفارش
//        if ($request->filled('order_id')) {
//            $query->where('order_id', $request->order_id);
//        }
//
//        // فیلتر تاریخ
//        if ($request->filled('from_date')) {
//            $query->whereDate('transaction_date', '>=', $request->from_date);
//        }
//        if ($request->filled('to_date')) {
//            $query->whereDate('transaction_date', '<=', $request->to_date);
//        }
//
//        // فیلتر وضعیت
//        if ($request->filled('status')) {
//            $query->where('status', $request->status);
//        }
//
//        $transactions = $query->latest()->paginate(20);
//
//        // داده‌های فیلترها
//        $warehouses = Warehouse::active()->get();
//        $products = Product::active()->get();
//
//        return view('warehouse-transactions.index', compact('transactions', 'warehouses', 'products'));
//    }
    public function index(Request $request)
    {
        $query = WarehouseTransaction::with(['warehouse', 'product', 'batches']);

        // ✅ محاسبه آمار قبل از اعمال فیلترها
        $stats = $this->calculateStats($request);

        // فیلتر نوع (✅ اصلاح: transaction_type به جای type)
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // فیلتر انبار
        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // فیلتر محصول
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // فیلتر بچ (✅ اصلاح شد)
        if ($request->filled('batch_id')) {
            $query->whereHas('batches', function($q) use ($request) {
                $q->where('inventory_batches.id', $request->batch_id);
            });
        }

        // فیلتر تاریخ
        if ($request->filled('from_date')) {
            $query->whereDate('transaction_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('transaction_date', '<=', $request->to_date);
        }

        // فیلتر وضعیت
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest('transaction_date')->paginate(20);

        // داده‌های فیلترها
        $warehouses = Warehouse::where('status', 'active')->get();
        $products = Product::where('status', 'active')->get();

        // ✅ ارسال $stats به View
        return view('warehouse-transactions.index', compact(
            'transactions',
            'warehouses',
            'products',
            'stats' // ✅ اضافه شد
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
    public function calculateStats($request)
    {
        $query = WarehouseTransaction::query();

        // اعمال فیلترها
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('transaction_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('transaction_date', '<=', $request->to_date);
        }

        // ✅ محاسبه total_value از جدول transaction_batch_details
        $totalValueQuery = WarehouseTransaction::query()
            ->join('transaction_batch_details', 'warehouse_transactions.id', '=', 'transaction_batch_details.transaction_id')
            ->where('warehouse_transactions.transaction_type', 'IN');

        // اعمال فیلترهای مشابه
        if ($request->filled('product_id')) {
            $totalValueQuery->where('warehouse_transactions.product_id', $request->product_id);
        }

        if ($request->filled('warehouse_id')) {
            $totalValueQuery->where('warehouse_transactions.warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('from_date')) {
            $totalValueQuery->whereDate('warehouse_transactions.transaction_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $totalValueQuery->whereDate('warehouse_transactions.transaction_date', '<=', $request->to_date);
        }

        return [
            'total_transactions' => $query->count(),
            'total_in' => (clone $query)->where('transaction_type', 'IN')->sum('quantity'),
            'total_out' => (clone $query)->where('transaction_type', 'OUT')->sum('quantity'),
            'total_value' => $totalValueQuery->sum('transaction_batch_details.total_cost'), // ✅ اصلاح شد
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

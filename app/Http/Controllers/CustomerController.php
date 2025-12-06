<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Helpers\DateHelper;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomerController extends Controller
{
    /**
     * نمایش فهرست مشتریان با فیلتر و جستجو
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $status = $request->get('status');

        $customers = Customer::withCount('orders')
            ->when($search, fn($q) => $q->search($search))
            ->when($type, fn($q, $type) => $q->where('type', $type))
            ->when($status, function ($q, $status) {
                return match ($status) {
                    'active' => $q->where('status', 'active'),
                    'inactive' => $q->where('status', 'inactive'),
                    'suspended' => $q->where('status', 'suspended'),
                    'debtor' => $q->where('balance', '>', 0),
                    'over_limit' => $q->whereRaw('balance > credit_limit AND credit_limit > 0'),
                    default => $q,
                };
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        // آمار کلی
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $legalCustomers = Customer::where('type', 'حقوقی')->count();
        $totalBalance = Customer::sum('balance');

        return view('customers.index', compact(
            'customers', 'search', 'type', 'status',
            'totalCustomers', 'activeCustomers', 'legalCustomers', 'totalBalance'
        ));
    }

    /**
     * فرم ایجاد مشتری جدید
     */
    public function create(): View
    {
        $cities = ['تهران', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'کرج', 'اهواز', 'سایر'];
        return view('customers.create', compact('cities'));
    }

    /**
     * ذخیره مشتری جدید
     */
    public function store(Request $request): RedirectResponse
    {
        Log::info('data for show', [
            'data' => $request->all()
        ]);

        // 🔹 تبدیل تاریخ شمسی به میلادی قبل از validation
        if ($request->filled('birth_date')) {
            $gregorianDate = \App\Helpers\DateHelper::toGregorian($request->birth_date);
            $request->merge([
                'birth_date' => $gregorianDate ? $gregorianDate->format('Y-m-d') : null
            ]);
        }
        Log::info('birth_date', [
            'gregorianDate' => $gregorianDate
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'national_code' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'economic_code' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'type' => 'required|in:حقیقی,حقوقی',
            'credit_limit' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric|min:0',
            'points' => 'nullable|integer|min:0',
            'birth_date' => 'nullable|date', // 🔹 حالا میلادی است
            'notes' => 'nullable|string|max:1000',
            'status' => 'in:active,inactive,suspended'
        ]);

        $validated['status'] = $validated['status'] ?? 'active';

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت ایجاد شد.');
    }


    /**
     * نمایش جزئیات مشتری
     */
    public function show(string $id): View
    {
        // ---------------------------------------------
        // 1) اطلاعات اصلی مشتری + سفارش‌ها + پرداخت‌ها + دفتر کل
        // ---------------------------------------------
        $customer = Customer::query()
            ->with([
                // آخرین 10 سفارش
                'orders' => fn($q) => $q->latest()->take(10),

                // آخرین 5 پرداخت
                'payments' => fn($q) => $q->latest()->take(5),

                // آخرین 10 تراکنش دفتر کل (اسم صحیح رابطه: ledgers)
                'ledgers' => fn($q) => $q->latest()->take(10),

                // آخرین 5 قسط
                'installments' => fn($q) => $q->latest()->take(5),
            ])
            ->withCount('orders')
            ->withSum('orders as total_spent', 'final_price') // چون مدل تو final_price دارد
            ->withSum('payments as total_paid', 'amount')
            ->findOrFail($id);

        // ---------------------------------------------
        // 2) محاسبه مانده حساب و اعتبار
        // (balance را تو خود مدل از Ledger به صورت داینامیک محاسبه می‌کنی)
        // ---------------------------------------------

        $balance = $customer->balance; // داینامیک از Ledger
        $creditLimit = $customer->credit_limit ?? 0;
        $creditAvailable = $creditLimit - $balance;

        // ---------------------------------------------
        // 3) آمار خرید ماهانه برای نمودار (12 ماه گذشته)
        // ---------------------------------------------
        $monthlyStats = Order::query()
            ->selectRaw('SUM(final_price) as total, MONTH(created_at) as month')
            ->where('customer_id', $id)
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        Log::info('data customer show' , [
            'customer' => $customer,
            'monthlyStats' => $monthlyStats,
            'balance' => $balance,
            'creditAvailable' => $creditAvailable,
            'creditLimit' => $creditLimit,
        ]);
        // ---------------------------------------------
        // 4) خروجی به صفحه
        // ---------------------------------------------
        return view('customers.show', [
            'customer' => $customer,
            'monthlyStats' => $monthlyStats,
            'balance' => $balance,
            'creditAvailable' => $creditAvailable,
            'creditLimit' => $creditLimit,
        ]);
    }


    /**
     * فرم ویرایش مشتری
     */

    public function edit(string $id): View
    {
        $customer = Customer::findOrFail($id);

        $birthDateJalali = null;
        if ($customer->birth_date) {
            $birthDateJalali = \App\Helpers\DateHelper::toJalali($customer->birth_date);
            Log::info('Birth date converted to Jalali: ' . $birthDateJalali);
        }

        $cities = ['تهران', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'کرج', 'اهواز', 'سایر'];

        return view('customers.edit', compact('customer', 'cities', 'birthDateJalali'));
    }






    /**
     * بروزرسانی داده‌های مشتری
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        // 🔹 لاگ داده‌های ورودی
        Log::info('Update data received', [
            'customer_id' => $id,
            'data' => $request->all()
        ]);

        // 🔹 تبدیل تاریخ شمسی به میلادی قبل از validation
        if ($request->filled('birth_date')) {
            Log::info('Birth date before conversion', [
                'input' => $request->birth_date
            ]);

            $gregorianDate = \App\Helpers\DateHelper::toGregorian($request->birth_date);

            Log::info('Birth date after conversion', [
                'gregorian' => $gregorianDate ? $gregorianDate->format('Y-m-d') : 'NULL'
            ]);

            $request->merge([
                'birth_date' => $gregorianDate ? $gregorianDate->format('Y-m-d') : null
            ]);
        } else {
            Log::info('Birth date field is empty or not filled');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'national_code' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'economic_code' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'type' => 'required|in:حقیقی,حقوقی',
            'credit_limit' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric|min:0',
            'points' => 'nullable|integer|min:0',
            'birth_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'status' => 'in:active,inactive,suspended'
        ]);

        Log::info('Validated data', ['validated' => $validated]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت بروزرسانی شد.');
    }

    /**
     * حذف مشتری
     */
    public function destroy(string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);
        if ($customer->orders()->count() > 0) {
            return redirect()->route('customers.index')->with('error', 'امکان حذف مشتری دارای سفارش وجود ندارد.');
        }
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت حذف شد.');
    }

    /**
     * تغییر وضعیت مشتری
     */
    public function toggleStatus(string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);
        $customer->status = $customer->status === 'active' ? 'inactive' : 'active';
        $customer->save();

        $statusText = $customer->status === 'active' ? 'فعال' : 'غیرفعال';
        return redirect()->back()->with('success', "وضعیت مشتری به {$statusText} تغییر یافت.");
    }

    /**
     * خروجی گرفتن از مشتری‌ها (Excel)
     */
    public function exportCustomers()
    {
        $customers = Customer::all()->map(fn($c) => [
            'نام' => $c->name,
            'ایمیل' => $c->email,
            'تلفن' => $c->phone,
            'موبایل' => $c->mobile,
            'کد ملی' => $c->national_code,
            'شهر' => $c->city,
            'آدرس' => $c->address,
            'سقف اعتبار' => $c->credit_limit,
            'مانده' => $c->balance,
            'امتیاز' => $c->points,
            'نوع' => $c->type,
            'وضعیت' => $c->status,
        ])->toArray();

        // اضافه کردن هدر ستون‌ها
        array_unshift($customers, [
            'نام' => 'نام',
            'ایمیل' => 'ایمیل',
            'تلفن' => 'تلفن',
            'موبایل' => 'موبایل',
            'کد ملی' => 'کد ملی',
            'شهر' => 'شهر',
            'آدرس' => 'آدرس',
            'سقف اعتبار' => 'سقف اعتبار',
            'مانده' => 'مانده',
            'امتیاز' => 'امتیاز',
            'نوع' => 'نوع',
            'وضعیت' => 'وضعیت',
        ]);

        $fileName = 'فهرست-مشتریان-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new \App\Exports\ArrayExport($customers), $fileName);
    }
    /**
     * خروجی گرفتن از مشتریان انتخاب شده
     */
    public function bulkExport(Request $request): BinaryFileResponse
    {
        $customerIds = $request->get('customer_ids', []);

        if (is_string($customerIds)) {
            $customerIds = explode(',', $customerIds);
        }

        $customers = Customer::when(!empty($customerIds), function($query) use ($customerIds) {
            return $query->whereIn('id', $customerIds);
        })
            ->get()
            ->map(function($customer) {
                return [
                    'نام' => $customer->name,
                    'ایمیل' => $customer->email,
                    'تلفن' => $customer->phone,
                    'موبایل' => $customer->mobile,
                    'کد ملی' => $customer->national_code,
                    'شهر' => $customer->city,
                    'آدرس' => $customer->address,
                    'نام شرکت' => $customer->company_name,
                    'کد اقتصادی' => $customer->economic_code,
                    'شماره ثبت' => $customer->registration_number,
                    'نوع' => $customer->type,
                    'سقف اعتبار' => $customer->credit_limit,
                    'مانده حساب' => $customer->balance,
                    'امتیاز' => $customer->points,
                    'وضعیت' => $this->getStatusText($customer->status),
                    'تعداد سفارشات' => $customer->orders_count ?? 0,
                    'تاریخ ایجاد' => $customer->created_at->format('Y/m/d')
                ];
            })->toArray();

        // اضافه کردن هدر ستون‌ها
        array_unshift($customers, [
            'نام' => 'نام',
            'ایمیل' => 'ایمیل',
            'تلفن' => 'تلفن',
            'موبایل' => 'موبایل',
            'کد ملی' => 'کد ملی',
            'شهر' => 'شهر',
            'آدرس' => 'آدرس',
            'نام شرکت' => 'نام شرکت',
            'کد اقتصادی' => 'کد اقتصادی',
            'شماره ثبت' => 'شماره ثبت',
            'نوع' => 'نوع',
            'سقف اعتبار' => 'سقف اعتبار',
            'مانده حساب' => 'مانده حساب',
            'امتیاز' => 'امتیاز',
            'وضعیت' => 'وضعیت',
            'تعداد سفارشات' => 'تعداد سفارشات',
            'تاریخ ایجاد' => 'تاریخ ایجاد'
        ]);

        $fileName = 'مشتریان-انتخاب-شده-' . now()->format('Y-m-d-His') . '.xlsx';

        $this->logBulkAction('export', count($customers) - 1); // -1 چون هدر رو حساب نمی‌کنیم

        return Excel::download(new \App\Exports\ArrayExport($customers), $fileName);
    }
    /**
     * دانلود فایل نمونه برای ایمپورت مشتریان
     */
    public function downloadSampleForExport(): BinaryFileResponse
    {
        $sampleData = [
            [
                'نام' => 'نام',
                'ایمیل' => 'ایمیل',
                'تلفن' => 'تلفن',
                'موبایل' => 'موبایل',
                'کد ملی' => 'کد ملی',
                'شهر' => 'شهر',
                'آدرس' => 'آدرس',
                'سقف اعتبار' => 'سقف اعتبار',
                'مانده' => 'مانده',
                'امتیاز' => 'امتیاز',
                'نوع' => 'نوع',
                'وضعیت' => 'وضعیت'
            ],
            [
                'نام' => 'علی احمدی',
                'ایمیل' => 'example@mail.com',
                'تلفن' => '02122223333',
                'موبایل' => '09120000000',
                'کد ملی' => '1234567890',
                'شهر' => 'تهران',
                'آدرس' => 'خیابان آزادی پلاک ۱۰',
                'سقف اعتبار' => '5000000',
                'مانده' => '200000',
                'امتیاز' => '120',
                'نوع' => 'حقیقی',
                'وضعیت' => 'active'
            ]
        ];

        $fileName = 'نمونه-فایل-مشتریان.xlsx';

        return Excel::download(new \App\Exports\ArrayExport($sampleData), $fileName);
    }



    /**
     * ایمپورت مشتری به‌صورت Ajax
     */
    public function importCustomersAjax(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'هیچ فایلی ارسال نشده است.'], 422);
        }

        $file = $request->file('file');
        if ($file->getClientOriginalExtension() !== 'xlsx') {
            return response()->json(['error' => 'نوع فایل باید Excel (.xlsx) باشد.'], 422);
        }

        $rows = Excel::toArray(null, $file)[0];
        $headers = $rows[0];
        unset($rows[0]);

        $inserted = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $data = array_combine($headers, $row);
            $mapped = [
                'name' => $data['نام'] ?? null,
                'email' => $data['ایمیل'] ?? null,
                'phone' => $data['تلفن'] ?? null,
                'mobile' => $data['موبایل'] ?? null,
                'national_code' => $data['کد ملی'] ?? null,
                'city' => $data['شهر'] ?? null,
                'address' => $data['آدرس'] ?? null,
                'credit_limit' => $data['سقف اعتبار'] ?? 0,
                'balance' => $data['مانده'] ?? 0,
                'points' => $data['امتیاز'] ?? 0,
                'type' => $data['نوع'] ?? 'حقیقی',
                'status' => $data['وضعیت'] ?? 'active',
            ];

            $validator = Validator::make($mapped, [
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255|unique:customers,email',
                'phone' => 'nullable|string|max:20',
                'mobile' => 'nullable|string|max:20',
                'national_code' => 'nullable|string|max:10',
                'city' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:500',
                'credit_limit' => 'nullable|numeric|min:0',
                'balance' => 'nullable|numeric|min:0',
                'points' => 'nullable|integer|min:0',
                'type' => 'in:حقیقی,حقوقی',
                'status' => 'in:active,inactive,suspended',
            ]);

            if ($validator->fails()) {
                $errors[] = ['row' => $index + 1, 'messages' => $validator->errors()->all()];
                continue;
            }

            Customer::create($mapped);
            $inserted++;
        }

        return !empty($errors)
            ? response()->json(['inserted' => $inserted, 'errors' => $errors], 422)
            : response()->json(['success' => true, 'inserted' => $inserted, 'message' => "{$inserted} مشتری وارد شد"]);
    }
    /**
     * عملیات گروهی بروزرسانی وضعیت مشتریان
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id',
            'status' => 'required|in:active,inactive,suspended'
        ]);

        try {
            $count = Customer::whereIn('id', $validated['customer_ids'])
                ->update(['status' => $validated['status']]);

            // ثبت لاگ فعالیت
            $this->logBulkAction('status_update', $count, [
                'status' => $validated['status']
            ]);

            return response()->json([
                'success' => true,
                'message' => "وضعیت {$count} مشتری با موفقیت بروزرسانی شد.",
                'count' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در بروزرسانی وضعیت مشتریان: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عملیات گروهی افزایش سقف اعتبار
     */
    public function bulkAddCredit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id',
            'amount' => 'required|numeric|min:0'
        ]);

        try {
            $customers = Customer::whereIn('id', $validated['customer_ids'])->get();
            $count = 0;

            foreach ($customers as $customer) {
                $customer->increment('credit_limit', $validated['amount']);
                $count++;
            }

            // ثبت لاگ فعالیت
            $this->logBulkAction('credit_increase', $count, [
                'amount' => $validated['amount']
            ]);

            return response()->json([
                'success' => true,
                'message' => "سقف اعتبار {$count} مشتری با موفقیت افزایش یافت.",
                'count' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در افزایش سقف اعتبار: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عملیات گروهی حذف مشتریان
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id'
        ]);

        try {
            $customers = Customer::whereIn('id', $validated['customer_ids'])
                ->withCount('orders')
                ->get();

            $deletedCount = 0;
            $hasOrders = [];

            foreach ($customers as $customer) {
                if ($customer->orders_count > 0) {
                    $hasOrders[] = $customer->name;
                    continue;
                }

                $customer->delete();
                $deletedCount++;
            }

            $message = "{$deletedCount} مشتری با موفقیت حذف شد.";
            if (!empty($hasOrders)) {
                $message .= " مشتریان زیر به دلیل داشتن سفارش قابل حذف نیستند: " . implode(', ', $hasOrders);
            }

            // ثبت لاگ فعالیت
            $this->logBulkAction('delete', $deletedCount, [
                'failed_count' => count($hasOrders)
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'deleted_count' => $deletedCount,
                'failed_count' => count($hasOrders),
                'failed_customers' => $hasOrders
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در حذف مشتریان: ' . $e->getMessage()
            ], 500);
        }
    }




    /**
     * تغییر وضعیت تک‌تک مشتریان (برای استفاده در bulk operations)
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);

        try {
            $oldStatus = $customer->status;
            $customer->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'وضعیت مشتری با موفقیت بروزرسانی شد.',
                'data' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'old_status' => $oldStatus,
                    'new_status' => $validated['status']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در بروزرسانی وضعیت: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * افزایش سقف اعتبار برای یک مشتری
     */
    public function addCredit(Request $request, string $id): JsonResponse
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0'
        ]);

        try {
            $oldCredit = $customer->credit_limit;
            $customer->increment('credit_limit', $validated['amount']);

            return response()->json([
                'success' => true,
                'message' => "سقف اعتبار {$validated['amount']} تومان افزایش یافت.",
                'data' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'old_credit' => $oldCredit,
                    'new_credit' => $customer->credit_limit,
                    'increase_amount' => $validated['amount']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در افزایش سقف اعتبار: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * دریافت وضعیت به صورت متن فارسی
     */
    private function getStatusText(string $status): string
    {
        return match($status) {
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'suspended' => 'معلق',
            default => 'نامشخص'
        };
    }

    /**
     * ثبت لاگ برای عملیات گروهی
     */
    private function logBulkAction(string $action, int $count, array $details = []): void
    {
        // اینجا می‌توانید سیستم لاگینگ خود را پیاده‌سازی کنید
        // برای مثال استفاده از Laravel Log یا ذخیره در دیتابیس
        \Log::info('Bulk customer action', [
            'action' => $action,
            'count' => $count,
            'user_id' => auth()->id(),
            'details' => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()
        ]);

        // یا اگر سیستم Audit دارید:
        // Activity::create([
        //     'user_id' => auth()->id(),
        //     'action' => 'bulk_' . $action,
        //     'description' => "عملیات گروهی بر روی {$count} مشتری",
        //     'details' => json_encode($details),
        //     'ip_address' => request()->ip()
        // ]);
    }

    /**
     * جستجوی مشتریان برای Autocomplete
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->get('q');

        $customers = Customer::when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('mobile', 'like', "%{$search}%")
                ->orWhere('company_name', 'like', "%{$search}%");
        })
            ->where('status', 'active')
            ->select('id', 'name', 'email', 'mobile', 'company_name')
            ->limit(10)
            ->get()
            ->map(function($customer) {
                return [
                    'id' => $customer->id,
                    'text' => $customer->name .
                        ($customer->company_name ? " ({$customer->company_name})" : '') .
                        ($customer->mobile ? " - {$customer->mobile}" : '')
                ];
            });

        return response()->json($customers);
    }
    public function orders(string $id): View
    {
        $customer = Customer::findOrFail($id);
        $orders = $customer->orders()->latest()->paginate(10);
        return view('customers.orders', compact('customer', 'orders'));
    }

    public function statement(string $id): View
    {
        $customer = Customer::findOrFail($id);
        // منطق صورتحساب رو اینجا پیاده‌سازی کن
        return view('customers.statement', compact('customer'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Helpers\DateHelper;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $status = $request->get('status');

        $customers = Customer::withCount('orders')
            ->when($search, function ($query, $search) {
                return $query->search($search);
            })
            ->when($type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($status, function ($query, $status) {
                if ($status === 'active') {
                    return $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    return $query->where('is_active', false);
                } elseif ($status === 'debtor') {
                    return $query->where('balance', '>', 0);
                } elseif ($status === 'over_limit') {
                    return $query->whereRaw('balance > credit_limit AND credit_limit > 0');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // آمار کلی
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('is_active', true)->count();
        $legalCustomers = Customer::where('type', 'حقوقی')->count();
        $totalBalance = Customer::sum('balance');

        return view('customers.index', compact(
            'customers',
            'search',
            'type',
            'status',
            'totalCustomers',
            'activeCustomers',
            'legalCustomers',
            'totalBalance'
        ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cities = ['تهران', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'کرج', 'اهواز', 'سایر'];

        return view('customers.create', compact('cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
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
            'balance' => 'nullable|numeric',
            'points' => 'nullable|integer|min:0',
            'birth_date' => 'nullable|string',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        // تبدیل تاریخ شمسی به میلادی
        if (!empty($validated['birth_date'])) {
            $gregorian = DateHelper::toGregorian($validated['birth_date']);
            $validated['birth_date'] = $gregorian ? $gregorian->format('Y-m-d') : null;
        }

        $validated['is_active'] = $request->has('is_active');

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'مشتری با موفقیت ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $customer = Customer::with(['orders' => function($query) {
            $query->orderBy('created_at', 'desc')->take(10);
        }])->findOrFail($id);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $customer = Customer::findOrFail($id);
        $cities = ['تهران', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'کرج', 'اهواز', 'سایر'];

        return view('customers.edit', compact('customer', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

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
            'balance' => 'nullable|numeric',
            'points' => 'nullable|integer|min:0',
            'birth_date' => 'nullable|string',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        // تبدیل تاریخ شمسی به میلادی
        if (!empty($validated['birth_date'])) {
            $gregorian = DateHelper::toGregorian($validated['birth_date']);
            $validated['birth_date'] = $gregorian ? $gregorian->format('Y-m-d') : null;
        }

        $validated['is_active'] = $request->has('is_active');

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'مشتری با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        // بررسی اینکه مشتری سفارش دارد یا نه
        if ($customer->orders()->count() > 0) {
            return redirect()->route('customers.index')
                ->with('error', 'امکان حذف مشتری دارای سفارش وجود ندارد.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'مشتری با موفقیت حذف شد.');
    }

    /**
     * تغییر وضعیت فعال/غیرفعال
     */
    public function toggleStatus(string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['is_active' => !$customer->is_active]);

        $status = $customer->is_active ? 'فعال' : 'غیرفعال';
        return redirect()->back()
            ->with('success', "وضعیت مشتری به {$status} تغییر یافت.");
    }

    /**
     * افزایش اعتبار
     */
    public function addCredit(Request $request, string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $customer->increment('credit_limit', $request->amount);

        return redirect()->back()
            ->with('success', "سقف اعتبار {$request->amount} تومان افزایش یافت.");
    }
}

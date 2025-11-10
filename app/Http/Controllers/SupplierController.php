<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $suppliers = Supplier::withCount('products')
            ->when($search, function ($query, $search) {
                return $query->search($search);
            })
            ->when($status, function ($query, $status) {
                if ($status === 'active') {
                    return $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    return $query->where('is_active', false);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // آمار کلی
        $totalSuppliers = Supplier::count();
        $activeSuppliers = Supplier::active()->count();
        $totalProductsFromSuppliers = Supplier::with('products')->get()->sum(function($supplier) {
            return $supplier->products->count();
        });

        return view('suppliers.index', compact(
            'suppliers',
            'search',
            'status',
            'totalSuppliers',
            'activeSuppliers',
            'totalProductsFromSuppliers'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $countries = ['ایران', 'ترکیه', 'چین', 'امارات', 'آلمان', 'سایر'];
        $paymentTerms = ['نقدی', '15 روزه', '30 روزه', '60 روزه', '90 روزه'];

        return view('suppliers.create', compact('countries', 'paymentTerms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string|max:1000',
            'balance' => 'nullable|numeric',
            'payment_terms' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'تامین‌کننده با موفقیت ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $supplier = Supplier::with(['products' => function($query) {
            $query->orderBy('created_at', 'desc')->take(10);
        }])->findOrFail($id);

        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $supplier = Supplier::findOrFail($id);
        $countries = ['ایران', 'ترکیه', 'چین', 'امارات', 'آلمان', 'سایر'];
        $paymentTerms = ['نقدی', '15 روزه', '30 روزه', '60 روزه', '90 روزه'];

        return view('suppliers.edit', compact('supplier', 'countries', 'paymentTerms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string|max:1000',
            'balance' => 'nullable|numeric',
            'payment_terms' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'تامین‌کننده با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $supplier = Supplier::findOrFail($id);

        // بررسی اینکه تامین‌کننده محصول دارد یا نه
        if ($supplier->products()->count() > 0) {
            return redirect()->route('suppliers.index')
                ->with('error', 'امکان حذف تامین‌کننده دارای محصول وجود ندارد.');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'تامین‌کننده با موفقیت حذف شد.');
    }

    /**
     * تغییر وضعیت فعال/غیرفعال
     */
    public function toggleStatus(string $id): RedirectResponse
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->update(['is_active' => !$supplier->is_active]);

        $status = $supplier->is_active ? 'فعال' : 'غیرفعال';
        return redirect()->back()
            ->with('success', "وضعیت تامین‌کننده به {$status} تغییر یافت.");
    }
}

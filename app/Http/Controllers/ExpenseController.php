<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use App\Helpers\DateHelper;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $expenses = Expense::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('note', 'like', "%{$search}%");
        })
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($startDate, function ($query, $startDate) {
                return $query->where('date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                return $query->where('date', '<=', $endDate);
            })
            ->orderBy('date', 'desc')
            ->paginate(10);

        // آمار و محاسبات
        $totalAmount = Expense::sum('amount');
        $monthlyAmount = Expense::whereYear('date', date('Y'))
            ->whereMonth('date', date('m'))
            ->sum('amount');

        // دریافت دسته‌بندی‌ها
        $categories = $this->getCategories();

        return view('expenses.index', compact(
            'expenses',
            'search',
            'category',
            'startDate',
            'endDate',
            'totalAmount',
            'monthlyAmount',
            'categories'
        ));
    }

    /**
     * Get categories list
     */
    private function getCategories(): Collection
    {
        // دسته‌بندی‌های پیش‌فرض
        $defaultCategories = [
            'حقوق و دستمزد',
            'اجاره',
            'قبوض',
            'تجهیزات',
            'بازاریابی',
            'حمل و نقل',
            'تعمیرات',
            'سایر'
        ];

        // دریافت دسته‌بندی‌های منحصربه‌فرد از دیتابیس
//        $dbCategories = Expense::distinct()->whereNotNull('category')->pluck('category');

        // ترکیب دسته‌بندی‌های پیش‌فرض و موجود در دیتابیس
        return collect($defaultCategories)->unique()->sort();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = $this->getCategories();
        return view('expenses.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'date' => 'required|string',
            'note' => 'nullable|string|max:1000',
        ]);

        // تبدیل تاریخ شمسی به میلادی
        if (!empty($validated['date'])) {
            $gregorian = DateHelper::toGregorian($validated['date']);
            $validated['date'] = $gregorian ? $gregorian->format('Y-m-d') : now()->format('Y-m-d');
        }

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'هزینه با موفقیت ثبت شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $expense = Expense::findOrFail($id);
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $expense = Expense::findOrFail($id);
        $categories = $this->getCategories();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'date' => 'required|string',
            'note' => 'nullable|string|max:1000',
        ]);

        // تبدیل تاریخ شمسی به میلادی
        if (!empty($validated['date'])) {
            $gregorian = DateHelper::toGregorian($validated['date']);
            $validated['date'] = $gregorian ? $gregorian->format('Y-m-d') : $expense->date;
        }

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'هزینه با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'هزینه با موفقیت حذف شد.');
    }

    /**
     * Export expenses to PDF or Excel
     */
    public function export(Request $request)
    {
        // امکان خروجی گرفتن از هزینه‌ها
        // می‌توانید بعداً با library هایی مانند Laravel Excel تکمیل کنید
        return redirect()->route('expenses.index')
            ->with('info', 'قابلیت خروجی در حال توسعه است.');
    }
}

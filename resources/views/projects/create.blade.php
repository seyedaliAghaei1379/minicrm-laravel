@extends('layouts.app')
@section('page-title', 'ایجاد پروژه')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm">
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">عنوان</label>
                <input type="text" name="title" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2">
                    <option value="planning">برنامه‌ریزی</option>
                    <option value="in_progress">در حال انجام</option>
                    <option value="completed">تکمیل شده</option>
                    <option value="on_hold">متوقف</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">شروع</label>
                    <input type="date" name="start_date" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">پایان</label>
                    <input type="date" name="end_date" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    ایجاد پروژه
                </button>
                <a href="{{ route('projects.index') }}" class="text-gray-600 px-4 py-2">لغو</a>
            </div>
        </form>
    </div>
@endsection

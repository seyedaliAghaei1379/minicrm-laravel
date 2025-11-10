@extends('layouts.sidebar')
@section('title', 'مدیریت پروژه‌ها')
@section('page-title', 'مدیریت پروژه‌ها')

@section('content')
    <div class="space-y-6">

        <!-- دکمه اضافه کردن -->
        <div class="flex justify-end">
            @can('create projects')
                <a href="{{ route('projects.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus"></i>
                    پروژه جدید
                </a>
            @endcan
        </div>

        <!-- کارت‌های آماری -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">کل پروژه‌ها</p>
                        <h3 class="text-3xl font-bold">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-project-diagram text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm mb-1">در حال انجام</p>
                        <h3 class="text-3xl font-bold">{{ $stats['in_progress'] }}</h3>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-spinner text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">تکمیل شده</p>
                        <h3 class="text-3xl font-bold">{{ $stats['completed'] }}</h3>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm mb-1">متوقف</p>
                        <h3 class="text-3xl font-bold">{{ $stats['on_hold'] }}</h3>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-pause-circle text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- فیلتر و جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('projects.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               placeholder="جستجو عنوان پروژه...">
                    </div>
                    <div>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>برنامه‌ریزی</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>در حال انجام</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>تکمیل شده</option>
                            <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>متوقف</option>
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all">
                            فیلتر
                        </button>
                        <a href="{{ route('projects.index') }}"
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-all min-fit-content">
                            پاک کردن
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- جدول پروژه‌ها -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عنوان پروژه</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">وضعیت</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تسک‌ها</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">شروع</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">پایان</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($projects as $project)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                            <td class="px-4 py-3 text-sm">{{ $project->id }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                    {{ Str::limit($project->title, 40) }}
                                </a>
                                @if($project->description)
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ Str::limit($project->description, 60) }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($project->status == 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($project->status == 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                @elseif($project->status == 'on_hold') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                {{ __("project.status.{$project->status}") }}
                            </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ $project->tasks_count }}
                            </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $project->start_date ? \App\Helpers\DateHelper::jalali($project->start_date) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $project->end_date ? \App\Helpers\DateHelper::jalali($project->end_date) : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('projects.show', $project) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        مشاهده
                                    </a>
                                    @can('edit projects')
                                        <a href="{{ route('projects.edit', $project) }}"
                                           class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                            ویرایش
                                        </a>
                                    @endcan
                                    @can('delete projects')
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                    onclick="return confirm('آیا از حذف این پروژه اطمینان دارید؟')">
                                                حذف
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-folder-open text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ پروژه‌ای ثبت نشده است.</p>
                                @can('create projects')
                                    <a href="{{ route('projects.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                        اولین پروژه را ایجاد کنید
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
@endsection

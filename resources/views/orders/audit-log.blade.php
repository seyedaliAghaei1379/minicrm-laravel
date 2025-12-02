@extends('layouts.sidebar')

@section('title', 'لاگ حسابرسی سفارش')
@section('page-title', 'لاگ حسابرسی سفارش ' . $order->order_number)

@section('styles')
    <style>
        .audit-timeline {
            position: relative;
            padding: 20px 0;
            margin: 30px 0;
        }

        .audit-timeline::before {
            content: '';
            position: absolute;
            left: 25px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #e5e7eb, #9ca3af, #e5e7eb);
        }

        .audit-item {
            position: relative;
            margin-bottom: 25px;
            padding-left: 60px;
        }

        .audit-dot {
            position: absolute;
            left: 18px;
            top: 10px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .audit-content {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .audit-content:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .audit-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .badge-create { background-color: #d1fae5; color: #065f46; }
        .badge-update { background-color: #dbeafe; color: #1e40af; }
        .badge-delete { background-color: #fee2e2; color: #991b1b; }
        .badge-status { background-color: #fef3c7; color: #92400e; }
        .badge-payment { background-color: #f3e8ff; color: #6b21a8; }
        .badge-system { background-color: #f3f4f6; color: #374151; }

        .changes-diff {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            background: #f8fafc;
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
            overflow-x: auto;
            border: 1px solid #e5e7eb;
        }

        .change-old {
            color: #dc2626;
            text-decoration: line-through;
        }

        .change-new {
            color: #16a34a;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .filter-btn {
            transition: all 0.2s;
            cursor: pointer;
        }

        .filter-btn.active {
            background-color: #3b82f6 !important;
            color: white !important;
        }

        .json-viewer {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            line-height: 1.4;
        }

        .json-key {
            color: #7c3aed;
        }

        .json-string {
            color: #059669;
        }

        .json-number {
            color: #2563eb;
        }

        .json-boolean {
            color: #dc2626;
        }

        .json-null {
            color: #6b7280;
        }
    </style>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- هدر صفحه -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('orders.show', $order) }}"
                           class="bg-white/20 hover:bg-white/30 text-white p-2 rounded-lg transition-colors backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h2 class="text-2xl font-bold text-white">لاگ حسابرسی سفارش</h2>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-white/90">شماره سفارش:</span>
                                <span class="font-mono font-semibold text-white">{{ $order->order_number }}</span>
                                <span class="text-white/70">|</span>
                                <span class="text-white/90">مشتری:</span>
                                <span class="font-semibold text-white">{{ $order->customer->name }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-sm text-white/90">تعداد لاگ‌ها</div>
                            <div class="text-2xl font-bold text-white">{{ $logs->count() }}</div>
                        </div>
                        <div class="h-10 w-px bg-white/30"></div>
                        <div class="text-right">
                            <div class="text-sm text-white/90">آخرین بروزرسانی</div>
                            <div class="text-lg font-semibold text-white">
                                {{ $logs->first() ? verta($logs->first()->created_at)->format('Y/m/d H:i') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- فیلترهای سریع -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="text-sm text-gray-600">فیلتر بر اساس عملیات:</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button class="filter-btn badge-create px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="all">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            همه فعالیت‌ها
                        </div>
                    </button>
                    <button class="filter-btn badge-create px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="create">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            ایجاد
                        </div>
                    </button>
                    <button class="filter-btn badge-update px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="update">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            ویرایش
                        </div>
                    </button>
                    <button class="filter-btn badge-delete px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="delete">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            حذف
                        </div>
                    </button>
                    <button class="filter-btn badge-status px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="status">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            تغییر وضعیت
                        </div>
                    </button>
                    <button class="filter-btn badge-payment px-4 py-2 rounded-lg text-sm font-medium transition-all" data-action="payment">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            پرداخت
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- جدول لاگ‌ها -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-800">تاریخچه فعالیت‌ها</h3>
                    <div class="relative">
                        <input type="text"
                               id="searchLogs"
                               placeholder="جستجو در توضیحات، کاربر یا IP..."
                               class="w-full sm:w-64 px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer sortable" data-column="created_at">
                            <div class="flex items-center justify-end gap-1">
                                تاریخ و زمان
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer sortable" data-column="user">
                            <div class="flex items-center justify-end gap-1">
                                کاربر
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer sortable" data-column="action">
                            <div class="flex items-center justify-end gap-1">
                                عملیات
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            توضیحات
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            تغییرات
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer sortable" data-column="ip">
                            <div class="flex items-center justify-end gap-1">
                                IP
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="logsTable">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50 transition-colors audit-row" data-action="{{ strtolower($log->action) }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ verta($log->created_at)->format('Y/m/d') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ verta($log->created_at)->format('H:i:s') }}
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar">
                                        {{ substr($log->user->name ?? 'سیستم', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $log->user->name ?? 'سیستم' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $log->user->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $actionConfig = [
                                        'create' => ['badge' => 'badge-create', 'icon' => 'M12 4v16m8-8H4'],
                                        'update' => ['badge' => 'badge-update', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                                        'delete' => ['badge' => 'badge-delete', 'icon' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'],
                                        'status' => ['badge' => 'badge-status', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                                        'payment' => ['badge' => 'badge-payment', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                                    ];

                                    $config = $actionConfig[strtolower($log->action)] ?? ['badge' => 'badge-system', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'];
                                @endphp
                                <div class="{{ $config['badge'] }} audit-badge">
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $config['icon'] }}"/>
                                    </svg>
                                    {{ $log->action }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs">
                                    {{ $log->description }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if($log->new_values)
                                    <button type="button"
                                            class="text-xs text-blue-600 hover:text-blue-800 font-medium"
                                            onclick="showChangesModal('{{ addslashes(json_encode($log->old_values, JSON_UNESCAPED_UNICODE)) }}', '{{ addslashes(json_encode($log->new_values, JSON_UNESCAPED_UNICODE)) }}')">
                                        مشاهده تغییرات
                                    </button>
                                @else
                                    <span class="text-xs text-gray-500">-</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-mono">
                                    {{ $log->ip_address ?? '-' }}
                                </div>
                                @if($log->user_agent)
                                    <div class="text-xs text-gray-500 truncate max-w-xs" title="{{ $log->user_agent }}">
                                        {{ Str::limit($log->user_agent, 30) }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <h3 class="mt-4 text-lg font-medium">هیچ لاگی یافت نشد</h3>
                                    <p class="mt-1 text-sm">هنوز هیچ فعالیتی برای این سفارش ثبت نشده است.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- پاگینیشن -->
{{--            @if($logs->hasPages())--}}
{{--                <div class="px-6 py-4 border-t border-gray-200">--}}
{{--                    {{ $logs->links() }}--}}
{{--                </div>--}}
{{--            @endif--}}
        </div>

        <!-- Timeline View -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">نمایش Timeline</h3>

            <div class="audit-timeline">
                @foreach($logs->take(10) as $log)
                    <div class="audit-item">
                        <div class="audit-dot" style="background-color:
                    @switch(strtolower($log->action))
                        @case('create') #10b981 @break
                        @case('update') #3b82f6 @break
                        @case('delete') #ef4444 @break
                        @case('status') #f59e0b @break
                        @case('payment') #8b5cf6 @break
                        @default #6b7280
                    @endswitch">
                        </div>

                        <div class="audit-content">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar text-sm">
                                        {{ substr($log->user->name ?? 'سیستم', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">
                                            {{ $log->user->name ?? 'سیستم' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ verta($log->created_at)->format('Y/m/d H:i:s') }}
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $actionConfig = [
                                        'create' => ['badge' => 'badge-create', 'label' => 'ایجاد'],
                                        'update' => ['badge' => 'badge-update', 'label' => 'ویرایش'],
                                        'delete' => ['badge' => 'badge-delete', 'label' => 'حذف'],
                                        'status' => ['badge' => 'badge-status', 'label' => 'تغییر وضعیت'],
                                        'payment' => ['badge' => 'badge-payment', 'label' => 'پرداخت'],
                                    ];
                                    $config = $actionConfig[strtolower($log->action)] ?? ['badge' => 'badge-system', 'label' => $log->action];
                                @endphp

                                <div class="{{ $config['badge'] }} audit-badge">
                                    {{ $config['label'] }}
                                </div>
                            </div>

                            <div class="text-gray-700 mb-3">
                                {{ $log->description }}
                            </div>

                            @if($log->ip_address)
                                <div class="text-xs text-gray-500">
                                    IP: <span class="font-mono">{{ $log->ip_address }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- آمار و اطلاعات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">آمار فعالیت‌ها</h4>
                <div class="space-y-3">
                    @php
                        $actionStats = $logs->groupBy(function($log) {
                            return strtolower($log->action);
                        })->map->count();
                    @endphp

                    @foreach(['create' => 'ایجاد', 'update' => 'ویرایش', 'delete' => 'حذف', 'status' => 'تغییر وضعیت', 'payment' => 'پرداخت'] as $key => $label)
                        @if($actionStats->has($key))
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">{{ $label }}</span>
                                <span class="font-semibold">{{ $actionStats[$key] }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">کاربران فعال</h4>
                <div class="space-y-3">
                    @php
                        $userStats = $logs->whereNotNull('user_id')
                            ->groupBy('user_id')
                            ->map(function($userLogs) {
                                return [
                                    'name' => $userLogs->first()->user->name,
                                    'count' => $userLogs->count()
                                ];
                            })->sortByDesc('count');
                    @endphp

                    @foreach($userStats->take(5) as $stat)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">{{ $stat['name'] }}</span>
                            <span class="font-semibold">{{ $stat['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">اقدامات</h4>
                <div class="space-y-3">
                    <button onclick="exportAuditLog()"
                            class="w-full flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        خروجی اکسل
                    </button>

                    <button onclick="printAuditLog()"
                            class="w-full flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        چاپ گزارش
                    </button>

                    <a href="{{ route('orders.show', $order) }}"
                       class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg transition-colors">
                        بازگشت به سفارش
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal نمایش تغییرات -->
    <div id="changesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-xl bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">مشاهده تغییرات</h3>
                <button onclick="closeChangesModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <h4 class="font-medium text-red-600 mb-2">مقادیر قبلی</h4>
                    <div id="oldValues" class="changes-diff json-viewer"></div>
                </div>
                <div>
                    <h4 class="font-medium text-green-600 mb-2">مقادیر جدید</h4>
                    <div id="newValues" class="changes-diff json-viewer"></div>
                </div>
            </div>

            <div class="text-center">
                <button onclick="closeChangesModal()" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-colors">
                    بستن
                </button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // فیلتر بر اساس نوع عملیات
            const filterBtns = document.querySelectorAll('.filter-btn');
            const auditRows = document.querySelectorAll('.audit-row');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // حذف کلاس active از همه
                    filterBtns.forEach(b => b.classList.remove('active'));

                    // اضافه کردن کلاس active به دکمه انتخاب شده
                    this.classList.add('active');

                    const action = this.dataset.action;

                    // فیلتر ردیف‌ها
                    auditRows.forEach(row => {
                        if (action === 'all') {
                            row.style.display = 'table-row';
                        } else {
                            const rowAction = row.dataset.action;
                            row.style.display = rowAction.includes(action) ? 'table-row' : 'none';
                        }
                    });
                });
            });

            // فعال کردن فیلتر "همه" به صورت پیش‌فرض
            document.querySelector('.filter-btn[data-action="all"]').classList.add('active');

            // جستجو در لاگ‌ها
            const searchInput = document.getElementById('searchLogs');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();

                auditRows.forEach(row => {
                    const description = row.cells[3].textContent.toLowerCase();
                    const user = row.cells[1].textContent.toLowerCase();
                    const ip = row.cells[5].textContent.toLowerCase();
                    const action = row.cells[2].textContent.toLowerCase();

                    if (description.includes(searchTerm) || user.includes(searchTerm) ||
                        ip.includes(searchTerm) || action.includes(searchTerm)) {
                        row.style.display = 'table-row';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // مرتب‌سازی جدول
            const sortHeaders = document.querySelectorAll('.sortable');
            let currentSort = { column: 'created_at', direction: 'desc' };

            sortHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const column = this.dataset.column;
                    const rows = Array.from(document.querySelectorAll('#logsTable tr:not([style*="display: none"])'));

                    // تغییر جهت مرتب‌سازی
                    if (currentSort.column === column) {
                        currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                    } else {
                        currentSort.column = column;
                        currentSort.direction = 'asc';
                    }

                    rows.sort((a, b) => {
                        let aValue = a.querySelector(`td:nth-child(${getColumnIndex(column)})`).textContent.trim();
                        let bValue = b.querySelector(`td:nth-child(${getColumnIndex(column)})`).textContent.trim();

                        // تبدیل تاریخ
                        if (column === 'created_at') {
                            aValue = new Date(aValue.replace('/', '-').replace('/', '-'));
                            bValue = new Date(bValue.replace('/', '-').replace('/', '-'));
                        }

                        if (currentSort.direction === 'asc') {
                            return aValue > bValue ? 1 : -1;
                        } else {
                            return aValue < bValue ? 1 : -1;
                        }
                    });

                    // اعمال مرتب‌سازی
                    const tbody = document.querySelector('#logsTable');
                    tbody.innerHTML = '';
                    rows.forEach(row => tbody.appendChild(row));

                    // بروزرسانی آیکون‌ها
                    updateSortIcons(column, currentSort.direction);
                });
            });

            function getColumnIndex(column) {
                const columns = {
                    'created_at': 1,
                    'user': 2,
                    'action': 3,
                    'ip': 6
                };
                return columns[column] || 1;
            }

            function updateSortIcons(column, direction) {
                sortHeaders.forEach(header => {
                    const icon = header.querySelector('svg');
                    if (header.dataset.column === column) {
                        icon.style.transform = direction === 'asc' ? 'rotate(180deg)' : 'rotate(0deg)';
                    } else {
                        icon.style.transform = 'rotate(0deg)';
                    }
                });
            }
        });

        // توابع Modal
        function showChangesModal(oldValuesJson, newValuesJson) {
            const oldValues = oldValuesJson ? JSON.parse(oldValuesJson) : {};
            const newValues = newValuesJson ? JSON.parse(newValuesJson) : {};

            document.getElementById('oldValues').innerHTML = syntaxHighlight(oldValues);
            document.getElementById('newValues').innerHTML = syntaxHighlight(newValues);
            document.getElementById('changesModal').classList.remove('hidden');
        }

        function closeChangesModal() {
            document.getElementById('changesModal').classList.add('hidden');
        }

        // تابع syntax highlight برای JSON
        function syntaxHighlight(json) {
            if (!json) return '<span class="json-null">null</span>';

            const jsonStr = JSON.stringify(json, null, 2);
            return jsonStr.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+-]?\d+)?)/g, function(match) {
                let cls = 'json-number';
                if (/^"/.test(match)) {
                    if (/:$/.test(match)) {
                        cls = 'json-key';
                    } else {
                        cls = 'json-string';
                    }
                } else if (/true|false/.test(match)) {
                    cls = 'json-boolean';
                } else if (/null/.test(match)) {
                    cls = 'json-null';
                }
                return '<span class="' + cls + '">' + match + '</span>';
            });
        }

        // توابع اکشن‌ها
        function exportAuditLog() {
            // در اینجا می‌توانید از AJAX برای دریافت خروجی اکسل استفاده کنید
            alert('خروجی اکسل در حال آماده‌سازی است...');
        }

        function printAuditLog() {
            window.print();
        }

        // بستن Modal با کلیک خارج از آن
        document.getElementById('changesModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeChangesModal();
            }
        });

        // نمایش توکن‌ها در Tooltip
        document.querySelectorAll('[title]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    </script>
@endsection

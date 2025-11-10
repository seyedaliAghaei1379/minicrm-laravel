<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- بخش اصلی -->
    <div class="lg:col-span-2 space-y-6">
        <!-- اطلاعات -->
        <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">
                اطلاعات {{ $isProforma ?? false ? 'پیش‌فاکتور' : 'سفارش' }}
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-gray-600">شماره:</span>
                    <span class="font-mono font-bold text-blue-700">
                        {{ $isProforma ?? false ? \App\Models\ProformaInvoice::generateInvoiceNumber() : \App\Models\Order::generateOrderNumber() }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-600">تاریخ:</span>
                    <span class="font-medium text-gray-800">
                        {{ \App\Helpers\DateHelper::now('Y/m/d H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- بقیه فرم (مشتری، آیتم‌ها، محاسبات) -->
        @include('orders.partials.customer_search')
        @include('orders.partials.items')
        @include('orders.partials.financial')
    </div>

    <!-- سایدبار -->
    <div class="space-y-6">
        @include('orders.partials.summary')
        @include('orders.partials.payment')
        @include('orders.partials.addresses')
        @include('orders.partials.notes')
        @include('orders.partials.actions', ['isProforma' => $isProforma ?? false])
    </div>
</div>

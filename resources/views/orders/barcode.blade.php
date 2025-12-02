@extends('layouts.sidebar')

@section('title', 'بارکد سفارش')
@section('page-title', 'بارکد سفارش')
@section('content')
    <div class="space-y-6">
        <!-- هدر و ناوبری -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">بارکد سفارش</h2>
                <p class="text-gray-600 mt-1">بارکد سفارش #{{ $order->order_number }}</p>
            </div>
            <div class="flex justify-end gap-2">
                <button onclick="printBarcode()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    چاپ بارکد
                </button>
                <a href="{{ route('orders.show', $order) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- اطلاعات سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">شماره سفارش</p>
                    <p class="text-lg font-semibold">{{ $order->order_number }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">مشتری</p>
                    <p class="text-lg font-semibold">{{ $order->customer->name }}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">تاریخ سفارش</p>
{{--                    <p class="text-lg font-semibold">{{ verta($order->ordered_at)->format('Y/m/d') }}</p>--}}
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">وضعیت</p>
                    <p class="text-lg font-semibold text-{{ $order->status_color }}-600">
                        {{ $order->status_label }}
                    </p>
                </div>
            </div>
        </div>

        <!-- بارکد اصلی -->
        <div class="bg-white rounded-xl shadow-lg p-8" id="barcode-section">
            <div class="flex flex-col items-center justify-center space-y-8">
                <!-- هدر بارکد -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">بارکد سفارش</h3>
                    </div>
                    <p class="text-gray-600">از این بارکد برای رهگیری و مدیریت سفارش استفاده کنید</p>
                </div>

                <!-- بارکد SVG -->
                <div class="bg-white p-6 rounded-xl border-2 border-gray-200">
                    {!! $barcodeSvg !!}
                </div>

                <!-- اطلاعات بارکد -->
                <div class="text-center space-y-4">
                    <div class="text-3xl font-mono font-bold tracking-wider text-gray-800">
                        {{ $order->order_number }}
                    </div>
                    <div class="flex flex-wrap justify-center gap-6 text-gray-600">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>{{ $order->customer->name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
{{--                            <span>{{ verta($order->ordered_at)->format('Y/m/d H:i') }}</span>--}}
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $order->status_label }}</span>
                        </div>
                    </div>
                </div>

                <!-- جزئیات آیتم‌ها -->
                <div class="w-full max-w-2xl mt-8">
                    <h4 class="text-lg font-semibold text-gray-700 mb-4">اقلام سفارش</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    محصول
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    تعداد
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    قیمت واحد
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    مجموع
                                </th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $item->product->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $item->product->sku }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ number_format($item->quantity) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ number_format($item->unit_price) }} تومان</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ number_format($item->total_price) }} تومان</div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code اضافی -->
        <div class="bg-white rounded-xl shadow-lg p-8 mt-6">
            <div class="flex flex-col items-center justify-center space-y-6">
                <h4 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    کد QR سفارش
                </h4>

                <!-- QR Code Generator -->
                <div id="qrcode" class="p-4 bg-white border-2 border-gray-200 rounded-lg"></div>

                <p class="text-gray-600 text-sm text-center max-w-md">
                    این کد QR حاوی لینک مستقیم به صفحه سفارش است. می‌توانید از آن برای اسکن سریع توسط موبایل استفاده کنید.
                </p>

                <div class="flex gap-4 mt-4">
                    <button onclick="downloadQR()"
                            class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        دانلود QR
                    </button>
                    <button onclick="shareBarcode()"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        اشتراک‌گذاری
                    </button>
                </div>
            </div>
        </div>

        <!-- تنظیمات چاپ -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">تنظیمات چاپ</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="print-date" checked class="w-4 h-4 text-blue-600 rounded">
                        <span class="mr-2 text-gray-700">چاپ تاریخ</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" id="print-customer" checked class="w-4 h-4 text-blue-600 rounded">
                        <span class="mr-2 text-gray-700">چاپ نام مشتری</span>
                    </label>
                </div>
                <div class="space-y-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="print-items" class="w-4 h-4 text-blue-600 rounded">
                        <span class="mr-2 text-gray-700">چاپ اقلام</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" id="print-logo" checked class="w-4 h-4 text-blue-600 rounded">
                        <span class="mr-2 text-gray-700">چاپ لوگو</span>
                    </label>
                </div>
                <div class="space-y-4">
                    <div>
                        <label for="copies" class="block text-sm text-gray-700 mb-1">تعداد کپی</label>
                        <input type="number" id="copies" value="1" min="1" max="10"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- اسکریپت‌های بارکد -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تولید QR Code
            new QRCode(document.getElementById("qrcode"), {
                text: "{{ route('orders.show', $order) }}",
                width: 200,
                height: 200,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });

        // چاپ بارکد
        function printBarcode() {
            const printContents = document.getElementById('barcode-section').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = `
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>بارکد سفارش {{ $order->order_number }}</title>
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap');
                    body {
                        font-family: 'Vazirmatn', sans-serif;
                        margin: 20px;
                        text-align: center;
                    }
                    .barcode-container {
                        padding: 30px;
                        border: 2px dashed #ccc;
                        margin: 20px auto;
                        max-width: 800px;
                    }
                    .order-info {
                        background: #f8f9fa;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 20px;
                    }
                    .print-footer {
                        margin-top: 30px;
                        font-size: 12px;
                        color: #666;
                    }
                </style>
            </head>
            <body>
                <div class="barcode-container">
                    <h2>بارکد سفارش</h2>
                    <p>شماره سفارش: {{ $order->order_number }}</p>
                    <div class="order-info">
                        <p>مشتری: {{ $order->customer->name }}</p>
                        <p>تاریخ: {{ ($order->ordered_at)->format('Y/m/d H:i') }}</p>
                        <p>وضعیت: {{ $order->status_label }}</p>
                    </div>
                    ${printContents}
                    <div class="print-footer">
                        چاپ شده در تاریخ: ${new Date().toLocaleDateString('fa-IR')}
                    </div>
                </div>
            </body>
            </html>
        `;

            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload();
        }

        // دانلود QR Code
        function downloadQR() {
            const qrCanvas = document.querySelector('#qrcode canvas');
            const link = document.createElement('a');
            link.download = 'qrcode-{{ $order->order_number }}.png';
            link.href = qrCanvas.toDataURL('image/png');
            link.click();
        }

        // اشتراک‌گذاری
        function shareBarcode() {
            if (navigator.share) {
                navigator.share({
                    title: 'بارکد سفارش {{ $order->order_number }}',
                    text: `بارکد سفارش شماره {{ $order->order_number }}`,
                    url: window.location.href
                });
            } else {
                // Fallback برای مرورگرهای قدیمی
                const textArea = document.createElement('textarea');
                textArea.value = window.location.href;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('لینک بارکد در کلیپ‌بورد کپی شد');
            }
        }
    </script>

    <style>
        /* استایل‌های سفارشی برای بارکد */
        #barcode-section svg {
            max-width: 100%;
            height: auto;
        }

        .barcode-options {
            position: sticky;
            top: 20px;
            z-index: 10;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            #barcode-section {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
@endsection

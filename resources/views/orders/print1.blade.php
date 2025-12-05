<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاکتور #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazir', 'Tahoma', sans-serif;
            direction: rtl;
            padding: 0;
            background: white;
            font-size: 11px;
            color: #000;
            line-height: 1.3;
        }

        .invoice-container {
            max-width: 210mm; /* عرض استاندارد A4 */
            margin: 0 auto;
            background: white;
            padding: 8px;
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .invoice-header {
            text-align: center;
            padding-bottom: 8px;
            border-bottom: 2px solid #000;
            margin-bottom: 8px;
        }

        .invoice-header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .invoice-header p {
            font-size: 10px;
            margin-bottom: 2px;
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 6px 0;
            border-bottom: 1px solid #ddd;
            margin-bottom: 8px;
        }

        .info-box {
            padding: 5px;
        }

        .info-box h3 {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 4px;
            border-bottom: 1px solid #aaa;
            padding-bottom: 2px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 10px;
        }

        .info-label {
            color: #555;
        }

        .info-value {
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #000;
        }

        .status-paid {
            background: #f0f0f0;
        }

        .status-pending {
            background: #f0f0f0;
        }

        /* بخش اقلام سفارش (وسط صفحه) */
        .items-section {
            flex: 1;
            margin: 8px 0;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px solid #000;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .items-table thead {
            border-bottom: 2px solid #000;
        }

        .items-table th {
            padding: 4px 3px;
            text-align: center;
            font-weight: bold;
            border-left: 1px solid #ddd;
        }

        .items-table th:first-child {
            border-left: none;
        }

        .items-table td {
            padding: 4px 3px;
            text-align: center;
            border-bottom: 1px solid #eee;
            border-left: 1px solid #ddd;
        }

        .items-table td:first-child {
            border-left: none;
        }

        /* بخش جمع‌های مالی (لیست‌شده و کنار هم) */
        .totals-section {
            margin-top: auto; /* این بخش را به پایین می‌چسباند */
            padding: 8px 0;
            border-top: 2px solid #000;
        }

        .totals-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 5px;
            margin-bottom: 8px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 6px;
            border-bottom: 1px dashed #ddd;
            font-size: 10px;
        }

        .total-label {
            color: #555;
        }

        .total-value {
            font-weight: bold;
        }

        .final-row {
            background: #f5f5f5;
            padding: 6px 8px;
            border: 2px solid #000;
            margin-top: 5px;
            font-weight: bold;
            font-size: 12px;
        }

        /* یادداشت‌ها */
        .notes-section {
            padding: 6px 0;
            border-top: 1px solid #ddd;
            margin-top: 8px;
        }

        .notes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .note-box {
            padding: 4px;
            border: 1px dashed #aaa;
            border-radius: 3px;
        }

        .note-box h3 {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .note-box p {
            font-size: 9px;
            line-height: 1.2;
        }

        /* امضاها */
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 10px 0;
            margin-top: 8px;
            border-top: 1px solid #000;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        /* فوتر */
        .invoice-footer {
            padding: 8px 0;
            border-top: 1px solid #000;
            margin-top: 8px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 5px;
        }

        .footer-item {
            text-align: center;
        }

        .footer-item h4 {
            font-size: 9px;
            margin-bottom: 2px;
            font-weight: bold;
        }

        .footer-item p {
            font-size: 8px;
        }

        .copyright {
            font-size: 8px;
            color: #888;
            margin-top: 5px;
            padding-top: 5px;
            border-top: 1px solid #eee;
        }

        /* استایل‌های مخصوص چاپ */
        @media print {
            body {
                padding: 0 !important;
                margin: 0 !important;
                background: white !important;
                font-size: 10px !important;
            }

            .invoice-container {
                max-width: 100% !important;
                padding: 5mm !important;
                box-shadow: none !important;
                border: none !important;
                min-height: auto !important;
            }

            .print-button {
                display: none !important;
            }

            /* تضمین سیاه‌وسفید بودن چاپ */
            * {
                color: black !important;
                background-color: white !important;
                border-color: #000 !important;
            }

            @page {
                margin: 10mm;
                size: A4 portrait;
            }

            /* بهینه‌سازی برای چاپ */
            .items-table th,
            .items-table td {
                padding: 3px 2px !important;
            }

            .total-row {
                padding: 3px 4px !important;
            }
        }

        /* دکمه چاپ (فقط در نمایش صفحه) */
        .print-button {
            position: fixed;
            top: 10px;
            left: 10px;
            background: #000;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 500;
            z-index: 1000;
        }

        /* تنظیمات برای نمایش صفحه */
        @media screen {
            body {
                padding: 10px;
                background: #f5f5f5;
            }

            .invoice-container {
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                border: 1px solid #ddd;
                min-height: 297mm; /* ارتفاع A4 */
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
</head>
<body>

<button class="print-button" onclick="window.print()">
    🖨️ چاپ فاکتور
</button>

<div class="invoice-container">
    <!-- هدر -->
    <div class="invoice-header">
        <h1>فاکتور فروش</h1>
        <p>شماره: {{ $order->order_number }}</p>
        <p>تاریخ: @jalali($order->created_at) - ساعت: {{ $order->created_at->format('H:i') }}</p>
    </div>

    <!-- اطلاعات خریدار و فروشنده -->
    <div class="invoice-info">
        <div class="info-box">
            <h3>فروشنده</h3>
            <div class="info-row">
                <span class="info-label">شرکت:</span>
                <span class="info-value">MiniCRM</span>
            </div>
            <div class="info-row">
                <span class="info-label">تلفن:</span>
                <span class="info-value">021-12345678</span>
            </div>
        </div>

        <div class="info-box">
            <h3>خریدار</h3>
            <div class="info-row">
                <span class="info-label">نام:</span>
                <span class="info-value">{{ $order->customer->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">تلفن:</span>
                <span class="info-value">{{ $order->customer->mobile ?? $order->customer->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">وضعیت:</span>
                <span class="status-badge status-{{ $order->payment_status == 'paid' ? 'paid' : 'pending' }}">
                    {{ $order->payment_status_text }}
                </span>
            </div>
        </div>
    </div>

    <!-- اقلام سفارش (وسط صفحه) -->
    <div class="items-section">
        <h3 class="section-title">اقلام سفارش</h3>
        <table class="items-table">
            <thead>
            <tr>
                <th>ردیف</th>
                <th>کد کالا</th>
                <th>نام کالا</th>
                <th>تعداد</th>
                <th>قیمت واحد</th>
                <th>قیمت کل</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->product->sku }}</strong></td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->quantity) }}</td>
                    <td>{{ number_format($item->unit_price) }}</td>
                    <td><strong>{{ number_format($item->total_price) }}</strong></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <!-- جمع‌های مالی (لیست‌شده) -->
    <div class="totals-section">
        <div class="totals-list">
            <div class="total-row">
                <span class="total-label">جمع کل فاکتور:</span>
                <span class="total-value">{{ number_format($order->total_price) }} تومان</span>
            </div>

            @if($order->discount > 0)
                <div class="total-row">
                    <span class="total-label">تخفیف:</span>
                    <span class="total-value">-{{ number_format($order->discount) }} تومان</span>
                </div>
            @endif

            @if($order->tax > 0)
                <div class="total-row">
                    <span class="total-label">مالیات:</span>
                    <span class="total-value">+{{ number_format($order->tax) }} تومان</span>
                </div>
            @endif

            @if($order->shipping_cost > 0)
                <div class="total-row">
                    <span class="total-label">هزینه ارسال:</span>
                    <span class="total-value">+{{ number_format($order->shipping_cost) }} تومان</span>
                </div>
            @endif
        </div>

        <div class="final-row total-row">
            <span class="total-label">مبلغ قابل پرداخت:</span>
            <span class="total-value">{{ number_format($order->final_price) }} تومان</span>
        </div>
    </div>

    <!-- یادداشت‌ها -->
    @if($order->notes || $order->customer_notes)
        <div class="notes-section">
            <div class="notes-grid">
                @if($order->notes)
                    <div class="note-box">
                        <h3>یادداشت فروشنده</h3>
                        <p>{{ $order->notes }}</p>
                    </div>
                @endif
                @if($order->customer_notes)
                    <div class="note-box">
                        <h3>یادداشت خریدار</h3>
                        <p>{{ $order->customer_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- امضاها -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">امضای فروشنده</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">امضای خریدار</div>
        </div>
    </div>

    <!-- فوتر -->
    <div class="invoice-footer">
        <div class="footer-content">
            <div class="footer-item">
                <h4>پشتیبانی</h4>
                <p>021-12345678</p>
            </div>
            <div class="footer-item">
                <h4>وبسایت</h4>
                <p>www.minicrm.com</p>
            </div>
            <div class="footer-item">
                <h4>ایمیل</h4>
                <p>info@minicrm.com</p>
            </div>
        </div>
        <div class="copyright">
            این فاکتور به صورت الکترونیکی تولید شده و نیاز به مهر و امضا ندارد
        </div>
    </div>
</div>

<script>
    // تنظیمات برای چاپ خودکار
    window.onload = function() {
        // اگر می‌خواهید به صورت خودکار چاپ شود، خط زیر را فعال کنید
        setTimeout(() => { window.print(); }, 1000);
    }
</script>
</body>
</html>

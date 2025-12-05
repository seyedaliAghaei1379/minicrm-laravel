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
            padding: 10px;
            background: #f5f7fa;
            font-size: 12px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e1e5eb;
        }

        .invoice-header {
            background: linear-gradient(to right, #4a6fa5, #2c5282);
            color: white;
            padding: 15px 20px;
            text-align: center;
            border-bottom: 1px solid #2c5282;
        }

        .invoice-header h1 {
            font-size: 20px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .invoice-header p {
            font-size: 11px;
            opacity: 0.9;
            margin-bottom: 2px;
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid #eaeaea;
        }

        .info-box {
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e1e5eb;
            background: #f9fafc;
        }

        .info-box h3 {
            color: #2c5282;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #e1e5eb;
            padding-bottom: 5px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 11px;
            align-items: center;
        }

        .info-label {
            color: #6b7280;
        }

        .info-value {
            color: #374151;
            font-weight: 500;
        }

        .items-section {
            padding: 0 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin: 15px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #e1e5eb;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 11px;
        }

        .items-table thead {
            background: #f3f4f6;
            color: #374151;
        }

        .items-table th {
            padding: 8px 6px;
            text-align: center;
            font-weight: 600;
            border-bottom: 1px solid #e1e5eb;
        }

        .items-table td {
            padding: 6px;
            text-align: center;
            border-bottom: 1px solid #f3f4f6;
        }

        .items-table tbody tr:hover {
            background: #f9fafb;
        }

        .totals-section {
            padding: 15px 20px;
            background: #f9fafc;
            border-top: 1px solid #e1e5eb;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-bottom: 10px;
        }

        .total-item {
            background: white;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            border: 1px solid #e1e5eb;
        }

        .total-label {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .total-value {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        .final-total {
            background: #2c5282;
            color: white;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin-top: 10px;
        }

        .final-total .total-label {
            color: rgba(255,255,255,0.9);
            font-size: 11px;
        }

        .final-total .total-value {
            color: white;
            font-size: 18px;
        }

        .notes-section {
            padding: 15px 20px;
            border-top: 1px solid #eaeaea;
        }

        .notes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .note-box {
            background: #fff9db;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ffe066;
        }

        .note-box h3 {
            color: #856404;
            margin-bottom: 5px;
            font-size: 11px;
            font-weight: 600;
        }

        .note-box p {
            color: #856404;
            line-height: 1.4;
            font-size: 10px;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 20px;
            border-top: 1px solid #eaeaea;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1px dashed #d1d5db;
            margin-top: 40px;
            padding-top: 8px;
            font-weight: 500;
            color: #6b7280;
            font-size: 10px;
        }

        .invoice-footer {
            background: #374151;
            color: white;
            padding: 15px 20px;
            text-align: center;
            font-size: 10px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 10px;
        }

        .footer-item {
            text-align: center;
        }

        .footer-item h4 {
            font-size: 10px;
            margin-bottom: 3px;
            opacity: 0.8;
        }

        .footer-item p {
            font-size: 9px;
            opacity: 0.9;
        }

        .copyright {
            font-size: 9px;
            opacity: 0.7;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .print-button {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #4a6fa5;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 500;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
        }

        .status-paid {
            background: #10b981;
            color: white;
        }

        .status-pending {
            background: #f59e0b;
            color: white;
        }

        @media print {
            body {
                padding: 0;
                background: white;
                font-size: 10px;
                margin: 0;
            }

            .invoice-container {
                border: none;
                border-radius: 0;
                box-shadow: none;
                margin: 0;
                max-width: none;
            }

            .print-button {
                display: none;
            }

            @page {
                margin: 0;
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
    <!-- Header -->
    <div class="invoice-header">
        <h1>فاکتور فروش</h1>
        <p>شماره: {{ $order->order_number }}</p>
        <p>تاریخ: @jalali($order->created_at) - ساعت: {{ $order->created_at->format('H:i') }}</p>
    </div>

    <!-- Invoice Info -->
    <div class="invoice-info">
        <!-- Company Info -->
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

        <!-- Customer Info -->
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

    <!-- Items Section -->
    <div class="items-section">
        <h3 class="section-title">اقلام سفارش</h3>
        <table class="items-table">
            <thead>
            <tr>
                <th>#</th>
                <th>کد</th>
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

    <!-- Totals Section -->
    <div class="totals-section">
        <div class="totals-grid">
            <div class="total-item">
                <div class="total-label">جمع کل</div>
                <div class="total-value">{{ number_format($order->total_price) }} تومان</div>
            </div>
            @if($order->discount > 0)
                <div class="total-item">
                    <div class="total-label">تخفیف</div>
                    <div class="total-value" style="color: #dc3545;">-{{ number_format($order->discount) }}</div>
                </div>
            @endif
            @if($order->tax > 0)
                <div class="total-item">
                    <div class="total-label">مالیات</div>
                    <div class="total-value" style="color: #fd7e14;">+{{ number_format($order->tax) }}</div>
                </div>
            @endif
            @if($order->shipping_cost > 0)
                <div class="total-item">
                    <div class="total-label">ارسال</div>
                    <div class="total-value" style="color: #20c997;">+{{ number_format($order->shipping_cost) }}</div>
                </div>
            @endif
        </div>

        <div class="final-total">
            <div class="total-label">مبلغ قابل پرداخت</div>
            <div class="total-value">{{ number_format($order->final_price) }} تومان</div>
        </div>
    </div>

    <!-- Notes -->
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

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">امضای فروشنده</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">امضای خریدار</div>
        </div>
    </div>

    <!-- Footer -->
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
            این فاکتور به صورت الکترونیکی تولید شده است
        </div>
    </div>
</div>

<script>
    // Auto print on load (optional)
    window.onload = function() {
        // فقط اگر نیاز به پرینت خودکار دارید خط زیر را فعال کنید
        setTimeout(() => { window.print(); }, 500);
    }
</script>
</body>
</html>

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
            font-family: 'Vazir', 'Tahoma', 'Arial', sans-serif;
            direction: rtl;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e1e8ed;
        }

        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .invoice-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-20px, -20px) rotate(360deg); }
        }

        .invoice-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
        }

        .invoice-header p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .invoice-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            backdrop-filter: blur(10px);
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            padding: 40px;
            background: white;
        }

        .info-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #e9ecef;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        .info-box h3 {
            color: #495057;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            align-items: center;
        }

        .info-label {
            color: #6c757d;
            font-weight: 500;
        }

        .info-value {
            color: #495057;
            font-weight: 600;
        }

        .items-section {
            padding: 0 40px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .items-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .items-table th {
            padding: 16px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
        }

        .items-table td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            font-size: 13px;
        }

        .items-table tbody tr {
            transition: background-color 0.3s ease;
        }

        .items-table tbody tr:hover {
            background: #f8f9fa;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .totals-section {
            padding: 30px 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-top: 1px solid #e9ecef;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .total-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .total-label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .total-value {
            font-size: 18px;
            font-weight: 700;
            color: #495057;
        }

        .final-total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-top: 20px;
        }

        .final-total .total-label {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }

        .final-total .total-value {
            color: white;
            font-size: 24px;
        }

        .profit-section {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #c3e6cb;
            padding: 25px;
            margin: 20px 40px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .profit-section h3 {
            color: #155724;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
        }

        .profit-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .profit-item {
            background: rgba(255,255,255,0.7);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .profit-total {
            grid-column: span 2;
            background: #28a745;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 10px;
        }

        .notes-section {
            padding: 30px 40px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .notes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .note-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #ffeaa7;
        }

        .note-box h3 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .note-box p {
            color: #856404;
            line-height: 1.6;
            font-size: 13px;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 2px dashed #dee2e6;
            margin-top: 80px;
            padding-top: 15px;
            font-weight: 600;
            color: #6c757d;
        }

        .invoice-footer {
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .footer-item {
            text-align: center;
        }

        .footer-item h4 {
            font-size: 14px;
            margin-bottom: 8px;
            opacity: 0.8;
        }

        .footer-item p {
            font-size: 12px;
            opacity: 0.9;
        }

        .copyright {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .print-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.4);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-paid {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .status-pending {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .invoice-container {
                border: none;
                border-radius: 0;
                box-shadow: none;
                margin: 0;
                max-width: none;
            }

            .no-print {
                display: none !important;
            }

            .profit-section {
                display: none !important;
            }

            @page {
                margin: 0;
            }
        }

        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(102, 126, 234, 0.03);
            z-index: -1;
            pointer-events: none;
            white-space: nowrap;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
</head>
<body>
<div class="watermark no-print">MiniCRM</div>

<button class="print-button no-print" onclick="window.print()">
    🖨️ چاپ فاکتور
</button>

<div class="invoice-container">
    <!-- Header -->
    <div class="invoice-header">
        <div class="invoice-badge">فاکتور رسمی</div>
        <h1>فاکتور فروش</h1>
        <p>شماره فاکتور: {{ $order->order_number }}</p>
        <p>تاریخ: @jalali($order->created_at) - ساعت: {{ $order->created_at->format('H:i') }}</p>
    </div>

    <!-- Invoice Info -->
    <div class="invoice-info">
        <!-- Company Info -->
        <div class="info-box">
            <h3>📋 اطلاعات فروشنده</h3>
            <div class="info-row">
                <span class="info-label">نام شرکت:</span>
                <span class="info-value">MiniCRM</span>
            </div>
            <div class="info-row">
                <span class="info-label">آدرس:</span>
                <span class="info-value">تهران، خیابان ولیعصر</span>
            </div>
            <div class="info-row">
                <span class="info-label">تلفن:</span>
                <span class="info-value">021-12345678</span>
            </div>
            <div class="info-row">
                <span class="info-label">کد اقتصادی:</span>
                <span class="info-value">123456789</span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="info-box">
            <h3>👤 اطلاعات خریدار</h3>
            <div class="info-row">
                <span class="info-label">نام:</span>
                <span class="info-value">{{ $order->customer->name }}</span>
            </div>
            @if($order->customer->company_name)
                <div class="info-row">
                    <span class="info-label">شرکت:</span>
                    <span class="info-value">{{ $order->customer->company_name }}</span>
                </div>
            @endif
            <div class="info-row">
                <span class="info-label">تلفن:</span>
                <span class="info-value">{{ $order->customer->mobile ?? $order->customer->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">آدرس:</span>
                <span class="info-value">{{ $order->shipping_address ?? $order->customer->address ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">وضعیت پرداخت:</span>
                <span class="status-badge status-{{ $order->payment_status == 'paid' ? 'paid' : 'pending' }}">
                        {{ $order->payment_status_text }}
                    </span>
            </div>
        </div>
    </div>

    <!-- Items Section -->
    <div class="items-section">
        <h3 class="section-title">🛍️ اقلام سفارش</h3>
        <table class="items-table">
            <thead>
            <tr>
                <th>#</th>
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
                    <td>{{ number_format($item->unit_price) }} تومان</td>
                    <td><strong>{{ number_format($item->total_price) }} تومان</strong></td>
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
                    <div class="total-value" style="color: #dc3545;">-{{ number_format($order->discount) }} تومان</div>
                </div>
            @endif
            @if($order->tax > 0)
                <div class="total-item">
                    <div class="total-label">مالیات</div>
                    <div class="total-value" style="color: #fd7e14;">+{{ number_format($order->tax) }} تومان</div>
                </div>
            @endif
            @if($order->shipping_cost > 0)
                <div class="total-item">
                    <div class="total-label">هزینه ارسال</div>
                    <div class="total-value" style="color: #20c997;">+{{ number_format($order->shipping_cost) }} تومان</div>
                </div>
            @endif
        </div>

        <div class="final-total">
            <div class="total-label">مبلغ قابل پرداخت</div>
            <div class="total-value">{{ number_format($order->final_price) }} تومان</div>
        </div>
    </div>

    <!-- Profit Section (Only for internal use) -->
    <div class="profit-section no-print">
        <h3>💰 اطلاعات سود (داخلی)</h3>
        <div class="profit-grid">
            <div class="profit-item">
                <div class="total-label">هزینه تمام شده</div>
                <div class="total-value">{{ number_format($order->total_cost) }} تومان</div>
            </div>
            <div class="profit-item">
                <div class="total-label">درصد سود</div>
                <div class="total-value">{{ number_format($order->profit_margin, 1) }}%</div>
            </div>
            <div class="profit-total">
                <div class="total-label">سود خالص</div>
                <div class="total-value">{{ number_format($order->total_profit) }} تومان</div>
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($order->notes || $order->customer_notes)
        <div class="notes-section">
            <div class="notes-grid">
                @if($order->notes)
                    <div class="note-box">
                        <h3>📝 یادداشت فروشنده</h3>
                        <p>{{ $order->notes }}</p>
                    </div>
                @endif
                @if($order->customer_notes)
                    <div class="note-box">
                        <h3>💬 یادداشت خریدار</h3>
                        <p>{{ $order->customer_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">امضا و مهر فروشنده</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">امضا خریدار</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="invoice-footer">
        <div class="footer-content">
            <div class="footer-item">
                <h4>📞 پشتیبانی</h4>
                <p>021-12345678</p>
            </div>
            <div class="footer-item">
                <h4>🌐 وبسایت</h4>
                <p>www.minicrm.com</p>
            </div>
            <div class="footer-item">
                <h4>📧 ایمیل</h4>
                <p>info@minicrm.com</p>
            </div>
        </div>
        <div class="copyright">
            این فاکتور به صورت الکترونیکی تولید شده و نیاز به مهر و امضا ندارد
        </div>
    </div>
</div>

<script>
    // Auto print on load (optional)
    window.onload = function() {
        setTimeout(() => {
            window.print();
        }, 1000);
    }
</script>
</body>
</html>

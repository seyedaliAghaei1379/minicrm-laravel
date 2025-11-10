<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پیش‌فاکتور #{{ $invoice->invoice_number }}</title>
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
            background: #f5f7fa;
            min-height: 100vh;
        }

        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e1e8ed;
        }

        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .invoice-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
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
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 30px;
            background: white;
        }

        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }

        .info-box h3 {
            color: #495057;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
            border-bottom: 2px solid #667eea;
            padding-bottom: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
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
            padding: 0 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e9ecef;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .items-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .items-table th {
            padding: 12px;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
        }

        .items-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            font-size: 12px;
        }

        .items-table tbody tr:hover {
            background: #f8f9fa;
        }

        .totals-section {
            padding: 25px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 15px;
        }

        .total-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }

        .total-label {
            font-size: 11px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .total-value {
            font-size: 16px;
            font-weight: 700;
            color: #495057;
        }

        .final-total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 15px;
        }

        .final-total .total-label {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
        }

        .final-total .total-value {
            color: white;
            font-size: 22px;
        }

        .notes-section {
            padding: 25px 30px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .notes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .note-box {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #ffeaa7;
        }

        .note-box h3 {
            color: #856404;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .note-box p {
            color: #856404;
            line-height: 1.5;
            font-size: 12px;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 30px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 2px dashed #dee2e6;
            margin-top: 60px;
            padding-top: 12px;
            font-weight: 600;
            color: #6c757d;
        }

        .invoice-footer {
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .footer-item {
            text-align: center;
        }

        .footer-item h4 {
            font-size: 13px;
            margin-bottom: 6px;
            opacity: 0.8;
        }

        .footer-item p {
            font-size: 11px;
            opacity: 0.9;
        }

        .copyright {
            font-size: 10px;
            opacity: 0.7;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .print-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-sent {
            background: #17a2b8;
            color: white;
        }

        .status-accepted {
            background: #28a745;
            color: white;
        }

        .status-draft {
            background: #6c757d;
            color: white;
        }

        .status-rejected {
            background: #dc3545;
            color: white;
        }

        .status-converted {
            background: #6f42c1;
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

            @page {
                margin: 0;
            }
        }

        @media (max-width: 768px) {
            .invoice-info {
                grid-template-columns: 1fr;
            }

            .notes-grid {
                grid-template-columns: 1fr;
            }

            .signature-section {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" type="text/css" />
</head>
<body>
<button class="print-button no-print" onclick="window.print()">
    🖨️ چاپ پیش‌فاکتور
</button>

<div class="invoice-container">
    <!-- Header -->
    <div class="invoice-header">
        <div class="invoice-badge">پیش‌فاکتور</div>
        <h1>پیش‌فاکتور فروش</h1>
        <p>شماره پیش‌فاکتور: {{ $invoice->invoice_number }}</p>
        <p>تاریخ: @jalali($invoice->created_at) - ساعت: {{ $invoice->created_at->format('H:i') }}</p>
    </div>

    <!-- Invoice Info -->
    <div class="invoice-info">
        <!-- Company Info -->
        <div class="info-box">
            <h3>📋 اطلاعات فروشنده</h3>
            <div class="info-row">
                <span class="info-label">نام شرکت:</span>
                <span class="info-value">شرکت شما</span>
            </div>
            <div class="info-row">
                <span class="info-label">آدرس:</span>
                <span class="info-value">تهران، خیابان نمونه</span>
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
                <span class="info-value">{{ $invoice->customer->name }}</span>
            </div>
            @if($invoice->customer->company_name)
                <div class="info-row">
                    <span class="info-label">شرکت:</span>
                    <span class="info-value">{{ $invoice->customer->company_name }}</span>
                </div>
            @endif
            <div class="info-row">
                <span class="info-label">تلفن:</span>
                <span class="info-value">{{ $invoice->customer->mobile ?? $invoice->customer->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">آدرس:</span>
                <span class="info-value">{{ $invoice->shipping_address ?? $invoice->customer->address ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">وضعیت:</span>
                <span class="status-badge status-{{ $invoice->status }}">
                    {{ $invoice->status_text }}
                </span>
            </div>
        </div>
    </div>

    <!-- Items Section -->
    <div class="items-section">
        <h3 class="section-title">🛍️ اقلام پیش‌فاکتور</h3>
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
            @foreach($invoice->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->product->sku ?? '-' }}</strong></td>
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
                <div class="total-value">{{ number_format($invoice->total_price) }} تومان</div>
            </div>
            @if($invoice->discount > 0)
                <div class="total-item">
                    <div class="total-label">تخفیف</div>
                    <div class="total-value" style="color: #dc3545;">-{{ number_format($invoice->discount) }} تومان</div>
                </div>
            @endif
            @if($invoice->tax > 0)
                <div class="total-item">
                    <div class="total-label">مالیات</div>
                    <div class="total-value" style="color: #fd7e14;">+{{ number_format($invoice->tax) }} تومان</div>
                </div>
            @endif
            @if($invoice->shipping_cost > 0)
                <div class="total-item">
                    <div class="total-label">هزینه ارسال</div>
                    <div class="total-value" style="color: #20c997;">+{{ number_format($invoice->shipping_cost) }} تومان</div>
                </div>
            @endif
        </div>

        <div class="final-total">
            <div class="total-label">مبلغ قابل پرداخت</div>
            <div class="total-value">{{ number_format($invoice->final_price) }} تومان</div>
        </div>
    </div>

    <!-- Notes -->
    @if($invoice->notes || $invoice->customer_notes)
        <div class="notes-section">
            <div class="notes-grid">
                @if($invoice->notes)
                    <div class="note-box">
                        <h3>📝 یادداشت فروشنده</h3>
                        <p>{{ $invoice->notes }}</p>
                    </div>
                @endif
                @if($invoice->customer_notes)
                    <div class="note-box">
                        <h3>💬 یادداشت خریدار</h3>
                        <p>{{ $invoice->customer_notes }}</p>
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
                <p>www.yourcompany.com</p>
            </div>
            <div class="footer-item">
                <h4>📧 ایمیل</h4>
                <p>info@yourcompany.com</p>
            </div>
        </div>
        <div class="copyright">
            این پیش‌فاکتور به صورت الکترونیکی تولید شده و نیاز به مهر و امضا ندارد
        </div>
    </div>
</div>

<script>
    // Auto print on load (optional)
    window.onload = function() {
        setTimeout(() => {
            // window.print(); // این خط را اگر می‌خواهید خودکار پرینت شود، آنcomment کنید
        }, 1000);
    }
</script>
</body>
</html>

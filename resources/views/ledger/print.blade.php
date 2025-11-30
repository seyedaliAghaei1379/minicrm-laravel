<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>چاپ دفتر حساب - {{ $customer->name }}</title>
    <style>
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            line-height: 1.6;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header .subtitle {
            font-size: 16px;
            color: #666;
        }

        .customer-info {
            margin-bottom: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .summary-card {
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        .summary-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #666;
        }

        .summary-card .amount {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
            font-size: 12px;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .debit {
            color: #dc2626;
        }

        .credit {
            color: #16a34a;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
<div class="header">
    <h1>دفتر حساب مشتری</h1>
    <div class="subtitle">گزارش چاپی - تاریخ: {{ now()->format('Y/m/d H:i') }}</div>
</div>

<!-- Customer Info -->
<div class="customer-info">
    <h2>اطلاعات مشتری</h2>
    <p><strong>نام:</strong> {{ $customer->name }}</p>
    @if($customer->company_name)
        <p><strong>شرکت:</strong> {{ $customer->company_name }}</p>
    @endif
    @if($customer->national_code)
        <p><strong>کد ملی:</strong> {{ $customer->national_code }}</p>
    @endif
    <p><strong>نوع:</strong> {{ $customer->type }}</p>
</div>

<!-- Financial Summary -->
<div class="summary-cards">
    <div class="summary-card">
        <h3>مجموع بدهکاری</h3>
        <div class="amount debit">{{ number_format($totalDebit) }} تومان</div>
    </div>
    <div class="summary-card">
        <h3>مجموع بستانکاری</h3>
        <div class="amount credit">{{ number_format($totalCredit) }} تومان</div>
    </div>
    <div class="summary-card">
        <h3>مانده نهایی</h3>
        <div class="amount {{ ($totalDebit - $totalCredit) >= 0 ? 'debit' : 'credit' }}">
            {{ number_format($totalDebit - $totalCredit) }} تومان
        </div>
    </div>
</div>

<!-- Transactions Table -->
<table>
    <thead>
    <tr>
        <th>تاریخ</th>
        <th>نوع تراکنش</th>
        <th>شرح</th>
        <th>بدهکار</th>
        <th>بستانکار</th>
        <th>مانده</th>
    </tr>
    </thead>
    <tbody>
    @php
        $runningBalance = 0;
    @endphp
    @foreach($ledgers as $ledger)
        @php
            if (in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase'])) {
                $runningBalance += $ledger->amount;
            } else {
                $runningBalance -= $ledger->amount;
            }
        @endphp
        <tr>
            <td>{{ $ledger->created_at->format('Y/m/d H:i') }}</td>
            <td>
                {{ $ledger->type == 'debit' ? 'بدهکار' :
                   ($ledger->type == 'credit' ? 'بستانکار' :
                   ($ledger->type == 'installment-generation' ? 'ایجاد قسط' :
                   ($ledger->type == 'installment-payment' ? 'پرداخت قسط' :
                   ($ledger->type == 'adjustment-increase' ? 'تعدیل افزایش' : 'تعدیل کاهش')))) }}
            </td>
            <td>
                {{ $ledger->description }}
                @if($ledger->order)
                    <br><small>سفارش: {{ $ledger->order->order_number }}</small>
                @endif
            </td>
            <td class="debit">
                @if(in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']))
                    {{ number_format($ledger->amount) }}
                @else
                    -
                @endif
            </td>
            <td class="credit">
                @if(in_array($ledger->type, ['credit', 'installment-payment', 'adjustment-decrease']))
                    {{ number_format($ledger->amount) }}
                @else
                    -
                @endif
            </td>
            <td class="{{ $runningBalance >= 0 ? 'debit' : 'credit' }}">
                {{ number_format($runningBalance) }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">
    <p>این گزارش به صورت خودکار توسط سیستم مدیریت تولید شده است.</p>
    <p>تاریخ چاپ: {{ now()->format('Y/m/d H:i') }}</p>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>

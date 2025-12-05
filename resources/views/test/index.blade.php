@extends('layouts.sidebar')
@section('title', 'تست')
@section('page-title', 'تست')

@push('styles')
@endpush

@section('content')

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
            <h5 class="text-lg font-semibold text-gray-800">انتخاب تاریخ شمسی</h5>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ شمسی</label>

                <input
                    type="text"
                    id="shamsi_date"
                    class="persian-datepicker w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    placeholder="تاریخ را انتخاب کنید">

                <input type="hidden" id="miladi_date">
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button
                    type="button"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm"
                    onclick="saveDate()">
                    تایید
                </button>

                <button
                    type="button"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    لغو
                </button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // فعال‌سازی persian-datepicker
            $('#shamsi_date').persianDatepicker({
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true,
                calendar: {
                    persian: {
                        locale: 'fa'
                    }
                },
                navigator: {
                    enabled: true,
                    scroll: {
                        enabled: true
                    }
                },
                toolbox: {
                    enabled: true,
                    calendarSwitch: {
                        enabled: false
                    },
                    todayButton: {
                        enabled: true,
                        text: {
                            fa: 'امروز'
                        }
                    },
                    submitButton: {
                        enabled: true,
                        text: {
                            fa: 'تایید'
                        }
                    }
                },
                // رویداد تغییر تاریخ
                onSelect: function(unix) {
                    // تبدیل خودکار به میلادی
                    let persianDateObj = new persianDate(unix);

                    // دریافت تاریخ میلادی
                    let gregorianDate = persianDateObj.toCalendar('gregorian');

                    // فرمت YYYY-MM-DD
                    let year = gregorianDate.year();
                    let month = String(gregorianDate.month()).padStart(2, '0');
                    let day = String(gregorianDate.date()).padStart(2, '0');

                    let miladiDate = `${year}-${month}-${day}`;

                    // ذخیره در input مخفی
                    $('#miladi_date').val(miladiDate);

                    console.log("شمسی:", $('#shamsi_date').val());
                    console.log("میلادی:", miladiDate);
                }
            });
        });

        function saveDate() {
            let shamsi = $('#shamsi_date').val();
            let miladi = $('#miladi_date').val();

            if (!shamsi) {
                showToast("لطفاً تاریخ را انتخاب کنید", 'warning');
                return;
            }

            console.log("تاریخ نهایی شمسی:", shamsi);
            console.log("تاریخ نهایی میلادی:", miladi);

            showToast(`تاریخ ${shamsi} (${miladi}) ذخیره شد`, 'success');
        }
    </script>
@endpush

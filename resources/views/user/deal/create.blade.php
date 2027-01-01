@extends('admin.app.dashboard')

@section('title', 'ستاری گلد | خرید و فروش سپرده طلا')

@section('content')
    @php
        $range =
            $range ??
            (object) [
                'buyIsActive' => false,
                'sellIsActive' => false,
                'minBuyAmount' => null,
                'maxBuyAmount' => null,
                'minSellAmount' => null,
                'maxSellAmount' => null,
            ];
    @endphp
    <style>
        .gold-trading-page {
            background: #F8F5EF;
            color: #29251F;
        }

        .gold-trading-page ::-webkit-scrollbar,
        #dealBlock ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .gold-trading-page ::-webkit-scrollbar-thumb,
        #dealBlock ::-webkit-scrollbar-thumb {
            background: #D6AD60;
            border-radius: 20px;
        }

        .gold-trading-page input[type="number"]::-webkit-inner-spin-button,
        .gold-trading-page input[type="number"]::-webkit-outer-spin-button,
        #dealBlock input[type="number"]::-webkit-inner-spin-button,
        #dealBlock input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .gold-trading-page input[type="number"],
        #dealBlock input[type="number"] {
            -moz-appearance: textfield;
        }

        #dealBlock {
            z-index: 999999;
        }

        .gold-trading-page #buyBox {
            background: #EFF7F0;
            color: #15803D;
            border-color: #D5E9D8;
        }

        .gold-trading-page #buyBox:not(:disabled):hover {
            background: #15803D;
            color: #FFFFFF;
            border-color: #15803D;
        }

        .gold-trading-page #sellBox {
            background: #F8F1E3;
            color: #B88A3B;
            border-color: #E7D7B7;
        }

        .gold-trading-page #sellBox:not(:disabled):hover {
            background: #B88A3B;
            color: #FFFFFF;
            border-color: #B88A3B;
        }

        .gold-trading-page #buyBox:disabled,
        .gold-trading-page #sellBox:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        #dealBlock #submitBtn:not(:disabled) {
            background: #B88A3B;
            color: #FFFFFF;
        }

        #dealBlock #submitBtn:not(:disabled):hover {
            background: #29251F;
        }
    </style>

    <div class="gold-trading-page w-full min-h-screen relative flex flex-col">

        <div class="w-full px-4 py-5 sm:px-6 lg:px-8 pb-24">

            {{-- پیام موفقیت --}}

            @if (session('success'))
                <div
                    class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 shadow-sm">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />

                    </svg>

                    <span>{{ session('success') }}</span>

                </div>
            @endif

            {{-- پیام خطا --}}

            @if (session('failure'))
                <div
                    class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600 shadow-sm">

                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.86L2.8 17.2A2 2 0 004.5 20h15a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />

                    </svg>

                    <span>{{ session('failure') }}</span>

                </div>
            @endif

            <div class="max-w-6xl mx-auto">

                {{-- اطلاعیه‌ها --}}

                <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 mb-5 shadow-sm">

                    <div class="flex items-center gap-3 mb-3">

                        <div class="w-10 h-10 rounded-xl bg-[#F8F1E3] text-[#B88A3B] flex items-center justify-center">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 9v4m0 4h.01M10.3 3.86L2.8 17.2A2 2 0 004.5 20h15a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />

                            </svg>

                        </div>

                        <div class="w-full flex flex-row items-center gap-3">

                            <h2 class="font-bold text-sm text-gray-800">اطلاعیه‌ها</h2>

                            <p class="text-[11px] text-gray-400">(آخرین اخبار و اطلاع‌رسانی‌ها)</p>

                        </div>

                    </div>

                    <div class="text-xs leading-7 text-gray-600">

                        @if (count($messages) > 0)

                            @foreach ($messages as $mess)
                                <p class="border-t border-gray-100 pt-2 mt-2 first:border-0 first:pt-0 first:mt-0">

                                    {{ $mess->message }}

                                </p>
                            @endforeach
                        @else
                            <p class="text-gray-400">اطلاعیه جدیدی وجود ندارد.</p>

                        @endif

                    </div>

                </div>

                {{-- اطلاعات کاربر --}}
                <div class="bg-white border border-[#E7E2D9] rounded-2xl p-4 md:p-5 shadow-sm mb-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div class="flex items-center gap-3">
                            <div class="size-11 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B88A3B]">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 21a8 8 0 0 1 16 0" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-[#78716C]">نام و نام خانوادگی</p>
                                <p class="mt-1 text-sm font-bold text-[#29251F]">
                                    {{ $user['name'] }} {{ $user['family'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 md:border-r md:border-[#E7E2D9] md:pr-5">
                            <div class="size-11 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B88A3B]">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="M5 4h14v16H5z" />
                                    <path d="M9 8h6M9 12h6M9 16h3" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-[#78716C]">شماره همراه</p>
                                <p class="mt-1 text-sm font-bold text-[#29251F] in-fa">
                                    {{ $user['phoneNumber'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 md:border-r md:border-[#E7E2D9] md:pr-5">
                            <div class="size-11 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B88A3B]">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <path d="M3 9h18M7 14h4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-[#78716C]">کد ملی</p>
                                <p class="mt-1 text-sm font-bold text-[#29251F] in-fa">
                                    {{ $user['nationalCode'] }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- دارایی‌های من --}}

                <div class="mb-5">

                    <div class="flex items-center justify-between mb-3 px-1">

                        <h3 class="font-bold text-sm text-gray-800">دارایی‌های من</h3>

                        <span class="text-[10px] text-gray-400">موجودی حساب</span>

                    </div>

                    <div class="grid grid-cols-2 gap-3">

                        {{-- موجودی کیف پول --}}

                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">

                            <div class="flex items-center justify-between mb-4">

                                <span class="text-xs text-gray-500">موجودی ریالی</span>

                                <div
                                    class="w-9 h-9 bg-[#F8F5EF] text-[#B88A3B] rounded-xl flex items-center justify-center">

                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <rect x="2" y="5" width="20" height="14" rx="2" stroke-width="1.8" />

                                        <path stroke-width="1.8" stroke-linecap="round" d="M2 10h20m-15 5h4" />

                                    </svg>

                                </div>

                            </div>

                            <div class="in-fa font-bold text-sm sm:text-base text-gray-800">

                                {{ number_format($asset) }}

                            </div>

                            <span class="text-[10px] text-gray-400 mt-1 block">ریال</span>

                        </div>

                        {{-- موجودی طلا --}}

                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">

                            <div class="flex items-center justify-between mb-4">

                                <span class="text-xs text-gray-500">موجودی طلا</span>

                                <div
                                    class="w-9 h-9 bg-[#F8F1E3] text-[#B88A3B] rounded-xl flex items-center justify-center">

                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-width="1.8" stroke-linejoin="round" d="M12 2L3 9l9 13 9-13-9-7z" />

                                        <path stroke-width="1.8" stroke-linejoin="round"
                                            d="M3 9h18M8 9l4 13 4-13M8 9l4-7 4 7" />

                                    </svg>

                                </div>

                            </div>

                            <div class="in-fa font-bold text-sm sm:text-base text-gray-800">

                                {{ $totalGoldWeight }}

                            </div>

                            <span class="text-[10px] text-gray-400 mt-1 block">گرم</span>

                        </div>

                    </div>

                </div>

                {{-- کارت خرید و فروش --}}

                <div class="bg-[#29251F] rounded-2xl border border-[#39342B] shadow-md overflow-hidden mb-5">

                    {{-- Header --}}
                    <div class="px-4 sm:px-5 py-4 border-b border-[#49443B] flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-xl bg-[#3B3427] flex items-center justify-center text-[#D6AD60]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                        d="M3 19L9 5l6 14M9 5l6 14 6-14M3 19h18M9 5h6" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-sm text-[#F8F5EF]">آبشده نقدی</h2>
                                <p class="text-[11px] text-[#D6AD60] mt-1">معاملات آنلاین طلا</p>
                            </div>

                        </div>

                        <span class="text-[10px] font-bold text-[#D6AD60] bg-[#3B3427] rounded-full px-4 py-2">
                            GOLD
                        </span>

                    </div>

                    <div class="grid grid-cols-2 divide-x divide-x-reverse divide-[#49443B]">

                        {{-- خرید --}}
                        <div class="p-4 sm:p-5 flex flex-col justify-between gap-5">

                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    <span class="text-xs text-[#A8A29A]">قیمت خرید</span>
                                </div>

                                <div class="in-fa font-bold text-lg sm:text-xl text-[#D6AD60]">
                                    {{ number_format($price?->sell_price ?? 0) }}
                                </div>

                                <span class="text-[10px] text-[#A8A29A]">ریال</span>
                            </div>

                            @if ($user->isActive)
                                <button type="button" id="buyBox" data-state="buy" onclick="openBlock(this)"
                                    @disabled(!$range->buyIsActive)
                                    class="w-full flex items-center justify-center gap-2 rounded-xl bg-[#36322B] border border-[#49443B] text-[#D6AD60] px-3 py-3 text-xs font-bold transition-all duration-200 hover:bg-[#413B32] disabled:cursor-not-allowed disabled:opacity-40">

                                    {{ $range->buyIsActive ? 'خرید طلا' : 'خرید غیرفعال' }}

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19V5m-7 7l7-7 7 7" />
                                    </svg>
                                </button>
                            @else
                                <button type="button" disabled
                                    class="w-full rounded-xl bg-[#36322B] text-[#817B70] py-3 text-xs cursor-not-allowed">
                                    حساب غیرفعال
                                </button>
                            @endif

                        </div>

                        {{-- فروش --}}
                        <div class="p-4 sm:p-5 flex flex-col justify-between gap-5">

                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-2 h-2 rounded-full bg-[#D6AD60]"></span>
                                    <span class="text-xs text-[#A8A29A]">قیمت فروش</span>
                                </div>

                                <div class="in-fa font-bold text-lg sm:text-xl text-[#D6AD60]">
                                    {{ number_format($price?->buy_price ?? 0) }}
                                </div>

                                <span class="text-[10px] text-[#A8A29A]">ریال</span>
                            </div>

                            @if ($user->isActive)
                                <button type="button" id="sellBox" data-state="sell" onclick="openBlock(this)"
                                    @disabled(!$range->sellIsActive)
                                    class="w-full flex items-center justify-center gap-2 rounded-xl bg-[#36322B] border border-[#49443B] text-[#D6AD60] px-3 py-3 text-xs font-bold transition-all duration-200 hover:bg-[#413B32] disabled:cursor-not-allowed disabled:opacity-40">

                                    {{ $range->sellIsActive ? 'فروش طلا' : 'فروش غیرفعال' }}

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 5v14m7-7l-7 7-7-7" />
                                    </svg>
                                </button>
                            @else
                                <button type="button" disabled
                                    class="w-full rounded-xl bg-[#36322B] text-[#817B70] py-3 text-xs cursor-not-allowed">
                                    حساب غیرفعال
                                </button>
                            @endif

                        </div>

                    </div>
                </div>

                {{-- معاملات من --}}

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5">

                    <div class="flex items-center justify-between mb-5">

                        <div>

                            <h3 class="text-sm font-bold text-gray-800">معاملات من</h3>

                            <p class="text-[10px] text-gray-400 mt-1">تاریخچه خرید و فروش طلا</p>

                        </div>

                    </div>

                    @if (count($user->deals))


                        <div class="w-full overflow-x-auto border border-gray-100 rounded-xl">

                            <table class="w-full min-w-[850px] text-xs text-center">

                                <thead class="bg-[#F8F5EF]">

                                    <tr class="border-b border-gray-100 text-gray-500">

                                        <th class="py-4 px-3 font-bold">نوع / زمان</th>

                                        <th class="py-4 px-3 font-bold">وضعیت</th>

                                        <th class="py-4 px-3 font-bold whitespace-nowrap">علت رد</th>

                                        <th class="py-4 px-3 font-bold whitespace-nowrap">توضیحات</th>

                                        <th class="py-4 px-3 font-bold">قیمت طلا</th>

                                        <th class="py-4 px-3 font-bold">وزن</th>

                                        <th class="py-4 px-3 font-bold">مبلغ تراکنش</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach ($deals as $deal)
                                        <tr class="border-b border-gray-100 last:border-0 hover:bg-[#FCFBF8] transition">

                                            {{-- نوع و تاریخ --}}

                                            <td class="py-4 px-3">

                                                <div class="flex flex-col items-center gap-2">

                                                    @if ($deal->transaction->type == 'buy')
                                                        <span class="text-green-600 font-bold">خرید</span>
                                                    @elseif ($deal->transaction->type == 'sell')
                                                        <span class="text-[#B88A3B] font-bold">فروش</span>
                                                    @endif

                                                    <span class="in-fa text-[10px] text-gray-400">

                                                        {{ $deal->date . ' - ' . $deal->time }}

                                                    </span>

                                                </div>

                                            </td>

                                            {{-- وضعیت --}}

                                            <td class="py-4 px-3">

                                                @if ($deal->transaction->isApproved == 1)
                                                    <span
                                                        class="inline-flex rounded-lg bg-green-50 text-green-600 px-3 py-1.5">

                                                        تایید شده

                                                    </span>
                                                @elseif ($deal->transaction->isApproved == -1)
                                                    <span
                                                        class="inline-flex rounded-lg bg-red-50 text-red-600 px-3 py-1.5">

                                                        رد شده

                                                    </span>
                                                @elseif ($deal->transaction->isApproved == 0)
                                                    <span
                                                        class="inline-flex rounded-lg bg-gray-50 text-gray-500 px-3 py-1.5">

                                                        در انتظار تایید

                                                    </span>
                                                @endif

                                            </td>

                                            {{-- علت رد --}}
                                            <td class="py-4 px-3">
                                                @if ($deal->message)
                                                    <span class="text-xs text-red-500">
                                                        {{ $deal->message }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-300">-</span>
                                                @endif
                                            </td>

                                            {{-- توضیحات --}}
                                            <td class="py-4 px-3">
                                                @if ($deal->description)
                                                    <button type="button"
                                                        onclick="openDescription({{ Js::from($deal->description) }})"
                                                        class="font-bold text-[#B88A3B] transition hover:text-[#9F742F] hover:underline">
                                                        مشاهده
                                                    </button>
                                                @else
                                                    <span class="text-gray-300">-</span>
                                                @endif
                                            </td>

                                            {{-- قیمت طلا --}}

                                            <td class="py-4 px-3">

                                                <span class="in-fa text-gray-700">

                                                    {{ number_format($deal->goldPrice) }}

                                                </span>

                                                <span class="block text-[10px] text-gray-400 mt-1">ریال</span>

                                            </td>

                                            {{-- وزن --}}

                                            <td class="py-4 px-3">

                                                <span class="in-fa text-gray-700">{{ $deal->goldWeight }}</span>

                                                <span class="block text-[10px] text-gray-400 mt-1">گرم</span>

                                            </td>

                                            {{-- مبلغ --}}

                                            <td class="py-4 px-3">

                                                <span class="in-fa text-gray-700">

                                                    {{ number_format($deal->transaction->amount) }}

                                                </span>

                                                <span class="block text-[10px] text-gray-400 mt-1">ریال</span>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>
                    @else
                        <div class="py-10 text-center">

                            <div
                                class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#F8F5EF] text-[#B88A3B] flex items-center justify-center">

                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                                </svg>

                            </div>

                            <p class="text-sm font-bold text-gray-700 mb-2">هنوز معامله‌ای انجام نداده‌اید</p>

                            <p class="text-xs text-gray-400">بعد از انجام اولین معامله، تاریخچه آن اینجا نمایش داده می‌شود.

                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- پاپ‌آپ توضیحات معامله --}}
    <div id="descriptionPopup" class="fixed inset-0 z-[999999] hidden items-center justify-center bg-black/50 p-4"
        onclick="closeDescription()">

        <div class="w-full max-w-lg rounded-2xl border border-[#eae3d5] bg-white p-5 shadow-2xl sm:p-6"
            onclick="event.stopPropagation()">

            <div class="mb-4 flex items-center justify-between gap-3 border-b border-[#eee8dc] pb-3">
                <h3 class="text-sm font-bold text-[#34302a]">
                    توضیحات معامله
                </h3>

                <button type="button" onclick="closeDescription()"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-xl text-[#978b78] transition hover:bg-[#faf8f3] hover:text-[#34302a]"
                    aria-label="بستن">
                    &times;
                </button>
            </div>

            <p id="descriptionPopupText"
                class="max-h-[60vh] overflow-y-auto whitespace-pre-wrap break-words text-sm leading-7 text-[#34302a]"></p>
        </div>
    </div>

    {{-- پنجره ثبت معامله --}}

    <div id="dealBlock"
        class="fixed inset-0 w-full h-dvh bg-[#29251F]/50 backdrop-blur-[3px] transition-all duration-300 invisible opacity-0 pointer-events-none">

        <div class="w-full h-full relative flex items-center justify-center p-3 sm:p-5">

            <form action="{{ route('deal.store') }}" method="POST" id="mainBlock"
                class="w-full max-w-xl max-h-[92dvh] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-gray-100 transition-all duration-300">

                @csrf

                {{-- فیلدهای مخفی فرم --}}

                <input type="hidden" name="userId" value="{{ $user->id }}">

                <input type="hidden" name="goldPrice" id="goldPrice">

                <input type="hidden" name="action" id="actionInp">

                <input type="hidden" name="calcBy" id="calcBy">

                <input type="hidden" name="userInput" id="userInput">

                <input type="hidden" name="resultOutput" id="resultOutput">

                {{-- سربرگ --}}

                <div
                    class="sticky top-0 z-10 bg-white border-b border-gray-100 px-4 py-4 flex items-center justify-between">

                    <div>

                        <h2 id="dealPopupTitle" class="font-bold text-base text-gray-800">

                            خرید آبشده نقدی

                        </h2>

                        <p class="text-[10px] text-gray-400 mt-1">اطلاعات معامله خود را وارد کنید</p>

                    </div>

                    <button type="button" onclick="closeBlock()"
                        class="w-9 h-9 rounded-xl bg-gray-50 text-gray-500 hover:bg-gray-100 flex items-center justify-center transition">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />

                        </svg>

                    </button>

                </div>

                <div class="p-4 sm:p-5 flex flex-col gap-4">

                    {{-- قیمت هر گرم --}}

                    <div class="rounded-xl border border-[#E7D7B7] bg-[#F8F1E3]/60 p-4">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-xs text-gray-500 mb-2">قیمت هر گرم در این معامله</p>

                                <div class="flex items-baseline gap-2">

                                    <span id="popupPricePerGram" class="in-fa font-bold text-lg text-gray-800">

                                        -

                                    </span>

                                    <span class="text-[10px] text-gray-400">ریال</span>

                                </div>

                            </div>

                            <div class="w-10 h-10 rounded-xl bg-white text-[#B88A3B] flex items-center justify-center">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"
                                        d="M12 2L3 9l9 13 9-13-9-7z" />

                                    <path stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"
                                        d="M3 9h18M8 9l4 13 4-13M8 9l4-7 4 7" />

                                </svg>

                            </div>

                        </div>

                    </div>

                    {{-- موجودی کاربر --}}

                    <div class="rounded-xl bg-[#F8F5EF] border border-gray-100 p-3 flex items-center justify-between">

                        <div class="flex items-center gap-2">

                            <div class="w-8 h-8 rounded-lg bg-white text-[#B88A3B] flex items-center justify-center">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <rect x="2" y="5" width="20" height="14" rx="2" stroke-width="1.8" />

                                    <path stroke-width="1.8" stroke-linecap="round" d="M2 10h20" />

                                </svg>

                            </div>

                            <span id="balanceTitle" class="text-xs text-gray-500">

                                موجودی کیف پول شما

                            </span>

                        </div>

                        <span id="balanceValue" class="in-fa text-xs font-bold text-gray-800">

                            -

                        </span>

                    </div>

                    {{-- خطای ورودی --}}

                    <p id="inputError"
                        class="in-fa hidden text-xs text-red-600 bg-red-50 border border-red-100 rounded-lg px-3 py-2.5">

                    </p>

                    {{-- ورود مبلغ --}}

                    <div>

                        <label for="amountInput" class="block text-xs font-bold text-gray-700 mb-2">

                            مبلغ معامله

                        </label>

                        <div id="inputContainer"
                            class="flex border border-gray-200 rounded-xl overflow-hidden focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/20 transition bg-white">

                            <input type="text" id="amountInput" inputmode="numeric" autocomplete="off"
                                placeholder="مبلغ مورد نظر را وارد کنید"
                                class="in-fa w-full min-w-0 bg-transparent px-3 py-3.5 focus:outline-none text-left font-bold text-base text-gray-800"
                                dir="ltr">

                            <div id="inputUnit"
                                class="px-4 border-r border-gray-200 text-gray-500 text-xs flex items-center justify-center">

                                ریال

                            </div>

                        </div>

                        <p id="tomanEquivalent" class="in-fa text-[11px] text-[#B88A3B] mt-2"></p>

                    </div>

                    {{-- ورود وزن --}}

                    <div>

                        <label for="weightInput" class="block text-xs font-bold text-gray-700 mb-2">

                            وزن معامله

                        </label>

                        <div
                            class="flex border border-gray-200 rounded-xl overflow-hidden bg-white focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/20 transition">

                            <input type="text" id="weightInput" inputmode="decimal" autocomplete="off"
                                placeholder="وزن مورد نظر را وارد کنید"
                                class="in-fa w-full min-w-0 bg-transparent px-3 py-3.5 focus:outline-none text-left font-bold text-base text-gray-800"
                                dir="ltr">

                            <div id="resultUnit"
                                class="px-4 border-r border-gray-200 text-gray-500 text-xs flex items-center justify-center">

                                گرم

                            </div>

                        </div>

                    </div>

                    {{-- درصد موجودی --}}

                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <span class="text-xs text-gray-500">انتخاب درصد از موجودی</span>

                            <span class="text-[10px] text-gray-400">انتخاب سریع</span>

                        </div>

                        <div class="grid grid-cols-4 gap-2">

                            @foreach ([25, 50, 75, 100] as $percent)
                                <button type="button" data-percent="{{ $percent }}"
                                    class="percent-btn in-fa border border-gray-200 text-gray-600 rounded-lg py-2 text-xs font-bold hover:border-[#D6AD60] hover:text-[#B88A3B] transition">

                                    {{ $percent }}٪

                                </button>
                            @endforeach

                        </div>

                    </div>

                    {{-- محدوده مجاز معامله --}}

                    <div class="rounded-xl border border-[#E7E2D9] bg-[#F8F5EF] px-3 py-3">

                        <div class="flex items-center gap-2 mb-1.5">

                            <svg class="w-4 h-4 text-[#B88A3B]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />

                            </svg>

                            <span class="text-xs font-bold text-gray-700">محدوده مجاز معامله</span>

                        </div>

                        <p id="dealRangeText" class="in-fa text-[11px] leading-6 text-gray-500">

                            -

                        </p>

                    </div>

                    {{-- توضیحات --}}

                    <div>

                        <label for="dealDescription" class="block text-xs font-bold text-gray-700 mb-2">

                            توضیحات

                            <span class="font-normal text-gray-400">(اختیاری)</span>

                        </label>

                        <textarea id="dealDescription" name="description" rows="2"
                            placeholder="در صورت نیاز توضیحات خود را وارد کنید..."
                            class="w-full border-1 border-gray-200 rounded-xl px-3 py-3 text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20 transition resize-none"></textarea>

                    </div>

                    {{-- ثبت معامله --}}

                    <button id="submitBtn" type="submit" disabled
                        class="w-full bg-gray-200 text-gray-400 font-bold text-sm py-3.5 rounded-xl cursor-not-allowed transition duration-300">

                        ثبت معامله

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- اطلاعات مورد نیاز جاوااسکریپت --}}

    <script>
        function openDescription(description) {
            const popup = document.getElementById('descriptionPopup');
            const text = document.getElementById('descriptionPopupText');

            text.textContent = description;
            popup.classList.remove('hidden');
            popup.classList.add('flex');
        }

        function closeDescription() {
            const popup = document.getElementById('descriptionPopup');

            popup.classList.add('hidden');
            popup.classList.remove('flex');
        }

        let buyPricePerGram = @json((float) ($price?->sell_price ?? 0));

        let sellPricePerGram = @json((float) ($price?->buy_price ?? 0));

        let userWalletBalance = @json((float) $asset);

        let userGoldBalance = @json((float) $totalGoldWeight);

        let pricePerGram = buyPricePerGram;

        window.dealRange = {

            buyIsActive: @json((bool) $range->buyIsActive),

            sellIsActive: @json((bool) $range->sellIsActive),

            minBuyAmount: @json($range->minBuyAmount),

            maxBuyAmount: @json($range->maxBuyAmount),

            minSellAmount: @json($range->minSellAmount),

            maxSellAmount: @json($range->maxSellAmount)

        };
    </script>
    <script>
        let walletRoute = "{{ route('wallet.wallet', [$user]) }}"
    </script>
    <script src="{{ asset('assets/js/deal.js') }}"></script>

@endsection

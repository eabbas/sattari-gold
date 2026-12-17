@extends('admin.app.dashboard')

@section('title', 'ستاری گلد | تراز معاملاتی')

@section('content')

    @php
        $formatDecimal = function ($value, $precision = 5) {
            return rtrim(rtrim(number_format((float) $value, $precision, '.', ','), '0'), '.');
        };
    @endphp

    <div class="space-y-6">

        {{-- عنوان صفحه --}}
        <div>
            <h2 class="text-lg font-bold text-gray-800">تراز معاملاتی</h2>
            <p class="text-xs text-gray-400 mt-1">
                گزارش وضعیت وزنی و ریالی معاملات امروز
            </p>
        </div>

        {{-- خلاصه تراز --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- تراز وزنی --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-sm font-bold text-gray-700">تراز وزنی</p>
                        <p class="text-[11px] text-gray-400 mt-1">مانده خالص معاملات طلا</p>
                    </div>

                    <div class="size-11 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v18M5 7h14M7 7l-4 9h8L7 7Zm10 0-4 9h8l-4-9Z" />
                            <path d="M8 21h8" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-end justify-between gap-2">
                    <div>
                        <p
                            class="text-2xl font-bold in-fa
    {{ $typeTala == 'bedehkar' ? 'text-red-500' : ($typeTala == 'bestankar' ? 'text-green-600' : 'text-gray-800') }}">
                            {{ $typeTala == 'bedehkar' ? '-' : ($typeTala == 'bestankar' ? '+' : '') }}{{ $formatDecimal($differenceTala, 5) }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">گرم طلا</p>
                    </div>

                    @if ($typeTala == 'bedehkar')
                        <span class="text-xs font-bold text-red-600 bg-red-50 rounded-lg px-3 py-2">
                            بدهکار
                        </span>
                    @elseif ($typeTala == 'bestankar')
                        <span class="text-xs font-bold text-green-600 bg-green-50 rounded-lg px-3 py-2">
                            بستانکار
                        </span>
                    @else
                        <span class="text-xs font-bold text-gray-500 bg-gray-100 rounded-lg px-3 py-2">
                            مساوی
                        </span>
                    @endif
                </div>
            </div>

            {{-- تراز ریالی --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-sm font-bold text-gray-700">تراز ریالی</p>
                        <p class="text-[11px] text-gray-400 mt-1">مانده خالص مبالغ معاملات</p>
                    </div>

                    <div class="size-11 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M3 10h18" />
                            <path d="M7 15h3" />
                            <circle cx="17" cy="15" r="1" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-end justify-between gap-2">
                    <div>
                        <p
                            class="text-xl sm:text-2xl font-bold in-fa
    {{ $typeRial == 'bedehkar' ? 'text-red-500' : ($typeRial == 'bestankar' ? 'text-green-600' : 'text-gray-800') }}">
                            {{ $typeRial == 'bedehkar' ? '-' : ($typeRial == 'bestankar' ? '+' : '') }}{{ number_format($differenceRial) }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">ریال</p>
                    </div>

                    @if ($typeRial == 'bedehkar')
                        <span class="text-xs font-bold text-red-600 bg-red-50 rounded-lg px-3 py-2">
                            بدهکار
                        </span>
                    @elseif ($typeRial == 'bestankar')
                        <span class="text-xs font-bold text-green-600 bg-green-50 rounded-lg px-3 py-2">
                            بستانکار
                        </span>
                    @else
                        <span class="text-xs font-bold text-gray-500 bg-gray-100 rounded-lg px-3 py-2">
                            مساوی
                        </span>
                    @endif
                </div>
            </div>

        </div>

        {{-- جدول معاملات --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800">جزئیات معاملات</h3>
                <p class="text-[11px] text-gray-400 mt-1">
                    لیست معاملات ثبت‌شده امروز
                </p>
            </div>

            @if ($deals->isNotEmpty())

                <div class="overflow-x-auto">
                    <table class="w-full text-right whitespace-nowrap">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500">
                                <th class="px-5 py-4 font-bold text-center">ردیف</th>
                                <th class="px-5 py-4 font-bold text-center">نام مشتری</th>
                                <th class="px-5 py-4 font-bold text-center">مبلغ کل (ریال)</th>
                                <th class="px-5 py-4 font-bold text-center">قیمت طلا (ریال)</th>
                                <th class="px-5 py-4 font-bold text-center">وزن (گرم)</th>
                                <th class="px-5 py-4 font-bold text-center">تاریخ و زمان</th>
                                <th class="px-5 py-4 font-bold text-center">نوع معامله</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-50">
                            @foreach ($deals as $deal)
                                <tr class="text-xs text-gray-600 hover:bg-gray-50/70 transition-colors">

                                    <td class="px-5 py-4 text-center text-gray-400 in-fa">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-bold text-gray-800">
                                        {{ $deal->user?->name ?? '---' }}
                                        {{ $deal->user?->family ?? '' }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-bold in-fa">
                                        {{ number_format($deal->buyPrice) }}
                                    </td>

                                    <td class="px-5 py-4 text-center in-fa">
                                        {{ $formatDecimal($deal->goldPrice, 2) }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-bold text-gray-800 in-fa">
                                        {{ $formatDecimal($deal->goldWeight, 5) }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-bold text-gray-800 in-fa">
                                        <span class="in-fa">{{ $deal->time }}</span>

                                        <span class="mx-2 text-[#D6AD60]">|</span>

                                        <span class="in-fa">{{ $deal->date }}</span>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($deal->transaction?->type == 'buy')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 text-green-700 px-3 py-1.5 font-bold">
                                                <span class="size-1.5 rounded-full bg-green-500"></span>
                                                خرید
                                            </span>
                                        @elseif ($deal->transaction?->type == 'sell')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 text-red-600 px-3 py-1.5 font-bold">
                                                <span class="size-1.5 rounded-full bg-red-500"></span>
                                                فروش
                                            </span>
                                        @else
                                            <span class="text-gray-400">نامشخص</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-16 px-4">
                    <div class="size-14 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-400 mb-4">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-linecap="round" />
                        </svg>
                    </div>

                    <p class="text-sm font-bold text-gray-700">معامله‌ای ثبت نشده است</p>
                    <p class="text-xs text-gray-400 mt-2">در بازه زمانی امروز معامله‌ای برای نمایش وجود ندارد.</p>
                </div>

            @endif

        </div>

    </div>

@endsection

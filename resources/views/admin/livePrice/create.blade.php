@extends('admin.app.dashboard')

@section('title', 'مدیریت قیمت طلا')

@section('content')

    @if (session('success'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-green-300 fixed top-10 right-0 sm:right-5 z-9999999999 flex justify-center items-center transition-all duration-300 in-fa">

            <span class="text-sm text-[var(--light-theme-text-color)] in-fa">

                {{ session('success') }}

            </span>

        </div>
    @endif

    <div class="min-h-screen w-full bg-[#F8F7F4] py-6 text-[#29251F] sm:py-9">

        <div class="mx-auto w-[94%] max-w-[1100px] sm:w-[92%]">

            <div class="mb-7">

                <h1 class="text-xl sm:text-2xl font-bold">

                    مدیریت قیمت طلا

                </h1>

            </div>

            <form action="{{ route('price.store') }}" method="POST" id="priceForm">

                @csrf

                {{-- Update Mode --}}

                <div class="mb-4 rounded-[14px] border border-[#EAE7E1] bg-white p-4 sm:p-5">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                        <div>

                            <h3 class="text-sm font-bold">

                                روش بروزرسانی قیمت

                            </h3>

                            <p class="mt-1 text-[11px] text-[#858078]">

                                نحوه دریافت قیمت پایه را انتخاب کنید.

                            </p>

                        </div>

                        <div class="flex flex-wrap items-center gap-5">

                            <label
                                class="flex cursor-pointer items-center gap-[9px] text-[13px] text-[#858078] has-[:checked]:font-bold has-[:checked]:text-[#B88A3B]">

                                <input class="size-4 accent-[#B88A3B]" type="radio" name="update_mode" value="manual"
                                    @checked(($price?->update_mode ?? 'manual') === 'manual')>

                                <span>دستی</span>

                            </label>

                            <label
                                class="flex cursor-pointer items-center gap-[9px] text-[13px] text-[#858078] has-[:checked]:font-bold has-[:checked]:text-[#B88A3B]">

                                <input class="size-4 accent-[#B88A3B]" type="radio" name="update_mode" value="automatic"
                                    @checked(($price?->update_mode ?? 'manual') === 'automatic')>

                                <span>سایت</span>

                            </label>

                        </div>

                    </div>

                </div>

                {{-- Manual Mode --}}

                <div id="manualSection"
                    class="price-section {{ ($price?->update_mode ?? 'manual') === 'manual' ? '' : 'hidden' }}">

                    <div class="mb-4 rounded-[14px] border border-[#EAE7E1] bg-white p-4 sm:p-5">

                        <label class="mb-[9px] block text-xs text-[#858078]" for="manualPrice">

                            قیمت پایه مظنه

                        </label>

                        <div class="relative max-w-full">

                            <input type="text" id="manualPrice"
                                class="h-[46px] w-full min-w-0 rounded-[9px] border border-[#EAE7E1] bg-[#FAF9F7] px-[13px] text-base font-bold text-[#29251F] outline-none transition duration-200 focus:border-[#D6AD60] focus:bg-white focus:ring-[3px] focus:ring-[#D6AD60]/10 [direction:ltr] [text-align:right] !pl-[65px]"
                                inputmode="numeric" autocomplete="off" placeholder="قیمت را وارد کنید"
                                value="{{ $price?->update_mode === 'manual' ? number_format($price->price) : '' }}">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs text-[#858078]">

                                ریال

                            </span>

                        </div>

                        <p id="manualPriceToman" class="mt-2 text-[11px] text-[#858078]"></p>

                    </div>

                </div>

                {{-- Automatic Mode --}}

                <div id="automaticSection" class="price-section {{ $price?->update_mode === 'automatic' ? '' : 'hidden' }}">

                    <div class="mb-4 rounded-[14px] border border-[#EAE7E1] bg-white p-4 sm:p-5">

                        <label class="mb-[9px] block text-xs text-[#858078]" for="referenceSource">

                            انتخاب سایت مرجع

                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-3">

                            <select id="referenceSource" name="reference_source"
                                class="h-[46px] w-full min-w-0 cursor-pointer rounded-[9px] border border-[#EAE7E1] bg-[#FAF9F7] px-[13px] text-[13px] text-[#29251F] outline-none transition duration-200 focus:border-[#D6AD60] focus:bg-white focus:ring-[3px] focus:ring-[#D6AD60]/10">
                                <option value="">انتخاب سایت مرجع</option>
                                @foreach ($sites as $site)
                                    <option value="{{ $site->id }}" data-url="{{ $site->address }}"
                                        @selected($price?->referenceSite_id == $site->id)>
                                        {{ $site->title }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button" id="fetchPriceBtn"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-[9px] bg-[#B88A3B] px-5 text-xs font-bold text-white transition duration-200 hover:bg-[#A97B32] disabled:cursor-not-allowed disabled:opacity-60">

                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">

                                    <path d="M20 7v5h-5" />

                                    <path d="M4 17v-5h5" />

                                    <path d="M5.6 9a7 7 0 0 1 11.5-2L20 12" />

                                    <path d="M4 12l2.9 5a7 7 0 0 0 11.5-2" />

                                </svg>

                                <span id="fetchButtonText">دریافت آخرین قیمت</span>

                            </button>

                        </div>

                        <p id="fetchMessage" class="text-xs mt-3 hidden"></p>

                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-5 pt-4 border-t border-[#EAE7E1]">

                            <div>

                                <p class="mb-2 text-[11px] text-[#858078]">

                                    قیمت دریافت‌شده

                                </p>

                                <div class="flex items-baseline gap-2">

                                    <strong id="referencePrice"
                                        class="text-2xl font-bold [direction:ltr] [font-variant-numeric:tabular-nums]">

                                        {{ $price?->update_mode === 'automatic' ? number_format($price->price) : '---' }}

                                    </strong>

                                    <span class="text-xs text-[#858078]">ریال</span>

                                </div>

                                <p id="referencePriceToman" class="mt-2 text-[11px] text-[#858078]"></p>

                            </div>

                            <span id="referenceStatus"
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-[9px] py-[5px] text-[11px] font-bold {{ $price?->update_mode === 'automatic' ? 'bg-green-100 text-green-700' : 'bg-stone-100 text-stone-500' }}">

                                <span
                                    class="size-1.5 rounded-full {{ $price?->update_mode === 'automatic' ? 'bg-green-500' : 'bg-stone-400' }}"></span>

                                {{ $price?->update_mode === 'automatic' ? 'دریافت موفق' : 'هنوز دریافت نشده' }}

                            </span>

                        </div>

                    </div>

                </div>

                {{-- Price Differences --}}

                <div class="mb-4 rounded-[14px] border border-[#EAE7E1] bg-white p-4 sm:p-5">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">

                        <div>

                            <h3 class="text-sm font-bold">

                                اختلاف قیمت خرید و فروش

                            </h3>

                        </div>

                        <div class="flex items-center gap-5">

                            <label
                                class="inline-flex cursor-pointer items-center gap-[7px] text-xs text-[#858078] has-[:checked]:font-bold has-[:checked]:text-[#B88A3B]">

                                <span
                                    class="text-[10px] text-gray-400 {{ $price?->difference_type === 'percent' ? 'hidden' : '' }}"
                                    id="line_price">

                                    قیمت هر خط

                                    <span class="in-fa">{{ number_format($line?->line_value) }}</span>

                                    ریال

                                </span>

                                <input class="size-4 accent-[#B88A3B]" type="radio" name="difference_type" value="line"
                                    @checked(($price?->difference_type ?? 'line') === 'line')>

                                <span>خط</span>

                            </label>

                            <label
                                class="inline-flex cursor-pointer items-center gap-[7px] text-xs text-[#858078] has-[:checked]:font-bold has-[:checked]:text-[#B88A3B]">

                                <input class="size-4 accent-[#B88A3B]" type="radio" name="difference_type" value="percent"
                                    @checked(($price?->difference_type ?? 'line') === 'percent')>

                                <span>درصد</span>

                            </label>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Sell --}}

                        <div class="rounded-xl p-4 bg-[#FAF9F7]">

                            <div class="flex items-center justify-between mb-3">

                                <div>

                                    <h4 class="text-xs font-bold">اختلاف قیمت فروش</h4>

                                    <p class="mt-1 text-[11px] text-[#858078]">

                                        فروش طلا به مشتری

                                    </p>

                                </div>

                                <span class="text-xs font-bold text-[#B88A3B]">

                                    فروش

                                </span>

                            </div>

                            <div class="flex items-center gap-2">

                                <button type="button"
                                    class="price-adjust flex size-9 shrink-0 items-center justify-center rounded-lg border border-[#EAE7E1] bg-white text-xl text-[#B88A3B] transition duration-200 hover:border-[#D6AD60] hover:bg-[#FAF6ED]"
                                    data-target="sellDifference" data-action="decrease">−</button>

                                <div class="flex-1 rounded-lg border bg-white px-2 border-[#EAE7E1]">

                                    <input type="text" id="sellDifference"
                                        class="h-10 w-full min-w-0 border-0 bg-transparent text-center text-sm font-bold text-[#858078] outline-none [direction:ltr]"
                                        value="0" inputmode="decimal" autocomplete="off">

                                </div>

                                <button type="button"
                                    class="price-adjust flex size-9 shrink-0 items-center justify-center rounded-lg border border-[#EAE7E1] bg-white text-xl text-[#B88A3B] transition duration-200 hover:border-[#D6AD60] hover:bg-[#FAF6ED]"
                                    data-target="sellDifference" data-action="increase">+</button>

                            </div>

                            {{-- Sell Calculations --}}

                            <div class="mt-3 space-y-2 border-t border-[#EAE7E1] pt-3">

                                <div class="flex items-center justify-between gap-2">

                                    <span class="text-[11px] text-[#858078]">مبلغ اختلاف:</span>

                                    <span id="sellDifferenceAmount"
                                        class="text-[11px] font-bold text-[#78716C] [direction:ltr]">

                                        ---

                                    </span>

                                </div>

                                <div class="flex items-center justify-between gap-2">

                                    <span class="text-[11px] text-[#858078]">قیمت نهایی فروش:</span>

                                    <span id="sellFinalPrice" class="text-xs font-bold text-[#29251F] [direction:ltr]">

                                        ---

                                    </span>

                                </div>

                            </div>

                        </div>

                        {{-- Buy --}}

                        <div class="rounded-xl p-4 bg-[#FAF9F7]">

                            <div class="flex items-center justify-between mb-3">

                                <div>

                                    <h4 class="text-xs font-bold">اختلاف قیمت خرید</h4>

                                    <p class="mt-1 text-[11px] text-[#858078]">

                                        خرید طلا از مشتری

                                    </p>

                                </div>

                                <span class="text-xs font-bold text-[#B88A3B]">

                                    خرید

                                </span>

                            </div>

                            <div class="flex items-center gap-2">

                                <button type="button"
                                    class="price-adjust flex size-9 shrink-0 items-center justify-center rounded-lg border border-[#EAE7E1] bg-white text-xl text-[#B88A3B] transition duration-200 hover:border-[#D6AD60] hover:bg-[#FAF6ED]"
                                    data-target="buyDifference" data-action="decrease">−</button>

                                <div class="flex-1 rounded-lg border bg-white px-2 border-[#EAE7E1]">

                                    <input type="text" id="buyDifference"
                                        class="h-10 w-full min-w-0 border-0 bg-transparent text-center text-sm font-bold text-[#858078] outline-none [direction:ltr]"
                                        value="0" inputmode="decimal" autocomplete="off">

                                </div>

                                <button type="button"
                                    class="price-adjust flex size-9 shrink-0 items-center justify-center rounded-lg border border-[#EAE7E1] bg-white text-xl text-[#B88A3B] transition duration-200 hover:border-[#D6AD60] hover:bg-[#FAF6ED]"
                                    data-target="buyDifference" data-action="increase">+</button>

                            </div>

                            {{-- Buy Calculations --}}

                            <div class="mt-3 space-y-2 border-t border-[#EAE7E1] pt-3">

                                <div class="flex items-center justify-between gap-2">

                                    <span class="text-[11px] text-[#858078]">مبلغ اختلاف:</span>

                                    <span id="buyDifferenceAmount"
                                        class="text-[11px] font-bold text-[#78716C] [direction:ltr]">

                                        ---

                                    </span>

                                </div>

                                <div class="flex items-center justify-between gap-2">

                                    <span class="text-[11px] text-[#858078]">قیمت نهایی خرید:</span>

                                    <span id="buyFinalPrice" class="text-xs font-bold text-[#29251F] [direction:ltr]">

                                        ---

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="my-5 h-px bg-[#EAE7E1]"></div>

                    <div class="flex flex-col items-center justify-between gap-3">

                        <p id="saveMessage" class="text-xs hidden"></p>

                        <button type="submit" id="savePriceBtn"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-[9px] bg-[#B88A3B] px-5 text-xs font-bold text-white transition duration-200 hover:bg-[#A97B32] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">

                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">

                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />

                                <path d="M17 21v-8H7v8M7 3v5h8" />

                            </svg>

                            ثبت تنظیمات قیمت

                        </button>

                    </div>

                </div>

                {{-- Hidden Backend Fields --}}

                <input type="hidden" name="price" id="price" value="{{ $price?->price ?? '' }}">

                <input type="hidden" name="buy_difference" id="buyDifferenceValue" value="0">

                <input type="hidden" name="sell_difference" id="sellDifferenceValue" value="0">

            </form>

        </div>

    </div>
    {{-- loader --}}
    <div id="loader"
        class="w-full h-full bg-black/50 fixed top-0 right-0 z-999 flex items-center justify-center transition-all duration-300 invisible opacity-0">
        <div class="p-5 bg-white shadow-xl rounded-lg flex flex-col items-center gap-10">
            <span
                class="w-15 md:w-20 h-15 md:h-20 animate-spin rounded-full border-4 border-yellow-100 border-t-yellow-600"></span>
            <p class="text-gray-600 font-bold text-sm md:text-xl">در حال بارگذاری لطفا شکیبا باشید....</p>
        </div>
    </div>
    {{-- loader --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const getElement = id => document.getElementById(id);

            const form = getElement('priceForm');
            const modeInputs = document.querySelectorAll('[name="update_mode"]');
            const differenceInputs = document.querySelectorAll('[name="difference_type"]');

            const manualSection = getElement('manualSection');
            const automaticSection = getElement('automaticSection');

            const manualPrice = getElement('manualPrice');
            const manualPriceToman = getElement('manualPriceToman');

            const referenceSource = getElement('referenceSource');
            const referencePrice = getElement('referencePrice');
            const referencePriceToman = getElement('referencePriceToman');
            const referenceStatus = getElement('referenceStatus');

            const fetchButton = getElement('fetchPriceBtn');
            const fetchButtonText = getElement('fetchButtonText');
            const fetchMessage = getElement('fetchMessage');

            const buyDifference = getElement('buyDifference');
            const sellDifference = getElement('sellDifference');

            const buyDifferenceAmount = getElement('buyDifferenceAmount');
            const sellDifferenceAmount = getElement('sellDifferenceAmount');

            const buyFinalPrice = getElement('buyFinalPrice');
            const sellFinalPrice = getElement('sellFinalPrice');

            const buyDifferenceValue = getElement('buyDifferenceValue');
            const sellDifferenceValue = getElement('sellDifferenceValue');

            const priceHidden = getElement('price');
            const saveMessage = getElement('saveMessage');

            const numberFormatter = new Intl.NumberFormat('en-US');

            let currentMode = @json($price?->update_mode ?? 'manual');
            let differenceType = @json($price?->difference_type ?? 'line');

            const lineValue = Number(@json($line?->line_value ?? 0));

            let manualPriceValue = currentMode === 'manual' ?
                @json((string) ($price?->price ?? '')) :
                '';

            let automaticPriceValue = currentMode === 'automatic' ?
                Number(@json($price?->price ?? 0)) :
                null;

            let buyLineDifference = differenceType === 'line' ?
                Number(@json($price?->buy_difference ?? 0)) :
                0;

            let sellLineDifference = differenceType === 'line' ?
                Number(@json($price?->sell_difference ?? 0)) :
                0;

            let buyPercentDifference = differenceType === 'percent' ?
                Number(@json($price?->buy_difference ?? 0)) :
                0;

            let sellPercentDifference = differenceType === 'percent' ?
                Number(@json($price?->sell_difference ?? 0)) :
                0;

            const fetchedPrices = {};

            const fetchPriceUrl = "{{ route('price.fetchPrice') }}";

            let requestController = null;

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            // مدیریت لودر
            function loader(state) {
                const loaderElement = getElement('loader');

                if (state === 'open') {
                    loaderElement.classList.remove('invisible', 'opacity-0');
                }

                if (state === 'close') {
                    loaderElement.classList.add('invisible', 'opacity-0');
                }
            }

            // تبدیل اعداد فارسی و عربی به انگلیسی
            function toEnglishNumber(value) {
                return String(value)
                    .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                    .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit));
            }

            // تبدیل مقدار به عدد
            function getPriceNumber(value) {
                const cleaned = toEnglishNumber(value)
                    .replace(/,/g, '')
                    .replace(/[^\d]/g, '');

                return Number(cleaned) || 0;
            }

            // فرمت عدد با جداکننده هزارگان
            function formatNumber(value) {
                const number = Number(value);

                if (!Number.isFinite(number)) {
                    return '';
                }

                return numberFormatter.format(number);
            }

            // فرمت ورودی قیمت
            function formatPriceInput(input) {
                const number = getPriceNumber(input.value);

                input.value = number ? formatNumber(number) : '';

                return number;
            }

            // نمایش معادل تومان
            function updateTomanEquivalent(element, rialValue) {
                const rial = Number(rialValue);

                if (!Number.isFinite(rial) || rial <= 0) {
                    element.textContent = '';
                    return;
                }

                element.textContent = `${Math.floor(rial / 10).num2persian()} تومان`;
            }

            // نمایش پیام
            function showMessage(element, message, success = false) {
                element.textContent = message;
                element.classList.remove('hidden');
                element.style.color = success ? '#16A34A' : '#DC2626';
            }

            // مخفی کردن پیام
            function hideMessage(element) {
                element.classList.add('hidden');
            }

            // دریافت قیمت فعال
            function getActivePrice() {
                if (currentMode === 'manual') {
                    return getPriceNumber(manualPriceValue);
                }

                return Number(automaticPriceValue) || 0;
            }

            // دریافت اختلاف خرید
            function getBuyDifference() {
                if (differenceType === 'line') {
                    return buyLineDifference;
                }

                return buyPercentDifference;
            }

            // دریافت اختلاف فروش
            function getSellDifference() {
                if (differenceType === 'line') {
                    return sellLineDifference;
                }

                return sellPercentDifference;
            }

            // تغییر رنگ ورودی بر اساس مقدار
            function updateDifferenceColor(input, value) {
                input.classList.remove(
                    'text-[#26834A]',
                    'text-[#DC5555]',
                    'text-[#78716C]'
                );

                if (value > 0) {
                    input.classList.add('text-[#26834A]');
                } else if (value < 0) {
                    input.classList.add('text-[#DC5555]');
                } else {
                    input.classList.add('text-[#78716C]');
                }
            }

            // تغییر رنگ هر دو ورودی
            function updateDifferenceColors() {
                updateDifferenceColor(buyDifference, getBuyDifference());
                updateDifferenceColor(sellDifference, getSellDifference());
            }

            // محاسبه و نمایش مبلغ اختلاف و قیمت نهایی
            function updateFinalPrices() {
                const basePrice = getActivePrice();

                const buyDifference = getBuyDifference();
                const sellDifference = getSellDifference();

                if (!basePrice || basePrice <= 0) {
                    buyDifferenceAmount.textContent = '---';
                    sellDifferenceAmount.textContent = '---';
                    buyFinalPrice.textContent = '---';
                    sellFinalPrice.textContent = '---';

                    return;
                }

                let buyAmount = 0;
                let sellAmount = 0;

                if (differenceType === 'line') {
                    buyAmount = buyDifference * lineValue;
                    sellAmount = sellDifference * lineValue;
                } else {
                    buyAmount = basePrice * buyDifference / 100;
                    sellAmount = basePrice * sellDifference / 100;
                }

                const finalBuyPrice = basePrice + buyAmount;
                const finalSellPrice = basePrice + sellAmount;

                // نمایش مبلغ اختلاف همراه با علامت مثبت و منفی
                function formatDifferenceAmount(value) {
                    const sign = value > 0 ? '+' : '';

                    return `${sign}${formatNumber(Math.round(value))} ریال`;
                }

                buyDifferenceAmount.textContent = formatDifferenceAmount(buyAmount);
                sellDifferenceAmount.textContent = formatDifferenceAmount(sellAmount);

                buyFinalPrice.textContent = `${formatNumber(Math.round(finalBuyPrice))} ریال`;
                sellFinalPrice.textContent = `${formatNumber(Math.round(finalSellPrice))} ریال`;

                // رنگ مبلغ اختلاف
                updateDifferenceColor(buyDifferenceAmount, buyAmount);
                updateDifferenceColor(sellDifferenceAmount, sellAmount);
            }

            // بروزرسانی ورودی‌ها، مقادیر مخفی و محاسبات
            function updateDifferenceDisplay() {
                const buy = getBuyDifference();
                const sell = getSellDifference();

                buyDifference.value = buy;
                sellDifference.value = sell;

                buyDifferenceValue.value = buy;
                sellDifferenceValue.value = sell;

                updateDifferenceColors();
                updateFinalPrices();
            }

            // دریافت مقدار اختلاف از ورودی
            function updateDifferenceFromInput(input, type) {
                let value = toEnglishNumber(input.value);

                // حذف کاراکترهای غیرمجاز
                value = value.replace(/[^\d.-]/g, '');

                // تشخیص منفی بودن عدد
                const isNegative = value.startsWith('-');

                value = value.replace(/-/g, '');

                // مدیریت اعشار
                const parts = value.split('.');

                value = parts[0];

                if (parts.length > 1) {
                    value += '.' + parts.slice(1).join('');
                }

                if (isNegative) {
                    value = '-' + value;
                }

                // حفظ امکان تایپ علامت منفی و اعشار
                input.value = value;

                let number = 0;

                if (
                    value !== '' &&
                    value !== '-' &&
                    value !== '.' &&
                    value !== '-.'
                ) {
                    number = Number(value);
                }

                if (!Number.isFinite(number)) {
                    number = 0;
                }

                // ذخیره مقدار در متغیر مربوطه
                if (type === 'buy') {
                    if (differenceType === 'line') {
                        buyLineDifference = number;
                    } else {
                        buyPercentDifference = number;
                    }

                    buyDifferenceValue.value = number;
                } else {
                    if (differenceType === 'line') {
                        sellLineDifference = number;
                    } else {
                        sellPercentDifference = number;
                    }

                    sellDifferenceValue.value = number;
                }

                // بروزرسانی رنگ هر دو ورودی و محاسبات
                updateDifferenceColors();
                updateFinalPrices();

                hideMessage(saveMessage);
            }

            // بروزرسانی فیلد مخفی قیمت
            function updateHiddenPrice() {
                priceHidden.value = getActivePrice() || '';
                updateFinalPrices();
            }

            // بروزرسانی وضعیت دریافت قیمت
            function updateReferenceStatus(message, success = false) {
                referenceStatus.className = `inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-[9px] py-[5px] text-[11px] font-bold ${
            success
                ? 'bg-green-100 text-green-700'
                : 'bg-stone-100 text-stone-500'
        }`;

                referenceStatus.innerHTML = `
            <span class="size-1.5 rounded-full ${
                success ? 'bg-green-500' : 'bg-stone-400'
            }"></span>
            ${message}
        `;
            }

            // نمایش قیمت دریافت‌شده
            function displayReferencePrice(value) {
                referencePrice.textContent = value ? formatNumber(value) : '---';
                updateTomanEquivalent(referencePriceToman, value);
            }

            // تغییر روش بروزرسانی قیمت
            function changeMode(mode) {
                currentMode = mode;

                manualSection.classList.toggle('hidden', mode !== 'manual');
                automaticSection.classList.toggle('hidden', mode !== 'automatic');

                updateHiddenPrice();
                hideMessage(saveMessage);
            }

            // انتخاب روش دستی یا اتوماتیک
            modeInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    if (this.checked) {
                        changeMode(this.value);
                    }
                });
            });

            // تغییر قیمت دستی
            manualPrice.addEventListener('input', function() {
                formatPriceInput(this);

                manualPriceValue = this.value;

                updateTomanEquivalent(
                    manualPriceToman,
                    getPriceNumber(this.value)
                );

                updateHiddenPrice();
                hideMessage(saveMessage);
            });

            // تغییر نوع اختلاف قیمت
            differenceInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    if (!this.checked) {
                        return;
                    }

                    differenceType = this.value;

                    getElement('line_price').classList.toggle(
                        'hidden',
                        differenceType === 'percent'
                    );

                    updateDifferenceDisplay();
                    hideMessage(saveMessage);
                });
            });

            // تغییر سایت مرجع
            referenceSource.addEventListener('change', function() {
                const sourceId = this.value;

                hideMessage(fetchMessage);

                // لغو درخواست قبلی
                if (requestController) {
                    requestController.abort();
                    requestController = null;
                }

                automaticPriceValue = null;

                if (!sourceId) {
                    displayReferencePrice(null);
                    updateReferenceStatus('هنوز دریافت نشده');
                    updateHiddenPrice();

                    return;
                }

                if (Object.prototype.hasOwnProperty.call(fetchedPrices, sourceId)) {
                    automaticPriceValue = fetchedPrices[sourceId];

                    displayReferencePrice(automaticPriceValue);
                    updateReferenceStatus('دریافت موفق', true);
                } else {
                    displayReferencePrice(null);
                    updateReferenceStatus('آماده دریافت');
                }

                updateHiddenPrice();
            });

            // دریافت قیمت از سایت مرجع با Ajax
            function fetchReferencePrice() {
                // لغو درخواست قبلی
                if (requestController) {
                    requestController.abort();
                    requestController = null;
                }

                const sourceId = referenceSource.value;

                const selectedOption = referenceSource.options[
                    referenceSource.selectedIndex
                ];

                hideMessage(fetchMessage);

                if (!sourceId) {
                    displayReferencePrice(null);
                    updateReferenceStatus('هنوز دریافت نشده');

                    showMessage(
                        fetchMessage,
                        'ابتدا سایت مرجع را انتخاب کنید.'
                    );

                    loader('close');

                    return;
                }

                fetchButton.disabled = true;
                fetchButtonText.textContent = 'در حال دریافت...';

                updateReferenceStatus('در حال دریافت...');

                const currentRequest = $.ajax({
                    url: fetchPriceUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        source_id: sourceId,
                        source_url: selectedOption.dataset.url || ''
                    },

                    success: function(data) {
                        loader('close');

                        if (data.success === false) {
                            automaticPriceValue = null;

                            displayReferencePrice(null);
                            updateReferenceStatus('دریافت ناموفق');

                            updateHiddenPrice();

                            showMessage(
                                fetchMessage,
                                data.message || 'دریافت قیمت ناموفق بود.'
                            );

                            fetchButtonText.textContent = 'تلاش مجدد';

                            return;
                        }

                        const receivedPrice = getPriceNumber(data);

                        if (receivedPrice <= 0) {
                            automaticPriceValue = null;

                            displayReferencePrice(null);
                            updateReferenceStatus('دریافت ناموفق');

                            updateHiddenPrice();

                            showMessage(
                                fetchMessage,
                                'قیمت معتبری از سایت مرجع دریافت نشد.'
                            );

                            fetchButtonText.textContent = 'تلاش مجدد';

                            return;
                        }

                        automaticPriceValue = receivedPrice;
                        fetchedPrices[sourceId] = receivedPrice;

                        displayReferencePrice(receivedPrice);
                        updateReferenceStatus('دریافت موفق', true);

                        updateHiddenPrice();

                        showMessage(
                            fetchMessage,
                            'قیمت ' + selectedOption.text.trim() + ' با موفقیت دریافت شد.',
                            true
                        );

                        fetchButtonText.textContent = 'دریافت مجدد قیمت';
                    },

                    error: function(xhr, status) {
                        loader('close');

                        if (status === 'abort') {
                            return;
                        }

                        automaticPriceValue = null;

                        displayReferencePrice(null);
                        updateReferenceStatus('دریافت ناموفق');

                        updateHiddenPrice();

                        let errorMessage = 'خطا در دریافت قیمت.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        showMessage(fetchMessage, errorMessage);

                        fetchButtonText.textContent = 'تلاش مجدد';
                    },

                    complete: function() {
                        if (requestController === currentRequest) {
                            fetchButton.disabled = false;
                            requestController = null;
                        }
                    }
                });

                requestController = currentRequest;
            }

            // کلیک روی دکمه دریافت قیمت
            fetchButton.addEventListener('click', function() {
                loader('open');
                fetchReferencePrice();
            });

            // افزایش و کاهش اختلاف قیمت
            document.querySelectorAll('.price-adjust').forEach(function(button) {
                button.addEventListener('click', function() {
                    const target = this.dataset.target;

                    const amount = this.dataset.action === 'increase' ? 1 : -1;

                    if (target === 'buyDifference') {
                        if (differenceType === 'line') {
                            buyLineDifference += amount;
                        } else {
                            buyPercentDifference += amount;
                        }
                    } else if (target === 'sellDifference') {
                        if (differenceType === 'line') {
                            sellLineDifference += amount;
                        } else {
                            sellPercentDifference += amount;
                        }
                    }

                    // استفاده از همان تابع بروزرسانی ورودی‌ها
                    updateDifferenceDisplay();

                    hideMessage(saveMessage);
                });
            });

            // تغییر اختلاف خرید با تایپ مستقیم
            buyDifference.addEventListener('input', function() {
                updateDifferenceFromInput(this, 'buy');
            });

            // تغییر اختلاف فروش با تایپ مستقیم
            sellDifference.addEventListener('input', function() {
                updateDifferenceFromInput(this, 'sell');
            });

            // مرتب‌سازی مقدار ورودی بعد از خروج از آن
            buyDifference.addEventListener('blur', function() {
                updateDifferenceDisplay();
            });

            sellDifference.addEventListener('blur', function() {
                updateDifferenceDisplay();
            });

            // اعتبارسنجی فرم قبل از ثبت
            form.addEventListener('submit', function(event) {
                hideMessage(saveMessage);

                const price = getActivePrice();

                if (!price || price <= 0) {
                    event.preventDefault();

                    showMessage(
                        saveMessage,
                        currentMode === 'manual' ?
                        'لطفاً قیمت مظنه را وارد کنید.' :
                        'ابتدا قیمت را از سایت مرجع دریافت کنید.'
                    );

                    return;
                }

                if (currentMode === 'automatic') {
                    const sourceId = referenceSource.value;

                    if (!sourceId) {
                        event.preventDefault();

                        showMessage(
                            saveMessage,
                            'لطفاً سایت مرجع را انتخاب کنید.'
                        );

                        return;
                    }

                    if (
                        !Object.prototype.hasOwnProperty.call(fetchedPrices, sourceId) ||
                        automaticPriceValue === null
                    ) {
                        event.preventDefault();

                        showMessage(
                            saveMessage,
                            'لطفاً قیمت سایت مرجع انتخاب‌شده را دریافت کنید.'
                        );

                        return;
                    }
                }

                updateHiddenPrice();

                buyDifferenceValue.value = getBuyDifference();
                sellDifferenceValue.value = getSellDifference();
            });

            // مقداردهی اولیه صفحه
            updateTomanEquivalent(
                manualPriceToman,
                getPriceNumber(manualPrice.value)
            );

            displayReferencePrice(automaticPriceValue);

            updateDifferenceDisplay();

            changeMode(currentMode);

            updateHiddenPrice();
        });
    </script>

@endsection

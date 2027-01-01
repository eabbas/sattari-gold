@extends('admin.app.dashboard')

@section('title', 'ستاری گلد | کیف پول')

@section('content')

    @php
        $depositIsActive = (int) data_get($setting, 'depositIsActive', 0) === 1;
        $withdrawIsActive = (int) data_get($setting, 'withdrawIsActive', 0) === 1;
    @endphp

    {{-- پیام‌ها --}}
    @if (session('success'))
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white px-6 py-4 shadow-xl transition-all">
            <span class="flex size-9 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">✓</span>
            <span class="text-sm font-bold text-[#29251F]">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('failure'))
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] flex items-center gap-3 rounded-2xl border border-red-200 bg-white px-6 py-4 shadow-xl transition-all">
            <span class="flex size-9 items-center justify-center rounded-full bg-red-50 text-red-500">!</span>
            <span class="text-sm font-bold text-[#29251F]">{{ session('failure') }}</span>
        </div>
    @endif

    @error('depositFee')
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] rounded-2xl border border-red-200 bg-white px-6 py-4 text-sm text-red-500 shadow-xl">
            {{ $message }}
        </div>
    @enderror

    @error('withdrawFee')
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] rounded-2xl border border-red-200 bg-white px-6 py-4 text-sm text-red-500 shadow-xl">
            {{ $message }}
        </div>
    @enderror

    @error('receipt')
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] rounded-2xl border border-red-200 bg-white px-6 py-4 text-sm text-red-500 shadow-xl">
            {{ $message }}
        </div>
    @enderror

    <div class="w-full max-w-5xl mx-auto space-y-6 pb-8">

        {{-- عنوان صفحه --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="mt-1 text-xl md:text-2xl font-bold text-[#29251F]">
                    کیف پول من
                </h1>
            </div>
        </div>

        {{-- اطلاعات کاربر --}}
        <div class="bg-white border border-[#E7E2D9] rounded-2xl p-4 md:p-5 shadow-sm mb-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="flex items-center gap-3">
                    <div class="size-11 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B88A3B]">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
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
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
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
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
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

        {{-- کارت‌های موجودی --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- موجودی ریالی --}}
            <div class="relative overflow-hidden rounded-2xl border border-[#E7E2D9] bg-white p-5 md:p-6 shadow-sm">
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="size-12 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-[#B88A3B]">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <rect x="2.5" y="5" width="19" height="14" rx="3" />
                                    <path d="M2.5 10h19M16 15h2" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#29251F]">موجودی ریالی</h3>
                                <p class="text-xs text-[#78716C] mt-1">دارایی نقدی شما</p>
                            </div>
                        </div>

                        <span class="rounded-lg bg-[#D6AD60]/15 px-3 py-1.5 text-[10px] font-bold text-[#D6AD60]">
                            ریال
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-xs text-[#78716C]">موجودی کل کیف پول</p>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-2xl md:text-3xl font-bold text-[#29251F] in-fa">
                                {{ number_format($user->wallet['asset'] ?? 0) }}
                            </span>
                            <span class="text-xs text-[#78716C]">ریال</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#E7E2D9] flex items-center justify-between">
                        <span class="text-xs text-[#78716C]">موجودی قابل برداشت</span>
                        <div class="flex items-baseline gap-1">
                            <span id="withdrawableBalance" data-balance="{{ $user->wallet['asset'] ?? 0 }}"
                                class="text-sm font-bold text-[#29251F] in-fa">
                                {{ number_format($user->wallet['asset'] ?? 0) }}
                            </span>
                            <span class="text-[10px] text-[#78716C]">ریال</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- موجودی طلا --}}
            <div class="relative overflow-hidden rounded-2xl border border-[#E7E2D9] bg-[#29251F] p-5 md:p-6 shadow-sm">
                <div class="absolute -left-10 -top-10 size-40 rounded-full border border-[#D6AD60]/20"></div>
                <div class="absolute -left-4 -top-4 size-28 rounded-full border border-[#D6AD60]/10"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="size-12 rounded-xl bg-[#D6AD60]/15 flex items-center justify-center">
                                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="#D6AD60" stroke-width="1.5">
                                    <path d="M3 17 8 7h8l5 10H3Z" />
                                    <path d="m8 7 4 10 4-10M3 17h18" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">موجودی طلا</h3>
                                <p class="text-xs text-[#D6AD60] mt-1">سرمایه طلایی شما</p>
                            </div>
                        </div>

                        <span class="rounded-lg bg-[#D6AD60]/15 px-3 py-1.5 text-[10px] font-bold text-[#D6AD60]">
                            GOLD
                        </span>
                    </div>

                    <div class="mt-7">
                        <p class="text-xs text-white/60">وزن طلای موجود در کیف پول</p>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-2xl md:text-3xl font-bold text-[#D6AD60] in-fa">
                                {{ $user->wallet->goldWeight ?? 0 }}
                            </span>
                            <span class="text-xs text-white/60">گرم</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-white/60">موجودی قابل برداشت</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-sm font-bold text-white in-fa">
                                {{ $user->wallet->goldWeight ?? 0 }}
                            </span>
                            <span class="text-[10px] text-white/60">گرم</span>
                        </div>
                    </div>

                    <div class="mt-4 rounded-xl bg-white/5 px-4 py-3 flex flex-col gap-5">
                        <div class="flex justify-between">
                            <span class="text-xs text-white/70">ارزش تقریبی دارایی</span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-bold text-[#D6AD60] in-fa">
                                    {{ number_format($goldValue) }}
                                </span>
                                <span class="text-[10px] text-white/60">ریال</span>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-xs text-white/70">معادل</span>
                            <div class="flex items-baseline gap-1">
                                <span id="gold_value_toman" data-gold-value-toman="{{ $goldValue }}"
                                    class="text-sm font-bold text-[#D6AD60] in-fa"></span>
                                <span class="text-[10px] text-white/60">تومان</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- محدودیت‌های واریز و برداشت --}}
        <div class="rounded-2xl border border-[#E7E2D9] bg-white p-4 sm:p-5">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#29251F]">محدودیت‌های واریز و برداشت</h3>
                <p class="mt-1 text-[11px] text-[#78716C]">حداقل و حداکثر مبالغ مجاز برای تراکنش‌ها</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                {{-- محدودیت‌های واریز --}}
                <div class="rounded-xl bg-[#F8F5EF] p-4">
                    <h4 class="mb-3 text-xs font-bold text-[#B88A3B]">واریز وجه</h4>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-[#78716C]">حداقل مبلغ</span>

                            @if (data_get($setting, 'minDepositAmount'))
                                <div class="flex flex-col items-end">
                                    <span class="text-xs font-bold text-[#29251F] in-fa">
                                        {{ number_format(data_get($setting, 'minDepositAmount')) }} ریال
                                    </span>
                                    <span class="deposit-min-toman mt-1 text-[10px] text-[#B88A3B] in-fa"></span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-emerald-600">بدون محدودیت</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-[#78716C]">حداکثر مبلغ</span>

                            @if (data_get($setting, 'maxDepositAmount'))
                                <div class="flex flex-col items-end">
                                    <span class="text-xs font-bold text-[#29251F] in-fa">
                                        {{ number_format(data_get($setting, 'maxDepositAmount')) }} ریال
                                    </span>
                                    <span class="deposit-max-toman mt-1 text-[10px] text-[#B88A3B] in-fa"></span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-emerald-600">بدون محدودیت</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- محدودیت‌های برداشت --}}
                <div class="rounded-xl bg-[#F8F5EF] p-4">
                    <h4 class="mb-3 text-xs font-bold text-[#B88A3B]">برداشت وجه</h4>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-[#78716C]">حداقل مبلغ</span>

                            @if (data_get($setting, 'minWithdrawAmount'))
                                <div class="flex flex-col items-end">
                                    <span class="text-xs font-bold text-[#29251F] in-fa">
                                        {{ number_format(data_get($setting, 'minWithdrawAmount')) }} ریال
                                    </span>
                                    <span class="withdraw-min-toman mt-1 text-[10px] text-[#B88A3B] in-fa"></span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-emerald-600">بدون محدودیت</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-[#78716C]">حداکثر مبلغ</span>

                            @if (data_get($setting, 'maxWithdrawAmount'))
                                <div class="flex flex-col items-end">
                                    <span class="text-xs font-bold text-[#29251F] in-fa">
                                        {{ number_format(data_get($setting, 'maxWithdrawAmount')) }} ریال
                                    </span>
                                    <span class="withdraw-max-toman mt-1 text-[10px] text-[#B88A3B] in-fa"></span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-emerald-600">بدون محدودیت</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- فرم تراکنش --}}
        <div class="bg-white border border-[#E7E2D9] rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 md:p-6 border-b border-[#E7E2D9]">
                <h2 class="text-base font-bold text-[#29251F]">
                    مدیریت تراکنش‌ها
                </h2>
            </div>

            <form id="walletTransactionForm" action="{{ route('wallet.transactionRequest') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="userId" value="{{ $user->id }}">

                <div class="grid grid-cols-6 gap-5 p-5 md:p-6">

                    {{-- انتخاب نوع تراکنش --}}
                    <div class="col-span-6 grid grid-cols-2 gap-3">

                        {{-- واریز --}}
                        <div class="relative">
                            <input class="peer hidden" type="radio" name="transactionType" value="deposit"
                                id="deposit" onclick="transactionMethod('deposit', this)" @disabled(!$depositIsActive)>

                            <label for="deposit"
                                class="flex items-center gap-3 rounded-xl border border-[#E7E2D9] bg-white p-4 transition-all
                                peer-enabled:cursor-pointer peer-enabled:hover:border-[#D6AD60]
                                peer-checked:border-[#B88A3B] peer-checked:bg-[#F8F5EF]
                                peer-disabled:cursor-not-allowed peer-disabled:bg-gray-50 peer-disabled:opacity-50">
                                <span
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-[#29251F]">واریز وجه</span>
                                    <span class="block mt-1 text-[10px] text-[#78716C]">افزایش موجودی کیف پول</span>
                                </span>
                            </label>

                            @unless ($depositIsActive)
                                <span class="mt-2 block text-[10px] text-red-500">
                                    در حال حاضر امکان واریز فعال نیست.
                                </span>
                            @endunless
                        </div>

                        {{-- برداشت --}}
                        <div class="relative">
                            <input class="peer hidden" type="radio" name="transactionType" value="withdraw"
                                id="withdraw" onclick="transactionMethod('withdraw', this)" @disabled(!$withdrawIsActive)>

                            <label for="withdraw"
                                class="flex items-center gap-3 rounded-xl border border-[#E7E2D9] bg-white p-4 transition-all
                                peer-enabled:cursor-pointer peer-enabled:hover:border-[#D6AD60]
                                peer-checked:border-[#B88A3B] peer-checked:bg-[#F8F5EF]
                                peer-disabled:cursor-not-allowed peer-disabled:bg-gray-50 peer-disabled:opacity-50">
                                <span
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-500">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M5 12h14" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-[#29251F]">برداشت وجه</span>
                                    <span class="block mt-1 text-[10px] text-[#78716C]">انتقال موجودی به حساب شما</span>
                                </span>
                            </label>

                            @unless ($withdrawIsActive)
                                <span class="mt-2 block text-[10px] text-red-500">
                                    در حال حاضر امکان برداشت فعال نیست.
                                </span>
                            @endunless
                        </div>

                    </div>

                    @error('transactionType')
                        <span class="col-span-6 text-xs text-red-500">{{ $message }}</span>
                    @enderror

                    {{-- محتوای داینامیک تراکنش --}}
                    <div id="transactionMethod" class="col-span-6 grid grid-cols-6 gap-4"></div>

                    {{-- دکمه‌ها --}}
                    @if (Auth::user()->isActive)
                        <button type="submit" onclick="submitBtn(event)"
                            class="col-span-6 rounded-xl bg-[#B88A3B] py-3.5 text-sm font-bold text-white shadow-sm shadow-[#B88A3B]/20 transition-all hover:bg-[#A47A32] hover:shadow-md">
                            ثبت درخواست
                        </button>
                    @else
                        <div class="col-span-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">!</span>
                            <div>
                                <p class="text-sm font-bold text-amber-800">حساب کاربری غیرفعال است</p>
                                <p class="mt-1 text-xs leading-6 text-amber-700">
                                    پس از فعال‌سازی حساب کاربری شما توسط مدیریت، امکان انجام عملیات واریز و برداشت فراهم
                                    خواهد شد.
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            </form>
        </div>

        {{-- راهنمای کوتاه --}}
        <div class="flex items-start gap-3 rounded-2xl border border-[#E7E2D9] bg-[#F8F5EF] p-4">
            <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#B88A3B]">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 11v5M12 8h.01" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-[#29251F]">نکته مهم</p>
                <p class="mt-1 text-xs leading-6 text-[#78716C]">
                    قبل از ثبت درخواست واریز یا برداشت، اطلاعات واردشده را بررسی کنید. درخواست‌های مالی پس از بررسی توسط
                    مدیریت پردازش می‌شوند.
                </p>
            </div>
        </div>

    </div>

    <script>
        // معادل تومانی ارزش موجودی طلا
        document.addEventListener('DOMContentLoaded', function() {
            const gold_value_toman = document.getElementById('gold_value_toman')
            let = digitToman = Math.floor(Number(gold_value_toman.dataset.goldValueToman) / 10).toLocaleString();
            gold_value_toman.innerText = digitToman
        })

        // دریافت تنظیمات به‌صورت امن
        const setting = @json($setting);

        const isDepositActive = !!setting && Number(setting.depositIsActive) === 1;
        const isWithdrawActive = !!setting && Number(setting.withdrawIsActive) === 1;

        // وضعیت اعتبار مبالغ
        let minDeposit = false;
        let maxDeposit = false;
        let minWithdraw = false;
        let maxWithdraw = false;

        const transactionMethodElement = document.getElementById('transactionMethod');

        // فیلد مخفی معادل مبلغ به تومان
        const textFeeInput = document.createElement('input');
        textFeeInput.type = 'hidden';
        textFeeInput.name = 'textFee';

        // تبدیل اعداد فارسی و عربی به انگلیسی و دریافت مقدار عددی
        function getNumericValue(value) {
            return Number(
                String(value)
                .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
                .replace(/[^\d]/g, '')
            ) || 0;
        }

        // فرمت سه‌رقمی مبلغ
        function formatNumberInput(input) {
            const value = String(input.value)
                .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
                .replace(/[^\d]/g, '');

            input.value = value ? Number(value).toLocaleString('en-US') : '';
        }

        // بررسی مبلغ و نمایش معادل تومان
        function checkFee(state, el) {
            const feeInput = el.querySelector('input');
            const helper = el.querySelector('div');

            if (!feeInput || !helper) return;

            const equivalent = helper.children[0];
            const message = helper.children[1];

            equivalent.innerText = '';
            message.innerText = '';

            const inputValue = getNumericValue(feeInput.value);

            // بازنشانی وضعیت اعتبار مبلغ
            if (state === 'deposit') {
                minDeposit = false;
                maxDeposit = false;
            } else {
                minWithdraw = false;
                maxWithdraw = false;
            }

            if (!inputValue || !setting) {
                textFeeInput.value = '';
                return;
            }

            const minValue = state === 'deposit' ?
                setting.minDepositAmount :
                setting.minWithdrawAmount;

            const maxValue = state === 'deposit' ?
                setting.maxDepositAmount :
                setting.maxWithdrawAmount;

            // بررسی وجود محدودیت‌ها
            const hasMinLimit = minValue !== null && minValue !== undefined && minValue !== '' && Number(minValue) > 0;
            const hasMaxLimit = maxValue !== null && maxValue !== undefined && maxValue !== '' && Number(maxValue) > 0;

            const minAmount = hasMinLimit ? Number(minValue) : null;
            const maxAmount = hasMaxLimit ? Number(maxValue) : null;

            const minValid = !hasMinLimit || inputValue >= minAmount;
            const maxValid = !hasMaxLimit || inputValue <= maxAmount;

            if (state === 'deposit') {
                minDeposit = minValid;
                maxDeposit = maxValid;
            } else {
                minWithdraw = minValid;
                maxWithdraw = maxValid;
            }

            if (!minValid) {
                message.innerText =
                    `حداقل مبلغ قابل ${state === 'deposit' ? 'واریز' : 'برداشت'} ${Math.floor(minAmount / 10).num2persian()} تومان است.`;
            } else if (!maxValid) {
                message.innerText =
                    `حداکثر مبلغ قابل ${state === 'deposit' ? 'واریز' : 'برداشت'} ${Math.floor(maxAmount / 10).num2persian()} تومان است.`;
            }

            const tomanPrice = Math.floor(inputValue / 10);

            equivalent.innerText = 'معادل ' + tomanPrice.num2persian() + ' تومان';
            textFeeInput.value = tomanPrice.num2persian();
        }

        // انتخاب نوع تراکنش
        function transactionMethod(state, el) {
            transactionMethodElement.innerHTML = '';

            // پاک کردن پیام‌های قبلی
            document.querySelectorAll('#deposit, #withdraw').forEach(radio => {
                const message = radio.parentElement.querySelector('label').nextElementSibling;

                if (message) {
                    message.innerText = '';
                }
            });

            // بررسی فعال بودن عملیات
            if (!setting) {
                el.checked = false;
                return;
            }

            if (state === 'deposit' && !isDepositActive) {
                el.checked = false;
                return;
            }

            if (state === 'withdraw' && !isWithdrawActive) {
                el.checked = false;
                return;
            }

            // بازنشانی اعتبارسنجی مبالغ
            minDeposit = false;
            maxDeposit = false;
            minWithdraw = false;
            maxWithdraw = false;
            textFeeInput.value = '';

            if (state === 'deposit') {

                transactionMethodElement.innerHTML = `
                    <div class="col-span-6 rounded-2xl border border-[#E7E2D9] bg-[#F8F5EF] p-4 md:p-5 space-y-5">

                        <div class="flex items-center gap-3">
                            <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 16V4m-5 5 5-5 5 5"/>
                                    <path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#29251F]">افزایش موجودی کیف پول</h3>
                                <p class="mt-1 text-xs text-[#78716C]">مبلغ موردنظر خود را وارد و فیش واریزی را بارگذاری کنید.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- حساب‌های بانکی مقصد --}}
                            <div class="col-span-6 rounded-2xl border border-[#E7E2D9] bg-white p-4 md:p-5 space-y-4">

                                <div class="flex items-center gap-3">
                                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#F8F5EF] text-[#B88A3B]">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                            <rect x="3" y="9" width="18" height="11" rx="2"/>
                                            <path d="M3 13h18M7 17h2M12 17h2"/>
                                            <path d="m12 3 9 4H3l9-4Z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-[#29251F]">حساب‌های بانکی مقصد</h3>
                                        <p class="mt-1 text-xs text-[#78716C]">یکی از حساب‌های زیر را برای واریز انتخاب کنید.</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-3">

                                    @forelse ($creditCard as $card)
                                        <label class="relative block cursor-pointer">
                                            <input
                                                type="radio"
                                                name="creditCardId"
                                                value="{{ $card->id }}"
                                                class="peer sr-only"
                                                @if ($loop->first) checked @endif
                                                required
                                            >

                                            <div class="rounded-xl border border-[#E7E2D9] bg-[#FDFCFA] p-4 transition-all peer-checked:border-[#B88A3B] peer-checked:bg-[#F8F5EF] hover:border-[#D6AD60]">
                                                <div class="flex items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="size-4 rounded-full border border-[#B8B0A4] flex items-center justify-center">
                                                            <span class="size-2 rounded-full bg-[#B88A3B] opacity-0 peer-checked:opacity-100"></span>
                                                        </span>

                                                        <span class="text-sm font-bold text-[#29251F]">
                                                            {{ $card->name }}
                                                        </span>
                                                    </div>

                                                    @if ($card->default)
                                                        <span class="rounded-lg bg-[#D6AD60]/15 px-2.5 py-1 text-[10px] font-bold text-[#B88A3B]">
                                                            حساب پیش‌فرض
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="mt-4 space-y-3">
                                                    <div>
                                                        <p class="text-[10px] text-[#78716C]">شماره کارت</p>
                                                        <p dir="ltr" class="mt-1 text-sm font-bold tracking-wider text-[#29251F] text-right in-fa">
                                                            {{ $card->card_number }}
                                                        </p>
                                                    </div>

                                                    <div class="border-t border-[#E7E2D9] pt-3">
                                                        <p class="text-[10px] text-[#78716C]">شماره حساب</p>
                                                        <p dir="ltr" class="mt-1 text-sm font-bold tracking-wider text-[#29251F] text-right in-fa">
                                                            {{ $card->account_number }}
                                                        </p>
                                                    </div>

                                                    <div class="border-t border-[#E7E2D9] pt-3">
                                                        <p class="text-[10px] text-[#78716C]">شماره شبا</p>
                                                        <p dir="ltr" class="mt-1 break-all text-sm font-bold tracking-wider text-[#29251F] text-right in-fa">
                                                            {{ $card->shaba_number }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @empty
                                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-center">
                                            <p class="text-xs font-bold text-amber-700">
                                                در حال حاضر حساب بانکی فعالی برای واریز ثبت نشده است.
                                            </p>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                            <div class="col-span-6 w-full grid grid-cols-1 lg:grid-cols-2 gap-4">
                                {{-- مبلغ واریزی --}}
                                <label class="relative block text-sm font-bold text-[#29251F]" for="depositFee">
                                    مبلغ واریزی
                                    <span class="text-red-500 text-xs">(اجباری)</span>

                                    <input
                                        class="mt-2 w-full rounded-xl border border-[#E7E2D9] bg-white py-3.5 pr-4 pl-14 text-sm text-[#29251F] outline-none transition-all placeholder:text-[#A8A29E] focus:border-[#B88A3B] focus:ring-4 focus:ring-[#D6AD60]/10 in-fa"
                                        type="text"
                                        inputmode="numeric"
                                        name="depositFee"
                                        id="depositFee"
                                        placeholder="مبلغ را به ریال وارد کنید"
                                        autocomplete="off"
                                        required
                                    >

                                    <span class="absolute left-4 top-[43px] text-xs font-normal text-[#78716C]">ریال</span>

                                    <div class="my-2 flex flex-col gap-1">
                                        <span class="text-xs font-bold text-[#B88A3B]"></span>
                                        <span class="text-xs text-red-500"></span>
                                    </div>
                                </label>

                                {{-- تصویر فیش --}}
                                <label class="block text-sm font-bold text-[#29251F]" for="receipt">
                                    تصویر فیش واریزی
                                    <span class="text-red-500 text-xs">(اجباری)</span>

                                    <div class="mt-2 flex min-h-[112px] cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D6AD60]/50 bg-white px-4 py-4 text-center transition-all hover:border-[#B88A3B] hover:bg-[#FFFCF7]">
                                        <svg class="size-7 text-[#B88A3B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                            <path d="M12 16V4m-5 5 5-5 5 5"/>
                                            <path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
                                        </svg>
                                        <span class="mt-2 text-xs font-bold text-[#29251F]">انتخاب تصویر فیش</span>
                                        <span class="mt-1 text-[10px] text-[#78716C]">برای بارگذاری کلیک کنید</span>
                                    </div>

                                    <input
                                        class="w-full mt-2 text-xs text-[#78716C] file:ml-3 file:rounded-lg file:border-0 file:bg-[#F8F5EF] file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#B88A3B] hover:file:bg-[#E7E2D9]"
                                        type="file"
                                        name="receipt"
                                        id="receipt"
                                        accept="image/*"
                                        required
                                    >
                                </label>
                            </div>
                        </div>

                        {{-- توضیحات --}}
                        <label class="block text-sm font-bold text-[#29251F]" for="description">
                            توضیحات
                            <span class="text-xs font-normal text-[#78716C]">(اختیاری)</span>

                            <textarea
                                class="mt-2 min-h-28 w-full resize-y rounded-xl border border-[#E7E2D9] bg-white p-4 text-sm text-[#29251F] outline-none transition-all placeholder:text-[#A8A29E] focus:border-[#B88A3B] focus:ring-4 focus:ring-[#D6AD60]/10"
                                name="description"
                                id="description"
                                placeholder="در صورت نیاز توضیحات خود را وارد کنید..."
                            ></textarea>
                        </label>

                    </div>
                `;

            }

            if (state === 'withdraw') {

                transactionMethodElement.innerHTML = `
                    <div class="col-span-6 rounded-2xl border border-[#E7E2D9] bg-[#F8F5EF] p-4 md:p-5 space-y-5">

                        <div class="flex items-center gap-3">
                            <div class="flex size-11 items-center justify-center rounded-xl bg-[#D6AD60]/15 text-[#B88A3B]">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 8v12m-5-5 5 5 5-5"/>
                                    <path d="M4 8V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#29251F]">برداشت از کیف پول</h3>
                                <p class="mt-1 text-xs text-[#78716C]">میزان موجودی موردنظر برای برداشت را انتخاب کنید.</p>
                            </div>
                        </div>

                        {{-- انتخاب درصد برداشت --}}
                        <div id="percents" class="rounded-xl border border-[#E7E2D9] bg-white p-4">

                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="text-sm font-bold text-[#29251F]">میزان برداشت</span>
                                <span class="text-[10px] text-[#78716C] in-fa">موجودی شما {{ number_format($user->wallet['asset'] ?? 0) }} ریال</span>
                            </div>

                            <div class="grid grid-cols-5 gap-2">

                                <div>
                                    <input class="peer hidden" type="radio" name="withdrawPercent" id="withdrawPercent10" value="10">
                                    <label for="withdrawPercent10" class="flex cursor-pointer items-center justify-center rounded-lg border border-[#E7E2D9] bg-[#F8F5EF] py-3 text-xs font-bold text-[#78716C] transition-all hover:border-[#D6AD60] peer-checked:border-[#B88A3B] peer-checked:bg-[#B88A3B] peer-checked:text-white in-fa">
                                        ۱۰٪
                                    </label>
                                </div>

                                <div>
                                    <input class="peer hidden" type="radio" name="withdrawPercent" id="withdrawPercent25" value="25">
                                    <label for="withdrawPercent25" class="flex cursor-pointer items-center justify-center rounded-lg border border-[#E7E2D9] bg-[#F8F5EF] py-3 text-xs font-bold text-[#78716C] transition-all hover:border-[#D6AD60] peer-checked:border-[#B88A3B] peer-checked:bg-[#B88A3B] peer-checked:text-white in-fa">
                                        ۲۵٪
                                    </label>
                                </div>

                                <div>
                                    <input class="peer hidden" type="radio" name="withdrawPercent" id="withdrawPercent50" value="50">
                                    <label for="withdrawPercent50" class="flex cursor-pointer items-center justify-center rounded-lg border border-[#E7E2D9] bg-[#F8F5EF] py-3 text-xs font-bold text-[#78716C] transition-all hover:border-[#D6AD60] peer-checked:border-[#B88A3B] peer-checked:bg-[#B88A3B] peer-checked:text-white in-fa">
                                        ۵۰٪
                                    </label>
                                </div>

                                <div>
                                    <input class="peer hidden" type="radio" name="withdrawPercent" id="withdrawPercent75" value="75">
                                    <label for="withdrawPercent75" class="flex cursor-pointer items-center justify-center rounded-lg border border-[#E7E2D9] bg-[#F8F5EF] py-3 text-xs font-bold text-[#78716C] transition-all hover:border-[#D6AD60] peer-checked:border-[#B88A3B] peer-checked:bg-[#B88A3B] peer-checked:text-white in-fa">
                                        ۷۵٪
                                    </label>
                                </div>

                                <div>
                                    <input class="peer hidden" type="radio" name="withdrawPercent" id="withdrawPercent100" value="100">
                                    <label for="withdrawPercent100" class="flex cursor-pointer items-center justify-center rounded-lg border border-[#E7E2D9] bg-[#F8F5EF] py-3 text-xs font-bold text-[#78716C] transition-all hover:border-[#D6AD60] peer-checked:border-[#B88A3B] peer-checked:bg-[#B88A3B] peer-checked:text-white in-fa">
                                        ۱۰۰٪
                                    </label>
                                </div>

                            </div>
                        </div>

                        {{-- مبلغ برداشت --}}
                        <label class="relative block text-sm font-bold text-[#29251F]" for="withdrawFee">
                            مبلغ برداشت
                            <span class="text-red-500 text-xs">(اجباری)</span>

                            <input
                                class="mt-2 w-full rounded-xl border border-[#E7E2D9] bg-white py-3.5 pr-4 pl-14 text-sm text-[#29251F] outline-none transition-all placeholder:text-[#A8A29E] focus:border-[#B88A3B] focus:ring-4 focus:ring-[#D6AD60]/10 in-fa"
                                type="text"
                                inputmode="numeric"
                                name="withdrawFee"
                                id="withdrawFee"
                                placeholder="مبلغ را به ریال وارد کنید"
                                autocomplete="off"
                                required
                            >

                            <span class="absolute left-4 top-[43px] text-xs font-normal text-[#78716C]">ریال</span>

                            <div class="my-2 flex flex-col gap-1">
                                <span class="text-xs font-bold text-[#B88A3B]"></span>
                                <span class="text-xs text-red-500"></span>
                            </div>
                        </label>

                        {{-- توضیحات --}}
                        <label class="block text-sm font-bold text-[#29251F]" for="description">
                            توضیحات
                            <span class="text-xs font-normal text-[#78716C]">(اختیاری)</span>

                            <textarea
                                class="mt-2 min-h-28 w-full resize-y rounded-xl border border-[#E7E2D9] bg-white p-4 text-sm text-[#29251F] outline-none transition-all placeholder:text-[#A8A29E] focus:border-[#B88A3B] focus:ring-4 focus:ring-[#D6AD60]/10"
                                name="description"
                                id="description"
                                placeholder="در صورت نیاز توضیحات خود را وارد کنید..."
                            ></textarea>
                        </label>

                    </div>
                `;

                percents();
            }
        }

        // انتخاب درصد برداشت
        function percents() {
            const withdrawPercents = document.querySelectorAll('input[name="withdrawPercent"]');
            const withdrawableBalance = Number(
                document.getElementById('withdrawableBalance').dataset.balance
            );
            const feeInput = document.getElementById('withdrawFee');

            withdrawPercents.forEach(percent => {
                percent.addEventListener('change', function() {
                    const result = (Number(percent.value) / 100) * withdrawableBalance;

                    feeInput.value = Math.round(result);

                    formatNumberInput(feeInput);
                    checkFee('withdraw', feeInput.parentElement);
                });
            });
        }

        // مدیریت ورود مبلغ
        transactionMethodElement.addEventListener('input', function(event) {
            if (event.target.id === 'depositFee' || event.target.id === 'withdrawFee') {
                formatNumberInput(event.target);

                const state = event.target.id === 'depositFee' ? 'deposit' : 'withdraw';

                checkFee(state, event.target.parentElement);

                // با تغییر دستی مبلغ برداشت، درصد انتخاب‌شده پاک می‌شود
                if (state === 'withdraw') {
                    document.querySelectorAll('input[name="withdrawPercent"]').forEach(percent => {
                        percent.checked = false;
                    });
                }
            }
        });

        // ثبت درخواست
        function submitBtn(e) {
            e.preventDefault();

            const form = document.getElementById('walletTransactionForm');
            const selectedType = form.querySelector('input[name="transactionType"]:checked');

            if (!selectedType || !setting) {
                return;
            }

            const state = selectedType.value;

            // بررسی فعال بودن نوع تراکنش
            if (state === 'deposit' && !isDepositActive) {
                return;
            }

            if (state === 'withdraw' && !isWithdrawActive) {
                return;
            }

            // دریافت فیلد مبلغ
            const feeInput = document.getElementById(
                state === 'deposit' ? 'depositFee' : 'withdrawFee'
            );

            if (!feeInput || !getNumericValue(feeInput.value)) {
                feeInput?.focus();
                return;
            }

            // بررسی مجدد مبلغ پیش از ارسال
            checkFee(state, feeInput.parentElement);

            const isValid = state === 'deposit' ?
                minDeposit && maxDeposit :
                minWithdraw && maxWithdraw;

            if (!isValid) {
                feeInput.focus();
                return;
            }

            // بررسی فیلدهای اجباری فرم
            if (!form.reportValidity()) {
                return;
            }

            // حذف جداکننده هزارگان از مبلغ اصلی
            feeInput.value = getNumericValue(feeInput.value);

            // اضافه کردن فیلد مخفی معادل تومان
            if (!form.querySelector('input[name="textFee"]')) {
                form.appendChild(textFeeInput);
            }

            form.submit();
        }

        // نمایش معادل تومانی محدودیت‌ها
        const limits = [{
                selector: '.deposit-min-toman',
                amount: @json(data_get($setting, 'minDepositAmount', 0))
            },
            {
                selector: '.deposit-max-toman',
                amount: @json(data_get($setting, 'maxDepositAmount', 0))
            },
            {
                selector: '.withdraw-min-toman',
                amount: @json(data_get($setting, 'minWithdrawAmount', 0))
            },
            {
                selector: '.withdraw-max-toman',
                amount: @json(data_get($setting, 'maxWithdrawAmount', 0))
            }
        ];

        limits.forEach(item => {
            const element = document.querySelector(item.selector);

            if (!element) return;

            const toman = Math.floor(Number(item.amount) / 10);

            if (toman > 0) {
                element.innerText = `معادل ${toman.num2persian()} تومان`;
            }
        });
    </script>

@endsection

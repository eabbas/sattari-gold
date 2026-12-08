@extends('admin.app.dashboard')

@section('title', 'ستاری گلد | تنظیمات واریز و برداشت ها')

@section('content')

    {{-- پیام موفقیت --}}
    @if (session('success'))
        <div
            class="modal fixed top-6 right-4 sm:right-6 z-[9999999999] flex items-center gap-3 rounded-xl border border-emerald-200 bg-white px-5 py-4 shadow-lg transition-all duration-300">

            <span class="flex size-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </span>

            <span class="text-sm font-medium text-[#29251F] in-fa">
                {{ session('success') }}
            </span>
        </div>
    @endif

    @php
        $depositIsActive = (int) old('depositIsActive', $setting['depositIsActive'] ?? 0) === 1;
        $withdrawIsActive = (int) old('withdrawIsActive', $setting['withdrawIsActive'] ?? 0) === 1;
    @endphp

    <div class="w-full max-w-5xl mx-auto px-3 sm:px-5 py-4">

        <form action="{{ route('transactionSetting.updateOrCreate') }}" method="post"
            class="flex flex-col gap-6 rounded-2xl border border-[#E7E2D9] bg-[#F8F5EF] p-4 sm:p-6 shadow-sm">

            @csrf

            {{-- عنوان فرم --}}
            <div class="flex items-center gap-3 border-b border-[#E7E2D9] pb-5">

                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#D6AD60]/15 text-[#B88A3B]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-current">
                        <path
                            d="M256 0c17 0 33.6 1.7 49.8 4.8c7.9 1.5 21.8 6.1 29.4 20.1c2 3.7 3.6 7.6 4.6 11.8l9.3 38.5C350.5 81 360.3 86.7 366 85l38-11.2c4-1.2 8.1-1.8 12.2-1.9c16.1-.5 27 9.4 32.3 15.4c22.1 25.1 39.1 54.6 49.9 86.3c2.6 7.6 5.6 21.8-2.7 35.4c-2.2 3.6-4.9 7-8 10L459 246.3c-4.2 4-4.2 15.5 0 19.5l28.7 27.3c3.1 3 5.8 6.4 8 10c8.2 13.6 5.2 27.8 2.7 35.4c-10.8 31.7-27.8 61.1-49.9 86.3c-5.3 6-16.3 15.9-32.3 15.4c-4.1-.1-8.2-.8-12.2-1.9L366 427c-5.7-1.7-15.5 4-16.9 9.8l-9.3 38.5c-1 4.2-2.6 8.2-4.6 11.8c-7.7 14-21.6 18.5-29.4 20.1C289.6 510.3 273 512 256 512s-33.6-1.7-49.8-4.8c-7.9-1.5-21.8-6.1-29.4-20.1c-2-3.7-3.6-7.6-4.6-11.8l-9.3-38.5c-1.4-5.8-11.2-11.5-16.9-9.8l-38 11.2c-4 1.2-8.1 1.8-12.2 1.9c-16.1 .5-27-9.4-32.3-15.4c-22-25.1-39.1-54.6-49.9-86.3c-2.6-7.6-5.6-21.8 2.7-35.4c2.2-3.6 4.9-7 8-10L53 265.7c4.2-4 4.2-15.5 0-19.5L24.2 218.9c-3.1-3-5.8-6.4-8-10C8 195.3 11 181.1 13.6 173.6c10.8-31.7 27.8-61.1 49.9-86.3c5.3-6 16.3-15.9 32.3-15.4c4.1 .1 8.2 .8 12.2 1.9L146 85c5.7 1.7 15.5-4 16.9-9.8l9.3-38.5c1-4.2 2.6-8.2 4.6-11.8c7.7-14 21.6-18.5 29.4-20.1C222.4 1.7 239 0 256 0zM218.1 51.4l-8.5 35.1c-7.8 32.3-45.3 53.9-77.2 44.6L97.9 120.9c-16.5 19.3-29.5 41.7-38 65.7l26.2 24.9c24 22.8 24 66.2 0 89L59.9 325.4c8.5 24 21.5 46.4 38 65.7l34.6-10.2c31.8-9.4 69.4 12.3 77.2 44.6l8.5 35.1c24.6 4.5 51.3 4.5 75.9 0l8.5-35.1c7.8-32.3 45.3-53.9 77.2-44.6l34.6 10.2c16.5-19.3 29.5-41.7 38-65.7l-26.2-24.9c-24-22.8-24-66.2 0-89l26.2-24.9c-8.5-24-21.5-46.4-38-65.7l-34.6 10.2c-31.8-9.4-69.4 12.3-77.2 44.6l-8.5-35.1c-24.6-4.5-51.3-4.5-75.9 0zM208 256a48 48 0 1 0 96 0 48 48 0 1 0 -96 0zm48 96a96 96 0 1 1 0-192 96 96 0 0 1 0 192z" />
                    </svg>
                </div>

                <div class="flex flex-col gap-1">
                    <h2 class="text-sm sm:text-base font-bold text-[#29251F]">
                        تنظیمات واریز و برداشت
                    </h2>

                    <p class="text-[11px] sm:text-xs text-[#78716C]">
                        مدیریت محدودیت مبالغ و فعال‌سازی تراکنش‌ها
                    </p>
                </div>

            </div>

            {{-- تنظیمات واریز --}}
            <div class="flex flex-col gap-4">

                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#D6AD60]"></span>
                    <h3 class="text-sm font-bold text-[#29251F]">
                        تنظیمات واریز
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- حداقل واریز --}}
                    <div class="parent flex flex-col gap-2">
                        <label for="minDepositAmount" class="text-xs font-bold text-[#78716C]">
                            حداقل مبلغ برای واریز
                        </label>

                        <div
                            class="flex items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">

                            <input type="text" inputmode="numeric" name="minDepositAmount" id="minDepositAmount"
                                class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none in-fa"
                                value="{{ old('minDepositAmount', $setting['minDepositAmount'] ?? '') }}">

                            <span class="px-3 text-xs text-[#A8A29E]">ریال</span>
                        </div>

                        <p class="min-h-4 text-[11px] text-[#B88A3B] in-fa"></p>
                    </div>

                    {{-- حداکثر واریز --}}
                    <div class="parent flex flex-col gap-2">
                        <label for="maxDepositAmount" class="text-xs font-bold text-[#78716C]">
                            حداکثر مبلغ برای واریز
                        </label>

                        <div
                            class="flex items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">

                            <input type="text" inputmode="numeric" name="maxDepositAmount" id="maxDepositAmount"
                                class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none in-fa"
                                value="{{ old('maxDepositAmount', $setting['maxDepositAmount'] ?? '') }}">

                            <span class="px-3 text-xs text-[#A8A29E]">ریال</span>
                        </div>

                        <p class="min-h-4 text-[11px] text-[#B88A3B] in-fa"></p>
                    </div>

                </div>

                {{-- وضعیت واریز --}}
                <div class="flex items-center justify-between rounded-xl border border-[#E7E2D9] bg-white p-4">

                    <div class="flex flex-col gap-1">
                        <span class="text-sm font-bold text-[#29251F]">
                            فعال بودن قابلیت واریز
                        </span>

                        <span class="text-[11px] text-[#78716C]">
                            امکان ثبت سفارش واریز برای کاربران
                        </span>
                    </div>

                    <label for="depositIsActive" class="relative flex h-7 w-12 shrink-0 cursor-pointer items-center">

                        <input type="checkbox" name="depositIsActive" value="1" id="depositIsActive" hidden
                            class="peer" @checked($depositIsActive)>

                        <span
                            class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]">
                        </span>

                        <span
                            class="absolute left-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:translate-x-5">
                        </span>

                    </label>

                </div>

            </div>

            <div class="h-px w-full bg-[#E7E2D9]"></div>

            {{-- تنظیمات برداشت --}}
            <div class="flex flex-col gap-4">

                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#D6AD60]"></span>
                    <h3 class="text-sm font-bold text-[#29251F]">
                        تنظیمات برداشت
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- حداقل برداشت --}}
                    <div class="parent flex flex-col gap-2">
                        <label for="minWithdrawAmount" class="text-xs font-bold text-[#78716C]">
                            حداقل مبلغ برای برداشت
                        </label>

                        <div
                            class="flex items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">

                            <input type="text" inputmode="numeric" name="minWithdrawAmount" id="minWithdrawAmount"
                                class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none in-fa"
                                value="{{ old('minWithdrawAmount', $setting['minWithdrawAmount'] ?? '') }}">

                            <span class="px-3 text-xs text-[#A8A29E]">ریال</span>
                        </div>

                        <p class="min-h-4 text-[11px] text-[#B88A3B] in-fa"></p>
                    </div>

                    {{-- حداکثر برداشت --}}
                    <div class="parent flex flex-col gap-2">
                        <label for="maxWithdrawAmount" class="text-xs font-bold text-[#78716C]">
                            حداکثر مبلغ برای برداشت
                        </label>

                        <div
                            class="flex items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">

                            <input type="text" inputmode="numeric" name="maxWithdrawAmount" id="maxWithdrawAmount"
                                class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none in-fa"
                                value="{{ old('maxWithdrawAmount', $setting['maxWithdrawAmount'] ?? '') }}">

                            <span class="px-3 text-xs text-[#A8A29E]">ریال</span>
                        </div>

                        <p class="min-h-4 text-[11px] text-[#B88A3B] in-fa"></p>
                    </div>

                </div>

                {{-- وضعیت برداشت --}}
                <div class="flex items-center justify-between rounded-xl border border-[#E7E2D9] bg-white p-4">

                    <div class="flex flex-col gap-1">
                        <span class="text-sm font-bold text-[#29251F]">
                            فعال بودن قابلیت برداشت
                        </span>

                        <span class="text-[11px] text-[#78716C]">
                            امکان ثبت سفارش برداشت برای کاربران
                        </span>
                    </div>

                    <label for="withdrawIsActive" class="relative flex h-7 w-12 shrink-0 cursor-pointer items-center">

                        <input type="checkbox" name="withdrawIsActive" value="1" id="withdrawIsActive" hidden
                            class="peer" @checked($withdrawIsActive)>

                        <span
                            class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]">
                        </span>

                        <span
                            class="absolute left-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:translate-x-5">
                        </span>

                    </label>

                </div>

            </div>

            {{-- دکمه ذخیره --}}
            <div class="flex justify-end border-t border-[#E7E2D9] pt-5">

                <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-xl bg-[#B88A3B] px-7 py-3 text-sm font-bold text-white shadow-sm transition-all hover:bg-[#9F742F] hover:shadow-md active:scale-[0.98] cursor-pointer">

                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l7 7v9a2 2 0 0 1-2 2Z" />
                        <path d="M17 21v-8H7v8M7 3v5h8" />
                    </svg>

                    ذخیره تغییرات
                </button>

            </div>

        </form>

    </div>

    {{-- اسکریپت فرمت اعداد --}}
    <script>
        const minDepositAmount = document.getElementById('minDepositAmount');
        const maxDepositAmount = document.getElementById('maxDepositAmount');
        const minWithdrawAmount = document.getElementById('minWithdrawAmount');
        const maxWithdrawAmount = document.getElementById('maxWithdrawAmount');

        const amountInputs = [
            minDepositAmount,
            maxDepositAmount,
            minWithdrawAmount,
            maxWithdrawAmount
        ];

        amountInputs.forEach(input => {

            function updateAmount() {
                let price = input.value.replace(/,/g, '').replace(/\D/g, '');

                input.value = price.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                let preview = input.closest('.parent').querySelector('p');

                if (price) {
                    let finalPrice = Math.floor(parseInt(price) / 10);
                    preview.innerText = 'معادل ' + finalPrice.num2persian() + ' تومان';
                } else {
                    preview.innerText = 'بدون محدودیت';
                }
            }

            input.addEventListener('input', updateAmount);

            updateAmount();
        });

        document.querySelector('form').addEventListener('submit', function() {
            amountInputs.forEach(input => {
                input.value = input.value.replace(/,/g, '');
            });
        });
    </script>

@endsection

@extends('admin.app.dashboard')

@section('title', 'ستاری گلد | مدیریت کارت‌ها')

@section('content')

    @if (session('success'))
        <div
            class="modal fixed top-5 right-5 z-[999999] flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700 shadow-lg transition-all duration-300">
            <span class="flex size-7 items-center justify-center rounded-full bg-emerald-100">✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if (session('failure'))
        <div
            class="modal fixed top-5 right-5 z-[999999] flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-600 shadow-lg transition-all duration-300">
            <span class="flex size-7 items-center justify-center rounded-full bg-red-100">!</span>
            {{ session('failure') }}
        </div>
    @endif

    <div class="flex w-full flex-col gap-6">

        {{-- فرم افزودن کارت --}}
        <div class="w-full overflow-hidden rounded-2xl border border-[#E7E2D9] bg-[#F8F5EF] shadow-sm">

            <div class="flex items-center justify-between border-b border-[#E7E2D9] px-5 py-5 sm:px-7">
                <div class="flex items-center gap-3">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-[#D6AD60]/15 text-[#B88A3B]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" class="size-6">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M3 10h18M7 15h3" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#29251F] sm:text-lg">افزودن شماره کارت جدید</h2>
                        <p class="mt-1 text-xs text-[#78716C]">اطلاعات کارت بانکی را وارد کنید</p>
                    </div>
                </div>

                <span
                    class="hidden rounded-lg border border-[#D6AD60]/30 bg-white px-3 py-1.5 text-xs font-bold text-[#B88A3B] sm:inline-flex">
                    مدیریت حساب‌های بانکی
                </span>
            </div>

            <form action="{{ route('creditCard.store') }}" method="POST" class="flex w-full flex-col gap-6 p-5 sm:p-7">
                @csrf

                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div class="grid w-full grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- شماره کارت --}}
                    <div class="flex w-full flex-col gap-2">
                        <label for="card_number" class="text-sm font-bold text-[#29251F]">
                            شماره کارت
                            <span class="text-red-500">*</span>
                        </label>

                        <div
                            class="flex w-full items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                            <span class="flex items-center justify-center border-l border-[#E7E2D9] px-4 text-[#B88A3B]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" class="size-5">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="M3 10h18" />
                                </svg>
                            </span>
                            <input type="number" name="card_number" id="card_number" value="{{ old('card_number') }}"
                                placeholder="شماره ۱۶ رقمی کارت"
                                class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                        </div>

                        <span id="cardNumberErrorText" class="text-xs text-red-500"></span>

                        @error('card_number')
                            <span class="text-xs font-bold text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- انتخاب کاربر --}}
                    @can('access', [['create_creditCard']])
                        @isset($users)
                            <div class="flex w-full flex-col gap-2">
                                <label for="forUser" class="text-sm font-bold text-[#29251F]">
                                    ایجاد شماره کارت برای:
                                </label>

                                <div
                                    class="flex w-full items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                                    <span class="flex items-center justify-center border-l border-[#E7E2D9] px-4 text-[#B88A3B]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" class="size-5">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                        </svg>
                                    </span>
                                    <select name="forUser" id="forUser"
                                        class="w-full cursor-pointer rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none">
                                        @foreach ($users as $u)
                                            <option value="{{ $u->id }}" @if ($u->id == $user->id) selected @endif>
                                                {{ $u->name }} {{ $u->family }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endisset
                    @endcan

                </div>

                {{-- تنظیمات کارت --}}
                <div class="grid grid-cols-1 gap-4 rounded-xl border border-[#E7E2D9] bg-white/70 p-4 sm:grid-cols-2">

                    <div class="flex items-center justify-between gap-4 rounded-xl bg-[#F8F5EF] p-4">
                        <div>
                            <p class="text-sm font-bold text-[#29251F]">کارت پیش‌فرض</p>
                            <p class="mt-1 text-xs text-[#78716C]">انتخاب به عنوان کارت اصلی کاربر</p>
                        </div>

                        <label for="show_in_home" class="relative flex h-7 w-[50px] shrink-0 cursor-pointer items-center">
                            <input type="checkbox" name="default" value="1" id="show_in_home" hidden class="peer">
                            <span
                                class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                            <span
                                class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                        </label>
                    </div>

                    @can('access', [['create_creditCard']])
                        <div class="flex items-center justify-between gap-4 rounded-xl bg-[#F8F5EF] p-4">
                            <div>
                                <p class="text-sm font-bold text-[#29251F]">کارت مقصد</p>
                                <p class="mt-1 text-xs text-[#78716C]">نمایش برای واریز کاربران</p>
                            </div>

                            <label for="active" class="relative flex h-7 w-[50px] shrink-0 cursor-pointer items-center">
                                <input type="checkbox" name="active" value="1" id="active" hidden class="peer">
                                <span
                                    class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                                <span
                                    class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                            </label>
                        </div>
                    @endcan

                </div>

                {{-- دکمه ثبت --}}
                <div class="flex justify-end">
                    <button type="submit"
                        class="flex items-center justify-center gap-2 rounded-xl bg-[#B88A3B] px-8 py-3 text-sm font-bold text-white shadow-sm transition-all duration-300 hover:bg-[#A47A30] hover:shadow-md active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" class="size-5">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        ثبت شماره کارت
                    </button>
                </div>

            </form>
        </div>

        {{-- جستجوی حساب بانکی --}}
        {{-- <div class="w-full overflow-hidden rounded-2xl border border-[#E7E2D9] bg-white shadow-sm">
           

            <div class="p-5 sm:p-7">
                <div
                    class="flex w-full items-center rounded-xl border border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                    <span class="flex items-center justify-center border-l border-[#E7E2D9] px-4 text-[#B88A3B]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" class="size-5">
                            <circle cx="10.5" cy="10.5" r="6.5" />
                            <path d="m16 16 5 5" />
                        </svg>
                    </span>
                    <input type="text" id="creditCardSearch"
                        placeholder="بخشی از شماره کارت، حساب یا شبا را وارد کنید..." autocomplete="off"
                        class="w-full rounded-xl bg-transparent px-4 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                </div>
                <p id="creditCardSearchCount" class="mt-3 text-xs text-[#78716C]"></p>
            </div>
        </div> --}}

        <div class="w-full overflow-hidden rounded-2xl border border-[#E7E2D9] bg-white shadow-sm">

            <button type="button" id="filterToggle" aria-expanded="false" aria-controls="filterPanel"
                class="flex w-full cursor-pointer items-center justify-between px-5 py-4 sm:px-7 transition hover:bg-[#FCFAF6]">
                <span class="text-sm font-bold text-[#29251F]">فیلترهای جستجو</span>
                <svg id="filterArrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    class="size-5 text-[#B88A3B] transition-transform duration-300">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div id="filterPanel" inert class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                <div class="min-h-0 overflow-hidden">
                    <div class="border-t border-[#F0ECE5] p-5 sm:p-7 space-y-5">

                        <!-- Search Filters -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <!-- Card Number -->
                            <div>
                                <label for="creditCardSearch" class="block mb-2 text-xs font-bold text-[#29251F]">
                                    شماره کارت
                                </label>
                                <div
                                    class="flex items-center rounded-xl border-1 border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                                    <span
                                        class="flex items-center justify-center border-l border-[#E7E2D9] px-3 text-[#B88A3B]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" class="size-5">
                                            <rect x="2" y="5" width="20" height="14" rx="2" />
                                            <path d="M2 10h20M6 15h3" />
                                        </svg>
                                    </span>
                                    <input type="text" id="creditCardSearch" placeholder="شماره کارت را وارد کنید ..."
                                        autocomplete="off"
                                        class="w-full rounded-xl in-fa bg-transparent px-3 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                                </div>
                            </div>

                            <!-- Sheba Number -->
                            <div>
                                <label for="accountSearch" class="block mb-2 text-xs font-bold text-[#29251F]">
                                    شماره حساب
                                </label>
                                <div
                                    class="flex items-center rounded-xl border-1 border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                                    <span
                                        class="flex items-center justify-center border-l border-[#E7E2D9] px-3 text-[#B88A3B]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" class="size-5">
                                            <path d="M3 10h18M5 10v9m5-9v9m4-9v9m5-9v9M2 21h20M12 3 2 8h20L12 3Z" />
                                        </svg>
                                    </span>
                                    <input type="text" id="accountSearch" placeholder="شماره حساب را وارد کنید ..."
                                        autocomplete="off"
                                        class="w-full rounded-xl in-fa bg-transparent px-3 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                                </div>
                            </div>
                            <!-- Sheba Number -->
                            <div>
                                <label for="shebaSearch" class="block mb-2 text-xs font-bold text-[#29251F]">
                                    شماره شبا
                                </label>
                                <div
                                    class="flex items-center rounded-xl border-1 border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                                    <span
                                        class="flex items-center justify-center border-l border-[#E7E2D9] px-3 text-[#B88A3B]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" class="size-5">
                                            <path d="M3 10h18M5 10v9m5-9v9m4-9v9m5-9v9M2 21h20M12 3 2 8h20L12 3Z" />
                                        </svg>
                                    </span>
                                    <input type="text" id="shebaSearch" placeholder="IR..." autocomplete="off"
                                        class="w-full rounded-xl in-fa bg-transparent px-3 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                                </div>
                            </div>

                            <!-- Account Holder -->
                            <div>
                                <label for="accountNameSearch" class="block mb-2 text-xs font-bold text-[#29251F]">
                                    نام صاحب حساب
                                </label>
                                <div
                                    class="flex items-center rounded-xl border-1 border-[#E7E2D9] bg-white transition-all focus-within:border-[#D6AD60] focus-within:ring-2 focus-within:ring-[#D6AD60]/15">
                                    <span
                                        class="flex items-center justify-center border-l border-[#E7E2D9] px-3 text-[#B88A3B]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" class="size-5">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                                        </svg>
                                    </span>
                                    <input type="text" id="accountNameSearch"
                                        placeholder="نام یا نام خانوادگی صاحب حساب..." autocomplete="off"
                                        class="w-full in-fa rounded-xl bg-transparent px-3 py-3 text-sm font-bold text-[#29251F] outline-none placeholder:font-normal placeholder:text-[#A8A29E]">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Account Type -->
                    <div class="border-t border-[#F0ECE5] pt-5">

                        <p class="mb-3 text-xs font-bold text-[#29251F]">
                            نوع حساب
                        </p>

                        <div class="flex flex-wrap gap-3">

                            <!-- Default -->
                            <label
                                class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#E7E2D9] bg-[#FCFAF6] px-4 py-3 transition-all hover:border-[#D6AD60]">
                                <input type="checkbox" id="defaultAccount"
                                    class="size-4 cursor-pointer rounded border-[#D6AD60] text-[#B88A3B] accent-[#B88A3B] focus:ring-[#D6AD60]">
                                <span class="text-sm font-semibold text-[#29251F]">
                                    حساب پیش‌فرض
                                </span>
                                <span class="rounded-md bg-[#F5EBD7] px-2 py-1 text-[10px] font-bold text-[#9A712D]">
                                    پیش‌فرض
                                </span>
                            </label>

                            <!-- Destination -->
                            <label
                                class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#E7E2D9] bg-[#FCFAF6] px-4 py-3 transition-all hover:border-[#D6AD60]">
                                <input type="checkbox" id="destinationAccount"
                                    class="size-4 cursor-pointer rounded border-[#D6AD60] text-[#B88A3B] accent-[#B88A3B] focus:ring-[#D6AD60]">
                                <span class="text-sm font-semibold text-[#29251F]">
                                    حساب مقصد
                                </span>
                                <span class="rounded-md bg-[#EAF0E9] px-2 py-1 text-[10px] font-bold text-[#4C6B52]">
                                    مقصد
                                </span>
                            </label>

                        </div>
                    </div>

                    <!-- Search Count -->
                    <div class="flex items-center justify-between border-t border-[#F0ECE5] pt-4">
                        <p id="creditCardSearchCount" class="text-xs text-[#78716C]"></p>
                        <button type="button" id="clearCreditCardFilters"
                            class="text-xs font-bold text-[#B88A3B] transition hover:text-[#29251F]">
                            پاک کردن فیلترها
                        </button>
                    </div>

                </div>
            </div>

            {{-- لیست کارت‌ها --}}
            <div class="w-full overflow-hidden rounded-2xl border border-[#E7E2D9] bg-white shadow-sm">

                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E7E2D9] bg-[#F8F5EF] px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-[#D6AD60]/15 text-[#B88A3B]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" class="size-5">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 10h18M7 15h3" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#29251F]">کارت‌های بانکی</h2>
                            <p class="mt-1 text-xs text-[#78716C]">مدیریت و تنظیم حساب‌های بانکی ثبت شده</p>
                        </div>
                    </div>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[950px] border-collapse text-sm">

                        <thead>
                            <tr class="bg-[#F8F5EF] text-xs font-bold text-[#78716C]">
                                <th class="border-b border-[#E7E2D9] px-4 py-4">نام و نام خانوادگی</th>
                                <th class="border-b border-[#E7E2D9] px-4 py-4">شماره کارت</th>
                                <th class="border-b border-[#E7E2D9] px-4 py-4">شماره شبا</th>
                                <th class="border-b border-[#E7E2D9] px-4 py-4">شماره حساب</th>
                                <th class="border-b border-[#E7E2D9] px-4 py-4">کارت پیش‌فرض</th>

                                @can('access', [['create_creditCard']])
                                    <th class="border-b border-[#E7E2D9] px-4 py-4">کارت مقصد</th>
                                @endcan

                                <th class="border-b border-[#E7E2D9] px-4 py-4">ابزار</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E7E2D9]">

                            @foreach ($creditCards as $card)
                                <tr
                                    class="item whitespace-nowrap font-bold text-[#29251F] transition-colors hover:bg-[#F8F5EF]/70">
                                    <td class="px-4 py-4 text-center font-bold">
                                        {{ $card->name }}
                                    </td>

                                    <td class="px-4 py-4 in-fa text-center font-bold tracking-wider text-[#B88A3B]"
                                        dir="ltr">
                                        {{ $card->card_number }}
                                    </td>

                                    <td class="px-4 py-4 in-fa text-center text-[#57534E]" dir="ltr">
                                        {{ $card->shaba_number }}
                                    </td>

                                    <td class="px-4 py-4 in-fa text-center text-[#57534E]" dir="ltr">
                                        {{ $card->account_number }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <label for="default{{ $card->id }}"
                                            class="relative mx-auto flex h-7 w-[50px] cursor-pointer items-center">
                                            <input
                                                onchange="updateCard({{ $card->id }}, {{ $card->user_id }}, this, 'default')"
                                                type="radio" id="default{{ $card->id }}" hidden
                                                name="default{{ $card->user_id }}" class="peer"
                                                @if ($card->default) checked @endif>
                                            <span
                                                class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                                            <span
                                                class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                                        </label>
                                    </td>

                                    @can('access', [['create_creditCard']])
                                        <td class="px-4 py-4">
                                            <label for="active{{ $card->id }}"
                                                class="relative mx-auto flex h-7 w-[50px] cursor-pointer items-center">
                                                <input
                                                    onchange="updateCard({{ $card->id }}, {{ $card->user_id }}, this, 'active')"
                                                    type="checkbox" id="active{{ $card->id }}" hidden
                                                    name="active{{ $card->id }}" class="peer"
                                                    @if ($card->active) checked @endif>
                                                <span
                                                    class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                                                <span
                                                    class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                                            </label>
                                        </td>
                                    @endcan

                                    <td class="px-4 py-4">
                                        <div class="flex justify-center">
                                            <a href="{{ route('creditCard.delete', $card->id) }}"
                                                class="open-popup-edit flex size-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-500 transition-all hover:border-red-300 hover:bg-red-100"
                                                title="حذف کارت">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                                    class="size-4">
                                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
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
            const canManageCard = @json(auth()->user()->can('access', [['create_creditCard']]));

            function updateCard(cardId, userId, el, state) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                })

                $.ajax({
                    url: "{{ route('creditCard.update') }}",
                    type: "POST",
                    dataType: "json",
                    data: {
                        'cardId': cardId,
                        'userId': userId,
                        'state': state
                    },
                    success: function(data) {
                        console.log(data);
                    },
                    error: function() {
                        showMessage('open')
                        element.innerHTML = `
                        <span>❌</span>
                        <span class="text-shadow-lg">خطا در دریافت اطلاعات!</span>
                    `
                        message.children[0].appendChild(element)
                        setTimeout(() => {
                            showMessage('close')
                        }, 5000)
                    }
                })
            }
            modals = document.querySelectorAll('.modal');
            modals.forEach((modal) => {
                setTimeout(() => {
                    modal.classList.add('opacity-0', 'invisible');
                }, 5000);
            });

            // جستجوی بخشی از شماره کارت، حساب یا شبا
            const creditCardSearch = document.getElementById('creditCardSearch');
            const creditCardSearchCount = document.getElementById('creditCardSearchCount');

            if (creditCardSearch) {
                const normalizeBankNumber = (value) => {
                    return String(value ?? '')
                        .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                        .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
                        .replace(/\\s|-/g, '')
                        .toLowerCase();
                };

                const cardRows = Array.from(document.querySelectorAll('tbody .item'));

                const filterCreditCards = () => {
                    const searchValue = normalizeBankNumber(creditCardSearch.value.trim());
                    let visibleCount = 0;

                    cardRows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        const searchableValues = [
                            cells[2]?.textContent,
                            cells[3]?.textContent,
                            cells[4]?.textContent
                        ].map(normalizeBankNumber);

                        const matched = !searchValue || searchableValues.some(value => value.includes(searchValue));

                        row.classList.toggle('hidden', !matched);
                        if (matched) visibleCount++;
                    });

                    if (creditCardSearchCount) {
                        creditCardSearchCount.textContent = searchValue ?
                            `${visibleCount} حساب پیدا شد` :
                            `${visibleCount} حساب ثبت شده`;
                    }
                };

                creditCardSearch.addEventListener('input', filterCreditCards);
                filterCreditCards();
            }
        </script>
        <script src="{{ asset('assets/js/creditCard.js') }}"></script>
        <script src="{{ asset('assets/js/dropdownFilters.js') }}"></script>

    @endsection

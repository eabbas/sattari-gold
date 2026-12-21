@extends('admin.app.dashboard')


@section('title')
    طلای ستاری | تاریخچه معاملات
@endsection


@section('content')





    @if (session('success'))
        <div
            class="modal fixed top-5 right-4 z-[999999] rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800 shadow-lg">

            {{ session('success') }}

        </div>
    @endif


    @if (session('failure'))
        <div
            class="modal fixed top-5 right-4 z-[999999] rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-lg">

            {{ session('failure') }}

        </div>
    @endif


    <div class="min-h-screen w-full bg-[#faf8f3] px-3 py-5 text-[#34302a] sm:px-5 lg:px-7">


        <div class="mx-auto max-w-7xl">


            {{-- سربرگ --}}

            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">


                <div>

                    <div class="mb-2 flex items-center gap-2">

                        <span class="h-2 w-2 rounded-full bg-[#b68b43]"></span>

                        <span class="text-xs font-bold text-[#9b702d]">

                            گزارش حساب کاربری

                        </span>

                    </div>


                    <h1 class="text-xl font-bold text-[#292f3b] sm:text-2xl">

                        تاریخچه معاملات من

                    </h1>


                    <p class="mt-2 text-xs leading-6 text-[#978b78] sm:text-sm">

                        تمام معاملات خرید و فروش طلای خود را در این بخش مشاهده کنید.

                    </p>

                </div>

                <a href="{{ route('deal.create', [$user]) }}"
                    class="w-full sm:w-fit flex items-center justify-center gap-2 rounded-xl bg-[#B88A3B] px-5 py-3 text-xs md:text-sm font-bold text-white transition-all duration-200 hover:bg-[#9F742F]">


                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14" />

                    </svg>


                    شروع معامله جدید

                </a>

            </div>


            {{-- محتوای معاملات --}}

            <div
                class="overflow-hidden rounded-[18px] border border-[#eae3d5] bg-white shadow-[0_5px_20px_rgba(40,32,20,0.035)]">


                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#eee8dc] px-4 py-5 sm:px-6">


                    <div>

                        <h2 class="text-sm font-bold text-[#34302a]">

                            معاملات من

                        </h2>


                        <p class="mt-1 text-[11px] text-[#978b78]">

                            سوابق ثبت‌شده در حساب کاربری شما

                        </p>

                    </div>

                </div>


                @if (count($deals))
                    {{-- نسخه دسکتاپ --}}

                    <div class="hidden overflow-x-auto md:block">


                        <table class="w-full border-collapse text-right text-[13px]">


                            <thead class="bg-[#faf8f3]">

                                <tr class="transition-colors duration-200 hover:bg-[#fcfaf6]">

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">نوع / زمان
                                    </th>

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">وضعیت</th>

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">علت رد</th>

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">قیمت طلا</th>

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">وزن</th>

                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">مبلغ تراکنش
                                    </th>
                                    <th class="whitespace-nowrap px-3.5 py-4 text-xs font-bold text-[#8c7b61]">توضیحات</th>

                                </tr>

                            </thead>


                            <tbody>


                                @foreach ($deals as $deal)
                                    <tr class="transition-colors duration-200 hover:bg-[#fcfaf6]">


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            <div class="flex flex-col gap-2">


                                                @if ($deal->transaction->type == 'buy')
                                                    <span class="font-bold text-[#a47b3b]">خرید طلا</span>
                                                @elseif ($deal->transaction->type == 'sell')
                                                    <span class="font-bold text-[#596579]">فروش طلا</span>
                                                @endif


                                                <span class="text-[11px] text-[#a39783] in-fa">

                                                    {{ $deal->date . ' - ' . $deal->time }}

                                                </span>


                                            </div>

                                        </td>


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            @if ($deal->transaction->isApproved == 1)
                                                <span
                                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#edf6f0] px-[11px] py-[7px] text-[11px] font-bold text-[#438365] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">

                                                    تایید شده

                                                </span>
                                            @elseif ($deal->transaction->isApproved == -1)
                                                <span
                                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#fbefed] px-[11px] py-[7px] text-[11px] font-bold text-[#bb5c52] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">

                                                    رد شده

                                                </span>
                                            @elseif ($deal->transaction->isApproved == 0)
                                                <span
                                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#faf4e7] px-[11px] py-[7px] text-[11px] font-bold text-[#a47a35] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">

                                                    در انتظار تایید

                                                </span>
                                            @endif

                                        </td>


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            @if ($deal->message)
                                                <span class="text-xs text-[#bb5c52]">

                                                    {{ $deal->message }}

                                                </span>
                                            @else
                                                <span class="text-[#b4aa99]">-</span>
                                            @endif


                                        </td>


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            <span class="font-bold text-[#65563f] in-fa">

                                                {{ number_format($deal->goldPrice) }}

                                            </span>

                                            <span class="mr-1 text-[10px] text-[#a39783]">ریال</span>

                                        </td>


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            <span class="font-bold text-[#65563f] in-fa">

                                                {{ $deal->goldWeight }}

                                            </span>

                                            <span class="mr-1 text-[10px] text-[#a39783]">گرم</span>

                                        </td>


                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">

                                            <span class="font-bold text-[#8e672b] in-fa">

                                                {{ number_format($deal->transaction->amount) }}

                                            </span>

                                            <span class="mr-1 text-[10px] text-[#a39783]">ریال</span>

                                        </td>
                                        <td
                                            class="whitespace-nowrap border-t border-[#f0ece4] px-3.5 py-[17px] text-[13px]">
                                            @if ($deal->description)
                                                <button type="button"
                                                    onclick="openDescription({{ Js::from($deal->description) }})"
                                                    class="font-bold text-[#B88A3B] transition hover:text-[#9F742F] hover:underline">
                                                    مشاهده
                                                </button>
                                            @else
                                                <span class="text-[#b4aa99]">-</span>
                                            @endif
                                        </td>


                                    </tr>
                                @endforeach


                            </tbody>


                        </table>


                    </div>


                    {{-- نسخه موبایل --}}

                    <div class="space-y-3 p-3 md:hidden">


                        @foreach ($deals as $deal)
                            <div
                                class="rounded-[15px] border border-[#eee7da] bg-white p-[15px] transition-colors duration-200 hover:border-[#d9c49e]">


                                <div class="mb-4 flex items-center justify-between gap-3">


                                    <div class="flex items-center gap-3">


                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl

                                        {{ $deal->transaction->type == 'buy' ? 'bg-[#f5eddf] text-[#a47b3b]' : 'bg-[#edf0f5] text-[#596579]' }}">


                                            @if ($deal->transaction->type == 'buy')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M12 5v14m-7-7h14" />

                                                </svg>
                                            @elseif ($deal->transaction->type == 'sell')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M5 12h14" />

                                                </svg>
                                            @endif


                                        </div>


                                        <div>

                                            @if ($deal->transaction->type == 'buy')
                                                <h3 class="text-sm font-bold text-[#a47b3b]">خرید طلا</h3>
                                            @elseif ($deal->transaction->type == 'sell')
                                                <h3 class="text-sm font-bold text-[#596579]">فروش طلا</h3>
                                            @endif


                                            <p class="mt-1 text-[10px] text-[#a39783] in-fa">

                                                {{ $deal->date . ' - ' . $deal->time }}

                                            </p>

                                        </div>


                                    </div>


                                    @if ($deal->transaction->isApproved == 1)
                                        <span
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#edf6f0] px-[11px] py-[7px] text-[11px] font-bold text-[#438365] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">تایید
                                            شده</span>
                                    @elseif ($deal->transaction->isApproved == -1)
                                        <span
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#fbefed] px-[11px] py-[7px] text-[11px] font-bold text-[#bb5c52] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">رد
                                            شده</span>
                                    @elseif ($deal->transaction->isApproved == 0)
                                        <span
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-[9px] bg-[#faf4e7] px-[11px] py-[7px] text-[11px] font-bold text-[#a47a35] before:h-1.5 before:w-1.5 before:rounded-full before:bg-current before:content-['']">در
                                            انتظار تایید</span>
                                    @endif


                                </div>


                                <div class="grid grid-cols-2 gap-3 border-t border-[#f0ece4] pt-3">


                                    <div>

                                        <span class="block text-[10px] text-[#a39783]">قیمت هر گرم</span>

                                        <span class="mt-1 block text-xs font-bold text-[#65563f] in-fa">

                                            {{ number_format($deal->goldPrice) }}

                                            <span class="text-[10px] font-normal text-[#a39783]">ریال</span>

                                        </span>

                                    </div>


                                    <div>

                                        <span class="block text-[10px] text-[#a39783]">وزن معامله</span>

                                        <span class="mt-1 block text-xs font-bold text-[#65563f] in-fa">

                                            {{ $deal->goldWeight }}

                                            <span class="text-[10px] font-normal text-[#a39783]">گرم</span>

                                        </span>

                                    </div>


                                    <div class="col-span-2 rounded-xl bg-[#faf8f3] p-3">

                                        <span class="block text-[10px] text-[#a39783]">مبلغ تراکنش</span>

                                        <span class="mt-1 block text-sm font-bold text-[#8e672b] in-fa">

                                            {{ number_format($deal->transaction->amount) }}

                                            <span class="text-[10px] font-normal text-[#a39783]">ریال</span>

                                        </span>

                                    </div>


                                </div>


                                @if ($deal->message)
                                    <div class="mt-3 rounded-xl border border-red-100 bg-red-50/70 p-3">

                                        <span class="mb-1 block text-[10px] font-bold text-red-700">

                                            علت رد معامله

                                        </span>

                                        <p class="text-xs leading-6 text-red-600">

                                            {{ $deal->message }}

                                        </p>

                                    </div>
                                @endif

                                @if ($deal->description)
                                    <div class="mt-3 border-t border-[#f0ece4] pt-3">
                                        <button type="button"
                                            onclick="openDescription({{ Js::from($deal->description) }})"
                                            class="text-xs font-bold text-[#B88A3B] transition hover:text-[#9F742F] hover:underline">
                                            مشاهده توضیحات
                                        </button>
                                    </div>
                                @endif


                            </div>
                        @endforeach


                    </div>
                @else
                    {{-- حالت بدون معامله --}}

                    <div class="flex flex-col items-center px-5 py-14 text-center">


                        <div
                            class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-[#eae3d5] bg-[#faf8f3] text-[#b68b43]">


                            <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />

                            </svg>


                        </div>


                        <h3 class="mb-2 text-sm font-bold text-[#34302a]">

                            هنوز معامله‌ای ثبت نکرده‌اید

                        </h3>


                        <p class="max-w-xs text-xs leading-7 text-[#978b78]">

                            پس از انجام اولین خرید یا فروش، جزئیات معاملات شما در این بخش نمایش داده می‌شود.

                        </p>


                    </div>
                @endif


            </div>


            {{-- توضیحات پایین صفحه --}}

            <div class="mt-4 flex items-start gap-2 px-2 text-[11px] leading-6 text-[#a39783]">

                <svg class="mt-1 h-4 w-4 shrink-0 text-[#b68b43]" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M12 9v3m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z" />

                </svg>


                اطلاعات این بخش بر اساس وضعیت ثبت‌شده معاملات حساب کاربری شما نمایش داده می‌شود.

            </div>


        </div>


    </div>


    {{-- پاپ‌آپ توضیحات معامله --}}
    <div id="descriptionPopup" class="fixed inset-0 z-[999999] hidden items-center justify-center bg-black/50 p-4"
        onclick="closeDescription()">
        <div class="w-full max-w-lg rounded-2xl border border-[#eae3d5] bg-white p-5 shadow-2xl sm:p-6"
            onclick="event.stopPropagation()">
            <div class="mb-4 flex items-center justify-between gap-3 border-b border-[#eee8dc] pb-3">
                <h3 class="text-sm font-bold text-[#34302a]">توضیحات معامله</h3>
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
    </script>

@endsection

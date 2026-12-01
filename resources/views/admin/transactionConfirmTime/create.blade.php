@extends('admin.app.dashboard')

@section('title', 'مدت زمان تأیید معامله')

@section('content')
    @if (session('success'))
        <div
            class="modal fixed top-10 right-0 sm:right-5 z-[9999999999] flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-6 py-4 shadow-lg transition-all duration-300">
            <span class="text-sm font-medium text-emerald-700">{{ session('success') }}</span>
        </div>
    @endif

    <div class="w-full space-y-6">

        {{-- عنوان صفحه --}}
        <div>
            <h2 class="text-lg font-bold text-[#29251F]">مدت زمان تأیید معامله</h2>
        </div>

        {{-- فرم تنظیمات --}}
        <form action="{{ route('transactionConfirmTime.store') }}" method="POST"
            class="w-full overflow-hidden rounded-2xl border border-[#E7E2D9] bg-white shadow-sm">
            @csrf

            <div class="space-y-6 p-5 sm:p-7">

                {{-- توضیحات --}}
                <div class="flex items-start gap-3 rounded-xl border border-[#E7E2D9] bg-[#F8F5EF] p-4">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#D6AD60]/15 text-[#B88A3B]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#29251F]">تنظیم مهلت تأیید معاملات</h3>
                        <p class="mt-1 text-xs leading-6 text-[#78716C]">
                            مدت زمانی را مشخص کنید که کاربران باید برای تایید شدن معامله شان منتظر بمانند.
                        </p>
                    </div>
                </div>

                {{-- فیلدهای زمان --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div class="space-y-2">
                        <label for="time" class="block text-sm font-bold text-[#29251F]">
                            مقدار زمان
                        </label>

                        <input type="number" name="time" id="time" min="1"
                            value="{{ old('time', $time->time ?? '') }}" placeholder="مثلاً 180"
                            class="h-12 w-full rounded-xl border border-[#E7E2D9] bg-[#FDFCFA] px-4 text-sm text-[#29251F] outline-none transition-all placeholder:text-[#A8A29E] focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/15">

                        @error('time')
                            <span class="block text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="unit" class="block text-sm font-bold text-[#29251F]">
                            واحد زمان
                        </label>

                        <select name="unit" id="unit"
                            class="h-12 w-full cursor-pointer rounded-xl border border-[#E7E2D9] bg-[#FDFCFA] px-4 text-sm text-[#29251F] outline-none transition-all focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/15">

                            <option value="second" {{ old('unit', $time->unit ?? 'second') == 'second' ? 'selected' : '' }}>
                                ثانیه
                            </option>

                            <option value="minute" {{ old('unit', $time->unit ?? 'second') == 'minute' ? 'selected' : '' }}>
                                دقیقه
                            </option>

                            <option value="hour" {{ old('unit', $time->unit ?? 'second') == 'hour' ? 'selected' : '' }}>
                                ساعت
                            </option>
                        </select>
                    </div>

                </div>

            </div>

            {{-- دکمه ذخیره --}}
            <div class="flex justify-end border-t border-[#E7E2D9] bg-[#FDFCFA] px-5 py-4 sm:px-7">
                <button type="submit"
                    class="flex h-11 items-center gap-2 rounded-xl bg-[#B88A3B] px-7 text-sm font-bold text-white transition-all hover:bg-[#A5792E] active:scale-[0.98]">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>

                    ذخیره تغییرات
                </button>
            </div>

        </form>
    </div>
@endsection

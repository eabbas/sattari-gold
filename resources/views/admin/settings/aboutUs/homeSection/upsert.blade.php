@extends('admin.app.dashboard')
@section('title', 'ستاری گلد | تنظمات درباره ما')
@section('content')

<div class="min-h-screen bg-[#F8F5EF] p-4 md:p-6" dir="rtl">

    <div class="mx-auto max-w-5xl">

        {{-- عنوان صفحه --}}
        <div class="mb-6">
            <h1 class="text-xl font-bold text-[#29251F]">
                مدیریت بخش معرفی
            </h1>

            <p class="mt-2 text-sm text-[#8B8173]">
                اطلاعات، ویدیو و محتوای بخش معرفی وب‌سایت را مدیریت کنید.
            </p>
        </div>


        {{-- پیام موفقیت --}}
        @if(session('success'))
            <div class="modal mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif


        {{-- خطاهای اعتبارسنجی --}}
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('abs.set') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- بخش فایل‌ها --}}
            <div class="mb-6 rounded-2xl border border-[#E9E1D5] bg-white p-5 md:p-6">

                <div class="mb-5">
                    <h2 class="font-bold text-[#29251F]">
                        فایل‌های بخش معرفی
                    </h2>

                    <p class="mt-1 text-xs text-[#948A7D]">
                        ویدیوی اصلی و تصویر کاور آن را انتخاب کنید.
                    </p>
                </div>


                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- ویدیو --}}
                    <div>

                        <label class="mb-3 block text-sm font-semibold text-[#29251F]">
                            ویدیوی معرفی
                        </label>

                        <div id="videoPreviewBox"
                             class="relative overflow-hidden rounded-xl border border-[#E9E1D5] bg-[#F8F5EF]">

                            <video id="videoPreview"
                                   class="hidden h-52 w-full object-cover"
                                   controls>
                                <source src="" type="video/mp4">
                            </video>

                            <div id="videoEmpty"
                                 class="flex h-52 flex-col items-center justify-center gap-3 text-[#A99B88]">

                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M15 10l4.5-3v10L15 14m-9 5h8a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <span class="text-xs">
                                    هنوز ویدیویی انتخاب نشده است
                                </span>

                            </div>

                        </div>

                        <input type="file"
                               name="video_path"
                               id="videoInput"
                               accept="video/mp4,video/webm,video/quicktime"
                               class="hidden">

                        <input type="hidden"
                               name="delete_video"
                               id="deleteVideo"
                               value="0">

                        <div class="mt-3 flex flex-wrap gap-2">

                            <button type="button"
                                    onclick="document.getElementById('videoInput').click()"
                                    class="rounded-lg bg-[#D6AD60] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#B88A3B]">

                                انتخاب ویدیو

                            </button>

                            <button type="button"
                                    id="removeVideo"
                                    class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-100">

                                حذف ویدیو

                            </button>

                        </div>

                        <p id="videoFileName" class="mt-2 text-xs text-[#948A7D]"></p>

                        <p class="mt-2 text-xs text-[#A99B88]">
                            فرمت‌های مجاز: MP4 ، WebM ، MOV
                        </p>

                    </div>


                    {{-- تصویر کاور --}}
                    <div>

                        <label class="mb-3 block text-sm font-semibold text-[#29251F]">
                            تصویر کاور ویدیو
                        </label>

                        <div id="coverPreviewBox"
                             class="relative overflow-hidden rounded-xl border border-[#E9E1D5] bg-[#F8F5EF]">

                            <img id="coverPreview"
                                 src=""
                                 alt="تصویر کاور"
                                 class="hidden h-52 w-full object-cover">

                            <div id="coverEmpty"
                                 class="flex h-52 flex-col items-center justify-center gap-3 text-[#A99B88]">

                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M4 16l4.5-4.5a2 2 0 012.8 0L16 16m-2-2l1.5-1.5a2 2 0 012.8 0L20 14m-12-6h.01M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                    </svg>
                                </div>

                                <span class="text-xs">
                                    هنوز تصویری انتخاب نشده است
                                </span>

                            </div>

                        </div>

                        <input type="file"
                               name="video_cover"
                               id="coverInput"
                               accept="image/*"
                               class="hidden">

                        <input type="hidden"
                               name="delete_cover"
                               id="deleteCover"
                               value="0">

                        <div class="mt-3 flex flex-wrap gap-2">

                            <button type="button"
                                    onclick="document.getElementById('coverInput').click()"
                                    class="rounded-lg bg-[#D6AD60] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#B88A3B]">

                                انتخاب تصویر

                            </button>

                            <button type="button"
                                    id="removeCover"
                                    class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-100">

                                حذف تصویر

                            </button>

                        </div>

                        <p id="coverFileName" class="mt-2 text-xs text-[#948A7D]"></p>

                        <p class="mt-2 text-xs text-[#A99B88]">
                            حداکثر حجم تصویر: ۲ مگابایت
                        </p>

                    </div>

                </div>

            </div>


            {{-- اطلاعات متنی --}}
            <div class="mb-6 rounded-2xl border border-[#E9E1D5] bg-white p-5 md:p-6">

                <div class="mb-5">
                    <h2 class="font-bold text-[#29251F]">
                        محتوای بخش معرفی
                    </h2>

                    <p class="mt-1 text-xs text-[#948A7D]">
                        عنوان‌ها و توضیحات موردنظر را وارد کنید.
                    </p>
                </div>


                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- عنوان کوچک --}}
                    <div>
                        <label for="title"
                               class="mb-2 block text-sm font-semibold text-[#51483D]">
                            عنوان کوچک
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $data?->title) }}"
                               placeholder="مثلاً درباره ما"
                               class="w-full rounded-xl border border-[#E9E1D5] bg-[#FDFCF9] px-4 py-3 text-sm text-[#29251F] outline-none transition focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20">
                    </div>


                    {{-- عنوان اصلی --}}
                    <div>
                        <label for="main_title"
                               class="mb-2 block text-sm font-semibold text-[#51483D]">
                            عنوان اصلی
                        </label>

                        <input type="text"
                               name="main_title"
                               id="main_title"
                               value="{{ old('main_title', $data?->main_title) }}"
                               placeholder="عنوان اصلی بخش معرفی"
                               class="w-full rounded-xl border border-[#E9E1D5] bg-[#FDFCF9] px-4 py-3 text-sm text-[#29251F] outline-none transition focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20">
                    </div>


                    {{-- توضیحات --}}
                    <div class="md:col-span-2">

                        <label for="description"
                               class="mb-2 block text-sm font-semibold text-[#51483D]">
                            توضیحات
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="6"
                                  placeholder="توضیحات بخش معرفی را وارد کنید..."
                                  class="w-full resize-y rounded-xl border border-[#E9E1D5] bg-[#FDFCF9] px-4 py-3 text-sm leading-8 text-[#29251F] outline-none transition focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20">{{ old('description', $data?->description) }}</textarea>

                    </div>

                </div>

            </div>


            {{-- تنظیمات دکمه --}}
            <div class="mb-6 rounded-2xl border border-[#E9E1D5] bg-white p-5 md:p-6">

                <div class="mb-5">
                    <h2 class="font-bold text-[#29251F]">
                        تنظیمات دکمه
                    </h2>

                    <p class="mt-1 text-xs text-[#948A7D]">
                        متن و آدرس مقصد دکمه بخش معرفی را مشخص کنید.
                    </p>
                </div>


                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- متن دکمه --}}
                    <div>

                        <label for="buttonText"
                               class="mb-2 block text-sm font-semibold text-[#51483D]">
                            متن دکمه
                        </label>

                        <input type="text"
                               name="buttonText"
                               id="buttonText"
                               value="{{ old('buttonText', $data?->buttonText) }}"
                               placeholder="مثلاً مشاهده محصولات"
                               class="w-full rounded-xl border border-[#E9E1D5] bg-[#FDFCF9] px-4 py-3 text-sm text-[#29251F] outline-none transition focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20">

                    </div>


                    {{-- لینک دکمه --}}
                    <div>

                        <label for="buttonLink"
                               class="mb-2 block text-sm font-semibold text-[#51483D]">
                            لینک دکمه
                        </label>

                        <input type="text"
                               name="buttonLink"
                               id="buttonLink"
                               value="{{ old('buttonLink', $data?->buttonLink) }}"
                               placeholder="مثلاً /products"
                               dir="ltr"
                               class="w-full rounded-xl border border-[#E9E1D5] bg-[#FDFCF9] px-4 py-3 text-left text-sm text-[#29251F] outline-none transition focus:border-[#D6AD60] focus:ring-2 focus:ring-[#D6AD60]/20">

                    </div>

                </div>

            </div>


            {{-- دکمه ذخیره --}}
            <div class="flex justify-end">

                <button type="submit"
                        class="flex items-center gap-2 rounded-xl bg-[#B88A3B] px-8 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#9F742D]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>

                    ذخیره اطلاعات

                </button>

            </div>

        </form>

    </div>

</div>


{{-- اسکریپت پیش‌نمایش فایل‌ها --}}
<script>

    // عناصر مربوط به ویدیو
    const videoInput = document.getElementById('videoInput');
    const videoPreview = document.getElementById('videoPreview');
    const videoEmpty = document.getElementById('videoEmpty');
    const removeVideo = document.getElementById('removeVideo');
    const deleteVideo = document.getElementById('deleteVideo');
    const videoFileName = document.getElementById('videoFileName');

    let videoUrl = null;


    // نمایش ویدیوی قبلی
    @if($data?->video_path)

        videoPreview.src = "{{ asset('storage/' . $data->video_path) }}";

        videoPreview.classList.remove('hidden');
        videoEmpty.classList.add('hidden');
        removeVideo.classList.remove('hidden');

    @endif


    // انتخاب ویدیوی جدید
    videoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        // حذف آدرس پیش‌نمایش قبلی
        if (videoUrl) {
            URL.revokeObjectURL(videoUrl);
        }

        videoUrl = URL.createObjectURL(file);

        videoPreview.src = videoUrl;
        videoPreview.classList.remove('hidden');
        videoEmpty.classList.add('hidden');

        removeVideo.classList.remove('hidden');

        videoFileName.textContent = file.name;

        // چون فایل جدید انتخاب شده، درخواست حذف لغو می‌شود
        deleteVideo.value = '0';

    });


    // حذف ویدیو
    removeVideo.addEventListener('click', function () {

        videoInput.value = '';

        videoPreview.pause();
        videoPreview.removeAttribute('src');
        videoPreview.load();

        videoPreview.classList.add('hidden');
        videoEmpty.classList.remove('hidden');

        removeVideo.classList.add('hidden');

        videoFileName.textContent = '';

        deleteVideo.value = '1';

        if (videoUrl) {
            URL.revokeObjectURL(videoUrl);
            videoUrl = null;
        }

    });



    // عناصر مربوط به تصویر کاور
    const coverInput = document.getElementById('coverInput');
    const coverPreview = document.getElementById('coverPreview');
    const coverEmpty = document.getElementById('coverEmpty');
    const removeCover = document.getElementById('removeCover');
    const deleteCover = document.getElementById('deleteCover');
    const coverFileName = document.getElementById('coverFileName');

    let coverUrl = null;


    // نمایش تصویر کاور قبلی
    @if($data?->video_cover)

        coverPreview.src = "{{ asset('storage/' . $data->video_cover) }}";

        coverPreview.classList.remove('hidden');
        coverEmpty.classList.add('hidden');
        removeCover.classList.remove('hidden');

    @endif


    // انتخاب تصویر جدید
    coverInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        // حذف آدرس پیش‌نمایش قبلی
        if (coverUrl) {
            URL.revokeObjectURL(coverUrl);
        }

        coverUrl = URL.createObjectURL(file);

        coverPreview.src = coverUrl;

        coverPreview.classList.remove('hidden');
        coverEmpty.classList.add('hidden');

        removeCover.classList.remove('hidden');

        coverFileName.textContent = file.name;

        // لغو درخواست حذف قبلی
        deleteCover.value = '0';

    });


    // حذف تصویر کاور
    removeCover.addEventListener('click', function () {

        coverInput.value = '';

        coverPreview.removeAttribute('src');

        coverPreview.classList.add('hidden');
        coverEmpty.classList.remove('hidden');

        removeCover.classList.add('hidden');

        coverFileName.textContent = '';

        deleteCover.value = '1';

        if (coverUrl) {
            URL.revokeObjectURL(coverUrl);
            coverUrl = null;
        }

    });


    // آزادسازی آدرس فایل‌های موقت هنگام خروج از صفحه
    window.addEventListener('beforeunload', function () {

        if (videoUrl) {
            URL.revokeObjectURL(videoUrl);
        }

        if (coverUrl) {
            URL.revokeObjectURL(coverUrl);
        }

    });

</script>
@endsection
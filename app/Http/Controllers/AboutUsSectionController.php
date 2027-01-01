<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\aboutUsSection;
use App\Models\logo;

class AboutUsSectionController extends Controller
{

    // نمایش فرم ایجاد و ویرایش
    public function upsert()
    {
        $data = aboutUsSection::first();

        return view('admin.settings.aboutUs.homeSection.upsert', [
            'data' => $data,
            'logo' => logo::first()
        ]);
    }


    // قوانین اعتبارسنجی
    private function validation()
    {
        return [

            'video_path' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:51200'
            ],

            'video_cover' => [
                'nullable',
                'image',
                'max:2048'
            ],

            'title' => [
                'nullable',
                'string',
                'max:255'
            ],

            'main_title' => [
                'nullable',
                'string'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'buttonText' => [
                'nullable',
                'string'
            ],

            'buttonLink' => [
                'nullable',
                'string'
            ],

            'delete_video' => [
                'nullable',
                'boolean'
            ],

            'delete_cover' => [
                'nullable',
                'boolean'
            ]

        ];
    }


    // پیام‌های اعتبارسنجی
    private function message()
    {
        return [

            'video_path.file' => 'فایل انتخاب‌شده باید ویدیو باشد.',
            'video_path.mimes' => 'فرمت ویدیو باید MP4 یا WebM یا MOV باشد.',
            'video_path.max' => 'حجم ویدیو نباید بیشتر از ۵۰ مگابایت باشد.',

            'video_cover.image' => 'فایل کاور باید تصویر باشد.',
            'video_cover.max' => 'حجم تصویر کاور نباید بیشتر از ۲ مگابایت باشد.',

            'title.string' => 'عنوان باید متن باشد.',
            'title.max' => 'تعداد کاراکتر بیش از حد مجاز.',

            'main_title.string' => 'عنوان اصلی باید متن باشد.',
            'description.string' => 'توضیحات باید متن باشد.',

            'buttonText.string' => 'متن دکمه باید متن باشد.',
            'buttonLink.string' => 'لینک دکمه باید متن باشد.'

        ];
    }


    public function set(Request $request)
    {

        $validated = $request->validate(
            $this->validation(),
            $this->message()
        );


        $data = aboutUsSection::first();


        // اگر اطلاعات قبلی وجود نداشت، یک رکورد جدید بساز
        if (!$data) {
            $data = new aboutUsSection();
            $data->id = 1;
        }


        // نگهداری آدرس فایل‌های قبلی
        $oldVideo = $data->video_path;
        $oldCover = $data->video_cover;


        // آپلود ویدیو جدید
        if ($request->hasFile('video_path')) {

            $videoPath = $request->file('video_path')->store('videos', 'public');

            $data->video_path = $videoPath;

        }

        // حذف ویدیو
        elseif ($request->boolean('delete_video')) {

            $data->video_path = null;

        }


        // آپلود تصویر کاور جدید
        if ($request->hasFile('video_cover')) {

            $coverPath = $request->file('video_cover')->store('videos', 'public');

            $data->video_cover = $coverPath;

        }

        // حذف تصویر کاور
        elseif ($request->boolean('delete_cover')) {

            $data->video_cover = null;

        }


        // ذخیره اطلاعات متنی
        $data->title = $validated['title'] ?? null;

        $data->main_title = $validated['main_title'] ?? null;

        $data->description = $validated['description'] ?? null;

        $data->buttonText = $validated['buttonText'] ?? null;

        $data->buttonLink = $validated['buttonLink'] ?? null;

        if ($oldVideo && $oldVideo != $data->video_path) {
            Storage::disk('public')->delete($oldVideo);
        }

        if ($oldCover && $oldCover != $data->video_cover) {
            Storage::disk('public')->delete($oldCover);
        }

        // ذخیره اطلاعات در دیتابیس
        $data->save();


        // حذف ویدیوی قبلی در صورت تغییر یا حذف
        if ($oldVideo && $oldVideo != $data->video_path) {

            Storage::disk('public')->delete($oldVideo);

        }


        // حذف تصویر کاور قبلی در صورت تغییر یا حذف
        if ($oldCover && $oldCover != $data->video_cover) {

            Storage::disk('public')->delete($oldCover);

        }


        // بازگشت به صفحه با پیام موفقیت
        return redirect()->back()->with(
            'success',
            'اطلاعات بخش معرفی با موفقیت ذخیره شدند.'
        );

    }

}

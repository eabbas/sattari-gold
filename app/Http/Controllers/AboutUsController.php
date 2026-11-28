<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use App\Models\aboutUs;
use App\Models\aboutUsValue;
use App\Models\aboutUsGallery;
use App\Models\logo;
use Illuminate\Support\Facades\Storage;
use DB;
use Log;


class AboutUsController extends Controller{
    public function create(){
        $logo = logo::first();
        $aboutUs = aboutUs::latest()->first();
        $categories = category::with('products')->has('products')->get();
        if($aboutUs){
            $aboutUs->value;
            $aboutUs->gallery;
            return view('admin.settings.aboutUs.create' , ['logo' => $logo, 'categories' => $categories, 'aboutUs'=>$aboutUs]);
        }
        return view('admin.settings.aboutUs.create' , ['logo' => $logo, 'categories' => $categories]);
    }
    public function store(Request $request){
        if($request->create){
            $validated = $request->validate(
                [
                    'title' => ['required'],
                    'description' => ['nullable'],
                    'ourStory' => ['nullable'],
                    'video' => ['nullable'],
                    'cards' => ['nullable'],
                    'banners' => ['nullable'],
                ],
                [
                'title.required' => 'پر کردن این فیلد الزامی است.',
                ]
            );
        }
        $img_path=null;
        if (isset($request->video)) {
            $img_path = $request->file('video')->store('video', 'public');
        }
        $aboutUs=aboutUs::firstOrCreate(
            ['title'=>$request->title],
            [
            'title'=>$request->title,
            'description'=>$request->description,
            'ourStory'=>$request->ourStory,
            'video'=>$img_path
        ]);
        
        if(isset($request->cards) && count($request->cards) > 0){
            DB::table('about_us_values')->truncate();
            $files = Storage::disk('public')->files('aboutCards');
            Storage::disk('public')->delete($files);
            foreach($request->cards as $card){
                $path = null;
                if(isset($card['image'])){
                    $name = time()."_".$card['image']->getClientOriginalName();
                    $path = $card['image']->storeAs('aboutCards', $name, 'public');
                }
                $aboutValue = aboutUsValue::create([
                    'title'=>$card['title'],
                    'description'=>$card['description'],
                    'image'=>$path,
                    'about_us_id'=>$aboutUs->id
                ]);
            }
        }

        if(isset($request->banners) && count($request->banners) > 0){
            $rows = aboutUsGallery::where('flag', 1)->get();
            foreach($rows as $row){
                if($row->image){
                    Storage::disk('public')->delete($row->image);
                }
                $row->delete();
            }
            foreach($request->banners as $banner){
                $name = time()."_".$banner->getClientOriginalName();
                $path = $banner->storeAs('aboutGallery', $name, 'public');
                
                $aboutGallery = aboutUsGallery::create([
                    'image'=>$path,
                    'flag'=>1,
                    'about_us_id'=>$aboutUs->id
                ]);
            }
        }
        if(isset($request->gallery) && count($request->gallery) > 0){
            $rows = aboutUsGallery::where('flag', 0)->get();
            foreach($rows as $row){
                if($row->image){
                    Storage::disk('public')->delete($row->image);
                }
                $row->delete();
            }
            foreach($request->gallery as $gallery){
                $name = time()."_".$gallery->getClientOriginalName();
                $path = $gallery->storeAs('aboutGallery', $name, 'public');
                
                aboutUsGallery::create([
                    'image'=>$path,
                    'flag'=>0,
                    'about_us_id'=>$aboutUs->id
                ]);
            }
        }
        return redirect()->back()->with('success', 'درباره ما افزوده شد');
    }
    public function aboutUs()
    {
        $aboutUs=aboutUs::latest()->first();
        $logo = logo::first();
        $categories = category::with('products')->has('products')->get();
        if($aboutUs){
            $aboutUs->value;
            $aboutUs->gallery;
            
            return view('aboutUs', ['logo' => $logo, 'categories' => $categories, 'aboutUs'=>$aboutUs]);
        }
        return view('aboutUs', ['logo'=>$logo, 'categories'=>$categories]);
    }
    // public function edit(aboutUs $id){
    //     $id->value;
    //     $id->gallery;
    //     $logo = logo::first();
    //     $categories = category::with('products')->has('products')->get();
    //     return view('admin.settings.aboutUs.edit' , ['logo' => $logo, 'categories' => $categories, 'aboutUs'=>$id]);
    // }
    public function delete(Request $request){
        aboutUsGallery::find($request->id)->delete();
        return response()->json('ok');
    }
}

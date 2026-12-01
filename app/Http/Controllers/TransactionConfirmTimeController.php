<?php

namespace App\Http\Controllers;

use App\Models\logo;
use App\Models\transactionConfirmTime;
use Illuminate\Http\Request;

class TransactionConfirmTimeController extends Controller
{
    public function create()
    {
        $logo = logo::first();
        $time = transactionConfirmTime::first();
        // return $time;
        return view('admin.transactionConfirmTime.create', ['logo' => $logo, 'time' => $time]);
    }
    public function store(Request $request)
    {
        $request->validate(
            [
                'time' => ['required'],
            ],
            [
                'time.required' => 'پر کردن این فیلد الزامی است.',
            ]
        );
        transactionConfirmTime::updateOrCreate(
            ['id' => 1],
            [
                'time' => $request->time,
                'unit' => $request->unit
            ]
        );
        return redirect()->back()->with('success', 'زمان تایید معامله با موفقیت ثبت شد.');
    }
}

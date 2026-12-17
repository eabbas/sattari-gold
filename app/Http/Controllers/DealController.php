<?php

namespace App\Http\Controllers;

use App\Models\deal;
use App\Models\dealRange;
use App\Models\logo;
use App\Models\transaction;
use App\Models\User;
use App\Models\wallet;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\livePrice;
use App\Models\priceLine;
use App\Models\segment;
use App\Models\transactionConfirmTime;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    public function create(?User $user = null)
    {
        $user = $user ?? Auth::user();
        $logo = logo::first();
        $totalGoldWeight = 0;
        isset($user->wallet) ? $totalGoldWeight = $user->wallet->goldWeight : $totalGoldWeight = 0;
        $asset = 0;
        if ($user->wallet) {
            $asset = $user->wallet->asset;
        }
        $segment = segment::where('en_name', 'deal_create')->first();
        $messages = [];
        if ($segment) {
            $messages = Message::where('segment_id', $segment->id)->where('status', 1)->get();
        }
        $price = livePrice::first();
        if ($price) {
            if ($price->difference_type == 'line') {
                $line = priceLine::first();
                $buyDifference = $price->buy_difference * $line?->line_value;
                $price['buy_price'] = $price->price + $buyDifference;
                $sellDifference = $price->sell_difference * $line?->line_value;
                $price['sell_price'] = $price->price + $sellDifference;
            }
            if ($price->difference_type == 'percent') {
                $buyDifference = ($price->buy_difference / 100) * $price->price;
                $price['buy_price'] = $price->price + $buyDifference;
                $sellDifference = ($price->sell_difference / 100) * $price->price;
                $price['sell_price'] = $price->price + $sellDifference;
            }
        }
        $deals = deal::where('user_id', $user->id)->orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        $range = dealRange::first();
        return view('user.deal.create', ['asset' => $asset, 'totalGoldWeight' => $totalGoldWeight, 'logo' => $logo, "messages" => $messages, 'price' => $price, 'deals' => $deals, 'user' => $user, 'range' => $range]);
    }

    public function store(Request $request)
    {
        $dateTime = explode(' ', now());
        $dateJalali = verta($dateTime[0]);
        $date = explode(' ', $dateJalali);
        $date = implode('/', explode('-', $date[0]));
        $time = $dateTime[1];
        $action = $request->action;
        $calcBy = $request->calcBy;
        $input = $request->userInput;
        $output = $request->resultOutput;
        $description = $request->description;
        $goldPrice = $request->goldPrice;
        $userId = $request->input('userId', $request->userId);

        $wallet = Wallet::where('user_id', $userId)->first();

        if (!$wallet) {
            return redirect()->back()->with('failure', 'کیف پول یافت نشد.');
        }

        $amount = 0;
        $weight = 0;
        $cleanOutput = (float) str_replace(',', '', $output);

        if ($action == 'buy') {
            $buyPrice = 0;
            if ($calcBy == 'price') {
                $amount = (float) $input;
                $weight = $cleanOutput;
                $buyPrice = $input;
            } elseif ($calcBy == 'weight') {
                $weight = (float) $input;
                $amount = $cleanOutput;
                $buyPrice = $amount;
            }
            if ($wallet->asset < $amount) {
                return redirect()->back()->with('failure', 'موجودی کیف پول شما کافی نیست.');
            }

            $totalAsset = $wallet->asset - $amount;
            $totalGold = ($wallet->goldWeight ?? 0) + $weight;

            $transaction = transaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'date' => $date,
                'time' => $time,
                'type' => 'buy',
                'isApproved' => 0,
            ]);

            deal::create([
                'user_id' => $userId,
                'transaction_id' => $transaction->id,
                'goldWeight' => $weight,
                'goldPrice' => $goldPrice,
                'buyPrice' => $amount,
                'date' => $date,
                'time' => $time,
                'description' => $description
            ]);
            return redirect()->back()->with('success',  "معامله شما پس از تایید مدیریت ثبت خواهد شد.");
        }

        if ($action == 'sell') {
            if ($calcBy == 'price') {
                $amount = (float) $input;
                $weight = $cleanOutput;
            } elseif ($calcBy == 'weight') {
                $weight = (float) $input;
                $amount = $cleanOutput;
            }
            if (($wallet->goldWeight ?? 0) < $weight) {
                return redirect()->back()->with('failure', 'موجودی سپرده طلای شما کافی نیست.');
            }

            $transaction = transaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'date' => $date,
                'time' => $time,
                'type' => 'sell',
                'isApproved' => 0,
            ]);
            $newPrice = explode(',', $output);
            $newPrice = implode('', $newPrice);
            deal::create([
                'user_id' => $userId,
                'transaction_id' => $transaction->id,
                'goldWeight' => $weight,
                'goldPrice' => $goldPrice,
                'buyPrice' => $newPrice,
                'date' => $date,
                'time' => $time,
                'description' => $description
            ]);
            return redirect()->back()->with('success', "معامله شما پس از تایید مدیریت ثبت خواهد شد.");
        }

        return redirect()->back()->with('failure', 'عملیات نامعتبر است.');
    }

    public function list(User $user)
    {
        $logo = logo::first();
        $deals = deal::where('user_id', $user->id ?? Auth::id())->orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        return view('user.deal.myDeals', ['logo' => $logo, 'deals' => $deals, 'user' => $user]);
    }

    public function adminIndex()
    {
        $deals = deal::orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        foreach ($deals as $deal) {
            switch ($deal->isApproved) {
                case -1:
                    $deal->state = 'رد شده';
                    $deal->color = '#E85D5D';
                    break;
                case 0:
                    $deal->state = 'در انتظار';
                    $deal->color = '#F5A623';
                    break;
                case 1:
                    $deal->state = 'تایید شده';
                    $deal->color = '#18A878';
                    break;
            }
        }
        $logo = logo::first();
        $time = transactionConfirmTime::first();
        return view('admin.deal.index', ['logo' => $logo, 'deals' => $deals, 'time' => $time]);
    }

    public function reject(Request $request)
    {
        $deal = deal::find($request->dealId);
        $transaction = transaction::find($deal->transaction_id);
        $transaction->isApproved = -1;
        $deal->isApproved = -1;
        $transaction->save();
        $deal->save();
        return response()->json($request->all());
    }

    public function range()
    {
        $logo = logo::first();
        $setting = dealRange::first();
        return view('admin.deal.range', ['logo' => $logo, 'setting' => $setting]);
    }

    public function rangeUpdateOrCreate(Request $request)
    {
        dealRange::updateOrCreate(
            ['id' => 1],
            [
                'buyIsActive' => $request->buyIsActive ?? 0,
                'sellIsActive' => $request->sellIsActive ?? 0,
                'minBuyAmount' => $request->minBuyAmount,
                'maxBuyAmount' => $request->maxBuyAmount,
                'minSellAmount' => $request->minSellAmount,
                'maxSellAmount' => $request->maxSellAmount,
            ]
        );
        return redirect()->back()->with('success', 'تغییرات با موفقیت ذخیره شدند.');
    }

    public function confirm(deal $deal)
    {
        $transaction = transaction::find($deal->transaction_id);

        $wallet = Wallet::find($transaction->wallet_id);
        $amount = 0;
        $weight = 0;
        $amount = $deal->buyPrice;
        $weight = $deal->goldWeight;
        $totalAsset = $wallet->asset ?? 0;
        $totalGold = $wallet->goldWeight ?? 0;
        if ($transaction->type == 'buy') {

            $totalAsset = $wallet->asset - $amount;
            $totalGold = ($wallet->goldWeight ?? 0) + $weight;
        }
        if ($transaction->type == 'sell') {
            $totalAsset = $wallet->asset + $amount;
            $totalGold = ($wallet->goldWeight ?? 0) - $weight;
        }
        // dd($transaction , $deal, $wallet);   
        $wallet->update([
            'asset' => $totalAsset,
            'goldWeight' => $totalGold
        ]);
        $transaction->update(['isApproved' => 1, 'updated_at' => now()]);
        $deal->update(['isApproved' => 1, 'updated_at' => now()]);

        return to_route('deal.adminIndex');
    }
    public function cancel(Request $request)
    {
        $deal = deal::find($request->id);
        $deal->isApproved = -1;
        $deal->message = $request->message;
        $transaction = transaction::find($deal->transaction_id);
        $transaction->isApproved = -1;
        $transaction->save();
        $deal->save();
        return to_route('deal.adminIndex');
    }

    public function balance()
    {
        $logo = logo::first();
        $dateTime = explode(' ', now());
        $dateJalali = verta($dateTime[0]);
        $date = explode(' ', $dateJalali);
        $date = implode('/', explode('-', $date[0]));
        $time = $dateTime[1];
        $deals = deal::with('transaction')->where('isApproved', 1)->where('date', $date)->where('time', '<=', $time)->get();
        $bedTala = 0;
        $besTala = 0;
        $bedRial = 0;
        $besRial = 0;
        foreach ($deals as $deal) {
            if (!$deal->transaction) {
                continue;
            }
            if ($deal->transaction->type == "buy") {
                $bedTala += $deal->goldWeight;
                $besRial += $deal->buyPrice;
            }
            if ($deal->transaction->type == "sell") {
                $besTala += $deal->goldWeight;
                $bedRial += $deal->buyPrice;
            }
        }
        $greaterTala = null;
        $lesserTala = null;
        $typeTala = null;
        if ($bedTala > $besTala) {
            $greaterTala = $bedTala;
            $lesserTala = $besTala;
            $typeTala = 'bedehkar';
        }
        if ($bedTala < $besTala) {
            $greaterTala = $besTala;
            $lesserTala = $bedTala;
            $typeTala = 'bestankar';
        }
        $differenceTala = $greaterTala - $lesserTala;
        $greaterRial = null;
        $lesserRial = null;
        $typeRial = null;
        if ($bedRial > $besRial) {
            $greaterRial = $bedRial;
            $lesserRial = $besRial;
            $typeRial = 'bedehkar';
        }
        if ($bedRial < $besRial) {
            $greaterRial = $besRial;
            $lesserRial = $bedRial;
            $typeRial = 'bestankar';
        }
        $differenceRial = $greaterRial - $lesserRial;
        return view('admin.balance.index', ['logo' => $logo, 'deals' => $deals, 'differenceTala' => $differenceTala, 'typeTala' => $typeTala, 'differenceRial' => $differenceRial, 'typeRial' => $typeRial]);
    }
}

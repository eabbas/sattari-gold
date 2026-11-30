<?php

namespace App\Http\Controllers;

use App\Models\creditCard;
use App\Models\deal;
use App\Models\livePrice;
use App\Models\logo;
use App\Models\priceLine;
use App\Models\transaction;
use App\Models\transactionSetting;
use App\Models\User;
use App\Models\wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class WalletController extends Controller
{
    public function wallet(User $user)
    {
        $logo = logo::first();
        $setting = transactionSetting::first();
        $price = livePrice::first();
        $creditCard = CreditCard::where('active', 1)->orderByDesc('default')->get();
        if ($price) {
            if ($price->difference_type == 'line') {
                $line = priceLine::first();
                $buyDifference = $price->buy_difference * $line?->line_value;
                $price['buy_price'] = $price->price + $buyDifference;
            }
            if ($price->difference_type == 'percent') {
                $buyDifference = ($price->buy_difference / 100) * $price->price;
                $price['buy_price'] = $price->price + $buyDifference;
            }
        }
        $goldValue = $user->wallet->goldWeight * $price?->buy_price;
        return view('user.wallet.wallet', ['user' => $user, 'logo' => $logo, 'setting' => $setting, 'goldValue' => $goldValue, 'creditCard' => $creditCard]);
    }

    public function transactionRequest(Request $request)
    {
        $request->validate(
            [
                'transactionType' => ['required'],
            ],
            [
                'transactionType.required' => 'ابتدا نوع تراکنش خود را مشخص کنید.',
            ]
        );
        if ($request->transactionType == 'deposit') {
            return $this->deposit($request);
        }
        if ($request->transactionType == 'withdraw') {
            return $this->withdraw($request);
        }
    }

    // public function transactionRequestApi(Request $request)
    // {

    //     if ($request->transactionType == 'deposit') {
    //         return $this->depositApi($request);
    //     }
    //     if ($request->transactionType == 'withdraw') {
    //         return $this->withdrawApi($request);
    //     }
    // }

    // public function depositApi($request)
    // {
    //     $userId = $request->userId;
    //     $dateTime = explode(' ', now());
    //     $dateJalali = verta($dateTime[0]);
    //     $date = explode(' ', $dateJalali);
    //     $date = implode('/', explode('-', $date[0]));
    //     $time = $dateTime[1];
    //     if ($request['receipt']) {
    //         $receipt = $request->file('receipt')->getClientOriginalName();
    //         $receipt = $request->file('receipt')->storeAs('transactions', $receipt, 'public');
    //     } else {
    //         $receipt = null;
    //     }
    //     $wallet = wallet::where('user_id', $userId)->first();
    //     if (!$wallet) {
    //         $wallet = wallet::create([
    //             'user_id' => $userId,
    //             'asset' => 0
    //         ]);
    //     }
    //     transaction::create([
    //         'wallet_id' => $wallet['id'],
    //         'amount' => $request->fee,
    //         'type' => 'deposit',
    //         'isApproved' => 0,
    //         'receipt' => $receipt,
    //         'date' => $date,
    //         'time' => $time,
    //         'description' => $request->description
    //     ]);
    //     return response()->json(['message' => ' مبلغ ' . $request->fee . ' پس از تایید به کیف پول شما افزوده خواهد شد.']);
    // }

    // public function withdrawApi($request)
    // {
    //     $userId = $request->userId;
    //     $dateTime = explode(' ', now());
    //     $dateJalali = verta($dateTime[0]);
    //     $date = explode(' ', $dateJalali);
    //     $date = implode('/', explode('-', $date[0]));
    //     $time = $dateTime[1];
    //     $wallet = wallet::where('user_id', $userId)->first();
    //     $total = 0;
    //     if ($wallet) {
    //         $total = $wallet['asset'] - $request['fee'];
    //     }
    //     if (!$wallet || $total < 0) {
    //         return response()->json(['message' => 'موجودی کیف پول شما کافی نیست.']);
    //     }
    //     transaction::create([
    //         'wallet_id' => $wallet['id'],
    //         'amount' => $request->fee,
    //         'type' => 'withdraw',
    //         'date' => $date,
    //         'time' => $time,
    //         'isApproved' => 0
    //     ]);
    //     return response()->json(['message' =>  ' مبلغ ' . $request->fee . ' پس از تایید از کیف پول شما کسر خواهد شد. ']);
    // }

    public function deposit($request)
    {
        $userId = $request->userId;
        $request->validate(
            [
                'depositFee' => ['required'],
                'receipt' => ['required']
            ],
            [
                'depositFee.required' => 'لطفا مبلغ را وارد کنید.',
                'receipt.required' => 'تصویر رسید را بارگذاری کنید.'
            ]
        );
        $setting = transactionSetting::first();
        if ($setting) {
            if ($request->depositFee < $setting->minDepositAmount) {
                return redirect()->back()->with('failure', ' مبلغ واریزی بایداز ' . number_format($setting->minDepositAmount) . ' بیشتر باشد.');
            }
            if ($request->depositFee > $setting->maxDepositAmount) {
                return redirect()->back()->with('failure', ' مبلغ واریزی بایداز ' . number_format($setting->maxDepositAmount) . ' کمتر باشد.');
            }
        }
        $dateTime = explode(' ', now());
        $dateJalali = verta($dateTime[0]);
        $date = explode(' ', $dateJalali);
        $date = implode('/', explode('-', $date[0]));
        $time = $dateTime[1];
        if ($request['receipt']) {
            $receipt = $request->receipt->store('transactionImgs', 'public');
        } else {
            $receipt = null;
        }
        $wallet = wallet::where('user_id', $userId)->first();
        if (!$wallet) {
            $wallet = wallet::create([
                'user_id' => $userId,
                'asset' => 0
            ]);
        }
        transaction::create([
            'wallet_id' => $wallet['id'],
            'amount' => $request->depositFee,
            'type' => 'deposit',
            'isApproved' => 0,
            'receipt' => $receipt,
            'date' => $date,
            'time' => $time,
            'description' => $request->description
        ]);
        return redirect()->back()->with('success', ' مبلغ ' . $request->textFee . ' تومان پس از تایید به کیف پول شما افزوده خواهد شد.');
    }

    public function withdraw($request)
    {
        $userId = $request->userId;
        $request->validate(
            [
                'withdrawFee' => ['required']
            ],
            [
                'withdrawFee.required' => 'لطفا مبلغ را وارد کنید.',
            ]
        );
        $setting = transactionSetting::first();
        if ($setting) {
            if ($request->withdrawFee < $setting->minWithdrawAmount) {
                return redirect()->back()->with('failure', ' مبلغ برداشتی بایداز ' . number_format($setting->minWithdrawAmount) . ' بیشتر باشد.');
            }
            if ($request->withdrawFee > $setting->maxWithdrawAmount) {
                return redirect()->back()->with('failure', ' مبلغ برداشتی بایداز ' . number_format($setting->maxWithdrawAmount) . ' کمتر باشد.');
            }
        }
        $dateTime = explode(' ', now());
        $dateJalali = verta($dateTime[0]);
        $date = explode(' ', $dateJalali);
        $date = implode('/', explode('-', $date[0]));
        $time = $dateTime[1];
        $wallet = wallet::where('user_id', $userId)->first();
        $total = 0;
        if ($wallet) {
            $total = $wallet['asset'] - $request['withdrawFee'];
        }
        if (!$wallet || $total < 0) {
            return redirect()->back()->with('failure', 'موجودی کیف پول شما کافی نیست.');
        }
        transaction::create([
            'wallet_id' => $wallet['id'],
            'amount' => $request->withdrawFee,
            'type' => 'withdraw',
            'date' => $date,
            'time' => $time,
            'isApproved' => 0
        ]);
        return redirect()->back()->with('failure', ' مبلغ ' . $request->textFee . ' تومان پس از تایید از کیف پول شما کسر خواهد شد. ');
    }

    public function transactions(Request $request)
    {
        $user = User::find($request['user_id']);
        $user->walletTransactions;
        return response()->json($user);
    }

    public function transactionsList()
    {
        // $transactions = transaction::all();
        // $transactions = transaction::orderBy('date', 'desc')->orderBy('time', 'desc')->paginate(5);
        $transactions = transaction::orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        $logo = logo::first();
        foreach ($transactions as $transaction) {

            switch ($transaction->type) {
                case 'deposit':
                    $transaction->type = 'واریز';
                    $transaction->typeColor = '#3aae3f';
                    break;
                case 'withdraw':
                    $transaction->type = 'برداشت';
                    $transaction->typeColor = '#d23334';
                    break;
                case 'buy':
                    $transaction->type = 'خرید';
                    $transaction->typeColor = '#0867d5';
                    break;
                case 'sell':
                    $transaction->type = 'فروش';
                    $transaction->typeColor = '#e57200';
                    break;
            }
            switch ($transaction->isApproved) {
                case -1:
                    $transaction->stateTitle = 'رد شده';
                    $transaction->stateColor = '#d23334';
                    break;
                case 0:
                    $transaction->stateTitle = 'در انتظار';
                    $transaction->stateColor = '#6a6a6a';
                    break;
                case 1:
                    $transaction->stateTitle = 'تایید شده';
                    $transaction->stateColor = '#3aae3f';
                    break;
            }
            if (count($transaction->wallet->user->creditCards) > 0) {
                foreach ($transaction->wallet->user->creditCards as $creditCard) {
                    if ($creditCard->default == 1) {
                        $transaction->card = implode(' ', str_split($creditCard->card_number, 4));
                        // $transaction->card = $creditCard->card_number;
                        $transaction->shaba = implode(' ', str_split($creditCard->shaba_number, 4));
                        // $transaction->shaba = $creditCard->shaba_number;
                    }
                }
            }
        }
        return view('admin.transaction.transactionsList', ['logo' => $logo, 'transactions' => $transactions]);
    }

    public function userTransactions(User $user)
    {
        $transactions = $user->walletTransactions()->orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        $logo = logo::first();
        foreach ($transactions as $transaction) {

            switch ($transaction->type) {
                case 'deposit':
                    $transaction->type = 'واریز';
                    $transaction->typeColor = '#3aae3f';
                    break;
                case 'withdraw':
                    $transaction->type = 'برداشت';
                    $transaction->typeColor = '#d23334';
                    break;
                case 'buy':
                    $transaction->type = 'خرید';
                    $transaction->typeColor = '#0867d5';
                    break;
                case 'sell':
                    $transaction->type = 'فروش';
                    $transaction->typeColor = '#e57200';
                    break;
            }
            switch ($transaction->isApproved) {
                case -1:
                    $transaction->stateTitle = 'رد شده';
                    $transaction->stateColor = '#d23334';
                    break;
                case 0:
                    $transaction->stateTitle = 'در انتظار';
                    $transaction->stateColor = '#6a6a6a';
                    break;
                case 1:
                    $transaction->stateTitle = 'تایید شده';
                    $transaction->stateColor = '#3aae3f';
                    break;
            }
            if (count($transaction->wallet->user->creditCards) > 0) {
                foreach ($transaction->wallet->user->creditCards as $creditCard) {
                    if ($creditCard->default == 1) {
                        $transaction->card = implode(' ', str_split($creditCard->card_number, 4));
                        $transaction->shaba = implode(' ', str_split($creditCard->shaba_number, 4));
                    }
                }
            }
        }
        return view('user.transaction.single', ['logo' => $logo, 'transactions' => $transactions]);
    }

    public function submitChanges(Request $request)
    {
        $transactionId = $request->input('transactionId');
        $isApproved = $request->input('isApproved');

        $transaction = transaction::find($transactionId);
        $transaction->wallet->user;
        $transaction->isApproved = $isApproved;
        $transaction->save();
        if ($transaction['isApproved'] == 1) {
            if ($transaction['type'] == 'deposit') {
                $total = $transaction->amount;
                $wallet = wallet::find($transaction['wallet_id']);
                $total += $wallet['asset'];
                $wallet->asset = $total;
                $wallet->save();
            }
            if ($transaction['type'] == 'withdraw') {
                $wallet = wallet::find($transaction['wallet_id']);
                $total = 0;
                $total = $wallet['asset'] - $transaction['amount'];
                $wallet->asset = $total;
                $wallet->save();
            }
            if ($transaction['type'] == 'buy') {
                $transaction->deal->update(['isApproved' => $isApproved]);
            }
            if ($transaction['type'] == 'sell') {
                $transaction->deal->update(['isApproved' => $isApproved]);
            }
        }
        if ($transaction->isApproved == -1) {
            if ($transaction->type == 'buy') {
                $transaction->deal;
                $total = $transaction->amount;
                $wallet = wallet::find($transaction['wallet_id']);
                $weight = $transaction->deal->goldWeight;
                $total += $wallet['asset'];
                $weight -= $wallet->goldWeight;
                $wallet->asset = $total;
                $wallet->goldWeight = $weight;
                $wallet->save();
            }
            if ($transaction->type == 'sell') {
                $transaction->deal;
                $total = $transaction->amount;
                $wallet = wallet::find($transaction['wallet_id']);
                $weight = $transaction->deal->goldWeight;
                $total -= $wallet['asset'];
                $weight += $wallet->goldWeight;
                $wallet->asset = $total;
                $wallet->goldWeight = $weight;
                $wallet->save();
            }
        }
        $transaction->fullName = $transaction->wallet->user->name . ' ' . $transaction->wallet->user->family;
        $transaction->phoneNumber = $transaction->wallet->user->phoneNumber;
        switch ($transaction->type) {
            case 'deposit':
                $transaction->type = 'واریز';
                $transaction->typeColor = '#3aae3f';
                break;
            case 'withdraw':
                $transaction->type = 'برداشت';
                $transaction->typeColor = '#d23334';
                break;
            case 'buy':
                $transaction->type = 'خرید';
                $transaction->typeColor = '#0867d5';
                break;
            case 'sell':
                $transaction->type = 'فروش';
                $transaction->typeColor = '#e57200';
                break;
        }
        switch ($transaction->isApproved) {
            case -1:
                $transaction->stateTitle = 'رد شده';
                $transaction->stateColor = '#d23334';
                break;
            case 0:
                $transaction->stateTitle = 'در انتظار';
                $transaction->stateColor = '#6a6a6a';
                break;
            case 1:
                $transaction->stateTitle = 'تایید شده';
                $transaction->stateColor = '#3aae3f';
                break;
        }

        return response()->json($transaction);
    }

    public function popupWalletData(Request $request)
    {
        $user = User::find($request->userId);
        $user->wallet;
        return response()->json($user);
    }
}

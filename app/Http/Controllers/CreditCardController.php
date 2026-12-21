<?php

namespace App\Http\Controllers;

use Api\bankCardInfo;
use Api\CardMobileMatch;
use App\Models\creditCard;
use App\Models\logo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CreditCardController extends Controller
{
    public function create(?User $user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }
        $logo = logo::first();
        $users = null;
        if (Gate::allows('access', [['create_creditCard']])) {
            $creditCards = creditCard::all();
            $users = User::select('id', 'name', 'family')->where('isApproved', 1)->get();
        } else {
            $creditCards = creditCard::where('user_id', $user->id ?? Auth::id())->get();
        }
        return view('user.creditCard.create', ['logo' => $logo, 'creditCards' => $creditCards, 'user' => $user, 'users' => $users]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'card_number' => ['required', 'digits:16'],
            ],
            [
                'card_number.required' => ' شماره کارت را وارد کنید',
                'card_number.digits' => ' شماره کارت باید 16 رقمی باشد.',
            ]
        );
        $foundCard = creditCard::where('card_number', $request->card_number)->first();
        if ($foundCard) {
            return redirect()->back()->with('failure', 'شماره کارت وارد شده یک بار ثبت شده است.');
        }
        if (isset($request->forUser)) {
            $user = User::find($request->forUser);
        } else {
            $user = User::find($request->user_id);
        }
        $cardInfoResult = bankCardInfo::check($request->card_number);
        if ($cardInfoResult['data']['name'] != null) {
            $card_nationalCode_check = CardMobileMatch::check($user->phoneNumber, $request->card_number);
            if ($card_nationalCode_check['data']) {
                $cards = creditCard::where('user_id', $user->id)->get();
                if (isset($request->default)) {
                    foreach ($cards as $card) {
                        $card->default = 0;
                        $card->save();
                    }
                    creditCard::create([
                        'user_id' => $user->id,
                        'card_number' => $request->card_number,
                        'name' => $cardInfoResult['data']['name'],
                        'account_number' => $cardInfoResult['data']['accountNumber'],
                        'shaba_number' => $cardInfoResult['data']['iban'],
                        'default' => 1,
                        'active' => $request->active ?? 0,
                    ]);
                } else {
                    if (count($cards)) {
                        $default = 0;
                    } else {
                        $default = 1;
                    }
                    creditCard::create([
                        'user_id' => $user->id,
                        'card_number' => $request->card_number,
                        'name' => $cardInfoResult['data']['name'],
                        'account_number' => $cardInfoResult['data']['accountNumber'],
                        'shaba_number' => $cardInfoResult['data']['iban'],
                        'default' => $default,
                        'active' => $request->active ?? 0,
                    ]);
                }
                return redirect()->back()->with('success', 'شماره کارت وارد شده به لیست افزوده شد.');
            } else {
                return redirect()->back()->with('failure', 'شماره کارت وارد شده به نام صاحب حساب نیست.');
            }
        } else {
            return redirect()->back()->with('failure', 'شماره کارت وارد شده صحیح نمیباشد یا به شماره تلفن دیگری ثبت شده است.');
        }
    }
    public function update(Request $request)
    {
        if ($request->state == 'default') {
            $allCards = creditCard::where('user_id', $request->userId)->get();
            foreach ($allCards as $card) {
                if ($card->id != $request->cardId) {
                    $card->default = 0;
                }
                if ($card->id == $request->cardId) {
                    $card->default = 1;
                }
                $card->save();
            }
        }
        if ($request->state == 'active') {
            $card = creditCard::find($request->cardId);
            if ($card->active) {
                $card->active = 0;
            } else {
                $card->active = 1;
            }
            $card->save();
        }
        return response()->json();
    }
    public function delete(creditCard $creditCard)
    {
        $creditCard->delete();
        return redirect()->back()->with('failure', 'شماره کارت و اطلاعات آن حذف شد.');
    }
}

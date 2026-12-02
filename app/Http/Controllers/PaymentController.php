<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'amount'   => ['required', 'numeric', 'min:1'],
            'method'   => ['required', 'in:bank,card'],
            'pay_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $payment = Auth::user()->tenant->payments()->create([
            'amount'    => $data['amount'],
            'method'    => $data['method'],
            'paid_at'   => $data['pay_date'],
            'status'    => 'scheduled',
            'reference' => 'KH-' . strtoupper(Str::random(6)),
        ]);

        return back()->with('status', "Payment scheduled. Confirmation {$payment->reference}.");
    }

    public function history()
    {
        return response()->json(
            Auth::user()->tenant->payments()->latest('paid_at')->paginate(20)
        );
    }
}
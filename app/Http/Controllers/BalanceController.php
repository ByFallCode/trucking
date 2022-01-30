<?php

namespace App\Http\Controllers;

use App\Models\Load;
use App\Models\Truck;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    //

    public function balance()
    {
        $todayLoads = [];
        $paidLoads = [];
        $unpaidLoads = [];
        $oilChanges = [];

        $pendingbalance = Load::where('isBankPay', 0)->get();
        $availablebalance = Load::where('isBankPay', 1)->get();
        $unpaidLoads = Load::where('paid', 0)->get();
        $oilChanges = Truck::where('miles', '<=', 10)->get();

        return view('balance.index')->with(compact('availablebalance', 'pendingbalance'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Load;
use App\Models\Lumper;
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
        $sumpb = 0;
        foreach ($pendingbalance as $l) {
            $sumpb += $l->rate;
        }
        $availablebalance = Load::where('isBankPay', 1)->get();
        $sumab = 0;
        foreach ($availablebalance as $l) {
            $sumab += $l->rate;
        }
        $unpaidLoads = Load::where('paid', 0)->get();
        $oilChanges = Truck::where('miles', '<=', 10)->get();

        return view('balance.index')->with(compact('availablebalance', 'pendingbalance', 'sumpb', 'sumab'));
    }

    public function showLoad($id)
    {
        $load = Load::where('id', $id)->first();
        $driverPay = $load->driverPays[0];
        $lumpers = Lumper::where('load_id', $load->id)->get();
        $sumLumper = 0;
        foreach ($lumpers as $l) {
            $sumLumper += $l->lumper;
        }
        //dd($driverPay);

        return view("balance.showLoad")->with(compact('driverPay', 'load', 'lumpers', 'sumLumper'));
    }
}

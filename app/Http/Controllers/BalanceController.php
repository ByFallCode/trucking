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
        $pendingbalance = [];
        $availablebalance = [];

        $pendingbalance = Load::where('paid', 0)->get();
        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        $availablebalance = Load::where('paid', 1)->get();
        $sumab = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }
        }
        foreach ($availablebalance as $load) {
            $sumab -= $load->driverPays[0]->amount;
        }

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

    public function printLoad($id)
    {
        $load = Load::where('id', $id)->first();
        $driverPay = $load->driverPays[0];
        $lumpers = Lumper::where('load_id', $load->id)->get();
        $sumLumper = 0;
        foreach ($lumpers as $l) {
            $sumLumper += $l->lumper;
        }
        //dd($driverPay);

        return view("balance.printLoad")->with(compact('driverPay', 'load', 'lumpers', 'sumLumper'));
    }
}

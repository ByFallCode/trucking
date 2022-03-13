<?php

namespace App\Http\Controllers;

use App\Models\CarrierPay;
use App\Models\Carriers;
use App\Models\DriverPay;
use App\Models\Load;
use App\Models\Lumper;
use App\Models\Truck;
use Carbon\Carbon;
use Illuminate\Http\Request;
use function Symfony\Component\String\length;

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
        $driverPaysM = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }

            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if($driverPay != null) {
                    array_push($driverPays, $driverPay);
                }
            }

            foreach ($driverPays as $l) {
                $driverPaysM += $l->total;
            }
        }

        $carrierPays = CarrierPay::all();
        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        return view('balance.index')->with(compact('availablebalance', 'pendingbalance', 'sumpb', 'sumab'));
    }

    public function othersBalance()
    {
        $pendingbalance = [];
        $availablebalance = [];
        $driverPays = [];

        $arm = Carriers::where("name","ARM LOGISTICS")->first();


        $pendingbalance = Load::where('carrier_id', $arm->id)->where('paid', 0)->get();

        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        $availablebalance = Load::where('carrier_id', $arm->id)->where('paid', 1)->get();
        $availablebalanceM = 0;
        $sumab = 0;


        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }
        }

        $sumDriverPaids = 0;
        $sumInsurance = 0;
        if(count($driverPays) != 0) {
            foreach ($driverPays as $l) {
                $sumDriverPaids += $l->amount;
                $sumInsurance += $l->insurance;
            }
        }

        $driverPaysM = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if($driverPay != null) {
                    array_push($driverPays, $driverPay);
                }
                $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
                $availablebalanceM += $amount;
            }

            foreach ($driverPays as $l) {
                $driverPaysM += ($l->amount - $l->traillerPay - $l->insurance - $l->advance);
            }
        }

        $carrierPays = CarrierPay::where('balancePay', 'ARM LOGISTICS')->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        return view('balance.othersBalance')->with(compact('availablebalance', 'driverPaysM', 'carrierPays', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays',  'pendingbalance', 'sumpb', 'sumab'));
    }

    public function searchOthersBalanceBy2Date(Request $request)
    {

        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];

        $pendingbalance = [];
        $availablebalance = [];
        $driverPays = [];
        $arm = Carriers::where("name","ARM LOGISTICS")->first();

        $pendingbalance = Load::where('carrier_id', $arm->id)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->where('paid', 0)->get();

        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        $availablebalance = Load::where('carrier_id', $arm->id)
            ->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->where('paid', 1)->get();
        $availablebalanceM = 0;
        $sumab = 0;


        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }
        }

        $sumDriverPaids = 0;
        $sumInsurance = 0;
        if(count($driverPays) != 0) {
            foreach ($driverPays as $l) {
                $sumDriverPaids += $l->amount;
                $sumInsurance += $l->insurance;
            }
        }

        $driverPaysM = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)
                    ->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])
                    ->first();
                if($driverPay != null) {
                    array_push($driverPays, $driverPay);
                }
                $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
                $availablebalanceM += $amount;
            }

            foreach ($driverPays as $l) {
                $driverPaysM += $l->total;
            }
        }

        $carrierPays = CarrierPay::where('balancePay', 'ARM LOGISTICS')->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        return view('balance.othersBalance')->with(compact('availablebalance', 'first', 'second', 'driverPaysM', 'carrierPays', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays', 'pendingbalance', 'sumpb', 'sumab'));
    }


    public function k2mBalance()
    {
        $pendingbalance = [];
        $availablebalance = [];

        $k2m = Carriers::where("name","K2M")->first();

        $driverPays = [];

        /*
         * calcul of pending balance
         */

        $pendingbalance = Load::where('carrier_id', $k2m->id)->where('paid', 0)->get();
        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        /*
         * end of calcul of pending balance
         */

        /*
         * calcule of available balance
         */
        $availablebalance = Load::where('carrier_id', $k2m->id)->where('paid', 1)->get();
        $availablebalanceM = 0;
        $sumab = 0;

        $carrierPays = CarrierPay::where('balancePay', 'K2M')->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        $driverPaysM = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if($driverPay != null) {
                    array_push($driverPays, $driverPay);
                }
                $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
                $availablebalanceM += $amount;
            }

            foreach ($driverPays as $l) {
                $driverPaysM += $l->total;
            }
        }

        $sumDriverPaids = 0;
        $sumInsurance = 0;
        if(count($driverPays) != 0) {
            foreach ($driverPays as $l) {
                $sumDriverPaids += $l->total;
                $sumInsurance += $l->insurance;
            }
        }

        return view('balance.k2mBalance')->with(compact('availablebalance', 'driverPaysM', 'carrierPays', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays', 'pendingbalance', 'sumpb', 'sumab'));
    }
    public function searchK2MBalanceBy2Date(Request $request)
    {

        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];

        $pendingbalance = [];
        $availablebalance = [];

        $k2m = Carriers::where("name","K2M")->first();


        $driverPays = [];

        /*
         * calcul of pending balance
         */

        $pendingbalance = Load::where('carrier_id', $k2m->id)
            ->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])
            ->where('paid', 0)->get();
        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        /*
         * end of calcul of pending balance
         */

        /*
         * calcule of available balance
         */
        $availablebalance = Load::where('carrier_id', $k2m->id)
            ->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->where('paid', 1)->get();
        $availablebalanceM = 0;
        $sumab = 0;

        $carrierPays = CarrierPay::where('balancePay', 'K2M')->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        $driverPaysM = 0;
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if($driverPay != null) {
                    array_push($driverPays, $driverPay);
                }
                $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
                $availablebalanceM += $amount;
            }

            foreach ($driverPays as $l) {
                $driverPaysM += $l->total;
            }
        }

        $sumDriverPaids = 0;
        $sumInsurance = 0;
        if(count($driverPays) != 0) {
            foreach ($driverPays as $l) {
                $sumDriverPaids += $l->amount;
                $sumInsurance += $l->insurance;
            }
        }

        return view('balance.k2mBalance')->with(compact('availablebalance', 'first', 'second', 'driverPaysM', 'carrierPays', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays', 'pendingbalance', 'sumpb', 'sumab'));
    }

    public function showLoad($id)
    {
        $load = Load::where('id', $id)->first();
        //dd(count($load->driverPays));
        $driverPay = count($load->driverPays) > 0 ? $load->driverPays[0] : new DriverPay();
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
        //dd(count($load->driverPays));
        $driverPay = count($load->driverPays) > 0 ? $load->driverPays[0] : new DriverPay();
        $lumpers = Lumper::where('load_id', $load->id)->get();
        $sumLumper = 0;
        foreach ($lumpers as $l) {
            $sumLumper += $l->lumper;
        }
        //dd($driverPay);

        return view("balance.printLoad")->with(compact('driverPay', 'load', 'lumpers', 'sumLumper'));
    }

    public function inOutK2M($month = null)
    {

        if($month == 0 && $month != null) {
            $month = 12;
        } else {
            $month = $month%12;
        }

        if($month == null) {
            $month = Carbon::now()->month;
        }
        //in
        $sumIn = 0;
        $sumOut = 0;
        $lumpers = Lumper::whereMonth("created_at", $month)->get();
        $driverPays = DriverPay::whereMonth("created_at", $month)->get();
        $availablebalance = Load::whereMonth("created_at", $month)->where('carrier_id', 1)->where('paid', 1)->get();
        $carrierPays = CarrierPay::whereMonth("created_at", $month)->where('balancePay', 'K2M')->get();

        if (count($lumpers) != 0) {
            foreach ($lumpers as $l) {
                $sumIn += $l->lumper;
            }
        }
        if(count($driverPays) != 0) {
            foreach ($driverPays as $driverPay) {
                $sumOut += $driverPay->amount + $driverPay->insurance  + $driverPay->advance + $driverPay->fuel + $driverPay->trailerPay;
                $sumIn += $driverPay->detention;
            }
        }
        //dd($availablebalance);

        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumIn += $l->rate;
            }
        }

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumOut += $carrierPay->amount;
            }
        }

        return view("balance.inOutK2M")->with(compact('sumIn', 'carrierPays', 'month', 'sumOut', 'lumpers', 'driverPays', 'availablebalance', 'carrierPays'));
    }
    public function inOutARM($month = null)
    {

        if($month == 0 && $month != null) {
            $month = 12;
        } else {
            $month = $month%12;
        }

        if($month == null) {
            $month = Carbon::now()->month;
        }
        //in
        $sumIn = 0;
        $sumOut = 0;
        $lumpers = Lumper::whereMonth("created_at", $month)->get();
        $driverPays = DriverPay::whereMonth("created_at", $month)->get();
        $availablebalance = Load::whereMonth("created_at", $month)->where('carrier_id','!=', 1)->where('paid', 1)->get();
        $carrierPays = CarrierPay::whereMonth("created_at", $month)->where('balancePay', 'ARM LOGISTICS')->get();


        if (count($lumpers) != 0) {
            foreach ($lumpers as $l) {
                $sumIn += $l->lumper;
            }
        }
        if(count($driverPays) != 0) {
            foreach ($driverPays as $driverPay) {
                $sumOut += $driverPay->amount + $driverPay->insurance  + $driverPay->advance + $driverPay->fuel + $driverPay->trailerPay;
                $sumIn += $driverPay->detention;
            }
        }
        //dd($availablebalance);

        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumIn += $l->rate;
            }
        }

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumOut += $carrierPay->amount;
            }
        }

        return view("balance.inOutARM")->with(compact('sumIn', 'carrierPays',  'month', 'sumOut', 'lumpers', 'driverPays', 'availablebalance', 'carrierPays'));
    }
}

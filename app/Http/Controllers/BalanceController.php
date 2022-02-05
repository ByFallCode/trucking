<?php

namespace App\Http\Controllers;

use App\Models\CarrierPay;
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
        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }
            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if($driverPay != null) {
                    $sumab -= $driverPay->amount;
                }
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

        $pendingbalance = Load::where('carrier_id','!=', 1)->where('paid', 0)->get();

        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        $availablebalance = Load::where('carrier_id','!=', 1)->where('paid', 1)->get();
        $availablebalanceM = Load::where('carrier_id','!=', 1)->where('paid', 1)->sum('rate');
        $sumab = 0;


        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }


            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if ($driverPay != null) {
                    $sumab -= ($driverPay->amount);
                    $availablebalanceM -= ($driverPay->loadModel->rate*3)/100;
                    array_push($driverPays, $driverPay);
                }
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

        $carrierPays = CarrierPay::where('balancePay', 'others')->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
            }
        }

        return view('balance.othersBalance')->with(compact('availablebalance', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays',  'pendingbalance', 'sumpb', 'sumab'));
    }

    public function k2mBalance()
    {
        $pendingbalance = [];
        $availablebalance = [];

        $driverPays = [];


        $pendingbalance = Load::where('carrier_id', 1)->where('paid', 0)->get();
        $sumpb = 0;
        if (count($pendingbalance) != 0) {
            foreach ($pendingbalance as $l) {
                $sumpb += $l->rate;
            }
        }
        $availablebalance = Load::where('carrier_id', 1)->where('paid', 1)->get();
        $availablebalanceM = Load::where('carrier_id', 1)->where('paid', 1)->sum('rate');
        $sumab = 0;


        if (count($availablebalance) != 0) {
            foreach ($availablebalance as $l) {
                $sumab += $l->rate;
            }

            foreach ($availablebalance as $load) {
                $driverPay = DriverPay::where('load_id', $load->id)->first();
                if ($driverPay != null) {
                    $sumab -= ($driverPay->amount);
                    $availablebalanceM -= ($driverPay->loadModel->rate*3)/100;
                    array_push($driverPays, $driverPay);
                }
            }
        }


        $carrierPays = CarrierPay::where('balancePay', 'k2m')->get();

        if ($carrierPays != null) {
            foreach ($carrierPays as $carrierPay) {
                $sumab -= $carrierPay->amount;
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

        return view('balance.k2mBalance')->with(compact('availablebalance', 'sumInsurance', 'availablebalanceM', 'sumDriverPaids', 'driverPays', 'pendingbalance', 'sumpb', 'sumab'));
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
        $carrierPays = CarrierPay::whereMonth("created_at", $month)->where('balancePay', 'k2m')->get();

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
        $carrierPays = CarrierPay::whereMonth("created_at", $month)->where('balancePay', 'others')->get();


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

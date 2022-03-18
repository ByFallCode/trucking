<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLoadRequest;
use App\Http\Requests\UpdateLoadRequest;
use App\Models\CarrierPay;
use App\Models\Carriers;
use App\Models\Destination;
use App\Models\Driver;
use App\Models\DriverPay;
use App\Models\Load;
use App\Models\Lumper;
use App\Models\PickFrom;
use App\Models\Shipper;
use App\Models\Truck;
use App\Repositories\LoadRepository;
use App\Http\Controllers\AppBaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flash;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Response;
use function Symfony\Component\String\toString;

class LoadController extends AppBaseController
{
    /** @var  LoadRepository */
    private $loadRepository;

    public function __construct(LoadRepository $loadRepo)
    {
        $this->loadRepository = $loadRepo;
    }

    /**
     * Display a listing of the Load.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $all = "all";
        $loads = $this->loadRepository->all();
        return view('loads.index')
            ->with(compact('loads', 'all'));
    }


    /*
     *   -------------------------    begin report  -------------------------------
     */
    public function reports(Request $request)
    {
        $all = "all";
        $loads = Load::where('paid', 1)->get();
        $carrierPays = CarrierPay::all();
        $carrierEarns = 0;
        $driverPays = 0;
        $totalBankFee = 0;
        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $carrierEarns += $amount;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
        }

        /*
         * AAILABLE BALANCE CALCUL
         */
        $arm = Carriers::where("name","ARM LOGISTICS")->first();
        $k2m = Carriers::where("name","K2M")->first();
        $availablebalanceK2M = Load::where('carrier_id', $k2m->id)->where('paid', 1)->get();
        $availablebalanceARM = Load::where('carrier_id', $arm->id)->where('paid', 1)->get();
        $availablebalanceARMM = 0;
        $availablebalanceK2MM = 0;
        if (count($availablebalanceARM) != 0) {
            foreach ($availablebalanceARM as $load) {
                $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) * 3) / 100 - $load->driverPays->sum('total'));
                $availablebalanceARMM += $amount;
            }
        }

        if (count($availablebalanceK2M) != 0) {
            foreach ($availablebalanceK2M as $load) {
                $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) * 3) / 100 - $load->driverPays->sum('total'));
                $availablebalanceK2MM += $amount;
            }
        }

        /*
        * AAILABLE BALANCE CALCUL
        */

        return view('loads.reports')
            ->with(compact('loads', 'all', 'carrierPays', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }


    public function k2mReport(Request $request)
    {
        $k2m = Carriers::where("name","K2M")->first();
        $loads = Load::where('carrier_id', $k2m->id)->where('paid', 1)->get();
        $carrierPays = CarrierPay::where("balancePay", $k2m->name)->get();
        $driverPays = 0;
        $carrierEarns = 0;
        $totalBankFee = 0;

        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
            $carrierEarns += $amount;
        }

        return view('loads.reports')
            ->with(compact('loads', 'k2m', 'carrierPays', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }

    public function armReport(Request $request)
    {
        $arm = Carriers::where("name","ARM LOGISTICS")->first();
        $loads = Load::where('carrier_id', $arm->id)->where('paid', 1)->get();
        $carrierPays = CarrierPay::where("balancePay", $arm->name)->get();
        $driverPays = 0;
        $carrierEarns = 0;
        $totalBankFee = 0;

        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
            $carrierEarns += $amount;
        }

        return view('loads.reports')
            ->with(compact('loads', 'arm', 'carrierPays', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }

    public function searchRepostBy2Date(Request $request)
    {
        $all = "all";
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $driverPays = 0;
        $carrierEarns = 0;
        $totalBankFee = 0;

        $loads = Load::whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->where('paid', 1)->get();

        $carrierPays = CarrierPay::whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();

        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
            $carrierEarns += $amount;
        }

        return view('loads.reports')
            ->with(compact('loads','carrierPays', 'all', 'first', 'second', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }

    public function searchK2MRepostBy2Date(Request $request)
    {
        $k2m = Carriers::where("name","K2M")->first();
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $loads = Load::where('carrier_id', $k2m->id)->where('paid', 1)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        $carrierPays = CarrierPay::where('balancePay', $k2m->name)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        $driverPays = 0;
        $carrierEarns = 0;
        $totalBankFee = 0;

        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
            $carrierEarns += $amount;
        }

        return view('loads.reports')
            ->with(compact('loads','carrierPays', 'k2m', 'first', 'second', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }

    public function searchARMRepostBy2Date(Request $request)
    {
        $arm = Carriers::where("name","ARM LOGISTICS")->first();
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $loads = Load::where('carrier_id', $arm->id)->where('paid', 1)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        $carrierPays = CarrierPay::where('balancePay', $arm->name)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        $carrierEarns = 0;
        $driverPays = 0;
        $totalBankFee = 0;

        foreach ($loads as $load) {
            $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'));
            if(count($load->driverPays) > 0)
                $driverPays += $load->driverPays[0]->total;
            $totalBankFee +=(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100;
            $carrierEarns += $amount;
        }

        return view('loads.reports')
            ->with(compact('loads','carrierPays', 'arm', 'first', 'second', 'carrierEarns', 'driverPays', 'totalBankFee'));
    }


    /*
        *   -------------------------    end report  -------------------------------
        */

    public function searchLoadBy2Date(Request $request)
    {
        $all = "all";
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];

        $loads = Load::whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        return view('loads.index')
            ->with(compact('loads', 'all', 'first', 'second'));
    }

    public function k2mLoads(Request $request)
    {
        $k2m = Carriers::where("name","K2M")->first();
        $loads = Load::where('carrier_id', $k2m->id)->get();
        return view('loads.index')
            ->with(compact('loads', 'k2m'));
    }

    public function searchK2MLoadBy2Date(Request $request)
    {
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];

        $k2m = Carriers::where("name","K2M")->first();
        $loads = Load::where('carrier_id', $k2m->id)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        return view('loads.index')
            ->with(compact('loads', 'k2m', 'first', 'second'));
    }

    public function armLoads(Request $request)
    {
        $arm = Carriers::where("name","ARM LOGISTICS")->first();
        $loads = Load::where('carrier_id', $arm->id)->get();
        return view('loads.index')->with(compact('loads', 'arm'));
    }

    public function searchARMLoadBy2Date(Request $request)
    {
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $arm = Carriers::where("name","ARM LOGISTICS")->first();
        $loads = Load::where('carrier_id', $arm->id)->whereBetween('created_at', [\Carbon\Carbon::create($first), \Illuminate\Support\Carbon::create($second)])->get();
        return view('loads.index')->with(compact('loads', 'arm', 'first', 'second'));
    }

    /**
     * Show the form for creating a new Load.
     *
     * @return Response
     */
    public function create()
    {
        $loadType = ['entry' => 'entry', 'return' => 'return'];
        $loadType = [null => '- Choose -'] + $loadType;

        $paid = ['0' => 'No', '1' => 'Yes'];

        $paymentMethod = ['miles' => 'miles', 'load' => 'load', 'percent' => 'percent'];
        $paymentMethod = [null => '- Choose -'] + $paymentMethod;

        $shippers = Shipper::orderBy('customerName', 'desc')->get();

        $pickFroms = PickFrom::orderBy('name', 'desc')->get();

        $trucks = Truck::orderBy('miles', 'desc')->get();

        $destinations = Destination::orderBy('name', 'desc')->get();

        $drivers = Driver::orderBy('firstName', 'desc')->get();

        $carriers = Carriers::all();

        return view('loads.create')->with(compact('carriers', 'loadType', 'paid', 'trucks', 'paymentMethod', 'shippers', 'drivers', 'destinations', 'pickFroms'));
    }

    /**
     * Store a newly created Load in storage.
     *
     * @param CreateLoadRequest $request
     *
     * @return Response
     */
    public function store(CreateLoadRequest $request)
    {
        $input = $request->all();

        if ($this->ifExist($request->loadNumber)) {
            Flash::error('Load with this load number is already saved');

            return redirect()->back()->withInput($input);
        }

        //dd($request);

        $load = $this->loadRepository->create($input);

        if ($request->file('rateConfirmation')) {
            $rateConfirmation = $request->file('rateConfirmation');
            $current = Carbon::now()->format('YmdHs');
            $name = $rateConfirmation->getClientOriginalName();
            $rateConfirmation->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->rateConfirmation = $path;
            $load->save();
        }

        if ($request->file('buildOfLoading')) {
            $buildOfLoading = $request->file('buildOfLoading');
            $current = Carbon::now()->format('YmdHs');
            $name = $buildOfLoading->getClientOriginalName();
            $buildOfLoading->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->buildOfLoading = $path;
            $load->save();
        }

        if ($request->file('invoice')) {
            $invoice = $request->file('invoice');
            $current = Carbon::now()->format('YmdHs');
            $name = $invoice->getClientOriginalName();
            $invoice->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->invoice = $path;
            $load->save();
        }

        if($request->truck_id != null && $request->miles != null) {
            $truck = Truck::where('id', $request->truck_id)->first();
            $truck->miles -= $request->miles;
            $truck->save();
        }

        Flash::success('Load saved successfully.');

        return redirect(route('loads.index'));
    }

    /**
     * Display the specified Load.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        $driverPaysM = 0;

        $lumpers = $load->lumpers->sum('lumper');

        return view('loads.show')->with(compact('load', 'lumpers', 'driverPaysM'));
    }

    public function printLoad($id)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        $lumpers = $load->lumpers->sum('lumper');


        return view('loads.printLoad')->with('load', $load)->with("lumpers", $lumpers);
    }

    /**
     * Show the form for editing the specified Load.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id, Request $request)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        $carriers = Carriers::all();

        $loadType = ['entry' => 'entry', 'return' => 'return'];
        $loadType = [null => '- Choose -'] + $loadType;

        $paymentMethod = ['miles' => 'miles', 'load' => 'load', 'percent' => 'percent'];
        $paymentMethod = [null => '- Choose -'] + $paymentMethod;

        $shippers = Shipper::orderBy('customerName', 'desc')->get();

        $pickFroms = PickFrom::orderBy('name', 'desc')->get();

        $trucks = Truck::orderBy('miles', 'desc')->get();

        $destinations = Destination::orderBy('name', 'desc')->get();

        $drivers = Driver::orderBy('firstName', 'desc')->get();

        $paid = ['0' => 'No', '1' => 'Yes'];

        return view('loads.edit')->with('load', $load)->with(compact('carriers','loadType', 'paid', 'trucks', 'paymentMethod', 'shippers', 'drivers', 'destinations', 'pickFroms'));;
    }

    /**
     * Update the specified Load in storage.
     *
     * @param int $id
     * @param UpdateLoadRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateLoadRequest $request)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        $load = $this->loadRepository->update($request->all(), $id);

        if ($request->file('rateConfirmation')) {
            $rateConfirmation = $request->file('rateConfirmation');
            $current = Carbon::now()->format('YmdHs');
            $name = $rateConfirmation->getClientOriginalName();
            $rateConfirmation->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->rateConfirmation = $path;
            $load->save();
        }

        if ($request->file('buildOfLoading')) {
            $buildOfLoading = $request->file('buildOfLoading');
            $current = Carbon::now()->format('YmdHs');
            $name = $buildOfLoading->getClientOriginalName();
            $buildOfLoading->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->buildOfLoading = $path;
            $load->save();
        }

        if ($request->file('invoice')) {
            $invoice = $request->file('invoice');
            $current = Carbon::now()->format('YmdHs');
            $name = $invoice->getClientOriginalName();
            $invoice->move("fichiers", $name);
            $path = "fichiers/".$name;
            $load->invoice = $path;
            $load->save();
        }


        Flash::success('Load updated successfully.');

        return redirect(route('loads.index'));
    }

    /**
     * Remove the specified Load from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        $lumpers = Lumper::where('load_id', $load->id)->get();
        //dd($lumpers);
        if (count($lumpers) > 0) {
            foreach ($lumpers as $l) {
                Lumper::find($l->id)->forceDelete();
            }
        }
        $driverPays = DriverPay::where('load_id', $load->id)->get();
        if (count($driverPays) > 0) {
            foreach ($driverPays as $l) {
                DriverPay::find($l->id)->forceDelete();
            }
        }

        $load->forceDelete();

        //$this->loadRepository->find($id)->forceDelete();



        Flash::success('Load deleted successfully.');

        return redirect(route('loads.index'));
    }

    public function ifExist($loadNumber)
    {
        $load = Load::where('loadNumber', $loadNumber)->first();
        //dd($load);
        if($load != null)
            return true;
        else
            return false;
    }
}

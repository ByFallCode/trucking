<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDriverPayRequest;
use App\Http\Requests\UpdateDriverPayRequest;
use App\Models\DriverPay;
use App\Models\Load;
use App\Models\Lumper;
use App\Repositories\DriverPayRepository;
use App\Http\Controllers\AppBaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flash;
use Response;

class DriverPayController extends AppBaseController
{
    /** @var  DriverPayRepository */
    private $driverPayRepository;

    public function __construct(DriverPayRepository $driverPayRepo)
    {
        $this->driverPayRepository = $driverPayRepo;
    }

    /**
     * Display a listing of the DriverPay.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $driverPays = $this->driverPayRepository->all();

        $unPayDriverLoads = Load::where('isPayDriver', 0)->get();

        return view('driver_pays.index')
            ->with(compact('driverPays', 'unPayDriverLoads'));
    }

    public function listeDriverPay(Request $request)
    {
        $driverPays = $this->driverPayRepository->all();

        foreach ($driverPays as $d) {
            $lumpers = Lumper::where('load_id', $d->loadModel->id)->get();
            foreach ($lumpers as $l) {
                $d->loadModel->rate -= $l->lumper;
            }
        }

        $unPayDriverLoads = Load::all();

        return view('driver_pays.listeDriverPay')
            ->with(compact('driverPays', 'unPayDriverLoads'));
    }

    public function searchDriverPayBy2Date(Request $request)
    {
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $driverPays = DriverPay::whereBetween('created_at', [Carbon::create($first), Carbon::create($second)])->get();

        foreach ($driverPays as $d) {
            $lumpers = Lumper::where('load_id', $d->loadModel->id)->get();
            foreach ($lumpers as $l) {
                $d->loadModel->rate -= $l->lumper;
            }
        }

        $unPayDriverLoads = Load::all();

        return view('driver_pays.listeDriverPay')
            ->with(compact('driverPays', 'unPayDriverLoads', 'first', 'second'));
    }

    /**
     * Show the form for creating a new DriverPay.
     *
     * @return Response
     */
    public function create()
    {
        return view('driver_pays.create');
    }

    public function addDriverPay($id)
    {
        $load = Load::where('id', $id)->first();
        $lumpers = Lumper::where('load_id', $load->id)->get();
        foreach ($lumpers as $l) {
            $load->rate -= $l->lumper;
        }

        //dd($load);
        $paymentMethod = ['miles' => 'miles', 'load' => 'load', 'percent' => '%'];
        $paymentMethod = [null => '- Choose -'] + $paymentMethod;
        return view('driver_pays.addDriverPay')->with(compact('load', 'paymentMethod'));
    }

    /**
     * Store a newly created DriverPay in storage.
     *
     * @param CreateDriverPayRequest $request
     *
     * @return Response
     */
    public function store(CreateDriverPayRequest $request)
    {

        $input = $request->all();

        //dd($request);

        if($request->load_id != null) {
            $load = Load::where('id', $request->load_id)->first();
            $load->isPayDriver = 1;
            $load->save();
        }

        $driverPay = $this->driverPayRepository->create($input);


        if($request->paymentMethod == "load") {
            $driverPay->amount = $request->amount;
        }
        if($request->paymentMethod == "miles") {
            $driverPay->amount = $request->amount * $request->miles;
        }
        if($request->paymentMethod == "percent") {
            $driverPay->amount = ($request->amount * $request->rate)/100;
        }
        $driverPay->amount += $request->detention;
        $driverPay->save();

        Flash::success('Driver Pay saved successfully.');

        return redirect(route('listeDriverPay'));
    }

    /**
     * Display the specified DriverPay.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $driverPay = $this->driverPayRepository->find($id);

        if (empty($driverPay)) {
            Flash::error('Driver Pay not found');

            return redirect(route('driverPays.index'));
        }

        return view('driver_pays.show')->with('driverPay', $driverPay);
    }

    /**
     * Show the form for editing the specified DriverPay.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $driverPay = $this->driverPayRepository->find($id);

        if (empty($driverPay)) {
            Flash::error('Driver Pay not found');

            return redirect(route('driverPays.index'));
        }

        if($driverPay->paymentMethod == "load") {
            $driverPay->amount = $driverPay->loadModel->amount;
        }
        if($driverPay->paymentMethod == "miles") {
            $driverPay->amount = $driverPay->amount / $driverPay->loadModel->miles;
        }
        if($driverPay->paymentMethod == "percent") {
            $driverPay->amount = ($driverPay->amount / $driverPay->loadModel->rate)*100;
        }
        $driverPay->amount += $driverPay->detention;

        $paymentMethod = ['miles' => 'miles', 'load' => 'load', 'percent' => '%'];
        $paymentMethod = [null => '- Choose -'] + $paymentMethod;


        return view('driver_pays.edit')->with(compact('driverPay', 'paymentMethod'));
    }

    /**
     * Update the specified DriverPay in storage.
     *
     * @param int $id
     * @param UpdateDriverPayRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateDriverPayRequest $request)
    {
        $driverPay = $this->driverPayRepository->find($id);

        if (empty($driverPay)) {
            Flash::error('Driver Pay not found');

            return redirect(route('driverPays.index'));
        }

        $driverPay = $this->driverPayRepository->update($request->all(), $id);


        if($request->paymentMethod == "load") {
            $driverPay->amount = $request->amount;
        }
        if($request->paymentMethod == "miles") {
            $driverPay->amount = $request->amount * $request->miles;
        }
        if($request->paymentMethod == "percent") {
            $driverPay->amount = ($request->amount * $request->rate)/100;
        }
        //$driverPay->amount += $request->detention;
        $driverPay->save();


        Flash::success('Driver Pay updated successfully.');

        return redirect(route('driverPays.index'));
    }

    /**
     * Remove the specified DriverPay from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $driverPay = $this->driverPayRepository->find($id);

        if (empty($driverPay)) {
            Flash::error('Driver Pay not found');

            return redirect(route('driverPays.index'));
        }

        $this->driverPayRepository->delete($id);

        Flash::success('Driver Pay deleted successfully.');

        return redirect(route('driverPays.index'));
    }
}

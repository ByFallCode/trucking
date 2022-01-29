<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDriverPayRequest;
use App\Http\Requests\UpdateDriverPayRequest;
use App\Models\Load;
use App\Repositories\DriverPayRepository;
use App\Http\Controllers\AppBaseController;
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

        $unPayDriverLoads = Load::all();

        return view('driver_pays.listeDriverPay')
            ->with(compact('driverPays', 'unPayDriverLoads'));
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
        $paymentMethod = ['miles' => 'miles', 'load' => 'load', 'percent' => 'percent'];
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

        if($request->load_id != null) {
            $load = Load::where('id', $request->load_id)->first();
            $load->isPayDriver = 1;
            $load->save();
        }

        $driverPay = $this->driverPayRepository->create($input);

        Flash::success('Driver Pay saved successfully.');

        return redirect(route('driverPays.index'));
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

        return view('driver_pays.edit')->with('driverPay', $driverPay);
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

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCarrierPayRequest;
use App\Http\Requests\UpdateCarrierPayRequest;
use App\Models\CarrierPay;
use App\Models\Carriers;
use App\Models\DriverPay;
use App\Repositories\CarrierPayRepository;
use App\Http\Controllers\AppBaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flash;
use Response;

class CarrierPayController extends AppBaseController
{
    /** @var  CarrierPayRepository */
    private $carrierPayRepository;

    public function __construct(CarrierPayRepository $carrierPayRepo)
    {
        $this->carrierPayRepository = $carrierPayRepo;
    }

    /**
     * Display a listing of the CarrierPay.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function searchCarrierPayBy2Date(Request $request)
    {
        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $carrierPays = CarrierPay::whereBetween('created_at', [Carbon::create($first), Carbon::create($second)])->get();


        return view('carrier_pays.index')
            ->with(compact('first', 'second', 'carrierPays'));
    }

    public function index(Request $request)
    {
        $carrierPays = $this->carrierPayRepository->all();

        return view('carrier_pays.index')
            ->with('carrierPays', $carrierPays);
    }

    /**
     * Show the form for creating a new CarrierPay.
     *
     * @return Response
     */
    public function create()
    {
        $carriers = Carriers::pluck("name", "id")->all();
        $carriers = [null => '- Choose -'] + $carriers;

        $paymentType = ['advance'=>'advance', 'toPay'=>'toPay'];
        $paymentType = [null => '- Choose -'] + $paymentType;

        $balancePay = [null => '- Choose -', 'k2m' => 'k2m', 'others' => 'ARM'];

        return view('carrier_pays.create')->with(compact('carriers', 'balancePay', 'paymentType'));
    }

    /**
     * Store a newly created CarrierPay in storage.
     *
     * @param CreateCarrierPayRequest $request
     *
     * @return Response
     */
    public function store(CreateCarrierPayRequest $request)
    {
        $input = $request->all();

        $carrierPay = $this->carrierPayRepository->create($input);

        Flash::success('Carrier Pay saved successfully.');

        return redirect(route('carrierPays.index'));
    }

    /**
     * Display the specified CarrierPay.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $carrierPay = $this->carrierPayRepository->find($id);

        if (empty($carrierPay)) {
            Flash::error('Carrier Pay not found');

            return redirect(route('carrierPays.index'));
        }

        return view('carrier_pays.show')->with('carrierPay', $carrierPay);
    }

    /**
     * Show the form for editing the specified CarrierPay.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $carrierPay = $this->carrierPayRepository->find($id);

        if (empty($carrierPay)) {
            Flash::error('Carrier Pay not found');

            return redirect(route('carrierPays.index'));
        }
        $carriers = Carriers::pluck("name", "id")->all();
        $carriers = [null => '- Choose -'] + $carriers;

        $paymentType = ['advance'=>'advance', 'toPay'=>'toPay'];
        $paymentType = [null => '- Choose -'] + $paymentType;

        $balancePay = ['k2m' => 'K2M', 'others' => 'ARM'];
        $balancePay = [null => '- Choose -'] + $balancePay;

        return view('carrier_pays.edit')->with(compact('carriers', 'balancePay', 'paymentType'))->with('carrierPay', $carrierPay);
    }

    /**
     * Update the specified CarrierPay in storage.
     *
     * @param int $id
     * @param UpdateCarrierPayRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateCarrierPayRequest $request)
    {
        $carrierPay = $this->carrierPayRepository->find($id);

        if (empty($carrierPay)) {
            Flash::error('Carrier Pay not found');

            return redirect(route('carrierPays.index'));
        }

        $carrierPay = $this->carrierPayRepository->update($request->all(), $id);

        Flash::success('Carrier Pay updated successfully.');

        return redirect(route('carrierPays.index'));
    }

    /**
     * Remove the specified CarrierPay from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $carrierPay = $this->carrierPayRepository->find($id);

        if (empty($carrierPay)) {
            Flash::error('Carrier Pay not found');

            return redirect(route('carrierPays.index'));
        }

        $this->carrierPayRepository->delete($id);

        Flash::success('Carrier Pay deleted successfully.');

        return redirect(route('carrierPays.index'));
    }
}

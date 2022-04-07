<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\CarrierPay;
use App\Models\DriverPay;
use App\Models\Load;
use App\Models\Truck;
use App\Repositories\DriverRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Illuminate\Support\Carbon;
use Response;
use Symfony\Component\Console\Input\Input;

class DriverController extends AppBaseController
{
    /** @var  DriverRepository */
    private $driverRepository;

    public function __construct(DriverRepository $driverRepo)
    {
        $this->driverRepository = $driverRepo;
    }

    /**
     * Display a listing of the Driver.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $drivers = $this->driverRepository->all();

        return view('drivers.index')
            ->with('drivers', $drivers);
    }

    /**
     * Show the form for creating a new Driver.
     *
     * @return Response
     */
    public function create()
    {
        $trucks = Truck::pluck('truckName', 'id')->all();
        $trucks = [null => '- Choose -'] + $trucks;
        return view('drivers.create')->with(compact('trucks'));
    }

    public function createNewDriver()
    {
        $trucks = Truck::pluck('truckName', 'id')->all();
        $trucks = [null => '- Choose -'] + $trucks;
        return view('drivers.createNewDriver')->with(compact('trucks'));
    }

    /**
     * Store a newly created Driver in storage.
     *
     * @param CreateDriverRequest $request
     *
     * @return Response
     */
    public function store(CreateDriverRequest $request)
    {
        $input = $request->all();

        $driver = $this->driverRepository->create($input);

        /*
         * Save file
         */

        if ($request->file('driverLicense')) {
            $driverLicense = $request->file('driverLicense');
            $current = \Carbon\Carbon::now()->format('YmdHs');
            $name = $driverLicense->getClientOriginalName();
            $driverLicense->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->driverLicense = $path;
            $driver->save();
        }

        if ($request->file('SSC')) {
            $SSC = $request->file('SSC');
            $current = Carbon::now()->format('YmdHs');
            $name = $SSC->getClientOriginalName();
            $SSC->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->SSC = $path;
            $driver->save();
        }

        if ($request->file('medicalCard')) {
            $medicalCard = $request->file('medicalCard');
            $current = Carbon::now()->format('YmdHs');
            $name = $medicalCard->getClientOriginalName();
            $medicalCard->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->medicalCard = $path;
            $driver->save();
        }

        if ($request->file('MVR')) {
            $MVR = $request->file('MVR');
            $current = Carbon::now()->format('YmdHs');
            $name = $MVR->getClientOriginalName();
            $MVR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->MVR = $path;
            $driver->save();
        }
        /*
         * end save file
         */


        Flash::success('Driver saved successfully.');

        return redirect(route('drivers.index'));
    }

    public function saveNewDriver(CreateDriverRequest $request)
    {
        $input = $request->all();

        $driver = $this->driverRepository->create($input);

        /*
         * Save file
         */

        if ($request->file('driverLicense')) {
            $driverLicense = $request->file('driverLicense');
            $current = \Carbon\Carbon::now()->format('YmdHs');
            $name = $driverLicense->getClientOriginalName();
            $driverLicense->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->driverLicense = $path;
            $driver->save();
        }

        if ($request->file('SSC')) {
            $SSC = $request->file('SSC');
            $current = Carbon::now()->format('YmdHs');
            $name = $SSC->getClientOriginalName();
            $SSC->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->SSC = $path;
            $driver->save();
        }

        if ($request->file('medicalCard')) {
            $medicalCard = $request->file('medicalCard');
            $current = Carbon::now()->format('YmdHs');
            $name = $medicalCard->getClientOriginalName();
            $medicalCard->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->medicalCard = $path;
            $driver->save();
        }

        if ($request->file('MVR')) {
            $MVR = $request->file('MVR');
            $current = Carbon::now()->format('YmdHs');
            $name = $MVR->getClientOriginalName();
            $MVR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->MVR = $path;
            $driver->save();
        }
        /*
         * end save file
         */

        Flash::success('Driver saved successfully.');

        $drivers = $this->driverRepository->all();

        return response()->json(['drivers' => $drivers, 'driver' => $driver->id]);
    }

    /**
     * Display the specified Driver.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $driver = $this->driverRepository->find($id);

        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        $loads = Load::where("driver_id", $driver->id)
            ->where('isPayDriver', 0)
            ->whereBetween('created_at', [$start, $end])->get();

        $loads = Load::where("driver_id", $driver->id)->where('isPayDriver', 0)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->get();

        $paidLoads = Load::where("driver_id", $driver->id)->where('isPayDriver', 1)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->get();

        $sumDP = 0;
        $driverPays = [];
        //dd($loads);
        foreach ($paidLoads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        foreach ($loads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        //dd($driverPays);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        return view('drivers.show')->with(compact('driver', 'start', 'end', 'sumDP', 'loads', 'driverPays'));
    }

    public function searchDriverBy2Date(Request $request)
    {
        $driver = $this->driverRepository->find($request->id);

        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];

        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        $loads = Load::where("driver_id", $driver->id)
            ->where('isPayDriver', 0)
            ->whereBetween('created_at', [\Carbon\Carbon::create($first), Carbon::create($second)])->get();

        $loads = Load::where("driver_id", $driver->id)->where('isPayDriver', 0)->whereBetween('created_at', [\Carbon\Carbon::create($first), Carbon::create($second)])->get();

        $paidLoads = Load::where("driver_id", $driver->id)->where('isPayDriver', 1)->whereBetween('created_at', [\Carbon\Carbon::create($first), Carbon::create($second)])->get();

        $sumDP = 0;
        $driverPays = [];
        //dd($loads);
        foreach ($paidLoads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        foreach ($loads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        //dd($driverPays);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        return view('drivers.show')->with(compact('driver', 'start', 'end', 'first', 'second', 'sumDP', 'loads', 'driverPays'));
    }

    public function printDriverByWeek($id)
    {
        $driver = $this->driverRepository->find($id);

        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        $loads = Load::where("driver_id", $driver->id)
            ->where('isPayDriver', 0)
            ->whereBetween('created_at', [$start, $end])->get();

        $paidLoads = Load::where("driver_id", $driver->id)->where('isPayDriver', 1)
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->get();

        $sumDP = 0;
        $driverPays = [];
        //dd($loads);
        foreach ($paidLoads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        foreach ($loads as $load) {
            $driverPay = DriverPay::where('load_id', $load->id)->first();
            if($driverPay != null) {
                array_push($driverPays, $driverPay);
                $sumDP += $driverPay->amount;
            }
        }

        //dd($driverPays);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        return view('drivers.printDriverByWeek')->with(compact('driver', 'end', 'start', 'sumDP', 'loads', 'driverPays'));
    }

    public function getDriverById($id)
    {
        $driver = $this->driverRepository->find($id);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        return response()->json($driver, 200);
    }

    /**
     * Show the form for editing the specified Driver.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $driver = $this->driverRepository->find($id);
        $trucks = Truck::pluck('truckName', 'id')->all();
        $trucks = [null => '- Choose -'] + $trucks;

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }
        return view('drivers.edit')->with('driver', $driver)->with(compact('trucks'));
    }

    /**
     * Update the specified Driver in storage.
     *
     * @param int $id
     * @param UpdateDriverRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateDriverRequest $request)
    {
        $driver = $this->driverRepository->find($id);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        $driver = $this->driverRepository->update($request->all(), $id);

        /*
         * Save file
         */

        if ($request->file('driverLicense')) {
            $driverLicense = $request->file('driverLicense');
            $current = \Carbon\Carbon::now()->format('YmdHs');
            $name = $driverLicense->getClientOriginalName();
            $driverLicense->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->driverLicense = $path;
            $driver->save();
        }

        if ($request->file('SSC')) {
            $SSC = $request->file('SSC');
            $current = Carbon::now()->format('YmdHs');
            $name = $SSC->getClientOriginalName();
            $SSC->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->SSC = $path;
            $driver->save();
        }

        if ($request->file('medicalCard')) {
            $medicalCard = $request->file('medicalCard');
            $current = Carbon::now()->format('YmdHs');
            $name = $medicalCard->getClientOriginalName();
            $medicalCard->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->medicalCard = $path;
            $driver->save();
        }

        if ($request->file('MVR')) {
            $MVR = $request->file('MVR');
            $current = Carbon::now()->format('YmdHs');
            $name = $MVR->getClientOriginalName();
            $MVR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $driver->MVR = $path;
            $driver->save();
        }
        /*
         * end save file
         */

        Flash::success('Driver updated successfully.');

        return redirect(route('drivers.index'));
    }

    /**
     * Remove the specified Driver from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $driver = $this->driverRepository->find($id);

        if (empty($driver)) {
            Flash::error('Driver not found');

            return redirect(route('drivers.index'));
        }

        $driver->forceDelete();

        //$this->driverRepository->delete($id);

        Flash::success('Driver deleted successfully.');

        return redirect(route('drivers.index'));
    }
}

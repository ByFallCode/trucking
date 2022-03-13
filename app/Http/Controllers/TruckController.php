<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTruckRequest;
use App\Http\Requests\UpdateTruckRequest;
use App\Repositories\TruckRepository;
use App\Http\Controllers\AppBaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flash;
use Response;

class TruckController extends AppBaseController
{
    /** @var  TruckRepository */
    private $truckRepository;

    public function __construct(TruckRepository $truckRepo)
    {
        $this->truckRepository = $truckRepo;
    }

    /**
     * Display a listing of the Truck.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $trucks = $this->truckRepository->all();

        return view('trucks.index')
            ->with('trucks', $trucks);
    }

    /**
     * Show the form for creating a new Truck.
     *
     * @return Response
     */
    public function create()
    {
        return view('trucks.create');
    }

    public function createNewTruck()
    {
        return view('trucks.createNewTruck');
    }

    /**
     * Store a newly created Truck in storage.
     *
     * @param CreateTruckRequest $request
     *
     * @return Response
     */
    public function store(CreateTruckRequest $request)
    {
        $input = $request->all();

        $truck = $this->truckRepository->create($input);

        //dd($request->file('registration'));

        /*
         * Save file
         */

        if ($request->file('registration')) {
            $registration = $request->file('registration');
            $current = Carbon::now()->format('YmdHs');
            $name = $registration->getClientOriginalName();
            $registration->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->registration = $path;
            $truck->save();
        }

        if ($request->file('insurance')) {
            $insurance = $request->file('insurance');
            $current = Carbon::now()->format('YmdHs');
            $name = $insurance->getClientOriginalName();
            $insurance->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->insurance = $path;
            $truck->save();
        }

        if ($request->file('IFTA')) {
            $IFTA = $request->file('IFTA');
            $current = Carbon::now()->format('YmdHs');
            $name = $IFTA->getClientOriginalName();
            $IFTA->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->IFTA = $path;
            $truck->save();
        }

        if ($request->file('UCR')) {
            $UCR = $request->file('UCR');
            $current = Carbon::now()->format('YmdHs');
            $name = $UCR->getClientOriginalName();
            $UCR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->UCR = $path;
            $truck->save();
        }
        /*
         * end save file
         */

        Flash::success('Truck saved successfully.');

        return redirect(route('trucks.index'));
    }

    public function saveNewTruck(CreateTruckRequest $request)
    {
        $input = $request->all();

        $truck = $this->truckRepository->create($input);

        Flash::success('Truck saved successfully.');

        $trucks = $this->truckRepository->all();

        /*
         * Save file
         */

        if ($request->file('registration')) {
            $registration = $request->file('registration');
            $current = Carbon::now()->format('YmdHs');
            $name = $registration->getClientOriginalName();
            $registration->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->registration = $path;
            $truck->save();
        }

        if ($request->file('insurance')) {
            $insurance = $request->file('insurance');
            $current = Carbon::now()->format('YmdHs');
            $name = $insurance->getClientOriginalName();
            $insurance->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->insurance = $path;
            $truck->save();
        }

        if ($request->file('IFTA')) {
            $IFTA = $request->file('IFTA');
            $current = Carbon::now()->format('YmdHs');
            $name = $IFTA->getClientOriginalName();
            $IFTA->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->IFTA = $path;
            $truck->save();
        }

        if ($request->file('UCR')) {
            $UCR = $request->file('UCR');
            $current = Carbon::now()->format('YmdHs');
            $name = $UCR->getClientOriginalName();
            $UCR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->UCR = $path;
            $truck->save();
        }
        /*
         * end save file
         */

        return response()->json(['trucks' => $trucks, 'truck' => $truck->id]);
    }

    /**
     * Display the specified Truck.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $truck = $this->truckRepository->find($id);
        $miles = 0;

        if (empty($truck)) {
            Flash::error('Truck not found');

            return redirect(route('trucks.index'));
        }

        if(count($truck->loads) > 0) {
            foreach ($truck->loads as $load) {
                $miles += $load->miles;
            }
        }

        return view('trucks.show')->with(compact('truck', 'miles'));
    }

    /**
     * Show the form for editing the specified Truck.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $truck = $this->truckRepository->find($id);

        if (empty($truck)) {
            Flash::error('Truck not found');

            return redirect(route('trucks.index'));
        }

        return view('trucks.edit')->with('truck', $truck);
    }

    /**
     * Update the specified Truck in storage.
     *
     * @param int $id
     * @param UpdateTruckRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateTruckRequest $request)
    {
        $truck = $this->truckRepository->find($id);

        if (empty($truck)) {
            Flash::error('Truck not found');

            return redirect(route('trucks.index'));
        }

        $truck = $this->truckRepository->update($request->all(), $id);

        /*
         * Save file
         */

        if ($request->file('registration')) {
            $registration = $request->file('registration');
            $current = Carbon::now()->format('YmdHs');
            $name = $registration->getClientOriginalName();
            $registration->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->registration = $path;
            $truck->save();
        }

        if ($request->file('insurance')) {
            $insurance = $request->file('insurance');
            $current = Carbon::now()->format('YmdHs');
            $name = $insurance->getClientOriginalName();
            $insurance->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->insurance = $path;
            $truck->save();
        }

        if ($request->file('IFTA')) {
            $IFTA = $request->file('IFTA');
            $current = Carbon::now()->format('YmdHs');
            $name = $IFTA->getClientOriginalName();
            $IFTA->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->IFTA = $path;
            $truck->save();
        }

        if ($request->file('UCR')) {
            $UCR = $request->file('UCR');
            $current = Carbon::now()->format('YmdHs');
            $name = $UCR->getClientOriginalName();
            $UCR->move("fichiers", $name);
            $path = "fichiers/".$name;
            $truck->UCR = $path;
            $truck->save();
        }
        /*
         * end save file
         */

        Flash::success('Truck updated successfully.');

        return redirect(route('trucks.index'));
    }

    /**
     * Remove the specified Truck from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $truck = $this->truckRepository->find($id);

        if (empty($truck)) {
            Flash::error('Truck not found');

            return redirect(route('trucks.index'));
        }

        //$truck->forceDelete();

        $this->truckRepository->delete($id);

        Flash::success('Truck deleted successfully.');

        return redirect(route('trucks.index'));
    }
}

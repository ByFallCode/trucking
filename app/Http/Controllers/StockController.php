<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStockRequest;
use App\Http\Requests\UpdateStockRequest;
use App\Models\Destination;
use App\Models\PickFrom;
use App\Models\Shipper;
use App\Models\Truck;
use App\Repositories\StockRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Illuminate\Support\Facades\DB;
use Response;

class StockController extends AppBaseController
{
    /** @var  StockRepository */
    private $stockRepository;

    public function __construct(StockRepository $stockRepo)
    {
        $this->stockRepository = $stockRepo;
    }

    /**
     * Display a listing of the Stock.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $stocks = $this->stockRepository->all();

        return view('stocks.index')
            ->with('stocks', $stocks);
    }

    /**
     * Show the form for creating a new Stock.
     *
     * @return Response
     */
    public function create()
    {
        $loadType = ['entry' => 'entry', 'return' => 'return'];
        $loadType = [null => '- Choose -'] + $loadType;

        $shippers = Shipper::pluck('customerName', 'id')->all();
        $shippers = [null => '- Choose -'] + $shippers;

        $pickFroms = PickFrom::pluck('name', 'id')->all();
        $pickFroms = [null => '- Choose -'] + $pickFroms;

        $destinations = Destination::pluck('name', 'id')->all();
        $destinations = [null => '- Choose -'] + $destinations;

        $drivers = DB::table("drivers")->select("id", DB::raw("CONCAT(firstName, ' ', lastName) as name"))->pluck('name', 'id')->all();

        $drivers = [null => '- Choose -'] + $drivers;

        return view('stocks.create')->with(compact('drivers', 'loadType','destinations', 'pickFroms', 'shippers'));
    }

    /**
     * Store a newly created Stock in storage.
     *
     * @param CreateStockRequest $request
     *
     * @return Response
     */
    public function store(CreateStockRequest $request)
    {
        $input = $request->all();

        $stock = $this->stockRepository->create($input);

        $stock->state = false;
        $stock->save();

        Flash::success('Stock saved successfully.');

        return redirect(route('stocks.index'));
    }

    /**
     * Display the specified Stock.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $stock = $this->stockRepository->find($id);

        if (empty($stock)) {
            Flash::error('Stock not found');

            return redirect(route('stocks.index'));
        }

        return view('stocks.show')->with('stock', $stock);
    }

    /**
     * Show the form for editing the specified Stock.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $stock = $this->stockRepository->find($id);

        if (empty($stock)) {
            Flash::error('Stock not found');

            return redirect(route('stocks.index'));
        }

        $loadType = ['entry' => 'entry', 'return' => 'return'];
        $loadType = [null => '- Choose -'] + $loadType;

        $shippers = Shipper::pluck('customerName', 'id')->all();
        $shippers = [null => '- Choose -'] + $shippers;

        $pickFroms = PickFrom::pluck('name', 'id')->all();
        $pickFroms = [null => '- Choose -'] + $pickFroms;

        $destinations = Destination::pluck('name', 'id')->all();
        $destinations = [null => '- Choose -'] + $destinations;

        $drivers = DB::table("drivers")->select("id", DB::raw("CONCAT(firstName, ' ', lastName) as name"))->pluck('name', 'id')->all();

        $drivers = [null => '- Choose -'] + $drivers;

        return view('stocks.edit')->with('stock', $stock)->with(compact('drivers', 'loadType', 'destinations', 'pickFroms', 'shippers'));
    }

    /**
     * Update the specified Stock in storage.
     *
     * @param int $id
     * @param UpdateStockRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateStockRequest $request)
    {
        $stock = $this->stockRepository->find($id);

        if (empty($stock)) {
            Flash::error('Stock not found');

            return redirect(route('stocks.index'));
        }

        $stock = $this->stockRepository->update($request->all(), $id);

        Flash::success('Stock updated successfully.');

        return redirect(route('stocks.index'));
    }

    /**
     * Remove the specified Stock from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $stock = $this->stockRepository->find($id);

        if (empty($stock)) {
            Flash::error('Stock not found');

            return redirect(route('stocks.index'));
        }

        $this->stockRepository->delete($id);

        Flash::success('Stock deleted successfully.');

        return redirect(route('stocks.index'));
    }
}

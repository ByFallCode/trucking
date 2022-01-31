<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCarriersRequest;
use App\Http\Requests\UpdateCarriersRequest;
use App\Repositories\CarriersRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class CarriersController extends AppBaseController
{
    /** @var  CarriersRepository */
    private $carriersRepository;

    public function __construct(CarriersRepository $carriersRepo)
    {
        $this->carriersRepository = $carriersRepo;
    }

    /**
     * Display a listing of the Carriers.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $carriers = $this->carriersRepository->all();

        return view('carriers.index')
            ->with('carriers', $carriers);
    }

    /**
     * Show the form for creating a new Carriers.
     *
     * @return Response
     */
    public function create()
    {
        return view('carriers.create');
    }

    /**
     * Store a newly created Carriers in storage.
     *
     * @param CreateCarriersRequest $request
     *
     * @return Response
     */
    public function store(CreateCarriersRequest $request)
    {
        $input = $request->all();

        $carriers = $this->carriersRepository->create($input);

        Flash::success('Carriers saved successfully.');

        return redirect(route('carriers.index'));
    }

    /**
     * Display the specified Carriers.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $carriers = $this->carriersRepository->find($id);

        if (empty($carriers)) {
            Flash::error('Carriers not found');

            return redirect(route('carriers.index'));
        }

        return view('carriers.show')->with('carriers', $carriers);
    }

    /**
     * Show the form for editing the specified Carriers.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $carriers = $this->carriersRepository->find($id);

        if (empty($carriers)) {
            Flash::error('Carriers not found');

            return redirect(route('carriers.index'));
        }

        return view('carriers.edit')->with('carriers', $carriers);
    }

    /**
     * Update the specified Carriers in storage.
     *
     * @param int $id
     * @param UpdateCarriersRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateCarriersRequest $request)
    {
        $carriers = $this->carriersRepository->find($id);

        if (empty($carriers)) {
            Flash::error('Carriers not found');

            return redirect(route('carriers.index'));
        }

        $carriers = $this->carriersRepository->update($request->all(), $id);

        Flash::success('Carriers updated successfully.');

        return redirect(route('carriers.index'));
    }

    /**
     * Remove the specified Carriers from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $carriers = $this->carriersRepository->find($id);

        if (empty($carriers)) {
            Flash::error('Carriers not found');

            return redirect(route('carriers.index'));
        }

        $carriers->forceDelete();

        //$this->carriersRepository->delete($id);

        Flash::success('Carriers deleted successfully.');

        return redirect(route('carriers.index'));
    }
}

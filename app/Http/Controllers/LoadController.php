<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLoadRequest;
use App\Http\Requests\UpdateLoadRequest;
use App\Repositories\LoadRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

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
        $loads = $this->loadRepository->all();

        return view('loads.index')
            ->with('loads', $loads);
    }

    /**
     * Show the form for creating a new Load.
     *
     * @return Response
     */
    public function create()
    {
        return view('loads.create');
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

        $load = $this->loadRepository->create($input);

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

        return view('loads.show')->with('load', $load);
    }

    /**
     * Show the form for editing the specified Load.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $load = $this->loadRepository->find($id);

        if (empty($load)) {
            Flash::error('Load not found');

            return redirect(route('loads.index'));
        }

        return view('loads.edit')->with('load', $load);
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

        $this->loadRepository->delete($id);

        Flash::success('Load deleted successfully.');

        return redirect(route('loads.index'));
    }
}

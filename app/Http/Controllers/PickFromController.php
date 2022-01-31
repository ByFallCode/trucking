<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePickFromRequest;
use App\Http\Requests\UpdatePickFromRequest;
use App\Repositories\PickFromRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class PickFromController extends AppBaseController
{
    /** @var  PickFromRepository */
    private $pickFromRepository;

    public function __construct(PickFromRepository $pickFromRepo)
    {
        $this->pickFromRepository = $pickFromRepo;
    }

    /**
     * Display a listing of the PickFrom.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $pickFroms = $this->pickFromRepository->all();

        return view('pick_froms.index')
            ->with('pickFroms', $pickFroms);
    }

    /**
     * Show the form for creating a new PickFrom.
     *
     * @return Response
     */
    public function create()
    {
        return view('pick_froms.create');
    }

    public function createPickFrom()
    {
        return view('pick_froms.createPickFrom');
    }

    /**
     * Store a newly created PickFrom in storage.
     *
     * @param CreatePickFromRequest $request
     *
     * @return Response
     */
    public function store(CreatePickFromRequest $request)
    {
        $input = $request->all();

        $pickFrom = $this->pickFromRepository->create($input);

        Flash::success('Pick From saved successfully.');

        return redirect(route('pickFroms.index'));
    }

    public function saveNewPickFrom(CreatePickFromRequest $request)
    {
        $input = $request->all();

        $pickFrom = $this->pickFromRepository->create($input);

        Flash::success('Pick From saved successfully.');

        $pickFroms = $this->pickFromRepository->all();

        return response()->json(['pickFroms' => $pickFroms, 'pickFrom' => $pickFrom->id]);

    }

    /**
     * Display the specified PickFrom.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $pickFrom = $this->pickFromRepository->find($id);

        if (empty($pickFrom)) {
            Flash::error('Pick From not found');

            return redirect(route('pickFroms.index'));
        }

        return view('pick_froms.show')->with('pickFrom', $pickFrom);
    }

    /**
     * Show the form for editing the specified PickFrom.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $pickFrom = $this->pickFromRepository->find($id);

        if (empty($pickFrom)) {
            Flash::error('Pick From not found');

            return redirect(route('pickFroms.index'));
        }

        return view('pick_froms.edit')->with('pickFrom', $pickFrom);
    }

    /**
     * Update the specified PickFrom in storage.
     *
     * @param int $id
     * @param UpdatePickFromRequest $request
     *
     * @return Response
     */
    public function update($id, UpdatePickFromRequest $request)
    {
        $pickFrom = $this->pickFromRepository->find($id);

        if (empty($pickFrom)) {
            Flash::error('Pick From not found');

            return redirect(route('pickFroms.index'));
        }

        $pickFrom = $this->pickFromRepository->update($request->all(), $id);

        Flash::success('Pick From updated successfully.');

        return redirect(route('pickFroms.index'));
    }

    /**
     * Remove the specified PickFrom from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $pickFrom = $this->pickFromRepository->find($id);

        if (empty($pickFrom)) {
            Flash::error('Pick From not found');

            return redirect(route('pickFroms.index'));
        }

        $pickFrom->forceDelete();
        //$this->pickFromRepository->delete($id);

        Flash::success('Pick From deleted successfully.');

        return redirect(route('pickFroms.index'));
    }
}

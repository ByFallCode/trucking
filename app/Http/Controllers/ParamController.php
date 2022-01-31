<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateParamRequest;
use App\Http\Requests\UpdateParamRequest;
use App\Repositories\ParamRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class ParamController extends AppBaseController
{
    /** @var  ParamRepository */
    private $paramRepository;

    public function __construct(ParamRepository $paramRepo)
    {
        $this->paramRepository = $paramRepo;
    }

    /**
     * Display a listing of the Param.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $params = $this->paramRepository->all();

        return view('params.index')
            ->with('params', $params);
    }

    /**
     * Show the form for creating a new Param.
     *
     * @return Response
     */
    public function create()
    {
        return view('params.create');
    }

    /**
     * Store a newly created Param in storage.
     *
     * @param CreateParamRequest $request
     *
     * @return Response
     */
    public function store(CreateParamRequest $request)
    {
        $input = $request->all();

        $param = $this->paramRepository->create($input);

        Flash::success('Param saved successfully.');

        return redirect(route('params.index'));
    }

    /**
     * Display the specified Param.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $param = $this->paramRepository->find($id);

        if (empty($param)) {
            Flash::error('Param not found');

            return redirect(route('params.index'));
        }

        return view('params.show')->with('param', $param);
    }

    /**
     * Show the form for editing the specified Param.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $param = $this->paramRepository->find($id);

        if (empty($param)) {
            Flash::error('Param not found');

            return redirect(route('params.index'));
        }

        return view('params.edit')->with('param', $param);
    }

    /**
     * Update the specified Param in storage.
     *
     * @param int $id
     * @param UpdateParamRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateParamRequest $request)
    {
        $param = $this->paramRepository->find($id);

        if (empty($param)) {
            Flash::error('Param not found');

            return redirect(route('params.index'));
        }

        $param = $this->paramRepository->update($request->all(), $id);

        Flash::success('Param updated successfully.');

        return redirect(route('params.index'));
    }

    /**
     * Remove the specified Param from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $param = $this->paramRepository->find($id);

        if (empty($param)) {
            Flash::error('Param not found');

            return redirect(route('params.index'));
        }

        $param->forceDelete();

        //$this->paramRepository->delete($id);

        Flash::success('Param deleted successfully.');

        return redirect(route('params.index'));
    }
}

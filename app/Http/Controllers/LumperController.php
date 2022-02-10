<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLumperRequest;
use App\Http\Requests\UpdateLumperRequest;
use App\Models\Load;
use App\Models\Lumper;
use App\Repositories\LumperRepository;
use App\Http\Controllers\AppBaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flash;
use Response;

class LumperController extends AppBaseController
{
    /** @var  LumperRepository */
    private $lumperRepository;

    public function __construct(LumperRepository $lumperRepo)
    {
        $this->lumperRepository = $lumperRepo;
    }

    /**
     * Display a listing of the Lumper.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $lumpers = $this->lumperRepository->all();

        $unLumperLoads = Load::all();

        return view('lumpers.index')
            ->with(compact('lumpers', 'unLumperLoads'));
    }

    public function listeLumperPay(Request $request)
    {
        $lumpers = $this->lumperRepository->all();

        $unLumperLoads = Load::all();

        return view('lumpers.listeLumperPay')
            ->with(compact('lumpers', 'unLumperLoads'));
    }

    public function searchLumperBy2Date(Request $request)
    {

        $first = str_split($request->plage, 10)[0];
        $second = str_split($request->plage, 13)[1];
        $lumpers = Lumper::whereBetween('created_at', [Carbon::create($first), Carbon::create($second)])->get();

        return view('lumpers.listeLumperPay')
            ->with(compact('lumpers', 'first', 'second'));
    }

    /**
     * Show the form for creating a new Lumper.
     *
     * @return Response
     */
    public function create()
    {
        return view('lumpers.create');
    }

    public function addLumper($id)
    {
        $load = Load::where('id', $id)->first();
        return view('lumpers.addLumper')->with(compact('load'));
    }



    /**
     * Store a newly created Lumper in storage.
     *
     * @param CreateLumperRequest $request
     *
     * @return Response
     */
    public function store(CreateLumperRequest $request)
    {
        $input = $request->all();

        if($request->load_id != null) {
            $load = Load::where('id', $request->load_id)->first();
            //$load->isLumper = 1;
            $load->rate += $request->lumper;
            $load->save();
        }

        $lumper = $this->lumperRepository->create($input);

        Flash::success('Lumper saved successfully.');

        return redirect(route('lumpers.index'));
    }

    /**
     * Display the specified Lumper.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $lumper = $this->lumperRepository->find($id);

        if (empty($lumper)) {
            Flash::error('Lumper not found');

            return redirect(route('lumpers.index'));
        }

        return view('lumpers.show')->with('lumper', $lumper);
    }

    /**
     * Show the form for editing the specified Lumper.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $lumper = $this->lumperRepository->find($id);

        if (empty($lumper)) {
            Flash::error('Lumper not found');

            return redirect(route('lumpers.index'));
        }

        return view('lumpers.edit')->with('lumper', $lumper);
    }

    /**
     * Update the specified Lumper in storage.
     *
     * @param int $id
     * @param UpdateLumperRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateLumperRequest $request)
    {
        $lumper = $this->lumperRepository->find($id);

        if (empty($lumper)) {
            Flash::error('Lumper not found');

            return redirect(route('lumpers.index'));
        }

        $lumper = $this->lumperRepository->update($request->all(), $id);

        Flash::success('Lumper updated successfully.');

        return redirect(route('lumpers.index'));
    }

    /**
     * Remove the specified Lumper from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $lumper = $this->lumperRepository->find($id);

        if (empty($lumper)) {
            Flash::error('Lumper not found');

            return redirect(route('lumpers.index'));
        }

        $this->lumperRepository->delete($id);

        Flash::success('Lumper deleted successfully.');

        return redirect(route('listeLumperPay'));
    }
}

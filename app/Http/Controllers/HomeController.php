<?php

namespace App\Http\Controllers;

use App\Models\Load;
use App\Models\Stock;
use App\Models\Truck;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $todayLoads = Load::whereDate("PF_pickDate", Carbon::now())->get();
        $paidLoads = Load::where('paid', 1)->get();
        $unpaidLoads = Load::where('paid', 0)->get();
        $oilChanges = Truck::where('miles', '<=', 5000)->get();

        return view('home')->with(compact('todayLoads', 'paidLoads', 'unpaidLoads', 'oilChanges'));
    }
}

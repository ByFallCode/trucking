<?php

namespace App\Http\Controllers;

use App\Models\Load;
use App\Models\Stock;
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
        if(count(Load::all()) != 0) {
            $loadEntries = Load::where('loadType', 'entry')->whereDate("pickDate", Carbon::now())->get();
            $stockEntries = Stock::where('loadType', 'entry')->whereDate("pickDate", Carbon::now())->get();
            $loadReturns = Load::where('loadType', 'return')->whereDate("pickDate", Carbon::now())->get();
            $stockReturns = Stock::where('loadType', 'return')->whereDate("pickDate", Carbon::now())->get();

            return view('home')->with(compact('loadEntries', 'loadReturns', 'stockEntries', 'stockReturns'));
        }

        return view('home');
    }
}

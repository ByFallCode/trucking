<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\CarrierPayController;
use App\Http\Controllers\CarriersController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DriverPayController;
use App\Http\Controllers\LoadController;
use App\Http\Controllers\LumperController;
use App\Http\Controllers\PickFromController;
use App\Http\Controllers\ShipperController;
use App\Http\Controllers\TruckController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::group(['middleware' => ['auth']], function() {
    Route::resource('pickFroms', PickFromController::class);

    Route::resource('destinations', App\Http\Controllers\DestinationController::class);


    Route::resource('carriers', App\Http\Controllers\CarriersController::class);


    Route::resource('shippers', App\Http\Controllers\ShipperController::class);


    Route::resource('drivers', App\Http\Controllers\DriverController::class);


    Route::resource('loads', App\Http\Controllers\LoadController::class);

    Route::get('createNewDriver', [DriverController::class, 'createNewDriver'])->name("createNewDriver");

    Route::get('getDriverById/{id}', [DriverController::class, 'getDriverById'])->name("getDriverById");

    Route::post('saveNewDriver', [DriverController::class, 'saveNewDriver'])->name("saveNewDriver");

    Route::get('createShipper', [ShipperController::class, 'createShipper'])->name("createShipper");

    Route::post('saveNewShipper', [ShipperController::class, 'saveNewShipper'])->name("saveNewShipper");

    Route::get('createNewDestination', [DestinationController::class, 'createNewDestination'])->name("createNewDestination");

    Route::post('saveNewDestination', [DestinationController::class, 'saveNewDestination'])->name("saveNewDestination");

    Route::get('createPickFrom', [PickFromController::class, 'createPickFrom'])->name("createPickFrom");

    Route::post('saveNewPickFrom', [PickFromController::class, 'saveNewPickFrom'])->name("saveNewPickFrom");

    Route::get('createNewTruck', [TruckController::class, 'createNewTruck'])->name("createNewTruck");

    Route::post('saveNewTruck', [TruckController::class, 'saveNewTruck'])->name("saveNewTruck");

    Route::post('searchBy2Date', [CarriersController::class, 'searchBy2Date'])->name("searchBy2Date");

    Route::post('searchLumperBy2Date', [LumperController::class, 'searchLumperBy2Date'])->name("searchLumperBy2Date");

    Route::post('searchDriverPayBy2Date', [DriverPayController::class, 'searchDriverPayBy2Date'])->name("searchDriverPayBy2Date");

    Route::post('searchDriverBy2Date', [DriverController::class, 'searchDriverBy2Date'])->name("searchDriverBy2Date");

    Route::post('searchK2MBalanceBy2Date', [BalanceController::class, 'searchK2MBalanceBy2Date'])->name("searchK2MBalanceBy2Date");

    Route::post('searchLoadBy2Date', [LoadController::class, 'searchLoadBy2Date'])->name("searchLoadBy2Date");
    Route::post('searchK2MLoadBy2Date', [LoadController::class, 'searchK2MLoadBy2Date'])->name("searchK2MLoadBy2Date");
    Route::post('searchARMLoadBy2Date', [LoadController::class, 'searchARMLoadBy2Date'])->name("searchARMLoadBy2Date");

    Route::post('searchOthersBalanceBy2Date', [BalanceController::class, 'searchOthersBalanceBy2Date'])->name("searchOthersBalanceBy2Date");

    Route::post('searchCarrierPayBy2Date', [CarrierPayController::class, 'searchCarrierPayBy2Date'])->name("searchCarrierPayBy2Date");

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

    Route::resource('trucks', App\Http\Controllers\TruckController::class);

    Route::resource('lumpers', LumperController::class);

    Route::get('addLumper/{id}', [LumperController::class, 'addLumper'])->name("addLumper");

    Route::get('showLoad/{id}', [BalanceController::class, 'showLoad'])->name("showLoad");

    Route::get('printCarrier/{id}', [CarriersController::class, 'printCarrier'])->name("printCarrier");

    Route::get('printLoad/{id}', [LoadController::class, 'printLoad'])->name("printLoad");

/*    Route::get('printLoad/{id}', [BalanceController::class, 'printLoad'])->name("printLoad");*/

    Route::get('printDriverByWeek/{id}', [DriverController::class, 'printDriverByWeek'])->name("printDriverByWeek");

    Route::get('listeLumperPay', [LumperController::class, 'listeLumperPay'])->name("listeLumperPay");

    Route::get('addDriverPay/{id}', [DriverPayController::class, 'addDriverPay'])->name("addDriverPay");

    Route::get('listeDriverPay', [DriverPayController::class, 'listeDriverPay'])->name("listeDriverPay");

    Route::get('k2mLoads', [LoadController::class, 'k2mLoads'])->name("k2mLoads");

    Route::get('armLoads', [LoadController::class, 'armLoads'])->name("armLoads");

    Route::resource('driverPays', DriverPayController::class);

    Route::get('balance', [BalanceController::class, 'balance'])->name("balance");

    Route::get('k2mBalance', [BalanceController::class, 'k2mBalance'])->name("k2mBalance");

    Route::get('othersBalance', [BalanceController::class, 'othersBalance'])->name("othersBalance");

    Route::get('inOutK2M/{month?}', [BalanceController::class, 'inOutK2M'])->name("inOutK2M");

    Route::get('inOutARM/{month?}', [BalanceController::class, 'inOutARM'])->name("inOutARM");

    Route::resource('driverPays', App\Http\Controllers\DriverPayController::class);


    Route::resource('params', App\Http\Controllers\ParamController::class);


    Route::resource('carrierPays', App\Http\Controllers\CarrierPayController::class);


    /*
     *  ----------------------    Reports -----------------------------
     */

    Route::get('reports', [LoadController::class, 'reports'])->name("reports");

    Route::post('searchRepostBy2Date', [LoadController::class, 'searchRepostBy2Date'])->name("searchRepostBy2Date");

    Route::post('searchK2MRepostBy2Date', [LoadController::class, 'searchK2MRepostBy2Date'])->name("searchK2MRepostBy2Date");

    Route::post('searchARMRepostBy2Date', [LoadController::class, 'searchARMRepostBy2Date'])->name("searchARMRepostBy2Date");

    Route::get('k2mReport', [LoadController::class, 'k2mReport'])->name("k2mReport");

    Route::get('armReport', [LoadController::class, 'armReport'])->name("armReport");
    /*
     *  ---------------------    end reports routes
     */

    Route::get('k2mDriverPay', [DriverPayController::class, 'k2mDriverPay'])->name("k2mDriverPay");

    Route::get('armDriverPay', [DriverPayController::class, 'armDriverPay'])->name("armDriverPay");

    Route::post('searchK2MDriverPayBy2Date', [DriverPayController::class, 'searchK2MDriverPayBy2Date'])->name("searchK2MDriverPayBy2Date");

    Route::post('searchARMDriverPayBy2Date', [DriverPayController::class, 'searchARMDriverPayBy2Date'])->name("searchARMDriverPayBy2Date");

});

Auth::routes();

Route::post('/getmsg',[AjaxController::class, 'index']);

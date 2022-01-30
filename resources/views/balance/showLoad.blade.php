@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header text-light bg-success">
            <a class="btn btn-primary float-right"
               href="{{ route('balance') }}">
                <i class="fa fa-th-list text-light"></i> liste
            </a>
            <a href="{{ route('printLoad', $load->id) }}" target="_blank" class="btn btn-warning">Print load <i class="fa fa-print"></i></a>

            <div class="row">
                <div class="col-md-6 text-center border-right h5">Détail of load number {{ $load->loadNumber }}</div>
                <div class="col-md-6">
                    {!! Form::label('name', "Date:") !!}
                    <p>{{ $load->created_at }}</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-6 text-center border {{ $load->isBankPay == 1 ? 'bg-success' : 'bg-danger'}}">
                    {!! Form::label('name', "Payment bank:") !!}
                    <p>{{ $load->isBankPay == 1 ? 'PAID' : 'NOT PAID'}}</p>
                </div>
                <div class="col-sm-6 text-center border bg-success">
                    {!! Form::label('etat', "Carrier :") !!}
                    <p> <span class="text-light px-3 h5">{{ $load->carrier->name  }}</span></p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
                    <div class="row">
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Loadnumber</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->loadNumber }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Broker</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Driver</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Truck</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Destination</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->destination_id != null ? $load->destination->name : '---'  }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-muted">Pick From</span>
                                    <span class="info-box-number text-center  text-muted mb-0">{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Load Rate</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $load->rate }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Load miles</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $load->miles }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Driver pay</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $driverPay->amount }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-light">Lumper amount</span>
                                    <span class="info-box-number text-center text-light mb-0">{{ $sumLumper }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center text-light bg-success p-2">Lumpers</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                            <tr>
                                <th>Load Number</th>
                                <th>Amount</th>
                                <th>Notes</th>
                                <th>Save at
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($load->lumpers as $lumper)
                                <tr>
                                    <td>{{ $lumper->load_id  != null ? $lumper->loadModel->loadNumber : '---'  }}</td>

                                    <td>{{ $lumper->lumper }}</td>
                                    <td>{{ $lumper->notes }}</td>
                                    <td>
                                        {{ date_format($lumper->created_at, 'm-d-Y')}}
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="bg-success" colspan="3">
                                    Total
                                </td>
                                <td class="bg-info">
                                    {{ $sumLumper  }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 border border-info p-4">
                    <h3 class="text-center text-success mt-0" style="text-decoration: underline">Calculate</h3>
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-dark text-bold">DEPENSES</span>
                                    <span class="info-box-text text-dark mb-0">
                                        <ul class="list-group">
                                            <li class="list-group-item text-bold">
                                                Fuel : <span class="text-primary text-bold">{{ $driverPay->fuel }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                TRAILER PAY : <span class="text-primary text-bold">{{ $driverPay->trailerPay }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Advance : <span class="text-primary text-bold">{{ $driverPay->advance }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Insurance : <span class="text-primary text-bold">{{ $driverPay->insurance }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Bank fee factoring 3% : <span class="text-primary text-bold">{{ (($load->rate + $driverPay->detention)*3)/100 }} $</span>
                                            </li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light text-bold">BENEFITS</span>
                                    <span class="info-box-text text-dark mb-0">
                                        <ul class="list-group">
                                            <li class="list-group-item text-bold">
                                                Lumper : <span class="text-primary text-bold">{{ $sumLumper }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Detention : <span class="text-primary text-bold">{{ $driverPay->detention }} $</span>
                                            </li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 bg-success">
                            <div class="row py-1">
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Load Rate + Lumper + Detention :</b>
                                            <span class="float-right text-primary text-bold">{{ $load->rate + $driverPay->detention}} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after bank factoring :</b>
                                            <span class="float-right text-primary text-bold">{{ ($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100 }} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after driver pay :</b>
                                            <span class="float-right text-primary text-bold">{{ (($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100) - $driverPay->amount }} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after carrier pay :</b>
                                            <span class="float-right text-primary text-bold">{{ (($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100) - $driverPay->amount }} $</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p class="mt-2">
            <a href="{{ route('printLoad', $load->id) }}" target="_blank" class="btn btn-outline-success">Print load <i class="fa fa-print"></i></a>
        </p>

    </div>
@endsection

@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Virtual Bank of month : {{\Carbon\Carbon::create(null,$month, null)->monthName}}</h5>
    </div>
    <div class="card-header">
            <a href="{{ url('inOut', $month-1) }}">
                <i class="fa fa-2x fa-angle-left bg-success rounded-circle px-2"></i>
            </a>

            <a href="{{ url('inOut', $month+1) }}" class="float-right">
                <i class="fa fa-2x fa-angle-right bg-success rounded-circle px-2"></i>
            </a>

    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
                <div class="row">
                    <div class="col-12 col-sm-4">
                        <div class="info-box bg-gradient-warning">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Sum entree</span>
                                <span class="info-box-number text-center text-light mb-0">{{$sumIn}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="info-box bg-gradient-primary">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Sum outputs</span>
                                <span class="info-box-number text-center text-light mb-0">{{ $sumOut }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="info-box bg-gradient-success">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Difference</span>
                                <span class="info-box-number text-center text-light mb-0">{{ $sumIn }} - {{ $sumOut }} = {{ $sumIn - $sumOut }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row p-2">
                    <div class="col-md-6 border bg-gradient-warning p-2">
                        <h2>List of entrees</h2>
                        <h3 class="text-center">Lumpers</h3>
                        <div class="table-responsive border p-2"  style="height: 270px;">
                            <table class="table example2 table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Load Number</th>
                                    <th>Amount</th>
                                    <th>Notes</th>
                                    <th>Save at
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($lumpers as $lumper)
                                    <tr>
                                        <td class="bg-success">{{ $lumper->load_id  != null ? $lumper->loadModel->loadNumber : '---'  }}</td>

                                        <td>{{ $lumper->lumper }}</td>
                                        <td>{{ $lumper->notes }}</td>
                                        <td>
                                            {{ $lumper->created_at}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <h3 class="text-center">Loads paids</h3>
                        <div class="table-responsive border p-2"  style="height: 270px;">
                            <table class="table example2 table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Load Number</th>
                                    <th>Broker</th>
                                    <th>Rate</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @isset($availablebalance)
                                    @foreach($availablebalance as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                            <td>{{ $load->rate }}</td>
                                            <td>
                                                <div class='btn-group'>
                                                    <a href="{{ route('showLoad', [$load->id]) }}"
                                                       class='btn btn-primary btn-sm mx-2'>
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                </div>
                                                {!! Form::close() !!}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endisset
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 border bg-gradient-info p-2">
                        <h2>List of outputs</h2>
                        <h3 class="text-center">Driver paids</h3>
                        <div class="table-responsive border p-2"  style="height: 270px;">
                            <table class="table example2 table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <thead>
                                <tr class="text-dark">
                                    <th>Load Number</th>
                                    <th>Amount</th>
                                    <th>Trailer pay</th>
                                    <th>Fuel</th>
                                    <th>Advance</th>
                                    <th>Insurance</th>
                                    <th>Dentention</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($driverPays as $driverPay)
                                    <tr>
                                        <td>
                                            <a target="_blank" class="text-light" href="{{ route('loads.show', [$driverPay->loadModel->id]) }}" style="text-decoration: underline;">
                                                {{ $driverPay->loadModel->loadNumber }}
                                                <i class="fa fa-external-link-alt"></i>

                                            </a>
                                        </td>
                                        <td>{{ $driverPay->amount }}</td>
                                        <td>{{ $driverPay->trailerPay }}</td>
                                        <td>{{ $driverPay->fuel }}</td>
                                        <td>{{ $driverPay->advance }}</td>
                                        <td>{{ $driverPay->insurance }}</td>
                                        <td>{{ $driverPay->detention }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <h3 class="text-center">Carriers paids</h3>
                        <div class="table-responsive border p-2"  style="height: 270px;">
                            <table class="table example2 table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <thead>
                                <tr class="text-dark">
                                    <th>Balance pick from</th>
                                    <th>Carrier</th>
                                    <th>Amount</th>
                                    <th>Notes</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($carrierPays as $carrierPay)
                                    <tr>
                                        <td>{{ $carrierPay->balancePay }}</td>
                                        <td>{{ $carrierPay->carrier_id != null ? $carrierPay->carrier->name : '-----' }}</td>
                                        <td>{{ $carrierPay->amount }}</td>
                                        <td>{{ $carrierPay->notes }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

@endsection

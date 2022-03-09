@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Reports</h1>
                </div>
            </div>
        </div>
    </section>
    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">
            <div class="card-body p-0">
                <div class="">
                    <table id="example1" class="table table-bordered table-striped text-center">
                        <thead>
                        <tr>
                            <th>Carrier</th>
                            <th>Load Number</th>
                            <th>Broker</th>
                            <th>Driver</th>
                            <th>Pick from</th>
                            <th>Destination</th>
                            <th>Rate</th>
                            <th>Saved at</th>
                            <th>Carrier net earn</th>
                        </tr>
                        </thead>
                        <tbody>
                        <!-- all load-->
                        @isset($loads)
                            @foreach($loads as $load)
                                <tr>
                                    <td>{{ $load->carrier->name }}</td>
                                    <td>{{ $load->loadNumber }}</td>
                                    <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                    <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                    <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                    <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                    <td>{{ $load->rate }}</td>
                                    <td>{{ $load->created_at }}</td>
                                    <td>{{ $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'))}}</td>
                                </tr>
                            @endforeach
                        @endisset
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection


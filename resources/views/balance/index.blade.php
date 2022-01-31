@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Virtual Bank</h5>
    </div>
    <div class="card-body">
        <div class="text-right mb-2">
            <a href="{{route('k2mBalance')}}" class="btn btn-info mr-2">K2M bank</a>
            <a href="{{route('othersBalance')}}" class="btn btn-secondary">Others bank</a>
        </div>
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
                <div class="row">
                    <div class="col-6 pt-5">
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <div class="info-box bg-gradient-warning">
                                    <div class="info-box-content">
                                        <span class="info-box-text text-center font-weight-bold text-dark">PENDING BALANCE</span>
                                        <span class="info-box-number text-center text-light mb-0">{{count($pendingbalance)}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="info-box bg-gradient-primary">
                                    <div class="info-box-content">
                                        <span class="info-box-text text-center font-weight-bold text-dark">AVAILABLE BALANCE</span>
                                        <span class="info-box-number text-center text-light mb-0">{{count($availablebalance)}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 border p-2 text-center mb-3">
                        <h5 style="text-decoration: underline" class="text-success">Balance</h5>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <div class="info-box bg-gradient-warning">
                                    <div class="info-box-content">
                                        <span class="info-box-text text-center font-weight-bold text-dark">PENDING BALANCE SUM</span>
                                        <span class="info-box-number text-center text-light mb-0">{{$sumpb}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="info-box bg-gradient-primary">
                                    <div class="info-box-content">
                                        <span class="info-box-text text-center font-weight-bold text-dark">AVAILABLE BALANCE SUM</span>
                                        <span class="info-box-number text-center text-light mb-0">{{$sumab}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-warning">
                                <h3 class="card-title">PENDING BALANCE</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive" style="height: 300px;">
                                <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Broker</th>
                                        <th>Driver</th>
                                        <th>Pick from</th>
                                        <th>Destination</th>
                                        <th>Rate</th>
                                        <th>Saved at</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($pendingbalance)
                                        @foreach($pendingbalance as $load)
                                            <tr>
                                                <td>{{ $load->loadNumber }}</td>
                                                <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                                <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                                <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                                <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                                <td>{{ $load->rate }}</td>
                                                <td>{{ $load->created_at }}</td>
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
                                    <tr class="border">
                                        <td colspan="5" class="bg-success"><h5>Total</h5></td>
                                        <td colspan="3" class="text-bold text-light bg-info">{{$sumpb}}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary  text-center">
                                <h3 class="card-title">AVAILABLE BALANCE</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive" style="height: 300px;">
                                <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Broker</th>
                                        <th>Driver</th>
                                        <th>Pick from</th>
                                        <th>Destination</th>
                                        <th>Rate</th>
                                        <th>Saved at</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($availablebalance)
                                        @foreach($availablebalance as $load)
                                            <tr>
                                                <td>{{ $load->loadNumber }}</td>
                                                <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                                <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                                <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                                <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                                <td>{{ $load->rate }}</td>
                                                <td>{{ $load->create_at }}</td>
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
                                    <tr class="border">
                                        <td colspan="5" class="bg-success"><h5>Total</h5></td>
                                        <td colspan="3" class="text-bold text-light bg-info">{{$sumab}}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-4 order-1 order-md-2">

            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

@endsection

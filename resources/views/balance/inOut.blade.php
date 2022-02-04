@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Transaction of month : {{\Carbon\Carbon::create(null,$month, null)->monthName}} for {{ "K2M" }}</h5>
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

                    </div>
                    <div class="col-md-6 border bg-gradient-info p-2">
                        <h2>List of outputs</h2>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

@endsection

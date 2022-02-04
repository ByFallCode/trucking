@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Transaction of month : {{\Carbon\Carbon::create(null,$month, null)->monthName}} for K2M</h5>
    </div>
    <div class="card-header">
            <a href="{{ url('inOutK2M', $month-1) }}">
                <i class="fa fa-2x fa-angle-left bg-success rounded-circle px-2"></i>
            </a>

            <a href="{{ url('inOutK2M', $month+1) }}" class="float-right">
                <i class="fa fa-2x fa-angle-right bg-success rounded-circle px-2"></i>
            </a>

    </div>

@include("balance.transactions")
    <!-- /.card-body -->
</div>
<!-- /.card -->

@endsection

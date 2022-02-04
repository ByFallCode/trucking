@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Transaction of month : {{\Carbon\Carbon::create(null,$month, null)->monthName}} for ARM</h5>
    </div>
    <div class="card-header">
            <a href="{{ url('inOutARM', $month-1) }}">
                <i class="fa fa-2x fa-angle-left bg-success rounded-circle px-2"></i>
            </a>

            <a href="{{ url('inOutARM', $month+1) }}" class="float-right">
                <i class="fa fa-2x fa-angle-right bg-success rounded-circle px-2"></i>
            </a>

    </div>

    @include("balance.transactions")
</div>
<!-- /.card -->

@endsection

@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Driver Details</h1>
                </div>
                <div class="col-sm-3 navbar">
                    <a href="{{ route('printDriverByWeek', $driver->id) }}" target="_blank" class="btn btn-warning">Print load <i class="fa fa-print"></i></a>

                    <a class="btn btn-success float-right"
                       href="{{ route('drivers.index') }}">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-center border">
                        {!! Form::label('etat', "Number of load :") !!}
                        <p> <span class="badge-success font-weight-bold px-3 h5">{{count($loads)  }}</span></p>
                    </div>
                    <div class="col-sm-4 border">
                        {!! Form::label('name', "Amount of this week:") !!}
                        <p class="h3 text-success">{{ $sumDP}}</p>
                    </div>
                    <div class="col-sm-4 border">
                        {!! Form::label('name', "Driver Details for week :") !!}
                        <p>
                            <h5  class="text-success">{{ date_format($start, 'm-d-Y') }} to  {{ date_format($end, 'm-d-Y') }}</h5>
                        </p>
                    </div>
                </div>
                @include('drivers.show_fields')
            </div>
        </div>
    </div>
@endsection

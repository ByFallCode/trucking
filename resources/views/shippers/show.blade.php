@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Shipper Details</h1>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-default float-right"
                       href="{{ route('shippers.index') }}">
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
                    <div class="col-sm-6 text-center border">
                        {!! Form::label('etat', "Number of load :") !!}
                        <p> <span class="badge-success font-weight-bold px-3 h5">{{count($shipper->loads)  }}</span></p>
                    </div>
                    <div class="col-sm-6 text-center border">
                        {!! Form::label('etat', "Created at:") !!}
                        <p> <span class="badge-success font-weight-bold px-3 h5">{{$shipper->created_at  }}</span></p>
                    </div>
                </div>
                 @include('shippers.show_fields')
            </div>
        </div>
    </div>
@endsection

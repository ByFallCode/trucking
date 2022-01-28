@extends('layouts.app')

@section('content')
    <section>
        <div class="container-fluid">
            <div class="row px-4 py-1">
                <div class="col-sm-6">
                    <h4>Load Details</h4>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-default float-right"
                       href="{{ route('loads.index') }}">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <div class="card">
            <div class="card-body bg-success">
                <div class="row mb-3">
                    <div class="col-sm-6 text-center border {{ $load->paid == 1 ? 'bg-success' : 'bg-danger'}}">
                        {!! Form::label('name', "State payment:") !!}
                        <p>{{ $load->paid == 1 ? 'PAID' : 'NOT PAID'}}</p>
                    </div>
                    <div class="col-sm-6 text-center border">
                        {!! Form::label('etat', "Date :") !!}
                        <p> <span class="text-dark font-weight-bold px-3 h5">{{date_format( $load->created_at , 'd-M-Y')  }}</span></p>
                    </div>
                </div>
                    @include('loads.show_fields')
            </div>
        </div>
    </div>
@endsection

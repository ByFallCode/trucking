@extends('layouts.app')

@section('content')
    <section>
        <div class="container-fluid">
            <div class="row px-4 py-1">
                <div class="col-sm-6">
                    <h4>Load Details</h4>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('printLoad', $load->id) }}" target="_blank" class="btn btn-warning">Print load <i class="fa fa-print"></i></a>

                    <a href="{{ route('loads.index') }}" class="btn btn-success mr-3">
                        <i class="fa fa-chevron-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <div class="card bg-success">
            @include('loads.show_fields')
        </div>
    </div>
@endsection

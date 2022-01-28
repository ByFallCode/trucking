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
        <div class="card bg-success">
            @include('loads.show_fields')
        </div>
    </div>
@endsection

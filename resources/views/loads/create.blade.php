@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Load</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('loads.index') }}" class="btn btn-success mr-3">
                        <i class="fa fa-chevron-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')
        @include('flash::message')


        <div class="card">

            <form action="{{ route('loads.store') }}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">


                <div class="card-body">

                    @include('loads.fields')

                </div>

                <div class="card-footer">
                    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
                    <a href="{{ route('loads.index') }}" class="btn btn-default">Cancel</a>
                </div>

            </form>

        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1> Details of Carriers {{ $carriers->name }}</h1>
                    @isset($first)
                        <h5 class="text-success">Between {{ $first }} and {{ $second }}</h5>
                    @endisset
                </div>
                <div class="col-sm-4">
{{--
                    <a href="{{ route('printCarrier', $carriers->id) }}" target="_blank" class="btn btn-warning">Print Carrier <i class="fa fa-print"></i></a>
--}}
                    <a class="btn btn-default float-right"
                       href="{{ route('carriers.index') }}">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <div class="card">
            <div class="card-header">
                <form action="{{ route('searchBy2Date') }}" method="post">

                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                            <!-- Date range -->
                        <div class="form-group col-6 offset-3">
                            <label>Search between 2 Date:</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="far fa-calendar-alt"></i>
                              </span>
                                </div>
                                <input type="number" hidden name="id" value="{{$carriers->id}}">
                                <input type="text" class="form-control float-right mr-5" id="reservation" name="plage">

                                {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}

                            </div>
                            <!-- /.input group -->

                        </div>

                </form>
                <!-- /.form group -->
            </div>
            <div class="card-body">
                <div class="row">
                    @include('carriers.show_fields')
                </div>
            </div>
        </div>
    </div>
@endsection

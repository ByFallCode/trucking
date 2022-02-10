@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>
                        Driver Details
                        @isset($first)
                            <span class="text-success h3">Between {{ $first }} and {{ $second }}</span>
                        @endisset
                    </h1>
                </div>
                <div class="col-sm-3 navbar">
                    @isset($first)
                        <a class="btn btn-success float-right"
                           href="{{ route('drivers.index') }}">
                            <i class="fa fa-list"></i>
                            Liste
                        </a>
                    @endisset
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
            <div class="card-header">
                <form action="{{ route('searchDriverBy2Date') }}" method="post">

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
                            <input type="number" hidden name="id" value="{{$driver->id}}">
                            <input type="text" class="form-control float-right mr-5" id="reservation" name="plage">

                            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}

                        </div>
                        <!-- /.input group -->

                    </div>

                </form>
                <!-- /.form group -->
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-center border">
                        {!! Form::label('etat', "Number of load not paid:") !!}
                        <p> <span class="badge-success font-weight-bold px-3 h5">{{count($loads)  }}</span></p>
                    </div>
                    <div class="col-sm-4 border">
                        {!! Form::label('name', "Amount paid for this week:") !!}
                        <p class="h3 text-success">{{ $sumDP}}</p>
                    </div>
                    <div class="col-sm-4 border">
                        {!! Form::label('name', "The week :") !!}
                        <p>
                            <h5  class="text-success">
                                @isset($first)
                                {{ $first }} and {{ $second }}
                                    @else
                                    {{ date_format($start, 'm-d-Y') }} to  {{ date_format($end, 'm-d-Y') }}
                                @endisset
                            </h5>
                        </p>
                    </div>
                </div>
                @include('drivers.show_fields')
            </div>
        </div>
    </div>
@endsection

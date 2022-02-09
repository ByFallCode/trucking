@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Carrier Pays
                        @isset($first)
                            <span class="text-success">Between {{ $first }} and {{ $second }}</span>
                        @endisset
                    </h1>
                </div>
                <div class="col-sm-6">
                    @isset($first)
                        <a class="btn btn-success float-right"
                           href="{{ route('carrierPays.index') }}">
                            <i class="fa fa-list"></i>
                            Liste
                        </a>
                    @else
                        <a class="btn btn-primary float-right"
                           href="{{ route('carrierPays.create') }}">
                            Add New
                        </a>
                    @endisset

                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">

            <div class="card-header">
                <form action="{{ route('searchCarrierPayBy2Date') }}" method="post">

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
                            <input type="text" class="form-control float-right mr-5" id="reservation" name="plage">

                            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}

                        </div>
                        <!-- /.input group -->
                    </div>
                </form>
                <!-- /.form group -->
            </div>

            <div class="card-body p-0">
                @include('carrier_pays.table')

                <div class="card-footer clearfix">
                    <div class="float-right">

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection


@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        @isset($all) All @endisset
                        @isset($k2m) K2M @endisset
                        @isset($arm) Arm @endisset
                        loads
                        @isset($first)
                            between <span>{{ $first }} and {{ $second }}</span>
                        @endisset
                    </h1>
                </div>
                <div class="col-sm-4">
                   <a class="btn btn-primary" href="{{route("k2mLoads")}}">K2M load</a>
                    <a class="btn btn-info" href="{{route("armLoads")}}">ARM load</a>
                    <a class="btn btn-success" href="{{route("loads.index")}}"><i class="fa fa-list"></i> All load</a>
                    <button class="btn btn-warning" id="print">Print <i class="fa fa-print"></i></button>
                </div>
                <div class="col-sm-2 text-right">
                    <a href="{{ route('loads.create') }}" class="btn btn-success mr-3">
                        Add New <i class="fa fa-plus-circle"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">
            <div class="card-header">
                @isset($all) <form action="{{ route('searchLoadBy2Date') }}" method="post"> @endisset
                @isset($k2m) <form action="{{ route('searchK2MLoadBy2Date') }}" method="post"> @endisset
                @isset($arm) <form action="{{ route('searchARMLoadBy2Date') }}" method="post"> @endisset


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
                    </form>
                </form>
            </div>
            <div class="card-body p-0">
                @include('loads.table')

                <div class="card-footer clearfix">
                    <div class="float-right">

                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        //$('#example1').removeAttr('id')

        $('#print').click(function () {
            window.addEventListener("load", window.print());
        })
    </script>

@endsection


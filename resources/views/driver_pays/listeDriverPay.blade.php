@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                        @isset($all) <form action="{{ route('searchDriverPayBy2Date') }}" method="post"> @endisset
                            @isset($k2m) <form action="{{ route('searchK2MDriverPayBy2Date') }}" method="post"> @endisset
                                @isset($arm) <form action="{{ route('searchARMDriverPayBy2Date') }}" method="post"> @endisset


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

                <div class="col-sm-4">
                    <div class="note-btn-group float-right">
                        <a class="btn btn-primary" href="{{route("k2mDriverPay")}}"><i class="fa fa-truck-pickup"></i> K2M</a>
                        <a class="btn btn-info" href="{{route("armDriverPay")}}"><i class="fa fa-truck-monster"></i> ARM</a>
                        <a class="btn btn-success" href="{{route("listeDriverPay")}}"><i class="fa fa-truck-loading"></i> All</a>
                        <button class="btn btn-warning mr-2" id="print">Print <i class="fa fa-print"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">

            <div class="card-header text-center bg-success">
                <!-- /.form group -->
                <h1>

                    @isset($all) All @endisset
                    @isset($k2m) K2M @endisset
                    @isset($arm) Arm @endisset
                        driver Pay
                    @isset($first)
                        between <span>{{ $first }} and {{ $second }}</span>
                    @endisset
                </h1>
            </div>

            <div class="card-body p-0">
                @include('driver_pays.table')

                <div class="card-footer clearfix">
                    <div class="float-right">

                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        $('#print').click(function () {
            window.addEventListener("load", window.print());
        })
    </script>
@endsection


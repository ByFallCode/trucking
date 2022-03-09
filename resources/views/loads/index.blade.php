@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-4">
                    <h1>
                        @isset($loads) All @endisset
                        @isset($k2mLoads) K2M @endisset
                        @isset($armLoads) Arm @endisset
                        loads
                    </h1>
                </div>
                <div class="col-sm-4">
                   <a class="btn btn-primary" href="{{route("k2mLoads")}}">K2M load</a>
                    <a class="btn btn-info" href="{{route("armLoads")}}">ARM load</a>
                    <a class="btn btn-success" href="{{route("loads.index")}}"><i class="fa fa-list"></i> All load</a>
                    <button class="btn btn-warning" id="print">Print <i class="fa fa-print"></i></button>
                </div>
                <div class="col-sm-4 text-right">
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


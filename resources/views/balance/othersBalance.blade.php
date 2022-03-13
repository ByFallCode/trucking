@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
     <span>
            <a href="{{route('k2mBalance')}}" class="btn btn-info m-2">K2M bank</a>
    </span>
    <div class="card-header bg-success text-center">
        <h5>
            Virtual Bank of Arm Logistics
            @isset($first)
                <span>{{ $first }} and {{ $second }}</span>
            @endisset
        </h5>
    </div>
    <div class="card-header">
        <form action="{{ route('searchOthersBalanceBy2Date') }}" method="post">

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

    @include("balance.balance")
</div>
<!-- /.card -->

@endsection

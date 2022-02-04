@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
     <span>
            <a href="{{route('k2mBalance')}}" class="btn btn-info m-2">K2M bank</a>
    </span>
    <div class="card-header bg-success text-center">
        <h5>Virtual Bank of others carriers</h5>
    </div>
    @include("balance.balance")
</div>
<!-- /.card -->

@endsection

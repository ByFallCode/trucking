@extends('layouts.app')

@section('content')

<!-- Default box -->
<div class="card">
    <span>
            <a href="{{route('othersBalance')}}" class="btn btn-info m-2">Arm bank</a>
    </span>
    <div class="card-header bg-success flex-lg-column">
        <h5>Virtual Bank of K2M</h5>
    </div>
    @include("balance.balance")
</div>
<!-- /.card -->

@endsection

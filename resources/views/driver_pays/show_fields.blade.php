<!-- Load Id Field -->
<div class="col-sm-12">
    {!! Form::label('load_id', 'Load Id:') !!}
    <p>{{ $driverPay->load_id }}</p>
</div>

<!-- Paymentmethod Field -->
<div class="col-sm-12">
    {!! Form::label('paymentMethod', 'Paymentmethod:') !!}
    <p>{{ $driverPay->paymentMethod }}</p>
</div>

<!-- Amount Field -->
<div class="col-sm-12">
    {!! Form::label('amount', 'Amount:') !!}
    <p>{{ $driverPay->amount }}</p>
</div>

<!-- Trailerpay Field -->
<div class="col-sm-12">
    {!! Form::label('trailerPay', 'Trailerpay:') !!}
    <p>{{ $driverPay->trailerPay }}</p>
</div>

<!-- Fuel Field -->
<div class="col-sm-12">
    {!! Form::label('fuel', 'Fuel:') !!}
    <p>{{ $driverPay->fuel }}</p>
</div>

<!-- Advance Field -->
<div class="col-sm-12">
    {!! Form::label('advance', 'Advance:') !!}
    <p>{{ $driverPay->advance }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $driverPay->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $driverPay->user_modified }}</p>
</div>


<!-- Carrier Id Field -->
<div class="col-sm-12">
    {!! Form::label('carrier_id', 'Carrier Id:') !!}
    <p>{{ $carrierPay->carrier_id }}</p>
</div>

<!-- Paymenttype Field -->
<div class="col-sm-12">
    {!! Form::label('paymentType', 'Paymenttype:') !!}
    <p>{{ $carrierPay->paymentType }}</p>
</div>

<!-- Amount Field -->
<div class="col-sm-12">
    {!! Form::label('amount', 'Amount:') !!}
    <p>{{ $carrierPay->amount }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $carrierPay->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $carrierPay->user_modified }}</p>
</div>


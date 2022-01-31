<!-- Carrier Id Field -->
<div class="form-group col-sm-4">
    {!! Form::label('carrier_id', 'Carrier:') !!}
    {!! Form::select('carrier_id', $carriers, old('carrier_id'), ['class' => 'form-control']) !!}
</div>

<!-- Paymenttype Field -->
<div class="form-group col-sm-4">
    {!! Form::label('paymentType', 'Paymenttype:') !!}
    {!! Form::select('paymentType', $paymentType, old('paymentType'), ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-4">
    {!! Form::label('amount', 'Amount:') !!}
    {!! Form::number('amount', null, ['class' => 'form-control']) !!}
</div>


<!-- Paymenttype Field -->
<div class="form-group col-sm-6">
    {!! Form::label('paymentType', 'Balance pick from:') !!}
    {!! Form::select('balancePay', $balancePay, old('balancePay'), ['class' => 'form-control']) !!}
</div>

<!-- Carrier Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('carrier_id', 'Carrier:') !!}
    {!! Form::select('carrier_id', $carriers, old('carrier_id'), ['class' => 'form-control']) !!}
</div>

<!-- Paymenttype Field -->
<div class="form-group col-sm-6">
    {!! Form::label('paymentType', 'Paymenttype:') !!}
    {!! Form::select('paymentType', $paymentType, old('paymentType'), ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-6">
    {!! Form::label('amount', 'Amount:') !!}
    {!! Form::number('amount', null, ['class' => 'form-control']) !!}
</div>
<!-- Amount Field -->
<div class="form-group col-sm-6">
    {!! Form::label('notes', 'notes:') !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control','rows'=>2]) !!}
</div>

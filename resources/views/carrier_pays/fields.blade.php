
<!-- Paymenttype Field -->
<div class="form-group col-sm-4">
    {!! Form::label('paymentType', 'Balance pick from:') !!}
    {!! Form::select('balancePay', $balancePay, old('balancePay'), ['class' => 'form-control']) !!}
</div>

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
<div class="form-group col-sm-3">
    {!! Form::label('amount', 'Amount:') !!}
    {!! Form::number('amount', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('insurance', 'Insurance:') !!}
    {!! Form::number('insurance', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('repair', 'Repair:') !!}
    {!! Form::number('repair', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('fuel', 'Fuel:') !!}
    {!! Form::number('fuel', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('parts', 'Parts:') !!}
    {!! Form::number('parts', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('labor', 'Labor:') !!}
    {!! Form::number('labor', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('truckPayment', 'Truck Payment:') !!}
    {!! Form::number('truckPayment', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-3">
    {!! Form::label('lumper', 'Lumper:') !!}
    {!! Form::number('lumper', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-12 col-md-12">
    {!! Form::label('notes', 'notes:') !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control','rows'=>2]) !!}
</div>

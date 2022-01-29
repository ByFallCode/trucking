<!-- Load Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('load_id', 'Load Id:') !!}
    {!! Form::number('load_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Paymentmethod Field -->
<div class="form-group col-sm-6">
    {!! Form::label('paymentMethod', 'Paymentmethod:') !!}
    {!! Form::text('paymentMethod', null, ['class' => 'form-control']) !!}
</div>

<!-- Amount Field -->
<div class="form-group col-sm-6">
    {!! Form::label('amount', 'Amount:') !!}
    {!! Form::number('amount', null, ['class' => 'form-control']) !!}
</div>

<!-- Trailerpay Field -->
<div class="form-group col-sm-6">
    {!! Form::label('trailerPay', 'Trailerpay:') !!}
    {!! Form::number('trailerPay', null, ['class' => 'form-control']) !!}
</div>

<!-- Fuel Field -->
<div class="form-group col-sm-6">
    {!! Form::label('fuel', 'Fuel:') !!}
    {!! Form::number('fuel', null, ['class' => 'form-control']) !!}
</div>

<!-- Advance Field -->
<div class="form-group col-sm-6">
    {!! Form::label('advance', 'Advance:') !!}
    {!! Form::number('advance', null, ['class' => 'form-control']) !!}
</div>

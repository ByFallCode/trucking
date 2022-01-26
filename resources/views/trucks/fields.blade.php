<!-- Trucknumber Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('truckNumber', 'Trucknumber:') !!}
    {!! Form::text('truckNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Truckname Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('truckName', 'Truckname:') !!}
    {!! Form::text('truckName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Vinnumber Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('vinNumber', 'Vinnumber:') !!}
    {!! Form::text('vinNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Licenseplate Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('licensePlate', 'Licenseplate:') !!}
    {!! Form::text('licensePlate', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Miles Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('miles', 'Miles:') !!}
    {!! Form::number('miles', null, ['class' => 'form-control']) !!}
</div>

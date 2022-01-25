<!-- Trucknumber Field -->
<div class="form-group col-sm-6">
    {!! Form::label('truckNumber', 'Trucknumber:') !!}
    {!! Form::text('truckNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Truckname Field -->
<div class="form-group col-sm-6">
    {!! Form::label('truckName', 'Truckname:') !!}
    {!! Form::text('truckName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Vinnumber Field -->
<div class="form-group col-sm-6">
    {!! Form::label('vinNumber', 'Vinnumber:') !!}
    {!! Form::text('vinNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Licenseplate Field -->
<div class="form-group col-sm-6">
    {!! Form::label('licensePlate', 'Licenseplate:') !!}
    {!! Form::text('licensePlate', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Miles Field -->
<div class="form-group col-sm-6">
    {!! Form::label('miles', 'Miles:') !!}
    {!! Form::number('miles', null, ['class' => 'form-control']) !!}
</div>

<!-- User Created Field -->
<div class="form-group col-sm-6">
    {!! Form::label('user_created', 'User Created:') !!}
    {!! Form::number('user_created', null, ['class' => 'form-control']) !!}
</div>

<!-- User Modified Field -->
<div class="form-group col-sm-6">
    {!! Form::label('user_modified', 'User Modified:') !!}
    {!! Form::number('user_modified', null, ['class' => 'form-control']) !!}
</div>
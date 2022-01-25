<!-- Firstname Field -->
<div class="form-group col-sm-6">
    {!! Form::label('firstName', 'Firstname:') !!}
    {!! Form::text('firstName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Lastname Field -->
<div class="form-group col-sm-6">
    {!! Form::label('lastName', 'Lastname:') !!}
    {!! Form::text('lastName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Telephone Field -->
<div class="form-group col-sm-6">
    {!! Form::label('telephone', 'Telephone:') !!}
    {!! Form::text('telephone', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Email Field -->
<div class="form-group col-sm-6">
    {!! Form::label('email', 'Email:') !!}
    {!! Form::email('email', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Truck Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('truck_id', 'Truck Id:') !!}
    {!! Form::number('truck_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Fuelcard Field -->
<div class="form-group col-sm-6">
    {!! Form::label('fuelCard', 'Fuelcard:') !!}
    {!! Form::text('fuelCard', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Notes Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('notes', 'Notes:') !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control']) !!}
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
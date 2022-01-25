<!-- Firstname Field -->
<div class="col-sm-12">
    {!! Form::label('firstName', 'Firstname:') !!}
    <p>{{ $driver->firstName }}</p>
</div>

<!-- Lastname Field -->
<div class="col-sm-12">
    {!! Form::label('lastName', 'Lastname:') !!}
    <p>{{ $driver->lastName }}</p>
</div>

<!-- Telephone Field -->
<div class="col-sm-12">
    {!! Form::label('telephone', 'Telephone:') !!}
    <p>{{ $driver->telephone }}</p>
</div>

<!-- Email Field -->
<div class="col-sm-12">
    {!! Form::label('email', 'Email:') !!}
    <p>{{ $driver->email }}</p>
</div>

<!-- Truck Id Field -->
<div class="col-sm-12">
    {!! Form::label('truck_id', 'Truck Id:') !!}
    <p>{{ $driver->truck_id }}</p>
</div>

<!-- Fuelcard Field -->
<div class="col-sm-12">
    {!! Form::label('fuelCard', 'Fuelcard:') !!}
    <p>{{ $driver->fuelCard }}</p>
</div>

<!-- Notes Field -->
<div class="col-sm-12">
    {!! Form::label('notes', 'Notes:') !!}
    <p>{{ $driver->notes }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $driver->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $driver->user_modified }}</p>
</div>


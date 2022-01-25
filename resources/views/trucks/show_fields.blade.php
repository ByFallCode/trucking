<!-- Trucknumber Field -->
<div class="col-sm-12">
    {!! Form::label('truckNumber', 'Trucknumber:') !!}
    <p>{{ $truck->truckNumber }}</p>
</div>

<!-- Truckname Field -->
<div class="col-sm-12">
    {!! Form::label('truckName', 'Truckname:') !!}
    <p>{{ $truck->truckName }}</p>
</div>

<!-- Vinnumber Field -->
<div class="col-sm-12">
    {!! Form::label('vinNumber', 'Vinnumber:') !!}
    <p>{{ $truck->vinNumber }}</p>
</div>

<!-- Licenseplate Field -->
<div class="col-sm-12">
    {!! Form::label('licensePlate', 'Licenseplate:') !!}
    <p>{{ $truck->licensePlate }}</p>
</div>

<!-- Miles Field -->
<div class="col-sm-12">
    {!! Form::label('miles', 'Miles:') !!}
    <p>{{ $truck->miles }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $truck->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $truck->user_modified }}</p>
</div>


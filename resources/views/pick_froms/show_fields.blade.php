<!-- Name Field -->
<div class="col-sm-12">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $pickFrom->name }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $pickFrom->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $pickFrom->user_modified }}</p>
</div>


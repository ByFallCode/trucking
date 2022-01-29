<!-- Name Field -->
<div class="col-sm-12">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $param->name }}</p>
</div>

<!-- Value Field -->
<div class="col-sm-12">
    {!! Form::label('value', 'Value:') !!}
    <p>{{ $param->value }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $param->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $param->user_modified }}</p>
</div>


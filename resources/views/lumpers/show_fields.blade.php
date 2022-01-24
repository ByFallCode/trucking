<!-- Load Id Field -->
<div class="col-sm-12">
    {!! Form::label('load_id', 'Load Id:') !!}
    <p>{{ $lumper->load_id }}</p>
</div>

<!-- Lumper Field -->
<div class="col-sm-12">
    {!! Form::label('lumper', 'Lumper:') !!}
    <p>{{ $lumper->lumper }}</p>
</div>

<!-- Repair Field -->
<div class="col-sm-12">
    {!! Form::label('repair', 'Repair:') !!}
    <p>{{ $lumper->repair }}</p>
</div>

<!-- User Created Field -->
<div class="col-sm-12">
    {!! Form::label('user_created', 'User Created:') !!}
    <p>{{ $lumper->user_created }}</p>
</div>

<!-- User Modified Field -->
<div class="col-sm-12">
    {!! Form::label('user_modified', 'User Modified:') !!}
    <p>{{ $lumper->user_modified }}</p>
</div>


<!-- Load Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('load_id', 'Load Id:') !!}
    {!! Form::number('load_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Lumper Field -->
<div class="form-group col-sm-6">
    {!! Form::label('lumper', 'Lumper:') !!}
    {!! Form::text('lumper', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Repair Field -->
<div class="form-group col-sm-6">
    {!! Form::label('repair', 'Repair:') !!}
    {!! Form::text('repair', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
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
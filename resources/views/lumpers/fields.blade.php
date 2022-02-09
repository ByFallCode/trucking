<!-- Load Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('load_id', 'Load:') !!}
    <input type="text" class="form-control" disabled value="{{$lumper->loadModel->loadNumber}}">
    <input type="text" name="load_id" hidden value=" {{$lumper->loadModel->id}}">
</div>
<!-- Lumper Field -->
<div class="form-group col-sm-6">
    {!! Form::label('lumper', 'Lumper:') !!}
    {!! Form::number('lumper', null, ['class' => 'form-control']) !!}
</div>

<!-- Notes Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('notes', 'Notes:') !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows'=>2]) !!}
</div>

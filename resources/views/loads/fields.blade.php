<!-- Loadnumber Field -->
<div class="form-group col-sm-6">
    {!! Form::label('loadNumber', 'Loadnumber:') !!}
    {!! Form::text('loadNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Shipper Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('shipper_id', 'Shipper Id:') !!}
    {!! Form::number('shipper_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Driver Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('driver_id', 'Driver Id:') !!}
    {!! Form::number('driver_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Truck Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('truck_id', 'Truck Id:') !!}
    {!! Form::number('truck_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Trailernumber Field -->
<div class="form-group col-sm-6">
    {!! Form::label('trailerNumber', 'Trailernumber:') !!}
    {!! Form::text('trailerNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Pickfrom Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('pickFrom_id', 'Pickfrom Id:') !!}
    {!! Form::number('pickFrom_id', null, ['class' => 'form-control']) !!}
</div>

<!-- Pf Timein Field -->
<div class="form-group col-sm-6">
    {!! Form::label('PF_timeIn', 'Pf Timein:') !!}
    {!! Form::text('PF_timeIn', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
</div>

<!-- Pf Timeout Field -->
<div class="form-group col-sm-6">
    {!! Form::label('PF_timeOut', 'Pf Timeout:') !!}
    {!! Form::text('PF_timeOut', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
</div>

<!-- Pf Pickdate Field -->
<div class="form-group col-sm-6">
    {!! Form::label('PF_pickDate', 'Pf Pickdate:') !!}
    {!! Form::text('PF_pickDate', null, ['class' => 'form-control','id'=>'PF_pickDate']) !!}
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#PF_pickDate').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            useCurrent: true,
            sideBySide: true
        })
    </script>
@endpush

<!-- Destination Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('destination_id', 'Destination Id:') !!}
    {!! Form::number('destination_id', null, ['class' => 'form-control']) !!}
</div>

<!-- D Timein Field -->
<div class="form-group col-sm-6">
    {!! Form::label('D_timeIn', 'D Timein:') !!}
    {!! Form::text('D_timeIn', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
</div>

<!-- D Timeout Field -->
<div class="form-group col-sm-6">
    {!! Form::label('D_timeOut', 'D Timeout:') !!}
    {!! Form::text('D_timeOut', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
</div>

<!-- D Dropdate Field -->
<div class="form-group col-sm-6">
    {!! Form::label('D_dropDate', 'D Dropdate:') !!}
    {!! Form::text('D_dropDate', null, ['class' => 'form-control','id'=>'D_dropDate']) !!}
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#D_dropDate').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            useCurrent: true,
            sideBySide: true
        })
    </script>
@endpush

<!-- Rate Field -->
<div class="form-group col-sm-6">
    {!! Form::label('rate', 'Rate:') !!}
    {!! Form::number('rate', null, ['class' => 'form-control']) !!}
</div>

<!-- Miles Field -->
<div class="form-group col-sm-6">
    {!! Form::label('miles', 'Miles:') !!}
    {!! Form::number('miles', null, ['class' => 'form-control']) !!}
</div>

<!-- Paid Field -->
<div class="form-group col-sm-6">
    <div class="form-check">
        {!! Form::hidden('paid', 0, ['class' => 'form-check-input']) !!}
        {!! Form::checkbox('paid', '1', null, ['class' => 'form-check-input']) !!}
        {!! Form::label('paid', 'Paid', ['class' => 'form-check-label']) !!}
    </div>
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
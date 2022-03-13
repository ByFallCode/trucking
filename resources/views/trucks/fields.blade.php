<!-- Trucknumber Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('truckNumber', 'Trucknumber:') !!}
    {!! Form::text('truckNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Truckname Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('truckName', 'Truckname:') !!}
    {!! Form::text('truckName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Vinnumber Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('vinNumber', 'Vinnumber:') !!}
    {!! Form::text('vinNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Licenseplate Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('licensePlate', 'Licenseplate:') !!}
    {!! Form::text('licensePlate', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Miles Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('miles', 'Miles:') !!}
    {!! Form::number('miles', null, ['class' => 'form-control']) !!}
</div>
<!-- Rate Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('registration', 'Registration') !!}
    @if(isset($truck) && $truck->registration != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($truck->registration) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($truck) && $truck->registration != null) ? $truck->registration : null}}
    <input type="file" value="{{ (isset($truck) && $truck->registration != null) ? $truck->registration : null}}" name="registration" class="form-control">
</div>

<!-- Miles Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('insurance', 'Insurance') !!}
    @if(isset($truck) && $truck->insurance != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($truck->insurance) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    <input type="file" value="{{ (isset($truck) && $truck->insurance != null) ? $truck->insurance : null}}" name="insurance" class="form-control">
</div>

<!-- Paid Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('IFTA', 'IFTA') !!}
    @if(isset($truck) && $truck->IFTA != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($truck->IFTA) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($truck) && $truck->invoice != null) ? $truck->IFTA : null}}
    <input type="file" value="{{ (isset($truck) && $truck->IFTA != null) ? $truck->IFTA : null}}" name="IFTA" class="form-control">
</div>

<!-- Paid Field -->
<div class="form-group col-sm-4 text-primary">
    {!! Form::label('UCR', 'UCR') !!}
    @if(isset($truck) && $truck->UCR != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($truck->UCR) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($truck) && $truck->UCR != null) ? $truck->UCR : null}}
    <input type="file" value="{{ (isset($truck) && $truck->UCR != null) ? $truck->UCR : null}}" name="invoice" class="form-control">
</div>

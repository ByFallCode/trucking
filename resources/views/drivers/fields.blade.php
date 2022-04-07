<!-- Firstname Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('firstName', 'Firstname:') !!}
    {!! Form::text('firstName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Lastname Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('lastName', 'Lastname:') !!}
    {!! Form::text('lastName', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Telephone Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('telephone', 'Telephone:') !!}
    {!! Form::text('telephone', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

<!-- Email Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('email', 'Email:') !!}
    {!! Form::email('email', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>


<!-- truck Id Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('truck_id', 'Truck:') !!}
    <a class="btn btn-primary btn-sm float-right mb-2"
       href="#" data-toggle="modal" id="mediumButton5" data-target="#mediumModal5"
       data-attr="{{ url('createNewTruck') }}" title="Create a pick from">
        New truck <i class="fa fa-plus-circle text-light"></i>
    </a>
{!! Form::select('truck_id', $trucks, old('truck_id'), ['class' => 'form-control select2bs4']) !!}
<!-- medium modal -->
    <div class="modal fade" id="mediumModal5" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body" id="mediumBody5">
                    <div>
                        <!-- the result to be displayed apply here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fuelcard Field -->
<div class="form-group col-sm-6 text-primary">
    {!! Form::label('fuelCard', 'Fuelcard:') !!}
    {!! Form::text('fuelCard', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
</div>

{{-----------------------------   Files --------------------------------------------}}

<!-- driverLicense Field -->
<div class="form-group col-sm-3 text-primary">
    {!! Form::label('driverLicense', 'Driver License') !!}
    @if(isset($driver) && $driver->driverLicense != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->driverLicense) }}">View file <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($driver) && $driver->driverLicense != null) ? $driver->driverLicense : null}}
    <input type="file" value="{{ (isset($driver) && $driver->driverLicense != null) ? $driver->driverLicense : null}}" name="driverLicense" class="form-control">
</div>

<!-- SSC Field -->
<div class="form-group col-sm-3 text-primary">
    {!! Form::label('SSC', 'SSC') !!}
    @if(isset($driver) && $driver->SSC != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->SSC) }}">View file <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($driver) && $driver->SSC != null) ? $driver->SSC : null}}
    <input type="file" value="{{ (isset($driver) && $driver->SSC != null) ? $driver->SSC : null}}" name="SSC" class="form-control">
</div>

<!-- medicalCard Field -->
<div class="form-group col-sm-3 text-primary">
    {!! Form::label('medicalCard', 'MEdical card') !!}
    @if(isset($driver) && $driver->medicalCard != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->medicalCard) }}">View file <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($driver) && $driver->medicalCard != null) ? $driver->medicalCard : null}}
    <input type="file" value="{{ (isset($driver) && $driver->medicalCard != null) ? $driver->medicalCard : null}}" name="medicalCard" class="form-control">
</div>

<!-- MVR Field -->
<div class="form-group col-sm-3 text-primary">
    {!! Form::label('MVR', 'MVR') !!}
    @if(isset($driver) && $driver->MVR != null)
        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->MVR) }}">View file <i class="fa fa-external-link-alt"></i></a></span>
    @else
        <span class="text-warning">file not inserted</span>
    @endif
    {{ (isset($driver) && $driver->MVR != null) ? $driver->MVR : null}}
    <input type="file" value="{{ (isset($driver) && $driver->MVR != null) ? $driver->MVR : null}}" name="MVR" class="form-control">
</div>

<!-- Notes Field -->
<div class="form-group col-sm-12 col-lg-12 text-primary">
    {!! Form::label('notes', 'Notes:') !!}
    {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2]) !!}
</div>

<script>
    $(document).on('click', '#mediumButton5', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                //console.log(result)
                $('#mediumModal5').modal("show");
                $('#mediumBody5').html(result).show();
            },
            error: function(jqXHR, testStatus, error) {
                console.log(error);
                alert("Page " + href + " cannot open. Error:" + error);
                $('#loader').hide();
            },
            complete: function() {
                $('#loader').hide();
            },
            timeout: 8000
        })
    });

</script>

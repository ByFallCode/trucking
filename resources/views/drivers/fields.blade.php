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

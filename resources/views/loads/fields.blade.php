
<div class="row mb-4 border p-1">
    <!-- Loadnumber Field -->
    <div class="form-group col-sm-6">
        {!! Form::label('loadNumber', 'Loadnumber:') !!}
        {!! Form::text('loadNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
    </div>

    <!-- Loadtype Field -->
    <div class="form-group col-sm-6">
        {!! Form::label('loadType', 'Loadtype:') !!}
        {!! Form::select('loadType', $loadType, old('loadType'), ['class' => 'form-control select2bs4']) !!}
    </div>
</div>

<div class="row mb-4 border p-1">

    <!-- Shipper Id Field -->
    <div class="form-group col-sm-3">
        {!! Form::label('shipper_id', 'Shipper:') !!}
        <a class="btn btn-primary btn-sm float-right mb-2"
           href="#" data-toggle="modal" id="mediumButton2" data-target="#mediumModal2"
           data-attr="{{ url('createShipper') }}" title="Create a shipper">
            New shipper <i class="fa fa-plus-circle text-light"></i>
        </a>
    {!! Form::select('shipper_id', $shippers, old('shipper_id'), ['class' => 'form-control select2bs4']) !!}

    <!-- medium modal -->
        <div class="modal fade" id="mediumModal2" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body" id="mediumBody2">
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

    <!-- Driver Id Field -->
    <div class="form-group col-sm-3">
        {!! Form::label('driver_id', 'Driver:') !!}
        <a class="btn btn-primary btn-sm float-right mb-2"
           href="#" data-toggle="modal" id="mediumButton1" data-target="#mediumModal1"
           data-attr="{{ url('createDriver') }}" title="Create a driver">
            New driver <i class="fa fa-plus-circle text-light"></i>
        </a>
    {!! Form::select('driver_id', $drivers, old('driver_id'), ['class' => 'form-control select2bs4']) !!}

    <!-- medium modal -->
        <div class="modal fade" id="mediumModal1" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body" id="mediumBody1">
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

    <!-- Pickfrom Id Field -->
    <div class="form-group col-sm-3">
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
    <!-- Trailernumber Field -->
    <div class="form-group col-sm-3">
        {!! Form::label('trailerNumber', 'Trailernumber:') !!}
        {!! Form::text('trailerNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55]) !!}
    </div>
</div>


<div class="row mb-4 border p-1">

    <!-- Pickfrom Id Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('pickFrom_id', 'Pickfrom:') !!}
        <a class="btn btn-primary btn-sm float-right mb-2"
           href="#" data-toggle="modal" id="mediumButton4" data-target="#mediumModal4"
           data-attr="{{ url('createPickFrom') }}" title="Create a pick from">
            New pick from <i class="fa fa-plus-circle text-light"></i>
        </a>
    {!! Form::select('pickFrom_id', $pickFroms, old('pickFrom_id'), ['class' => 'form-control select2bs4']) !!}
    <!-- medium modal -->
        <div class="modal fade" id="mediumModal4" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body" id="mediumBody4">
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

    <!-- Pickdate Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('pickDate', 'Pickdate:') !!}
        {!! Form::text('pickDate', null, ['class' => 'form-control','id'=>'pickDate']) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#pickDate').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

<!-- Timein Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('timeIn', 'Timein:') !!}
        {!! Form::text('timeIn', null, ['class' => 'form-control','maxlength' => 10,'maxlength' => 10]) !!}
    </div>
    @push('page_scripts')
        <script type="text/javascript">
            $('#timeIn').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush



<!-- Destination Id Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('destination_id', 'Destination:') !!}
        <a class="btn btn-primary btn-sm float-right mb-2"
           href="#" data-toggle="modal" id="mediumButton3" data-target="#mediumModal3"
           data-attr="{{ url('createNewDestination') }}" title="Create a destination">
            New destination <i class="fa fa-plus-circle text-light"></i>
        </a>
    {!! Form::select('destination_id', $destinations, old('destination_id'), ['class' => 'form-control select2bs4']) !!}
    <!-- medium modal -->
        <div class="modal fade" id="mediumModal3" tabindex="-1" role="dialog" aria-labelledby="mediumModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body" id="mediumBody3">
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

    <!-- Dropdate Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('dropDate', 'Dropdate:') !!}
        {!! Form::text('dropDate', null, ['class' => 'form-control','id'=>'dropDate']) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#dropDate').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

<!-- Timeout Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('timeOut', 'Timeout:') !!}
        {!! Form::text('timeOut', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
    </div>
    @push('page_scripts')
        <script type="text/javascript">
            $('#timeOut').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush
</div>



<div class="row  mb-4 border p-1">

    <!-- Rate Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('rate', 'Rate:') !!}
        {!! Form::number('rate', null, ['class' => 'form-control']) !!}
    </div>

    <!-- Miles Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('miles', 'Miles:') !!}
        {!! Form::number('miles', null, ['class' => 'form-control']) !!}
    </div>


    <!-- Paymentmethod Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('paymentMethod', 'Paymentmethod:') !!}
        {!! Form::select('paymentMethod', $paymentMethod, old('paymentMethod'), ['class' => 'form-control select2bs4']) !!}
    </div>

    <!-- Amount Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('amount', 'Amount:') !!}
        {!! Form::number('amount', null, ['class' => 'form-control']) !!}
    </div>

    <!-- Total Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('total', 'Total:') !!}
        {!! Form::number('total', null, ['class' => 'form-control']) !!}
    </div>

    <!-- Paid Field -->
    <div class="form-group col-sm-4">
        {!! Form::label('paid', 'Paid') !!}
        <select name="paid"  class="form-control">
            <option value="0">NON</option>
            <option value="1">OUI</option>
        </select>
    </div>
</div>


<script>
    // display a modal (medium modal)
    $(document).on('click', '#mediumButton1', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                console.log(result)
                $('#mediumModal1').modal("show");
                $('#mediumBody1').html(result).show();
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

    $(document).on('click', '#mediumButton2', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                console.log(result)
                $('#mediumModal2').modal("show");
                $('#mediumBody2').html(result).show();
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
                console.log(result)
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

    $(document).on('click', '#mediumButton3', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                console.log(result)
                $('#mediumModal3').modal("show");
                $('#mediumBody3').html(result).show();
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

    $(document).on('click', '#mediumButton4', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                console.log(result)
                $('#mediumModal4').modal("show");
                $('#mediumBody4').html(result).show();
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

        function getMessage() {
        $.ajax({
            type:'POST',
            url:'/getmsg',
            data:'_token = <?php echo csrf_token() ?>',
            success:function(data) {
                alert("ok")
            },
            error:function (err) {
                console.log(err)
            }
        });
    }
</script>

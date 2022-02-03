<div class="row mb-2 border p-2  bg-success">
    <!-- Loadnumber Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('loadNumber', 'Loadnumber:', ['class' => 'text-light']) !!}
        {!! Form::text('loadNumber', null, ['class' => 'form-control','maxlength' => 55,'maxlength' => 55, 'required', 'autofocus'=>true]) !!}
    </div>

    <!-- Shipper Id Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('shipper_id', 'Broker:', ['class' => 'text-light']) !!}
        <a class="btn btn-primary text-light btn-sm float-right"
           href="#" data-toggle="modal" id="mediumButton2" data-target="#mediumModal2"
           data-attr="{{ url('createShipper') }}" title="Create a shipper">
            New shipper <i class="fa fa-plus-circle text-light"></i>
        </a>
        <select name="shipper_id" id="shipper_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($shippers as $t)
                <option  value="{{$t->id}}" {{ (isset($load) && $load->shipper_id == $t->id) ? 'selected' : '' }}>{{$t->customerName}}</option>
            @endforeach
        </select>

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
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('driver_id', 'Driver:', ['class' => 'text-light']) !!}
        <a class="btn btn-primary text-light btn-sm float-right"
           href="#" data-toggle="modal" id="mediumButton1" data-target="#mediumModal1"
           data-attr="{{ url('createNewDriver') }}" title="Create a driver">
            New driver <i class="fa fa-plus-circle text-light"></i>
        </a>
        <select name="driver_id" id="driver_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($drivers as $t)
                <option {{ (isset($load) && $load->driver_id == $t->id) ? "selected" : "" }} value="{{$t->id}}">{{$t->firstName}} {{$t->lastName}}</option>
            @endforeach
        </select>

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
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('truck_id', 'Truck:', ['class' => 'text-light']) !!}
        <a class="btn btn-primary text-light btn-sm float-right"
           href="#" data-toggle="modal" id="mediumButton5" data-target="#mediumModal5"
           data-attr="{{ url('createNewTruck') }}" title="Create a new truck">
            New truck <i class="fa fa-plus-circle text-light"></i>
        </a>
        <select name="truck_id" id="truck_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($trucks as $t)
                <option {{ (isset($load) && $load->truck_id == $t->id ) ? "selected" : "" }} value="{{$t->id}}">{{$t->truckName}}</option>
             @endforeach
        </select>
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

</div>

<div class="row border mb-2 p-2  bg-success">
    <!-- Trailernumber Field -->
    <div class="form-group col-sm-3 col-lg-3 text-dark">
        {!! Form::label('carrier_id', 'Carrier:', ['class' => 'text-light']) !!}<br>
        <select name="carrier_id" id="carrier_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($carriers as $t)
                <option {{ (isset($load) && $load->carrier_id == $t->id )? "selected" : "" }} value="{{$t->id}}">{{$t->name}}</option>
            @endforeach
        </select>
    </div>

    <!-- Notes Field -->
    <div class="form-group col-sm-9 col-lg-9 text-dark">
        {!! Form::label('notes', 'Notes:', ['class' => 'text-light']) !!}
        {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' =>1]) !!}
    </div>
</div>

<div class="row mb-2 border p-2  bg-success">

    <!-- Pickfrom Id Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('pickFrom_id', 'Pickfrom:', ['class' => 'text-light']) !!}
        <a class="btn btn-primary text-light btn-sm float-right"
           href="#" data-toggle="modal" id="mediumButton4" data-target="#mediumModal4"
           data-attr="{{ url('createPickFrom') }}" title="Create a pick from">
            New pick from <i class="fa fa-plus-circle text-light"></i>
        </a>
        <select name="pickFrom_id" id="pickFrom_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($pickFroms as $t)
                <option {{ (isset($load) && $load->pickFrom_id == $t->id) ? "selected" : "" }} value="{{$t->id}}">{{$t->name}}</option>
            @endforeach
        </select>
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

    <!-- Pf Pickdate Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('PF_pickDate', 'Pf Pickdate:', ['class' => 'text-light']) !!}
        {!! Form::text('PF_pickDate', null, ['class' => 'form-control','id'=>'PF_pickDate']) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#PF_pickDate').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush


<!-- Pf Timein Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('PF_timeIn', 'Pf Timein:', ['class' => 'text-light']) !!}
        {!! Form::text('PF_timeIn', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#PF_timeIn').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush


<!-- Pf Timeout Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('PF_timeOut', 'Pf Timeout:', ['class' => 'text-light']) !!}
        {!! Form::text('PF_timeOut', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#PF_timeOut').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

</div>

<div class="row mb-2 border p-2  bg-success">

    <!-- Destination Id Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('destination_id', 'Destination:', ['class' => 'text-light']) !!}
        <a class="btn btn-primary text-light btn-sm float-right"
           href="#" data-toggle="modal" id="mediumButton3" data-target="#mediumModal3"
           data-attr="{{ url('createNewDestination') }}" title="Create a destination">
            New destination <i class="fa fa-plus-circle text-light"></i>
        </a>
        <select name="destination_id" id="destination_id" class="form-control" required>
            <option>-- Choose --</option>
            @foreach($destinations as $t)
                <option {{ (isset($load) && $load->destination_id == $t->id) ? "selected" : "" }} value="{{$t->id}}">{{$t->name}}</option>
            @endforeach
        </select>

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


    <!-- D Dropdate Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('D_dropDate', 'D Dropdate:', ['class' => 'text-light']) !!}
        {!! Form::text('D_dropDate', null, ['class' => 'form-control','id'=>'D_dropDate']) !!}
    </div>

    @push('page_scripts')
        <script type="text/javascript">
            $('#D_dropDate').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

    <!-- D Timein Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('D_timeIn', 'D Timein:', ['class' => 'text-light']) !!}
        {!! Form::text('D_timeIn', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
    </div>
    @push('page_scripts')
        <script type="text/javascript">
            $('#D_timeIn').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

    <!-- D Timeout Field -->
    <div class="form-group col-sm-3 text-dark">
        {!! Form::label('D_timeOut', 'D Timeout:', ['class' => 'text-light']) !!}
        {!! Form::text('D_timeOut', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
    </div>
    @push('page_scripts')
        <script type="text/javascript">
            $('#D_timeOut').datetimepicker({
                format: 'HH:mm',
                useCurrent: true,
                sideBySide: true
            })
        </script>
    @endpush

</div>

<div class="row border p-2  bg-success">

    <!-- Rate Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('rate', 'Rate:', ['class' => 'text-light']) !!}
        {!! Form::number('rate', null, ['class' => 'form-control']) !!}
    </div>

    <!-- Miles Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('miles', 'Miles:', ['class' => 'text-light']) !!}
        {!! Form::number('miles', null, ['class' => 'form-control']) !!}
    </div>

    <!-- Paid Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('paid', 'Paid', ['class' => 'text-light']) !!}
        {!! Form::select('paid', $paid, old('paid'), ['class' => 'form-control select2bs4']) !!}
    </div>
</div>

<div class="row border p-2 mt-2  bg-success">

    <!-- Rate Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('rateConfirmation', 'Rate confirmation', ['class' => 'text-light']) !!}<br>
        @if(isset($load) && $load->rateConfirmation != null)
            <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->rateConfirmation) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
        @else
            <span class="text-warning">file not inserted</span>
        @endif
        {{ (isset($load) && $load->rateConfirmation != null) ? $load->rateConfirmation : null}}
        <input type="file" value="{{ (isset($load) && $load->rateConfirmation != null) ? $load->rateConfirmation : null}}" name="rateConfirmation" class="form-control">
    </div>

    <!-- Miles Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('buildOfLoading', 'Build of loading', ['class' => 'text-light']) !!}<br>
        @if(isset($load) && $load->buildOfLoading != null)
            <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->buildOfLoading) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
        @else
            <span class="text-warning">file not inserted</span>
        @endif
        <input type="file" value="{{ (isset($load) && $load->buildOfLoading != null) ? $load->buildOfLoading : null}}" name="buildOfLoading" class="form-control">
    </div>

    <!-- Paid Field -->
    <div class="form-group col-sm-4 text-dark">
        {!! Form::label('invoice', 'Invoice', ['class' => 'text-light']) !!}<br>
        @if(isset($load) && $load->invoice != null)
            <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->invoice) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
        @else
            <span class="text-warning">file not inserted</span>
        @endif
        {{ (isset($load) && $load->invoice != null) ? $load->invoice : null}}
        <input type="file" value="{{ (isset($load) && $load->invoice != null) ? $load->invoice : null}}" name="invoice" class="form-control">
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
                //console.log(result)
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
                //console.log(result)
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
                //console.log(result)
                $('#mediumModal5').modal("show");
                $('#mediumBody5').html(result).show();
            },
            error: function(jqXHR, testStatus, error) {
                //console.log(error);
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
                //console.log(result)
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
                //console.log(result)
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

    $(document).ready(function(){

        $("#driver_id").change(function() {
            var driver = $(this).val();
            $.ajax({
                type:'GET',
                url:'/getDriverById/'+driver,
                success:function(data) {
                    let truck = $("#truck_id option:eq(" +data['truck_id']+")").val();
                    //console.log($("#truck_id option[value="+truck+"]"))
                    //console.log($("#truck_id option:eq(" +data['truck_id']+")").val());
                    // $("#truck_id").val($("#truck_id option:eq(" +data['truck_id']+")").val());
                    $("#truck_id option[value="+truck+"]").prop('selected', true);
                },
                error:function (err) {
                    console.log(err)
                }
            });
        });
    });
</script>


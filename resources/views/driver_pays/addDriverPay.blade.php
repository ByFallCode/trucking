
@include('adminlte-templates::common.errors')

<div class="card">

    {!! Form::open(['route' => 'driverPays.store']) !!}

    <div class="card-header bg-success text-center">
        <span class="h2">Pay a driver</span>
    </div>
    <div class="card-body">

        <div class="row">
            <!-- Load Id Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('load_id', 'Load:') !!}
                <input type="text" class="form-control" disabled value="{{$load->loadNumber}}">
                <input type="text" name="load_id" hidden value=" {{$load->id}}">
            </div>
            <!-- Load Id Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('load_id', 'Load Rate:') !!}
                <input type="text" class="form-control" disabled value="{{$load->rate}}">
                <input type="text" id="rate" name="rate" hidden value=" {{$load->rate}}">
            </div>

            <!-- Load Id Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('load_id', 'Load Miles:') !!}
                <input type="text" class="form-control" disabled value="{{$load->miles}}">
                <input type="text" id="miles" name="miles" hidden value=" {{$load->miles}}">
            </div>

            <!-- Paymentmethod Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('paymentMethod', 'Paymentmethod:') !!}
                {!! Form::select('paymentMethod', $paymentMethod, null, ['class' => 'form-control']) !!}
            </div>

            <!-- Amount Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('amount', 'Amount:') !!}
                {!! Form::number('amount', null, ['class' => 'form-control']) !!}
            </div>

            <!-- Trailerpay Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('trailerPay', 'Trailerpay:') !!}
                {!! Form::number('trailerPay', null, ['class' => 'form-control']) !!}
            </div>

            <div class="form-group col-sm-4">
                {!! Form::label('fuel', 'Fuel:') !!}
                {!! Form::number('fuel', null, ['class' => 'form-control']) !!}
            </div>

            <!-- Advance Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('advance', 'Advance:') !!}
                {!! Form::number('advance', null, ['class' => 'form-control']) !!}
            </div>

            <!-- Advance Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('insurance', 'Insurance:') !!}
                {!! Form::number('insurance', null, ['class' => 'form-control']) !!}
            </div>

            <!-- Advance Field -->
            <div class="form-group col-sm-4">
                {!! Form::label('detention', 'Detention:') !!}
                {!! Form::number('detention', null, ['class' => 'form-control']) !!}
            </div>

        <!-- Advance Field -->
            <div class="form-group col-sm-8" hidden>
                {!! Form::label('total', 'Total:') !!}
                {!! Form::number('total', null, ['class' => 'form-control', 'disabled']) !!}
            </div>

        </div>

    </div>

    <div class="card-footer">
        {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
        <a href="{{ route('driverPays.index') }}" class="btn btn-default">Cancel</a>
    </div>

    {!! Form::close() !!}

</div>

<script>

    $(document).ready(function(){
        var total = $("#total").val()
        //alert(montant_facture)
        $("#amount").keyup(function() {
            var amount = this.value;
            console.log(amount);
            $("#total").val(amount)
        });
    });
</script>

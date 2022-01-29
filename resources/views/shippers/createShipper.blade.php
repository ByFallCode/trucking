

<div class="content px-3">

    @include('adminlte-templates::common.errors')

    <div class="card">
        <div class="card-header bg-primary">
            Create new shipper
        </div>

        <div class="card-body">
            <form class="col" method="POST" action="{{ url('saveNewShipper') }}" id="myForm2">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="row">
                    @include('shippers.fields')
                </div>
                <button type="submit" class="btn btn-primary pull-right">Send</button>
            </form>
        </div>
    </div>
</div>

<script>
    $("#myForm2").submit(function(e){
        e.preventDefault(); //empêcher une action par défaut
        var form_url = $(this).attr("action"); //récupérer l'URL du formulaire
        var form_method = $(this).attr("method"); //récupérer la méthode GET/POST du formulaire
        var form_data = $(this).serialize(); //Encoder les éléments du formulaire pour la soumission

        $.ajax({
            url : form_url,
            type: form_method,
            data : form_data
        }).done(function(response){
            $('#mediumModal2').modal("hide");
            let shippers = response['shippers'];
            let shipper = response['shipper'];

            console.log(shippers)
            var htmlOptions = [];
            html = '<option>-- Choose --</option>';
            htmlOptions[htmlOptions.length] = html;
            for( let i = 0; i<shippers.length; i++) {
                //console.log(trucks[i]);
                html = '<option value="' + shippers[i].id + '">' + shippers[i].customerName + '</option>';
                htmlOptions[htmlOptions.length] = html;
            }

            // here you will empty the pre-existing data from you selectbox and will append the htmlOption created in the loop result
            $("#shipper_id").empty().append( htmlOptions.join('') );
            $("#shipper_id option[value="+shipper+"]").prop('selected', true);
        });
    });
</script>

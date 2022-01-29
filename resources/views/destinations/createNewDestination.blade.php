

<div class="content px-3">

    @include('adminlte-templates::common.errors')

    <div class="card">
        <div class="card-header bg-primary">
            Create new destination
        </div>

        <div class="card-body">
            <form class="col" method="POST" action="{{ url('saveNewDestination') }}" id="myForm4">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="row">
                    @include('destinations.fields')
                </div>
                <button type="submit" class="btn btn-primary pull-right">Send</button>
            </form>
        </div>
    </div>
</div>
<script>

    $("#myForm4").submit(function(e){
        e.preventDefault(); //empêcher une action par défaut
        var form_url = $(this).attr("action"); //récupérer l'URL du formulaire
        var form_method = $(this).attr("method"); //récupérer la méthode GET/POST du formulaire
        var form_data = $(this).serialize(); //Encoder les éléments du formulaire pour la soumission

        $.ajax({
            url : form_url,
            type: form_method,
            data : form_data
        }).done(function(response){
            $('#mediumModal3').modal("hide");
            let destinations = response['destinations'];
            let destination = response['destination'];
            var htmlOptions = [];
            html = '<option>-- Choose --</option>';
            htmlOptions[htmlOptions.length] = html;
            for( let i = 0; i<destinations.length; i++) {
                //console.log(trucks[i]);
                html = '<option value="' + destinations[i].id + '">' + destinations[i].name + '</option>';
                htmlOptions[htmlOptions.length] = html;
            }

            // here you will empty the pre-existing data from you selectbox and will append the htmlOption created in the loop result
            $("#destination_id").empty().append( htmlOptions.join('') );
            $("#destination_id option[value="+destination+"]").prop('selected', true);
        });
    });
</script>

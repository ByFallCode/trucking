

<div class="content px-3">

    @include('adminlte-templates::common.errors')

    <div class="card">
        <div class="card-header bg-primary">
            Create new truck
        </div>

        <div class="card-body">
            <form class="col" method="POST" action="{{ url('saveNewTruck') }}" id="myForm">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="row">
                    @include('trucks.fields')
                </div>
                <button type="submit" class="btn btn-primary pull-right">Send</button>
            </form>
        </div>
    </div>
</div>

<script>
   /* $("#myForm").submit(function(e){
        e.preventDefault(); //empêcher une action par défaut
        var form_url = $(this).attr("action"); //récupérer l'URL du formulaire
        var form_method = $(this).attr("method"); //récupérer la méthode GET/POST du formulaire
        var form_data = $(this).serialize(); //Encoder les éléments du formulaire pour la soumission

        $.ajax({
            url : form_url,
            type: form_method,
            data : form_data
        }).done(function(response){
            $("#res").html(response);
            $('#mediumModal5').modal("hide");
            $('#truck_id').load(document.URL +  ' #truck_id');
            //$('#truck_id').val(response['trucks']);
        });
    });
*/
</script>

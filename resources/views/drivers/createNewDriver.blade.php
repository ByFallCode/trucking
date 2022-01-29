

<div class="content px-3">
    <div class="card">
        <div class="card-header bg-primary">
            Create new driver
        </div>

        <div class="card-body">
            <form class="col" method="POST" action="{{ url('saveNewDriver') }}" id="myForm1">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="row">
                    @include('drivers.fields')
                </div>
                <button type="submit" class="btn btn-primary pull-right">Send</button>
            </form>
        </div>
    </div>
</div>


<script>
    $("#myForm1").submit(function(e){
        e.preventDefault(); //empêcher une action par défaut
        var form_url = $(this).attr("action"); //récupérer l'URL du formulaire
        var form_method = $(this).attr("method"); //récupérer la méthode GET/POST du formulaire
        var form_data = $(this).serialize(); //Encoder les éléments du formulaire pour la soumission

        $.ajax({
            url : form_url,
            type: form_method,
            data : form_data
        }).done(function(response){
            $('#mediumModal1').modal("hide");
            let drivers = response['drivers'];
            let driver = response['driver'];

            var htmlOptions = [];
            html = '<option>-- Choose --</option>';
            htmlOptions[htmlOptions.length] = html;
            for( let i = 0; i<drivers.length; i++) {
                //console.log(trucks[i]);
                html = '<option value="' + drivers[i].id + '">' + drivers[i].firstName + ' ' +drivers[i].lastName + '</option>';
                htmlOptions[htmlOptions.length] = html;
            }

            // here you will empty the pre-existing data from you selectbox and will append the htmlOption created in the loop result
            $("#driver_id").empty().append( htmlOptions.join('') );
            $("#driver_id option[value="+driver+"]").prop('selected', true);

            /*
            select trucks
             */
            $.ajax({
                type:'GET',
                url:'/getDriverById/'+driver,
                success:function(data) {
                    console.log($("#truck_id option:eq(" +data['truck_id']+")").val())
                    let truck = $("#truck_id option:eq(" +data['truck_id']+")").val();
                    $("#truck_id option[value="+truck+"]").prop('selected', true);
                },
                error:function (err) {
                    console.log(err)
                }
            });
        });
    });
</script>

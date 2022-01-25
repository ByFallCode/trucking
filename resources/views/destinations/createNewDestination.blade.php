

<div class="content px-3">

    @include('adminlte-templates::common.errors')

    <div class="card">
        <div class="card-header bg-primary">
            Create new destination
        </div>

        <div class="card-body">
            <form class="col" method="POST" action="{{ url('saveNewDestination') }}">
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


</script>

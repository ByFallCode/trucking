<div class="table-responsive">
    <table class="table" id="loads-table">
        <thead>
        <tr>
            <th>Loadnumber</th>
        <th>Shipper Id</th>
        <th>Driver Id</th>
        <th>Truck Id</th>
        <th>Trailernumber</th>
        <th>Pickfrom Id</th>
        <th>Pf Timein</th>
        <th>Pf Timeout</th>
        <th>Pf Pickdate</th>
        <th>Destination Id</th>
        <th>D Timein</th>
        <th>D Timeout</th>
        <th>D Dropdate</th>
        <th>Rate</th>
        <th>Miles</th>
        <th>Paid</th>
        <th>Notes</th>
        <th>User Created</th>
        <th>User Modified</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($loads as $load)
            <tr>
                <td>{{ $load->loadNumber }}</td>
            <td>{{ $load->shipper_id }}</td>
            <td>{{ $load->driver_id }}</td>
            <td>{{ $load->truck_id }}</td>
            <td>{{ $load->trailerNumber }}</td>
            <td>{{ $load->pickFrom_id }}</td>
            <td>{{ $load->PF_timeIn }}</td>
            <td>{{ $load->PF_timeOut }}</td>
            <td>{{ $load->PF_pickDate }}</td>
            <td>{{ $load->destination_id }}</td>
            <td>{{ $load->D_timeIn }}</td>
            <td>{{ $load->D_timeOut }}</td>
            <td>{{ $load->D_dropDate }}</td>
            <td>{{ $load->rate }}</td>
            <td>{{ $load->miles }}</td>
            <td>{{ $load->paid }}</td>
            <td>{{ $load->notes }}</td>
            <td>{{ $load->user_created }}</td>
            <td>{{ $load->user_modified }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('loads.show', [$load->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('loads.edit', [$load->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger btn-xs', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

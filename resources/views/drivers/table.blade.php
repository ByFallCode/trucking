<div class="table-responsive">
    <table class="table" id="drivers-table">
        <thead>
        <tr>
            <th>Firstname</th>
        <th>Lastname</th>
        <th>Telephone</th>
        <th>Email</th>
        <th>Truck Id</th>
        <th>Fuelcard</th>
        <th>Notes</th>
        <th>User Created</th>
        <th>User Modified</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->firstName }}</td>
            <td>{{ $driver->lastName }}</td>
            <td>{{ $driver->telephone }}</td>
            <td>{{ $driver->email }}</td>
            <td>{{ $driver->truck_id }}</td>
            <td>{{ $driver->fuelCard }}</td>
            <td>{{ $driver->notes }}</td>
            <td>{{ $driver->user_created }}</td>
            <td>{{ $driver->user_modified }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['drivers.destroy', $driver->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('drivers.show', [$driver->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('drivers.edit', [$driver->id]) }}"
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

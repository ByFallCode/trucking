<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
    <thead>
        <tr>
            <th>Firstname</th>
        <th>Lastname</th>
        <th>Telephone</th>
        <th>Email</th>
        <th>Truck</th>
        <th>Fuelcard</th>
        <th>Notes</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->firstName }}</td>
            <td>{{ $driver->lastName }}</td>
            <td>{{ $driver->telephone }}</td>
            <td>{{ $driver->email }}</td>
            <td>{{ $driver->truck_id != null ? $driver->truck->truckName : '---' }}</td>
            <td>{{ $driver->fuelCard }}</td>
            <td>{{ $driver->notes }}</td>
                <td>
                    {!! Form::open(['route' => ['drivers.destroy', $driver->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('drivers.show', [$driver->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('drivers.edit', [$driver->id]) }}"
                           class='btn btn-warning btn-sm mx-2'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger mx-2', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

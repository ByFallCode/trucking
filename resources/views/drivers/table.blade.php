<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Telephone</th>
            <th>Email</th>
            <th>Mark</th>
            <th>Trucknumber</th>
            <th>Fuelcard</th>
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
            <td>{{ $driver->mark }}</td>
            <td>{{ $driver->truckNumber }}</td>
            <td>{{ $driver->fuelCard }}</td>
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

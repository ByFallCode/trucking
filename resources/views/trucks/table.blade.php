<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
    <thead>
        <tr>
            <th>Trucknumber</th>
            <th>Truckname</th>
            <th>Vinnumber</th>
            <th>Licenseplate</th>
            <th>Miles</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($trucks as $truck)
            <tr>
                <td>{{ $truck->truckNumber }}</td>
                <td>{{ $truck->truckName }}</td>
                <td>{{ $truck->vinNumber }}</td>
                <td>{{ $truck->licensePlate }}</td>
                <td>{{ $truck->miles }}</td>
                <td>
                    {!! Form::open(['route' => ['trucks.destroy', $truck->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('trucks.show', [$truck->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('trucks.edit', [$truck->id]) }}"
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

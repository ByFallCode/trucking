<div class="table-responsive">
    <table class="table" id="trucks-table">
        <thead>
        <tr>
            <th>Trucknumber</th>
        <th>Truckname</th>
        <th>Vinnumber</th>
        <th>Licenseplate</th>
        <th>Miles</th>
        <th>User Created</th>
        <th>User Modified</th>
            <th colspan="3">Action</th>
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
            <td>{{ $truck->user_created }}</td>
            <td>{{ $truck->user_modified }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['trucks.destroy', $truck->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('trucks.show', [$truck->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('trucks.edit', [$truck->id]) }}"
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

<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Customername</th>
        <th>Adresse</th>
        <th>City</th>
        <th>Telephone</th>
        <th>Created by</th>
        <th>Created at</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($shippers as $shipper)
            <tr>
                <td>{{ $shipper->customerName }}</td>
            <td>{{ $shipper->adresse }}</td>
            <td>{{ $shipper->city }}</td>
            <td>{{ $shipper->telephone }}</td>
            <td>{{ $shipper->created_by->name }}</td>
            <td>{{ $shipper->created_at }}</td>
                <td>
                    {!! Form::open(['route' => ['shippers.destroy', $shipper->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('shippers.show', [$shipper->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('shippers.edit', [$shipper->id]) }}"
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

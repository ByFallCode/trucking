<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Load Number</th>
            <th>Load type</th>
            <th>Shipper</th>
            <th>Driver</th>
            <th>Pick from</th>
            <th>Destination</th>
            <th>Miles</th>
            <th>Amount</th>
            <th>Paid</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($loads as $load)
            <tr>
                <td>{{ $load->loadNumber }}</td>
                <td>{{ $load->loadType }}</td>
                <td>{{ $load->shipper != null ? $load->shipper->customerName : '---' }}</td>
                <td>{{ $load->driver != null ? $load->driver->firstName : '---' }} {{ $load->driver  != null ? $load->driver->lastName : '---' }}</td>
                <td>{{ $load->trailerNumber }}</td>
                <td>{{ $load->pickFrom != null ? $load->pickFrom->name : '---' }}</td>
                <td>{{ $load->destination != null ? $load->destination->name : '---' }}</td>
                <td>{{ $load->amount }}</td>
                <td>{{ $load->paid }}</td>
                <td>
                    {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('loads.show', [$load->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('loads.edit', [$load->id]) }}"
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

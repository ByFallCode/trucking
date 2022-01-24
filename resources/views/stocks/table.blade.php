<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>State</th>
            <th>Loadnumber</th>
            <th>Loadtype</th>
            <th>Driver</th>
            <th>Shipper</th>
            <th>Pickfrom</th>
            <th>Destination</th>
            <th>Pickdate</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($stocks as $stock)
            <tr>
                <td class="{{ $stock->state == 0 ? 'badge-danger' : 'badge-success'}}">{{ $stock->state == 1 ? 'No Saved' : 'Saved'}}</td>
                <td>{{ $stock->loadNumber }}</td>
                <td>{{ $stock->loadType }}</td>
                <td>{{ $stock->shipper->customerName }}</td>
                <td>{{ $stock->driver->firstName }} {{ $stock->driver->lastName }}</td>

                <td>{{ $stock->pickFrom->name }}</td>
                <td>{{ $stock->destination->name }}</td>
                <td>{{ $stock->pickDate }}</td>
                <td>
                    {!! Form::open(['route' => ['stocks.destroy', $stock->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('stocks.show', [$stock->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('stocks.edit', [$stock->id]) }}"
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

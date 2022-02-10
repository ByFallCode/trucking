<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Load Number</th>
            <th>Amount</th>
            <th>Notes</th>
            <th>Save at</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($lumpers as $lumper)
            <tr>
                <td class="bg-success">{{ $lumper->load_id  != null ? $lumper->loadModel->loadNumber : '---'  }}</td>

                <td>{{ $lumper->lumper }}</td>
                <td>{{ $lumper->notes }}</td>
                <td>
                    {{ $lumper->created_at}}
                </td>
                <td>
                    {!! Form::open(['route' => ['lumpers.destroy', $lumper->id], 'method' => 'delete']) !!}
                    <div class="form-group">
                        <a href="{{ route('lumpers.edit', [$lumper->id]) }}"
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

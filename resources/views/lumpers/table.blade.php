<div class="table-responsive">
    <table class="table" id="lumpers-table">
        <thead>
        <tr>
            <th>Load Id</th>
        <th>Lumper</th>
        <th>Repair</th>
        <th>User Created</th>
        <th>User Modified</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($lumpers as $lumper)
            <tr>
                <td>{{ $lumper->load_id }}</td>
            <td>{{ $lumper->lumper }}</td>
            <td>{{ $lumper->repair }}</td>
            <td>{{ $lumper->user_created }}</td>
            <td>{{ $lumper->user_modified }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['lumpers.destroy', $lumper->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('lumpers.show', [$lumper->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('lumpers.edit', [$lumper->id]) }}"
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

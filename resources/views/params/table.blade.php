<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
       <thead>
        <tr>
            <th>Name</th>
        <th>Value</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($params as $param)
            <tr>
                <td>{{ $param->name }}</td>
            <td>{{ $param->value }}</td>
                <td>
                    {!! Form::open(['route' => ['params.destroy', $param->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('params.show', [$param->id]) }}"
                           class='btn btn-success mr-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('params.edit', [$param->id]) }}"
                           class='btn btn-warning mr-2'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger ', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Name</th>
            <th>User Created</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pickFroms as $pickFrom)
            <tr>
                <td>{{ $pickFrom->name }}</td>
                <td>{{ $pickFrom->created_by != null ? $pickFrom->created_by->name : '---' }}</td>
                <td>
                    {!! Form::open(['route' => ['pickFroms.destroy', $pickFrom->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('pickFroms.show', [$pickFrom->id]) }}"
                           class='btn btn-primary btn-sm mx-2'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('pickFroms.edit', [$pickFrom->id]) }}"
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

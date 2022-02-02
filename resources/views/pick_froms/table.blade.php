<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Name</th>
            <th>Load from here</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pickFroms as $pickFrom)
            <tr>
                <td>{{ $pickFrom->name }}</td>
                <td>
                    <ul class="list-group">
                        @foreach($pickFrom->loads as $load)
                            <li class="list-group-item">
                                <a target="_blank" href="{{ route('loads.show', [$load->id]) }}" style="text-decoration: underline;">
                                    {{ $load->loadNumber }}
                                    <i class="fa fa-external-link-alt"></i>

                                </a>
                            </li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    {!! Form::open(['route' => ['pickFroms.destroy', $pickFrom->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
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

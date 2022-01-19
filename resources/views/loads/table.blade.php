<div class="table-responsive">
    <table class="table" id="loads-table">
        <thead>
        <tr>
            <th>Code</th>
        <th>Description</th>
        <th>Date</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($loads as $load)
            <tr>
                <td>{{ $load->code }}</td>
            <td>{{ $load->description }}</td>
            <td>{{ $load->date }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('loads.show', [$load->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('loads.edit', [$load->id]) }}"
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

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
                    <a href="{{ route('lumpers.edit', [$lumper->id]) }}"
                       class='btn btn-warning btn-sm mx-2'>
                        <i class="far fa-edit"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

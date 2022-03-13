<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Balance</th>
            <th>Paymenttype</th>
            <th>Carrier</th>
            <th>Amount</th>
            <th>insurance</th>
            <th>repair</th>
            <th>fuel</th>
            <th>parts</th>
            <th>labor</th>
            <th>truckPayment</th>
            <th>Lumper</th>
        <th>Notes</th>
        <th>Saved at</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($carrierPays as $carrierPay)
            <tr>
                <td>{{ $carrierPay->balancePay }}</td>
                <td>{{ $carrierPay->paymentType }}</td>
                <td>{{ $carrierPay->carrier_id != null ? $carrierPay->carrier->name : '-----' }}</td>
                <td>{{ $carrierPay->amount }}</td>
                <td>{{ $carrierPay->insurance }}</td>
                <td>{{ $carrierPay->repair }}</td>
                <td>{{ $carrierPay->fuel }}</td>
                <td>{{ $carrierPay->parts }}</td>
                <td>{{ $carrierPay->labor }}</td>
                <td>{{ $carrierPay->truckPayment }}</td>
                <td>{{ $carrierPay->lumper }}</td>
                <td>{{ $carrierPay->notes }}</td>
                <td>{{ $carrierPay->created_at }}</td>
                <td>
                    {!! Form::open(['route' => ['carrierPays.destroy', $carrierPay->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        {{--<a href="{{ route('carrierPays.show', [$carrierPay->id]) }}"
                           class='btn btn-success'>
                            <i class="far fa-eye"></i>
                        </a>--}}
                        <a href="{{ route('carrierPays.edit', [$carrierPay->id]) }}"
                           class='btn btn-warning'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

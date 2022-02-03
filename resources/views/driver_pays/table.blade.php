<div class="table-responsive px-4 py-4">
    <table id="example1" class="table table-bordered table-striped text-center">
     <thead>
        <tr>
            <th>Load Number</th>
            <th>Load Rate</th>
            <th>Load driver</th>
            <th>Load miles</th>
            <th>Paid by</th>
            <th>Amount</th>
            <th>Trailer pay</th>
            <th>Fuel</th>
            <th>Advance</th>
            <th>Insurance</th>
            <th>Dentention</th>
            <th>Notes</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($driverPays as $driverPay)
            <tr>
                <td>
                    <a target="_blank" href="{{ route('loads.show', [$driverPay->loadModel->id]) }}" style="text-decoration: underline;">
                        {{ $driverPay->loadModel->loadNumber }}
                        <i class="fa fa-external-link-alt"></i>

                    </a>
                </td>
                <td>
                        {{ $driverPay->loadModel->rate }}
                </td>
                <td>
                        {{ $driverPay->loadModel->driver->firstName }} {{ $driverPay->loadModel->driver->lastName }}
                </td>
                <td>
                        {{ $driverPay->loadModel->miles }}
                </td>
            <td>{{ $driverPay->paymentMethod }}</td>
            <td>{{ $driverPay->amount }}</td>
            <td>{{ $driverPay->trailerPay }}</td>
            <td>{{ $driverPay->fuel }}</td>
            <td>{{ $driverPay->advance }}</td>
            <td>{{ $driverPay->insurance }}</td>
            <td>{{ $driverPay->detention }}</td>
                <td>{{ $driverPay->notes }}</td>
                <td class="bg-success">{{ $driverPay->amount - $driverPay->insurance  - $driverPay->advance - $driverPay->fuel - $driverPay->trailerPay}}</td>
                @if($driverPay->loadModel->isPayDriver == 1 )
                    <td>
                        <a href="{{ route('driverPays.edit', $driverPay->id) }}" class='btn btn-warning btn-sm mx-2'>
                            <i class="fa fa-edit"></i>
                        </a>
                    </td>
                    @else
                    <td>

                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

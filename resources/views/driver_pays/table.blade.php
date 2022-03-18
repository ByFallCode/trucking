<div class="table-responsive px-4 py-4">
    <table class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Carrier</th>
            <th>Load Number</th>
            <th>Load Rate</th>
            <th>Load driver</th>
            <th>Load miles</th>
            <th>Paid by</th>
            <th>Amount</th>
            <th>Dentention</th>
            <th>Advance</th>
            <th>Insurance</th>
            <th>Fuel</th>
            <th>Trailer pay</th>
{{--
            <th>Lumper</th>
--}}
            <th>Net Payer</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($driverPays as $driverPay)
            <tr>
                <td>
                    {{ $driverPay->loadModel->carrier->name }}
                </td>
                <td>
                    <a target="_blank" href="{{ route('loads.show', [$driverPay->loadModel->id]) }}"
                       style="text-decoration: underline;">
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
                <td>{{ $driverPay->detention }}</td>
                <td>{{ $driverPay->advance }}</td>
{{--
                <td>{{ $driverPay->loadModel->lumpers->sum('lumper')}}</td>
--}}
                <td>{{ $driverPay->insurance }}</td>
                <td>{{ $driverPay->fuel }}</td>
                <td>{{ $driverPay->trailerPay }}</td>
                <td class="bg-success">{{$driverPay->total}}</td>
                @if($driverPay->loadModel->isPayDriver == 1 )
                    <td>
                        <div class='btn-group'>

                            <a href="{{ route('driverPays.show', $driverPay->id) }}" class='btn btn-success mx-2'>
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('driverPays.edit', $driverPay->id) }}" class='btn btn-warning mx-2'>
                                <i class="fa fa-edit"></i>
                            </a>
                        </div>
                    </td>
                @else
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

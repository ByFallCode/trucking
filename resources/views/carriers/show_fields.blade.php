<!-- Name Field -->
<div class="col-sm-12">

<div class="card">
    <div class="card-header text-center bg-success">
        <h3 class="card-title">Loads of this carrier</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive px-4 py-4">
            <table class="example2 table table-bordered table-striped text-center">
                <thead>
                <tr>
                    <th>Saved at</th>
                    <th>Loadnumber</th>
                    <th>Pick from</th>
                    <th>Destination</th>
                    <th>Broker</th>
                    <th>Driver</th>
                    <th>Rate</th>
                    <th>Miles</th>
                </tr>
                </thead>
                <tbody>
                @foreach($loads as $load)
                    <tr>
                        <td>{{ $load->created_at }}</td>
                        <td>
                            <a target="_blank" href="{{ route('loads.show', [$load->id]) }}" style="text-decoration: underline;">
                                {{ $load->loadNumber }}
                                <i class="fa fa-external-link-alt"></i>

                            </a>
                        </td>
                        <td>{{ $load->destination_id  != null ? $load->destination->name : '---'  }}</td>
                        <td>{{ $load->pickFrom_id  != null ? $load->pickFrom->name : '---'  }}</td>
                        <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                        <td>{{ $load->driver_id  != null ? $load->driver->firstName : '---'  }} {{ $load->driver_id  != null ? $load->driver->lastName : '---'  }}</td>
                        <td>{{ $load->rate }}</td>
                        <td>{{ $load->miles }}</td>

                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>



        <div class="card-footer clearfix">
            <div class="float-right">

            </div>
        </div>
    </div>

</div>
<div class="card">
    <div class="card-header text-center bg-success">
        <h3 class="card-title">List of carrier pays</h3>
    </div>
    <div class="table-responsive px-4 py-4">
        <table class=" example2 table table-bordered table-striped text-center">
            <thead>
            <tr>
                <th>Saved at</th>
                <th>Pick from balance</th>
                <th>Carrier</th>
                <th>Payment type</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($carrierPays as $carrierPay)
                <tr>
                    <td>{{ $carrierPay->created_at }}</td>
                    <td>{{ $carrierPay->balancePay }}</td>
                    <td>{{ $carrierPay->carrier_id != null ? $carrierPay->carrier->name : '-----' }}</td>
                    <td>{{ $carrierPay->paymentType }}</td>
                    <td>{{ $carrierPay->amount }}</td>
                    <td>
                        {!! Form::open(['route' => ['carrierPays.destroy', $carrierPay->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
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

</div>

</div>

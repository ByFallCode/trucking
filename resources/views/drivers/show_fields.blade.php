
<div class="row mt-5">
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Driver full name</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->firstName }} {{ $driver->lastName }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Phone Number</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->telephone }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Email</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->email }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Truck</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->truck_id != null ? $driver->truck->name : '----'}}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Fuel card</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->fuelCard }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Notes</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $driver->notes }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12">
        <h3>Driver's files</h3>
        <div class="row invoice-info border order-2 order-md-1 mb-5">
            <div class="col-sm-3 invoice-col border-right text-dark text-bold">
                Driver License
                <address>
                    @if($driver->driverLicense != null)
                        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->driverLicense) }}">View details <i class="fa fa-file-alt"></i></a></span>
                    @else
                        <span class="text-warning">Not inserted</span>
                    @endif
                </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-3 invoice-col border-right text-dark text-bold">
                SSC
                <address>
                    @if($driver->SSC != null)
                        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->SSC) }}">View details <i class="fa fa-file-alt"></i></a></span>
                    @else
                        <span class="text-warning">Not inserted</span>
                    @endif
                </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-3 invoice-col border-right text-dark text-bold">
                medicalCard :
                <address>
                    @if($driver->medicalCard != null)
                        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->medicalCard) }}">View details <i class="fa fa-file-alt"></i></a></span>
                    @else
                        <span class="text-warning">Not inserted</span>
                    @endif
                </address>

            </div>
            <div class="col-sm-3 invoice-col border-right text-dark text-bold">
                UCR :
                <address>
                    @if($driver->MVR != null)
                        <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($driver->MVR) }}">View details <i class="fa fa-file-alt"></i></a></span>
                    @else
                        <span class="text-warning">Not inserted</span>
                    @endif
                </address>

            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header text-center bg-success">
        <h3>Loads of this week</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive px-4 py-4">
            <table id="example1" class="table table-bordered table-striped text-center">
                <thead>
                <tr>
                    <th>Driver Paid</th>
                    <th>Carrier</th>
                    <th>Loadnumber</th>
                    <th>Broker</th>
                    <th>Driver</th>
                    <th>Rate</th>
                    <th>Miles</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($loads as $load)
                    <tr>
                        <td class="{{ $load->isPayDriver == 1 ? 'bg-success' : 'bg-danger'}}">{{ $load->isPayDriver == 1 ? 'PAID' : 'NOT PAID'}}</td>
                        <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                        <td>
                            <a target="_blank" href="{{ route('loads.show', [$load->id]) }}" style="text-decoration: underline;">
                                {{ $load->loadNumber }}
                                <i class="fa fa-external-link-alt"></i>

                            </a>
                        </td>
                        <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                        <td>{{ $load->driver_id != null ? $load->driver->firstName : '---' }} {{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                        <td>{{ $load->rate }}</td>
                        <td>{{ $load->miles }}</td>
                        <td>

                            <div class='btn-group'>
                                @if($load->isPayDriver == 0 )
                                    <a id="smallButton" data-target="#smallModal" href="#"
                                       data-attr="{{ url('addDriverPay', [$load->id]) }}" title="Add driver pay" class='btn btn-primary btn-sm mx-2'>
                                        <i class="fa fa-money-bill"></i>
                                    </a>
                                @else
                                    <a id="smallButton" data-target="#smallModal" href="#"
                                       data-attr="{{ route('driverPays.show', [$load->id]) }}" title="Add lumper" class='btn btn-primary btn-sm mx-2'>
                                        <i class="fa fa-money-bill"></i>
                                    </a>
                                @endif

                            </div>
                        </td>
                    </tr>
                    <div class="modal fade" id="smallModal" tabindex="-1" role="dialog" aria-labelledby="smallModalLabel"
                         aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-body" id="smallBody">
                                    <div>
                                        <!-- contenue de la commande  -->
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>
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
        <h3>Load paid for this week</h3>
    </div>
    <div class="card-body p-0">
        <table id="example1" class="table table-bordered table-striped text-center">
            <thead>
            <tr>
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



        <div class="card-footer clearfix">
            <div class="float-right">

            </div>
        </div>
    </div>

</div>


<script>
    $(document).on('click', '#smallButton', function(event) {
        event.preventDefault();
        let href = $(this).attr('data-attr');
        $.ajax({
            url: href,
            beforeSend: function() {
                $('#loader').show();
            },
            // return the result
            success: function(result) {
                $('#smallModal').modal("show");
                $('#smallBody').html(result).show();
            },
            complete: function() {
                $('#loader').hide();
            },
            timeout: 8000
        })
    });
</script>

<div class="card-body">
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
            <div class="row">
                <div class="col-6 pt-5">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-gradient-warning">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center font-weight-bold text-dark">PENDING BALANCE SUM</span>
                                    <span class="info-box-number text-center text-light mb-0">{{$sumpb}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-gradient-lime">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center font-weight-bold text-dark">Insurance</span>
                                    <span class="info-box-number text-center text-light mb-0">{{$sumInsurance}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 border p-2 text-center mb-3">
                    <h5 style="text-decoration: underline" class="text-success">Available Balance</h5>
                    <div class="row">
                        <div class="col-12 col-sm-4">
                            <div class="info-box bg-gradient-primary">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center font-weight-bold text-dark">Total Carrier net earn</span>
                                    <span class="info-box-number text-center text-light mb-0">{{$availablebalanceM }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="info-box bg-gradient-indigo">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center font-weight-bold text-dark">Carrier paid</span>
                                    <span class="info-box-number text-center text-light mb-0">
                                        {{
                                            $carrierPays->sum('amount') /*+
                                            $carrierPays->sum('insurance') +
                                            $carrierPays->sum('repair') +
                                            $carrierPays->sum('fuel') +
                                            $carrierPays->sum('parts') +
                                            $carrierPays->sum('labor') +
                                            $carrierPays->sum('truckPayment')*/
                                        }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="info-box bg-gradient-primary">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center font-weight-bold text-dark">AVAILABLE BALANCE SUM</span>
                                    <span class="info-box-number text-center text-light mb-0">
                                        {{$availablebalanceM - ($carrierPays->sum('amount') /*+
                                            $carrierPays->sum('insurance') +
                                            $carrierPays->sum('repair') +
                                            $carrierPays->sum('fuel') +
                                            $carrierPays->sum('parts') +
                                            $carrierPays->sum('labor') +
                                            $carrierPays->sum('truckPayment')*/) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <h3 class="card-title">PENDING BALANCE</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive" style="height: 300px;">
                            <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Carrier</th>
                                    <th>Load Number</th>
                                    <th>Broker</th>
                                    <th>Driver</th>
                                    <th>Pick from</th>
                                    <th>Destination</th>
                                    <th>Rate</th>
                                    <th>Saved at</th>
                                    <th>Carrier net earn</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @isset($pendingbalance)
                                    @foreach($pendingbalance as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->carrier->name }}</td>
                                            <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                            <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                            <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                            <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                            <td>{{ $load->rate }}</td>
                                            <td>{{ $load->created_at }}</td>
                                            <td>{{ $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'))}}</td>
                                            <td>
                                                <div class='btn-group'>
                                                    <a href="{{ route('loads.show', [$load->id]) }}"
                                                       class='btn btn-primary btn-sm mx-2'>
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('loads.edit', [$load->id]) }}"
                                                       class='btn btn-warning btn-sm mx-2'>
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endisset
                                </tbody>
                            </table>
                            <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                <tr>
                                    <td class="bg-success">total rate</td>
                                    <td class="bg-warning">{{$pendingbalance->sum('rate')}}</td>
                                </tr>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary  text-center">
                            <h3 class="card-title">AVAILABLE BALANCE</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3 class="text-center">Loads paids</h3>
                                    <div class="table-responsive border p-2"  style="height: 370px;">
                                        <table class="table example2 table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <thead>
                                            <tr>
                                                <th>Load Number</th>
                                                <th>Carrier</th>
                                                <th>Broker</th>
                                                <th>Driver</th>
                                                <th>Pick from</th>
                                                <th>Destination</th>
                                                <th>Rate</th>
                                                <th>Saved at</th>
                                                <th>Carrier net earn</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @isset($availablebalance)
                                                @foreach($availablebalance as $load)
                                                    <tr>
                                                        <td>{{ $load->loadNumber }}</td>
                                                        <td>{{ $load->carrier->name }}</td>
                                                        <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                                        <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                                        <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                                        <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                                        <td>{{ $load->rate }}</td>
                                                        <td>{{ $load->created_at }}</td>
                                                        <td>{{ $amount = (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'))}}</td>
                                                        <td>
                                                            <div class='btn-group'>
                                                                <a href="{{ route('loads.show', [$load->id]) }}"
                                                                   class='btn btn-primary btn-sm mx-2'>
                                                                    <i class="far fa-eye"></i>
                                                                </a>
                                                                <a href="{{ route('loads.edit', [$load->id]) }}"
                                                                   class='btn btn-warning btn-sm mx-2'>
                                                                    <i class="far fa-edit"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endisset
                                            </tbody>
                                        </table>
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <tr>
                                                <td class="bg-success">total rate</td>
                                                <td class="bg-warning">{{$availablebalance->sum('rate')}}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h3 class="text-center bg-">Carriers paids</h3>
                                    <div class="table-responsive border p-2"  style="height: 370px;">
                                        <table id="example1" class="table table-bordered table-striped text-center">
                                            <thead>
                                            <tr>
                                                <th>Balance pick from</th>
                                                <th>Carrier</th>
                                                <th>Paymenttype</th>
                                                <th>Amount</th>{{--
                                                <th>insurance</th>
                                                <th>repair</th>
                                                <th>fuel</th>
                                                <th>parts</th>
                                                <th>labor</th>
                                                <th>truckPayment</th>--}}
                                                <th>Notes</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($carrierPays as $carrierPay)
                                                <tr>
                                                    <td>{{ $carrierPay->balancePay == 'k2m' ? 'K2M' : 'ARM' }}</td>
                                                    <td>{{ $carrierPay->carrier_id != null ? $carrierPay->carrier->name : '-----' }}</td>
                                                    <td>{{ $carrierPay->paymentType }}</td>
                                                    <td>{{ $carrierPay->amount }}</td>{{--
                                                    <td>{{ $carrierPay->insurance }}</td>
                                                    <td>{{ $carrierPay->repair }}</td>
                                                    <td>{{ $carrierPay->fuel }}</td>
                                                    <td>{{ $carrierPay->parts }}</td>
                                                    <td>{{ $carrierPay->labor }}</td>
                                                    <td>{{ $carrierPay->truckPayment }}</td>--}}
                                                    <td>{{ $carrierPay->notes }}</td>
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
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <tr>
                                                <td class="bg-success">total</td>
                                                <td class="bg-warning">{{$carrierPays->sum('amount')}}</td>
                                            </tr>
                                        </table>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <h3 class="text-center">Driver paids</h3>
                                    <div class="table-responsive border p-2"  style="height: 270px;">
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <thead>
                                            <tr class="text-dark">
                                                <th>Load Number</th>
                                                <th>Paid by</th>
                                                <th>Amount</th>
                                                <th>Total</th>
                                                <th>Date</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($driverPays as $driverPay)
                                                <tr>
                                                    <td>
                                                        <a target="_blank" class="text-dark" href="{{ route('driverPays.show', [$driverPay->id]) }}" style="text-decoration: underline;">
                                                            {{ $driverPay->loadModel->loadNumber }}
                                                            <i class="fa fa-external-link-alt"></i>
                                                        </a>
                                                    </td>
                                                    <td>{{ $driverPay->paymentMethod}}</td>
                                                    <td>{{ $driverPay->amount != null ? $driverPay->amount : 0 }}</td>
                                                    <td>{{ $driverPay->total != null ? $driverPay->total : 0 }}</td>
                                                    <td>{{ date_format($driverPay->created_at, 'm-d-Y') }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <tr>
                                                <td class="bg-success">total</td>
                                                <td class="bg-warning">{{ $driverPaysM  }}</td>
                                            </tr>
                                        </table>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <h3 class="text-center">Assurance</h3>
                                    <div class="table-responsive border p-2"  style="height: 270px;">
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <thead>
                                            <tr class="text-dark">
                                                <th>Load Number</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($driverPays as $driverPay)
                                                <tr>
                                                    <td>
                                                        <a target="_blank" class="text-dark" href="{{ route('driverPays.show', [$driverPay->id]) }}" style="text-decoration: underline;">
                                                            {{ $driverPay->loadModel->loadNumber }}
                                                            <i class="fa fa-external-link-alt"></i>

                                                        </a>
                                                    </td>
                                                    <td>{{ $driverPay->insurance != null ? $driverPay->insurance : 0 }}</td>
                                                    <td>{{ date_format($driverPay->created_at, 'm-d-Y') }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                            <tr>
                                                <td class="bg-success">total</td>
                                                <td class="bg-warning">{{ $sumInsurance  }}</td>
                                            </tr>
                                        </table>
                                    </div>

                                </div>
                            </div>


                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
        <div class="col-12 col-md-12 col-lg-4 order-1 order-md-2">

        </div>
    </div>
</div>
<!-- /.card-body -->

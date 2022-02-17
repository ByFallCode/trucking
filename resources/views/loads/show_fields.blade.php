<div class="card-body">
    <div class="row mb-3">
        <div class="col-sm-4 text-center border {{ $load->paid == 1 ? 'bg-success' : 'bg-danger'}}">
            {!! Form::label('name', "State payment:") !!}
            <p>{{ $load->paid == 1 ? 'PAID' : 'NOT PAID'}}</p>
        </div>
        <div class="col-sm-4 text-center border">
            {!! Form::label('etat', "Carrier :") !!}
            <p> <span class="text-dark font-weight-bold px-3 h5">{{ $load->carrier_id != null ? $load->carrier->name : '-----'  }}</span></p>
        </div>
        <div class="col-sm-4 text-center border">
            {!! Form::label('etat', "Date :") !!}
            <p> <span class="text-dark font-weight-bold px-3 h5">{{date_format( $load->created_at , 'd-M-Y')  }}</span></p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
            <div class="row">
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Loadnumber</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->loadNumber }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Broker</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Driver</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Truck</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Destination</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->destination_id != null ? $load->destination->name : '---'  }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Pick From</span>
                            <span class="info-box-number text-center text-muted mb-0">{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row border-top py-1">
                <div class="col-6 border p-1">
                    <h5 class="text-dark">Pick from</h5>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Pick Date</b> <span class="float-right text-primary">{{ $load->PF_pickDate }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Time In</b> <span class="float-right text-primary">{{ $load->PF_timeIn }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Time out</b> <span class="float-right text-primary">{{ $load->PF_timeOut }}</span>
                        </li>
                    </ul>
                </div>
                <div class="col-6 border p-3">
                    <h5 class="text-dark">Destination</h5>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Drop date</b> <span class="float-right text-primary">{{ $load->D_dropDate }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Time In</b> <span class="float-right text-primary">{{ $load->D_timeIn }}</span>
                        </li>
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold" >Time out</b> <span class="float-right text-primary">{{ $load->D_timeOut }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row py-1">
                <div class="col-4 border p-3">
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Rate</b> <span class="float-right text-primary">{{ $load->rate}}</span>
                        </li>
                    </ul>
                </div>
                <div class="col-4 border p-3">
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Mile</b> <span class="float-right text-primary">{{ $load->miles }}</span>
                        </li>
                    </ul>
                </div>
                <div class="col-4 border p-3">
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item p-2">
                            <b class=" text-dark text-bold">Trailer number</b> <span class="float-right text-primary">{{ $load->trailerNumber }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row invoice-info border order-2 order-md-1">
        <div class="col-sm-2 invoice-col border-right text-dark text-bold">
            Rate confirmation
            <address>
                @if($load->rateConfirmation != null)
                    <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->rateConfirmation) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
                @else
                    <span class="text-warning">Not inserted</span>
                @endif
            </address>
        </div>
        <!-- /.col -->
        <div class="col-sm-2 invoice-col border-right text-dark text-bold">
            Build of loading
            <address>
                @if($load->buildOfLoading != null)
                    <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->buildOfLoading) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
                @else
                    <span class="text-warning">Not inserted</span>
                @endif
            </address>
        </div>
        <!-- /.col -->
        <div class="col-sm-2 invoice-col border-right text-dark text-bold">
            Invoice :
            <address>
                @if($load->invoice != null)
                    <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-light" href="{{ URL::asset($load->invoice) }}">View details <i class="fa fa-external-link-alt"></i></a></span>
                @else
                    <span class="text-warning">Not inserted</span>
                @endif
            </address>

        </div>
        <!-- /.col -->
        <div class="col-sm-6 invoice-col  text-dark text-bold">
            <b>Notes : </b><br>
            <!-- /.col -->
            <textarea name="" id="" cols="30" rows="1" class="form-control">
            {{ $load->notes }}
        </textarea>
        </div>
    </div>

    <div class="row invoice-info border order-2 order-md-1 mt-2">
        <div class="col-sm-6 invoice-col border-right text-dark text-bold bg-info">
            <h4 class="text-light text-center border p-2">Expenses</h4>
            <h6 class="text-light">Driver pay</h6>
            <address>
                @if($load->driverPays != null)
                    <table class="table table-bordered table-responsive table-striped text-center">
                            <thead>
                                <tr>
                                    <th>Paid by</th>
                                    <th>Amount</th>
                                    <th>Dentention</th>
                                    <th>Advance</th>
                                    <th>Insurance</th>
                                    <th>Fuel</th>
                                    <th>Trailer pay</th>
{{--                                    <th>Net Payer</th>--}}
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($load->driverPays as $driverPay)
                                <tr>
                                    <td>{{ $driverPay->paymentMethod }}</td>
                                    <td>{{ $driverPay->amount }}</td>
                                    <td>{{ $driverPay->detention }}</td>
                                    <td>{{ $driverPay->advance }}</td>
                                    <td>{{ $driverPay->insurance }}</td>
                                    <td>{{ $driverPay->fuel }}</td>
                                    <td>{{ $driverPay->trailerPay }}</td>
{{--                                    <td>{{$driverPay->total}}</td>--}}
                                    <td>
                                        <a href="{{ route('driverPays.show', $driverPay->id) }}" target="_blank" class='btn btn-light mx-2'>
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-light text-primary">
                                <td>NET PAYER</td>
                                <td colspan="8">{{$load->driverPays->sum('total') - $load->driverPays->sum('fuel') + $load->driverPays->sum('insurance') + $load->driverPays->sum('trailerPay')}}</td>
                            </tr>
                            </tbody>
                        </table>
                @endif
                <div class="form-group row text-center">
                    Bank fee <br>
                    <input type="text" readonly class="form-control text-primary text-bold text-center" value="{{ (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100  }}">
                </div>
            </address>
        </div>
        <div class="col-sm-6 invoice-col border-right text-dark text-bold bg-light">
            <h4 class="text-center text-success border border-success p-2">Benefice</h4>
            <h6 class="text-success">Lumper</h6>
            <address class="bg-light">
                @if($load->lumpers != null)
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Notes</th>
                                <th>Save at</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($load->lumpers as $lumpers)
                                <tr>
                                    <td>{{ $lumpers->lumper }}</td>
                                    <td>{{ $lumpers->note }}</td>
                                    <td>
                                        {{ $lumpers->created_at}}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-success text-light">
                                <th>Total</th>
                                <td colspan="2">{{ $load->lumpers->sum('lumper')}}</td>
                            </tr>
                            </tbody>
                        </table>
                @endif
            </address>
            <address class="bg-light">
                @if($load->driverPays != null)
                    <h6 class="text-success">Detention</h6>
                    <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                        <thead>
                        <tr class="text-dark">
                            <th>Detention</th>
                            <th>Created at</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($load->driverPays as $driverPay)
                            <tr>
                                <td>{{ $driverPay->detention }}</td>
                                <td>{{ $driverPay->created_at }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-success text-light">
                            <th>Total</th>
                            <td colspan="4">{{ $load->driverPays->sum('detention') }}</td>
                        </tr>
                        </tbody>
                    </table>
                    {{--<h6 class="text-success">Fuel - Insurance - Trailer pay</h6>

                    <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                        <thead>
                        <tr class="text-dark">
                            <th>Fuel</th>
                            <th>Insurance</th>
                            <th>Advance</th>
                            <th>Trailer pay</th>
                            <th>Created at</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($load->driverPays as $driverPay)
                            <tr>
                                <td>{{ $driverPay->fuel }}</td>
                                <td>{{ $driverPay->insurance }}</td>
                                <td>{{ $driverPay->advance }}</td>
                                <td>{{ $driverPay->trailerPay }}</td>
                                <td>{{ $driverPay->created_at }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-success text-light">
                            <th>Total</th>
                            <td colspan="4">{{ $load->driverPays->sum('fuel') + $load->driverPays->sum('insurance') + $load->driverPays->sum('trailerPay')}}</td>
                        </tr>
                        </tbody>
                    </table>--}}
                @endif
            </address>
        </div>
    </div>
    <h3 class="text-center">Totals</h3>
    <div class="row">
        <div class="col-md-4 border px-3 py-2">
            <div class="form-group row text-center">
                <label for="" class="form-control bg-success text-light">TOTAL AFTER BANK FEE</label>
                <input type="text" readonly class="form-control text-success text-bold text-center" value="{{ (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 )}}">
            </div>
        </div>
        <div class="col-md-4 border px-3 py-2">
            <div class="form-group row text-center">
                <label for="" class="form-control bg-success text-light">TOTAL AFTER DRIVER PAID</label>
                <input type="text" readonly class="form-control text-success text-bold text-center" value="{{ ($load->driverPays->sum('detention') + $load->rate) - $load->driverPays->sum('total') }}">
            </div>
        </div>
        <div class="col-md-4 border px-3 py-2">
            <div class="form-group row text-center">
                <label for="" class="form-control bg-success text-light">CARRIER NET EARN</label>
                <input type="text" readonly class="form-control text-success text-bold text-center" value="{{(($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) - (($load->rate + $load->lumpers->sum('lumper') + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'))  }}">
            </div>
        </div>
    </div>

    </div>

<div class="card-body">
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
            <div class="row">
                <div class="col-12 col-sm-6">
                    <div class="info-box bg-gradient-success">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Sum inputs</span>
                            <span class="info-box-number text-center text-light mb-0">{{$sumIn}}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="info-box bg-gradient-primary">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Sum outputs</span>
                            <span class="info-box-number text-center text-light mb-0">{{ $sumOut }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4 offset-4">
                    <div class="info-box bg-gradient-info">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Balance</span>
                            <span class="info-box-number text-center text-light mb-0">{{ $sumIn }} - {{ $sumOut }} = {{ $sumIn - $sumOut }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row p-2">
                <div class="col-md-6 border bg-gradient-success p-2 text-center">
                    <h2>List of inputs</h2>
                    <div class="table-responsive px-4 py-4">
                        <table class="example2 table table-bordered table-striped text-center">
                            <thead>
                            <tr>
                                <th>Label</th>
                                <th>Amount</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($lumpers as $l)
                                    <tr>
                                        <td>
                                            LUMPER
                                        </td>
                                        <td>{{ $l->lumper }}</td>
                                    </tr>
                                @endforeach
                                @foreach($driverPays as $driverPay)
                                    @if($driverPay->detention != null)
                                        <tr>
                                            <td>
                                                DETENTION
                                            </td>
                                            <td>{{ $driverPay->detention}}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                @foreach($driverPays as $driverPay)
                                    @if($driverPay->detention != null)
                                        <tr>
                                            <td>
                                                DETENTION
                                            </td>
                                            <td>{{ $driverPay->detention}}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                @foreach($availablebalance as $l)
                                    <tr>
                                        <td>
                                            LOAD RATE
                                        </td>
                                        <td>{{  $l->rate}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <table class="table table-responsive">
                            <tr class="border">
                                <td class="bg-info"><h5>Total</h5></td>
                                <td class="text-bold text-light bg-teal">{{$sumIn}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-md-6 border bg-gradient-primary p-2 text-center">
                    <h2>List of outputs</h2>
                    <div class="table-responsive px-4 py-4">
                        <table class="example2 table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($driverPays as $driverPay)
                                <tr>
                                    <td>
                                        DRIVER PAYS
                                    </td>
                                    <td>{{ $driverPay->amount + $driverPay->insurance  + $driverPay->advance + $driverPay->fuel + $driverPay->trailerPay }}</td>
                                </tr>
                            @endforeach
                            @foreach($carrierPays as $cp)
                                <tr>
                                    <td>
                                        CARRIER PAYS
                                    </td>
                                    <td>{{ $cp->amount }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <table class="table table-responsive">
                            <tr class="border">
                                <td class="bg-primary"><h5>Total</h5></td>
                                <td class="text-bold text-light bg-teal">{{$sumOut}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

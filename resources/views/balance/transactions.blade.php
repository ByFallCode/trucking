<div class="card-body">
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="info-box bg-gradient-warning">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Sum inputs</span>
                            <span class="info-box-number text-center text-light mb-0">{{$sumIn}}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="info-box bg-gradient-primary">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Sum outputs</span>
                            <span class="info-box-number text-center text-light mb-0">{{ $sumOut }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="info-box bg-gradient-success">
                        <div class="info-box-content">
                            <span class="info-box-text text-center font-weight-bold text-dark">Difference</span>
                            <span class="info-box-number text-center text-light mb-0">{{ $sumIn }} - {{ $sumOut }} = {{ $sumIn - $sumOut }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row p-2">
                <div class="col-md-6 border bg-gradient-warning p-2 text-center">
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
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
                <div class="col-md-6 border bg-gradient-info p-2 text-center">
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
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>

                        </table>
                    </div>
            </div>
        </div>
    </div>
</div>

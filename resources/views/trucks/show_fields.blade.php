
<div class="row mt-5">
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Trucknumber</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $truck->truckNumber }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Name</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $truck->truckName }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Vin Number</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $truck->vinNumber }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">License plate</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $truck->licensePlate }}</span>
            </div>
        </div>
    </div><!-- Mc Field -->
</div>

<h4 class="text-center text-success">Truck papers</h4>
<div class="row invoice-info border order-2 order-md-1 mb-5">
    <div class="col-sm-3 invoice-col border-right text-dark text-bold">
        Registration
        <address>
            @if($truck->registration != null)
                <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($truck->registration) }}">View details <i class="fa fa-file-alt"></i></a></span>
            @else
                <span class="text-warning">Not inserted</span>
            @endif
        </address>
    </div>
    <!-- /.col -->
    <div class="col-sm-3 invoice-col border-right text-dark text-bold">
        Insurance
        <address>
            @if($truck->insurance != null)
                <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($truck->insurance) }}">View details <i class="fa fa-file-alt"></i></a></span>
            @else
                <span class="text-warning">Not inserted</span>
            @endif
        </address>
    </div>
    <!-- /.col -->
    <div class="col-sm-3 invoice-col border-right text-dark text-bold">
        IFTA :
        <address>
            @if($truck->IFTA != null)
                <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($truck->IFTA) }}">View details <i class="fa fa-file-alt"></i></a></span>
            @else
                <span class="text-warning">Not inserted</span>
            @endif
        </address>

    </div>
    <div class="col-sm-3 invoice-col border-right text-dark text-bold">
        UCR :
        <address>
            @if($truck->UCR != null)
                <span class="info-box-number text-center text-muted mb-0"><a target="_blank" class="text-primary" href="{{ URL::asset($truck->UCR) }}">View details <i class="fa fa-file-alt"></i></a></span>
            @else
                <span class="text-warning">Not inserted</span>
            @endif
        </address>

    </div>
</div>


<div class="card">
    <div class="card-header text-center bg-success">
        <h3>Loads of this trucks</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive px-4 py-4">
            <table id="example1" class="table table-bordered table-striped text-center">
                <thead>
                <tr>
                    <th>Carrier</th>
                    <th>Loadnumber</th>
                    <th>Driver</th>
                    <th>Rate</th>
                    <th>Miles</th>
                </tr>
                </thead>
                <tbody>
                @foreach($truck->loads as $truck)
                    <tr>
                        <td>{{ $truck->carrier_id  != null ? $truck->carrier->name : '---'  }}</td>
                        <td>
                            <a target="_blank" href="{{ route('loads.show', [$truck->id]) }}" style="text-decoration: underline;">
                                {{ $truck->loadNumber }}
                                <i class="fa fa-external-link-alt"></i>

                            </a>
                        </td>
                        <td>{{ $truck->driver_id != null ? $truck->driver->firstName : '---' }} {{ $truck->driver_id != null ? $truck->driver->lastName : '---' }}</td>
                        <td>{{ $truck->rate }}</td>
                        <td>{{ $truck->miles }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <table class="table table-bordered table-striped text-center">
                <tr>
                    <td class="bg-success">Total miles</td>
                    <td class="bg-primary font-weight-bolder">{{$miles}}</td>
                </tr>
            </table>
        </div>



        <div class="card-footer clearfix">
            <div class="float-right">

            </div>
        </div>
    </div>

</div>


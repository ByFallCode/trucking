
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
                    <th>Broker</th>
                    <th>Driver</th>
                    <th>Rate</th>
                    <th>Miles</th>
                </tr>
                </thead>
                <tbody>
                @foreach($truck->loads as $load)
                    <tr>
                        <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                        <td>
                            <a target="_blank" href="{{ route('loads.show', [$load->id]) }}" style="text-decoration: underline;">
                                {{ $load->loadNumber }}
                                <i class="fa fa-external-link-alt"></i>

                            </a>
                        </td>
                        <td>{{ $load->shipper_id != null ? $load->shipper->firstName : '---' }} {{ $load->shipper_id != null ? $load->shipper->lastName : '---' }}</td>
                        <td>{{ $load->driver_id != null ? $load->driver->firstName : '---' }} {{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                        <td>{{ $load->rate }}</td>
                        <td>{{ $load->miles }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <table class="table table-bordered table-striped text-center">
                <tr>
                    <td class="bg-success">Total miles</td>
                    <td class="bg-primary font-weight-bolder">{{$truck->loads->sum('miles')}}</td>
                </tr>
            </table>
        </div>



        <div class="card-footer clearfix">
            <div class="float-right">

            </div>
        </div>
    </div>

</div>


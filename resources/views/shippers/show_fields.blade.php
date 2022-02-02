
<div class="row mt-5">
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Customername</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->customerName }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Adress</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->adresse }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Phone Number</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->telephone }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Email</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->email }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">State and country</span>
                <span class="info-box-number text-center text-muted mb-0">
                    <!-- State Field -->
                    {{ $shipper->state }} / {{ $shipper->country }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-3">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">MC#</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->mc }}</span>
            </div>
        </div>
    </div><!-- Mc Field -->

    <div class="col-12 col-sm-6">
        <div class="info-box bg-light">
            <div class="info-box-content">
                <span class="info-box-text text-center text-muted">Notes</span>
                <span class="info-box-number text-center text-muted mb-0">{{ $shipper->notes }}</span>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header text-center bg-success">
        <h3>Loads of this broker</h3>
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
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($shipper->loads as $load)
                    <tr>
                        <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                        <td>
                            <a target="_blank" href="{{ route('loads.show', [$load->id]) }}" style="text-decoration: underline;">
                                {{ $load->loadNumber }}
                                <i class="fa fa-external-link-alt"></i>

                            </a>
                        </td>
                        <td>{{ $load->driver_id != null ? $load->driver->firstName : '---' }} {{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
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



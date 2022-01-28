<!-- Default box -->
<div class="card">
    <div class="card-header bg-success text-center">
        <h5>Dashboard</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">
                <div class="row">
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-warning">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Today'sLoad</span>
                                <span class="info-box-number text-center text-light mb-0">{{count($todayLoads)}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-primary">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Paid Load</span>
                                <span class="info-box-number text-center text-light mb-0">{{count($paidLoads)}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-success">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Unpaid Load</span>
                                <span class="info-box-number text-center text-light mb-0">{{count($unpaidLoads)}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-teal">
                            <div class="info-box-content">
                                <span class="info-box-text text-center font-weight-bold text-dark">Oil Change</span>
                                <span class="info-box-number text-center text-light mb-0">{{count($unpaidLoads)}}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-warning">
                                <h3 class="card-title">Today'sLoad</h3>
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
                                <table class="example2 table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Broker</th>
                                        <th>Driver</th>
                                        <th>Pick from</th>
                                        <th>Destination</th>
                                        <th>Rate</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($todayLoads)
                                        @foreach($todayLoads as $load)
                                            <tr>
                                                <td>{{ $load->loadNumber }}</td>
                                                <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                                <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                                <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                                <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                                <td>{{ $load->rate }}</td>
                                                <td>
                                                    {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                                                    <div class='btn-group'>
                                                        <a href="{{ route('loads.show', [$load->id]) }}"
                                                           class='btn btn-primary btn-sm mx-2'>
                                                            <i class="far fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('loads.edit', [$load->id]) }}"
                                                           class='btn btn-warning btn-sm mx-2'>
                                                            <i class="far fa-edit"></i>
                                                        </a>
                                                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger mx-2', 'onclick' => "return confirm('Are you sure?')"]) !!}
                                                    </div>
                                                    {!! Form::close() !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endisset
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary  text-center">
                                <h3 class="card-title">Paid Load</h3>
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
                                <table class="example2 table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Broker</th>
                                        <th>Driver</th>
                                        <th>Pick from</th>
                                        <th>Destination</th>
                                        <th>Rate</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($paidLoads)
                                    @foreach($paidLoads as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                            <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                            <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                            <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                            <td>{{ $load->rate }}</td>
                                            <td>
                                                {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                                                <div class='btn-group'>
                                                    <a href="{{ route('loads.show', [$load->id]) }}"
                                                       class='btn btn-primary btn-sm mx-2'>
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('loads.edit', [$load->id]) }}"
                                                       class='btn btn-warning btn-sm mx-2'>
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger mx-2', 'onclick' => "return confirm('Are you sure?')"]) !!}
                                                </div>
                                                {!! Form::close() !!}
                                            </td>
                                        </tr>
                                    @endforeach
                                    @endisset
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success">
                                <h3 class="card-title">Unpaid load</h3>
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
                                <table class="example2 table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Broker</th>
                                        <th>Driver</th>
                                        <th>Pick from</th>
                                        <th>Destination</th>
                                        <th>Rate</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($unpaidLoads)
                                    @foreach($unpaidLoads as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                                            <td>{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</td>
                                            <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                                            <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                                            <td>{{ $load->rate }}</td>
                                            <td>
                                                {!! Form::open(['route' => ['loads.destroy', $load->id], 'method' => 'delete']) !!}
                                                <div class='btn-group'>
                                                    <a href="{{ route('loads.show', [$load->id]) }}"
                                                       class='btn btn-primary btn-sm mx-2'>
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('loads.edit', [$load->id]) }}"
                                                       class='btn btn-warning btn-sm mx-2'>
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger mx-2', 'onclick' => "return confirm('Are you sure?')"]) !!}
                                                </div>
                                                {!! Form::close() !!}
                                            </td>
                                        </tr>
                                    @endforeach
                                    @endisset
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-teal">
                                <h3 class="card-title">Oil Change</h3>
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
                                <table class="example2 table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Trucknumber</th>
                                        <th>Truckname</th>
                                        <th>Vinnumber</th>
                                        <th>Licenseplate</th>
                                        <th>Miles</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($oilChanges)
                                    @foreach($oilChanges as $truck)
                                        <tr>
                                            <td>{{ $truck->truckNumber }}</td>
                                            <td>{{ $truck->truckName }}</td>
                                            <td>{{ $truck->vinNumber }}</td>
                                            <td>{{ $truck->licensePlate }}</td>
                                            <td>{{ $truck->miles }}</td>
                                            <td>
                                                {!! Form::open(['route' => ['trucks.destroy', $truck->id], 'method' => 'delete']) !!}
                                                <div class='btn-group'>
                                                    <a href="{{ route('trucks.show', [$truck->id]) }}"
                                                       class='btn btn-primary btn-sm mx-2'>
                                                        <i class="far fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('trucks.edit', [$truck->id]) }}"
                                                       class='btn btn-warning btn-sm mx-2'>
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger mx-2', 'onclick' => "return confirm('Are you sure?')"]) !!}
                                                </div>
                                                {!! Form::close() !!}
                                            </td>
                                        </tr>
                                    @endforeach
                                    @endisset
                                    </tbody>
                                </table>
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
</div>
<!-- /.card -->

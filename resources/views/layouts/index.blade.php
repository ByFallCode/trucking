<!-- Default box -->
<div class="card">
    <div class="card-header bg-primary text-center">
        <h3>Dashboard</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-8 order-2 order-md-1">
                <div class="row">
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-success">
                            <div class="info-box-content">
                                <span class="info-box-text text-center text-light">Load go</span>
                                <span class="info-box-number text-center text-light mb-0">2300</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-primary">
                            <div class="info-box-content">
                                <span class="info-box-text text-center text-light">Load entry</span>
                                <span class="info-box-number text-center text-light mb-0">2000</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-info">
                            <div class="info-box-content">
                                <span class="info-box-text text-center text-light">Stock go</span>
                                <span class="info-box-number text-center text-light mb-0">20</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3">
                        <div class="info-box bg-gradient-warning">
                            <div class="info-box-content">
                                <span class="info-box-text text-center text-light">Stock return</span>
                                <span class="info-box-number text-center text-light mb-0">20</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success">
                                <h3 class="card-title">Load go</h3>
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
                                <table id="example1"  class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Load type</th>
                                        <th>Shipper</th>
                                        <th>Driver</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($loadReturns)
                                        @foreach($loadReturns as $load)
                                            <tr>
                                                <td>{{ $load->loadNumber }}</td>
                                                <td>{{ $load->loadType }}</td>
                                                <td>{{ $load->shipper->customerName }}</td>
                                                <td>{{ $load->driver->firstName }} {{ $load->driver->lastName }}</td>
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
                                <h3 class="card-title">Load return</h3>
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
                                <table id="example1"  class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Load type</th>
                                        <th>Shipper</th>
                                        <th>Driver</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($loadEntries)
                                    @foreach($loadEntries as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->loadType }}</td>
                                            <td>{{ $load->shipper->customerName }}</td>
                                            <td>{{ $load->driver->firstName }} {{ $load->driver->lastName }}</td>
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
                            <div class="card-header bg-info">
                                <h3 class="card-title">Stock go</h3>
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
                                <table id="example1"  class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Load type</th>
                                        <th>Shipper</th>
                                        <th>Driver</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($stockReturns)
                                    @foreach($stockReturns as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->loadType }}</td>
                                            <td>{{ $load->shipper->customerName }}</td>
                                            <td>{{ $load->driver->firstName }} {{ $load->driver->lastName }}</td>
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
                            <div class="card-header bg-warning">
                                <h3 class="card-title">Stock entry</h3>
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
                                <table id="example1"  class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
                                    <thead>
                                    <tr>
                                        <th>Load Number</th>
                                        <th>Load type</th>
                                        <th>Shipper</th>
                                        <th>Driver</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @isset($stockEntries)
                                    @foreach($stockEntries as $load)
                                        <tr>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->loadType }}</td>
                                            <td>{{ $load->shipper->customerName }}</td>
                                            <td>{{ $load->driver->firstName }} {{ $load->driver->lastName }}</td>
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

                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-4 order-1 order-md-2">

            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

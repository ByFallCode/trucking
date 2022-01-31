<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    <link rel="shortcut icon" type="images/png" href="{{url("/" . 'logo.jpeg')}}"/>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="/adminlte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="/adminlte/plugins/toastr/toastr.min.css">

    <!-- iCheck -->
    <link rel="stylesheet" href="/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="/adminlte/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="/adminlte/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="/adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="/adminlte/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="/adminlte/plugins/summernote/summernote-bs4.css">
    <!-- Google Font: Source Sans Pro -->
    <!-- DataTables -->
    <!-- daterange picker -->
    <link rel="stylesheet" href="/adminlte/plugins/daterangepicker/daterangepicker.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="/adminlte/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="/adminlte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="/adminlte/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="/adminlte/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
    <!-- BS Stepper -->
    <link rel="stylesheet" href="/adminlte/plugins/bs-stepper/css/bs-stepper.min.css">
    <!-- dropzonejs -->
    <link rel="stylesheet" href="/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="/adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <script src="/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js">
    </script>

    <style type="text/css">

        hr.hr-text {
            position: relative;
            border: none;
            height: 1px;
            background: #999;
        }

        hr.hr-text::before {
            content: attr(data-content);
            display: inline-block;
            background: #fff;
            font-weight: bold;
            font-size: 0.85rem;
            color: #999;
            border-radius: 30rem;
            padding: 0.2rem 2rem;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        body {
            padding-bottom: 20px;
        }

        .navbar {
            margin-bottom: 20px;
        }

    </style>
</head>

<body>
<!-- Content Wrapper. Contains page content -->
<section class="content py-5">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-sm-6">
                    <h1>Driver Details</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('printDriverByWeek', $driver->id) }}" target="_blank" class="btn btn-warning">Print load <i class="fa fa-print"></i></a>

                    <a class="btn btn-success float-right"
                       href="{{ route('drivers.index') }}">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <h1>Driver Details for week : {{ date_format($start, 'm-d-Y') }} to  {{ date_format($end, 'm-d-Y') }}</h1>

        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-6 text-right border">
                        {!! Form::label('etat', "Number of load :") !!}
                        <p> <span class="badge-success font-weight-bold px-3 h5">{{count($loads)  }}</span></p>
                    </div>
                    <div class="col-sm-6 border">
                        {!! Form::label('name', "Amount of this week:") !!}
                        <p class="h3 text-success">{{ $sumDP}}</p>
                    </div>
                </div>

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
                        <div class="table-responsive px-4 py-4">
                            <table id="example1" class="table table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Load Number</th>
                                    <th>Load Rate</th>
                                    <th>Load miles</th>
                                    <th>Paid by</th>
                                    <th>Amount</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($driverPays as $driverPay)
                                    <tr>
                                        <td>
                                            <a target="_blank" href="{{ route('loads.show', [$driverPay->loadModel->id]) }}" style="text-decoration: underline;">
                                                {{ $driverPay->loadModel->loadNumber }}
                                                <i class="fa fa-external-link-alt"></i>

                                            </a>
                                        </td>
                                        <td>
                                            {{ $driverPay->loadModel->rate }}
                                        </td>
                                        <td>
                                            {{ $driverPay->loadModel->miles }}
                                        </td>
                                        <td>{{ $driverPay->paymentMethod }}</td>
                                        <td>{{ $driverPay->amount }}</td>
                                        <td class="bg-success">{{ $driverPay->amount - $driverPay->insurance  - $driverPay->advance - $driverPay->fuel - $driverPay->trailerPay}}</td>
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

            </div>
        </div>
    </div>

</section>

<!-- Main Footer -->
<footer class="bg-success text-light p-4 mt-5 mb-0 text-center">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
        <span class="font-weight-bold">Kaddu Modou Modou Trucking</span>
    </div>
    <!-- Default to the left -->
</footer>

<script>
    window.addEventListener("load", window.print());
</script>

</body>
</html>


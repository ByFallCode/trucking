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
    <div class="card">
        <div class="card-header text-light bg-success">

            <div class="row">
                <div class="col-md-6 text-center border-right h5">Détail of load number {{ $load->loadNumber }}</div>
                <div class="col-md-6">
                    {!! Form::label('name', "Date:") !!}
                    <p>{{ $load->created_at }}</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-6 text-center border {{ $load->isBankPay == 1 ? 'bg-success' : 'bg-danger'}}">
                    {!! Form::label('name', "Payment bank:") !!}
                    <p>{{ $load->isBankPay == 1 ? 'PAID' : 'NOT PAID'}}</p>
                </div>
                <div class="col-sm-6 text-center border bg-success">
                    {!! Form::label('etat', "Carrier :") !!}
                    <p> <span class="text-light px-3 h5">{{ $load->carrier->name  }}</span></p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1 border">
                    <div class="row">
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Loadnumber</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->loadNumber }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Broker</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Driver</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->driver_id != null ? $load->driver->lastName : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Truck</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-muted">Destination</span>
                                    <span class="info-box-number text-center text-muted mb-0">{{ $load->destination_id != null ? $load->destination->name : '---'  }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-2 border">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-muted">Pick From</span>
                                    <span class="info-box-number text-center  text-muted mb-0">{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 border">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Load Rate</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $load->rate }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 border">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Load miles</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $load->miles }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 border">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light">Driver pay</span>
                                    <span class="info-box-number text-center  text-light mb-0">{{ $driverPay->amount }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 border">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-light">Lumper amount</span>
                                    <span class="info-box-number text-center text-light mb-0">{{ $sumLumper }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center text-light bg-success p-2">Lumpers</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                            <tr>
                                <th>Load Number</th>
                                <th>Amount</th>
                                <th>Notes</th>
                                <th>Save at
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($load->lumpers as $lumper)
                                <tr>
                                    <td>{{ $lumper->load_id  != null ? $lumper->loadModel->loadNumber : '---'  }}</td>

                                    <td>{{ $lumper->lumper }}</td>
                                    <td>{{ $lumper->notes }}</td>
                                    <td>
                                        {{ date_format($lumper->created_at, 'm-d-Y')}}
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="bg-success" colspan="3">
                                    Total
                                </td>
                                <td class="bg-info">
                                    {{ $sumLumper  }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 border border-info p-4">
                    <h3 class="text-center text-success mt-0" style="text-decoration: underline">Calculate</h3>
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center text-dark text-bold">DEPENSES</span>
                                    <span class="info-box-text text-dark mb-0">
                                        <ul class="list-group">
                                            <li class="list-group-item text-bold">
                                                Fuel : <span class="text-primary text-bold">{{ $driverPay->fuel }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                TRAILER PAY : <span class="text-primary text-bold">{{ $driverPay->trailerPay }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Advance : <span class="text-primary text-bold">{{ $driverPay->advance }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Insurance : <span class="text-primary text-bold">{{ $driverPay->insurance }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Bank fee factoring 3% : <span class="text-primary text-bold">{{ (($load->rate + $driverPay->detention)*3)/100 }} $</span>
                                            </li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-box bg-info">
                                <div class="info-box-content">
                                    <span class="info-box-text text-center  text-light text-bold">BENEFITS</span>
                                    <span class="info-box-text text-dark mb-0">
                                        <ul class="list-group">
                                            <li class="list-group-item text-bold">
                                                Lumper : <span class="text-primary text-bold">{{ $sumLumper }} $</span>
                                            </li>
                                            <li class="list-group-item text-bold">
                                                Detention : <span class="text-primary text-bold">{{ $driverPay->detention }} $</span>
                                            </li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 bg-success">
                            <div class="row py-1">
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Load Rate + Lumper + Detention :</b>
                                            <span class="float-right text-primary text-bold">{{ $load->rate + $driverPay->detention}} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after bank factoring :</b>
                                            <span class="float-right text-primary text-bold">{{ ($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100 }} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after driver pay :</b>
                                            <span class="float-right text-primary text-bold">{{ (($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100) - $driverPay->amount }} $</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-3 border p-3">
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item p-2">
                                            <b class=" text-dark text-bold">Amount after carrier pay :</b>
                                            <span class="float-right text-primary text-bold">{{ (($load->rate + $driverPay->detention) - (($load->rate + $driverPay->detention)*3)/100) - $driverPay->amount }} $</span>
                                        </li>
                                    </ul>
                                </div>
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


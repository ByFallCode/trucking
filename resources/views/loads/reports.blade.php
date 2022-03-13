@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @isset($all) <form action="{{ route('searchRepostBy2Date') }}" method="post"> @endisset
                        @isset($k2m) <form action="{{ route('searchK2MRepostBy2Date') }}" method="post"> @endisset
                            @isset($arm) <form action="{{ route('searchARMRepostBy2Date') }}" method="post"> @endisset


                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <!-- Date range -->
                                <div class="form-group col-6 offset-3">
                                    <label>Search between 2 Date:</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                              <span class="input-group-text">
                                <i class="far fa-calendar-alt"></i>
                              </span>
                                        </div>
                                        <input type="text" class="form-control float-right mr-5" id="reservation" name="plage">

                                        {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}

                                    </div>
                                    <!-- /.input group -->

                                </div>

                            </form>
                            <!-- /.form group -->
                        </form>
                    </form>
                </div>
                <div class="col-sm-6">
                    <div class="note-btn-group float-right">
                        <a class="btn btn-primary" href="{{route("k2mReport")}}"><i class="fa fa-money-bill-wave-alt"></i> K2M</a>
                        <a class="btn btn-info" href="{{route("armReport")}}"><i class="fa fa-money-check"></i> ARM</a>
                        <a class="btn btn-success" href="{{route("reports")}}"><i class="fa fa-list"></i> Global</a>
                        <button class="btn btn-warning" id="print">Print <i class="fa fa-print"></i></button>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>
        <div class="card-header text-center my-3 bg-gradient-info">
            <h3>
                @isset($all) Global @endisset
                @isset($k2m) K2M @endisset
                @isset($arm) Arm @endisset
                report
                @isset($first)
                    between <span>{{ $first }} and {{ $second }}</span>
                @endisset
            </h3>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center bg-success">
                        <h5>Loads</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="">
                            <table class="table table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Carrier</th>
                                    <th>Load Number</th>
                                    <th>Rate</th>
                                    <th>Lumper</th>
                                    <th>Driver Paid</th>
                                    <th>Bank fee</th>
{{--
                                    <th>Load détention</th>
--}}
                                    <th>Carrier earn</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- all load-->
                                @isset($loads)
                                    @foreach($loads as $load)
                                        <tr>
                                            <td>{{ $load->carrier->name }}</td>
                                            <td>{{ $load->loadNumber }}</td>
                                            <td>{{ $load->rate }}</td>
                                            <td>{{ $load->lumpers->sum('lumper') }}</td>
                                            <td>{{ count($load->driverPays) > 0 ? $load->driverPays->sum('total') : 0 }}</td>
                                            <td>{{ (($load->rate + $load->driverPays->sum('detention')) *3)/100  }}</td>
{{--
                                            <td>{{ $load->driverPays->sum('detention') }}</td>
--}}
                                            <td>
                                                {{ $amount = (($load->rate + $load->driverPays->sum('detention')) - (($load->rate + $load->driverPays->sum('detention')) *3)/100 - $load->driverPays->sum('total'))}}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr  class="bg-success">
                                        <td>
                                            @isset($all) All carriers @endisset
                                            @isset($k2m) K2M @endisset
                                            @isset($arm) Arm @endisset
                                        </td>
                                        <td>
                                            Load Numbers
                                        </td>
                                        <td>
                                            {{ $loads->sum('rate') }}
                                        </td>
                                        <td>
                                            @php
                                                $lumpers = 0;
                                                foreach($loads as $load) {
                                                    $lumpers += $load->lumpers->sum('lumper');
                                                }
                                                echo $lumpers;
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $driverPays }}
                                        </td>
                                        <td>
                                            {{ $totalBankFee }}
                                        </td>
                                        <td>
                                            {{ ($carrierEarns) }}
                                        </td>
                                    </tr>
                                @endisset
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center bg-primary">
                        <h5>Carriers pay</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="">
                            <table class="table table-bordered table-striped text-center">
                                <thead>
                                <tr>
                                    <th>Balance</th>
                                    <th>Payment</th>
                                    <th>Carrier</th>
                                    <th>Amount</th>
                                    <th>Insurance</th>
                                    <th>Repair</th>
                                    <th>Fuel</th>
                                    <th>Parts</th>
                                    <th>Labor</th>
                                    <th>Truck</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- all load-->
                                @isset($carrierPays)
                                        @foreach($carrierPays as $carrierPay)
                                        <tr>
                                            <td>{{ $carrierPay->balancePay }}</td>
                                            <td>{{ $carrierPay->paymentType }}</td>
                                            <td>{{ $carrierPay->carrier_id != null ? $carrierPay->carrier->name : '-----' }}</td>
                                            <td>{{ $carrierPay->amount }}</td>
                                            <td>{{ $carrierPay->insurance }}</td>
                                            <td>{{ $carrierPay->repair }}</td>
                                            <td>{{ $carrierPay->fuel }}</td>
                                            <td>{{ $carrierPay->parts }}</td>
                                            <td>{{ $carrierPay->labor }}</td>
                                            <td>{{ $carrierPay->truckPayment }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-primary">
                                        <td>
                                            Balance pick from
                                        </td>
                                        <td>
                                            @isset($all) All carrier @endisset
                                            @isset($k2m) K2M @endisset
                                            @isset($arm) Arm @endisset
                                        </td>
                                        <td> Carrier receivers </td>
                                        <td>{{ $carrierPays->sum('amount') }}</td>
                                        <td>{{ $carrierPays->sum('insurance') }}</td>
                                        <td>{{ $carrierPays->sum('repair') }}</td>
                                        <td>{{ $carrierPays->sum('fuel') }}</td>
                                        <td>{{ $carrierPays->sum('parts') }}</td>
                                        <td>{{ $carrierPays->sum('labor') }}</td>
                                        <td>{{ $carrierPays->sum('truckPayment') }}</td>
                                    </tr>
                                @endisset
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

    <script>
        //$('#example1').removeAttr('id')

        $('#print').click(function () {
            window.addEventListener("load", window.print());
        })
    </script>
@endsection



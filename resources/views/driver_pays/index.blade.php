@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Driver Pays</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('flash::message')

        <div class="clearfix"></div>

        <div class="card">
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
                            <th>Saved at</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($unPayDriverLoads as $load)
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
                                <td>{{ $load->rate - $load->lumpers->sum('lumper') }}</td>
                                <td>{{ $load->miles }}</td>
                                <td>{{ date_format($load->created_at, 'm-d-Y') }}</td>
                                <td>

                                    <div class='btn-group'>
                                        @if($load->isPayDriver == 0 )
                                            <a id="smallButton" data-target="#smallModal" href="#"
                                               data-attr="{{ url('addDriverPay', [$load->id]) }}" title="Add driver pay" class='btn btn-primary btn-sm mx-2'>
                                                <i class="fa fa-money-bill"></i>
                                            </a>
                                        @else
                                            <a id="smallButton" data-target="#smallModal" href="#"
                                               data-attr="{{ route('driverPays.show', [$load->id]) }}" title="Add lumper" class='btn btn-primary btn-sm mx-2'>
                                                <i class="fa fa-money-bill"></i>
                                            </a>
                                        @endif

                                    </div>
                                </td>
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


                <script>
                    $(document).on('click', '#smallButton', function(event) {
                        event.preventDefault();
                        let href = $(this).attr('data-attr');
                        $.ajax({
                            url: href,
                            beforeSend: function() {
                                $('#loader').show();
                            },
                            // return the result
                            success: function(result) {
                                $('#smallModal').modal("show");
                                $('#smallBody').html(result).show();
                            },
                            complete: function() {
                                $('#loader').hide();
                            },
                            timeout: 8000
                        })
                    });
                </script>

                <div class="card-footer clearfix">
                    <div class="float-right">

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection


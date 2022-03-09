<div class="">
    <table id="example1" class="table table-bordered table-striped text-center">
        <thead>
        <tr>
            <th>Paid</th>
            <th>Carrier</th>
            <th>Loadnumber</th>
            <th>Broker</th>
            <th>Driver</th>
            <th>Truck</th>
            <th>Pickfrom</th>
            <th>Destination</th>
            <th>Rate</th>
            <th>Miles</th>
            <th>Saved at</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <!-- all load-->
        @isset($loads)
            @foreach($loads as $load)
                <tr>
                    <td class="{{ $load->paid == 1 ? 'bg-success' : 'bg-danger'}}">{{ $load->paid == 1 ? 'PAID' : 'NOT PAID'}}</td>
                    <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                    <td>{{ $load->loadNumber }}</td>
                    <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                    <td>{{ $load->driver_id != null ? "" .$load->driver->lastName." " .$load->driver->firstName : '---' }}</td>
                    <td>{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</td>
                    <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                    <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                    <td>{{ $load->rate }}</td>
                    <td>{{ $load->miles }}</td>
                    <td>{{ date_format($load->created_at, 'm-d-Y') }}</td>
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

        <!-- k2m load-->

        @isset($k2mLoads)
            @foreach($k2mLoads as $load)
                <tr>
                    <td class="{{ $load->paid == 1 ? 'bg-success' : 'bg-danger'}}">{{ $load->paid == 1 ? 'PAID' : 'NOT PAID'}}</td>
                    <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                    <td>{{ $load->loadNumber }}</td>
                    <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                    <td>{{ $load->driver_id != null ? "" .$load->driver->lastName." " .$load->driver->firstName : '---' }}</td>
                    <td>{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</td>
                    <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                    <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                    <td>{{ $load->rate }}</td>
                    <td>{{ $load->miles }}</td>
                    <td>{{ date_format($load->created_at, 'm-d-Y') }}</td>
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

        <!-- arm load-->

        @isset($armLoads)
            @foreach($armLoads as $load)
                <tr>
                    <td class="{{ $load->paid == 1 ? 'bg-success' : 'bg-danger'}}">{{ $load->paid == 1 ? 'PAID' : 'NOT PAID'}}</td>
                    <td>{{ $load->carrier_id  != null ? $load->carrier->name : '---'  }}</td>
                    <td>{{ $load->loadNumber }}</td>
                    <td>{{ $load->shipper_id  != null ? $load->shipper->customerName : '---'  }}</td>
                    <td>{{ $load->driver_id != null ? "" .$load->driver->lastName." " .$load->driver->firstName : '---' }}</td>
                    <td>{{ $load->truck_id != null ? $load->truck->truckName : '---' }}</td>
                    <td>{{ $load->pickFrom_id != null ? $load->pickFrom->name : '---' }}</td>
                    <td>{{ $load->destination_id != null ? $load->destination->name : '---'  }}</td>
                    <td>{{ $load->rate }}</td>
                    <td>{{ $load->miles }}</td>
                    <td>{{ date_format($load->created_at, 'm-d-Y') }}</td>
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
    <table class="table table-head-fixed text-nowrap table-bordered table-striped text-center">
        <tr>
            <td class="bg-success font-weight-bolder">Total rate</td>
            @isset($loads)
                <td class="bg-warning font-weight-bolder">{{$loads->sum('rate')}}</td>
            @endisset
            @isset($k2mLoads)
                <td class="bg-warning font-weight-bolder">{{$k2mLoads->sum('rate')}}</td>
            @endisset
            @isset($armLoads)
                <td class="bg-warning font-weight-bolder">{{$armLoads->sum('rate')}}</td>
            @endisset
        </tr>
    </table>
</div>


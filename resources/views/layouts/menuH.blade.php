<nav class="navbar navbar-expand-xl navbar-dark bg-success">
    <a href="{{ url('/home') }}" class="brand-link mr-5">
        <img src="{{url("/" . 'logo.jpeg')}}"
        alt="{{ config('app.name') }} Logo"
        class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-bold text-light">{{ config('app.name') }}</span>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample06" aria-controls="navbarsExample06" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample06" >
        <ul class="navbar-nav mr-auto">
            <li class="nav-item border mr-1">
                <a href="{{ route('pickFroms.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('pickFroms*') ? 'active' : '' }}">
                    &nbsp;Pick
                </a>
            </li>


            <li class="nav-item border mr-1"">
                <a href="{{ route('destinations.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('destinations*') ? 'active' : '' }}">
                    &nbsp;Destinations
                </a>
            </li>


            <li class="nav-item border mr-1"">
                <a href="{{ route('carriers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('carriers*') ? 'active border' : '' }}">
                    &nbsp;Carriers
                </a>
            </li>


            <li class="nav-item border mr-1"">
                <a href="{{ route('shippers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('shippers*') ? 'active' : '' }}">
                    &nbsp;Shippers
                </a>
            </li>


            <li class="nav-item border mr-1"">
                <a href="{{ route('drivers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('drivers*') ? 'active' : '' }}">
                    &nbsp;Drivers
                </a>
            </li>


            <li class="nav-item border mr-1"">
                <a href="{{ route('loads.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('loads*') ? 'active' : '' }}">
                    &nbsp;Loads
                </a>
            </li>


            <li class="nav-item border mr-1">
                <a href="{{ route('trucks.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('trucks*') ? 'active' : '' }}">
                    &nbsp;Trucks
                </a>
            </li>

            <li class="nav-item dropdown nav-item border mr-1">
                <a class="nav-link font-weight-bold dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">PAY</a>
                <div class="dropdown-menu bg-success" aria-labelledby="dropdown08">
{{--
                    <a class="dropdown-item text-light border" href="{{ route('balance') }}">BALANCES</a>
--}}
                    <a class="dropdown-item text-light border" href="{{ route('lumpers.index') }}">LUMPER</a>
                    <a class="dropdown-item text-light border" href="{{ route('driverPays.index') }}">DRIVER PAY</a>
                    <a class="dropdown-item text-light border" href="{{route('carrierPays.index')}}">CARRIER PAY</a>
                </div>
            </li>
            <li class="nav-item dropdown nav-item border mr-1">
                <a class="nav-link font-weight-bold dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Views</a>
                <div class="dropdown-menu bg-success" aria-labelledby="dropdown08">
                    <a class="dropdown-item text-light border" href="{{ route('listeLumperPay') }}">LUMPER</a>
                    <a class="dropdown-item text-light border" href="{{ route('listeDriverPay') }}">DRIVER PAY</a>
                    <a class="dropdown-item text-light border" href="{{ route('reports') }}">REPORTS</a>
                    {{--<a class="dropdown-item text-light border" href="{{ url('inOutK2M', null) }}">K2M TRANSACTIONS</a>
                    <a class="dropdown-item text-light border" href="{{ url('inOutARM', null) }}">ARM TRANSACTIONS</a>
                --}}
                </div>
            </li>
            <li class="nav-item dropdown nav-item border">
                <a class="nav-link font-weight-bold dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-piggy-bank"></i>
                    Bank
                </a>
                <div class="dropdown-menu bg-success" aria-labelledby="dropdown08">
                    <a class="dropdown-item text-light border" href="{{ route('k2mBalance') }}">K2M</a>
                    <a class="dropdown-item text-light border" href="{{ route('othersBalance') }}">ARM</a>
                </div>
            </li>
        </ul>
        <span class="nav-item dropdown user-menu">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="#" class="nav-link dropdown-toggle text-light" data-toggle="dropdown">
                        <img src="{{url("/" . 'logo.jpeg')}}" style="height: 40px; width: 40px;"
                             class="user-image img-circle elevation-2" alt="User Image">
                        <span class="d-none d-md-inline text-light">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-2">
                        <!-- User image -->
                        <li class="user-header bg-primary text-center">
                            <img src="{{url("/" . 'logo.jpeg')}}" style="height: 150px; width: 150px;"
                                 class="img-circle elevation-2"
                                 alt="User Image">
                            <p class="text-bold">
                                {{ Auth::user()->name }}
                                <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer mt-2">
        {{--
                            <a href="#" class="btn btn-default btn-flat">Profile</a>
        --}}
                            <a href="#" class="btn btn-default btn-flat float-right"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Sign out
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
                {{--<li class="nav-item border ">
                    <a href="{{ route('params.index') }}" class="nav-link text-light">
                        <i class="fa fa-cogs fa-2x"></i>
                        Param
                    </a>
                </li>--}}
            </ul>
        </span>
    </div>
</nav>

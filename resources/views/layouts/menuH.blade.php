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
                    &nbsp;Pick Froms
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


            <li class="nav-item border mr-1"">
                <a href="{{ route('trucks.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('trucks*') ? 'active' : '' }}">
                    &nbsp;Trucks
                </a>
            </li>

            <li class="nav-item border">
                <a href="{{ route('lumpers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('lumpers*') ? 'active' : '' }}">
                    &nbsp;Lumpers
                </a>
            </li>
        </ul>
    </div>
</nav>

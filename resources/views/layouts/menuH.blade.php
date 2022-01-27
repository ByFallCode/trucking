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
            <li class="nav-item">
                <a href="{{ route('pickFroms.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('pickFroms*') ? 'active' : '' }}">
                    <i class="fa fa-chevron-circle-left nav-icon"></i>
                    &nbsp;Pick Froms
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('destinations.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('destinations*') ? 'active' : '' }}">
                    <i class="fa fa-chevron-circle-right nav-icon"></i>
                    &nbsp;Destinations
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('carriers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('carriers*') ? 'active border' : '' }}">
                    <i class="fa fa-business-time nav-icon"></i>
                    &nbsp;Carriers
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('shippers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('shippers*') ? 'active' : '' }}">
                    <i class="fa fa-shipping-fast nav-icon"></i>
                    &nbsp;Shippers
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('drivers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('drivers*') ? 'active' : '' }}">
                    <i class="fa fa-truck-pickup nav-icon"></i>
                    &nbsp;Drivers
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('loads.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('loads*') ? 'active' : '' }}">
                    <i class="fa fa-truck-loading nav-icon"></i>
                    &nbsp;Loads
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('trucks.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('trucks*') ? 'active' : '' }}">
                    <i class="fa fa-truck-monster nav-icon"></i>
                    &nbsp;Trucks
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('stocks.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('stocks*') ? 'active' : '' }}">
                    <i class="fa fa-shopping-bag nav-icon"></i>
                    &nbsp;Stocks
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('lumpers.index') }}"
                   class=" nav-link font-weight-bold {{ Request::is('lumpers*') ? 'active' : '' }}">
                    <i class="fa fa-tractor nav-icon"></i>
                    &nbsp;Lumpers
                </a>
            </li>
        </ul>
    </div>
</nav>

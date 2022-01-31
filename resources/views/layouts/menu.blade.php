<li class="nav-item">
    <a href="{{ route('pickFroms.index') }}"
       class="nav-link {{ Request::is('pickFroms*') ? 'active' : '' }}">
        <i class="fa fa-chevron-circle-left nav-icon"></i>
        <p>Pick Froms</p>
    </a>
</li>
&nbsp;


<li class="nav-item">
    <a href="{{ route('destinations.index') }}"
       class="nav-link {{ Request::is('destinations*') ? 'active' : '' }}">
        <i class="fa fa-chevron-circle-right nav-icon"></i>
        <p>Destinations</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('carriers.index') }}"
       class="nav-link {{ Request::is('carriers*') ? 'active' : '' }}">
        <i class="fa fa-business-time nav-icon"></i>
        <p>Carriers</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('shippers.index') }}"
       class="nav-link {{ Request::is('shippers*') ? 'active' : '' }}">
        <i class="fa fa-shipping-fast nav-icon"></i>
        <p>Shippers</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('drivers.index') }}"
       class="nav-link {{ Request::is('drivers*') ? 'active' : '' }}">
        <i class="fa fa-truck-pickup nav-icon"></i>
        <p>Drivers</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('loads.index') }}"
       class="nav-link {{ Request::is('loads*') ? 'active' : '' }}">
        <i class="fa fa-truck-loading nav-icon"></i>
        <p>Loads</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('trucks.index') }}"
       class="nav-link {{ Request::is('trucks*') ? 'active' : '' }}">
        <i class="fa fa-truck-monster nav-icon"></i>
        <p>Trucks</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('stocks.index') }}"
       class="nav-link {{ Request::is('stocks*') ? 'active' : '' }}">
        <i class="fa fa-shopping-bag nav-icon"></i>
        <p>Stocks</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('lumpers.index') }}"
       class="nav-link {{ Request::is('lumpers*') ? 'active' : '' }}">
        <i class="fa fa-tractor nav-icon"></i>
        <p>Lumpers</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('driverPays.index') }}"
       class="nav-link {{ Request::is('driverPays*') ? 'active' : '' }}">
        <p>Driver Pays</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('params.index') }}"
       class="nav-link {{ Request::is('params*') ? 'active' : '' }}">
        <p>Params</p>
    </a>
</li>


<li class="nav-item">
    <a href="{{ route('carrierPays.index') }}"
       class="nav-link {{ Request::is('carrierPays*') ? 'active' : '' }}">
        <p>Carrier Pays</p>
    </a>
</li>



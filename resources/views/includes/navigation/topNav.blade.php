@if (!Auth::guest())
    @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
        @include('includes.companySelection')
    @endif
@endif
<nav class="navbar navbar-default navbar-static-top capt-navbar">
    <div class="container-fluid">
        <div class="col-sm-12 col-md-12 col-lg-10 col-lg-offset-1">

        <div class="navbar-header">
            <!-- Collapsed Hamburger --> 
            @if(\Route::currentRouteName() !== 'admin.job.record.proof_of_work')
            <button type="button" class="navbar-toggle collapsed capt-navbar-toggle" data-toggle="collapse" data-target="#app-navbar-collapse">
                <span class="sr-only">Toggle Navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            @endif

            <!-- Branding Image -->
            <a class="navbar-brand capt-navbar-brand" href="{{ route('home') }}">
                {{-- config('app.name', 'Captya') --}}
                <img src="/img/login-logo.png" class="capt-navbar-brand-image" alt="Clear Choice logo">
            </a>
        </div>
        @if(\Route::currentRouteName() !== 'admin.job.record.proof_of_work')
        <div class="collapse navbar-collapse" id="app-navbar-collapse">
            <!-- Left Side Of Navbar -->
            <ul class="nav navbar-nav">
                @if (Auth::guest())
                    <!-- Nothing to show here -->
                @elseif (Auth::user()->hasRole(['owner', 'admin', 'manager']))
                    <li class="nav-item {{ Route::currentRouteName() == 'home' ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Dashboard <span class="sr-only">(current)</span></a>
                    </li>

                    <li class="dropdown {{ Route::currentRouteName() == 'admin.clients.index' || Route::currentRouteName() == 'admin.entities.index' ? 'active' : ''}}">
                        <a href="#" class="dropdown-toggle " data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Clients <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li class="nav-item ">
                                <a class="nav-link" href="{{ route('admin.clients.index') }}">All</a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link" href="{{ route('admin.entities.index') }}">Entities</a>
                            </li>
                        </ul>
                    </li>

                    <li class="dropdown {{ Route::currentRouteName() == 'admin.rounds.index' || Route::currentRouteName() == 'admin.jobs.index' ? 'active' : ''}}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Rounds <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li class="nav-item {{ Route::currentRouteName() == 'admin.rounds.index' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.rounds.index') }}">All</a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'admin.jobs.index' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.jobs.index') }}">Jobs</a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'admin.paused.index' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.paused.index') }}">Paused Jobs</a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item {{ Route::currentRouteName() == 'admin.vendors.index' ? 'active' : '' }}">
                        <a class="nav-link disabled" href="{{ route('admin.vendors.index') }}">Vendors</a>
                    </li>

                   <li class="dropdown {{ Route::currentRouteName() == 'admin.invoices.index' || Route::currentRouteName() == 'admin.invoices.index' ? 'active' : ''}}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Invoices <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('invoices') }}">All</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('invoices/create') }}">Add</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('qualities') }}">Quality &amp; Safety</a>
                    </li>
                    @if (Auth::user()->hasRole(['owner','admin']))
                    <!-- <li class="nav-item">
                            <a class="nav-link" href="{{ url('month-end-process') }}">Month &amp; Process</a>
                        </li> -->
                    @endif
                @elseif (Auth::user()->hasRole(['vendor', 'subcontractor']))
                    <li class="nav-item {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Dashboard <span class="sr-only">(current)</span></a>
                    </li>

                    <li class="nav-item {{ Route::currentRouteName() == 'admin.rounds.index' ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.rounds.index') }}">My Rounds</a>
                    </li>

                    <li class="nav-item {{ Route::currentRouteName() == 'admin.jobs.index' ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.jobs.index') }}">My Jobs</a>
                    </li>

                @if (Auth::user()->hasRole(['vendor']))
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="{{ url('vendor_invoices') }}">Invoicing</a>
                    </li> --}}

                    <li class="dropdown {{ Route::currentRouteName() == 'admin.subcontractors.index' ? 'active' : ''}}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> Subcontractors <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li class="nav-item {{ Route::currentRouteName() == 'admin.subcontractors.index' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.subcontractors.index') }}">All Subcontractors</a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="{{ url('sub_invoices') }}">Payments</a>
                            </li> --}}
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('sub_invoices') }}">My Invoices</a>
                    </li>
                @endif



                @elseif (Auth::user()->hasRole(['client-admin']))
                    <li class="nav-item {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Dashboard <span class="sr-only">(current)</span></a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('jobs') }}">Jobs</a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('users') }}">Users</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('invoices') }}">Invoicing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Quality &amp; Safety</a>
                    </li>
                @endif
            </ul>
            <!-- Right Side Of Navbar -->
            <ul class="nav navbar-nav navbar-right">
                <!-- Authentication Links -->
                @if (Auth::guest())
                    <li><a href="{{ route('login') }}">Login</a></li>
                @elseif (Auth::check())

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle user-login-name" data-toggle="dropdown" role="button" aria-expanded="false">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }} <span class="caret"></span></a>
                        @if (Auth::user()->hasRole(['owner', 'admin']))
                        <ul class="dropdown-menu" role="menu">
                            <li>
                                <a href="{{ route('admin.organisations.index') }}">Organisations</a>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                    Logout
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </li>
                        </ul>

                        @else 
                        <ul class="dropdown-menu" role="menu">
                            <li>
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> Logout </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </li>
                        </ul>
                        @endif
                    </li>
                @endif
            </ul>

            @if (!Auth::guest() and Auth::user()->hasRole(['owner', 'admin', 'manager']))
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-cog" aria-hidden="true"></i> <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('admin.frequencies.index') }}">Frequency Rules</a></li>
                        </ul>
                    </li>
                </ul>
            @endif
        </div>
        @endif
    </div>
</div>
</nav>

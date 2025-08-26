<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window._user_id = @if(auth()->check()) "{{auth()->user()->id}}" @else null @endif;
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>
    </script>
    @include('layouts.title')

    <link rel="apple-touch-icon" sizes="57x57" href="/img/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/img/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/img/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/img/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/img/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/img/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/img/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/img/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/img/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="/img/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/img/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="/img/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/img/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- Common Styles -->
    
    <link href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs-3.3.7/pdfmake-0.1.27/dt-1.10.15/b-1.4.0/b-html5-1.4.0/b-print-1.4.0/r-2.1.1/datatables.min.css"/>
    <link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/captya.css') }}" rel="stylesheet">

    <link href="{{ asset('css/master-styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-styles.css') }}" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.1/css/all.css" integrity="sha384-9ZfPnbegQSumzaE7mks2IYgHoayLtuto3AS6ieArECeaR8nCfliJVuLh/GaQ1gyM" crossorigin="anonymous">

    <script src="{{asset('js/manifest.js')}}"></script>
    <script src="{{asset('js/vendor.js')}}"></script>
    <script src="{{asset('js/app.js')}}"></script>
    <script src="{{asset('js/JobTypeCrud.js')}}"></script>

    <!-- Specific Styles -->
    @yield('styles')
</head>
<body>
    <div id="app">
        @if (Route::currentRouteName() !== 'login')
            @include('includes.navigation.topNav')
        @endif
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-lg-offset-1">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    @yield('modals')

    <!-- Common Scripts -->
    <script src="{{ asset('lib/bootstrap/js/bootstrap.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.datatables.net/v/bs/pdfmake-0.1.27/dt-1.10.15/b-1.4.0/b-html5-1.4.0/b-print-1.4.0/r-2.1.1/datatables.min.js" type="text/javascript"></script>
    
    <script src="{{ asset('lib/select2-4.0.3/dist/js/select2.min.js') }}" type="text/javascript"></script>
     
    <script src="{{asset('js/backend.js')}}"></script>
   
    <script src="{{ asset('js/custom.js') }}" type="text/javascript"></script>


    <!-- IF TABLE CLASS EXISTS -->
    <script type="text/javascript">
        $(document).ready( function () {
            var table = $('.table:not(#rounds-table,#jobs-table,#last-invoice-jobs-table,#missed-jobs-table,#entities-table,#clients-table,#vendors-table,#invoices-table,#records_table,#completed-jobs-table,#missed-job-table,#safety-table,#history-table,#problem-record-table)').DataTable({
                responsive: false,
                // buttons: [
                //     'copy', 'csv', 'pdf'
                // ]
            });
            $('.navbar-company-selection').fadeIn();
    //
    //         // new $.fn.dataTable.Buttons( table, {
    //         // buttons: [
    //         //     'copy', 'csv', 'pdf'
    //         // ]
    //         // });
    //         table.buttons().container()
    //             .appendTo( $('.col-sm-6:eq(1)', table.table().container() ) );
        });
    //
     // this is very important; don't delete this somehow
        $('body .dropdown-toggle').dropdown();
    </script>

    <!-- Specific Scripts -->
    @yield('scripts')
    @yield('moreScripts')
</body>
</html>

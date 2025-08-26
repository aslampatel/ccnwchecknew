@if (Request::is('login'))
    <title>Login</title>
@elseif (Request::url() === URL::to('/'))
    <title>Captya</title>
@elseif (Request::is('dashboard'))
    <title>Dashboard</title>
@elseif (strpos(Request::url(), 'vendor') !== false)
    <title>Vendor</title>

@elseif (isset($record))
    <title>Record #{{ $record->id }}</title>
@elseif (strpos(Request::url(), 'record') !== false)
    <title>Records</title>

@elseif (isset($job))
    <title>{{ $job->name }}</title>
@elseif (strpos(Request::url(), 'job') !== false)
    <title>Job</title>

@elseif (isset($round))
    <title>{{ $round->name }}</title>
@elseif (strpos(Request::url(), 'rounds') !== false)
    <title>Rounds</title>

@elseif (isset($client))
	<title>{{ $client->name }}</title>
@elseif (strpos(Request::url(), 'clients') !== false)
    <title>Clients</title>

@elseif (strpos(Request::url(), 'qualities') !== false)
    <title>Quality and Safety</title>


@elseif (isset($invoice->invoice_slug))
	<title>{{ $invoice->invoice_slug }}</title>
@elseif (strpos(Request::url(), 'invoice') !== false)
    <title>Invoice</title>

@else
    <title>Captya</title>
@endif


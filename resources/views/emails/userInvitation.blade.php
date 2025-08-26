<h1>You've been invited to register to Captya</h1>
<h2>Message</h2>
{{ $invite->message }}

<h2>Please follow link below</h2>

{{ route('register', ['token' => $invite->token]) }}

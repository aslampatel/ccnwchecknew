@extends('layouts.app')

@section('content')
<div class=""><!--container  -->
    <div class="row">
        <div class="col-md-6 col-md-offset-3 login-top-buffer">
            <div class="panel panel-default login-panel">
                <div class="panel-heading">
                    <img src="/img/login-logo.png" class="img-responsive capt-login-logo">
                </div>
                <div class="panel-body login-panel-body">

                    <form class="form-horizontal" role="form" method="POST" action="{{ route('login') }}">
                        {{ csrf_field() }}

                        <div class="{{ $errors->has('email') ? ' has-error' : '' }}"><!-- form-group -->
                            <!--<label for="email" class="col-md-4 control-label">Username</label> E-Mail Address -->
                            <div class="capt-login-input"><!-- col-md-6 -->
                                <input id="email" type="email" class="form-control capt-form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="USERNAME"><!--  -->
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        <div class="{{ $errors->has('password') ? ' has-error' : '' }}"><!-- form-group -->
                            <!-- <label for="password" class="col-md-4 control-label">Password</label> -->
                            <div class="capt-login-input"><!-- col-md-6 -->
                                <input id="password" type="password" class="form-control" name="password" required placeholder="PASSWORD">

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        <!-- <div class="form-group">
                                <div class="col-md-6 col-md-offset-4">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                                        </label>
                                    </div>
                                </div>
                            </div> -->

                        <div class="form-group capt-login-row">
                            <div class="" style="width: 100%"><!-- col-md-8 col-md-offset-4 -->
                                <button type="submit" class="btn btn-primary capt-login-btn">
                                    Login
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="forgot-pw-login">
                <a class="btn btn-link" href="{{ route('password.request') }}">
                    Forgot Password?
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

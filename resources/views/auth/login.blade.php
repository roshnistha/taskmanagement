@extends('layouts.apps')

@section('content')

<div class="container contents">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 no-pad-right">
            <div class="login-contents">
                <h2>Task Management System</h2>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 no-pad-left">
            <div class="login-form-2">
                
                <form method="POST" action="{{ route('login') }}" aria-label="{{ __('Login') }}">
                    @csrf
                    <h3>Login Form</h3>
                    <div class="form-group">
                        <!-- <label for="email" class="form-control" placeholder="Your Email *">{{ __('E-Mail Address') }}</label> -->
                        <input id="email" type="email" placeholder="Your Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>

                        @if ($errors->has('email'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <!-- <input type="password" class="form-control" placeholder="Your Password *" value="" /> -->
                        <input id="password" type="password" placeholder="Your Password *" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                        @if ($errors->has('password'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <!-- <input type="submit" class="btnSubmit" value="Login" /> -->
                        <button type="submit" class="btnSubmit">
                            {{ __('Login') }}
                        </button>

                        <div class="clearfix"></div>

                        <div class="forget-password">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>                     

                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>

                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>  
                        </div>                      
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
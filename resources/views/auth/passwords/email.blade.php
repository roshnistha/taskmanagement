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

                <h3>{{ __('Reset Password') }}</h3>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" aria-label="{{ __('Reset Password') }}">
                    @csrf

                    <div class="form-group">
                        <input id="email" type="email" placeholder="Your Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>

                        @if ($errors->has('email'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btnSubmit">
                            {{ __('Password Reset') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
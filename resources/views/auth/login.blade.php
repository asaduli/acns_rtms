@extends('layouts.login')

@section('login_content')
<!-- BEGIN LOGIN FORM -->
<form class="login-form" method="POST" action="{{ route('login') }}">
    @csrf
    <div class="row login-form-logo">
        <div class="col-md-12">
		
			<h3 class="form-title font-white">@lang('label.LOGIN_RTMS')</h3>
            <!-- BEGIN LOGO -->
            <div class="logo">
                <a href="#">
                    <img src="{{URL::to('/')}}/public/img/logo.png" alt="logo" height="150px"/>
                </a>
            </div>
            <!-- END LOGO -->

        </div>
    </div>

    <div class="form-group login-form-group">
        
        <!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
        @if ($errors->has('username'))
        <span class="invalid-feedback">
            <strong class="text-danger">{{ $errors->first('username') }}</strong>
        </span>
        @endif
        <label class="control-label visible-ie8 visible-ie9">@lang('label.USERNAME')</label>
        <input id="userName" type="text" class="form-control form-control-solid placeholder-no-fix {{ $errors->has('username') ? ' is-invalid' : '' }}" placeholder="@lang('label.USERNAME')" name="username" value="{{ old('username') }}" required/>
    </div>
    <div class="form-group login-form-group">
        <label class="control-label visible-ie8 visible-ie9">@lang('label.PASSWORD')</label>
        <input id="password" type="password" class="form-control form-control-solid placeholder-no-fix{{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="@lang('label.PASSWORD')" name="password" required>

        @if ($errors->has('password'))
        <span class="invalid-feedback">
            <strong class="text-danger">{{ $errors->first('password') }}</strong>
        </span>
        @endif
    </div>

    <div class="form-actions login-form-group">
        <button type="submit" class="btn green">@lang('label.LOGIN')</button>
        <!--label class="rememberme check mt-checkbox mt-checkbox-outline">
            <input type="checkbox" name="remember" value="1" />Remember
            <span></span>
        </label>
        <a href="{{ route('password.request') }}" id="forget-password" class="forget-password">Forgot Password?</a-->
    </div>
    <div class="login-options">
        <div class="copyright">&copy; {{date('Y')}} @lang('label.EAST_BENGAL_REGIMENTAL_CENTER') | @lang('label.POWERED_BY')
            <a target="_blank" href="http://www.swapnoloke.com/">@lang('label.SWAPNOLOKE')</a>
        </div>
    </div>

</form>
<!-- END LOGIN FORM -->
@endsection

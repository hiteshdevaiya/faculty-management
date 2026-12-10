@extends('layouts.app')
@section('title','Staff sign in')
@section('content')
<section class="shell narrow section-space"><div class="panel"><p class="eyebrow">Secure portal</p><h1>Staff sign in</h1><form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
<label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
<button class="button primary">Sign in</button><a href="{{ route('password.request') }}">Forgot your password?</a>
</form></div></section>
@endsection

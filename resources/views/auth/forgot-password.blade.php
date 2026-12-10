@extends('layouts.app')
@section('title','Reset password')
@section('content')<section class="shell narrow section-space"><div class="panel"><h1>Reset your password</h1><p>Enter your account email and we’ll send a time-limited reset link.</p><form method="POST" action="{{ route('password.email') }}" class="form-stack">@csrf<label>Email address<input type="email" name="email" value="{{ old('email') }}" required autofocus></label><button class="button primary">Send reset link</button></form></div></section>@endsection

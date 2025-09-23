@extends("vendor.template.layout")

@section('content')
    <form action="{{ route('vendor-password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>New Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Set Password</button>
    </form>
@stop
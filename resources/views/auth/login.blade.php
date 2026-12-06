@extends('layout')
@section('content')
<form method="post" action="{{ route('login') }}" class="card p-4 mx-auto" style="max-width:400px">
    @csrf
    <h4 class="mb-3">Login</h4>
    <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-kopi">Masuk</button>
</form>
@endsection

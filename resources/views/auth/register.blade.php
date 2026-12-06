@extends('layout')
@section('content')
<form method="post" action="{{ route('register') }}" class="card p-4 mx-auto" style="max-width:400px">
    @csrf
    <h4 class="mb-3">Daftar Akun</h4>
    <input class="form-control mb-2" name="name" value="{{ old('name') }}" placeholder="Nama" required>
    <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password (min. 8)" required>
    <input class="form-control mb-3" type="password" name="password_confirmation" placeholder="Ulangi password" required>
    <button class="btn btn-kopi">Daftar</button>
</form>
@endsection

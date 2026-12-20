@extends('layouts.stockflow')
@section('title','StockFlow')
@section('subtitle','Sign in to your inventory workspace.')
@section('content')
<form class="card fields" action="{{ route('login.submit') }}" method="POST">
    @csrf
    <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required></label>
    <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
    <button class="primary">Sign in</button>
</form>
@endsection

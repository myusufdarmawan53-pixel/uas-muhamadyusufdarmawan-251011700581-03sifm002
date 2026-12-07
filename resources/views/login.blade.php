@extends('layouts.app')

@section('title', 'Login Admin - Darma Store')

@section('content')
<style>
    body {
        background-image: url('{{ asset('img/kampus_unpam.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
</style>

<div class="row justify-content-center align-items-center py-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow p-4 border-0" style="background-color: white; border-radius: 10px;">
            <h3 class="card-title text-center text-primary mb-2 fw-bold">Login Admin</h3>
            <p class="text-center text-muted small mb-4">Masuk untuk mengelola backend Darma Store</p>
            <div class="card-body p-0">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Masukkan email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

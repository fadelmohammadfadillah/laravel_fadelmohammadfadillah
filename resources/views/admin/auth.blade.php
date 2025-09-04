@extends('layouts.app')

@section('title', 'Login Admin')

@section('body')
<div class="d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                {{-- Logo --}}
                <img class="mx-auto d-block mb-2" src="{{ asset('Logo-app.svg') }}" alt="logo-app" style="height: 40px; width: 130px;">

                {{-- Judul Sistem --}}
                <p class="text-center fw-semibold mb-3">Sistem Informasi Manajemen Rumah Sakit</p>

                <h4 class="text-center mb-3">Login</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

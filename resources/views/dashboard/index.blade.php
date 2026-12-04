@extends('layouts.app')

@section('title', $title ?? 'Dashboard')
@section('page-title', $title ?? 'Dashboard')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="text-muted mb-3">
                Anda masuk ke Portal LMS Sinau UNJANI sebagai
                <span class="fw-semibold text-uppercase">{{ auth()->user()->role }}</span>.
            </p>
            <div class="alert alert-info mb-0 small">
                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                Halaman ini adalah kerangka integrasi autentikasi &amp; logout. Modul dashboard lengkap per peran akan terhubung pada tahap integrasi tim.
            </div>
        </div>
    </div>
@endsection

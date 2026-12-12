@extends('layouts.app')

@section('title', 'Edit Pelanggan - Sistem Informasi Salon')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-3">
                <a href="{{ route('pelanggan.index') }}" class="text-decoration-none small fw-semibold" style="color: var(--salon-pink-primary);">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pelanggan
                </a>
            </div>

            <div class="salon-card overflow-hidden">
                <div class="card-header px-4 py-3 border-bottom" style="background-color: var(--salon-pink-light);">
                    <h1 class="h5 fw-bold mb-0" style="color: var(--salon-pink-dark);">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Pelanggan: {{ $pelanggan->nama }}
                    </h1>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')
                        @include('pelanggan._form', ['pelanggan' => $pelanggan, 'submitLabel' => 'Perbarui Data'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<!-- resources/views/admin/contacts/show.blade.php -->
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">
                <i class="fas fa-envelope-open-text me-2"></i> Detail Pesan
            </h4>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold">Nama:</h5>
                    <p>{{ $contact->name }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Email:</h5>
                    <p>{{ $contact->email }}</p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold">Telepon:</h5>
                    <p>{{ $contact->phone ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Tanggal:</h5>
                    <p>{{ $contact->created_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            <div class="mb-4">
                <h5 class="fw-bold">Subjek:</h5>
                <p>{{ $contact->subject }}</p>
            </div>
            <div class="mb-4">
                <h5 class="fw-bold">Pesan:</h5>
                <div class="border p-3 rounded bg-light">
                    {{ $contact->message }}
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus pesan ini?')">
                        <i class="fas fa-trash me-2"></i> Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
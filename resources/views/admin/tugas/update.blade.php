@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header bg-warning">
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <form action="{{ route('tugasUpdate', $tugas->id) }}" method="POST">
            @csrf

            <div class="card-body">
                {{-- Pilih User --}}
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Nama User:
                        </label>
                        <input 
                            type="text" 
                            value="{{ $tugas->user->nama }}" 
                            class="form-control" 
                            disabled
                        >
                    </div>
                </div>

                {{-- Input Tugas --}}
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tugas:
                        </label>
                        <textarea 
                            name="tugas" 
                            rows="5" 
                            class="form-control @error('tugas') is-invalid @enderror"
                        >{{ old('tugas', $tugas->tugas) }}</textarea>
                        @error('tugas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Tanggal Mulai & Selesai --}}
                <div class="row mb-3">
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Mulai:
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_mulai" 
                            value="{{ old('tanggal_mulai', $tugas->tanggal_mulai) }}" 
                            class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{$tugas->tanggal_mulai}}"
                        >
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Selesai:
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_selesai" 
                            value="{{ old('tanggal_selesai', $tugas->tanggal_selesai) }}" 
                            class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{$tugas->tanggal_selesai}}"
                        >
                        @error('tanggal_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer text-right">
                <button type="submit" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit mr-1"></i> Edit
                </button>
            </div>
        </form>
    </div>
@endsection

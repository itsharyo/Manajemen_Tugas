@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header bg-primary">
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <form action="{{ route('tugasStore') }}" method="POST">
            @csrf
            <div class="card-body">

                {{-- Pilih User --}}
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Nama User:
                        </label>
                        <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                            <option disabled selected>-- Pilih Nama --</option>
                            @foreach ($user as $item)
                                <option value="{{ $item->id }}" {{ old('user_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Input Tugas --}}
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tugas:
                        </label>
                        <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid @enderror @error('tugas') is-invalid @enderror">{{ old('tugas') }}</textarea>
                        @error('tugas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="row mb-3">
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Mulai:
                        </label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="form-control @error('tanggal_mulai') is-invalid @enderror @error('tanggal_mulai') is-invalid @enderror">
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Tanggal Selesai --}}
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Selesai:
                        </label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="form-control @error('tanggal_selesai') is-invalid @enderror @error('tanggal_selesai') is-invalid @enderror">
                        @error('tanggal_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="card-footer text-right">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
@endsection

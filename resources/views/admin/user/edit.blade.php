@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header bg-warning">
            <a href="{{ route('user') }}" class="btn btn-sm btn-success mr-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <form action="{{ route('userUpdate', $user->id) }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Nama:
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ $user->nama }}">
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Email:
                        </label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $user->email}}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Jabatan:
                        </label>
                        <select name="Jabatan" class="form-control @error('Jabatan') is-invalid @enderror">
                            <option disabled selected>-- Pilih Jabatan --</option>
                            <option value="Admin" {{ (old('Jabatan', $user->Jabatan) == 'Admin') ? 'selected' : '' }}>Admin</option>
                            <option value="Karyawan" {{ (old('Jabatan', $user->Jabatan) == 'Karyawan') ? 'selected' : '' }}>Karyawan</option>
                        </select>
                        @error('Jabatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Password:
                        </label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-danger">*</span> Konfirmasi Password:
                        </label>
                        <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid @enderror">
                    </div>
                </div>
            </div>

            <div class="card-footer text-right">
                <button type="submit" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit mr-1"></i> edit
                </button>
            </div>
        </form>
    </div>
@endsection

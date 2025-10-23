@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-primary">
        <i class="fas fa-tasks mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card bg-light shadow">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h5 class="mb-0">Data Tugas</h5>
            <a href="{{ route('tugasPdf') }}" class="btn btn-sm btn-danger" target="_blank">
                <i class="fas fa-file-pdf mr-2"></i> PDF
            </a>
        </div>

        <div class="card-body text-black">
            @if (Auth::user()->is_tugas == true)
                <div class="row mb-2">
                    <div class="col-6 fw-bold">Nama</div>
                    <div class="col-6">: {{ $tugas->user->nama }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 fw-bold">Email</div>
                    <div class="col-6">
                        : 
                        <span class="badge bg-primary text-white">
                            {{ $tugas->user->email }}
                        </span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 fw-bold">Tugas</div>
                    <div class="col-6">: {{ $tugas->tugas }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 fw-bold">Tanggal Mulai</div>
                    <div class="col-6">
                        : 
                        <span class="badge badge-info">
                            {{ $tugas->tanggal_mulai }}
                        </span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 fw-bold">Tanggal Selesai</div>
                    <div class="col-6">
                        : 
                        <span class="badge badge-info">
                            {{ $tugas->tanggal_selesai }}
                        </span>
                    </div>
                </div>
            @else
                <div class="row mb-2">
                    <div class="col-6 fw-bold">Status</div>
                    <div class="col-6">
                        : 
                        <span class="badge bg-danger p-2 text-white">
                            Belum Ditugaskan
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="exampleModalLabel">Hapus {{ $title }}?</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body text-left">
                <div class="row mb-2">
                    <div class="col-6">Nama</div>
                    <div class="col-6">: {{ $item->nama }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Email</div>
                    <div class="col-6">: 
                        <span class="badge badge-primary">{{ $item->email }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Jabatan</div>
                    <div class="col-6">:  
                        @if ($item->Jabatan == 'Admin')
                            <span class="badge badge-success">{{ $item->Jabatan }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $item->Jabatan }}</span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Status</div>
                    <div class="col-6">:  
                        @if ($item->is_tugas == false)
                            <span class="badge badge-danger">
                            Belum Ditugaskan
                            </span>
                        @else
                            <span class="badge badge-success">
                            Sudah Ditugaskan
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <form action="{{route('userDestroy', $item->id)}}" method="post">
                    @csrf
                    @method('delete')
                <button  type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
            </div>

        </div>
    </div>
</div>

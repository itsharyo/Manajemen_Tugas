<!-- Modal Delete -->
<div class="modal fade" id="modalTugasDestroy{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    <div class="col-6">: {{ $item->user->nama }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Email</div>
                    <div class="col-6">: 
                        <span class="badge badge-primary">{{ $item->user->email }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Jabatan</div>
                    <div class="col-6">:  
                        @if ($item->Jabatan == 'Admin')
                            <span class="badge badge-success">{{ $item->user->Jabatan }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $item->user->Jabatan }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Footer Modal -->
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <form action="{{route('tugasDestroy', $item->id)}}" method="post">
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

<!-- Modal Show -->
<div class="modal fade" id="modalTugasShow{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Header Modal -->
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="exampleModalLabel">Detail {{ $title }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body text-left">
                <div class="row mb-2">
                    <div class="col-6">Nama</div>
                    <div class="col-6">: {{ $item->user->nama }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Email</div>
                    <div class="col-6">: 
                        <span class="badge badge-primary">{{ $item->user->email }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">Jabatan</div>
                    <div class="col-6">:  
                        @if ($item->Jabatan == 'Admin')
                            <span class="badge badge-success">{{ $item->user->Jabatan }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $item->user->Jabatan }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
           
        </div>
    </div>
</div>


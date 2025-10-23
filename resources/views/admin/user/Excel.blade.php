<table>
    <thead>
        <tr>
            <th colspan="5" align="center">Data User</th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                Tanggal : {{$tanggal}} 
            
            </th>
        </tr>
         <tr>
            <th colspan="5" align="center">
                Pukul : {{$jam}}
            
            </th>
        </tr>
    <tr>
        <th width="20" align="center">No</th>
        <th width="20" align="center">Nama</th>
        <th width="20" align="center">Email</th>
        <th width="20" align="center">Jabatan</th>
        <th width="20" align="center">Status</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($user as $item)
            <tr>
                <td width="20" align="center">{{$loop->iteration}}</td>
                <td width="20" align="center">{{$item->nama}}</td>
                <td width="20" align="center">{{$item->email}}</td>
                <td width="20" align="center">{{$item->Jabatan}}</td>
                @if ($item->is_tugas == false)
                    <td width="20" align="center">Belum Ditugaskan</td>
                @else
                    <td width="20" align="center">Sudah Ditugaskan</td>
                @endif
            </tr>
        @endforeach      
    </tbody>
</table>

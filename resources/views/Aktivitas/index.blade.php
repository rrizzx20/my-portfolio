<body>
    <div class="container mt 5 mb-5">
        
            <h2>Daftar Aktivitas</h2>
            <a href="{{ route('aktivitas.create') }}" class="btn btn-primary mb-3">Tambah Aktivitas</a>
            <table class="table table-bordered mt-10"border=1>
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>tanggal</th>
                    <th>status</th>
                    <th>Aksi</th> 
                 
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ date('d-m-Y'), strtotime($item->tanggal) }}</td>
                    <td>{{ $item->status?'selesai':'belum selesai' }}</td>
                    <td>
                           
                            
                        <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"onclick="return confirm ('Apakah anda yakin ingin menghapus data ini?')">Hapus</button>
                            <a href="{{ route('aktivitas.edit',$item->id)}}"class="btn btn-warning">Edit</a>
                            <a href="{{route('aktivitas.show',$item->id)}}"class="btn btn-info">show</a>
                        
                        </form>
                    </td>
                </tr>
                @endforeach

    </div>
</body>


<body>
    {{-- @include('layouts.header') --}}
    <div class="container mt 5 mb-5">
        <h1>Edit Aktivitas</h1>
        <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_aktivitas" class="form-label">Nama Aktivitas</label>
                <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas" value="{{$aktivitas->nama_aktivitas}}">
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{$aktivitas->deskripsi}}</textarea>
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{$aktivitas->tanggal}}">
            </div>
            <div class="from-check">
                <input type="hidden" name="status" value="0">
                <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{$aktivitas->status ? 'checked' : ''}}>
                <label for="status" class="form-check-label">Selesai</label>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
    {{-- @include('layouts.foter') --}}
</body>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Berkas QR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1>Daftar Berkas & QR Code</h1>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Tambah Berkas Baru</h5>
                <form action="{{ route('store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label>Nama Berkas</label>
                        <input type="text" name="nama_berkas" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>ID Unik (Isi QR)</label>
                        <input type="text" name="kode_unik" class="form-control" placeholder="MISAL: DOK-001" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('scan') }}" class="btn btn-warning btn-lg">🚀 Buka Scanner</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Berkas</th>
                <th>ID Unik</th>
                <th>QR Code</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_berkas as $item)
            <tr>
                <td>{{ $item->nama_berkas }}</td>
                <td>{{ $item->kode_unik }}</td>
                <td>
                    {!! QrCode::size(100)->generate($item->kode_unik) !!}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
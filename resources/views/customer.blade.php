<!DOCTYPE html><html><head>
<title>Master Customer</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head><body class="bg-light"><div class="container mt-5">
<div class="d-flex justify-content-between mb-3">
    <h4>Master Customer (Admin) - {{ auth()->user()->name }}</h4>
    <div>
        <a href="/" class="btn btn-secondary btn-sm">Kembali ke Transaksi</a>
        <form action="/logout" method="POST" class="d-inline">@csrf<button class="btn btn-danger btn-sm">Logout</button></form>
    </div>
</div>
@if(session('pesan')) <div class="alert alert-success">{{ session('pesan') }}</div> @endif

<div class="row">
    <!-- Form Input Customer -->
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header"><b>Tambah Customer</b></div>
            <div class="card-body">
                <form action="/customer/simpan" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label>Nama Customer</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>No. HP (Phone)</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Simpan Customer</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Customer -->
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header"><b>Data Customer</b></div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $index => $c)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $c->customer_name }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->address }}</td>
                            <td>
                                <a href="/customer/hapus/{{ $c->id_customer }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div></body></html>

<!DOCTYPE html>
<html>

<head>
    <title>Laporan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-3">
            <h4>Laporan - {{ auth()->user()->name }}</h4>
            <form action="/logout" method="POST">@csrf<button class="btn btn-danger btn-sm">Logout</button></form>
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $o)
                            <tr>
                                <td>{{ $o->order_code }}</td>
                                <td>{{ $o->customer_name }}</td>
                                <td>Rp {{ number_format($o->total) }}</td>
                                <td>{{ $o->order_status == 0 ? 'Baru' : 'Diambil' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <h5>Total Pendapatan: Rp {{ number_format($orders->sum('total')) }}</h5>
            </div>
        </div>
    </div>
</body>

</html>
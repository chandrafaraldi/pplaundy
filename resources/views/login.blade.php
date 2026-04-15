<!DOCTYPE html><html><head>
<title>Login WEB_CHANDRA_LAUNDRY</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head><body class="bg-light d-flex align-items-center" style="height:100vh">
<div class="container" style="max-width:400px">
<div class="card shadow"><div class="card-header text-center"><b>Login Laundry</b></div>
<div class="card-body">
@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
<form method="POST" action="/login">@csrf
<input name="username" class="form-control mb-2" placeholder="Username" required>
<input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-primary w-100">Login</button>
</form></div></div></div></body></html>
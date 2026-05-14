<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin SPK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#0d6efd,#00b4d8); min-height:100vh; display:flex; align-items:center;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">

                    <h3 class="fw-bold text-center mb-1">Login Admin</h3>
                    <p class="text-center text-muted mb-4">SPK Siswa Berprestasi</p>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.proses') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100 py-2">Login</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
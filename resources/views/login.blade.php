<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>Admin Login</h4>
                </div>

                <div class="card-body">
                    <div id="errorMsg" class="alert alert-danger d-none"></div>

                    <form id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $('#loginForm').submit(function (e) {
            e.preventDefault();
            $('#errorMsg').addClass('d-none');

            $.ajax({
                url: "/api/admin/login",
                type: "POST",
                data: {
                    email: $('#email').val(),
                    password: $('#password').val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    localStorage.setItem('admin_token', res.token);
                    window.location.href = "/dashboard";
                },
                error: function (xhr) {
                    $('#errorMsg')
                        .removeClass('d-none')
                        .text(xhr.responseJSON?.message ?? 'Login failed');
                }
            });
        });
    </script>

</body>
</html>

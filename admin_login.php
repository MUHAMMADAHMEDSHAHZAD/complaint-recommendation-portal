<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Access | MNSUAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1a1a; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; width: 400px; color: white; text-align: center; border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="logo.png" style="width: 80px; margin-bottom: 15px;">
        <h3>Admin Portal</h3>
        <form action="admin_process.php" method="POST" class="text-start mt-4">
            <label>Admin Email</label>
            <input type="email" name="email" class="form-control mb-3" required>
            <label>Password</label>
            <input type="password" name="password" class="form-control mb-4" required>
            <button type="submit" name="admin_login" class="btn btn-warning w-100 fw-bold">Access Dashboard</button>
        </form>
    </div>
</body>
</html>
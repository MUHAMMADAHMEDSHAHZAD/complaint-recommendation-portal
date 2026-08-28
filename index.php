<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MNS University of Agriculture, Multan | Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #2c3e50; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .login-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2); width: 400px; color: white; text-align: center; }
        .btn-mns { background: #800000; color: white; border: none; padding: 12px; width: 100%; border-radius: 10px; font-weight: bold; }
        .form-control { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white; margin-bottom: 15px; padding: 12px; }
        .logo-img { width: 100px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="logo.png" class="logo-img" alt="Logo">
        <h5 class="fw-bold">MNS University of Agriculture, Multan</h5>
        <p class="small text-white-50">Complaint & Recommendation Portal</p>
        <form action="login_process.php" method="POST" class="text-start mt-4">
            <label class="small">University Email</label>
            <input type="email" name="email" class="form-control" required>
            <label class="small">Password</label>
            <input type="password" name="password" class="form-control" required>
            <button type="submit" name="login_btn" class="btn btn-mns">Login Now</button>
            <p class="text-center mt-3 small"><a href="forgot_password.php" class="text-info text-decoration-none">Forgot Password?</a> | <a href="signup.php" class="text-info text-decoration-none">Create Account</a></p>
        </form>
    </div>
</body>
</html>
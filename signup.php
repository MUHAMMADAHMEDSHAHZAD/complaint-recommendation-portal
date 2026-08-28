<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Account | MNSUAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #2c3e50; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .signup-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); padding: 30px; border-radius: 20px; width: 100%; max-width: 500px; color: white; }
        .form-control { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="signup-card">
        <h4 class="text-center">Student Registration</h4>
        <form action="signup_process.php" method="POST" class="mt-4">
            <div class="row">
                <div class="col-md-6"><label>Full Name</label><input type="text" name="f_name" class="form-control" required></div>
                <div class="col-md-6"><label>Reg No</label><input type="text" name="reg" class="form-control" required></div>
            </div>
            <label>Email</label><input type="email" name="email" class="form-control" required>
            <div class="row">
                <div class="col-md-6"><label>Degree</label><input type="text" name="deg" class="form-control" required></div>
                <div class="col-md-6"><label>Semester</label><input type="text" name="sem" class="form-control" required></div>
            </div>
            <label>Password</label><input type="password" name="pass" class="form-control" required>
            <button type="submit" name="signup_btn" class="btn btn-danger w-100 mt-3">Register Account</button>
        </form>
    </div>
</body>
</html>
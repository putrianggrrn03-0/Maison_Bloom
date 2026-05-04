<!DOCTYPE html>
<html>

<head>
    <title>Register - Bloomy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* =====================================
   REGISTER PAGE BACKGROUND
===================================== */

.register-page {
    background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
                url('/images/latar/bguser.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* =====================================
   GLASS CARD
===================================== */

.glass-card {
    width: 380px;
    padding: 45px 35px;
    border-radius: 25px;

    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 32px rgba(0,0,0,0.25);

    color: white;
}

/* Header */

.auth-header {
    text-align: center;
    margin-bottom: 30px;
}

.auth-header h2 {
    font-weight: 600;
    margin-bottom: 8px;
}

.auth-header p {
    font-size: 14px;
    opacity: 0.85;
}

/* =====================================
   FLOATING LABEL INPUT
===================================== */

.form-group {
    position: relative;
    margin-bottom: 25px;
}

.form-group input {
    width: 100%;
    padding: 12px 10px;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(255,255,255,0.6);
    color: white;
    outline: none;
}

.form-group label {
    position: absolute;
    top: 12px;
    left: 0;
    font-size: 14px;
    color: rgba(255,255,255,0.8);
    transition: 0.3s;
}

/* Floating Effect */
.form-group input:focus + label,
.form-group input:valid + label {
    top: -10px;
    font-size: 12px;
    color: #ffd700;
}

/* =====================================
   BUTTON
===================================== */

.btn-auth {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 30px;
    background: linear-gradient(135deg, #d4af37, #f5d76e);
    color: #000;
    font-weight: 600;
    transition: 0.3s ease;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212,175,55,0.4);
}

/* Footer */

.auth-footer {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
}

.auth-footer a {
    color: #ffd700;
    text-decoration: none;
    font-weight: 500;
}
    </style>
</head>

<body class="register-page">

    <div class="auth-wrapper">
        <div class="glass-card">

            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Join Bloomy and start your floral journey</p>
            </div>

            <form action="process_register.php" method="POST">

                <div class="form-group">
                    <input type="text" name="name" required>
                    <label>Full Name</label>
                </div>

                <div class="form-group">
                    <input type="email" name="email" required>
                    <label>Email Address</label>
                </div>

                <div class="form-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                 <div class="form-group">
                    <input type="password" name="confirm_password" required>
                    <label>Confirm Password</label>
                </div>

                <button type="submit" class="btn-auth">
                    Create Account
                </button>

            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="{{ url('/auth/login') }}">Login</a>
            </div>

        </div>
    </div>

</body>

</html>
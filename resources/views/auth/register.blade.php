<!DOCTYPE html>
<html>

<head>
    <title>Register - Maison Bloom</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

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

.glass-card {
    width: 380px;
    padding: 45px 35px;
    border-radius: 25px;

    background: rgba(255,255,255,0.15);

    backdrop-filter: blur(15px);

    border: 1px solid rgba(255,255,255,0.3);

    box-shadow: 0 8px 32px rgba(0,0,0,0.25);

    color: white;
}

.auth-header {
    text-align: center;
    margin-bottom: 30px;
}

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

.form-group input:focus + label,
.form-group input:valid + label {
    top: -10px;
    font-size: 12px;
    color: #ffd700;
}

.btn-auth {
    width: 100%;
    padding: 12px;

    border: none;
    border-radius: 30px;

    background: linear-gradient(135deg, #d4af37, #f5d76e);

    color: black;
    font-weight: 600;
}

.auth-footer {
    text-align: center;
    margin-top: 20px;
}

.auth-footer a {
    color: #ffd700;
    text-decoration: none;
}

.error-text {
    color: #ffb3b3;
    font-size: 13px;
}

</style>

</head>

<body class="register-page">

<div class="auth-wrapper">

    <div class="glass-card">

        <div class="auth-header">
            <h2>Create Account</h2>
            <p>Join Maison Bloom today 🌸</p>
        </div>

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <!-- NAME -->

            <div class="form-group">

                <input type="text"
                       name="name"
                       required>

                <label>Full Name</label>

                @error('name')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <!-- EMAIL -->

            <div class="form-group">

                <input type="email"
                       name="email"
                       required>

                <label>Email Address</label>

                @error('email')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <input type="password"
                       name="password"
                       required>

                <label>Password</label>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <input type="password"
                       name="password_confirmation"
                       required>

                <label>Confirm Password</label>

            </div>

            <button type="submit" class="btn-auth">
                Create Account
            </button>

        </form>

        <div class="auth-footer">

            Already have an account?

            <a href="{{ route('login') }}">
                Login
            </a>

        </div>

    </div>

</div>

</body>
</html>
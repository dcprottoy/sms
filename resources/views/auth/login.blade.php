<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — EduPrime Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    *, *::before, *::after { box-sizing: border-box; }

    body {
      font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
      margin: 0;
      padding: 0;
    }

    .login-wrapper {
      min-height: 100vh;
      display: flex;
      background: #f0f3f8;
    }

    /* ---- LEFT PANEL ---- */
    .login-left {
      flex: 1;
      background: linear-gradient(145deg, #0a1628 0%, #0d1f3c 40%, #132a50 70%, #0a1628 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 3rem 2.5rem;
      color: #fff;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .login-left::before {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(13,110,253,0.12) 0%, transparent 70%);
      border-radius: 50%;
      top: -150px; left: -150px;
    }

    .login-left::after {
      content: '';
      position: absolute;
      width: 600px; height: 600px;
      background: radial-gradient(circle, rgba(255,193,7,0.06) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -200px; right: -200px;
    }

    .login-left .decoration-ring {
      position: absolute;
      width: 350px; height: 350px;
      border: 1px solid rgba(255,255,255,0.04);
      border-radius: 50%;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      z-index: 0;
    }

    .login-left .brand-section {
      position: relative;
      z-index: 1;
    }

    .login-left .brand-logo {
      width: 90px; height: 90px;
      background: linear-gradient(135deg, #ffc107, #ff9800);
      border-radius: 1.5rem;
      display: flex; align-items: center; justify-content: center;
      font-size: 2.2rem;
      color: #0a1628;
      margin: 0 auto 1.75rem;
      position: relative;
      box-shadow:
        0 12px 40px rgba(255,193,7,0.35),
        0 0 0 6px rgba(255,193,7,0.1);
      animation: floatLogo 4s ease-in-out infinite;
    }

    @keyframes floatLogo {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }

    .login-left h2 {
      font-weight: 700;
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      letter-spacing: -0.02em;
      position: relative;
      z-index: 1;
    }

    .login-left .tagline {
      opacity: 0.75;
      font-size: 0.85rem;
      font-weight: 300;
      max-width: 340px;
      line-height: 1.7;
      position: relative;
      z-index: 1;
      margin-bottom: 2rem;
    }

    .login-left .divider {
      width: 50px; height: 3px;
      background: linear-gradient(90deg, transparent, #ffc107, transparent);
      margin: 0 auto 1.5rem;
      border-radius: 2px;
      position: relative;
      z-index: 1;
    }

    .login-left .feature-list {
      list-style: none;
      padding: 0;
      margin: 0;
      text-align: left;
      position: relative;
      z-index: 1;
      max-width: 320px;
    }

    .login-left .feature-list li {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem 0;
      font-size: 0.84rem;
      opacity: 0.85;
      font-weight: 300;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      transition: opacity 0.3s ease;
    }

    .login-left .feature-list li:last-child {
      border-bottom: none;
    }

    .login-left .feature-list li:hover {
      opacity: 1;
    }

    .login-left .feature-list li i {
      color: #ffc107;
      font-size: 0.9rem;
      width: 22px;
      text-align: center;
      flex-shrink: 0;
    }

    @media (max-width: 991px) {
      .login-left {
        padding: 2rem 1.5rem;
      }
      .login-left .brand-logo {
        width: 65px; height: 65px;
        font-size: 1.6rem;
        border-radius: 1rem;
      }
      .login-left h2 { font-size: 1.2rem; }
      .login-left .tagline { font-size: 0.8rem; }
      .login-left .feature-list { display: none; }
    }

    /* ---- RIGHT PANEL ---- */
    .login-right {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 2.5rem;
      background:
        radial-gradient(ellipse at 20% 50%, rgba(13,110,253,0.03) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(255,193,7,0.03) 0%, transparent 50%),
        #f0f3f8;
      position: relative;
    }

    .login-right::before {
      content: '';
      position: absolute;
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(13,110,253,0.04) 0%, transparent 70%);
      border-radius: 50%;
      top: -100px; right: -100px;
    }

    .login-right::after {
      content: '';
      position: absolute;
      width: 300px; height: 300px;
      background: radial-gradient(circle, rgba(255,193,7,0.03) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -80px; left: -80px;
    }

    .login-form-card {
      width: 100%;
      max-width: 420px;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 1.25rem;
      box-shadow:
        0 4px 6px rgba(13,27,42,0.04),
        0 12px 40px rgba(13,27,42,0.08),
        0 0 0 1px rgba(255,255,255,0.5) inset;
      padding: 2.75rem 2.25rem 2rem;
      position: relative;
      z-index: 1;
      border: 1px solid rgba(255,255,255,0.6);
    }

    .login-form-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, #0d6efd, #0dcaf0, #ffc107);
      border-radius: 1.25rem 1.25rem 0 0;
    }

    .login-form-card .card-header {
      text-align: center;
      margin-bottom: 0.5rem;
    }

    .login-form-card .card-header h5 {
      font-weight: 700;
      color: #0a1628;
      font-size: 1.15rem;
      margin: 0 0 0.2rem;
      letter-spacing: -0.01em;
    }

    .login-form-card .card-header .subtitle {
      color: #6c757d;
      font-size: 0.82rem;
      font-weight: 400;
      margin: 0;
    }

    .login-form-card .avatar-ring {
      width: 52px; height: 52px;
      border-radius: 50%;
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      display: flex; align-items: center; justify-content: center;
      margin: 1.25rem auto 1rem;
      box-shadow: 0 4px 15px rgba(13,110,253,0.2);
    }

    .login-form-card .avatar-ring i {
      color: #fff;
      font-size: 1.2rem;
    }

    .login-form-card .form-label {
      font-weight: 600;
      color: #374151;
      font-size: 0.82rem;
      margin-bottom: 0.4rem;
      letter-spacing: 0.01em;
    }

    .login-form-card .input-icon-wrapper {
      position: relative;
    }

    .login-form-card .input-icon-wrapper .icon {
      position: absolute;
      top: 50%; left: 14px;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: 0.9rem;
      transition: color 0.3s ease;
      z-index: 2;
    }

    .login-form-card .input-icon-wrapper .dash-input {
      border: 1.5px solid #e2e8f0;
      border-radius: 0.6rem;
      padding: 0.7rem 0.9rem;
      padding-left: 2.75rem;
      font-size: 0.88rem;
      width: 100%;
      font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
      transition: all 0.3s ease;
      background: #fff;
      color: #1f2937;
    }

    .login-form-card .input-icon-wrapper .dash-input::placeholder {
      color: #9ca3af;
      font-weight: 300;
    }

    .login-form-card .input-icon-wrapper .dash-input:focus {
      outline: none;
      border-color: #0d6efd;
      box-shadow:
        0 0 0 3px rgba(13,110,253,0.08),
        0 0 20px rgba(13,110,253,0.06);
      background: #fff;
    }

    .login-form-card .input-icon-wrapper .dash-input:focus ~ .icon,
    .login-form-card .input-icon-wrapper .dash-input:focus + .icon {
      color: #0d6efd;
    }

    .login-form-card .toggle-password {
      position: absolute;
      top: 50%; right: 12px;
      transform: translateY(-50%);
      background: none; border: none;
      color: #9ca3af;
      font-size: 0.85rem;
      cursor: pointer;
      padding: 4px;
      transition: color 0.3s ease;
      z-index: 2;
    }

    .login-form-card .toggle-password:hover {
      color: #0d6efd;
    }

    .login-form-card .btn-login {
      width: 100%;
      padding: 0.8rem 1.5rem;
      font-weight: 700;
      font-size: 0.95rem;
      border-radius: 0.6rem;
      background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
      border: none;
      color: #fff;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      letter-spacing: 0.02em;
      position: relative;
      overflow: hidden;
    }

    .login-form-card .btn-login::before {
      content: '';
      position: absolute;
      top: 0; left: -100%; width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
      transition: left 0.5s ease;
    }

    .login-form-card .btn-login:hover::before {
      left: 100%;
    }

    .login-form-card .btn-login:hover {
      background: linear-gradient(135deg, #0b5ed7 0%, #0a4db5 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(13,110,253,0.35);
    }

    .login-form-card .btn-login:active {
      transform: translateY(0);
      box-shadow: 0 4px 15px rgba(13,110,253,0.25);
    }

    .login-form-card .btn-login:disabled {
      opacity: 0.7;
      transform: none;
      cursor: not-allowed;
    }

    .login-form-card .login-options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.8rem;
    }

    .login-form-card .login-options .form-check {
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .login-form-card .login-options .form-check-input {
      border-color: #cbd5e1;
      width: 14px; height: 14px;
      margin-top: -1px;
    }

    .login-form-card .login-options .form-check-input:checked {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }

    .login-form-card .login-options .form-check-label {
      font-weight: 400;
      color: #6b7280;
      font-size: 0.8rem;
    }

    .login-form-card .login-options a {
      color: #0d6efd;
      font-weight: 600;
      text-decoration: none;
      font-size: 0.8rem;
      transition: color 0.2s ease;
    }

    .login-form-card .login-options a:hover {
      color: #0b5ed7;
      text-decoration: underline;
    }

    .login-form-card .separator {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 1.5rem 0;
      color: #cbd5e1;
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .login-form-card .separator::before,
    .login-form-card .separator::after {
      content: '';
      flex: 1;
      height: 1px;
      background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
    }

    .login-form-card .alert-login {
      background: linear-gradient(135deg, #fee2e2, #fecaca);
      color: #991b1b;
      padding: 0.7rem 1rem;
      border-radius: 0.5rem;
      font-size: 0.82rem;
      margin-bottom: 1rem;
      border: 1px solid #fecaca;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .login-form-card .alert-login i {
      flex-shrink: 0;
    }

    .login-form-card .footer-text {
      text-align: center;
      padding-top: 1.5rem;
      font-size: 0.75rem;
      color: #9ca3af;
      border-top: 1px solid #f0f4fb;
      margin-top: 1rem;
      padding-top: 1.25rem;
    }

    .login-form-card .footer-text a {
      color: #0d6efd;
      font-weight: 600;
      text-decoration: none;
    }

    .login-form-card .footer-text a:hover {
      text-decoration: underline;
    }

    .login-form-card .brand-mark {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 1.25rem;
      font-size: 0.72rem;
      color: #adb5bd;
      font-weight: 500;
    }

    .login-form-card .brand-mark i {
      color: #0d6efd;
      font-size: 0.7rem;
    }

    @media (max-width: 991px) {
      .login-wrapper {
        flex-direction: column;
      }
      .login-right {
        padding: 2rem 1.5rem 3rem;
      }
      .login-form-card {
        padding: 2.25rem 1.75rem 1.75rem;
      }
    }

    @media (max-width: 576px) {
      .login-right {
        padding: 1.5rem 1rem 2.5rem;
      }
      .login-form-card {
        padding: 2rem 1.25rem 1.5rem;
        border-radius: 1rem;
      }
      .login-form-card .card-header h5 { font-size: 1.05rem; }
    }

    @media (max-height: 700px) {
      .login-left { padding: 2rem 1.5rem; }
      .login-right { padding: 1.5rem; }
      .login-form-card { padding: 2rem 1.75rem 1.5rem; }
    }
  </style>
</head>
<body>

<div class="login-wrapper">

  <!-- LEFT PANEL -->
  <div class="login-left">
    <div class="decoration-ring"></div>

    <div class="brand-section">
      <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
      <h2>EduPrime Admin</h2>
      <p class="tagline">A modern, efficient, and secure digital platform for educational institution administration and management.</p>
      <div class="divider"></div>
    </div>

    <ul class="feature-list">
      <li><i class="bi bi-check-circle-fill"></i>User management and activity tracking</li>
      <li><i class="bi bi-check-circle-fill"></i>Exam, results, and marksheet management</li>
      <li><i class="bi bi-check-circle-fill"></i>Fee collection and financial reporting</li>
      <li><i class="bi bi-shield-lock-fill"></i>Secure and end-to-end encrypted system</li>
    </ul>
  </div>

  <!-- RIGHT PANEL -->
  <div class="login-right">
    <div class="login-form-card">

      <div class="card-header">
        <div class="avatar-ring">
          <i class="bi bi-person-fill"></i>
        </div>
        <h5>Welcome Back</h5>
        <p class="subtitle">Sign in to your account</p>
      </div>

      @if (session('success'))
        <div class="alert-login" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#065f46;border-color:#a7f3d0;">
          <i class="bi bi-check-circle-fill"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if (session('error'))
        <div class="alert-login">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <div class="input-icon-wrapper">
            <i class="icon bi bi-envelope-fill"></i>
            <input type="email" name="email" id="email"
              class="dash-input"
              placeholder="admin@eduprime.edu.bd"
              value="{{ old('email') }}"
              required autofocus />
          </div>
          @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-icon-wrapper">
            <i class="icon bi bi-lock-fill"></i>
            <input type="password" name="password" id="password"
              class="dash-input"
              placeholder="Enter password"
              required />
            <button type="button" class="toggle-password" onclick="togglePassword()">
              <i class="bi bi-eye-fill" id="toggleIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3 login-options">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <a href="#" tabindex="0">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-login" id="loginBtn">
          <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </button>
      </form>

      <div class="separator">OR</div>

      <div class="text-center">
        <a href="#" class="text-decoration-none small" style="color:#0d6efd;font-weight:600;">
          <i class="bi bi-info-circle me-1"></i>Don't know your account?
        </a>
      </div>

      <div class="brand-mark">
        <i class="bi bi-gear-fill"></i>
        <span>&copy; {{ date('Y') }} EduPrime Admin Panel</span>
      </div>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="{{ asset('admin/js/dashboard.js') }}"></script>
<script>
function togglePassword() {
  var input = document.getElementById('password');
  var icon = document.getElementById('toggleIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye-fill');
    icon.classList.add('bi-eye-slash-fill');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye-slash-fill');
    icon.classList.add('bi-eye-fill');
  }
}
</script>
</body>
</html>

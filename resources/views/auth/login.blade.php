<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | {{ config('app.name') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="login-body">
@php
    $startRole = old('login_as', request('as', 'admin'));
    $startRole = in_array($startRole, ['admin', 'student'], true) ? $startRole : 'admin';
@endphp

<div class="login-card">
    <div class="login-left">
        <div class="login-brand">
            <img src="{{ asset('images/logo.png') }}" alt="RUPP" class="login-logo">
            {{-- If your exported logo already contains the RUPP text, delete this block. --}}
            <div class="login-brand-text">
                <strong>RUPP</strong>
                <span>Royal University<br>of Phnom Penh</span>
            </div>
        </div>

        <h1 class="login-heading">Student Semester &amp; Tuition Fee Management System</h1>
        <p class="login-tagline">Manage your academic journey<br>with ease and efficiency.</p>

        <!-- <img src="{{ asset('images/building.jpg') }}" alt="" class="login-building"> -->
    </div>

    <div class="login-right">
        <div class="role-tabs">
            <button type="button" class="role-tab" data-role="admin"><i class="bi bi-shield-check"></i> Administrator</button>
            <button type="button" class="role-tab" data-role="student"><i class="bi bi-people"></i> Student</button>
        </div>

        <h2 class="login-title">Welcome Back</h2>
        <p class="login-sub">Sign in to access your university management account.</p>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <input type="hidden" name="login_as" id="login_as" value="{{ $startRole }}">

            <div class="field">
                <i class="bi bi-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus autocomplete="email">
            </div>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <div class="field">
                <i class="bi bi-lock"></i>
                <input id="password" type="password" name="password" placeholder="Password" required autocomplete="current-password">
                <button type="button" class="eye" id="togglePassword" aria-label="Show or hide password"><i class="bi bi-eye-slash"></i></button>
            </div>
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <div class="login-row">
                <label class="remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                </label>
                <a href="#" class="forgot">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-signin">Sign In <i class="bi bi-arrow-right"></i></button>
        </form>

        <div class="or-divider"><span>or</span></div>
        <button type="button" class="btn-alt" id="switchRole"></button>

        <p class="login-footer">Student Semester &amp; Tuition Fee Management System | University Portal</p>
    </div>
</div>

<script>
(function () {
    var roles = {
        admin:   { placeholder: 'Admin Email',   switchLabel: 'Continue as Student',       switchTo: 'student', icon: 'mortarboard' },
        student: { placeholder: 'Student Email', switchLabel: 'Continue as Administrator', switchTo: 'admin',   icon: 'shield-check' }
    };
    var input = document.getElementById('login_as');
    var email = document.getElementById('email');
    var switchBtn = document.getElementById('switchRole');
    var tabs = document.querySelectorAll('.role-tab');

    function setRole(role) {
        input.value = role;
        email.placeholder = roles[role].placeholder;
        switchBtn.innerHTML = '<i class="bi bi-' + roles[role].icon + '"></i> ' + roles[role].switchLabel;
        switchBtn.dataset.target = roles[role].switchTo;
        tabs.forEach(function (t) { t.classList.toggle('active', t.dataset.role === role); });
    }

    tabs.forEach(function (t) {
        t.addEventListener('click', function () { setRole(t.dataset.role); });
    });
    switchBtn.addEventListener('click', function () { setRole(switchBtn.dataset.target); });
    setRole(input.value);

    var pw = document.getElementById('password');
    document.getElementById('togglePassword').addEventListener('click', function () {
        var show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        this.innerHTML = '<i class="bi bi-eye' + (show ? '' : '-slash') + '"></i>';
    });
})();
</script>
</body>
</html>

@extends('layouts.guest')

@section('content')
<div class="auth-page-wrapper">
    <!-- Decorative Background Circles -->
    <div class="auth-bg-circle auth-bg-circle-1"></div>
    <div class="auth-bg-circle auth-bg-circle-2"></div>

    <!-- Login Card -->
    <div class="auth-card-custom">
        <!-- Header -->
        <div class="auth-header">
            <div class="auth-icon-box">
                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z" />
                </svg>
            </div>
            <h2 class="auth-title">Welcome Back</h2>
            <p class="auth-subtitle">Sign in to your SCPS account</p>
        </div>

        <!-- Error Alert -->
        @if($errors->any())
        <div class="auth-alert">
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <div>
                <label class="label-elegant">Email or School ID</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus class="input-elegant" placeholder="Enter your email or ID">
            </div>

            <div>
                <label class="label-elegant">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="passwordInput" required class="input-elegant" placeholder="••••••••" style="padding-right: 3rem;">
                    
                    <button type="button" id="togglePassword" class="password-toggle" onclick="togglePasswordVisibility()">
                        <!-- Eye Icon (Visible) -->
                        <svg id="eyeIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <!-- Eye Off Icon (Hidden) -->
                        <svg id="eyeOffIcon" style="display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="auth-options">
                <label class="auth-checkbox-label">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-forgot-link">Forgot your password?</a>
                @endif
            </div>

            <button type="submit" class="auth-submit-btn">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Sign In
            </button>
        </form>

        <!-- Footer -->
        <div class="auth-footer">
            <p>
                Don't have an account?
                <a href="{{ route('register') }}" class="auth-footer-link">Create one now</a>
            </p>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- SUCCESS REGISTRATION POPUP MODAL -->
    <!-- ======================================================================= -->
    @if(session('success'))
    <div id="successModal" class="success-modal-overlay">
        <div class="success-modal-box">
            <!-- Success Icon -->
            <div class="success-icon-wrapper">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            
            <h3 class="success-title">Account Created!</h3>
            <p class="success-text">{{ session('success') }}</p>
            
            <button onclick="document.getElementById('successModal').style.display='none'" class="success-btn">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Done, Proceed to Login
            </button>
        </div>
    </div>

    <script>
        // Auto-hide the modal after 8 seconds
        setTimeout(function() {
            const modal = document.getElementById('successModal');
            if (modal) {
                modal.style.opacity = '0';
                modal.style.transition = 'opacity 0.5s ease';
                setTimeout(() => { modal.style.display = 'none'; }, 500);
            }
        }, 8000);
    </script>
    @endif
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.style.display = 'none';
            eyeOffIcon.style.display = 'block';
        } else {
            passwordInput.type = 'password';
            eyeIcon.style.display = 'block';
            eyeOffIcon.style.display = 'none';
        }
    }
</script>
@endsection
<x-modern-layout>
    <div class="auth-wrap">
        <div style="width: 100%; max-width: 460px;">
            <div class="auth-card">
                <div class="auth-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to your GoPub account</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="form-control" placeholder="you@example.com">
                        </div>
                        @error('email')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label" style="margin-bottom: 7px;">Password</label>
                            <a href="#" style="font-size: .8rem;">Forgot Password?</a>
                        </div>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input id="password" type="password" name="password" required
                                class="form-control" placeholder="Enter your password">
                        </div>
                        @error('password')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                            <label for="remember_me" class="form-check-label">Remember me</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>

                <p class="auth-footer">
                    Don't have an account? <a href="{{ route('register') }}" style="font-weight: 600;">Register here</a>
                </p>
            </div>

            <a href="{{ route('home') }}" class="auth-back">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>
</x-modern-layout>

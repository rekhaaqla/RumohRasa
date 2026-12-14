
<x-guest-layout>
    <div class="auth-page">
        <div class="auth-card">

            <div class="auth-brand">
                <h1>RUMOH RASA</h1>
                <p>FLAVORS OF PIDIE, STORIES OF CULTURE</p>
            </div>

            <h2 class="auth-heading">Welcome Back!</h2>

            <p class="auth-description">
                Masuk kembali dan jelajahi kekayaan kuliner tradisional Kabupaten Pidie.
            </p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        class="form-control"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @if ($errors->get('email'))
                        <p class="form-error">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        class="form-control"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                    @if ($errors->get('password'))
                        <p class="form-error">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div class="auth-options">
                    <label class="remember-option">
                        <input
                            type="checkbox"
                            name="remember"
                            id="remember_me"
                        >
                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">
                    Sign In
                </button>
            </form>

            <div class="auth-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Create Account</a>
            </div>

            <div class="auth-back">
                <a href="/">← Back to Home</a>
            </div>

        </div>
    </div>
</x-guest-layout>

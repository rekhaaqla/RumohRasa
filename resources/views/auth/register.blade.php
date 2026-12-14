
<x-guest-layout>
    <div class="auth-page">
        <div class="auth-card">

            <div class="auth-brand">
                <h1>RUMOH RASA</h1>
                <p>FLAVORS OF PIDIE, STORIES OF CULTURE</p>
            </div>

            <h2 class="auth-heading">Create Your Account</h2>

            <p class="auth-description">
                Bergabunglah dengan komunitas untuk berbagi resep dan melestarikan kuliner tradisional Kabupaten Pidie.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input
                        id="name"
                        class="form-control"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                        autocomplete="name"
                    >
                    @if ($errors->get('name'))
                        <p class="form-error">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>

                    <input
                        id="username"
                        class="form-control"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Contoh: andi_saputra"
                        required
                        autocomplete="username"
                    >

                    <small>Username harus unik dan dapat diubah melalui Edit Profile.</small>

                    @if ($errors->get('username'))
                        <p class="form-error">{{ $errors->first('username') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        class="form-control"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email aktif"
                        required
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
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                    @if ($errors->get('password'))
                        <p class="form-error">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>
                    <input
                        id="password_confirmation"
                        class="form-control"
                        type="password"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        required
                        autocomplete="new-password"
                    >
                    @if ($errors->get('password_confirmation'))
                        <p class="form-error">
                            {{ $errors->first('password_confirmation') }}
                        </p>
                    @endif
                </div>

                <button type="submit" class="auth-submit">
                    Create Account
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Sign In</a>
            </div>

            <div class="auth-back">
                <a href="/">← Back to Home</a>
            </div>

        </div>
    </div>
</x-guest-layout>

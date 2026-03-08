<x-guest-layout>
    <div class="logo-lockup">
        <div class="sidebar__brand-mark">
            <iconify-icon icon="solar:book-bookmark-bold-duotone"></iconify-icon>
        </div>
        <div>
            <h2>Masuk ke SPMB</h2>
            <p>Gunakan akun operator atau admin untuk mengakses dashboard.</p>
        </div>
    </div>

    <x-auth-session-status class="mb-4 small-copy" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <x-text-input id="email" class="input-field" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 small-copy" />
        </div>

        <div>
            <label for="password">Password</label>
            <x-text-input id="password" class="input-field" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 small-copy" />
        </div>

        <div class="auth-actions">
            <label for="remember_me" class="form-check">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="small-copy" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="button">Log in</button>
    </form>
</x-guest-layout>

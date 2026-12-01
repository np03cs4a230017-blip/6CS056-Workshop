<x-layouts.app title="Register">
    <div class="auth-card">
        <h1>Register</h1>

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" required autofocus autocomplete="name" />

            <x-form-input name="email" label="Email" type="email" required autocomplete="username" />

            <div class="form-group">
                <label for="password">Password (at least 8 characters)</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn">Register</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
</x-layouts.app>

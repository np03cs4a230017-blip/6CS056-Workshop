<x-layouts.app title="Login">
    <div class="auth-card">
        <h1>Login</h1>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus autocomplete="username" />

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group checkbox">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</x-layouts.app>

<x-layouts.app>

    {{-- Simple login page — no nav links or logout button needed here --}}
    <h1>Login Screen</h1>

    <div class="shell">

        {{-- Branding bar --}}
        <div class="nav">
            <span class="logo">&gt;URL&lt;</span>
            <strong>URL Shortner</strong>
        </div>

        <div class="content">

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf

                <div class="row">
                    <label>Email</label>

                    {{-- old('email') repopulates the field if login fails --}}
                    <input name="email"
                           type="email"
                           value="{{ old('email') }}"
                           placeholder="e.g. sample@example.com"
                           required
                           autofocus>

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <label>Password</label>

                    {{-- No old() for password — never repopulate sensitive fields --}}
                    <input name="password"
                           type="password"
                           placeholder="password"
                           required>

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit">Login</button>

            </form>

        </div>

    </div>

</x-layouts.app>
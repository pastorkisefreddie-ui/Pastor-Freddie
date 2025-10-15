<x-layout>
    <h2>Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
        @error('email') <div>{{ $message }}</div> @enderror

        <input type="password" name="password" placeholder="Password">
        @error('password') <div>{{ $message }}</div> @enderror

        <button type="submit">Login</button>
        <a href="{{ route('register.form') }}">Register</a>
    </form>
</x-layout>

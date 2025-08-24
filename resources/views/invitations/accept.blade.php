<h1>Accept Invitation</h1>

<p>You are invited as {{ $invitation->role }} in {{ $companyName }}</p>

<form method="POST" action="{{ route('invitations.complete', $invitation->token) }}">
    @csrf
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>
    @error('name') <p>{{ $message }}</p> @enderror

    <label>Password</label>
    <input type="password" name="password" required>
    @error('password') <p>{{ $message }}</p> @enderror

    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" required>

    <button type="submit">Accept & Register</button>
</form>

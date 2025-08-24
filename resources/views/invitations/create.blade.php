<h1>Invite User</h1>
<form method="POST" action="{{ route('invitations.store') }}">
    @csrf
    <input type="email" name="email" placeholder="Email"><br>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="member">Member</option>
    </select><br>
    @if(auth()->user()->isSuperAdmin())
        <input type="text" name="company_name" placeholder="Company Name"><br>
    @endif
    <button type="submit">Send Invitation</button>
</form>

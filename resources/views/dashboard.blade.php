<h1>Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>

<ul>
    <li><a href="{{ route('short-urls.index') }}">View Short URLs</a></li>
    @if(!auth()->user()->isSuperAdmin())
        <li><a href="{{ route('short-urls.create') }}">Create Short URL</a></li>
    @endif
        @if(!auth()->user()->ismember())

    <li><a href="{{ route('invitations.create') }}">Invite User</a></li>
    @endif
</ul>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>

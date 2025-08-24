
<h1>Create Short URL</h1>
<form method="POST" action="{{ route('short-urls.store') }}">
    @csrf
    <input type="text" name="original_url" placeholder="Enter URL">
    <button type="submit">Create</button>
</form>

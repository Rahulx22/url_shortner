<h1>Short URLs</h1>
@if(auth()->user()->isSuperAdmin())
 <form action="{{ route('short-urls.index')}}" method="GET">  
<select name="company_id" >
    <option value="">All</option>
 @foreach(\App\Models\Company::pluck('name','id') as $id => $name )
    <option value="{{$id ?? ''}}" {{request()->company_id == $id ? 'selected' : ''}}>{{$name ?? ''}}</option>
    @endforeach
</select>
<input type="submit" value="Submit"/>


</form>
@endif

<table>
    <tr>
        <th>Code</th>
        <th>Original URL</th>
        <th>Visit</th>
    </tr>
    @foreach($shortUrls as $url)
        <tr>
            <td>{{ $url->code }}</td>
            <td>{{ $url->original_url }}</td>
            <td><a href="{{ route('short-urls.resolve', $url->code) }}" target="_blank">Open</a></td>
        </tr>
    @endforeach

</table>

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;


class ShortUrlController extends Controller
{
    //
  public function index(Request $request)
{
    $user = $request->user();

    $query = ShortUrl::query();

    if ($user->isSuperAdmin()) {
        $query->when($request->filled('company_id'), function ($q) use ($request) {
            $q->where('company_id', $request->company_id);
        });
    } elseif ($user->isAdmin()) {
        $query->where('company_id', $user->company_id);
    } else {
        $query->where('created_by', $user->id);
    }

    $shortUrls = $query->latest()->get();

    return view('short_urls.index', compact('shortUrls'));
}


    public function create()
    {
        if (auth()->user()->isSuperAdmin()) {
            abort(403, 'SuperAdmin cannot create short URLs');
        }
        return view('short_urls.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->isSuperAdmin()) {
            abort(403, 'SuperAdmin cannot create short URLs');
        }

        $data = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        ShortUrl::create([
            'code' => Str::random(6),
            'original_url' => $data['original_url'],
            'created_by' => $user->id,
            'company_id' => $user->company_id,
        ]);

        return redirect()->route('short-urls.index');
    }
    
}

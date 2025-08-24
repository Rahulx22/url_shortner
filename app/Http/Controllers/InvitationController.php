<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class InvitationController extends Controller
{
    public function create()
    {
        return view('invitations.create');
    }

 public function store(Request $request)
{
    $user = $request->user()->load('company');

    $data = $request->validate([
        'email' => ['required', 'email'],
        'role' => ['required', 'in:admin,member'],
        'company_name' => ['nullable', 'string'], 
    ]);

    if ($user->isSuperAdmin()) {
        if ($data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'SuperAdmin can invite only Admin in new company']);
        }
        $company = Company::create([
            'name' => $data['company_name'] ?? 'New Company'
        ]);
    } else {
        $company = $user->company;

        if (!$company) {
            return back()->withErrors(['company' => 'You are not assigned to any company.']);
        }

        if (!in_array($data['role'], ['admin', 'member'])) {
            return back()->withErrors(['role' => 'Invalid role for admin invite']);
        }
    }

    $token = \Str::random(40);

    Invitation::create([
        'email' => $data['email'],
        'role' => $data['role'],
        'company_id' => $company->id,
        'token' => $token,
        'invited_by' => $user->id,
    ]);

    $link = route('invitations.accept', $token);
    Log::info('Invitation link generated: ' . $link);

    return back()->with('success', 'Invitation created! Share this link: ' . $link);
}

    public function accept($token)
{
    $invitation = Invitation::with('company')->where('token', $token)->firstOrFail();

    if ($invitation->accepted_at) {
        return redirect()->route('login')->withErrors(['invitation' => 'Invitation already used.']);
    }

    return view('invitations.accept', ['invitation' => $invitation,'companyName' => $invitation->company->name ?? 'Unknown Company'
]);
}

public function complete(Request $request, $token)
{
    $invitation = Invitation::where('token', $token)->firstOrFail();

    if ($invitation->accepted_at) {
        return redirect()->route('login')->withErrors(['invitation' => 'Invitation already used.']);
    }

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = \App\Models\User::create([
        'name' => $data['name'],
        'email' => $invitation->email,
        'password' => bcrypt($data['password']),
        'role' => $invitation->role,
        'company_id' => $invitation->company_id,
    ]);

    $invitation->update([
        'accepted_at' => now(),
    ]);

    auth()->login($user);

    return redirect()->route('dashboard')->with('success', 'Welcome to the dashboard!');
}

}

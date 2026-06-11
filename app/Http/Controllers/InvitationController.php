<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function create(Request $request): View
    {
        return view('invitations.create', [
            'user' => $request->user(),
            'roles' => $request->user()->isSuperAdmin()
                ? [User::ROLE_ADMIN]
                : [User::ROLE_MEMBER, User::ROLE_ADMIN],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isSuperAdmin() || $user->isAdmin(), 403);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:invitations,email'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_MEMBER])],
            'company_name' => ['nullable', 'string', 'max:255'],
        ];

        if ($user->isSuperAdmin()) {
            $rules['role'][] = Rule::in([User::ROLE_ADMIN]);
            $rules['company_name'] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);
        $company = $user->isSuperAdmin()
            ? Company::create(['name' => $validated['company_name']])
            : $user->company;

        Invitation::create([
            'company_id' => $company->id,
            'invited_by' => $user->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'token' => Str::random(40),
        ]);

        User::create([
            'company_id' => $company->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => 'password',
            'role' => $validated['role'],
        ]);

        return redirect()->route('dashboard')->with('status', 'Invitation created. Default password is password.');
    }
}

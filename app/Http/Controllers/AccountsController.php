<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkrole:super admin,admin']);
    }

    public function index()
    {
        $users = User::whereIn('role', ['super admin', 'admin'])->get();
        return view('accounts.index', compact('users'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'super admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'username' => 'required|string|unique:users,username',
            'name' => 'required|string',
            'role' => ['required', Rule::in(['super admin', 'admin'])],
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('accounts.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => ['required', 'string', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => 'required|string',
            'role' => ['required', Rule::in(['super admin', 'admin'])],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->username = $request->username;
        $user->name = $request->name;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}

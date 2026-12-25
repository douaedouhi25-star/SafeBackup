<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller {
    public function index() { return view('users.index', ['users' => User::latest()->get()]); }
    public function create() { return view('users.form', ['user' => new User]); }
    public function show(User $user) { return view('users.show', compact('user')); }
    public function edit(User $user) { return view('users.form', compact('user')); }

    public function store(Request $request) {
        User::create($this->valider($request, new User));
        return redirect()->route('users.index')->with('success', 'Utilisateur ajouté.');
    }
    public function update(Request $request, User $user) {
        $data = $this->valider($request, $user);
        if (empty($data['password'])) unset($data['password']);
        if ($user->is($request->user())) $data['role'] = 'admin';
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Utilisateur modifié.');
    }
    public function destroy(Request $request, User $user) {
        if ($user->is($request->user())) {
            return back()->withErrors('Vous ne pouvez pas supprimer votre propre compte.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé.');
    }
    private function valider(Request $request, User $user): array {
        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => [$user->exists ? 'nullable' : 'required', 'min:8'],
            'role' => 'required|in:admin,user',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    private const ROLES = ['cozinha', 'entregador', 'atendente', 'caixa'];

    public function index(): View
    {
        $store = auth()->user()->store;

        $team = $store->users()
            ->whereIn('role', self::ROLES)
            ->latest()
            ->get();

        return view('lojista.team.index', compact('team'));
    }

    public function create(): View
    {
        return view('lojista.team.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        $store->users()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('lojista.team.index')
            ->with('success', 'Membro da equipe adicionado com sucesso!');
    }

    public function edit(User $user): View
    {
        $this->authorizeTeamMember($user);

        return view('lojista.team.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeTeamMember($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('lojista.team.index')
            ->with('success', 'Membro da equipe atualizado com sucesso!');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeTeamMember($user);

        // Impede excluir um entregador com entregas em andamento
        if ($user->role === 'entregador' && $user->deliveries()->whereNull('delivered_at')->exists()) {
            return back()->with('error', 'Este entregador possui entregas em andamento e não pode ser removido agora.');
        }

        $user->delete();

        return redirect()->route('lojista.team.index')
            ->with('success', 'Membro da equipe removido com sucesso!');
    }

    private function authorizeTeamMember(User $user): void
    {
        abort_if($user->store_id !== auth()->user()->store_id, 403);
        abort_unless(in_array($user->role, self::ROLES), 403);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ProgressNote;
use App\Models\User;
use App\Traits\HasFaceisCategorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PioneirosGestaoController extends Controller
{
    use HasFaceisCategorias;

    public function index()
    {
        $categorias = $this->categorias();
        $totalRefsAll = collect($categorias)->sum(fn ($c) => count($c['refs'] ?? []));

        $pioneiros = User::membros()->where('seccao', 'pioneiros')->orderBy('name')->get() ?? collect();

        $matriz = ProgressNote::whereIn('user_id', $pioneiros->pluck('id'))
            ->whereIn('status', ['approved', 'incomplete'])
            ->get()
            ->groupBy('user_id')
            ->map(fn ($notas) => $notas->pluck('status', 'reference')->all());

        return view('pages.dashboards.pioneiros', [
            'categorias' => $categorias,
            'totalRefsAll' => $totalRefsAll,
            'pioneiros' => $pioneiros,
            'matriz' => $matriz,
        ]);
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($validated['nome'], '');
        $email = $baseSlug . '@gmail.com';

        $contador = 1;
        while (User::where('email', $email)->exists()) {
            $contador++;
            $email = $baseSlug . $contador . '@gmail.com';
        }

        User::create([
            'name' => $validated['nome'],
            'email' => $email,
            'seccao' => 'pioneiros',
            'chefes' => false,
            'password' => Hash::make(Str::random(32)),
        ]);

        return back()->with('status', 'Pioneiro adicionado com sucesso.');
    }

    public function updateUser(Request $request, User $user)
    {
        $pioneiro = User::membros()->where('seccao', 'pioneiros')->findOrFail($user->id);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]);

        $pioneiro->update([
            'name' => $validated['nome'],
        ]);

        return back()->with('status', 'Nome do pioneiro atualizado com sucesso.');
    }
}

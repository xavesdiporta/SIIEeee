<?php

namespace App\Http\Controllers;

use App\Models\ProgressNote;
use App\Models\User;
use App\Traits\HasFaceisCategorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ExploradorGestaoController extends Controller
{
    use HasFaceisCategorias;

    public function index()
    {
        $categorias = $this->categorias();
        $totalRefsAll = collect($categorias)->sum(fn ($c) => count($c['refs'] ?? []));

        $exploradores = User::membros()->where('seccao', 'exploradores')->orderBy('name')->get() ?? collect();

        $matriz = ProgressNote::whereIn('user_id', $exploradores->pluck('id'))
            ->whereIn('status', ['approved', 'incomplete'])
            ->get()
            ->groupBy('user_id')
            ->map(fn ($notas) => $notas->pluck('status', 'reference')->all());

        return view('pages.dashboards.exploradores', [
            'categorias' => $categorias,
            'totalRefsAll' => $totalRefsAll,
            'exploradores' => $exploradores,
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
            'seccao' => 'exploradores',
            'chefes' => false,
            'password' => Hash::make(Str::random(32)),
        ]);

        return back()->with('status', 'Explorador adicionado com sucesso.');
    }

    public function updateUser(Request $request, User $user)
    {
        $explorador = User::membros()->where('seccao', 'exploradores')->findOrFail($user->id);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]);

        $explorador->update([
            'name' => $validated['nome'],
        ]);

        return back()->with('status', 'Nome do explorador atualizado com sucesso.');
    }
}

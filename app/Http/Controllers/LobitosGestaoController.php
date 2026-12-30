<?php

namespace App\Http\Controllers;

use App\Models\ProgressNote;
use App\Models\User;
use App\Traits\HasFaceisCategorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LobitosGestaoController extends Controller
{
    use HasFaceisCategorias;

    /**
     * Dimensões educativas (F.A.C.E.I.S.) da I Secção — Lobitos ("Crescer!").
     * Total: 6 + 8 + 8 + 8 + 7 + 8 = 45 objetivos.
     */
    protected function categorias(): array
    {
        return [
            ['label' => 'F', 'name' => 'Físico', 'color' => '#16a34a', 'refs' => ['F1', 'F2', 'F3', 'F4', 'F5', 'F6']],
            ['label' => 'A', 'name' => 'Afectivo', 'color' => '#dc2626', 'refs' => ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8']],
            ['label' => 'C', 'name' => 'Carácter', 'color' => '#2563eb', 'refs' => ['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7', 'C8']],
            ['label' => 'E', 'name' => 'Espiritual', 'color' => '#9333ea', 'refs' => ['E1', 'E2', 'E3', 'E4', 'E5', 'E6', 'E7', 'E8']],
            ['label' => 'I', 'name' => 'Intelectual', 'color' => '#f97316', 'refs' => ['I1', 'I2', 'I3', 'I4', 'I5', 'I6', 'I7']],
            ['label' => 'S', 'name' => 'Social', 'color' => '#eab308', 'refs' => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6', 'S7', 'S8']],
        ];
    }

    public function index()
    {
        $categorias = $this->categorias();
        $totalRefsAll = collect($categorias)->sum(fn ($c) => count($c['refs'] ?? []));

        $lobitos = User::membros()->where('seccao', 'lobitos')->orderBy('name')->get() ?? collect();

        $matriz = ProgressNote::whereIn('user_id', $lobitos->pluck('id'))
            ->whereIn('status', ['approved', 'incomplete'])
            ->get()
            ->groupBy('user_id')
            ->map(fn ($notas) => $notas->pluck('status', 'reference')->all());

        return view('pages.dashboards.lobitos', [
            'categorias' => $categorias,
            'totalRefsAll' => $totalRefsAll,
            'lobitos' => $lobitos,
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
            'seccao' => 'lobitos',
            'chefes' => false,
            'password' => Hash::make(Str::random(32)),
        ]);

        return back()->with('status', 'Lobito adicionado com sucesso.');
    }

    public function updateUser(Request $request, User $user)
    {
        $lobito = User::membros()->where('seccao', 'lobitos')->findOrFail($user->id);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]);

        $lobito->update([
            'name' => $validated['nome'],
        ]);

        return back()->with('status', 'Nome do lobito atualizado com sucesso.');
    }
}

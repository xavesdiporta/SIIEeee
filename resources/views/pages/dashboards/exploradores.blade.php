<x-app-layout>
    <div class="max-w-[100rem] mx-auto py-4 sm:py-8 px-3 sm:px-8 lg:px-10">

        @php
            $exploradores = collect($exploradores ?? [])->filter(fn ($u) => !($u->chefe ?? false))->values();
        @endphp

        {{-- CABEÇALHO --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 sm:mb-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#DCFCE7] text-[#14532D] text-xs font-bold uppercase tracking-wider mb-2">
                    <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                    Gestão · Expedição
                </div>
                <h1 class="text-xl font-bold text-[#14532D]">Progresso dos Exploradores</h1>
                <p class="text-xs sm:text-sm text-[#166534] mt-0.5">{{ count($exploradores) }} exploradores registados · {{ $totalRefsAll }} objetivos educativos</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-6 bg-[#DCFCE7] border border-[#BBF7D0] text-[#14532D] text-sm rounded-xl px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-[20px] sm:rounded-[24px] shadow-sm border border-[#BBF7D0] p-4 sm:p-6">

            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-xs sm:text-sm font-bold text-[#14532D] uppercase tracking-widest">Tabela de Progresso</h3>
                <button type="button" onclick="document.getElementById('form-novo-explorador').classList.toggle('hidden')"
                        class="inline-flex items-center gap-1.5 bg-[#14532D] hover:bg-[#0F3D22] text-white text-xs font-semibold px-3 py-2 rounded-xl transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Adicionar Explorador
                </button>
            </div>

            {{-- LEGENDA DE CORES --}}
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 mb-5 px-3.5 py-2.5 rounded-2xl bg-[#F0FDF4] border border-[#BBF7D0]">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#166534]">Legenda:</span>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md border-2 border-gray-300 bg-white inline-flex items-center justify-center shrink-0"></span>
                        <span class="text-xs font-medium text-[#14532D]">Não feito</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md border-2 border-amber-500 bg-amber-400 inline-flex items-center justify-center shrink-0"></span>
                        <span class="text-xs font-medium text-[#14532D]">Incompleto</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md border-2 border-green-600 bg-green-600 inline-flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <span class="text-xs font-medium text-[#14532D]">Completo</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md border-2 border-gray-300 bg-white ring-2 ring-offset-1 ring-indigo-500 inline-flex items-center justify-center shrink-0"></span>
                        <span class="text-xs font-medium text-[#14532D]">Alterado (por gravar)</span>
                    </div>
                </div>
                <p class="text-[11px] text-[#166534]">Clica num desafio para alternar: Não feito → Incompleto → Completo</p>
            </div>

            {{-- FORMULÁRIO ADICIONAR --}}
            <form id="form-novo-explorador" method="POST" action="{{ route('expedicao.exploradores-gestao.store-user') }}"
                  class="hidden flex flex-col sm:flex-row sm:items-end gap-3 mb-6 bg-[#F0FDF4] border border-[#BBF7D0] rounded-2xl p-4">
                @csrf
                <div class="flex-1">
                    <label class="block text-xs font-bold text-[#166534] uppercase tracking-wider mb-1.5">Nome do Explorador</label>
                    <input type="text" name="nome" required
                           class="w-full rounded-xl border-[#BBF7D0] bg-white text-[#14532D] text-sm focus:border-[#16A34A] focus:ring-[#16A34A]">
                </div>
                <button type="submit" class="bg-[#16A34A] hover:bg-[#15803D] text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                    Adicionar
                </button>
            </form>

            <!-- VISTA MOBILE EM CARTÕES -->
            <div class="block md:hidden space-y-3 mb-20">
                @forelse($exploradores as $explorador)
                    @php
                        $estadosDoUser = $matriz[$explorador->id] ?? [];
                        $totalCompletos = collect($estadosDoUser)->filter(fn ($s) => $s === 'approved')->count();
                        $totalIncompletos = collect($estadosDoUser)->filter(fn ($s) => $s === 'incomplete')->count();
                        $initials = collect(explode(' ', trim($explorador->name)))->filter()->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                    @endphp
                    <div x-data="{ open: false }" class="user-card border border-[#BBF7D0] bg-[#F0FDF4] rounded-2xl p-3.5" data-user-card="{{ $explorador->id }}">
                        <div class="flex items-center justify-between gap-2">
                            <div @click="open = !open" class="flex items-center gap-3 min-w-0 flex-1 cursor-pointer">
                                <div class="w-9 h-9 rounded-full bg-[#14532D] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper($initials) ?: '?' }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-[#14532D] truncate">{{ $explorador->name }}</h4>
                                    <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                        <p class="text-xs text-[#166534] font-medium">
                                            Completos: <span class="valor-total font-bold text-green-700">{{ $totalCompletos }}/{{ $totalRefsAll }}</span>
                                        </p>
                                        <span class="valor-incompleto text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 {{ $totalIncompletos > 0 ? '' : 'hidden' }}">
                                            {{ $totalIncompletos }} inc.
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                        class="btn-editar-nome p-1.5 rounded-lg bg-white border border-[#BBF7D0] text-[#166534] hover:bg-[#DCFCE7] transition-colors"
                                        data-action="{{ route('expedicao.exploradores-gestao.update-user', $explorador->id) }}"
                                        data-nome="{{ $explorador->name }}"
                                        title="Editar nome">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <div @click="open = !open" class="flex items-center gap-1 cursor-pointer">
                                    <span class="text-[10px] uppercase font-bold text-[#166534]" x-text="open ? 'Fechar' : 'Abrir'"></span>
                                    <div class="w-6 h-6 rounded-full bg-white border border-[#BBF7D0] flex items-center justify-center text-[#166534] transition-transform duration-200" :class="{ 'rotate-180': open }">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="open" x-cloak class="mt-4 pt-3 border-t border-[#BBF7D0] space-y-4">
                            @foreach($categorias as $cat)
                                <div class="bg-white rounded-xl p-3 border border-[#BBF7D0]">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md" style="background-color: {{ $cat['color'] }}1a; color: {{ $cat['color'] }};">
                                            {{ $cat['name'] }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                        @foreach($cat['refs'] as $ref)
                                            @php
                                                $estado = $estadosDoUser[$ref] ?? 'none';
                                                $btnClasses = match ($estado) {
                                                    'approved' => 'bg-green-600 border-green-600 text-white',
                                                    'incomplete' => 'bg-amber-400 border-amber-500 text-amber-950',
                                                    default => 'bg-white border-gray-300 text-gray-500',
                                                };
                                                $estadoLabel = match ($estado) {
                                                    'approved' => 'Completo',
                                                    'incomplete' => 'Incompleto',
                                                    default => 'Não feito',
                                                };
                                            @endphp
                                            <button type="button"
                                                    class="estado-objetivo-wrapper flex items-center justify-center gap-1.5 p-2 rounded-lg border border-gray-200 bg-[#F0FDF4]/60 hover:bg-[#DCFCE7]/60 transition-all active:scale-95 cursor-pointer"
                                                    data-user="{{ $explorador->id }}"
                                                    data-ref="{{ $ref }}"
                                                    data-state="{{ $estado }}"
                                                    data-original="{{ $estado }}"
                                                    data-variant="mobile"
                                                    title="{{ $ref }}: {{ $estadoLabel }}">
                                                <span class="estado-box w-5 h-5 rounded-md border-2 inline-flex items-center justify-center shrink-0 transition-colors {{ $btnClasses }}">
                                                    @if($estado === 'approved')
                                                        <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                        </svg>
                                                    @endif
                                                </span>
                                                <span class="text-xs font-bold text-[#14532D]">{{ $ref }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[#166534] text-center py-6">Ainda não há exploradores registados.</p>
                @endforelse
            </div>

            <!-- VISTA EM TABELA MATRIZ PARA DESKTOP -->
            <div class="hidden md:block overflow-auto -mx-2 max-h-[640px] border border-[#BBF7D0] rounded-xl">
                <table class="border-collapse text-sm min-w-full">
                    <thead>
                    <tr>
                        <th rowspan="2" class="sticky top-0 left-0 z-30 bg-[#F0FDF4] border-b border-r border-[#BBF7D0] px-3 py-2 text-left text-xs font-bold text-[#166534] uppercase whitespace-nowrap min-w-[200px]">Nome</th>
                        <th rowspan="2" class="sticky top-0 z-20 bg-[#F0FDF4] border-b border-r-2 border-[#BBF7D0] px-3 py-2 text-center text-xs font-bold text-[#166534] uppercase whitespace-nowrap min-w-[82px]">Total</th>
                        @foreach($categorias as $cat)
                            <th colspan="{{ count($cat['refs']) }}"
                                class="sticky top-0 z-10 border-b border-r-2 border-[#BBF7D0] px-2 py-1.5 text-center text-[10px] font-bold uppercase tracking-wide"
                                style="background-color: {{ $cat['color'] }}1a; color: {{ $cat['color'] }};">
                                {{ $cat['name'] }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach($categorias as $cat)
                            @foreach($cat['refs'] as $ref)
                                <th class="sticky z-10 bg-[#FAFEFB] border-b border-r border-[#E4F4E8] px-1 py-1.5 text-center text-[10px] font-semibold text-[#15803D] w-10" style="top: 31px;">
                                    {{ $ref }}
                                </th>
                            @endforeach
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($exploradores as $explorador)
                        @php
                            $estadosDoUser = $matriz[$explorador->id] ?? [];
                            $totalCompletos = collect($estadosDoUser)->filter(fn ($s) => $s === 'approved')->count();
                            $totalIncompletos = collect($estadosDoUser)->filter(fn ($s) => $s === 'incomplete')->count();
                        @endphp
                        <tr class="user-card hover:bg-[#F0FDF4] transition-colors" data-user-card="{{ $explorador->id }}">
                            <td class="sticky left-0 z-10 bg-white border-b border-r border-[#BBF7D0] px-3 py-2 text-[#14532D] font-medium whitespace-nowrap">
                                <div class="flex items-center justify-between gap-2">
                                    <span>{{ $explorador->name }}</span>
                                    <button type="button"
                                            class="btn-editar-nome p-1 rounded-lg text-[#166534]/70 hover:text-[#14532D] hover:bg-[#DCFCE7] transition-colors shrink-0"
                                            data-action="{{ route('expedicao.exploradores-gestao.update-user', $explorador->id) }}"
                                            data-nome="{{ $explorador->name }}"
                                            title="Editar nome">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                            <td class="border-b border-r-2 border-[#BBF7D0] px-2 py-2 text-center whitespace-nowrap">
                                <div class="font-bold text-[#14532D] valor-total">{{ $totalCompletos }}/{{ $totalRefsAll }}</div>
                                <div class="valor-incompleto text-[10px] font-bold text-amber-700 {{ $totalIncompletos > 0 ? '' : 'hidden' }}">
                                    {{ $totalIncompletos }} inc.
                                </div>
                            </td>
                            @foreach($categorias as $cat)
                                @foreach($cat['refs'] as $ref)
                                    @php
                                        $estado = $estadosDoUser[$ref] ?? 'none';
                                        $btnClasses = match ($estado) {
                                            'approved' => 'bg-green-600 border-green-600 hover:bg-green-700',
                                            'incomplete' => 'bg-amber-400 border-amber-500 hover:bg-amber-500',
                                            default => 'bg-white border-gray-300 hover:border-gray-400',
                                        };
                                        $estadoLabel = match ($estado) {
                                            'approved' => 'Completo',
                                            'incomplete' => 'Incompleto',
                                            default => 'Não feito',
                                        };
                                    @endphp
                                    <td class="border-b border-r border-[#E4F4E8] text-center p-1.5 cel-objetivo">
                                        <button type="button"
                                                class="estado-objetivo estado-box w-6 h-6 rounded-md border-2 inline-flex items-center justify-center transition-all cursor-pointer active:scale-90 {{ $btnClasses }}"
                                                data-user="{{ $explorador->id }}"
                                                data-ref="{{ $ref }}"
                                                data-state="{{ $estado }}"
                                                data-original="{{ $estado }}"
                                                data-variant="desktop"
                                                title="{{ $ref }}: {{ $estadoLabel }}"
                                                aria-label="{{ $explorador->name }} - {{ $ref }}: {{ $estadoLabel }}">
                                            @if($estado === 'approved')
                                                <svg class="w-4 h-4 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </button>
                                    </td>
                                @endforeach
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 2 + $totalRefsAll }}" class="py-10 text-center text-sm text-[#166534]">
                                Ainda não há exploradores registados. Usa o botão "Adicionar Explorador" acima.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- BARRA DE AÇÃO FIXA --}}
            <div class="fixed md:static bottom-4 left-4 right-4 z-40 bg-white md:bg-transparent p-3 md:p-0 rounded-2xl md:rounded-none shadow-lg md:shadow-none border border-[#BBF7D0] md:border-none flex items-center justify-between gap-3 mt-4">
                <p id="alteracoes-info" class="text-xs text-[#166534] font-medium">Sem alterações por gravar.</p>
                <button type="button" id="btn-guardar-alteracoes" disabled
                        class="inline-flex items-center gap-2 bg-[#16A34A] hover:bg-[#15803D] disabled:bg-[#BBF7D0] disabled:cursor-not-allowed disabled:text-[#166534] text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Enviar para a base de dados</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL EDITAR NOME --}}
    <div id="modal-editar-nome" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl shadow-xl border border-[#BBF7D0] w-full max-w-md p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-[#14532D]">Editar nome do explorador</h3>
                <button type="button" onclick="fecharModalEditarNome()" class="text-[#166534] hover:text-[#14532D] p-1 rounded-lg hover:bg-[#DCFCE7]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-editar-nome" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="input-editar-nome" class="block text-xs font-bold text-[#166534] uppercase tracking-wider mb-1.5">Nome</label>
                    <input id="input-editar-nome" type="text" name="nome" required maxlength="255"
                           class="w-full rounded-xl border-[#BBF7D0] bg-white text-[#14532D] text-sm focus:border-[#16A34A] focus:ring-[#16A34A]">
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="fecharModalEditarNome()"
                            class="px-4 py-2 rounded-xl border border-[#BBF7D0] text-[#14532D] text-xs font-semibold hover:bg-[#F0FDF4] transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-semibold transition-colors">
                        Guardar nome
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function fecharModalEditarNome() {
            document.getElementById('modal-editar-nome')?.classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const btnGuardar = document.getElementById('btn-guardar-alteracoes');
            const infoAlteracoes = document.getElementById('alteracoes-info');
            const pendentes = new Map();

            const ordemEstados = ['none', 'incomplete', 'approved'];
            const labelsEstados = {
                none: 'Não feito',
                incomplete: 'Incompleto',
                approved: 'Completo',
            };
            const checkSvgDesktop = '<svg class="w-4 h-4 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>';
            const checkSvgMobile = '<svg class="w-3.5 h-3.5 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>';

            // Modal editar nome
            const modalEditar = document.getElementById('modal-editar-nome');
            const formEditar = document.getElementById('form-editar-nome');
            const inputEditar = document.getElementById('input-editar-nome');

            document.querySelectorAll('.btn-editar-nome').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    formEditar.action = btn.dataset.action;
                    inputEditar.value = btn.dataset.nome;
                    modalEditar.classList.remove('hidden');
                    setTimeout(() => {
                        inputEditar.focus();
                        inputEditar.select();
                    }, 50);
                });
            });

            modalEditar.addEventListener('click', function (e) {
                if (e.target === modalEditar) fecharModalEditarNome();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') fecharModalEditarNome();
            });

            function atualizarBarra() {
                const n = pendentes.size;
                btnGuardar.disabled = n === 0;
                infoAlteracoes.textContent = n === 0
                    ? 'Sem alterações por gravar.'
                    : n + ' desafio(s) por gravar.';
            }

            function aplicarVisualBotao(el, estado, alterado) {
                el.dataset.state = estado;
                el.title = el.dataset.ref + ': ' + labelsEstados[estado];

                const isMobile = el.dataset.variant === 'mobile';
                const box = isMobile ? el.querySelector('.estado-box') : el;

                box.classList.remove(
                    'bg-white', 'border-gray-300', 'hover:border-gray-400',
                    'bg-amber-400', 'border-amber-500', 'hover:bg-amber-500', 'text-amber-950',
                    'bg-green-600', 'border-green-600', 'hover:bg-green-700', 'text-white',
                    'ring-2', 'ring-offset-1', 'ring-indigo-500'
                );

                if (estado === 'approved') {
                    box.classList.add('bg-green-600', 'border-green-600', 'text-white');
                    if (!isMobile) box.classList.add('hover:bg-green-700');
                    box.innerHTML = isMobile ? checkSvgMobile : checkSvgDesktop;
                } else if (estado === 'incomplete') {
                    box.classList.add('bg-amber-400', 'border-amber-500');
                    if (!isMobile) box.classList.add('hover:bg-amber-500');
                    box.innerHTML = '';
                } else {
                    box.classList.add('bg-white', 'border-gray-300');
                    if (!isMobile) box.classList.add('hover:border-gray-400');
                    box.innerHTML = '';
                }

                if (alterado) {
                    box.classList.add('ring-2', 'ring-offset-1', 'ring-indigo-500');
                }
            }

            function atualizarContadores(userId) {
                document.querySelectorAll('.user-card[data-user-card="' + userId + '"]').forEach(function (card) {
                    const botoes = card.querySelectorAll('[data-user="' + userId + '"][data-ref]');
                    const total = botoes.length;
                    let completos = 0;
                    let incompletos = 0;

                    botoes.forEach(function (b) {
                        if (b.dataset.state === 'approved') completos++;
                        if (b.dataset.state === 'incomplete') incompletos++;
                    });

                    const valorTotal = card.querySelector('.valor-total');
                    if (valorTotal) valorTotal.textContent = completos + '/' + total;

                    const valorInc = card.querySelector('.valor-incompleto');
                    if (valorInc) {
                        valorInc.textContent = incompletos + ' inc.';
                        valorInc.classList.toggle('hidden', incompletos === 0);
                    }
                });
            }

            document.querySelectorAll('[data-user][data-ref][data-state]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const userId = btn.dataset.user;
                    const ref = btn.dataset.ref;
                    const original = btn.dataset.original;
                    const atual = btn.dataset.state;
                    const proximo = ordemEstados[(ordemEstados.indexOf(atual) + 1) % ordemEstados.length];
                    const chave = userId + '-' + ref;
                    const alterado = proximo !== original;

                    document.querySelectorAll('[data-user="' + userId + '"][data-ref="' + ref + '"]').forEach(function (el) {
                        aplicarVisualBotao(el, proximo, alterado);
                    });

                    atualizarContadores(userId);

                    if (!alterado) {
                        pendentes.delete(chave);
                    } else {
                        pendentes.set(chave, {
                            user_id: parseInt(userId, 10),
                            reference: ref,
                            status: proximo,
                        });
                    }

                    atualizarBarra();
                });
            });

            btnGuardar.addEventListener('click', function () {
                if (pendentes.size === 0) return;

                const changes = Array.from(pendentes.values());
                btnGuardar.disabled = true;
                btnGuardar.textContent = 'A gravar...';

                fetch('{{ route("expedicao.exploradores-gestao.toggle-bulk") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ changes: changes }),
                })
                    .then(function (res) {
                        if (!res.ok) throw new Error('Falhou');
                        return res.json();
                    })
                    .then(function () {
                        pendentes.forEach(function (mudanca) {
                            document.querySelectorAll('[data-user="' + mudanca.user_id + '"][data-ref="' + mudanca.reference + '"]').forEach(function (el) {
                                el.dataset.original = mudanca.status;
                                aplicarVisualBotao(el, mudanca.status, false);
                            });
                        });
                        pendentes.clear();
                        atualizarBarra();
                        btnGuardar.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Enviar para a base de dados</span>';
                    })
                    .catch(function () {
                        alert('Não foi possível gravar as alterações. Tenta outra vez.');
                        btnGuardar.disabled = false;
                        btnGuardar.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Enviar para a base de dados</span>';
                    });
            });
        });
    </script>
</x-app-layout>

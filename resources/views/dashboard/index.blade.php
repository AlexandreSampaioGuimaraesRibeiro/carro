@extends('layouts.app')

@section('title', 'Frota — AutoLocações')

@section('content')

<div class="page-header">
    <div>
        <h1>Frota de Veículos</h1>
        <p>Gerencie todos os carros cadastrados no sistema</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modal-carro')">
        + Novo Veículo
    </button>
</div>

<!-- Filtro rápido -->
<div class="filter-row">
    <button class="filter-btn active" data-filter="todos">Todos</button>
    <button class="filter-btn" data-filter="Disponivel">Disponíveis</button>
    <button class="filter-btn" data-filter="Agendado">Agendados</button>
</div>

<!-- Tabela -->
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-wrap">
        <table id="tabela-carros">
            <thead>
                <tr>
                    <th>Veículo</th>
                    <th>Placa</th>
                    <th>Ano</th>
                    <th>Status</th>
                    <th style="text-align:right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($carros as $carro)
                <tr data-status="{{ $carro->status }}">
                    <td>
                        <div class="car-name">{{ $carro->marca }}</div>
                        <div class="car-model">{{ $carro->modelo }}</div>
                    </td>
                    <td><code class="placa">{{ $carro->placa }}</code></td>
                    <td>{{ $carro->ano }}</td>
                    <td>
                        @php
                            $badgeClass = match($carro->status) {
                                'Disponivel' => 'badge-disponivel',
                                'Agendado'   => 'badge-agendado',
                                default      => 'badge-concluido',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $carro->status }}</span>
                    </td>
                    <td>
                        <div class="action-row">
                            <button
                                class="btn btn-ghost btn-sm"
                                onclick="openEditModal({{ $carro->id }}, '{{ $carro->modelo }}', '{{ $carro->placa }}', '{{ $carro->marca }}', {{ $carro->ano }})"
                            >
                                Editar
                            </button>

                            <form method="POST" action="{{ route('carros.destroy', $carro->id) }}"
                                  onsubmit="return confirm('Remover {{ $carro->marca }} {{ $carro->modelo }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        Nenhum veículo cadastrado ainda.
                        <a href="#" onclick="openModal('modal-carro')">Cadastrar primeiro veículo</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ─────────────────────────────────────────
     MODAL — Novo Veículo
───────────────────────────────────────── -->
<div class="modal-backdrop" id="modal-carro">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modal-carro-title">Novo Veículo</h2>
            <button class="modal-close" onclick="closeModal('modal-carro')">✕</button>
        </div>

        <form method="POST" id="form-carro" action="{{ route('carros.store') }}">
            @csrf
            <span id="method-field"></span>

            <div class="form-grid form-grid-2" style="margin-bottom: 1.1rem;">
                <div class="field">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca" placeholder="Toyota" value="{{ old('marca') }}" required>
                    @error('marca') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="modelo">Modelo</label>
                    <input type="text" id="modelo" name="modelo" placeholder="Corolla" value="{{ old('modelo') }}" required>
                    @error('modelo') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-grid form-grid-2" style="margin-bottom: 1.5rem;">
                <div class="field">
                    <label for="placa">Placa</label>
                    <input type="text" id="placa" name="placa" placeholder="ABC1D23" maxlength="7" style="text-transform:uppercase" value="{{ old('placa') }}" required>
                    @error('placa') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="ano">Ano</label>
                    <input type="number" id="ano" name="ano" placeholder="{{ date('Y') }}" min="1900" max="{{ date('Y') }}" value="{{ old('ano') }}" required>
                    @error('ano') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display:flex; gap:0.75rem; justify-content:flex-end;">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-carro')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar Veículo</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .filter-row {
        display: flex;
        gap: 0.4rem;
        margin-bottom: 1.25rem;
    }

    .filter-btn {
        padding: 0.4rem 1rem;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--muted);
        font-family: var(--font-body);
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn:hover { border-color: var(--accent); color: var(--accent); }

    .filter-btn.active {
        background: var(--accent);
        border-color: var(--accent);
        color: #0d0d0f;
    }

    .car-name { font-weight: 600; font-size: 0.9rem; }
    .car-model { font-size: 0.8rem; color: var(--muted); margin-top: 1px; }

    .placa {
        font-family: 'Courier New', monospace;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 5px;
        padding: 0.2rem 0.5rem;
        font-size: 0.82rem;
        letter-spacing: 0.05em;
    }

    .action-row {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .empty-state {
        text-align: center;
        color: var(--muted);
        padding: 2.5rem !important;
        font-size: 0.9rem;
    }

    .empty-state a {
        color: var(--accent);
        text-decoration: none;
        margin-left: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
    // Abrir/fechar modais
    function openModal(id) {
        document.getElementById(id).classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    // Fechar ao clicar fora
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', e => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    // Modal de edição
    function openEditModal(id, modelo, placa, marca, ano) {
        document.getElementById('modal-carro-title').textContent = 'Editar Veículo';
        document.getElementById('form-carro').action = '/carros/' + id;
        document.getElementById('method-field').innerHTML =
            '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('marca').value  = marca;
        document.getElementById('modelo').value = modelo;
        document.getElementById('placa').value  = placa;
        document.getElementById('ano').value    = ano;
        openModal('modal-carro');
    }

    // Filtro por status
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            document.querySelectorAll('#tabela-carros tbody tr[data-status]').forEach(row => {
                row.style.display =
                    filter === 'todos' || row.dataset.status === filter ? '' : 'none';
            });
        });
    });

    // Abre modal automaticamente se houver erro de validação
    @if($errors->any())
        openModal('modal-carro');
    @endif
</script>
@endpush
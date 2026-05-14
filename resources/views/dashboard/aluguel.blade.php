@extends('layouts.app')

@section('title', 'Aluguéis — AutoLocações')

@section('content')

<div class="page-header">
    <div>
        <h1>Aluguéis</h1>
        <p>Acompanhe e gerencie todos os aluguéis ativos</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modal-aluguel')">
        + Novo Aluguel
    </button>
</div>

<!-- Resumo rápido -->
<div class="summary-grid">
    <div class="summary-card">
        <span class="summary-label">Ativos</span>
        <strong class="summary-value accent">{{ $alugueis->where('status','Ativo')->count() }}</strong>
    </div>
    <div class="summary-card">
        <span class="summary-label">Concluídos</span>
        <strong class="summary-value">{{ $alugueis->where('status','Concluido')->count() }}</strong>
    </div>
    <div class="summary-card">
        <span class="summary-label">Carros disponíveis</span>
        <strong class="summary-value">{{ $carrosDisponiveis->count() }}</strong>
    </div>
</div>

<!-- Tabela -->
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Veículo</th>
                    <th>Início</th>
                    <th>Devolução</th>
                    <th>Agendamento</th>
                    <th>Status</th>
                    <th style="text-align:right">Ação</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alugueis as $aluguel)
                <tr>
                    <td>
                        <div style="font-weight:600; font-size:.9rem;">{{ $aluguel->nome_cliente }}</div>
                    </td>
                    <td>
                        @if($aluguel->carro)
                            <div style="font-size:.88rem;">{{ $aluguel->carro->marca }} {{ $aluguel->carro->modelo }}</div>
                            <code class="placa">{{ $aluguel->carro->placa }}</code>
                        @else
                            <span style="color:var(--muted); font-size:.85rem;">—</span>
                        @endif
                    </td>
                    <td class="date-cell">{{ \Carbon\Carbon::parse($aluguel->data_inicio)->format('d/m/Y') }}</td>
                    <td class="date-cell">{{ \Carbon\Carbon::parse($aluguel->data_fim)->format('d/m/Y') }}</td>
                    <td class="date-cell">{{ \Carbon\Carbon::parse($aluguel->data_agendamento)->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $aluguel->status === 'Ativo' ? 'badge-ativo' : 'badge-concluido' }}">
                            {{ $aluguel->status }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:.5rem; justify-content:flex-end;">
                            @if($aluguel->status === 'Ativo')
                                <form method="POST" action="{{ route('aluguel.concluir', $aluguel->id) }}"
                                      onsubmit="return confirm('Confirmar devolução de {{ $aluguel->nome_cliente }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Concluir</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('aluguel.destroy', $aluguel->id) }}"
                                  onsubmit="return confirm('Excluir este aluguel?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Nenhum aluguel registrado.
                        <a href="#" onclick="openModal('modal-aluguel')">Registrar primeiro aluguel</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ─────────────────────────────────────────
     MODAL — Novo Aluguel
───────────────────────────────────────── -->
<div class="modal-backdrop" id="modal-aluguel">
    <div class="modal" style="max-width: 560px;">
        <div class="modal-header">
            <h2>Novo Aluguel</h2>
            <button class="modal-close" onclick="closeModal('modal-aluguel')">✕</button>
        </div>

        <form method="POST" action="{{ route('aluguel.store') }}">
            @csrf

            <div class="form-grid" style="margin-bottom: 1.1rem;">
                <div class="field">
                    <label for="nome_cliente">Nome do Cliente</label>
                    <input type="text" id="nome_cliente" name="nome_cliente"
                           placeholder="Nome completo" value="{{ old('nome_cliente') }}" required>
                    @error('nome_cliente') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field" style="margin-bottom: 1.1rem;">
                <label for="carro_id">Veículo</label>
                <select id="carro_id" name="carro_id" required>
                    <option value="">Selecione um veículo disponível</option>
                    @foreach($carrosDisponiveis as $carro)
                        <option value="{{ $carro->id }}" {{ old('carro_id') == $carro->id ? 'selected' : '' }}>
                            {{ $carro->marca }} {{ $carro->modelo }} — {{ $carro->placa }}
                        </option>
                    @endforeach
                </select>
                @error('carro_id') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-grid form-grid-3" style="margin-bottom: 1.5rem;">
                <div class="field">
                    <label for="data_agendamento">Agendamento</label>
                    <input type="date" id="data_agendamento" name="data_agendamento"
                           value="{{ old('data_agendamento') }}" required>
                    @error('data_agendamento') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="data_inicio">Data de Início</label>
                    <input type="date" id="data_inicio" name="data_inicio"
                           value="{{ old('data_inicio') }}" required>
                    @error('data_inicio') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="data_fim">Devolução</label>
                    <input type="date" id="data_fim" name="data_fim"
                           value="{{ old('data_fim') }}" required>
                    @error('data_fim') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display:flex; gap:.75rem; justify-content:flex-end;">
                <button type="button" class="btn btn-ghost" onclick="closeModal('modal-aluguel')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Registrar Aluguel</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .summary-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.1rem 1.4rem;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .summary-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--muted);
        font-weight: 600;
    }

    .summary-value {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.2rem;
        letter-spacing: 1px;
        line-height: 1;
        color: var(--text);
    }

    .summary-value.accent { color: var(--accent); }

    .date-cell {
        font-size: 0.85rem;
        color: var(--muted);
        white-space: nowrap;
    }

    .placa {
        font-family: 'Courier New', monospace;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 5px;
        padding: 0.15rem 0.45rem;
        font-size: 0.78rem;
        letter-spacing: 0.05em;
        display: inline-block;
        margin-top: 3px;
    }

    .empty-state {
        text-align: center;
        color: var(--muted);
        padding: 2.5rem !important;
        font-size: 0.9rem;
    }

    .empty-state a { color: var(--accent); text-decoration: none; margin-left: .25rem; }

    select option { background: #1a1a1f; }
</style>
@endpush

@push('scripts')
<script>
    function openModal(id)  { document.getElementById(id).classList.add('open'); }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); }

    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', e => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    // Valida data_fim >= data_inicio no cliente
    document.getElementById('data_inicio').addEventListener('change', function () {
        document.getElementById('data_fim').min = this.value;
    });

    @if($errors->any())
        openModal('modal-aluguel');
    @endif
</script>
@endpush
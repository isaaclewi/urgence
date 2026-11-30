@extends('layouts.portal')

@section('title', 'Équipes')
@section('page-title', 'Équipes terrain')
@section('page-subtitle', 'Créez les comptes de vos équipes et suivez leur activité')

@section('page-actions')
    <a href="{{ route('services.equipes.create') }}" class="ds-btn ds-btn-primary">+ Nouvelle équipe</a>
@endsection

@section('content')
<style>
    /* ---------- Stats ---------- */
    .eq-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .eq-stats > * { min-width: 0; }

    /* ---------- Tableau ---------- */
    .eq-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .eq-table { width: 100%; border-collapse: collapse; }
    .eq-table th,
    .eq-table td {
        padding: 12px 16px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid var(--ds-border, #e5e7eb);
    }
    .eq-table th {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ds-muted, #6b7280);
        white-space: nowrap;
    }
    .eq-table tbody tr:last-child td { border-bottom: 0; }
    .eq-table td { overflow-wrap: anywhere; }

    .eq-small { font-size: 12.5px; }
    .eq-note  { margin-top: 12px; font-size: 12.5px; }

    /* ---------- Actions ---------- */
    .eq-actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    .eq-actions form { margin: 0; }

    /* ---------- Tablette ---------- */
    @media (max-width: 1100px) {
        .eq-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .eq-table { min-width: 720px; }
    }

    /* ---------- Mobile : tableau -> cartes ---------- */
    @media (max-width: 768px) {
        .eq-stats { gap: 10px; margin-bottom: 16px; }

        .eq-table { min-width: 0; }
        .eq-table,
        .eq-table tbody,
        .eq-table tr,
        .eq-table td { display: block; width: 100%; }

        .eq-table thead { display: none; }

        .eq-table tr {
            padding: 14px 16px;
            border-bottom: 1px solid var(--ds-border, #e5e7eb);
        }
        .eq-table tr:last-child { border-bottom: 0; }

        .eq-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 6px 0;
            border: 0;
            text-align: right;
        }

        .eq-table td[data-label]::before {
            content: attr(data-label);
            flex-shrink: 0;
            font-weight: 600;
            font-size: 12.5px;
            color: var(--ds-muted, #6b7280);
            text-align: left;
        }

        .eq-value { min-width: 0; overflow-wrap: anywhere; }

        .eq-table td.eq-title {
            display: block;
            text-align: left;
            font-size: 15px;
            padding-bottom: 8px;
        }

        .eq-table td.eq-actions-cell {
            display: block;
            padding-top: 12px;
            margin-top: 6px;
            border-top: 1px dashed var(--ds-border, #e5e7eb);
        }
        .eq-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 8px;
            width: 100%;
        }
        .eq-actions form { display: contents; }
        .eq-actions .ds-btn {
            width: 100%;
            justify-content: center;
            text-align: center;
            min-height: 42px;
        }
    }

    /* ---------- Très petit écran ---------- */
    @media (max-width: 360px) {
        .eq-stats { grid-template-columns: minmax(0, 1fr); }
        .eq-actions { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="eq-stats">
    <x-stat label="Équipes" :value="$equipes->count()" />
    <x-stat label="Actives" :value="$equipes->where('etat_compte', 'actif')->count()" type="success" />
    <x-stat label="Désactivées" :value="$equipes->where('etat_compte', '!=', 'actif')->count()" type="neutral" />
    <x-stat label="Agents rattachés" :value="$agents->sum()" type="info" />
</div>

<x-card flush>
    @if($equipes->isEmpty())
        <x-empty title="Aucune équipe">Créez votre première équipe avec le bouton « Nouvelle équipe ».</x-empty>
    @else
        <div class="eq-table-wrap">
            <table class="eq-table">
                <thead>
                    <tr>
                        <th>Équipe</th>
                        <th>Contact</th>
                        <th>Agents</th>
                        <th>Interventions</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipes as $equipe)
                        @php
                            $actif = $equipe->etat_compte === 'actif';
                            $nbInterventions = $interventions[$equipe->id] ?? 0;
                        @endphp
                        <tr>
                            <td class="eq-title">
                                <strong>{{ $equipe->nom }}</strong>
                                @if($equipe->adresse)
                                    <div class="ds-muted eq-small">{{ $equipe->adresse }}</div>
                                @endif
                            </td>

                            <td data-label="Contact">
                                <div class="eq-value">
                                    {{ $equipe->email ?? '—' }}
                                    @if($equipe->telephone)
                                        <div class="ds-muted eq-small">{{ $equipe->telephone }}</div>
                                    @endif
                                </div>
                            </td>

                            <td data-label="Agents">{{ $agents[$equipe->id] ?? 0 }}</td>
                            <td data-label="Interventions">{{ $nbInterventions }}</td>

                            <td data-label="Statut">
                                <x-badge :type="$actif ? 'success' : 'neutral'">{{ $actif ? 'Active' : 'Désactivée' }}</x-badge>
                            </td>

                            <td class="eq-actions-cell">
                                <div class="eq-actions">
                                    <a class="ds-btn ds-btn-secondary ds-btn-sm"
                                       href="{{ route('services.equipes.edit', $equipe->id) }}">Modifier</a>

                                    <form method="POST" action="{{ route('services.equipes.statut', $equipe->id) }}"
                                          onsubmit="return confirm('{{ $actif ? 'Désactiver cette équipe ? Elle ne pourra plus se connecter.' : 'Réactiver cette équipe ?' }}')">
                                        @csrf
                                        <button class="ds-btn ds-btn-ghost ds-btn-sm" type="submit">
                                            {{ $actif ? 'Désactiver' : 'Réactiver' }}
                                        </button>
                                    </form>

                                    @if($nbInterventions === 0)
                                        <form method="POST" action="{{ route('services.equipes.destroy', $equipe->id) }}"
                                              onsubmit="return confirm('Supprimer définitivement cette équipe ? Ses agents seront détachés.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ds-btn ds-btn-ghost ds-btn-sm ds-text-danger" type="submit">Supprimer</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-card>

<p class="ds-muted eq-note">
    Une équipe qui a déjà des interventions ne peut pas être supprimée (son historique serait effacé) : désactivez-la.
</p>
@endsection

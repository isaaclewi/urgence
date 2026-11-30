@extends('layouts.portal')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Activité de ' . $service->nom)

@section('page-actions')
    <a class="ds-btn ds-btn-primary" href="{{ route('services.urgenceSignalee') }}">Voir les urgences</a>
@endsection

@section('content')
<style>
    /* =====================================================
       Base : empêche tout débordement horizontal
    ===================================================== */
    .db-stats,
    .db-layout,
    .db-aside { min-width: 0; }
    .db-layout > *,
    .db-aside > *,
    .db-stats > * { min-width: 0; }

    /* =====================================================
       Stats
    ===================================================== */
    .db-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    /* =====================================================
       Disposition principale
    ===================================================== */
    .db-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(240px, 320px);
        gap: 20px;
        align-items: start;
    }
    .db-aside {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* =====================================================
       Tableau
    ===================================================== */
    .db-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .db-table {
        width: 100%;
        border-collapse: collapse;
    }
    .db-table th,
    .db-table td {
        padding: 12px 16px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid var(--ds-border, #e5e7eb);
    }
    .db-table th {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ds-muted, #6b7280);
        white-space: nowrap;
    }
    .db-table tbody tr:last-child td { border-bottom: 0; }
    .db-table td { overflow-wrap: anywhere; }
    .db-table td.db-date { white-space: nowrap; }

    .db-small { font-size: 12.5px; }
    .db-value { min-width: 0; overflow-wrap: anywhere; }

    /* =====================================================
       Cartes latérales
    ===================================================== */
    .db-aside-text { overflow-wrap: anywhere; line-height: 1.5; }
    .db-aside-actions { margin-top: 12px; }
    .db-big-number {
        font: 700 28px/1 'Sora', 'Inter', sans-serif;
        margin-bottom: 4px;
    }

    /* =====================================================
       Petit laptop / grande tablette (≤ 1100px)
       Stats en 2 colonnes pour que les libellés respirent
    ===================================================== */
    @media (max-width: 1100px) {
        .db-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* =====================================================
       Tablette (≤ 992px)
       La colonne latérale passe sous le tableau
    ===================================================== */
    @media (max-width: 992px) {
        .db-layout { grid-template-columns: minmax(0, 1fr); }
        .db-aside {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }
    }

    /* =====================================================
       Mobile (≤ 768px) : tableau -> cartes
    ===================================================== */
    @media (max-width: 768px) {
        .db-stats { gap: 10px; margin-bottom: 16px; }
        .db-layout, .db-aside { gap: 16px; }

        .db-table,
        .db-table tbody,
        .db-table tr,
        .db-table td { display: block; width: 100%; }

        .db-table thead { display: none; }

        .db-table tr {
            padding: 14px 16px;
            border-bottom: 1px solid var(--ds-border, #e5e7eb);
        }
        .db-table tr:last-child { border-bottom: 0; }

        .db-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 6px 0;
            border: 0;
            text-align: right;
        }

        .db-table td[data-label]::before {
            content: attr(data-label);
            flex-shrink: 0;
            font-weight: 600;
            font-size: 12.5px;
            color: var(--ds-muted, #6b7280);
            text-align: left;
        }

        .db-table td.db-title {
            display: block;
            text-align: left;
            font-size: 15px;
            padding-bottom: 8px;
        }

        .db-table td.db-date { white-space: normal; }

        /* Boutons plus faciles à toucher */
        .db-aside .ds-btn,
        .db-layout .ds-btn-sm { min-height: 40px; }
    }

    /* =====================================================
       Petit mobile (≤ 560px)
       Cartes latérales empilées, bouton pleine largeur
    ===================================================== */
    @media (max-width: 560px) {
        .db-aside { grid-template-columns: minmax(0, 1fr); }
        .db-aside-actions .ds-btn {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
        .db-big-number { font-size: 26px; }
        .db-table tr { padding: 12px 14px; }
    }

    /* =====================================================
       Très petit écran (≤ 360px)
    ===================================================== */
    @media (max-width: 360px) {
        .db-stats { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="db-stats">
    <x-stat label="Urgences en attente" :value="$stats['en_attente']" type="warning" hint="À prendre en charge" />
    <x-stat label="En cours"             :value="$stats['en_cours']"   type="info"    hint="Prises en charge ou transmises" />
    <x-stat label="Terminées"            :value="$stats['terminees']"  type="success" />
    <x-stat label="Délai de réponse moyen" :value="$stats['delai_moyen']" hint="30 derniers jours" />
</div>

<div class="db-layout">
    <x-card flush title="Urgences récentes">
        <x-slot:actions>
            <a class="ds-btn ds-btn-secondary ds-btn-sm" href="{{ route('services.urgenceSignalee') }}">Tout voir</a>
        </x-slot:actions>

        @if($recentes->isEmpty())
            <x-empty title="Aucune urgence">Les nouvelles alertes apparaîtront ici.</x-empty>
        @else
            <div class="db-table-wrap">
                <table class="db-table">
                    <thead>
                        <tr>
                            <th>Alerte</th>
                            <th>Lieu</th>
                            <th>Statut</th>
                            <th>Reçue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentes as $a)
                            <tr>
                                <td class="db-title">
                                    <strong>{{ $a->titre ?: 'Alerte sans titre' }}</strong>
                                    @if($a->type_alerte)
                                        <div class="ds-muted db-small">{{ ucfirst($a->type_alerte) }}</div>
                                    @endif
                                </td>
                                <td data-label="Lieu"><span class="db-value">{{ $a->localisation ?: '—' }}</span></td>
                                <td data-label="Statut"><x-badge :status="$a->statut" /></td>
                                <td data-label="Reçue" class="db-date">{{ $a->created_at?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    <div class="db-aside">
        <x-card title="Votre service">
            <div class="db-aside-text">
                <div><strong>{{ $service->nom }}</strong></div>
                <div class="ds-muted">{{ $service->email }}</div>
                @if($service->telephone)<div class="ds-muted">{{ $service->telephone }}</div>@endif
                @if($service->adresse)<div class="ds-muted">{{ $service->adresse }}</div>@endif
            </div>
            <div class="db-aside-actions">
                <a class="ds-btn ds-btn-secondary ds-btn-sm" href="{{ route('services.profil') }}">Modifier le profil</a>
            </div>
        </x-card>

        <x-card title="Citoyens">
            <div class="db-big-number">{{ $stats['citoyens_actifs'] }}</div>
            <div class="ds-muted">comptes citoyens actifs</div>
        </x-card>
    </div>
</div>
@endsection

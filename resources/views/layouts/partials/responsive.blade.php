{{-- =====================================================================
     Responsive Android / mobile pour toutes les pages du portail.
     Inclus UNE seule fois dans layouts/portal.blade.php (dans le <head>,
     après design-system.css) :  @include('layouts.partials.responsive')
     Cible les classes ds-* et les <x-table> sans modifier chaque page.
===================================================================== --}}
<style>
    /* ---------- Base : jamais de débordement horizontal ---------- */
    .ds-main { min-width: 0; }
    .ds-main img, .ds-main video, .ds-main canvas { max-width: 100%; }
    .ds-main .ds-card, .ds-main .ds-stats > *, .ds-main .ds-grid > * { min-width: 0; }

    /* ---------- Fenêtres de détail (<dialog>) ---------- */
    dialog { max-width: min(560px, calc(100vw - 24px)); max-height: calc(100dvh - 24px); overflow: auto; }

    /* ---------- Défilement horizontal des tableaux (tablette) ---------- */
    .rs-scroll { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    @media (min-width: 769px) and (max-width: 992px) {
        .rs-table { min-width: 640px; }
    }

    /* ---------- Formulaires : boutons en bas de formulaire ---------- */
    .rs-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
    .rs-inline  { display: flex; flex-wrap: wrap; gap: .4rem; align-items: center; }
    .rs-row     { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .rs-dl      { margin: 0; display: grid; grid-template-columns: minmax(140px, 200px) 1fr; gap: 10px 16px; }
    .rs-dl dd   { margin: 0; white-space: pre-line; overflow-wrap: anywhere; }

    /* ==========================================================
       Tablette et mobile (≤ 768 px)
    ========================================================== */
    @media (max-width: 768px) {
        /* Stats : 2 colonnes */
        .ds-main .ds-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

        /* Grilles et formulaires : 1 colonne */
        .ds-main .ds-grid,
        .ds-main .ds-grid-2,
        .ds-main .ds-grid-aside,
        .ds-main .ds-form-grid { grid-template-columns: minmax(0, 1fr); }

        /* Filtres : un champ par ligne */
        .ds-main .ds-filters { flex-direction: column; align-items: stretch; gap: 8px; }
        .ds-main .ds-filters > * { width: 100%; flex: 1 1 100% !important; }

        /* Champs : 16 px évite le zoom automatique d'Android/Chrome */
        .ds-main .ds-input,
        .ds-main .ds-select,
        .ds-main .ds-textarea { font-size: 16px; min-height: 44px; width: 100%; }
        .ds-main .ds-textarea { min-height: 96px; }

        /* Boutons faciles à toucher */
        .ds-main .ds-btn { min-height: 44px; }
        .ds-main .ds-btn-sm { min-height: 40px; }

        /* Boutons de bas de formulaire : pleine largeur */
        .rs-actions > .ds-btn { flex: 1 1 100%; justify-content: center; text-align: center; }
        .rs-inline .ds-input { width: 100% !important; }

        /* Zone des graphiques */
        .ds-main .ds-chart { min-height: 240px; }

        /* Liste de définitions (bilan) : libellé au-dessus de la valeur */
        .rs-dl { grid-template-columns: minmax(0, 1fr); gap: 2px; }
        .rs-dl dt { margin-top: 8px; font-size: 12.5px; }

        /* ---------- Tableau -> cartes ---------- */
        .rs-table, .rs-table tbody, .rs-table tr, .rs-table td { display: block; width: 100%; }
        .rs-table { min-width: 0 !important; }
        .rs-table thead { display: none; }

        .rs-table tr {
            padding: 14px 16px;
            border-bottom: 1px solid var(--ds-border, #e5e7eb);
        }
        .rs-table tr:last-child { border-bottom: 0; }

        .rs-table td {
            padding: 5px 0 !important;
            border: 0 !important;
            text-align: left !important;
            white-space: normal !important;
            max-width: none !important;
            min-width: 0 !important;
            overflow-wrap: anywhere;
        }
        /* Libellé de la colonne au-dessus de la valeur */
        .rs-table td[data-label]::before {
            content: attr(data-label);
            display: block;
            margin-bottom: 1px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ds-muted, #6b7280);
        }
        /* Première cellule = titre de la carte, sans libellé */
        .rs-table td:first-child { font-size: 15px; padding-bottom: 8px !important; }
        .rs-table td:first-child::before { display: none; }

        /* Actions : grille de boutons */
        .rs-table td.rs-nolabel,
        .rs-table td.ds-row-actions {
            margin-top: 6px;
            padding-top: 12px !important;
            border-top: 1px dashed var(--ds-border, #e5e7eb) !important;
        }
        .rs-table .ds-row-actions {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 8px;
            width: 100%;
        }
        .rs-table .ds-row-actions form { display: contents; }
        .rs-table .ds-row-actions .ds-btn,
        .rs-table .ds-row-actions .ds-select {
            width: 100%; min-width: 0 !important;
            justify-content: center; text-align: center; min-height: 42px;
        }
    }

    /* ==========================================================
       Petit écran (≤ 560 px)
    ========================================================== */
    @media (max-width: 560px) {
        .ds-main .ds-page-actions { width: 100%; }
        .ds-main .ds-page-actions .ds-btn { flex: 1 1 100%; justify-content: center; text-align: center; }
        dialog { width: calc(100vw - 16px); }
    }

    @media (max-width: 360px) {
        .ds-main .ds-stats { grid-template-columns: minmax(0, 1fr); }
        .rs-table .ds-row-actions { grid-template-columns: minmax(0, 1fr); }
    }

    /* ==========================================================
       Stabilité Android : plus de tremblement ni de glissement latéral
    ========================================================== */
    html, body { max-width: 100%; overflow-x: clip; overscroll-behavior-x: none; }
    html { overscroll-behavior-y: contain; }
    .ds-shell { min-height: 100vh; min-height: 100dvh; max-width: 100%; }
    .ds-main-col { max-width: 100%; overflow-x: clip; }

    @media (max-width: 992px) {
        /* Tiroir : hauteur dynamique (barre d'adresse Chrome) et défilement isolé */
        .ds-sidebar {
            height: 100vh; height: 100dvh;
            overscroll-behavior: contain;
            touch-action: pan-y;
            will-change: transform;
            backface-visibility: hidden;
        }
        /* Barre du haut : stable pendant le défilement */
        .ds-topbar { transform: translateZ(0); -webkit-transform: translateZ(0); }
        /* Page figée quand le menu est ouvert (sans remonter en haut) */
        body.ds-locked { overflow: hidden; }
        /* Liens du menu : zone tactile, pas de surbrillance parasite */
        .ds-sidebar a, .ds-sidebar button { -webkit-tap-highlight-color: transparent; touch-action: manipulation; }
        .ds-nav-link { display: flex; align-items: center; }
    }
</style>

<script>
    /* Prépare tous les tableaux du portail pour l'affichage en cartes (mobile).
       Gère aussi les lignes ajoutées dynamiquement (ex. nouvelles urgences). */
    (function () {
        'use strict';
        var SKIP = /(^|\s)(eq|db)-table(\s|$)/;   // tableaux qui gèrent déjà leur responsive

        function enhance(table) {
            if (SKIP.test(table.className) || table.hasAttribute('data-rs-off')) return;

            var heads = Array.prototype.map.call(
                table.querySelectorAll('thead th'),
                function (th) { return th.textContent.replace(/\s+/g, ' ').trim(); }
            );

            table.classList.add('rs-table');

            Array.prototype.forEach.call(table.querySelectorAll('tbody > tr'), function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) {
                    if (td.tagName !== 'TD' || td.colSpan > 1 || td.hasAttribute('data-label') || td.classList.contains('rs-nolabel')) return;
                    if (heads[i]) td.setAttribute('data-label', heads[i]);
                    else td.classList.add('rs-nolabel');
                });
            });

            // Défilement horizontal en tablette si le parent ne défile pas déjà
            var p = table.parentElement;
            if (p && !p.classList.contains('rs-scroll')) {
                var ox = getComputedStyle(p).overflowX;
                if (ox !== 'auto' && ox !== 'scroll') {
                    var wrap = document.createElement('div');
                    wrap.className = 'rs-scroll';
                    p.insertBefore(wrap, table);
                    wrap.appendChild(table);
                }
            }
        }

        function run() {
            Array.prototype.forEach.call(document.querySelectorAll('.ds-main table'), enhance);
        }

        var queued = false;
        function schedule() {
            if (queued) return;
            queued = true;
            requestAnimationFrame(function () { queued = false; run(); });
        }

        document.addEventListener('DOMContentLoaded', function () {
            run();
            var main = document.querySelector('.ds-main');
            if (main && window.MutationObserver) {
                new MutationObserver(schedule).observe(main, { childList: true, subtree: true });
            }
        });
    })();
</script>

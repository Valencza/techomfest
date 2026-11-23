@extends('layouts.app')

@section('content')

    @if (Auth::user()->level == '1' || Auth::user()->level == '2')

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');

            :root {
                --p: #4f46e5;
                --p-light: #eef2ff;
                --p-mid: #6366f1;
                --p-dark: #3730a3;
                --success: #10b981;
                --warn: #f59e0b;
                --danger: #ef4444;
                --surface: #ffffff;
                --bg: #f4f6fb;
                --border: #e5e7eb;
                --text: #111827;
                --muted: #6b7280;
                --r-xl: 20px;
                --r-lg: 14px;
                --r-md: 10px;
                --r-sm: 6px;
                --sh-sm: 0 1px 4px rgba(0, 0, 0, .06);
                --sh-md: 0 4px 20px rgba(0, 0, 0, .08);
                --sh-lg: 0 8px 40px rgba(79, 70, 229, .12);
                --tr: all .2s cubic-bezier(.4, 0, .2, 1);
            }

            /* ─── RESET & BASE ─────────────────── */
            .db {
                font-family: 'Inter', sans-serif;
                background: var(--bg);
                padding: 28px 32px;
                color: var(--text);
            }

            /* ─── TOP BAR ─────────────────── */
            .db-topbar {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 16px;
                margin-bottom: 28px;
            }

            .db-greeting-label {
                font-size: 12px;
                font-weight: 600;
                letter-spacing: .08em;
                text-transform: uppercase;
                color: var(--p);
                margin-bottom: 4px;
            }

            .db-greeting-title {
                font-size: 28px;
                font-weight: 800;
                color: var(--text);
                letter-spacing: -.6px;
                line-height: 1.1;
                margin: 0;
            }

            .db-greeting-sub {
                font-size: 14px;
                color: var(--muted);
                margin-top: 4px;
            }

            .db-topbar-right {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .db-clock-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 99px;
                padding: 8px 16px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text);
                box-shadow: var(--sh-sm);
            }

            .db-clock-pill svg {
                color: var(--p);
            }

            /* ─── TAB NAV ─────────────────── */
            .db-nav {
                display: flex;
                align-items: center;
                gap: 4px;
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: var(--r-lg);
                padding: 5px;
                box-shadow: var(--sh-sm);
                flex-wrap: wrap;
            }

            .db-nav-tab {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 9px 20px;
                border-radius: var(--r-md);
                font-size: 13px;
                font-weight: 600;
                font-family: 'Inter', sans-serif;
                border: none;
                background: transparent;
                color: var(--muted);
                cursor: pointer;
                transition: var(--tr);
                white-space: nowrap;
                position: relative;
            }

            .db-nav-tab:hover {
                color: var(--text);
                background: #f9fafb;
            }

            .db-nav-tab.on {
                background: var(--p);
                color: #fff;
                box-shadow: 0 2px 10px rgba(79, 70, 229, .35);
            }

            .db-nav-tab .tab-icon {
                opacity: .7;
            }

            .db-nav-tab.on .tab-icon {
                opacity: 1;
            }

            /* ─── PANELS ─────────────────── */
            .db-panel {
                display: none;
                animation: fadeUp .22s ease;
            }

            .db-panel.on {
                display: block;
            }

            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(8px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* ─── STAT CARDS ─────────────────── */
            .stat-row {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                margin-bottom: 0;
            }

            .sc {
                height: auto;
            }

            .sc {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: var(--r-xl);
                padding: 18px 22px;
                box-shadow: var(--sh-sm);
                transition: var(--tr);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: relative;
                overflow: hidden;
            }

            .sc::before {
                content: '';
                position: absolute;
                bottom: -30px;
                right: -30px;
                width: 110px;
                height: 110px;
                border-radius: 50%;
                background: var(--c, var(--p-light));
                opacity: .35;
                pointer-events: none;
            }

            .sc::after {
                content: '';
                position: absolute;
                top: -15px;
                left: -15px;
                width: 60px;
                height: 60px;
                border-radius: 50%;
                background: var(--c, var(--p-light));
                opacity: .2;
                pointer-events: none;
            }

            .sc:hover {
                box-shadow: var(--sh-md);
                transform: translateY(-3px);
            }

            .sc-top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                margin-bottom: 12px;
            }

            .sc-icon {
                width: 38px;
                height: 38px;
                flex-shrink: 0;
                border-radius: 10px;
                background: var(--c, var(--p-light));
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                color: var(--ci, var(--p));
                box-shadow: 0 3px 8px rgba(0, 0, 0, .07);
            }

            .sc-trend {
                font-size: 10px;
                font-weight: 700;
                padding: 3px 9px;
                border-radius: 99px;
                background: var(--c, var(--p-light));
                color: var(--ci, var(--p));
                white-space: nowrap;
            }

            .sc-body {}

            .sc-label {
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .09em;
                color: var(--muted);
                margin-bottom: 5px;
            }

            .sc-value {
                font-size: 28px;
                font-weight: 900;
                color: var(--text);
                line-height: 1;
                letter-spacing: -.8px;
            }

            .sc-sub {
                font-size: 11px;
                color: var(--muted);
                margin-top: 4px;
                font-weight: 500;
            }

            /* ─── FILTER STRIP ─────────────────── */
            .filter-strip {
                background: var(--surface);
                border: 1.5px solid var(--p);
                border-radius: var(--r-lg);
                padding: 16px 20px;
                box-shadow: 0 0 0 4px rgba(79, 70, 229, .06);
                margin-bottom: 20px;
            }

            .filter-strip-kelas {
                border-color: var(--success);
                box-shadow: 0 0 0 4px rgba(16, 185, 129, .06);
            }

            .fs-label {
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .08em;
                color: var(--muted);
                margin-bottom: 10px;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .fs-label svg {
                color: var(--p);
            }

            .fs-row {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .chip {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 5px 14px;
                border-radius: 99px;
                border: 1.5px solid var(--border);
                background: #fff;
                color: var(--muted);
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                font-family: 'Inter', sans-serif;
                transition: var(--tr);
                white-space: nowrap;
            }

            .chip:hover {
                border-color: var(--p);
                color: var(--p);
                background: var(--p-light);
            }

            .chip.on {
                background: var(--p);
                color: #fff;
                border-color: var(--p);
            }

            .chip-kelas:hover {
                border-color: var(--success);
                color: var(--success);
                background: #d1fae5;
            }

            .chip-kelas.on {
                background: var(--success);
                color: #fff;
                border-color: var(--success);
            }

            .active-badge {
                margin-left: auto;
                display: none;
                align-items: center;
                gap: 6px;
                background: var(--p-light);
                color: var(--p);
                font-size: 11px;
                font-weight: 700;
                padding: 4px 12px;
                border-radius: 99px;
                border: 1.5px solid var(--p);
            }

            .active-badge-kelas {
                background: #d1fae5;
                color: #065f46;
                border-color: #6ee7b7;
            }

            .active-badge button {
                background: none;
                border: none;
                cursor: pointer;
                font-size: 14px;
                color: inherit;
                line-height: 1;
                padding: 0 0 0 4px;
            }

            /* ─── SECTION HEADER ─────────────────── */
            .sec-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 16px;
            }

            .sec-title {
                font-size: 15px;
                font-weight: 700;
                color: var(--text);
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .sec-title svg {
                color: var(--p);
            }

            .sec-badge {
                font-size: 11px;
                font-weight: 700;
                padding: 3px 10px;
                background: var(--p-light);
                color: var(--p);
                border-radius: 99px;
            }

            /* ─── GRID LAYOUTS ─────────────────── */
            .g2 {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 24px;
            }

            .g3 {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 20px;
                margin-bottom: 24px;
            }

            @media(max-width:1100px) {

                .g2,
                .g3 {
                    grid-template-columns: 1fr;
                }
            }

            /* ─── CARD COMPONENT ─────────────────── */
            .card2 {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: var(--r-xl);
                overflow: hidden;
                box-shadow: var(--sh-sm);
            }

            .card2-head {
                padding: 14px 20px;
                border-bottom: 1px solid var(--border);
                background: #fafafa;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 8px;
            }

            .card2-title {
                font-size: 13px;
                font-weight: 700;
                color: var(--text);
                display: flex;
                align-items: center;
                gap: 7px;
            }

            .card2-title svg {
                color: var(--p);
                flex-shrink: 0;
            }

            .card2-body {
                padding: 20px;
            }

            .card2-body-flush {
                padding: 0;
            }

            /* ─── DATA TABLE ─────────────────── */
            .dt {
                width: 100%;
                border-collapse: collapse;
                font-size: 13px;
            }

            .dt thead th {
                padding: 7px 15px;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .07em;
                color: var(--muted);
                background: #f9fafb;
                border-bottom: 1px solid var(--border);
                white-space: nowrap;
                text-align: left;
            }

            .dt tbody td {
                padding: 5px 15px;
                border-bottom: 1px solid #f3f4f6;
                color: var(--text);
                vertical-align: middle;
            }

            .dt tbody tr:last-child td {
                border-bottom: none;
            }

            .dt tbody tr:hover td {
                background: #fafeff;
            }

            .dt-num {
                font-size: 11px;
                font-weight: 700;
                color: var(--muted);
            }

            .dt-name {
                font-weight: 600;
            }

            .dt-sub {
                font-size: 11px;
                color: var(--muted);
                font-weight: 400;
            }

            .rank-medal {
                font-size: 16px;
            }

            /* ─── PILL BADGE ─────────────────── */
            .pill {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 3px 10px;
                border-radius: 99px;
                font-size: 11px;
                font-weight: 700;
            }

            .pill-p {
                background: var(--p-light);
                color: var(--p);
            }

            .pill-g {
                background: #d1fae5;
                color: #065f46;
            }

            .pill-a {
                background: #fef3c7;
                color: #92400e;
            }

            .pill-r {
                background: #fee2e2;
                color: #b91c1c;
            }

            .pill-b {
                background: #dbeafe;
                color: #1e3a8a;
            }

            /* ─── SEARCH INPUT ─────────────────── */
            .db-search {
                border: 1.5px solid var(--border);
                border-radius: var(--r-sm);
                padding: 7px 12px;
                font-size: 13px;
                font-family: 'Inter', sans-serif;
                color: var(--text);
                background: var(--bg);
                outline: none;
                transition: var(--tr);
                min-width: 200px;
            }

            .db-search:focus {
                border-color: var(--p);
                background: #fff;
                box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
            }

            /* ─── MINI BAR (distribusi) ─────────────────── */
            .mbar-row {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .mbar-item {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .mbar-top {
                display: flex;
                justify-content: space-between;
                font-size: 12px;
            }

            .mbar-top span:first-child {
                font-weight: 600;
                color: var(--text);
            }

            .mbar-top span:last-child {
                color: var(--muted);
            }

            .mbar-track {
                width: 100%;
                height: 8px;
                background: var(--border);
                border-radius: 99px;
                overflow: hidden;
            }

            .mbar-fill {
                height: 100%;
                border-radius: 99px;
            }

            /* ─── KMEANS CONTROLS ─────────────────── */
            .k-btns {
                display: flex;
                gap: 4px;
                flex-wrap: wrap;
            }

            .k-btn {
                padding: 5px 14px;
                font-size: 12px;
                font-weight: 700;
                border-radius: var(--r-sm);
                border: 1.5px solid var(--border);
                cursor: pointer;
                font-family: 'Inter', sans-serif;
                background: #fff;
                color: var(--muted);
                transition: var(--tr);
            }

            .k-btn.on {
                background: var(--p);
                color: #fff;
                border-color: var(--p);
                box-shadow: 0 2px 8px rgba(79, 70, 229, .25);
            }

            .k-select {
                border: 1.5px solid var(--border);
                border-radius: var(--r-sm);
                padding: 5px 10px;
                font-size: 12px;
                font-family: 'Inter', sans-serif;
                color: var(--text);
                background: #fff;
                outline: none;
                cursor: pointer;
            }

            .k-select:focus {
                border-color: var(--p);
            }

            .k-metric {
                background: var(--bg);
                border: 1px solid var(--border);
                border-radius: var(--r-md);
                padding: 10px 14px;
                flex: 1;
                min-width: 80px;
            }

            .k-metric-label {
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .06em;
                color: var(--muted);
            }

            .k-metric-val {
                font-size: 18px;
                font-weight: 800;
                color: var(--text);
                margin-top: 2px;
            }

            /* ─── REG TAB BTNS ─────────────────── */
            .reg-tabs {
                display: flex;
                gap: 4px;
            }

            .reg-tab {
                padding: 5px 14px;
                font-size: 12px;
                font-weight: 700;
                border-radius: var(--r-sm);
                border: 1.5px solid var(--border);
                cursor: pointer;
                font-family: 'Inter', sans-serif;
                background: #fff;
                color: var(--muted);
                transition: var(--tr);
            }

            .reg-tab.on {
                background: var(--p);
                color: #fff;
                border-color: var(--p);
            }

            .reg-metric {
                background: var(--bg);
                border: 1px solid var(--border);
                border-radius: var(--r-md);
                padding: 10px 14px;
            }

            .reg-metric-label {
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .06em;
                color: var(--muted);
            }

            .reg-metric-val {
                font-size: 18px;
                font-weight: 800;
                color: var(--text);
                margin-top: 2px;
            }

            .reg-metric-val.green {
                color: var(--success);
            }

            .reg-metric-val.mono {
                font-size: 12px;
                font-family: monospace;
                line-height: 1.5;
            }

            /* ─── RULE CHIPS ─────────────────── */
            .rule-chip {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-radius: 10px;
                padding: 8px 12px;
                gap: 8px;
            }

            .rule-chip-label {
                font-size: 12px;
                font-weight: 800;
            }

            .rule-chip-rule {
                font-size: 11px;
                opacity: .8;
                flex: 1;
                text-align: center;
            }

            .rule-chip-count {
                font-size: 12px;
                font-weight: 800;
            }

            /* ─── SIM SLIDER ─────────────────── */
            .sim-card {
                border-top: 1px solid var(--border);
                padding-top: 16px;
                margin-top: 16px;
            }

            .sim-row {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 8px;
            }

            .sim-label {
                font-size: 11px;
                font-weight: 700;
                color: var(--muted);
                white-space: nowrap;
                min-width: 80px;
            }

            .sim-slider {
                flex: 1;
                accent-color: var(--p);
            }

            .sim-display {
                font-size: 13px;
                font-weight: 800;
                min-width: 40px;
                text-align: right;
            }

            .sim-result {
                background: var(--bg);
                border: 1px solid var(--border);
                border-radius: var(--r-md);
                padding: 12px 16px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 8px;
            }

            .sim-result-lhs {
                font-size: 11px;
                color: var(--muted);
            }

            .sim-result-lhs span {
                display: block;
                font-size: 10px;
                font-family: monospace;
                margin-top: 3px;
            }

            .sim-result-val {
                font-size: 26px;
                font-weight: 900;
                color: var(--p);
                line-height: 1;
            }

            .sim-result-pct {
                font-size: 11px;
                color: var(--muted);
                margin-top: 2px;
                text-align: right;
            }

            .sim-interp {
                margin-top: 8px;
                text-align: center;
                font-size: 12px;
                font-weight: 700;
                padding: 6px;
                border-radius: var(--r-sm);
                transition: var(--tr);
            }

            /* ─── SANKEY LEGEND ─────────────────── */
            .snk-legend-dot {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                flex-shrink: 0;
                display: inline-block;
            }

            .snk-legend-row {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 12px;
                font-weight: 600;
                color: var(--text);
            }

            .snk-tab {
                padding: 6px 14px;
                font-size: 12px;
                font-weight: 700;
                border-radius: var(--r-sm);
                border: 1.5px solid var(--border);
                cursor: pointer;
                font-family: 'Inter', sans-serif;
                background: #fff;
                color: var(--muted);
                transition: var(--tr);
                white-space: nowrap;
            }

            .snk-tab.on {
                background: var(--p);
                color: #fff;
                border-color: var(--p);
            }

            .snk-tabs {
                display: flex;
                gap: 6px;
                flex-wrap: wrap;
                margin-bottom: 16px;
            }

            /* ─── VIZ BADGE ─────────────────── */
            .viz-badge {
                font-size: 11px;
                font-weight: 700;
                padding: 3px 10px;
                border-radius: 99px;
                background: #fef3c7;
                color: #92400e;
                border: 1px solid #fde68a;
                white-space: nowrap;
                display: none;
            }

            /* ─── LOADING / ERROR ─────────────────── */
            .kmeans-loading {
                text-align: center;
                padding: 32px;
                color: var(--muted);
                font-size: 13px;
                display: none;
            }

            .kmeans-error {
                display: none;
                text-align: center;
                padding: 20px;
                border-radius: var(--r-md);
                background: #fef2f2;
                border: 1px solid #fecaca;
                margin-bottom: 8px;
                font-size: 13px;
                color: #b91c1c;
                font-weight: 600;
            }

            .kmeans-wrap {
                display: none;
            }

            /* ─── SCROLLABLE TABLE WRAP ─────────────────── */
            .tbl-wrap {
                overflow-x: auto;
            }

            .tbl-wrap-tall {
                overflow-x: auto;
                max-height: 360px;
                overflow-y: auto;
            }

            /* ─── MODAL ─────────────────── */
            .snk-modal {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 10000;
                background: rgba(15, 23, 42, .55);
                backdrop-filter: blur(3px);
                align-items: center;
                justify-content: center;
            }

            .snk-modal-inner {
                background: #fff;
                border-radius: 16px;
                width: min(680px, 94vw);
                max-height: 80vh;
                display: flex;
                flex-direction: column;
                box-shadow: 0 24px 64px rgba(0, 0, 0, .22);
                overflow: hidden;
            }

            .snk-modal-head {
                padding: 16px 20px;
                border-bottom: 1px solid var(--border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            }

            .snk-modal-title {
                font-size: 14px;
                font-weight: 800;
                color: var(--text);
                margin: 0;
            }

            .snk-modal-sub {
                font-size: 12px;
                color: var(--muted);
            }

            .snk-modal-close {
                background: none;
                border: none;
                cursor: pointer;
                font-size: 18px;
                color: var(--muted);
                line-height: 1;
                padding: 4px 8px;
                border-radius: 6px;
            }

            .snk-modal-close:hover {
                background: var(--border);
            }

            .snk-modal-body {
                overflow-y: auto;
                padding: 16px 20px;
                flex: 1;
            }

            /* ─── NAV + FILTER ROW ─────────────────── */
            .db-nav-row {
                display: flex;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 28px;
                flex-wrap: wrap;
            }

            .db-nav {
                margin-bottom: 0;
                flex-shrink: 0;
                display: flex;
                align-items: center;
            }

            /* ─── FILTER CARD (dropdown) ─────────────────── */
            .db-filter-card {
                flex: 1;
                min-width: 260px;
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: var(--r-lg);
                padding: 0 16px;
                box-shadow: var(--sh-sm);
                display: flex;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
            }

            .db-filter-group {
                display: flex;
                align-items: center;
                gap: 8px;
                flex: 1;
                min-width: 160px;
                padding: 10px 0;
            }

            .db-filter-label {
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .07em;
                color: var(--muted);
                white-space: nowrap;
                display: flex;
                align-items: center;
                gap: 5px;
                flex-shrink: 0;
            }

            .db-filter-select {
                flex: 1;
                border: 1.5px solid var(--border);
                border-radius: var(--r-md);
                padding: 7px 10px;
                font-size: 13px;
                font-family: 'Inter', sans-serif;
                font-weight: 500;
                color: var(--text);
                background: var(--bg);
                outline: none;
                cursor: pointer;
                transition: var(--tr);
                min-width: 0;
            }

            .db-filter-select:focus {
                border-color: var(--p);
                background: #fff;
                box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
            }

            .db-filter-select.has-val {
                border-color: var(--p);
                background: var(--p-light);
                color: var(--p);
                font-weight: 600;
            }

            .db-filter-select.has-val-green {
                border-color: var(--success);
                background: #d1fae5;
                color: #065f46;
                font-weight: 600;
            }

            .db-filter-divider {
                width: 1px;
                height: 28px;
                background: var(--border);
                flex-shrink: 0;
            }

            .db-filter-clear {
                background: none;
                border: none;
                cursor: pointer;
                font-size: 18px;
                color: var(--muted);
                line-height: 1;
                padding: 0 2px;
                transition: var(--tr);
                display: none;
            }

            .db-filter-clear:hover {
                color: var(--danger);
            }

            .db-filter-clear.show {
                display: block;
            }

            /* ─── RESPONSIVE ─────────────────── */
            @media(max-width:900px) {
                .db-nav-row {
                    flex-direction: column;
                }

                .db-filter-card {
                    min-width: 100%;
                }
            }

            @media(max-width:768px) {
                .db {
                    padding: 16px;
                }

                .stat-row {
                    grid-template-columns: 1fr 1fr;
                }

                .db-nav-tab {
                    padding: 8px 14px;
                    font-size: 12px;
                }
            }
        </style>

        <div class="db">

            {{-- ══ TOP BAR ══ --}}
            <div class="db-topbar">
                <div>
                    <div class="db-greeting-label">{{ __('Dashboard Analitik') }}</div>
                    <h1 class="db-greeting-title">{{ __('Selamat datang kembali') }}, {{ Auth::user()->nama }} 👋</h1>
                    <p class="db-greeting-sub">{{ __('Berikut ringkasan aktivitas dan performa peserta.') }}</p>
                </div>
                <div class="db-topbar-right">
                    <div class="db-clock-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span id="cal-date">—</span>
                    </div>
                </div>
            </div>

            {{-- ══ TAB NAV + FILTER ROW ══ --}}
            <div class="db-nav-row">

                {{-- Tab Nav --}}
                <nav class="db-nav">
                    <button class="db-nav-tab on" data-tab="overview">
                        <svg class="tab-icon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                        </svg>
                        {{ __('Overview') }}
                    </button>
                    <button class="db-nav-tab" data-tab="performa">
                        <svg class="tab-icon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                        </svg>
                        {{ __('Performa') }}
                    </button>
                    <button class="db-nav-tab" data-tab="analitik">
                        <svg class="tab-icon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <line x1="18" y1="20" x2="18" y2="10" />
                            <line x1="12" y1="20" x2="12" y2="4" />
                            <line x1="6" y1="20" x2="6" y2="14" />
                        </svg>
                        {{ __('Analitik') }}
                    </button>
                    <button class="db-nav-tab" data-tab="alur">
                        <svg class="tab-icon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <circle cx="6" cy="12" r="2" />
                            <circle cx="18" cy="6" r="2" />
                            <circle cx="18" cy="18" r="2" />
                            <path d="M8 12h6m0 0-2-2m2 2-2 2M16 7.5l-6 3M16 16.5l-6-3" />
                        </svg>
                        {{ __('Alur Aktivitas') }}
                    </button>
                </nav>

                {{-- Filter Card: Material + Kelas --}}
                <div class="db-filter-card">
                    {{-- Filter Material --}}
                    <div class="db-filter-group">
                        <label class="db-filter-label" for="select-material">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                            </svg>
                            {{ __('material') }}
                        </label>
                        <select id="select-material" class="db-filter-select" onchange="onMaterialSelectChange(this)">
                            <option value="">{{ __('Semua Material') }}</option>
                        </select>
                        <button class="db-filter-clear" id="mat-clear-btn" onclick="clearMaterialFilter()"
                            title="Reset filter">×</button>
                    </div>

                    <div class="db-filter-divider"></div>

                    {{-- Filter Kelas --}}
                    <div class="db-filter-group">
                        <label class="db-filter-label" for="select-kelas">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                stroke="var(--success)" stroke-width="2.5" stroke-linecap="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                            </svg>
                            {{ __('kelas') }}
                        </label>
                        <select id="select-kelas" class="db-filter-select" onchange="onKelasSelectChange(this)" disabled>
                            <option value="">{{ __('Pilih Materi Dahulu') }}</option>
                        </select>
                        <button class="db-filter-clear" id="kelas-clear-btn" onclick="clearKelasFilter()"
                            title="Reset filter">×</button>
                    </div>
                </div>

            </div>{{-- /db-nav-row --}}

            {{-- ══════════════════════════════════════
             PANEL: OVERVIEW
        ══════════════════════════════════════ --}}
            <div class="db-panel on" id="panel-overview">

                {{-- Stat Cards --}}
                {{-- 6 Stat Cards: 3 kolom x 2 baris, memenuhi layar --}}
                <div class="stat-row">

                    {{-- 1. Total Siswa --}}
                    <div class="sc" style="--c:#ede9fe;--ci:#7c3aed;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-users"></i></div>
                            <span class="sc-trend">{{ __('Terdaftar') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('Total Siswa') }}</div>
                            <div class="sc-value">{{ $totalSiswa }}</div>
                            <div class="sc-sub">{{ __('Seluruh peserta yang terdaftar') }}</div>
                        </div>
                    </div>

                    {{-- 2. Total Log --}}
                    <div class="sc" style="--c:#dbeafe;--ci:#1d4ed8;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-list-alt"></i></div>
                            <span class="sc-trend">{{ __('Aktivitas') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('Total Log') }}</div>
                            <div class="sc-value">{{ number_format($logSummary['total_log'] ?? 0) }}</div>
                            <div class="sc-sub">{{ __('Total interaksi tercatat') }}</div>
                        </div>
                    </div>

                    {{-- 3. Rata-rata Waktu --}}
                    <div class="sc" style="--c:#fef3c7;--ci:#b45309;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-stopwatch"></i></div>
                            <span class="sc-trend">{{ __('Per sesi') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('Rata-rata Waktu') }}</div>
                            <div class="sc-value">
                                {{ isset($logSummary['rata_rata_waktu_detik']) ? number_format($logSummary['rata_rata_waktu_detik'], 1) : '—' }}<span
                                    style="font-size:20px;font-weight:600;letter-spacing:0;">s</span></div>
                            <div class="sc-sub">{{ __('Detik per interaksi rata-rata') }}</div>
                        </div>
                    </div>

                    {{-- 4. User Aktif --}}
                    <div class="sc" style="--c:#d1fae5;--ci:#059669;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-user-check"></i></div>
                            <span class="sc-trend">{{ __('Punya log') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('User Aktif') }}</div>
                            <div class="sc-value">{{ number_format($totalStepSummary['total_user_aktif'] ?? 0) }}</div>
                            <div class="sc-sub">{{ __('Dari') }} {{ $totalSiswa }} {{ __('total siswa') }}</div>
                        </div>
                    </div>

                    {{-- 5. Step Terbanyak --}}
                    <div class="sc" style="--c:#ede9fe;--ci:#7c3aed;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-trophy"></i></div>
                            <span class="sc-trend">{{ __('Tertinggi') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('Step Terbanyak') }}</div>
                            <div class="sc-value">{{ number_format($totalStepSummary['step_terbanyak'] ?? 0) }}</div>
                            <div class="sc-sub">{{ __('Step oleh peserta terproduktif') }}</div>
                        </div>
                    </div>

                    {{-- 6. Step Tersedikit --}}
                    <div class="sc" style="--c:#fce7f3;--ci:#be185d;">
                        <div class="sc-top">
                            <div class="sc-icon"><i class="fas fa-seedling"></i></div>
                            <span class="sc-trend">{{ __('Terendah') }}</span>
                        </div>
                        <div class="sc-body">
                            <div class="sc-label">{{ __('Step Tersedikit') }}</div>
                            <div class="sc-value">{{ number_format($totalStepSummary['step_tersedikit'] ?? 0) }}</div>
                            <div class="sc-sub">{{ __('Step minimum peserta aktif') }}</div>
                        </div>
                    </div>

                </div>
            </div>{{-- /panel-overview --}}

            {{-- ══════════════════════════════════════
             PANEL: PERFORMA
        ══════════════════════════════════════ --}}
            <div class="db-panel" id="panel-performa">
                @if (!empty($totalStepSummary) || !empty($totalStepTopAktif))
                    <div class="g2">

                        {{-- Top 10 --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M8.21 13.89 7 23l5-3 5 3-1.21-9.12" />
                                        <path d="M15 7a3 3 0 1 0-6 0" />
                                        <path d="M15 7H9" />
                                        <circle cx="12" cy="7" r="3" />
                                    </svg>
                                    {{ __('Top 10 Peserta Aktif') }}
                                </div>
                                <span id="top-mat-badge" class="viz-badge"></span>
                            </div>
                            <div class="card2-body-flush">
                                <div class="tbl-wrap">
                                    <table class="dt">
                                        <thead>
                                            <tr>
                                                <th width="40">#</th>
                                                <th>{{ __('nama') }}</th>
                                                <th>{{ __('kelas') }}</th>
                                                <th style="text-align:right">{{ __('Step') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody id="topAktifBody">
                                            @forelse ($totalStepTopAktif as $rank => $row)
                                                <tr>
                                                    <td>
                                                        @if ($rank === 0)
                                                            <span class="rank-medal">🥇</span>
                                                        @elseif($rank === 1)
                                                            <span class="rank-medal">🥈</span>
                                                        @elseif($rank === 2)
                                                            <span class="rank-medal">🥉</span>
                                                        @else<span class="dt-num">{{ $rank + 1 }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dt-name">{{ $row['nama'] }}</div>
                                                        <div class="dt-sub">{{ $row['email'] }}</div>
                                                    </td>
                                                    <td><span class="pill pill-b">{{ $row['level'] ?? '-' }}</span></td>
                                                    <td style="text-align:right">
                                                        @php
                                                            $maxStep = $totalStepSummary['step_terbanyak'] ?? 1;
                                                            $pct =
                                                                $maxStep > 0
                                                                    ? round(($row['total_step'] / $maxStep) * 100)
                                                                    : 0;
                                                        @endphp
                                                        <div
                                                            style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                                            <div
                                                                style="width:56px;height:5px;background:var(--border);border-radius:99px;overflow:hidden;">
                                                                <div
                                                                    style="width:{{ $pct }}%;height:100%;background:var(--p);border-radius:99px;">
                                                                </div>
                                                            </div>
                                                            <span
                                                                style="font-weight:700;color:var(--p);min-width:42px;text-align:right;font-size:13px;">{{ number_format($row['total_step']) }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4"
                                                        style="text-align:center;padding:32px;color:var(--muted);">
                                                        {{ __('Belum ada data') }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Distribusi Step --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="18" y1="20" x2="18" y2="10" />
                                        <line x1="12" y1="20" x2="12" y2="4" />
                                        <line x1="6" y1="20" x2="6" y2="14" />
                                    </svg>
                                    {{ __('Distribusi Step') }}
                                </div>
                                <span id="dis-mat-badge" class="viz-badge"></span>
                            </div>
                            <div class="card2-body">
                                @php $barColors=['#c7d2fe','#a5b4fc','#818cf8','#6366f1','#4f46e5','#3730a3']; @endphp
                                <div class="mbar-row" id="distribusiBarWrap">
                                    @forelse ($totalStepDistribusi as $idx => $dist)
                                        @php $barPct=round(($dist['jumlah_user']/(collect($totalStepDistribusi)->max('jumlah_user')?:1))*100); @endphp
                                        <div class="mbar-item">
                                            <div class="mbar-top">
                                                <span>{{ $dist['rentang'] }} {{ __('Step') }}</span>
                                                <span>{{ $dist['jumlah_user'] }} {{ __('user') }}</span>
                                            </div>
                                            <div class="mbar-track">
                                                <div class="mbar-fill"
                                                    style="width:{{ $barPct }}%;background:{{ $barColors[$idx % count($barColors)] }};">
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p style="text-align:center;color:var(--muted);font-size:13px;">
                                            {{ __('Belum ada data distribusi.') }}</p>
                                    @endforelse
                                </div>
                                @if (!empty($totalStepDistribusi))
                                    <div style="position:relative;height:200px;margin-top:24px;">
                                        <canvas id="stepDistChart"></canvas>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Performa --}}
                    @if (!empty($totalStepPerUser))
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <path d="M3 9h18M9 21V9" />
                                    </svg>
                                    {{ __('Performa Peserta') }}
                                </div>
                                <span id="per-mat-badge" class="viz-badge"></span>
                                <input id="stepSearchInput" class="db-search" type="text"
                                    placeholder="{{ __('Cari Nama / Email') }}" oninput="filterStepTable(this.value)">
                            </div>
                            <div class="tbl-wrap-tall">
                                <table class="dt" id="stepTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>{{ __('nama') }}</th>
                                            <th>Email</th>
                                            <th>{{ __('kelas') }}</th>
                                            <th>{{ __('Total Step') }}</th>
                                            <th>{{ __('Total Waktu') }}</th>
                                            <th>{{ __('Avg Waktu') }}</th>
                                            <th>{{ __('Pertama Aktif') }}</th>
                                            <th>{{ __('Terakhir Aktif') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="stepTableBody">
                                        @foreach ($totalStepPerUser as $i => $row)
                                            <tr>
                                                <td class="dt-num">{{ $i + 1 }}</td>
                                                <td class="dt-name">{{ $row['nama'] }}</td>
                                                <td style="color:var(--muted);font-size:12px;">{{ $row['email'] }}</td>
                                                <td>{{ $row['level'] ?? '-' }}</td>
                                                <td><span
                                                        class="pill pill-p">{{ number_format($row['total_step']) }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $detik = $row['total_waktu_detik'] ?? 0;
                                                        $jam = floor($detik / 3600);
                                                        $menit = floor(($detik % 3600) / 60);
                                                        $sisa = $detik % 60;
                                                        $w = '';
                                                        if ($jam > 0) {
                                                            $w .= $jam . 'j ';
                                                        }
                                                        if ($menit > 0) {
                                                            $w .= $menit . 'm ';
                                                        }
                                                        $w .= $sisa . 's';
                                                    @endphp
                                                    {{ $w }}
                                                </td>
                                                <td>{{ number_format($row['rata_rata_waktu_detik'] ?? 0, 1) }}s</td>
                                                <td style="color:var(--muted);font-size:12px;">
                                                    {{ $row['pertama_aktif'] ? \Carbon\Carbon::parse($row['pertama_aktif'])->format('d M Y') : '-' }}
                                                </td>
                                                <td style="color:var(--muted);font-size:12px;">
                                                    {{ $row['terakhir_aktif'] ? \Carbon\Carbon::parse($row['terakhir_aktif'])->format('d M Y') : '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endif
            </div>{{-- /panel-performa --}}

            {{-- ══════════════════════════════════════
             PANEL: ANALITIK
        ══════════════════════════════════════ --}}
            <div class="db-panel" id="panel-analitik">
                @if (!empty($vizKategoriPeserta) || !empty($vizNilaiPerKelas) || !empty($vizRegresiData))

                    {{-- Row 1: Pie + Bar --}}
                    <div class="g2">

                        {{-- Pie --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83" />
                                        <path d="M22 12A10 10 0 0 0 12 2v10z" />
                                    </svg>
                                    {{ __('Kategori Peserta') }}
                                </div>
                                <span id="pie-mat-badge" class="viz-badge"></span>
                            </div>
                            <div class="card2-body">
                                <div id="kat-legend" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;">
                                </div>
                                <div style="position:relative;width:100%;height:220px;">
                                    <canvas id="vizPieKategori"></canvas>
                                </div>
                                @php
                                    $ruleChips = [
                                        [
                                            'label' => 'Ideal',
                                            'rule' => '≤ 4 step & avg waktu ≤ 58s',
                                            'bg' => '#10b981',
                                            'color' => '#fff',
                                        ],
                                        [
                                            'label' => 'Normal',
                                            'rule' => '≤ 5 step & avg waktu ≤ 81s',
                                            'bg' => '#d1fae5',
                                            'color' => '#065f46',
                                        ],
                                        [
                                            'label' => 'Gaming',
                                            'rule' => '≤ 5 step & avg waktu ≤ 80s',
                                            'bg' => '#fef3c7',
                                            'color' => '#92400e',
                                        ],
                                        [
                                            'label' => 'Struggling',
                                            'rule' => '≤ 4 step & avg waktu ≤ 90s',
                                            'bg' => '#fee2e2',
                                            'color' => '#b91c1c',
                                        ],
                                    ];
                                @endphp
                                <div style="display:flex;flex-direction:column;gap:6px;margin-top:14px;">
                                    @foreach ($ruleChips as $chip)
                                        <div class="rule-chip"
                                            style="background:{{ $chip['bg'] }};color:{{ $chip['color'] }};">
                                            <span class="rule-chip-label">{{ $chip['label'] }}</span>
                                            <span class="rule-chip-rule">{{ $chip['rule'] }}</span>
                                            <span class="rule-chip-count"
                                                id="pie-chip-{{ strtolower($chip['label']) }}">{{ $vizKategoriPeserta[$chip['label']]['jumlah'] ?? 0 }}
                                                {{ __('peserta') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Bar Nilai --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="18" y1="20" x2="18" y2="10" />
                                        <line x1="12" y1="20" x2="12" y2="4" />
                                        <line x1="6" y1="20" x2="6" y2="14" />
                                    </svg>
                                    {{ __('Rata-rata Nilai per Kelas') }}
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="display:flex;gap:8px;font-size:11px;font-weight:700;">
                                        <span style="display:flex;align-items:center;gap:4px;"><span
                                                style="width:10px;height:10px;border-radius:2px;background:#10b981;display:inline-block;"></span>Pre</span>
                                        <span style="display:flex;align-items:center;gap:4px;"><span
                                                style="width:10px;height:10px;border-radius:2px;background:#378add;display:inline-block;"></span>Post</span>
                                    </div>
                                    <span id="bar-mat-badge" class="viz-badge"></span>
                                </div>
                            </div>
                            <div class="card2-body">
                                @php $barH2=max(200,count($vizNilaiPerKelas)*20+60); @endphp
                                <div style="position:relative;width:100%;height:{{ $barH2 }}px;">
                                    <canvas id="vizBarNilaiKelas"></canvas>
                                </div>
                                @if (!empty($vizNilaiPerKelas))
                                    <div style="overflow-x:auto;max-height:160px;overflow-y:auto;margin-top:12px;">
                                        <table class="dt">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('kelas') }}</th>
                                                    <th style="text-align:right;color:#10b981;">Pre</th>
                                                    <th style="text-align:right;color:#378add;">Post</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($vizNilaiPerKelas as $row)
                                                    <tr>
                                                        <td class="dt-name">{{ $row['level'] }}</td>
                                                        <td style="text-align:right;"><span
                                                                class="pill pill-g">{{ $row['pretest'] ?? '—' }}</span>
                                                        </td>
                                                        <td style="text-align:right;"><span
                                                                class="pill pill-b">{{ $row['posttest'] ?? '—' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Row 2: KMeans + Regresi --}}
                    <div class="g2">

                        {{-- KMeans --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <circle cx="12" cy="12" r="2" />
                                        <circle cx="6" cy="6" r="2" />
                                        <circle cx="18" cy="6" r="2" />
                                        <circle cx="6" cy="18" r="2" />
                                        <circle cx="18" cy="18" r="2" />
                                        <path d="M12 12L6 6M12 12l6-6M12 12l-6 6M12 12l6 6" />
                                    </svg>
                                    K-Means Clustering
                                </div>
                                <span id="kmeans-mat-badge" class="viz-badge"></span>
                            </div>
                            <div class="card2-body">
                                <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;">
                                    <div class="k-metric">
                                        <div class="k-metric-label">{{ __('Total Siswa') }}</div>
                                        <div class="k-metric-val" id="kmeans-total">—</div>
                                    </div>
                                    <div class="k-metric">
                                        <div class="k-metric-label">Silhouette</div>
                                        <div class="k-metric-val" style="color:var(--success);" id="kmeans-silhouette">—
                                        </div>
                                    </div>
                                    <div class="k-metric">
                                        <div class="k-metric-label">Inertia</div>
                                        <div class="k-metric-val" id="kmeans-inertia">—</div>
                                    </div>
                                </div>
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
                                    <div class="k-btns">
                                        @foreach ([2, 3, 4, 5] as $k)
                                            <button class="k-btn kmeans-k-btn {{ $k == ($kmeansK ?? 3) ? 'on' : '' }}"
                                                data-k="{{ $k }}">K={{ $k }}</button>
                                        @endforeach
                                    </div>
                                    <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                        <label style="font-size:11px;font-weight:600;color:var(--muted);">X:
                                            <select id="kmeans-axis-x" class="k-select" style="margin-left:4px;">
                                                <option value="total_step" selected>Total Step</option>
                                                <option value="avg_waktu">Avg Waktu</option>
                                                <option value="sum_poin">Sum Poin</option>
                                                <option value="pretest">Pre Test</option>
                                                <option value="posttest">Post Test</option>
                                            </select>
                                        </label>
                                        <label style="font-size:11px;font-weight:600;color:var(--muted);">Y:
                                            <select id="kmeans-axis-y" class="k-select" style="margin-left:4px;">
                                                <option value="total_step">Total Step</option>
                                                <option value="avg_waktu">Avg Waktu</option>
                                                <option value="sum_poin" selected>Sum Poin</option>
                                                <option value="pretest">Pre Test</option>
                                                <option value="posttest">Post Test</option>
                                            </select>
                                        </label>
                                    </div>
                                </div>
                                <div class="kmeans-loading" id="kmeans-loading"><i class="fas fa-spinner fa-spin"
                                        style="margin-right:6px;"></i> Memuat clustering...</div>
                                <div class="kmeans-error" id="kmeans-error"><span id="kmeans-error-msg"></span></div>
                                <div class="kmeans-wrap" id="kmeans-wrap">
                                    <div style="position:relative;width:100%;height:260px;margin-bottom:12px;"><canvas
                                            id="kmeans-scatter"></canvas></div>
                                    <div style="position:relative;width:100%;height:140px;margin-bottom:12px;"><canvas
                                            id="kmeans-bar"></canvas></div>
                                    <div class="tbl-wrap">
                                        <table class="dt">
                                            <thead>
                                                <tr>
                                                    <th>Cluster</th>
                                                    <th>Jml</th>
                                                    <th>Avg Step</th>
                                                    <th>Avg Waktu</th>
                                                    <th>Avg Poin</th>
                                                    <th>Avg Pre</th>
                                                    <th>Avg Post</th>
                                                </tr>
                                            </thead>
                                            <tbody id="kmeans-stats-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Regresi --}}
                        <div class="card2">
                            <div class="card2-head">
                                <div class="card2-title">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                    </svg>
                                    Regresi Linear
                                </div>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div class="reg-tabs">
                                        @foreach ([['step', 'Step'], ['waktu', 'Time']] as [$ak, $al])
                                            <button class="reg-tab reg-axis-tab {{ $loop->first ? 'on' : '' }}"
                                                data-axis="{{ $ak }}">{{ $al }}</button>
                                        @endforeach
                                    </div>
                                    <select id="regresi-mode-select" class="k-select"
                                        onchange="activeRegresiMode=this.value;refreshRegresi();">
                                        <option value="" {{ $modeRegresi == '' ? 'selected' : '' }}>
                                            {{ __('Semua') }}
                                        </option>
                                        <option value="adaptive" {{ $modeRegresi == 'adaptive' ? 'selected' : '' }}>
                                            Adaptive
                                        </option>
                                        <option value="viatmap" {{ $modeRegresi == 'viatmap' ? 'selected' : '' }}>Viatmap
                                        </option>
                                    </select>
                                    <span id="reg-mat-badge" class="viz-badge"></span>
                                </div>
                            </div>
                            <div class="card2-body">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;">
                                    <div class="reg-metric">
                                        <div class="reg-metric-label">R² Score</div>
                                        <div class="reg-metric-val" id="viz-r2-n">—</div>
                                    </div>
                                    <div class="reg-metric">
                                        <div class="reg-metric-label">{{ __('Akurasi') }}</div>
                                        <div class="reg-metric-val green" id="viz-acc-n">—</div>
                                    </div>
                                    <div class="reg-metric">
                                        <div class="reg-metric-label">MAE</div>
                                        <div class="reg-metric-val" id="viz-mae-n">—</div>
                                    </div>
                                    <div class="reg-metric">
                                        <div class="reg-metric-label">{{ __('Persamaan') }}</div>
                                        <div class="reg-metric-val mono" id="viz-eq-n">—</div>
                                    </div>
                                </div>
                                <div
                                    style="display:flex;gap:14px;margin-bottom:8px;font-size:11px;color:var(--muted);font-weight:700;">
                                    <span style="display:flex;align-items:center;gap:4px;"><span
                                            style="width:9px;height:9px;border-radius:50%;background:#4361ee;display:inline-block;"></span>{{ __('Aktual') }}</span>
                                    <span style="display:flex;align-items:center;gap:4px;"><span
                                            style="width:16px;height:2px;background:#e74c3c;display:inline-block;border-radius:1px;"></span>Regresi</span>
                                </div>
                                <div style="position:relative;width:100%;height:190px;"><canvas
                                        id="vizRegNilaiChart"></canvas></div>
                                <div class="sim-card">
                                    <div
                                        style="font-size:12px;font-weight:700;color:var(--text);margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                            stroke="var(--p)" stroke-width="2.5" stroke-linecap="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="2" y1="12" x2="22" y2="12" />
                                            <path
                                                d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                        </svg>
                                        {{ __('Simulasi Prediksi Sum Poin') }}
                                    </div>
                                    <div class="sim-row">
                                        <label id="viz-sim-n-label" class="sim-label">{{ __('Total Step') }}</label>
                                        <input type="range" id="viz-sim-n-val" class="sim-slider" min="1"
                                            max="100" value="20" step="1">
                                        <span id="viz-sim-n-display" class="sim-display">20</span>
                                    </div>
                                    <div class="sim-result">
                                        <div>
                                            <div class="sim-result-lhs">{{ __('Prediksi Sum Poin') }}<span
                                                    id="viz-pred-n-formula">—</span></div>
                                        </div>
                                        <div style="text-align:right;">
                                            <div id="viz-pred-n-val" class="sim-result-val">—</div>
                                            <div id="viz-pred-n-pct" class="sim-result-pct">—</div>
                                        </div>
                                    </div>
                                    <div id="viz-pred-n-interp" class="sim-interp"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>{{-- /panel-analitik --}}

            {{-- ══════════════════════════════════════
             PANEL: ALUR AKTIVITAS
        ══════════════════════════════════════ --}}
            <div class="db-panel" id="panel-alur">
                <div class="card2">
                    <div class="card2-head">
                        <div class="card2-title">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                            {{ __('Alur Aktivitas Peserta') }}
                            <span
                                style="font-size:11px;font-weight:400;color:var(--muted);">{{ __('· Sankey diagram · interaktif') }}</span>
                        </div>
                        <span id="sankey-mat-badge" class="viz-badge"></span>
                    </div>
                    <div class="card2-body">
                        <div class="snk-tabs" id="sankeyTabs2">
                            @foreach ([['step-post', 'Step → Post Test'], ['time-post', 'Time → Post Test'], ['step-time-post', 'Step → Time → Post Test'], ['pre-behavior-post', 'Pre → Behavior → Post'], ['pre-sumpoin-post', 'Pre → Sum Poin → Post']] as [$key, $label])
                                <button class="snk-tab sankey-tab2 {{ $loop->first ? 'on' : '' }}"
                                    data-tab="{{ $key }}">{{ $label }}</button>
                            @endforeach
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">
                            <div>
                                <div id="vizSankey2" style="width:100%;min-height:200px;overflow:hidden;"></div>
                                <p style="font-size:11px;color:var(--muted);margin:6px 0 0;text-align:center;">
                                    {{ __('Lebar aliran proporsional terhadap jumlah peserta. Klik pita untuk detail peserta.') }}
                                </p>
                            </div>
                            <div style="display:flex;flex-direction:column;gap:10px;">
                                <div
                                    style="background:var(--bg);border:1px solid var(--border);border-radius:var(--r-md);padding:12px 14px;">
                                    <div
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:4px;">
                                        {{ __('Tab Aktif') }}</div>
                                    <div id="snk2-active-label" style="font-size:14px;font-weight:800;color:var(--text);">
                                        Step → Post Test</div>
                                </div>
                                <div
                                    style="background:var(--bg);border:1px solid var(--border);border-radius:var(--r-md);padding:12px 14px;">
                                    <div
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:8px;">
                                        {{ __('Warna Node') }}</div>
                                    <div id="snk2-legend" style="display:flex;flex-direction:column;gap:6px;">
                                        <div class="snk-legend-row"><span class="snk-legend-dot"
                                                style="background:#7F77DD;"></span>1–10 step</div>
                                        <div class="snk-legend-row"><span class="snk-legend-dot"
                                                style="background:#1D9E75;"></span>11–50 step</div>
                                        <div class="snk-legend-row"><span class="snk-legend-dot"
                                                style="background:#EF9F27;"></span>51–100 step</div>
                                        <div class="snk-legend-row"><span class="snk-legend-dot"
                                                style="background:#D85A30;"></span>100+ step</div>
                                    </div>
                                </div>
                                <div
                                    style="background:var(--bg);border:1px solid var(--border);border-radius:var(--r-md);padding:12px 14px;">
                                    <div
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:8px;">
                                        {{ __('Nilai (Node Kanan)') }}</div>
                                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                        <span class="pill pill-r">1–5 {{ __('rendah') }}</span>
                                        <span class="pill pill-a">6–10 {{ __('cukup') }}</span>
                                        <span class="pill pill-g">11–15 {{ __('baik') }}</span>
                                        <span class="pill pill-b">16–20 {{ __('sangat baik') }}</span>
                                    </div>
                                </div>
                                <div
                                    style="background:var(--bg);border:1px solid var(--border);border-radius:var(--r-md);padding:12px 14px;font-size:12px;color:var(--muted);line-height:1.6;">
                                    <div
                                        style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:4px;">
                                        {{ __('Cara Membaca') }}</div>
                                    {{ __('Setiap pita menghubungkan') }} <strong
                                        style="color:var(--text);">{{ __('rentang aktivitas') }}</strong>
                                    {{ __('ke') }} <strong
                                        style="color:var(--text);">{{ __('nilai akhir') }}</strong>{{ __('. Klik pita untuk daftar peserta di segmen tersebut.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal --}}
                <div id="sankeyModal" class="snk-modal">
                    <div class="snk-modal-inner">
                        <div class="snk-modal-head">
                            <div>
                                <p class="snk-modal-title" id="sankeyModalTitle"></p>
                                <span class="snk-modal-sub" id="sankeyModalSub"></span>
                            </div>
                            <button class="snk-modal-close" onclick="closeSankeyModal()">&times;</button>
                        </div>
                        <div class="snk-modal-body">
                            <div id="sankeyModalLoading"
                                style="text-align:center;padding:32px;color:var(--muted);font-size:13px;"><i
                                    class="fas fa-spinner fa-spin" style="margin-right:6px;"></i> Memuat data...</div>
                            <div id="sankeyModalContent" style="display:none;">
                                <table class="dt" style="font-size:12px;">
                                    <thead id="sankeyModalThead"></thead>
                                    <tbody id="sankeyModalBody"></tbody>
                                </table>
                            </div>
                            <div id="sankeyModalEmpty"
                                style="display:none;text-align:center;padding:32px;color:var(--muted);font-size:13px;">
                                Tidak ada peserta ditemukan.</div>
                        </div>
                    </div>
                </div>
            </div>{{-- /panel-alur --}}

        </div>{{-- /db --}}
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">

        <style>
            .db-root {
                font-family: 'Inter', sans-serif;
            }

            .db-welcome-card {
                background: #fff;
                border: 1px solid #ebe8f8;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 2px 12px rgba(83, 74, 183, .08);
                margin-bottom: 24px;
            }

            .db-welcome-banner {
                background: linear-gradient(135deg, #534ab7 0%, #3f36a0 60%, #2d2580 100%);
                padding: 36px 36px 80px;
                position: relative;
                overflow: hidden;
            }

            .db-banner-circle-1 {
                position: absolute;
                width: 220px;
                height: 220px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .06);
                top: -60px;
                right: -40px;
            }

            .db-banner-circle-2 {
                position: absolute;
                width: 140px;
                height: 140px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .04);
                bottom: -30px;
                right: 120px;
            }

            .db-banner-circle-3 {
                position: absolute;
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .05);
                top: 20px;
                right: 160px;
            }

            .db-welcome-greeting {
                font-size: 13px;
                font-weight: 600;
                color: rgba(255, 255, 255, .65);
                text-transform: uppercase;
                letter-spacing: .1em;
                margin-bottom: 8px;
            }

            .db-welcome-name {
                font-size: 30px;
                font-weight: 800;
                color: #fff;
                letter-spacing: -0.5px;
                margin-bottom: 10px;
            }

            .db-welcome-sub {
                font-size: 14px;
                color: rgba(255, 255, 255, .6);
                font-weight: 400;
            }

            .db-avatar-row {
                padding: 0 36px 28px;
                margin-top: -44px;
                position: relative;
                z-index: 2;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
            }

            .db-avatar {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: linear-gradient(135deg, #7c71d8, #534ab7);
                border: 4px solid #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                font-weight: 800;
                color: #fff;
                box-shadow: 0 4px 16px rgba(83, 74, 183, .3);
                flex-shrink: 0;
            }

            .db-badge-row {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                padding-top: 48px;
            }

            .db-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #ede9ff;
                color: #534ab7;
                border-radius: 100px;
                padding: 6px 14px;
                font-size: 12px;
                font-weight: 700;
            }

            .db-stats {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 1px;
                background: #f0edfb;
                border-top: 1px solid #f0edfb;
            }

            .db-stat-item {
                background: #fff;
                padding: 20px 24px;
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .db-stat-label {
                font-size: 12px;
                font-weight: 600;
                color: #9d99c4;
                text-transform: uppercase;
                letter-spacing: .07em;
            }

            .db-stat-value {
                font-size: 22px;
                font-weight: 800;
                color: #16143a;
            }

            .db-stat-sub {
                font-size: 12px;
                color: #b0accf;
                font-weight: 500;
            }

            .db-quicklinks {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
                margin-top: 20px;
            }

            .db-quicklink {
                background: #fff;
                border: 1px solid #ebe8f8;
                border-radius: 16px;
                padding: 22px 20px;
                display: flex;
                align-items: flex-start;
                gap: 14px;
                text-decoration: none;
                transition: all .2s;
                box-shadow: 0 2px 8px rgba(83, 74, 183, .05);
            }

            .db-quicklink:hover {
                border-color: #534ab7;
                box-shadow: 0 4px 16px rgba(83, 74, 183, .12);
                transform: translateY(-2px);
            }

            .db-ql-icon {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .db-ql-icon.purple {
                background: #ede9ff;
                color: #534ab7;
            }

            .db-ql-icon.blue {
                background: #e0f2fe;
                color: #0369a1;
            }

            .db-ql-icon.green {
                background: #dcfce7;
                color: #15803d;
            }

            .db-ql-icon.amber {
                background: #fef9c3;
                color: #b45309;
            }

            .db-ql-text {}

            .db-ql-title {
                font-size: 14px;
                font-weight: 700;
                color: #16143a;
                margin-bottom: 3px;
            }

            .db-ql-sub {
                font-size: 12px;
                color: #9d99c4;
                font-weight: 500;
                line-height: 1.4;
            }
        </style>

        <div class="db-root">

            {{-- Welcome Card --}}
            <div class="db-welcome-card">
                <div class="db-welcome-banner">
                    <div class="db-banner-circle-1"></div>
                    <div class="db-banner-circle-2"></div>
                    <div class="db-banner-circle-3"></div>
                    <div class="db-welcome-greeting">{{ __('Selamat datang kembali') }} 👋</div>
                    <div class="db-welcome-name">{{ Auth::user()->nama }}!</div>
                    <div class="db-welcome-sub">{{ __('Semangat belajar hari ini. Terus tingkatkan kemampuanmu.') }}
                    </div>
                </div>

                <div class="db-avatar-row">
                    <div style="display:flex; align-items:flex-end; gap:16px;">
                        <div class="db-avatar">
                            {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                        </div>
                        {{-- <div style="padding-bottom: 6px;">
                            <div style="font-size:16px; font-weight:700; color:#16143a;">{{ Auth::user()->nama }}</div>
                            <div style="font-size:13px; color:#9d99c4;">{{ Auth::user()->email ?? 'Peserta' }}</div>
                        </div> --}}
                    </div>
                    <div class="db-badge-row">
                        <span class="db-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path
                                    d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                            </svg>
                            {{ __('Peserta Aktif') }}
                        </span>
                    </div>
                </div>

                <div class="db-stats">
                    <div class="db-stat-item">
                        <div class="db-stat-label">Status</div>
                        <div class="db-stat-value"
                            style="font-size:15px; color:#15803d; display:flex; align-items:center; gap:6px;">
                            <svg width="16" height="16" viewBox="0 0 8 8" fill="#15803d">
                                <circle cx="4" cy="4" r="4" />
                            </svg>
                            {{ __('Aktif') }}
                        </div>
                    </div>
                    <div class="db-stat-item">
                        <div class="db-stat-label">{{ __('kelas') }}</div>
                        <div class="db-stat-value">{{ Auth::user()->level ?? '-' }}</div>
                    </div>
                    <div class="db-stat-item">
                        <div class="db-stat-label">{{ __('nim') }}</div>
                        <div class="db-stat-value" style="font-size:16px;">{{ Auth::user()->nomor_induk ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="db-quicklinks">
                <a href="{{ URL::to('/peserta/test') }}" class="db-quicklink">
                    <div class="db-ql-icon purple">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </div>
                    <div class="db-ql-text">
                        <div class="db-ql-title">{{ __('Mulai Test') }}</div>
                        <div class="db-ql-sub">{{ __('Kerjakan ujian yang tersedia untukmu') }}</div>
                    </div>
                </a>
                <a href="{{ URL::to('/peserta/ujian') }}" class="db-quicklink">
                    <div class="db-ql-icon blue">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" />
                            <line x1="8" y1="21" x2="16" y2="21" />
                            <line x1="12" y1="17" x2="12" y2="21" />
                        </svg>
                    </div>
                    <div class="db-ql-text">
                        <div class="db-ql-title">{{ __('SVM Test') }}</div>
                        <div class="db-ql-sub">{{ __('Lakukan tes berbasis kamera') }}</div>
                    </div>
                </a>
                <a href="{{ URL::to('/peserta/result/adaptive') }}" class="db-quicklink">
                    <div class="db-ql-icon green">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                        </svg>
                    </div>
                    <div class="db-ql-text">
                        <div class="db-ql-title">{{ __('Hasil Ujian') }}</div>
                        <div class="db-ql-sub">{{ __('Lihat rekap nilai dan progresmu') }}</div>
                    </div>
                </a>
                <a href="{{ URL::to('/peserta/camera') }}" class="db-quicklink">
                    <div class="db-ql-icon amber">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                            <circle cx="12" cy="13" r="4" />
                        </svg>
                    </div>
                    <div class="db-ql-text">
                        <div class="db-ql-title">{{ __('Kamera') }}</div>
                        <div class="db-ql-sub">{{ __('Gunakan kamera deteksi ekspresi') }}</div>
                    </div>
                </a>
            </div>

        </div>
    @endif

@endsection

@section('js_admin')
    @if (Auth::user()->level === '1' || Auth::user()->level === '2')
        {{-- TAB SWITCHER --}}
        <script>
            document.querySelectorAll('.db-nav-tab').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.db-nav-tab').forEach(t => t.classList.remove('on'));
                    document.querySelectorAll('.db-panel').forEach(p => p.classList.remove('on'));
                    this.classList.add('on');
                    document.getElementById('panel-' + this.dataset.tab).classList.add('on');
                    window.dispatchEvent(new Event('resize'));
                });
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

        <script>
            const PYTHON_BASE = '{{ rtrim(config('services.python_api.url', 'http://localhost:5000'), '/') }}';

            let activeKelas = '{{ $kelasGrafik ?? '' }}';
            let activeKelasName = activeKelas || 'Semua Kelas';
            let activeMaterialId = null;
            let activeMaterialName = 'Semua Material';

            function kelasParam() {
                return activeKelas ? `&kelas=${encodeURIComponent(activeKelas)}` : '';
            }

            function matParam() {
                return activeMaterialId ? `&material_id=${activeMaterialId}` : '';
            }

            /* ── DROPDOWN FILTER HELPERS ── */
            function updateVizBadges() {
                ['pie-mat-badge', 'bar-mat-badge', 'kmeans-mat-badge', 'reg-mat-badge', 'sankey-mat-badge', 'top-mat-badge',
                    'dis-mat-badge', 'per-mat-badge'
                ].forEach(id => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const parts = [];
                    if (activeKelas) parts.push(`Kelas: ${activeKelas}`);
                    if (activeMaterialId) parts.push(`Material: ${activeMaterialName}`);
                    if (parts.length) {
                        el.textContent = parts.join(' · ');
                        el.style.display = 'inline-block';
                    } else el.style.display = 'none';
                });
            }

            // Muat daftar kelas berdasarkan material yang dipilih
            async function loadKelasByMaterial(materialId) {
                const sel = document.getElementById('select-kelas');
                if (!sel) return;

                // Reset & disable dulu
                sel.innerHTML = '';
                sel.disabled = true;
                activeKelas = '';
                sel.classList.remove('has-val-green');
                document.getElementById('kelas-clear-btn')?.classList.remove('show');

                if (!materialId) {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = '{{ __('Pilih Materi Dahulu') }}';
                    sel.appendChild(opt);
                    return;
                }

                try {
                    const res  = await fetch(`${PYTHON_BASE}/api/kelas-by-material?material_id=${materialId}`);
                    const data = await res.json();

                    const defaultOpt = document.createElement('option');
                    defaultOpt.value = '';
                    defaultOpt.textContent = '{{ __('Semua Kelas') }}';
                    sel.appendChild(defaultOpt);

                    if (data.data && data.data.length) {
                        data.data.forEach(kelas => {
                            const opt = document.createElement('option');
                            opt.value = kelas;
                            opt.textContent = kelas;
                            sel.appendChild(opt);
                        });
                        sel.disabled = false;
                    } else {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = '{{ __('Tidak ada kelas') }}';
                        sel.appendChild(opt);
                    }
                } catch (e) {
                    console.warn('loadKelasByMaterial error', e);
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = '{{ __('Gagal memuat kelas') }}';
                    sel.appendChild(opt);
                }
            }

            // Dipanggil saat dropdown material berubah
            function onMaterialSelectChange(sel) {
                const val = sel.value;
                if (val) {
                    activeMaterialId = parseInt(val);
                    activeMaterialName = sel.options[sel.selectedIndex].text;
                    sel.classList.add('has-val');
                } else {
                    activeMaterialId = null;
                    activeMaterialName = 'Semua Material';
                    sel.classList.remove('has-val');
                }
                const clearBtn = document.getElementById('mat-clear-btn');
                if (clearBtn) clearBtn.classList.toggle('show', !!val);

                loadKelasByMaterial(val || null).then(() => {
                    updateVizBadges();
                    refreshAll();
                });
            }

            // Dipanggil saat dropdown kelas berubah
            function onKelasSelectChange(sel) {
                activeKelas = sel.value || '';
                if (activeKelas) sel.classList.add('has-val-green');
                else sel.classList.remove('has-val-green');
                const clearBtn = document.getElementById('kelas-clear-btn');
                if (clearBtn) clearBtn.classList.toggle('show', !!activeKelas);
                updateVizBadges();
                refreshAll();
            }

            // Reset material
            function clearMaterialFilter() {
                activeMaterialId = null;
                activeMaterialName = 'Semua Material';
                const sel = document.getElementById('select-material');
                if (sel) {
                    sel.value = '';
                    sel.classList.remove('has-val');
                }
                document.getElementById('mat-clear-btn')?.classList.remove('show');

                loadKelasByMaterial(null).then(() => {
                    updateVizBadges();
                    refreshAll();
                });
            }

            // Reset kelas
            function clearKelasFilter() {
                activeKelas = '';
                const sel = document.getElementById('select-kelas');
                if (sel) {
                    sel.value = '';
                    sel.classList.remove('has-val-green');
                }
                const clearBtn = document.getElementById('kelas-clear-btn');
                if (clearBtn) clearBtn.classList.remove('show');
                updateVizBadges();
                refreshAll();
            }

            // Compat shim
            function applyKelasFilter(kelas) {
                const sel = document.getElementById('select-kelas');
                if (sel) {
                    sel.value = kelas || '';
                    onKelasSelectChange(sel);
                }
            }

            function applyMaterialFilter(id, btn) {
                const sel = document.getElementById('select-material');
                if (!sel) return;
                if (id) {
                    sel.value = id;
                } else {
                    sel.value = '';
                }
                onMaterialSelectChange(sel);
            }

            function updateKelasBadges() { updateVizBadges(); }
            function updateMatBadges()   { updateVizBadges(); }

            function refreshAll() {
                refreshChartData();
                refreshRegresi();
                refreshBarNilaiKelas();
                fetchClustering(activeK);
                refreshPerforma();
            }

            // Load opsi material ke dropdown dari API
            async function loadMaterialChips() {
                const sel = document.getElementById('select-material');
                if (!sel) return;
                try {
                    const res = await fetch(`${PYTHON_BASE}/api/materials`);
                    const data = await res.json();
                    if (!data.data || !data.data.length) return;
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.name;
                        sel.appendChild(opt);
                    });
                } catch (e) {
                    console.warn('loadMaterialChips error', e);
                }
            }

            let perfChartInst = null;

            async function refreshPerforma() {
                try {
                    const params = new URLSearchParams();
                    if (activeKelas) params.set('kelas', activeKelas);
                    if (activeMaterialId) params.set('material_id', activeMaterialId);
                    params.set('limit', 100);

                    const res = await fetch(`${PYTHON_BASE}/api/total-step?` + params.toString());
                    const data = await res.json();
                    if (data.status !== 'success') return;

                    renderTopAktif(data.top_aktif);
                    renderDistribusi(data.distribusi, data.summary);
                    renderPerformaTable(data.per_user, data.summary);
                } catch (e) {
                    console.error('refreshPerforma', e);
                }
            }

            function renderTopAktif(rows) {
                const tbody = document.getElementById('topAktifBody');
                const maxStep = rows.length ? Math.max(...rows.map(r => r.total_step)) : 1;
                if (!tbody) return;
                if (!rows || !rows.length) {
                    tbody.innerHTML =
                        `<tr><td colspan="4" style="text-align:center;padding:32px;color:var(--muted);">{{ __('Belum ada data') }}</td></tr>`;
                    return;
                }
                tbody.innerHTML = rows.map((r, i) => {
                    const medal = i === 0 ? '🥇' : i === 1 ? '🥈' : i === 2 ? '🥉' :
                        `<span class="dt-num">${i+1}</span>`;
                    const pct = maxStep > 0 ? Math.round((r.total_step / maxStep) * 100) : 0;
                    return `<tr>
                        <td>${medal}</td>
                        <td><div class="dt-name">${r.nama}</div><div class="dt-sub">${r.email}</div></td>
                        <td><span class="pill pill-b">${r.level ?? '-'}</span></td>
                        <td style="text-align:right">
                            <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                                <div style="width:56px;height:5px;background:var(--border);border-radius:99px;overflow:hidden;">
                                    <div style="width:${pct}%;height:100%;background:var(--p);border-radius:99px;"></div>
                                </div>
                                <span style="font-weight:700;color:var(--p);min-width:42px;text-align:right;font-size:13px;">${r.total_step.toLocaleString()}</span>
                            </div>
                        </td>
                    </tr>`;
                }).join('');
            }

            function renderDistribusi(dist, summary) {
                const barWrap = document.getElementById('distribusiBarWrap');
                const barColors = ['#c7d2fe', '#a5b4fc', '#818cf8', '#6366f1', '#4f46e5', '#3730a3'];
                const maxVal = dist.length ? Math.max(...dist.map(d => d.jumlah_user)) : 1;
                if (barWrap) {
                    barWrap.innerHTML = dist.length ?
                        dist.map((d, idx) => {
                            const pct = Math.round((d.jumlah_user / maxVal) * 100);
                            return `<div class="mbar-item">
                                <div class="mbar-top">
                                    <span>${d.rentang} Step</span>
                                    <span>${d.jumlah_user} user</span>
                                </div>
                                <div class="mbar-track">
                                    <div class="mbar-fill" style="width:${pct}%;background:${barColors[idx % barColors.length]};"></div>
                                </div>
                            </div>`;
                        }).join('') :
                        `<p style="text-align:center;color:var(--muted);font-size:13px;">{{ __('Belum ada data distribusi.') }}</p>`;
                }

                if (perfChartInst) {
                    perfChartInst.destroy();
                    perfChartInst = null;
                }
                const distEl = document.getElementById('stepDistChart');
                if (distEl && dist.length) {
                    const wrap = distEl.parentElement;
                    if (!document.getElementById('stepDistChart')) {
                        const c = document.createElement('canvas');
                        c.id = 'stepDistChart';
                        wrap.appendChild(c);
                    }
                    perfChartInst = new Chart(document.getElementById('stepDistChart'), {
                        type: 'doughnut',
                        data: {
                            labels: dist.map(d => d.rentang),
                            datasets: [{
                                data: dist.map(d => d.jumlah_user),
                                backgroundColor: ['#e0e7ff', '#c7d2fe', '#a5b4fc', '#6366f1', '#4f46e5', '#3730a3'],
                                borderWidth: 2,
                                borderColor: '#fff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } },
                                tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed} user` } }
                            },
                            cutout: '65%'
                        }
                    });
                }
            }

            function renderPerformaTable(rows, summary) {
                const tbody = document.getElementById('stepTableBody');
                if (!tbody) return;

                if (!rows || !rows.length) {
                    tbody.innerHTML =
                        `<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--muted);">{{ __('Belum ada data') }}</td></tr>`;
                    return;
                }

                try {
                    tbody.innerHTML = rows.map((r, i) => {
                        const totalStep = Number(r.total_step ?? r.totalStep ?? 0);
                        const detik     = Number(r.total_waktu_detik ?? r.totalWaktuDetik ?? 0);
                        const avgWaktu  = parseFloat(r.rata_rata_waktu_detik ?? r.rataRataWaktuDetik ?? 0);
                        const jam       = Math.floor(detik / 3600);
                        const menit     = Math.floor((detik % 3600) / 60);
                        const sisa      = Math.floor(detik % 60);
                        const waktu     = (jam ? jam + 'j ' : '') + (menit ? menit + 'm ' : '') + sisa + 's';

                        let pertama = '-';
                        try {
                            pertama = r.pertama_aktif ? new Date(r.pertama_aktif).toLocaleDateString('id-ID', {
                                day: '2-digit', month: 'short', year: 'numeric'
                            }) : '-';
                        } catch (e) {}

                        let terakhir = '-';
                        try {
                            terakhir = r.terakhir_aktif ? new Date(r.terakhir_aktif).toLocaleDateString('id-ID', {
                                day: '2-digit', month: 'short', year: 'numeric'
                            }) : '-';
                        } catch (e) {}

                        return `<tr>
                            <td class="dt-num">${i + 1}</td>
                            <td class="dt-name">${r.nama ?? '-'}</td>
                            <td style="color:var(--muted);font-size:12px;">${r.email ?? '-'}</td>
                            <td>${r.level ?? '-'}</td>
                            <td><span class="pill pill-p">${totalStep.toLocaleString('id-ID')}</span></td>
                            <td>${waktu}</td>
                            <td>${avgWaktu.toFixed(1)}s</td>
                            <td style="color:var(--muted);font-size:12px;">${pertama}</td>
                            <td style="color:var(--muted);font-size:12px;">${terakhir}</td>
                        </tr>`;
                    }).join('');
                } catch (e) {
                    console.error('renderPerformaTable error:', e);
                    tbody.innerHTML =
                        `<tr><td colspan="9" style="text-align:center;padding:32px;color:#b91c1c;">Error render: ${e.message}</td></tr>`;
                }
            }

            /* ── BAR NILAI PER KELAS ── */
            let BAR_KELAS_INST = null;
            async function refreshBarNilaiKelas() {
                try {
                    const params = new URLSearchParams();
                    if (activeKelas) params.set('kelas', activeKelas);
                    if (activeMaterialId) params.set('material_id', activeMaterialId);
                    const url = `${PYTHON_BASE}/api/nilai-per-kelas` + (params.toString() ? '?' + params.toString() : '');
                    const res  = await fetch(url);
                    const data = await res.json();
                    if (data.status === 'success') renderBarNilaiKelas(data.data);
                } catch (e) {
                    console.error('refreshBarNilaiKelas error', e);
                }
            }

            function renderBarNilaiKelas(raw) {
                const el = document.getElementById('vizBarNilaiKelas');
                if (!el) return;
                if (!raw || !raw.length) {
                    if (BAR_KELAS_INST) { BAR_KELAS_INST.destroy(); BAR_KELAS_INST = null; }
                    el.parentElement.innerHTML =
                        '<p style="text-align:center;color:var(--muted);padding:24px;font-size:13px;">Tidak ada data.</p>';
                    return;
                }
                if (BAR_KELAS_INST) { BAR_KELAS_INST.destroy(); BAR_KELAS_INST = null; }
                BAR_KELAS_INST = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: raw.map(r => r.level),
                        datasets: [
                            {
                                label: 'Pre Test',
                                data: raw.map(r => parseFloat(r.pretest) || 0),
                                backgroundColor: '#10b981',
                                borderRadius: 4,
                                borderSkipped: false
                            },
                            {
                                label: 'Post Test',
                                data: raw.map(r => parseFloat(r.posttest) || 0),
                                backgroundColor: '#378add',
                                borderRadius: 4,
                                borderSkipped: false
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: ctx => ` ${ctx.dataset.label}: ${parseFloat(ctx.parsed.y.toFixed(2))}` } }
                        },
                        scales: {
                            x: { grid: { color: 'rgba(0,0,0,.04)' }, ticks: { font: { size: 11 } } },
                            y: {
                                min: 0, max: 20,
                                grid: { color: 'rgba(0,0,0,.04)' },
                                title: { display: true, text: '{{ __('Nilai (0–20)') }}', font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            /* ── CHART DATA (PIE + SANKEY refresh) ── */
            let PIE_CHART_INST = null;
            let activeTab2 = 'step-post';
            let SANKEY_DATASETS = {
                'step-post'          : @json($sankeyStepPost),
                'time-post'          : @json($sankeyTimePost),
                'step-time-post'     : @json($sankeyStepTimePost),
                'pre-behavior-post'  : @json($sankeyPreBehaviorPost),
                'pre-sumpoin-post'   : @json($sankeyPreSumpoinPost),
            };

            async function refreshChartData() {
                try {
                    const qStr = [kelasParam(), matParam()].filter(Boolean).join('').replace(/^&/, '');
                    const res  = await fetch(`${PYTHON_BASE}/api/chart-data${qStr ? '?'+qStr : ''}`);
                    const data = await res.json();
                    if (data.status !== 'success') return;
                    if (data.viz_kategori_peserta)     updatePieChart(data.viz_kategori_peserta);
                    if (data.sankey_step_post)          SANKEY_DATASETS['step-post']          = data.sankey_step_post;
                    if (data.sankey_time_post)          SANKEY_DATASETS['time-post']          = data.sankey_time_post;
                    if (data.sankey_step_time_post)     SANKEY_DATASETS['step-time-post']     = data.sankey_step_time_post;
                    if (data.sankey_pre_behavior_post)  SANKEY_DATASETS['pre-behavior-post']  = data.sankey_pre_behavior_post;
                    if (data.sankey_pre_sumpoin_post)   SANKEY_DATASETS['pre-sumpoin-post']   = data.sankey_pre_sumpoin_post;
                    renderAuto(activeTab2, document.getElementById('vizSankey2'));
                } catch (e) {
                    console.error('refreshChartData', e);
                }
            }

            function updatePieChart(raw) {
                const katColors = {
                    'Ideal': '#10b981', 'Normal': '#d1fae5',
                    'Gaming': '#fef3c7', 'Struggling': '#ef4444'
                };
                const labels = Object.keys(raw).filter(k => raw[k].jumlah > 0);
                const values = labels.map(k => raw[k].jumlah);
                const colors = labels.map(k => katColors[k] || '#888');
                const total  = values.reduce((a, b) => a + b, 0) || 1;
                ['ideal', 'normal', 'gaming', 'struggling'].forEach(k => {
                    const el = document.getElementById(`pie-chip-${k}`);
                    const K  = k.charAt(0).toUpperCase() + k.slice(1);
                    if (el) el.textContent = (raw[K]?.jumlah ?? 0) + ' peserta';
                });
                const legEl = document.getElementById('kat-legend');
                if (legEl) legEl.innerHTML = labels.map((l, i) =>
                    `<span style="display:flex;align-items:center;gap:4px;background:var(--bg);padding:3px 10px;border-radius:99px;border:1px solid var(--border);font-size:11px;font-weight:700;">
                        <span style="width:8px;height:8px;border-radius:50%;background:${colors[i]};display:inline-block;"></span>
                        ${l} <span style="color:${colors[i]}">${values[i]}</span>
                        <span style="color:var(--muted);font-weight:400;">(${Math.round(values[i]/total*100)}%)</span>
                    </span>`
                ).join('');
                if (PIE_CHART_INST) {
                    PIE_CHART_INST.data.labels = labels;
                    PIE_CHART_INST.data.datasets[0].data = values;
                    PIE_CHART_INST.data.datasets[0].backgroundColor = colors;
                    PIE_CHART_INST.update();
                }
            }

            /* ── REGRESI ── */
            let activeRegresiMode = '{{ $modeRegresi ?? '' }}';
            let activeAxis   = 'step';
            let regChartInst = null;
            let regRawData   = @json($vizRegresiNilai);

            async function refreshRegresi() {
                try {
                    const modeP = activeRegresiMode ? `&mode=${encodeURIComponent(activeRegresiMode)}` : '';
                    const qStr  = [kelasParam(), matParam(), modeP].filter(Boolean).join('').replace(/^&/, '');
                    const res   = await fetch(`${PYTHON_BASE}/api/regresi-nilai${qStr ? '?'+qStr : ''}`);
                    const data  = await res.json();
                    if (data.status === 'success') {
                        regRawData = data.data;
                        renderReg(activeAxis);
                    }
                } catch (e) {
                    console.error('refreshRegresi', e);
                }
            }

            /* ── K-MEANS ── */
            const CLR_CLUSTER = ['#4361ee', '#e74c3c', '#1D9E75', '#EF9F27', '#7F77DD'];
            const FEAT_LABEL  = {
                total_step: 'Total Step', avg_waktu: 'Avg Waktu (dtk)',
                sum_poin: 'Sum Poin', pretest: 'Pre Test', posttest: 'Post Test'
            };
            let chartScatter = null, chartBar2 = null,
                activeK      = {{ $kmeansK ?? 3 }},
                activeAxisX  = 'total_step',
                activeAxisY  = 'sum_poin',
                lastData     = null;

            function resetKmeansMetrics() {
                ['kmeans-silhouette', 'kmeans-inertia', 'kmeans-total'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = '—';
                });
            }

            async function fetchClustering(k) {
                const loadEl  = document.getElementById('kmeans-loading'),
                      wrapEl  = document.getElementById('kmeans-wrap'),
                      errorEl = document.getElementById('kmeans-error'),
                      errMsgEl= document.getElementById('kmeans-error-msg');
                if (loadEl)  loadEl.style.display  = 'block';
                if (wrapEl)  wrapEl.style.display  = 'none';
                if (errorEl) errorEl.style.display = 'none';
                resetKmeansMetrics();
                try {
                    const qStr = [kelasParam(), matParam(), `&k=${k}`].filter(Boolean).join('').replace(/^&/, '');
                    const res  = await fetch(`${PYTHON_BASE}/api/kmeans-clustering?${qStr}`);
                    const data = await res.json();
                    if (loadEl) loadEl.style.display = 'none';
                    if (data.status !== 'success') {
                        if (errMsgEl) errMsgEl.textContent = data.message || 'Gagal memuat clustering';
                        if (errorEl)  errorEl.style.display = 'block';
                        return;
                    }
                    if (chartScatter) { chartScatter.destroy(); chartScatter = null; }
                    if (chartBar2)    { chartBar2.destroy();    chartBar2    = null; }
                    lastData = data;
                    if (wrapEl) wrapEl.style.display = 'block';
                    renderAllKmeans(data);
                } catch (e) {
                    if (loadEl)  loadEl.style.display  = 'none';
                    if (errMsgEl) errMsgEl.textContent = 'Tidak bisa menghubungi server Python.';
                    if (errorEl)  errorEl.style.display = 'block';
                    console.error('fetchClustering', e);
                }
            }

            function renderScatter(data) {
                const el = document.getElementById('kmeans-scatter');
                if (!el) return;
                if (chartScatter) { chartScatter.destroy(); chartScatter = null; }
                const datasets = Array.from({ length: data.k }, (_, i) => ({
                    label: `Cluster ${i+1}`,
                    data: data.data.filter(d => d.cluster === i).map(d => ({ x: d[activeAxisX], y: d[activeAxisY], ...d })),
                    backgroundColor: CLR_CLUSTER[i] + 'cc',
                    pointRadius: 5, pointHoverRadius: 7
                }));
                data.centroids.forEach(c => datasets.push({
                    label: `Centroid ${c.cluster+1}`,
                    data: [{ x: c[activeAxisX], y: c[activeAxisY] }],
                    backgroundColor: CLR_CLUSTER[c.cluster],
                    pointRadius: 10, pointStyle: 'rectRot', pointHoverRadius: 12
                }));
                chartScatter = new Chart(el, {
                    type: 'scatter',
                    data: { datasets },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { font: { size: 10 } } },
                            tooltip: {
                                callbacks: {
                                    label: ctx => {
                                        const d = ctx.raw;
                                        return d.nama
                                            ? [` ${d.nama} (${d.kelas})`, ` ${FEAT_LABEL[activeAxisX]}: ${ctx.parsed.x}`, ` ${FEAT_LABEL[activeAxisY]}: ${ctx.parsed.y}`]
                                            : [`Centroid → ${ctx.parsed.x}`];
                                    }
                                }
                            }
                        },
                        scales: {
                            x: { title: { display: true, text: FEAT_LABEL[activeAxisX], font: { size: 10 } } },
                            y: { title: { display: true, text: FEAT_LABEL[activeAxisY], font: { size: 10 } } }
                        }
                    }
                });
            }

            function renderBarKmeans(data) {
                const el = document.getElementById('kmeans-bar');
                if (!el) return;
                if (chartBar2) { chartBar2.destroy(); chartBar2 = null; }
                chartBar2 = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: Array.from({ length: data.k }, (_, i) => `Cluster ${i+1}`),
                        datasets: [{
                            label: 'Jumlah User',
                            data: Array.from({ length: data.k }, (_, i) => data.cluster_stats[i]?.jumlah || 0),
                            backgroundColor: CLR_CLUSTER.slice(0, data.k),
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
            }

            function renderStatsKmeans(data) {
                const el = document.getElementById('kmeans-stats-body');
                if (!el) return;
                el.innerHTML = '';
                for (let i = 0; i < data.k; i++) {
                    const s = data.cluster_stats[i];
                    if (!s) continue;
                    const tr = document.createElement('tr');
                    tr.style.borderBottom = '1px solid #f3f4f6';
                    tr.innerHTML = `<td><span style="background:${CLR_CLUSTER[i]}22;color:${CLR_CLUSTER[i]};font-weight:700;padding:2px 8px;border-radius:99px;font-size:12px;">C${i+1}</span></td><td>${s.jumlah}</td><td>${s.avg_total_step}</td><td>${s.avg_waktu}</td><td>${s.avg_sum_poin}</td><td>${s.avg_pretest}</td><td>${s.avg_posttest}</td>`;
                    el.appendChild(tr);
                }
            }

            function renderAllKmeans(data) {
                renderScatter(data);
                renderBarKmeans(data);
                renderStatsKmeans(data);
                const silEl = document.getElementById('kmeans-silhouette'),
                      ineEl = document.getElementById('kmeans-inertia'),
                      totEl = document.getElementById('kmeans-total');
                if (silEl) silEl.textContent = data.silhouette.toFixed(4);
                if (ineEl) ineEl.textContent = data.inertia.toFixed(2);
                if (totEl) totEl.textContent = data.total_user;
            }

            /* ── SANKEY ── */
            const SUMPOIN_NODE_ORDER = ['7-8', '5-6', '3-4', '1-2'],
                  SUMPOIN_NODES_SET  = new Set(SUMPOIN_NODE_ORDER);
            const CLR_NILAI = {
                '1':'#E24B4A','2':'#E55B3A','3':'#E86530','4':'#EF7A30','5':'#F0963A',
                '6':'#EFB027','7':'#E8C42A','8':'#D4C030','9':'#B8C035','10':'#9BBF3A',
                '11':'#7DBF40','12':'#5DB84A','13':'#45B855','14':'#2DAF6A','15':'#1DAF82',
                '16':'#1DA898','17':'#1D9EA8','18':'#1D8FA8','19':'#1D7FA8','20':'#1D6EA8'
            };
            const CLR_BEHAVIOR = { 'Ideal':'#1D9E75','Normal':'#7F77DD','Gaming':'#EF9F27','Struggling':'#D85A30' };
            const CLR_SUMPOIN  = { '1-2':'#93c5fd','3-4':'#3b82f6','5-6':'#1d4ed8','7-8':'#1e3a8a' };
            const ORDER_LEFT   = {
                'step-post': ['1-10','11-50','51-100','100+'],
                'time-post': ['<30 dtk','30-60 dtk','61-120 dtk','>120 dtk']
            };
            const CLR_LEFT = {
                'step-post': { '1-10':'#7F77DD','11-50':'#1D9E75','51-100':'#EF9F27','100+':'#D85A30' },
                'time-post': { '<30 dtk':'#7F77DD','30-60 dtk':'#1D9E75','61-120 dtk':'#EF9F27','>120 dtk':'#D85A30' }
            };
            const NS = 'http://www.w3.org/2000/svg';

            function clearTooltips(t) { t._tooltips?.forEach(x => x.remove()); t._tooltips = []; }

            function makeTooltip(target) {
                const tt = document.createElement('div');
                tt.style.cssText = 'position:fixed;background:rgba(15,23,42,.9);color:#fff;padding:6px 10px;border-radius:8px;font-size:12px;pointer-events:none;display:none;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.25);line-height:1.5;font-family:Inter,sans-serif;';
                document.body.appendChild(tt);
                target._tooltips = target._tooltips || [];
                target._tooltips.push(tt);
                return tt;
            }

            function layoutCol(nodes, xPos, flowFn, H, GAP, PT, PB) {
                const totals = {};
                nodes.forEach(n => { totals[n] = flowFn(n); });
                const grand = Object.values(totals).reduce((s, v) => s + v, 0) || 1;
                const avail = H - PT - PB - 20;
                let y = PT;
                const pos = {};
                nodes.forEach(n => {
                    const h = Math.max(8, (totals[n] / grand) * (avail - GAP * (nodes.length - 1)));
                    pos[n] = { x: xPos, y, h };
                    y += h + GAP;
                });
                return pos;
            }

            function drawBand(svg, lk, allPos, offR, offL, totalSrcFn, totalTgtFn, clr, nW, tabKey, target) {
                const sP = allPos[lk.source], tP = allPos[lk.target];
                if (!sP || !tP) return;
                const hS = Math.max(2, (lk.value / totalSrcFn(lk.source)) * sP.h);
                const hT = Math.max(2, (lk.value / totalTgtFn(lk.target)) * tP.h);
                const y0 = sP.y + offR[lk.source] + hS / 2, y1 = tP.y + offL[lk.target] + hT / 2;
                const mx = (sP.x + nW + tP.x) / 2 + 20;
                const path = document.createElementNS(NS, 'path');
                path.setAttribute('d', `M${sP.x+nW},${y0-hS/2} C${mx},${y0-hS/2} ${mx},${y1-hT/2} ${tP.x},${y1-hT/2} L${tP.x},${y1+hT/2} C${mx},${y1+hT/2} ${mx},${y0+hS/2} ${sP.x+nW},${y0+hS/2} Z`);
                path.setAttribute('fill', clr); path.setAttribute('fill-opacity', '0.18');
                path.setAttribute('stroke', clr); path.setAttribute('stroke-width', '0.6'); path.setAttribute('stroke-opacity', '0.4');
                path.style.cursor = 'pointer'; path.style.transition = 'fill-opacity .15s';
                const tooltip = makeTooltip(target);
                path.addEventListener('mouseenter', e => {
                    path.setAttribute('fill-opacity', '0.52');
                    tooltip.style.display = 'block';
                    tooltip.innerHTML = `<b>${lk.source}</b> → <b>${lk.target}</b><br><b style="color:#6ee7b7">${lk.value} peserta</b>`;
                });
                path.addEventListener('mousemove', e => {
                    tooltip.style.left = (e.clientX + 14) + 'px';
                    tooltip.style.top  = (e.clientY - 10) + 'px';
                });
                path.addEventListener('mouseleave', () => { path.setAttribute('fill-opacity', '0.18'); tooltip.style.display = 'none'; });
                path.addEventListener('click', () => openSankeyModal(lk.source, lk.target, tabKey));
                svg.appendChild(path);
                offR[lk.source] += hS;
                offL[lk.target] += hT;
            }

            function drawNode(svg, p, nW, fill) {
                const r = document.createElementNS(NS, 'rect');
                r.setAttribute('x', p.x); r.setAttribute('y', p.y);
                r.setAttribute('width', nW); r.setAttribute('height', Math.max(4, p.h));
                r.setAttribute('rx', 3); r.setAttribute('fill', fill);
                svg.appendChild(r);
            }

            function drawLabel(svg, x, y, text, fill, anchor = 'end') {
                const t = document.createElementNS(NS, 'text');
                t.setAttribute('x', x); t.setAttribute('y', y);
                t.setAttribute('dominant-baseline', 'central'); t.setAttribute('text-anchor', anchor);
                t.setAttribute('font-size', '9'); t.setAttribute('font-weight', '700');
                t.setAttribute('fill', fill); t.setAttribute('font-family', 'Inter,sans-serif');
                t.textContent = text;
                svg.appendChild(t);
            }

            function drawColHeader(svg, x, y, text) {
                const t = document.createElementNS(NS, 'text');
                t.setAttribute('x', x); t.setAttribute('y', y);
                t.setAttribute('dominant-baseline', 'central'); t.setAttribute('text-anchor', 'middle');
                t.setAttribute('font-size', '8.5'); t.setAttribute('font-weight', '500');
                t.setAttribute('fill', '#94a3b8'); t.setAttribute('font-family', 'Inter,sans-serif');
                t.textContent = text;
                svg.appendChild(t);
            }

            function makeSVG(VW, H) {
                const svg = document.createElementNS(NS, 'svg');
                svg.setAttribute('width', '100%'); svg.setAttribute('viewBox', `0 0 ${VW} ${H}`);
                svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
                svg.style.overflow = 'visible'; svg.style.display = 'block';
                return svg;
            }

            function renderSankey2Col(tabKey, target) {
                clearTooltips(target);
                const links     = (SANKEY_DATASETS[tabKey] || []).filter(l => l.value > 0);
                const orderLeft = ORDER_LEFT[tabKey], clrLeft = CLR_LEFT[tabKey];
                if (!links.length) {
                    target.innerHTML = '<p style="text-align:center;color:var(--muted);padding:48px;font-size:13px;">{{ __('Belum ada data') }}</p>';
                    return;
                }
                const col0 = orderLeft.filter(n => links.some(l => l.source === n));
                const rightSet = [...new Set(links.map(l => l.target))];
                const col1 = ['20','19','18','17','16','15','14','13','12','11','10','9','8','7','6','5','4','3','2','1'].filter(n => rightSet.includes(n));
                const VW = 560, nW = 10, PT = 28, PB = 20, GAP = 4, ML = 80, MR = 40;
                const xC = [ML, VW - MR - nW - 40];
                const H  = Math.max(320, Math.max(col0.length, col1.length) * 36 + PT + PB);
                const flowOut = n => links.filter(l => l.source === n).reduce((s, l) => s + l.value, 0);
                const flowIn  = n => links.filter(l => l.target === n).reduce((s, l) => s + l.value, 0);
                const pos0 = layoutCol(col0, xC[0], flowOut, H, GAP, PT, PB);
                const pos1 = layoutCol(col1, xC[1], flowIn,  H, GAP, PT, PB);
                const allPos = { ...pos0, ...pos1 };
                const svg = makeSVG(VW, H);
                const offR = {}, offL = {};
                Object.keys(allPos).forEach(n => { offR[n] = 0; offL[n] = 0; });
                const totalSrc = n => links.filter(l => l.source === n).reduce((s, l) => s + l.value, 0) || 1;
                const totalTgt = n => links.filter(l => l.target === n).reduce((s, l) => s + l.value, 0) || 1;
                links.forEach(lk => drawBand(svg, lk, allPos, offR, offL, totalSrc, totalTgt, clrLeft[lk.source] || '#888', nW, tabKey, target));
                col0.forEach(n => { drawNode(svg, pos0[n], nW, clrLeft[n] || '#888'); drawLabel(svg, pos0[n].x - 6, pos0[n].y + pos0[n].h / 2, n, clrLeft[n] || '#64748b'); });
                col1.forEach(n => { drawNode(svg, pos1[n], nW, CLR_NILAI[n] || '#888'); drawLabel(svg, pos1[n].x + nW + 6, pos1[n].y + pos1[n].h / 2, n, CLR_NILAI[n] || '#64748b', 'start'); });
                drawColHeader(svg, xC[0] + nW / 2, 14, tabKey.startsWith('step') ? 'Rentang Step' : 'Rentang Waktu');
                drawColHeader(svg, xC[1] + nW / 2, 14, 'Nilai Post Test');
                target.innerHTML = '';
                target.appendChild(svg);
            }

            function renderSankey3Col(tabKey, target) {
                clearTooltips(target);
                const links = (SANKEY_DATASETS[tabKey] || []).filter(l => l.value > 0);
                if (!links.length) {
                    target.innerHTML = '<p style="text-align:center;color:var(--muted);padding:48px;font-size:13px;">{{ __('Belum ada data') }}</p>';
                    return;
                }
                const ORDER_STEP = ['1-10','11-50','51-100','100+'], ORDER_TIME = ['<30 dtk','30-60 dtk','61-120 dtk','>120 dtk'];
                const CLR_STEP   = { '1-10':'#7F77DD','11-50':'#1D9E75','51-100':'#EF9F27','100+':'#D85A30' };
                const CLR_TIME   = { '<30 dtk':'#7F77DD','30-60 dtk':'#1D9E75','61-120 dtk':'#EF9F27','>120 dtk':'#D85A30' };
                const linksStepTime  = links.filter(l => ORDER_STEP.includes(l.source));
                const linksTimeNilai = links.filter(l => ORDER_TIME.includes(l.source));
                const col0 = ORDER_STEP.filter(n => linksStepTime.some(l => l.source === n));
                const col1 = ORDER_TIME.filter(n => linksStepTime.some(l => l.target === n) || linksTimeNilai.some(l => l.source === n));
                const rightSet = [...new Set(linksTimeNilai.map(l => l.target))];
                const col2 = ['20','19','18','17','16','15','14','13','12','11','10','9','8','7','6','5','4','3','2','1'].filter(n => rightSet.includes(n));
                const VW = 600, nW = 10, PT = 45, PB = 20, GAP = 4, ML = 80, MR = 40;
                const xC = [ML, VW / 2 - nW / 2, VW - MR - nW - 20];
                const H  = Math.max(320, Math.max(col0.length, col1.length, col2.length) * 36 + PT + PB);
                const flowOut0 = n => linksStepTime.filter(l => l.source === n).reduce((s, l) => s + l.value, 0);
                const flowMid  = n => Math.max(linksStepTime.filter(l => l.target === n).reduce((s, l) => s + l.value, 0), linksTimeNilai.filter(l => l.source === n).reduce((s, l) => s + l.value, 0));
                const flowIn2  = n => linksTimeNilai.filter(l => l.target === n).reduce((s, l) => s + l.value, 0);
                const pos0 = layoutCol(col0, xC[0], flowOut0, H, GAP, PT, PB);
                const pos1 = layoutCol(col1, xC[1], flowMid,  H, GAP, PT, PB);
                const pos2 = layoutCol(col2, xC[2], flowIn2,  H, GAP, PT, PB);
                const allPos = { ...pos0, ...pos1, ...pos2 };
                const svg = makeSVG(VW, H);
                const offR = {}, offL = {};
                Object.keys(allPos).forEach(n => { offR[n] = 0; offL[n] = 0; });
                const mkFn = (arr, side) => n => arr.filter(l => l[side] === n).reduce((s, l) => s + l.value, 0) || 1;
                linksStepTime.forEach(lk  => drawBand(svg, lk, allPos, offR, offL, mkFn(linksStepTime,  'source'), mkFn(linksStepTime,  'target'), CLR_STEP[lk.source] || '#888', nW, tabKey, target));
                linksTimeNilai.forEach(lk => drawBand(svg, lk, allPos, offR, offL, mkFn(linksTimeNilai, 'source'), mkFn(linksTimeNilai, 'target'), CLR_TIME[lk.source] || '#888', nW, tabKey, target));
                col0.forEach(n => { drawNode(svg, pos0[n], nW, CLR_STEP[n] || '#888'); drawLabel(svg, pos0[n].x - 6, pos0[n].y + pos0[n].h / 2, n, CLR_STEP[n] || '#64748b'); });
                col2.forEach(n => { drawNode(svg, pos2[n], nW, CLR_NILAI[n] || '#888'); drawLabel(svg, pos2[n].x + nW + 6, pos2[n].y + pos2[n].h / 2, n, CLR_NILAI[n] || '#64748b', 'start'); });
                col1.forEach(n => {
                    const p = pos1[n];
                    drawNode(svg, p, nW, CLR_TIME[n] || '#888');
                    const bw = 72, bh = 14, bx = p.x + nW / 2 - bw / 2, by = p.y - bh - 4;
                    const bg = document.createElementNS(NS, 'rect');
                    bg.setAttribute('x', bx); bg.setAttribute('y', by); bg.setAttribute('width', bw); bg.setAttribute('height', bh);
                    bg.setAttribute('rx', 4); bg.setAttribute('fill', CLR_TIME[n] || '#888'); bg.setAttribute('fill-opacity', '0.15');
                    svg.appendChild(bg);
                    const t = document.createElementNS(NS, 'text');
                    t.setAttribute('x', p.x + nW / 2); t.setAttribute('y', by + bh / 2);
                    t.setAttribute('dominant-baseline', 'central'); t.setAttribute('text-anchor', 'middle');
                    t.setAttribute('font-size', '8'); t.setAttribute('font-weight', '700');
                    t.setAttribute('fill', CLR_TIME[n] || '#64748b'); t.setAttribute('font-family', 'Inter,sans-serif');
                    t.textContent = n;
                    svg.appendChild(t);
                });
                drawColHeader(svg, xC[0] + nW / 2, 20, 'Rentang Step');
                drawColHeader(svg, xC[1] + nW / 2, 20, 'Rentang Waktu');
                drawColHeader(svg, xC[2] + nW / 2, 20, 'Nilai Post Test');
                target.innerHTML = '';
                target.appendChild(svg);
            }

            function renderSankeyPreMidPost(tabKey, target) {
                clearTooltips(target);
                const links = (SANKEY_DATASETS[tabKey] || []).filter(l => l.value > 0);
                if (!links.length) {
                    target.innerHTML = '<p style="text-align:center;color:var(--muted);padding:48px;font-size:13px;">{{ __('Belum ada data') }}</p>';
                    return;
                }
                const isBehavior  = tabKey === 'pre-behavior-post';
                const ORDER_MID   = isBehavior ? ['Ideal','Normal','Gaming','Struggling'] : SUMPOIN_NODE_ORDER;
                const CLR_MID     = isBehavior ? CLR_BEHAVIOR : CLR_SUMPOIN;
                const midLabel    = isBehavior ? 'Behavior' : 'Sum Poin';
                const midSet      = new Set(ORDER_MID);
                const linksPreMidRaw  = links.filter(l => midSet.has(l.target));
                const linksMidPostRaw = links.filter(l => midSet.has(l.source));
                const linksPreMid  = linksPreMidRaw.map(l  => ({ ...l, source: `pre_${l.source}`  }));
                const linksMidPost = linksMidPostRaw.map(l => ({ ...l, target: `post_${l.target}` }));
                const leftRaw  = new Set(linksPreMidRaw.map(l  => l.source));
                const rightRaw = new Set(linksMidPostRaw.map(l => l.target));
                const col0 = ['20','19','18','17','16','15','14','13','12','11','10','9','8','7','6','5','4','3','2','1'].filter(n => leftRaw.has(n));
                const col1 = ORDER_MID.filter(n => linksPreMidRaw.some(l => l.target === n) || linksMidPostRaw.some(l => l.source === n));
                const col2 = ['20','19','18','17','16','15','14','13','12','11','10','9','8','7','6','5','4','3','2','1'].filter(n => rightRaw.has(n));
                const VW = 600, nW = 10, PT = 45, PB = 20, GAP = 4, ML = 80, MR = 40;
                const xC = [ML, VW / 2 - nW / 2, VW - MR - nW - 20];
                const H  = Math.max(400, Math.max(col0.length, col1.length, col2.length) * 36 + PT + PB);
                const flowOut0 = n => linksPreMidRaw.filter(l  => l.source === n).reduce((s, l) => s + l.value, 0);
                const flowMid  = n => Math.max(linksPreMidRaw.filter(l => l.target === n).reduce((s, l) => s + l.value, 0), linksMidPostRaw.filter(l => l.source === n).reduce((s, l) => s + l.value, 0));
                const flowIn2  = n => linksMidPostRaw.filter(l => l.target === n).reduce((s, l) => s + l.value, 0);
                const pos0 = layoutCol(col0, xC[0], flowOut0, H, GAP, PT, PB);
                const pos1 = layoutCol(col1, xC[1], flowMid,  H, GAP, PT, PB);
                const pos2 = layoutCol(col2, xC[2], flowIn2,  H, GAP, PT, PB);
                const allPos = {};
                Object.entries(pos0).forEach(([k, v]) => allPos[`pre_${k}`]  = v);
                Object.entries(pos1).forEach(([k, v]) => allPos[k]           = v);
                Object.entries(pos2).forEach(([k, v]) => allPos[`post_${k}`] = v);
                const svg = makeSVG(VW, H);
                const offR = {}, offL = {};
                Object.keys(allPos).forEach(n => { offR[n] = 0; offL[n] = 0; });
                const mkFn = (arr, side) => n => arr.filter(l => l[side] === n).reduce((s, l) => s + l.value, 0) || 1;
                linksPreMid.forEach(lk  => drawBand(svg, lk, allPos, offR, offL, mkFn(linksPreMid,  'source'), mkFn(linksPreMid,  'target'), CLR_NILAI[lk.source.replace('pre_', '')] || '#888', nW, tabKey, target));
                linksMidPost.forEach(lk => drawBand(svg, lk, allPos, offR, offL, mkFn(linksMidPost, 'source'), mkFn(linksMidPost, 'target'), CLR_MID[lk.source] || '#888', nW, tabKey, target));
                col0.forEach(n => { drawNode(svg, pos0[n], nW, CLR_NILAI[n] || '#888'); drawLabel(svg, pos0[n].x - 6, pos0[n].y + pos0[n].h / 2, n, CLR_NILAI[n] || '#64748b'); });
                col2.forEach(n => { drawNode(svg, pos2[n], nW, CLR_NILAI[n] || '#888'); drawLabel(svg, pos2[n].x + nW + 6, pos2[n].y + pos2[n].h / 2, n, CLR_NILAI[n] || '#64748b', 'start'); });
                col1.forEach(n => {
                    const p     = pos1[n];
                    const label = isBehavior ? n : `Poin ${n}`;
                    drawNode(svg, p, nW, CLR_MID[n] || '#888');
                    const bw = isBehavior ? 86 : 56, bh = 14, bx = p.x + nW / 2 - bw / 2, by = p.y - bh - 4;
                    const bg = document.createElementNS(NS, 'rect');
                    bg.setAttribute('x', bx); bg.setAttribute('y', by); bg.setAttribute('width', bw); bg.setAttribute('height', bh);
                    bg.setAttribute('rx', 4); bg.setAttribute('fill', CLR_MID[n] || '#888'); bg.setAttribute('fill-opacity', '0.15');
                    svg.appendChild(bg);
                    const t = document.createElementNS(NS, 'text');
                    t.setAttribute('x', p.x + nW / 2); t.setAttribute('y', by + bh / 2);
                    t.setAttribute('dominant-baseline', 'central'); t.setAttribute('text-anchor', 'middle');
                    t.setAttribute('font-size', '8'); t.setAttribute('font-weight', '700');
                    t.setAttribute('fill', CLR_MID[n] || '#64748b'); t.setAttribute('font-family', 'Inter,sans-serif');
                    t.textContent = label;
                    svg.appendChild(t);
                });
                drawColHeader(svg, xC[0] + nW / 2, 20, 'Nilai Pre Test');
                drawColHeader(svg, xC[1] + nW / 2, 20, midLabel);
                drawColHeader(svg, xC[2] + nW / 2, 20, 'Nilai Post Test');
                target.innerHTML = '';
                target.appendChild(svg);
            }

            function renderAuto(tabKey, target) {
                if (!target) return;
                if (tabKey === 'step-time-post') renderSankey3Col(tabKey, target);
                else if (tabKey === 'pre-behavior-post' || tabKey === 'pre-sumpoin-post') renderSankeyPreMidPost(tabKey, target);
                else renderSankey2Col(tabKey, target);
            }

            window.openSankeyModal = function(source, target, tabKey) {
                const modal   = document.getElementById('sankeyModal'),
                      title   = document.getElementById('sankeyModalTitle'),
                      sub     = document.getElementById('sankeyModalSub'),
                      loading = document.getElementById('sankeyModalLoading'),
                      content = document.getElementById('sankeyModalContent'),
                      empty   = document.getElementById('sankeyModalEmpty'),
                      tbody   = document.getElementById('sankeyModalBody'),
                      thead   = document.getElementById('sankeyModalThead');
                const srcDisplay = source.replace(/^pre_|^post_/, ''),
                      tgtDisplay = target.replace(/^pre_|^post_/, '');
                title.textContent = `${srcDisplay}  →  ${tgtDisplay}`;
                sub.textContent   = [activeKelas ? `Kelas: ${activeKelas}` : '', activeMaterialId ? `Material: ${activeMaterialName}` : ''].filter(Boolean).join(' · ') || 'Semua Kelas & Material';
                loading.style.display = 'block';
                content.style.display = 'none';
                empty.style.display   = 'none';
                tbody.innerHTML = '';
                modal.style.display   = 'flex';
                const isPreMidPost = tabKey === 'pre-behavior-post' || tabKey === 'pre-sumpoin-post';
                const isBehavior   = tabKey === 'pre-behavior-post';
                if (thead) {
                    if (isPreMidPost) {
                        const midColLabel = isBehavior ? 'Behavior' : 'Sum Poin';
                        thead.innerHTML = `<tr><th>#</th><th>Nama</th><th>Kelas</th><th style="text-align:center">Pre Test</th><th style="text-align:center">${midColLabel}</th><th style="text-align:center">Post Test</th></tr>`;
                    } else {
                        thead.innerHTML = `<tr><th>#</th><th>Nama</th><th>Kelas</th><th style="text-align:center">Total Step</th><th style="text-align:center">Avg Waktu</th><th style="text-align:center">Nilai</th></tr>`;
                    }
                }
                let sideParam = '';
                if (tabKey === 'pre-sumpoin-post') {
                    if (SUMPOIN_NODES_SET.has(tgtDisplay)) sideParam = '&side=left';
                    else if (SUMPOIN_NODES_SET.has(srcDisplay)) sideParam = '&side=right';
                }
                const url = `${PYTHON_BASE}/api/sankey-detail?source=${encodeURIComponent(srcDisplay)}&target=${encodeURIComponent(tgtDisplay)}&tab=${encodeURIComponent(tabKey)}${kelasParam()}${matParam()}${sideParam}`;
                fetch(url).then(r => r.json()).then(data => {
                    loading.style.display = 'none';
                    if (!data.peserta || !data.peserta.length) { empty.style.display = 'block'; return; }
                    const nilaiColors    = { '1':'#E24B4A','2':'#E55B3A','3':'#EF7A30','4':'#F0963A','5':'#EFB027','6':'#D4C030','7':'#9BBF3A','8':'#5DB84A','9':'#2DAF6A','10':'#1D9E75','11':'#7DBF40','12':'#5DB84A','13':'#45B855','14':'#2DAF6A','15':'#1DAF82','16':'#1DA898','17':'#1D9EA8','18':'#1D8FA8','19':'#1D7FA8','20':'#1D6EA8' };
                    const behaviorColors = { 'Ideal':'#1D9E75','Normal':'#7F77DD','Gaming':'#EF9F27','Struggling':'#D85A30' };
                    data.peserta.forEach((p, i) => {
                        const tr = document.createElement('tr');
                        tr.style.borderBottom = '1px solid #f3f4f6';
                        if (isPreMidPost) {
                            const preClr  = nilaiColors[String(p.pre_test)]  || '#64748b';
                            const postClr = nilaiColors[String(p.post_test)] || '#64748b';
                            let midCell = '';
                            if (isBehavior) {
                                const bClr = behaviorColors[p.behavior] || '#64748b';
                                midCell = `<td style="text-align:center"><span style="background:${bClr}22;color:${bClr};font-weight:700;padding:2px 8px;border-radius:20px;font-size:12px;">${p.behavior??'-'}</span></td>`;
                            } else {
                                const spVal = (p.sum_poin != null && p.sum_poin !== '') ? parseFloat(p.sum_poin).toFixed(2) : '-';
                                midCell = `<td style="text-align:center;color:#1e3a8a;font-weight:700;font-size:13px;">${spVal}</td>`;
                            }
                            tr.innerHTML = `<td style="color:var(--muted)">${i+1}</td><td style="font-weight:600">${p.nama}</td><td style="color:var(--muted)">${p.kelas??'-'}</td><td style="text-align:center"><span style="background:${preClr}22;color:${preClr};font-weight:700;padding:2px 8px;border-radius:20px;font-size:12px;">${p.pre_test??'-'}</span></td>${midCell}<td style="text-align:center"><span style="background:${postClr}22;color:${postClr};font-weight:700;padding:2px 8px;border-radius:20px;font-size:12px;">${p.post_test??'-'}</span></td>`;
                        } else {
                            const clr = nilaiColors[String(p.nilai)] || '#64748b';
                            tr.innerHTML = `<td style="color:var(--muted)">${i+1}</td><td style="font-weight:600">${p.nama}</td><td style="color:var(--muted)">${p.kelas??'-'}</td><td style="text-align:center;color:var(--muted)">${p.total_step}</td><td style="text-align:center;color:var(--muted)">${p.avg_waktu}</td><td style="text-align:center"><span style="background:${clr}22;color:${clr};font-weight:700;padding:2px 8px;border-radius:20px;font-size:12px;">${p.nilai}</span></td>`;
                        }
                        tbody.appendChild(tr);
                    });
                    const tfooter = document.createElement('tr');
                    tfooter.innerHTML = `<td colspan="6" style="padding:8px 12px;text-align:right;font-size:12px;color:var(--muted);border-top:2px solid var(--border);">Total <b style="color:var(--text)">${data.total}</b> peserta</td>`;
                    tbody.appendChild(tfooter);
                    content.style.display = 'block';
                }).catch(() => {
                    loading.style.display = 'none';
                    empty.style.display   = 'block';
                    empty.textContent     = 'Gagal memuat data.';
                });
            };
            window.closeSankeyModal = function() { document.getElementById('sankeyModal').style.display = 'none'; };
            document.getElementById('sankeyModal').addEventListener('click', function(e) { if (e.target === this) closeSankeyModal(); });

            /* ── REGRESI RENDER ── */
            function calcRegression(pts) {
                const n  = pts.length;
                const mx = pts.reduce((s, p) => s + p.x, 0) / n,
                      my = pts.reduce((s, p) => s + p.y, 0) / n;
                let num = 0, den = 0;
                pts.forEach(p => { num += (p.x - mx) * (p.y - my); den += (p.x - mx) ** 2; });
                const slope     = den === 0 ? 0 : num / den,
                      intercept = my - slope * mx;
                const ssTot = pts.reduce((s, p) => s + (p.y - my) ** 2, 0);
                const ssRes = pts.reduce((s, p) => s + (p.y - (slope * p.x + intercept)) ** 2, 0);
                const r2    = ssTot === 0 ? 0 : 1 - ssRes / ssTot;
                const mae   = pts.reduce((s, p) => s + Math.abs(p.y - (slope * p.x + intercept)), 0) / n;
                const acc   = Math.max(0, (1 - mae / (my || 1)) * 100);
                return { slope, intercept, r2, mae, acc };
            }

            function buildPoints(axis, data) {
                return (data || []).map(d => ({
                    x: axis === 'step' ? (parseInt(d.total_step) || 0) : (parseFloat(d.avg_waktu_detik) || 0),
                    y: parseFloat(d.sum_poin) || 0,
                    nama: d.nama || '', level: d.level || '-'
                })).filter(p => p.x > 0 && p.y > 0);
            }

            function renderReg(axis) {
                const pts = buildPoints(axis, regRawData);
                const el  = document.getElementById('vizRegNilaiChart');
                if (!el || pts.length < 2) {
                    ['viz-r2-n','viz-acc-n','viz-mae-n','viz-eq-n'].forEach(id => {
                        const e = document.getElementById(id);
                        if (e) e.textContent = 'Data tidak cukup';
                    });
                    return;
                }
                const reg = calcRegression(pts);
                const { slope, intercept } = reg;
                const minX = Math.min(...pts.map(p => p.x)), maxX = Math.max(...pts.map(p => p.x));
                const xLabel = axis === 'step' ? '{{ __('Total Step') }}' : '{{ __('Rata-rata Waktu (detik)') }}';
                document.getElementById('viz-r2-n').textContent  = reg.r2.toFixed(4);
                document.getElementById('viz-acc-n').textContent = reg.acc.toFixed(1) + '%';
                document.getElementById('viz-mae-n').textContent = reg.mae.toFixed(4);
                document.getElementById('viz-eq-n').textContent  = `y = ${slope.toFixed(4)}·x + ${intercept.toFixed(4)}`;
                const sl = document.getElementById('viz-sim-n-val');
                const interpCfg = [
                    { max: 2,        bg: '#fee2e2', color: '#991b1b', label: '{{ __('Sum Poin sangat rendah') }}'          },
                    { max: 4,        bg: '#fef3c7', color: '#92400e', label: '{{ __('Sum Poin di bawah rata-rata') }}'      },
                    { max: 6,        bg: '#e0e7ff', color: '#3730a3', label: '{{ __('Sum Poin cukup baik') }}'              },
                    { max: Infinity, bg: '#d1fae5', color: '#065f46', label: '{{ __('Sum Poin tinggi — performa baik') }}' },
                ];
                if (sl) {
                    sl.min   = Math.max(1, Math.floor(minX));
                    sl.max   = Math.ceil(maxX);
                    sl.value = Math.round((minX + maxX) / 2);
                }
                document.getElementById('viz-sim-n-label').textContent = axis === 'step'
                    ? '{{ __('Total Step') }}' : '{{ __('Rata-rata Waktu (detik)') }}';

                function doSim() {
                    const val  = parseFloat(sl.value);
                    document.getElementById('viz-sim-n-display').textContent = axis === 'step' ? val : val + 's';
                    const pred = Math.max(0, slope * val + intercept);
                    document.getElementById('viz-pred-n-val').textContent     = pred.toFixed(2);
                    document.getElementById('viz-pred-n-pct').textContent     = `≈ ${((pred/8)*100).toFixed(1)}%`;
                    document.getElementById('viz-pred-n-formula').textContent = `${slope.toFixed(4)} × ${val} + ${intercept.toFixed(4)}`;
                    const cat = interpCfg.find(c => pred <= c.max) || interpCfg[interpCfg.length - 1];
                    const box = document.getElementById('viz-pred-n-interp');
                    box.textContent       = cat.label;
                    box.style.background  = cat.bg;
                    box.style.color       = cat.color;
                }
                if (sl) {
                    sl.removeEventListener('input', sl._handler || (() => {}));
                    sl._handler = doSim;
                    sl.addEventListener('input', doSim);
                    doSim();
                }
                if (regChartInst) { regChartInst.destroy(); regChartInst = null; }
                regChartInst = new Chart(el, {
                    data: {
                        datasets: [
                            {
                                type: 'scatter', label: 'Aktual',
                                data: pts, backgroundColor: '#4361ee',
                                pointRadius: 3.5, pointHoverRadius: 6
                            },
                            {
                                type: 'line', label: 'Regresi',
                                data: [
                                    { x: minX, y: parseFloat((slope * minX + intercept).toFixed(6)) },
                                    { x: maxX, y: parseFloat((slope * maxX + intercept).toFixed(6)) }
                                ],
                                borderColor: '#e74c3c', borderWidth: 2,
                                pointRadius: 0, tension: 0, fill: false
                            }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                filter: i => i.datasetIndex === 0,
                                callbacks: { label: ctx => [` ${ctx.raw.nama} (${ctx.raw.level})`, ` ${xLabel}: ${ctx.parsed.x}  |  Sum Poin: ${ctx.parsed.y.toFixed(4)}`] }
                            }
                        },
                        scales: {
                            x: { type: 'linear', title: { display: true, text: xLabel, font: { size: 10 } }, grid: { color: 'rgba(0,0,0,.04)' } },
                            y: { title: { display: true, text: 'Sum Poin', font: { size: 10 } }, min: 0, max: 8, grid: { color: 'rgba(0,0,0,.04)' }, ticks: { callback: v => v.toFixed(1) } }
                        }
                    }
                });
            }

            /* ── DOM READY ── */
            document.addEventListener('DOMContentLoaded', function() {
                loadMaterialChips();

                // Dropdown kelas: mulai disabled
                (function() {
                    const kelasSel = document.getElementById('select-kelas');
                    if (kelasSel) {
                        kelasSel.innerHTML = '';
                        kelasSel.disabled  = true;
                        const opt = document.createElement('option');
                        opt.value       = '';
                        opt.textContent = '{{ __('Pilih Materi Dahulu') }}';
                        kelasSel.appendChild(opt);
                    }
                })();

                // Pie chart init
                (function() {
                    const el  = document.getElementById('vizPieKategori');
                    const raw = @json($vizKategoriPeserta);
                    if (!el || !raw) return;
                    const katColors = { 'Ideal':'#10b981','Normal':'#d1fae5','Gaming':'#fef3c7','Struggling':'#ef4444' };
                    const labels = Object.keys(raw).filter(k => raw[k].jumlah > 0);
                    const values = labels.map(k => raw[k].jumlah);
                    const colors = labels.map(k => katColors[k] || '#888');
                    const total  = values.reduce((a, b) => a + b, 0) || 1;
                    const legEl  = document.getElementById('kat-legend');
                    if (legEl) legEl.innerHTML = labels.map((l, i) =>
                        `<span style="display:flex;align-items:center;gap:4px;background:var(--bg);padding:3px 10px;border-radius:99px;border:1px solid var(--border);font-size:11px;font-weight:700;"><span style="width:8px;height:8px;border-radius:50%;background:${colors[i]};display:inline-block;"></span>${l} <span style="color:${colors[i]}">${values[i]}</span><span style="color:var(--muted);font-weight:400;">(${Math.round(values[i]/total*100)}%)</span></span>`
                    ).join('');
                    PIE_CHART_INST = new Chart(el, {
                        type: 'doughnut',
                        data: { labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }] },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '60%',
                            plugins: {
                                legend: { display: false },
                                tooltip: { callbacks: { label: ctx => [` ${ctx.parsed} peserta (${Math.round(ctx.parsed/total*100)}%)`] } }
                            },
                            animation: { duration: 700 }
                        }
                    });
                })();

                renderBarNilaiKelas(@json($vizNilaiPerKelas));

                const container2 = document.getElementById('vizSankey2');
                if (container2) renderAuto(activeTab2, container2);

                const LABELS2 = {
                    'step-post'         : 'Step → Post Test',
                    'time-post'         : 'Waktu → Post Test',
                    'step-time-post'    : 'Step → Waktu → Post Test',
                    'pre-behavior-post' : 'Pre → Behavior → Post',
                    'pre-sumpoin-post'  : 'Pre → Sum Poin → Post'
                };
                const LEGENDS2 = {
                    'step-post'         : [{ c:'#7F77DD',l:'1–10 step' },{ c:'#1D9E75',l:'11–50 step' },{ c:'#EF9F27',l:'51–100 step' },{ c:'#D85A30',l:'100+ step' }],
                    'time-post'         : [{ c:'#7F77DD',l:'< 30 dtk' },{ c:'#1D9E75',l:'30–60 dtk' },{ c:'#EF9F27',l:'61–120 dtk' },{ c:'#D85A30',l:'> 120 dtk' }],
                    'step-time-post'    : [{ c:'#7F77DD',l:'1–10 step' },{ c:'#1D9E75',l:'11–50 step' },{ c:'#EF9F27',l:'51–100 step' },{ c:'#D85A30',l:'100+ step' }],
                    'pre-behavior-post' : [{ c:'#1D9E75',l:'Ideal' },{ c:'#7F77DD',l:'Normal' },{ c:'#EF9F27',l:'Gaming' },{ c:'#D85A30',l:'Struggling' }],
                    'pre-sumpoin-post'  : [{ c:'#1e3a8a',l:'Poin 7–8' },{ c:'#1d4ed8',l:'Poin 5–6' },{ c:'#3b82f6',l:'Poin 3–4' },{ c:'#93c5fd',l:'Poin 1–2' }]
                };

                document.querySelectorAll('.sankey-tab2').forEach(btn => {
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('.sankey-tab2').forEach(b => b.classList.remove('on'));
                        this.classList.add('on');
                        activeTab2 = this.dataset.tab;
                        const labelEl = document.getElementById('snk2-active-label');
                        if (labelEl) labelEl.textContent = LABELS2[activeTab2] || activeTab2;
                        const legEl = document.getElementById('snk2-legend');
                        if (legEl) legEl.innerHTML = (LEGENDS2[activeTab2] || []).map(({ c, l }) =>
                            `<div class="snk-legend-row"><span class="snk-legend-dot" style="background:${c};"></span>${l}</div>`
                        ).join('');
                        renderAuto(activeTab2, container2);
                    });
                });

                renderReg(activeAxis);
                document.querySelectorAll('.reg-axis-tab').forEach(btn => {
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('.reg-axis-tab').forEach(b => b.classList.remove('on'));
                        this.classList.add('on');
                        activeAxis = this.dataset.axis;
                        renderReg(activeAxis);
                    });
                });

                document.querySelectorAll('.kmeans-k-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('.kmeans-k-btn').forEach(b => b.classList.remove('on'));
                        this.classList.add('on');
                        activeK = parseInt(this.dataset.k);
                        fetchClustering(activeK);
                    });
                });
                document.getElementById('kmeans-axis-x')?.addEventListener('change', function() {
                    activeAxisX = this.value;
                    if (lastData) renderScatter(lastData);
                });
                document.getElementById('kmeans-axis-y')?.addEventListener('change', function() {
                    activeAxisY = this.value;
                    if (lastData) renderScatter(lastData);
                });

                const initKmeans = @json($vizKmeans ?? []);
                if (initKmeans && initKmeans.status === 'success') {
                    lastData = initKmeans;
                    document.getElementById('kmeans-wrap').style.display = 'block';
                    renderAllKmeans(initKmeans);
                } else {
                    fetchClustering(activeK);
                }

                // Step dist donut
                const distEl = document.getElementById('stepDistChart');
                if (distEl) {
                    const distData = @json($totalStepDistribusi);
                    if (distData && distData.length) {
                        perfChartInst = new Chart(distEl, {
                            type: 'doughnut',
                            data: {
                                labels: distData.map(d => d.rentang),
                                datasets: [{ data: distData.map(d => d.jumlah_user), backgroundColor: ['#e0e7ff','#c7d2fe','#a5b4fc','#6366f1','#4f46e5','#3730a3'], borderWidth: 2, borderColor: '#fff' }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } },
                                    tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed} user` } }
                                },
                                cutout: '65%'
                            }
                        });
                    }
                }

                window.filterStepTable = function(q) {
                    const rows  = document.querySelectorAll('#stepTableBody tr');
                    const query = q.toLowerCase().trim();
                    rows.forEach(tr => { tr.style.display = tr.innerText.toLowerCase().includes(query) ? '' : 'none'; });
                };

                // Clock
                (function() {
                    const hari  = ['{{ __('Minggu') }}','{{ __('Senin') }}','{{ __('Selasa') }}','{{ __('Rabu') }}','{{ __('Kamis') }}','{{ __('Jumat') }}','{{ __('Sabtu') }}'];
                    const bulan = ['Jan','Feb','Mar','Apr','{{ __('Mei') }}','Jun','Jul','{{ __('Agu') }}','Sep','{{ __('Okt') }}','Nov','{{ __('Des') }}'];
                    function tick() {
                        const now = new Date();
                        const el  = document.getElementById('cal-date');
                        if (el) el.textContent = `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}`;
                    }
                    tick();
                    setInterval(tick, 1000);
                })();

                refreshPerforma();
            });
        </script>
    @endif
@endsection

<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
if (!usuario_logado()) {
    header('Location: login.php');
    exit;
}
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Calendário — Colégio Santa Maria</title>
    <meta name="csrf" content="<?= e($_SESSION['csrf']) ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Nunito:wght@500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --bg: #FBE9BF;
        --bg-shadow-tint: #FFF1CC;
        --surface: #FFF9EA;
        --surface-hover: #FFF0C4;
        --surface-soft: rgba(255, 244, 210, 0.7);
        --field: #FFFDF6;
        --border: rgba(143, 70, 28, 0.18);
        --border-strong: rgba(143, 70, 28, 0.42);
        --text: #3A1D10;
        --text-muted: #7D4E35;
        --text-subtle: #8F664D;
        --yellow: #FFD21F;
        --yellow-deep: #F6B200;
        --green: #0B7A43;
        --copper: #A4461B;
        --rose: #C22F4E;
        --rose-hover: #A92441;
        --gold: #C8901A;
        --light: rgba(255, 252, 235, 0.75);
        --lattice: rgba(150, 90, 20, 0.07);
        --radius: 24px;
        --radius-sm: 999px;
        --shadow-soft: 0 18px 40px rgba(122, 68, 14, 0.18);
        --shadow-hover: 0 8px 20px rgba(122, 68, 14, 0.18);
        --shadow-modal: 0 28px 70px rgba(58, 29, 16, 0.4);
        color-scheme: light;
      }

      /* Noite: os mesmos tons, para editar no escuro */
      :root[data-theme='night'] {
        --bg: #1C100A;
        --bg-shadow-tint: #38210F;
        --surface: #27170E;
        --surface-hover: #3A2413;
        --surface-soft: rgba(58, 34, 18, 0.55);
        --field: #1C100A;
        --border: rgba(255, 205, 120, 0.18);
        --border-strong: rgba(255, 205, 120, 0.42);
        --text: #FFF1D6;
        --text-muted: #E0B58A;
        --text-subtle: #B8906E;
        --green: #5CCB8C;
        --copper: #F08A52;
        --light: rgba(255, 170, 50, 0.16);
        --lattice: rgba(255, 190, 90, 0.04);
        --shadow-soft: 0 18px 40px rgba(0, 0, 0, 0.45);
        color-scheme: dark;
      }

      * { box-sizing: border-box; }

      html, body { margin: 0; min-height: 100%; }

      body {
        background-color: var(--bg);
        /* luz da janela e sombra da grade na parede */
        background-image:
          radial-gradient(ellipse 70% 55% at 12% 0%, var(--light), transparent 70%),
          radial-gradient(ellipse 60% 50% at 100% 100%, rgba(214, 112, 30, 0.28), transparent 70%),
          repeating-linear-gradient(58deg, transparent 0 110px, var(--lattice) 122px 140px, transparent 152px 190px),
          repeating-linear-gradient(-58deg, transparent 0 110px, var(--lattice) 122px 140px, transparent 152px 190px);
        background-attachment: fixed;
        color: var(--text);
        font-family: 'Nunito', system-ui, -apple-system, sans-serif;
        -webkit-font-smoothing: antialiased;
        line-height: 1.5;
      }

      button, input, select, textarea { font-family: inherit; color: inherit; }
      button { cursor: pointer; border: none; background: none; }
      button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
        outline: 3px solid var(--green);
        outline-offset: 2px;
      }

      .app-shell {
        max-width: 1180px;
        margin: 0 auto;
        padding: 20px clamp(12px, 3vw, 30px) 36px;
        min-height: 100dvh;
        display: flex;
        flex-direction: column;
        gap: 18px;
      }

      /* Cabeçalho: camisa amarela com gola verde */
      .app-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 22px;
        border-radius: var(--radius);
        background:
          repeating-linear-gradient(0deg, transparent 0 5px, rgba(190, 110, 0, 0.07) 5px 7px),
          linear-gradient(115deg, #FFE04A, var(--yellow) 45%, var(--yellow-deep));
        border: 7px solid #0B7A43;
        box-shadow: var(--shadow-soft);
        color: #3A1D10;
      }

      .brand-group { display: flex; align-items: center; gap: 14px; }

      .rose-dome-badge {
        width: 56px;
        height: 56px;
        border-radius: 999px;
        background: #FFF9EA;
        border: 2px solid #C8901A;
        box-shadow: 0 0 0 4px rgba(255, 249, 234, 0.55);
        display: grid;
        place-items: center;
        flex-shrink: 0;
      }
      .rose-dome-badge svg { width: 38px; height: 38px; }

      .brand-text { display: flex; flex-direction: column; }
      .brand-title-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

      .app-title {
        margin: 0;
        font-family: 'Fraunces', Georgia, serif;
        font-size: clamp(1.45rem, 4vw, 2rem);
        font-weight: 700;
        line-height: 1.15;
      }

      .starlight-dots { color: #0B7A43; font-size: 0.8rem; letter-spacing: 3px; }
      .app-subtitle { margin: 2px 0 0; font-size: 0.88rem; font-weight: 600; color: #5E2F14; }

      .header-actions, .controls-bar, .date-nav { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
      .controls-bar { justify-content: space-between; gap: 12px; }

      .current-label {
        margin: 0 8px;
        min-width: 176px;
        font-family: 'Fraunces', Georgia, serif;
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--copper);
      }
      .current-label::first-letter { text-transform: uppercase; }

      .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 17px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background-color: var(--surface);
        color: var(--text);
        font-size: 0.86rem;
        font-weight: 700;
        white-space: nowrap;
        transition: background-color 0.2s, border-color 0.2s, box-shadow 0.2s;
      }
      .btn:hover { background-color: var(--surface-hover); border-color: var(--border-strong); box-shadow: var(--shadow-hover); }
      .btn-icon { min-width: 40px; padding: 9px 12px; }

      /* Botão principal com brilho de gloss */
      .btn-primary, .btn-primary:hover {
        border-color: transparent;
        color: #FFF8F0;
        background-image: linear-gradient(180deg, rgba(255, 255, 255, 0.32), rgba(255, 255, 255, 0) 52%);
      }
      .btn-primary { background-color: var(--rose); }
      .btn-primary:hover { background-color: var(--rose-hover); border-color: transparent; }

      .btn-alerts.is-active, .btn-alerts.is-active:hover { background-color: #0B7A43; border-color: #0B7A43; color: #FFF9EA; }
      .btn-danger { color: var(--rose); border-color: rgba(194, 47, 78, 0.5); }
      :root[data-theme='night'] .btn-danger { color: #FF96AC; }

      .view-switcher {
        display: inline-flex;
        padding: 4px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background-color: var(--surface);
      }
      .view-tab { padding: 6px 17px; border-radius: 999px; font-size: 0.85rem; font-weight: 700; color: var(--text-muted); }
      .view-tab:hover { color: var(--text); }
      .view-tab.is-active { background-color: #0B7A43; color: #FFF9EA; }

      .calendar-surface {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background-color: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-soft);
      }

      .weekdays-row { display: grid; grid-template-columns: repeat(7, 1fr); border-bottom: 2px solid var(--gold); background: var(--surface-soft); }
      .weekday-cell { padding: 11px 4px; text-align: center; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--copper); }

      .month-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); flex: 1; }
      .day-cell {
        min-height: 112px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        border-right: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        transition: background-color 0.2s;
      }
      .day-cell:nth-child(7n) { border-right: none; }
      .day-cell:hover { background-color: var(--surface-hover); }
      .day-cell.is-outside { background-color: var(--surface-soft); }
      .day-cell.is-outside .day-number { color: var(--text-subtle); font-weight: 500; }
      .day-cell-header { display: flex; justify-content: space-between; }
      .day-number { width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; font-size: 0.85rem; font-weight: 800; }

      .day-cell.is-today .day-number, .week-col.is-today .week-day-num {
        background: var(--yellow);
        color: #3A1D10;
        box-shadow: 0 0 0 2px #0B7A43;
      }

      .event-list-compact { display: flex; flex-direction: column; gap: 4px; }
      .event-pill, .week-card, .agenda-item {
        width: 100%;
        text-align: left;
        border: 1px solid var(--border);
        background-color: var(--bg-shadow-tint);
        transition: border-color 0.18s, box-shadow 0.18s;
      }
      .event-pill:hover, .week-card:hover, .agenda-item:hover { border-color: var(--gold); box-shadow: var(--shadow-hover); }
      .event-pill { display: flex; align-items: center; gap: 6px; overflow: hidden; padding: 4px 8px; border-radius: 999px; font-size: 0.74rem; font-weight: 700; }
      .cat-dot { width: 8px; height: 8px; border-radius: 999px; flex-shrink: 0; }
      .event-pill-time { flex-shrink: 0; color: var(--text-muted); font-variant-numeric: tabular-nums; }
      .event-pill-title { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
      .more-count { font-size: 0.72rem; font-weight: 700; color: var(--copper); padding-left: 6px; }

      .week-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); min-height: 450px; flex: 1; }
      .week-col { display: flex; flex-direction: column; min-width: 0; border-right: 1px solid var(--border); }
      .week-col:last-child { border-right: none; }
      .week-col-header { padding: 14px 10px; text-align: center; cursor: pointer; background: var(--surface-soft); border-bottom: 2px solid var(--gold); }
      .week-day-name { display: block; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--copper); }
      .week-day-num { display: inline-flex; align-items: center; justify-content: center; margin-top: 6px; width: 32px; height: 32px; border-radius: 999px; font-weight: 800; }
      .week-col-body { flex: 1; display: flex; flex-direction: column; gap: 8px; padding: 12px 8px; cursor: pointer; }
      .week-card { display: flex; flex-direction: column; gap: 4px; padding: 10px; border-radius: 14px; }
      .week-card-top { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; font-size: 0.73rem; color: var(--text-muted); }
      .week-card-title { font-size: 0.85rem; font-weight: 700; overflow-wrap: anywhere; }

      .agenda-view { padding: 22px; display: flex; flex-direction: column; gap: 22px; }
      .agenda-group { display: flex; flex-direction: column; gap: 10px; }
      .agenda-date-heading {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 6px;
        border-bottom: 2px dotted var(--gold);
        font-family: 'Fraunces', Georgia, serif;
        font-size: 1rem;
        color: var(--copper);
      }
      .agenda-date-heading > span:first-child::first-letter { text-transform: uppercase; }
      .today-badge { font-family: 'Nunito', sans-serif; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.08em; padding: 2px 9px; border-radius: 999px; background: var(--yellow); color: #3A1D10; }
      .agenda-item { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 18px; border-radius: 18px; }
      .agenda-item-left { flex: 1 1 240px; display: flex; gap: 14px; min-width: 0; }
      .agenda-time { min-width: 50px; font-weight: 800; color: var(--copper); font-variant-numeric: tabular-nums; }
      .agenda-details { min-width: 0; overflow-wrap: anywhere; }
      .agenda-title { font-weight: 800; }
      .agenda-note { font-size: 0.83rem; color: var(--text-muted); }
      .agenda-meta { display: flex; align-items: center; gap: 10px; font-size: 0.76rem; color: var(--text-muted); }
      .category-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; border: 1px solid var(--border); background: var(--surface); }
      .empty-state { padding: 54px 20px; text-align: center; color: var(--text-muted); }

      .app-footer { text-align: center; font-size: 0.8rem; font-weight: 700; color: var(--text-muted); }

      .modal-backdrop { position: fixed; inset: 0; z-index: 50; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(58, 29, 16, 0.55); backdrop-filter: blur(5px); }
      .modal-backdrop.is-open { display: flex; }
      .modal-card { width: 100%; max-width: 470px; max-height: calc(100dvh - 32px); overflow-y: auto; background: var(--surface); border: 5px solid #0B7A43; border-radius: var(--radius); box-shadow: var(--shadow-modal); }
      .modal-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: var(--yellow); color: #3A1D10; }
      .modal-title { margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: 1.2rem; }
      .modal-close { width: 34px; height: 34px; border-radius: 999px; font-size: 1.35rem; color: #3A1D10; }
      .modal-close:hover { background: rgba(255, 255, 255, 0.45); }
      .modal-body { padding: 20px; display: flex; flex-direction: column; gap: 14px; }
      .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
      .field { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
      .field label { font-size: 0.78rem; font-weight: 800; color: var(--text-muted); }
      .field input, .field select, .field textarea { width: 100%; padding: 10px 13px; border-radius: 14px; border: 1px solid var(--border); background: var(--field); color: var(--text); font-size: 0.9rem; }
      .field textarea { min-height: 78px; resize: vertical; }
      .modal-footer { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 20px; border-top: 1px solid var(--border); }
      .modal-footer-right { display: flex; gap: 8px; margin-left: auto; }

      .toast-container { position: fixed; right: 18px; bottom: 18px; z-index: 80; display: flex; flex-direction: column; gap: 10px; max-width: min(360px, calc(100vw - 36px)); }
      .toast { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 13px 16px; border-radius: 16px; background: var(--surface); border: 1px solid var(--border-strong); border-left: 6px solid var(--yellow-deep); box-shadow: var(--shadow-soft); }
      .toast-content { min-width: 0; }
      .toast-title { font-size: 0.86rem; font-weight: 800; color: var(--copper); }
      .toast-message { font-size: 0.83rem; overflow-wrap: anywhere; }
      .toast-close { color: var(--text-muted); font-size: 1.1rem; line-height: 1; }

      @media (max-width: 820px) {
        .week-grid { grid-template-columns: 1fr; }
        .week-col { border-right: none; border-bottom: 1px solid var(--border); }
        .week-col-header { display: flex; align-items: center; justify-content: space-between; text-align: left; }
        .week-day-num { margin-top: 0; }
      }

      @media (max-width: 640px) {
        .app-header { padding: 14px; border-width: 5px; }
        .day-cell { min-height: 78px; padding: 3px; }
        .event-pill-time, .event-pill .cat-dot { display: none; }
        .event-pill { padding: 2px 4px; font-size: 0.64rem; }
        .current-label { min-width: auto; width: 100%; margin: 0; }
        .form-row-2 { grid-template-columns: 1fr; }
      }

      /* ===== Rosa na redoma ===== */
      :root, :root[data-theme='night'] {
        --bg: #12162B; --bg-shadow-tint: #262B49; --surface: #1A1F38; --surface-hover: #2B3052;
        --surface-soft: rgba(10, 13, 30, 0.42); --field: #12162B;
        --border: rgba(255, 196, 110, 0.18); --border-strong: rgba(255, 196, 110, 0.48);
        --text: #FFF6E6; --text-muted: #D9C3AE; --text-subtle: #A89AA0;
        --yellow: #FFC65C; --yellow-deep: #F59A23; --green: #4F9D45; --copper: #FFB45A;
        --rose: #C9581A; --rose-hover: #AD4A12; --gold: #E89A34;
        --light: rgba(255, 166, 50, 0.34); --lattice: transparent; color-scheme: dark;
      }
      :root[data-theme='day'] {
        --bg: #E4DDEC; --bg-shadow-tint: #FFF0D8; --surface: #FFFAF2; --surface-hover: #FFEFD5;
        --surface-soft: rgba(228, 221, 236, 0.5); --field: #FFFDF8;
        --border: rgba(70, 52, 90, 0.17); --border-strong: rgba(70, 52, 90, 0.4);
        --text: #222644; --text-muted: #5F5670; --text-subtle: #7C7390;
        --green: #3F7F37; --copper: #A64B0E; --gold: #D4872A;
        --light: rgba(255, 184, 90, 0.45); color-scheme: light;
      }
      body {
        background-image:
          radial-gradient(circle 420px at 8% 4%, var(--light), transparent 70%),
          radial-gradient(ellipse 55% 45% at 100% 100%, rgba(150, 120, 190, 0.3), transparent 70%),
          radial-gradient(circle, rgba(255, 190, 80, 0.55) 1.3px, transparent 2px),
          radial-gradient(circle, rgba(255, 190, 80, 0.35) 1px, transparent 1.6px);
        background-size: auto, auto, 137px 149px, 89px 97px;
      }

      /* Cabeçalho: vidro da redoma com fio de luzinhas */
      .app-header {
        position: relative;
        border: 1px solid var(--border-strong);
        border-radius: 90px 90px 24px 24px;
        padding: 26px 34px 22px;
        color: var(--text);
        background:
          linear-gradient(100deg, transparent 6%, rgba(255, 255, 255, 0.14) 9%, transparent 13% 90%, rgba(255, 255, 255, 0.1) 93%, transparent 96%),
          radial-gradient(circle at 9% 55%, rgba(255, 170, 50, 0.45), transparent 34%),
          var(--surface);
      }
      .app-header::after {
        content: '';
        position: absolute;
        left: 60px; right: 40px; bottom: -4px; height: 7px;
        background: radial-gradient(circle, #FFF1B8 2px, rgba(255, 178, 50, 0.6) 3px, transparent 6px) 0 0 / 46px 7px repeat-x;
      }
      .app-subtitle { color: var(--text-muted); }
      .starlight-dots { color: var(--gold); }
      .rose-dome-badge {
        width: 66px; height: 82px; border-radius: 34px 34px 10px 10px;
        border: 1px solid rgba(255, 240, 215, 0.6); border-bottom: 5px solid #C98A45;
        background: radial-gradient(circle at 40% 38%, rgba(255, 180, 60, 0.75), rgba(255, 160, 40, 0.08) 70%);
        box-shadow: 0 0 28px rgba(255, 164, 45, 0.45);
      }
      .rose-dome-badge svg { width: 54px; height: 72px; }

      .weekdays-row, .week-col-header { border-bottom-color: var(--border-strong); }
      .view-tab.is-active, .btn-alerts.is-active, .btn-alerts.is-active:hover { background-color: #35702F; border-color: #35702F; color: #FFF9EA; }
      .day-cell.is-today .day-number, .week-col.is-today .week-day-num { background: #FFF6E6; color: #222644; box-shadow: 0 0 0 2px var(--gold), 0 0 16px 3px rgba(255, 170, 50, 0.7); }
      .modal-card { border: 1px solid var(--border-strong); border-radius: 90px 90px 24px 24px; }
      .modal-header { padding: 30px 38px 14px; background: radial-gradient(ellipse at 50% 0%, rgba(255, 170, 50, 0.5), transparent 80%); color: var(--text); }
      .modal-close { color: var(--text); }

      @media (max-width: 640px) {
        .app-header { border-width: 1px; border-radius: 56px 56px 22px 22px; padding: 24px 18px 18px; }
        .modal-card { border-radius: 48px 48px 22px 22px; }
      }

      .done-wrap { display: flex; align-items: center; gap: 8px; }
      .done-wrap > :first-child { flex: 1; min-width: 0; }
      .week-col-body .done-wrap { flex-direction: column; align-items: stretch; gap: 4px; }
      .check-btn { align-self: center; padding: 7px 12px; font-size: 0.78rem; }
      .week-col-body .check-btn { align-self: stretch; padding: 4px 6px; }
      .modal-footer, .modal-footer-right { flex-wrap: wrap; }
      .done-list .agenda-title { text-decoration: line-through; opacity: 0.75; }
      @media (max-width: 420px) { .agenda-view { padding: 16px 12px; } .check-btn .check-text { display: none; } }

      .focus-panel { display: flex; flex-direction: column; gap: 8px; padding: 14px 16px; border-radius: 20px; background: var(--surface); border: 1px solid var(--border-strong); }
      .focus-panel[hidden], .steps-field[hidden] { display: none; }
      .focus-panel h2 { margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: 1rem; color: var(--copper); }
      .focus-item { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; width: 100%; padding: 8px 12px; text-align: left; border-radius: 14px; border: 1px solid var(--border); background: var(--bg-shadow-tint); font-size: 0.85rem; font-weight: 700; }
      .focus-item .focus-title { flex: 1 1 160px; min-width: 0; overflow-wrap: anywhere; }
      .due { display: inline-block; align-self: flex-start; padding: 1px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 800; white-space: nowrap; background: var(--yellow); color: #222644; }
      .due.is-late { background: #B4232F; color: #FFF; }
      .progress { display: flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 700; color: var(--text-muted); }
      .progress progress { width: 90px; max-width: 100%; height: 8px; accent-color: #4F9D45; }
      .steps-field { border: 0; margin: 0; padding: 0; }
      .steps-field legend { padding: 0 0 6px; font-size: 0.78rem; font-weight: 800; color: var(--text-muted); }
      .steps-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 12px; font-size: 0.86rem; }
      .steps-grid label { display: flex; align-items: center; gap: 8px; }
      .steps-grid input { width: 17px; height: 17px; accent-color: #4F9D45; }
      .backup-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }

      .focus-panel { display: block; padding: 0; }
      .focus-panel[hidden] { display: none; }
      .focus-panel summary { padding: 12px 18px; cursor: pointer; font-size: 0.9rem; font-weight: 700; }
      .focus-panel .late-count { color: #E5484D; }
      .focus-panel h2 { margin: 6px 18px 2px; font-size: 0.85rem; }
      .focus-panel .focus-item { flex-wrap: nowrap; border: 0; border-top: 1px solid var(--border); border-radius: 0; background: none; padding: 9px 18px; }
      .focus-panel .focus-title { flex: 1; }
      .focus-title small { display: block; font-weight: 500; color: var(--text-muted); }
      .focus-when { white-space: nowrap; font-size: 0.78rem; color: var(--text-muted); }

      .csm-logo { display: grid; place-items: center; width: 68px; height: 68px; flex-shrink: 0; overflow: hidden; border-radius: 16px; border: 2px solid var(--gold); background: #fff; color: #222644; font-weight: 800; }
      .csm-logo img { width: 100%; height: 100%; object-fit: contain; }
      .app-footer form { margin-top: 8px; }
    </style>
  </head>
  <body>
    <div class="app-shell">
      <!-- Cabeçalho -->
      <header class="app-header">
        <div class="brand-group">
          <!-- Emblema minimalista: rosa branca iluminada sob redoma de vidro -->
          <div class="csm-logo" aria-hidden="true">
            <?php if (logo()): ?><img src="<?= e(logo()) ?>" alt="" /><?php else: ?>CSM<?php endif; ?>
          </div>

          <div class="brand-text">
            <div class="brand-title-row">
              <h1 class="app-title">Colégio Santa Maria</h1>
                          </div>
            <p class="app-subtitle">Calendário de eventos e prazos.</p>
            <p id="sync-status" class="app-subtitle" role="status">Carregando…</p>
          </div>
        </div>

        <div class="header-actions">
          <button type="button" id="theme-btn" class="btn" aria-pressed="true">☀ Dia</button>

          <button
            type="button"
            id="alerts-toggle-btn"
            class="btn btn-alerts"
            aria-pressed="false"
          >
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <span id="alerts-label">Ativar alertas</span>
          </button>

          <button type="button" id="new-event-btn" class="btn btn-primary">
            + Novo evento
          </button>
        </div>
      </header>

      <!-- Navegação e Troca de Visualização -->
      <div class="controls-bar">
        <div class="date-nav">
          <button type="button" id="prev-btn" class="btn btn-icon" aria-label="Período anterior">
            ‹
          </button>
          <button type="button" id="today-btn" class="btn">
            Hoje
          </button>
          <button type="button" id="next-btn" class="btn btn-icon" aria-label="Próximo período">
            ›
          </button>
          <span id="current-label" class="current-label"></span>
        </div>

        <div class="view-switcher" role="tablist" aria-label="Visualização do calendário">
          <button type="button" class="view-tab is-active" data-view="month" role="tab" aria-selected="true">
            Mês
          </button>
          <button type="button" class="view-tab" data-view="week" role="tab" aria-selected="false">
            Semana
          </button>
          <button type="button" class="view-tab" data-view="list" role="tab" aria-selected="false">
            Lista
          </button>
          <button type="button" class="view-tab" data-view="done" role="tab" aria-selected="false">
            Feitos
          </button>
        </div>
      </div>

      <section id="focus-panel" class="focus-panel" hidden></section>

      <!-- Superfície do Calendário -->
      <main id="calendar-surface" class="calendar-surface" aria-live="polite"></main>

      <div class="backup-row">
        <button type="button" id="export-btn" class="btn">⬇ Baixar backup</button>
        <button type="button" id="import-btn" class="btn">⬆ Restaurar backup</button>
        <input type="file" id="import-file" accept=".json,application/json" hidden />
      </div>

      <footer class="app-footer">
        Colégio Santa Maria • Os eventos são compartilhados entre todas as telas.
        <form method="post" action="logout.php">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>" />
          <button class="btn">Sair</button>
        </form>
      </footer>
    </div>

    <!-- Modal de Criação / Edição -->
    <div id="event-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title">
      <div class="modal-card">
        <div class="modal-header">
          <h2 id="modal-title" class="modal-title">Novo evento</h2>
          <button type="button" id="modal-close-btn" class="modal-close" aria-label="Fechar modal">
            ×
          </button>
        </div>

        <form id="event-form">
          <div class="modal-body">
            <div class="field">
              <label for="event-title">Título</label>
              <input
                type="text"
                id="event-title"
                required
                maxlength="80"
                placeholder="Ex.: Corte final — vídeo cliente"
                autocomplete="off"
              />
            </div>

            <div class="form-row-2">
              <div class="field">
                <label for="event-date">Data</label>
                <input type="date" id="event-date" required />
              </div>
              <div class="field">
                <label for="event-time">Horário</label>
                <input type="time" id="event-time" required />
              </div>
            </div>

            <div class="form-row-2">
              <div class="field">
                <label for="event-category">Categoria</label>
                <select id="event-category">
                  <option value="Edição">Edição</option>
                  <option value="Entrega">Entrega</option>
                  <option value="Captação">Captação</option>
                  <option value="Reunião">Reunião</option>
                  <option value="Pessoal">Pessoal</option>
                  <option value="Lembrete">Lembrete</option>
                </select>
              </div>
              <div class="field">
                <label for="event-reminder">Antecedência do alerta</label>
                <select id="event-reminder">
                  <option value="0">Na hora</option>
                  <option value="10">10 min antes</option>
                  <option value="30" selected>30 min antes</option>
                  <option value="60">1 hora antes</option>
                  <option value="1440">1 dia antes</option>
                </select>
              </div>
            </div>

            <fieldset id="steps-field" class="steps-field">
              <legend>Etapas do vídeo</legend>
              <div id="steps-grid" class="steps-grid"></div>
            </fieldset>

            <div class="field">
              <label for="event-note">Nota (opcional)</label>
              <textarea
                id="event-note"
                maxlength="240"
                placeholder="Link do Drive, ajuste de cor, detalhe rápido..."
              ></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" id="delete-event-btn" class="btn btn-danger" style="display: none;">
              Excluir
            </button>
            <div class="modal-footer-right">
              <button type="button" id="done-event-btn" class="btn" style="display: none;">✓ Concluir</button>
              <button type="button" id="cancel-event-btn" class="btn">
                Cancelar
              </button>
              <button type="submit" class="btn btn-primary">
                Salvar
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Container de Toasts -->
    <div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>

    <script>
      (function () {
        const STORAGE_EVENTS_KEY = 'calendario_csm_events_v2';
        const STORAGE_PREFS_KEY = 'calendario_csm_prefs_v2';
        const STORAGE_NOTIFIED_KEY = 'calendario_csm_notified_v2';

        const CATEGORY_COLORS = {
          'Edição': '#E8701F',
          'Entrega': '#E5484D',
          'Captação': '#4F9D45',
          'Reunião': '#8E8FD0',
          'Pessoal': '#D9759A',
          'Lembrete': '#E5A800',
        };

        const REMINDER_LABELS = {
          '0': 'Na hora',
          '10': '10 min antes',
          '30': '30 min antes',
          '60': '1 hora antes',
          '1440': '1 dia antes',
        };

        const WEEKDAYS_SHORT = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

        function toDateKey(date) {
          const y = date.getFullYear();
          const m = String(date.getMonth() + 1).padStart(2, '0');
          const d = String(date.getDate()).padStart(2, '0');
          return `${y}-${m}-${d}`;
        }

        function parseDateKey(key) {
          const [y, m, d] = key.split('-').map(Number);
          return new Date(y, m - 1, d);
        }

        function addDays(date, amount) {
          const copy = new Date(date.getFullYear(), date.getMonth(), date.getDate());
          copy.setDate(copy.getDate() + amount);
          return copy;
        }

        function startOfWeek(date) {
          const copy = new Date(date.getFullYear(), date.getMonth(), date.getDate());
          copy.setDate(copy.getDate() - copy.getDay());
          return copy;
        }

        function escapeHtml(str) {
          return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        }

        function generateId() {
          return 'evt_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 7);
        }

        // Os eventos ficam no servidor. Aqui só se enviam as diferenças.
        const PENDING_KEY = 'calendario_csm_pending';
        const csrf = document.querySelector('meta[name="csrf"]').content;
        let snapshot = new Map();
        let pending = [];
        try { pending = JSON.parse(localStorage.getItem(PENDING_KEY)) || []; } catch { pending = []; }
        let syncing = false;

        function savePending() {
          try { localStorage.setItem(PENDING_KEY, JSON.stringify(pending)); } catch { /* sem armazenamento */ }
        }

        function takeSnapshot(list) {
          snapshot = new Map(list.map((e) => [e.id, JSON.stringify(e)]));
        }

        function saveEvents() {
          const ids = new Set();
          for (const ev of events) {
            ids.add(ev.id);
            const before = snapshot.get(ev.id);
            const { id, ...fields } = ev;
            if (!before) {
              pending.push({ op: 'new', id, data: fields });
              continue;
            }
            const old = JSON.parse(before);
            const changed = {};
            for (const key of new Set([...Object.keys(old), ...Object.keys(fields)])) {
              if (key !== 'id' && JSON.stringify(old[key]) !== JSON.stringify(ev[key])) changed[key] = ev[key] ?? null;
            }
            if (Object.keys(changed).length) pending.push({ op: 'update', id, data: changed });
          }
          for (const id of snapshot.keys()) {
            if (!ids.has(id)) pending.push({ op: 'delete', id });
          }
          takeSnapshot(events);
          savePending();
          sync();
        }

        async function sync() {
          if (syncing) return;
          syncing = true;
          const status = document.getElementById('sync-status');
          const sent = pending.length;
          try {
            const response = await fetch('api.php', sent
              ? { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf }, body: JSON.stringify({ ops: pending.slice(0, sent) }) }
              : { cache: 'no-store' });
            if (response.status === 401 || response.status === 403) {
              location.href = 'login.php';
              return;
            }
            if (!response.ok) throw new Error(response.status);
            const data = await response.json();
            pending.splice(0, sent);
            savePending();
            status.textContent = '● Atualizado';
            // Com a janela de edição aberta, ou algo a enviar, a tela espera.
            const editing = document.getElementById('event-modal').classList.contains('is-open');
            if (!pending.length && !editing) {
              const list = data.events.map((e) => (e.doneAt === null ? (delete e.doneAt, e) : e));
              const changed = JSON.stringify(list) !== JSON.stringify([...events].sort((a, b) => (a.id < b.id ? -1 : 1)));
              takeSnapshot(list);
              if (changed) {
                events = list;
                render();
                checkScheduledAlerts();
              }
            }
          } catch {
            status.textContent = '○ Sem conexão: as alterações serão enviadas depois';
          } finally {
            syncing = false;
          }
          if (pending.length && status.textContent === '● Atualizado') sync();
        }

        function loadPrefs() {
          try {
            const raw = localStorage.getItem(STORAGE_PREFS_KEY);
            if (!raw) return { view: 'month', alertsEnabled: false, look: 'night' };
            const parsed = JSON.parse(raw);
            return {
              view: ['month', 'week', 'list', 'done'].includes(parsed.view) ? parsed.view : 'month',
              alertsEnabled: Boolean(parsed.alertsEnabled),
              look: parsed.look === 'day' ? 'day' : 'night',
            };
          } catch {
            return { view: 'month', alertsEnabled: false, look: 'night' };
          }
        }

        function savePrefs() {
          try {
            localStorage.setItem(STORAGE_PREFS_KEY, JSON.stringify(prefs));
          } catch {
            // Ignora
          }
        }

        function loadNotifiedSet() {
          try {
            const raw = localStorage.getItem(STORAGE_NOTIFIED_KEY);
            const arr = raw ? JSON.parse(raw) : [];
            return new Set(Array.isArray(arr) ? arr : []);
          } catch {
            return new Set();
          }
        }

        function saveNotifiedSet() {
          try {
            const arr = Array.from(notifiedKeys).slice(-200);
            localStorage.setItem(STORAGE_NOTIFIED_KEY, JSON.stringify(arr));
          } catch {
            // Ignora
          }
        }

        let events = [];
        let prefs = loadPrefs();
        let notifiedKeys = loadNotifiedSet();
        let cursorDate = new Date();
        let editingId = null;

        const calendarSurface = document.getElementById('calendar-surface');
        const currentLabel = document.getElementById('current-label');
        const prevBtn = document.getElementById('prev-btn');
        const todayBtn = document.getElementById('today-btn');
        const nextBtn = document.getElementById('next-btn');
        const viewTabs = Array.from(document.querySelectorAll('.view-tab'));
        const newEventBtn = document.getElementById('new-event-btn');
        const alertsToggleBtn = document.getElementById('alerts-toggle-btn');
        const alertsLabel = document.getElementById('alerts-label');
        const toastContainer = document.getElementById('toast-container');

        const modal = document.getElementById('event-modal');
        const modalTitle = document.getElementById('modal-title');
        const modalCloseBtn = document.getElementById('modal-close-btn');
        const cancelEventBtn = document.getElementById('cancel-event-btn');
        const deleteEventBtn = document.getElementById('delete-event-btn');
        const eventForm = document.getElementById('event-form');
        const titleInput = document.getElementById('event-title');
        const dateInput = document.getElementById('event-date');
        const timeInput = document.getElementById('event-time');
        const categoryInput = document.getElementById('event-category');
        const reminderInput = document.getElementById('event-reminder');
        const noteInput = document.getElementById('event-note');

        function showToast(title, message, autoHideMs = 7000) {
          const el = document.createElement('div');
          el.className = 'toast';
          el.innerHTML = `
            <div class="toast-content">
              <div class="toast-title">${escapeHtml(title)}</div>
              <div class="toast-message">${escapeHtml(message)}</div>
            </div>
            <button type="button" class="toast-close" aria-label="Fechar aviso">×</button>
          `;
          el.querySelector('.toast-close').addEventListener('click', () => el.remove());
          toastContainer.appendChild(el);
          if (autoHideMs > 0) {
            setTimeout(() => {
              if (el.isConnected) el.remove();
            }, autoHideMs);
          }
        }

        function updateAlertsButton() {
          const granted = typeof Notification !== 'undefined' && Notification.permission === 'granted';
          const active = prefs.alertsEnabled && granted;
          alertsToggleBtn.classList.toggle('is-active', active);
          alertsToggleBtn.setAttribute('aria-pressed', String(active));
          alertsLabel.textContent = active ? 'Alertas ativos' : 'Ativar alertas';
        }

        alertsToggleBtn.addEventListener('click', async () => {
          if (typeof Notification === 'undefined') {
            prefs.alertsEnabled = !prefs.alertsEnabled;
            savePrefs();
            updateAlertsButton();
            showToast('Avisos no app', 'Notificações do navegador não estão disponíveis aqui; usaremos apenas os avisos suaves na tela.');
            return;
          }

          if (prefs.alertsEnabled && Notification.permission === 'granted') {
            prefs.alertsEnabled = false;
            savePrefs();
            updateAlertsButton();
            showToast('Alertas pausados', 'Avisos externos desativados. Os lembretes discretos no app continuam ativos.');
            return;
          }

          if (Notification.permission === 'granted') {
            prefs.alertsEnabled = true;
            savePrefs();
            updateAlertsButton();
            showToast('Alertas ativos', 'Você receberá um lembrete suave antes de cada compromisso.');
            return;
          }

          if (Notification.permission === 'denied') {
            showToast('Permissão bloqueada', 'Para receber alertas fora da aba, libere as notificações nas configurações do navegador.');
            return;
          }

          try {
            const result = await Notification.requestPermission();
            if (result === 'granted') {
              prefs.alertsEnabled = true;
              savePrefs();
              showToast('Alertas ativos', 'Você receberá um lembrete suave antes de cada compromisso.');
            } else {
              showToast('Tudo certo', 'Manteremos apenas os avisos calmos dentro do próprio calendário.');
            }
          } catch {
            showToast('Aviso', 'Não foi possível solicitar permissão de notificação.');
          }
          updateAlertsButton();
        });

        function checkScheduledAlerts() {
          const nowMs = Date.now();
          let changed = false;

          for (const evt of events) {
            if (evt.done || !evt.date || !evt.time) continue;
            const [y, m, d] = evt.date.split('-').map(Number);
            const [hh, mm] = evt.time.split(':').map(Number);
            const eventTimeMs = new Date(y, m - 1, d, hh, mm, 0, 0).getTime();
            const reminderMin = Number(evt.reminder || 0);
            const triggerMs = eventTimeMs - reminderMin * 60 * 1000;
            const key = `${evt.id}_${evt.date}_${evt.time}_${reminderMin}`;

            if (nowMs >= triggerMs && nowMs <= eventTimeMs + 5 * 60 * 1000 && !notifiedKeys.has(key)) {
              notifiedKeys.add(key);
              changed = true;

              const detail = `${evt.title} • ${evt.time} (${evt.category})`;
              showToast('Lembrete', detail, 12000);

              if (
                prefs.alertsEnabled &&
                typeof Notification !== 'undefined' &&
                Notification.permission === 'granted'
              ) {
                try {
                  new Notification('Colégio Santa Maria', {
                    body: detail,
                    silent: true,
                  });
                } catch {
                  // Ignora falha externa
                }
              }
            }
          }

          if (changed) saveNotifiedSet();
        }

        function getEventsByDate(dateKey) {
          return events
            .filter((e) => e.date === dateKey && !e.done)
            .sort((a, b) => (a.time || '').localeCompare(b.time || ''));
        }

        function updateHeaderLabel() {
          if (prefs.view === 'month') {
            currentLabel.textContent = cursorDate.toLocaleDateString('pt-BR', {
              month: 'long',
              year: 'numeric',
            });
          } else if (prefs.view === 'week') {
            const start = startOfWeek(cursorDate);
            const end = addDays(start, 6);
            const fmtStart = start.toLocaleDateString('pt-BR', { day: '2-digit', month: 'short' });
            const fmtEnd = end.toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' });
            currentLabel.textContent = `${fmtStart} – ${fmtEnd}`;
          } else if (prefs.view === 'done') {
            currentLabel.textContent = 'Tudo o que foi feito';
          } else {
            currentLabel.textContent = 'Próximos eventos';
          }
        }

        const STEPS = ['Decupagem', 'Corte', 'Cor', 'Áudio', 'Legenda', 'Exportação', 'Envio'];
        const stepsField = document.getElementById('steps-field');
        const stepsGrid = document.getElementById('steps-grid');
        const focusPanel = document.getElementById('focus-panel');
        stepsGrid.innerHTML = STEPS.map((n) => `<label><input type="checkbox" value="${n}" />${n}</label>`).join('');

        const hasSteps = (category) => category === 'Edição' || category === 'Entrega';
        function fillSteps(done) {
          stepsGrid.querySelectorAll('input').forEach((box) => { box.checked = done.includes(box.value); });
          stepsField.hidden = !hasSteps(categoryInput.value);
        }
        categoryInput.addEventListener('change', () => { stepsField.hidden = !hasSteps(categoryInput.value); });

        function dueInfo(ev) {
          const [y, m, d] = ev.date.split('-').map(Number);
          const now = new Date();
          const days = Math.round((Date.UTC(y, m - 1, d) - Date.UTC(now.getFullYear(), now.getMonth(), now.getDate())) / 86400000);
          const [hh, mm] = (ev.time || '23:59').split(':').map(Number);
          const late = new Date(y, m - 1, d, hh, mm).getTime() < now.getTime();
          let text;
          if (late) text = days === 0 ? 'atrasado hoje' : `atrasado há ${-days} ${days === -1 ? 'dia' : 'dias'}`;
          else if (days === 0) text = 'é hoje';
          else if (days === 1) text = 'é amanhã';
          else text = `faltam ${days} dias`;
          return { days, late, text };
        }

        const dueBadge = (info) => `<span class="due ${info.late ? 'is-late' : ''}">${info.text}</span>`;

        let focusOpen = false;

        function missingSteps(ev) {
          const done = ev.steps || [];
          if (!hasSteps(ev.category) || !done.length) return '';
          const left = STEPS.filter((n) => !done.includes(n));
          if (!left.length) return 'etapas prontas';
          return `falta: ${left.slice(0, 2).join(', ')}${left.length > 2 ? ` +${left.length - 2}` : ''}`;
        }

        function renderFocus() {
          const items = events
            .filter((e) => !e.done && e.date)
            .map((ev) => ({ ev, info: dueInfo(ev) }))
            .filter(({ info }) => info.late || info.days <= 3)
            .sort((a, b) => (a.ev.date + a.ev.time).localeCompare(b.ev.date + b.ev.time));
          focusPanel.hidden = items.length === 0 || prefs.view === 'done';
          const late = items.filter(({ info }) => info.late);
          const next = items.filter(({ info }) => !info.late);
          const when = ({ days, late: isLate }) => {
            if (days === 0) return 'hoje';
            if (isLate) return `há ${-days} ${days === -1 ? 'dia' : 'dias'}`;
            return days === 1 ? 'amanhã' : `em ${days} dias`;
          };
          const group = (name, list) => list.length ? `<h2>${name}</h2>` + list.map(({ ev, info }) => {
            const left = missingSteps(ev);
            return `<button type="button" class="focus-item" data-event-id="${escapeHtml(ev.id)}">
              <span class="focus-title">${escapeHtml(ev.title)}${left ? `<small>${left}</small>` : ''}</span>
              <span class="focus-when">${when(info)}</span>
            </button>`;
          }).join('') : '';
          const summary = [
            late.length ? `<strong class="late-count">${late.length} ${late.length === 1 ? 'atrasado' : 'atrasados'}</strong>` : '',
            next.length ? `<span>${next.length} a fazer</span>` : '',
          ].filter(Boolean).join(' · ');
          focusPanel.innerHTML = `<details ${focusOpen ? 'open' : ''}><summary>${summary}</summary>${group('Atrasados', late)}${group('Falta fazer', next)}</details>`;
          const details = focusPanel.querySelector('details');
          details.addEventListener('toggle', () => { focusOpen = details.open; });
          focusPanel.querySelectorAll('.focus-item').forEach((el) => {
            el.addEventListener('click', () => openModalForEdit(el.dataset.eventId));
          });
        }

        function addCardInfo() {
          calendarSurface.querySelectorAll('.week-card, .agenda-item').forEach((card) => {
            const ev = events.find((item) => item.id === card.dataset.eventId);
            if (!ev || ev.done) return;
            const target = card.querySelector('.agenda-details') || card;
            const info = dueInfo(ev);
            if (info.late) target.insertAdjacentHTML('beforeend', '<span class="due is-late">atrasado</span>');
            const left = missingSteps(ev);
            if (left) target.insertAdjacentHTML('beforeend', `<span class="progress">${left}</span>`);
          });
        }

        // Backup
        const importFile = document.getElementById('import-file');
        document.getElementById('export-btn').addEventListener('click', () => {
          const blob = new Blob([JSON.stringify({ app: 'calendario-csm', events }, null, 2)], { type: 'application/json' });
          const link = document.createElement('a');
          link.href = URL.createObjectURL(blob);
          link.download = `backup-calendario-${toDateKey(new Date())}.json`;
          link.click();
          setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        });
        document.getElementById('import-btn').addEventListener('click', () => importFile.click());
        importFile.addEventListener('change', async () => {
          const file = importFile.files[0];
          if (!file) return;
          try {
            const data = JSON.parse(await file.text());
            const valid = data.events.filter((e) => e && typeof e.id === 'string' && typeof e.title === 'string' &&
              /^\d{4}-\d{2}-\d{2}$/.test(e.date) && /^\d{2}:\d{2}$/.test(e.time))
              .map((e) => ({ ...e, steps: Array.isArray(e.steps) ? e.steps : [] }));
            if (!['calendario-csm', 'calendario-da-vinho'].includes(data.app) || !valid.length) throw new Error('invalid');
            const merged = new Map(events.map((e) => [e.id, e]));
            valid.forEach((e) => merged.set(e.id, e));
            events = Array.from(merged.values());
            saveEvents();
            render();
            showToast('Backup restaurado', `${valid.length} evento(s) recuperado(s).`);
          } catch {
            showToast('Não deu certo', 'Esse arquivo não parece um backup do calendário.');
          }
          importFile.value = '';
        });

        function render() {
          viewTabs.forEach((tab) => {
            const active = tab.dataset.view === prefs.view;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
          });

          updateHeaderLabel();

          if (prefs.view === 'month') {
            renderMonthView();
          } else if (prefs.view === 'week') {
            renderWeekView();
          } else if (prefs.view === 'done') {
            renderDoneView();
          } else {
            renderListView();
          }
          [prevBtn, todayBtn, nextBtn].forEach((b) => { b.hidden = prefs.view === 'done'; b.style.display = b.hidden ? 'none' : ''; });
          addCardInfo();
          addCheckButtons();
          renderFocus();
        }

        function setDone(id, done) {
          const ev = events.find((item) => item.id === id);
          if (!ev) return;
          ev.done = done;
          if (done) ev.doneAt = toDateKey(new Date());
          else delete ev.doneAt;
          saveEvents();
          render();
          showToast(done ? 'Concluído ✓' : 'De volta ao calendário', ev.title, 3200);
        }

        function addCheckButtons() {
          calendarSurface.querySelectorAll('.week-card, .agenda-item').forEach((card) => {
            const id = card.dataset.eventId;
            const ev = events.find((item) => item.id === id);
            if (!ev) return;
            const wrap = document.createElement('div');
            wrap.className = 'done-wrap';
            card.replaceWith(wrap);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn check-btn';
            btn.innerHTML = ev.done ? '↩ <span class="check-text">Desfazer</span>' : '✓ <span class="check-text">Concluir</span>';
            btn.setAttribute('aria-label', (ev.done ? 'Desfazer: ' : 'Concluir: ') + ev.title);
            btn.addEventListener('click', (e) => {
              e.stopPropagation();
              setDone(id, !ev.done);
            });
            wrap.append(card, btn);
          });
        }

        function renderDoneView() {
          const todayKey = toDateKey(new Date());
          const done = events
            .filter((e) => e.done)
            .sort((a, b) => (b.doneAt || '').localeCompare(a.doneAt || '') || (a.time || '').localeCompare(b.time || ''));

          if (done.length === 0) {
            calendarSurface.innerHTML = '<div class="empty-state">Nada concluído ainda. Quando terminar algo, toque em <strong>✓ Concluir</strong>.</div>';
            return;
          }

          const groups = new Map();
          for (const ev of done) {
            const key = ev.doneAt || ev.date;
            if (!groups.has(key)) groups.set(key, []);
            groups.get(key).push(ev);
          }

          let html = '<div class="agenda-view done-list">';
          for (const [key, list] of groups) {
            const heading = key === todayKey
              ? 'Feito hoje'
              : parseDateKey(key).toLocaleDateString('pt-BR', { weekday: 'long', day: '2-digit', month: 'long' });
            html += `<section class="agenda-group"><h3 class="agenda-date-heading"><span>${escapeHtml(heading)}</span><span class="today-badge">${list.length}</span></h3>`;
            for (const ev of list) {
              html += `<button type="button" class="agenda-item" data-event-id="${escapeHtml(ev.id)}">
                <span class="agenda-item-left"><span class="agenda-time">${escapeHtml(ev.time)}</span><span class="agenda-title">${escapeHtml(ev.title)}</span></span>
                <span class="category-chip">${escapeHtml(ev.category)}</span>
              </button>`;
            }
            html += '</section>';
          }
          calendarSurface.innerHTML = html + '</div>';
          calendarSurface.querySelectorAll('.agenda-item').forEach((item) => {
            item.addEventListener('click', () => openModalForEdit(item.dataset.eventId));
          });
        }

        function renderMonthView() {
          const year = cursorDate.getFullYear();
          const month = cursorDate.getMonth();
          const firstDay = new Date(year, month, 1);
          const startGrid = addDays(firstDay, -firstDay.getDay());
          const todayKey = toDateKey(new Date());

          let html = '<div class="weekdays-row">';
          for (const wd of WEEKDAYS_SHORT) {
            html += `<div class="weekday-cell">${wd}</div>`;
          }
          html += '</div><div class="month-grid">';

          for (let i = 0; i < 42; i++) {
            const cellDate = addDays(startGrid, i);
            const key = toDateKey(cellDate);
            const isOutside = cellDate.getMonth() !== month;
            const isToday = key === todayKey;
            const dayEvents = getEventsByDate(key);
            const visible = dayEvents.slice(0, 3);
            const extra = dayEvents.length - visible.length;

            html += `
              <div class="day-cell ${isOutside ? 'is-outside' : ''} ${isToday ? 'is-today' : ''}" data-date="${key}">
                <div class="day-cell-header">
                  <span class="day-number">${cellDate.getDate()}</span>
                </div>
                <div class="event-list-compact">
                  ${visible
                    .map((ev) => {
                      const dotColor = CATEGORY_COLORS[ev.category] || '#B86B77';
                      return `
                        <button type="button" class="event-pill" data-event-id="${escapeHtml(ev.id)}" title="${escapeHtml(ev.time + ' — ' + ev.title)}">
                          <span class="cat-dot" style="background-color: ${dotColor};"></span>
                          <span class="event-pill-time">${escapeHtml(ev.time)}</span>
                          <span class="event-pill-title">${escapeHtml(ev.title)}</span>
                        </button>
                      `;
                    })
                    .join('')}
                  ${extra > 0 ? `<span class="more-count">+${extra} mais</span>` : ''}
                </div>
              </div>
            `;
          }

          html += '</div>';
          calendarSurface.innerHTML = html;

          calendarSurface.querySelectorAll('.day-cell').forEach((cell) => {
            cell.addEventListener('click', (e) => {
              if (e.target.closest('.event-pill')) return;
              openModalForNew(cell.dataset.date);
            });
          });

          calendarSurface.querySelectorAll('.event-pill').forEach((pill) => {
            pill.addEventListener('click', (e) => {
              e.stopPropagation();
              openModalForEdit(pill.dataset.eventId);
            });
          });
        }

        function renderWeekView() {
          const start = startOfWeek(cursorDate);
          const todayKey = toDateKey(new Date());

          let html = '<div class="week-grid">';
          for (let i = 0; i < 7; i++) {
            const day = addDays(start, i);
            const key = toDateKey(day);
            const isToday = key === todayKey;
            const dayEvents = getEventsByDate(key);

            html += `
              <div class="week-col ${isToday ? 'is-today' : ''}">
                <div class="week-col-header" data-date="${key}">
                  <span class="week-day-name">${WEEKDAYS_SHORT[day.getDay()]}</span>
                  <span class="week-day-num">${day.getDate()}</span>
                </div>
                <div class="week-col-body" data-date="${key}">
                  ${dayEvents
                    .map((ev) => {
                      const dotColor = CATEGORY_COLORS[ev.category] || '#B86B77';
                      return `
                        <button type="button" class="week-card" data-event-id="${escapeHtml(ev.id)}">
                          <span class="week-card-top">
                            <span class="cat-dot" style="background-color: ${dotColor};"></span>
                            <span>${escapeHtml(ev.time)} • ${escapeHtml(ev.category)}</span>
                          </span>
                          <span class="week-card-title">${escapeHtml(ev.title)}</span>
                        </button>
                      `;
                    })
                    .join('')}
                </div>
              </div>
            `;
          }
          html += '</div>';
          calendarSurface.innerHTML = html;

          calendarSurface.querySelectorAll('[data-date]').forEach((el) => {
            el.addEventListener('click', (e) => {
              if (e.target.closest('.week-card')) return;
              openModalForNew(el.dataset.date);
            });
          });

          calendarSurface.querySelectorAll('.week-card').forEach((card) => {
            card.addEventListener('click', (e) => {
              e.stopPropagation();
              openModalForEdit(card.dataset.eventId);
            });
          });
        }

        function renderListView() {
          const todayKey = toDateKey(new Date());
          const sorted = events.filter((e) => !e.done).sort((a, b) => {
            const cmp = (a.date || '').localeCompare(b.date || '');
            return cmp !== 0 ? cmp : (a.time || '').localeCompare(b.time || '');
          });

          if (sorted.length === 0) {
            calendarSurface.innerHTML = `
              <div class="empty-state">
                Nenhum evento agendado por enquanto.<br />
                Clique em <strong>+ Novo evento</strong> para organizar seu tempo com calma.
              </div>
            `;
            return;
          }

          const groups = new Map();
          for (const ev of sorted) {
            if (!groups.has(ev.date)) groups.set(ev.date, []);
            groups.get(ev.date).push(ev);
          }

          let html = '<div class="agenda-view">';
          for (const [dateKey, dayEvents] of groups.entries()) {
            const dObj = parseDateKey(dateKey);
            const heading = dObj.toLocaleDateString('pt-BR', {
              weekday: 'long',
              day: '2-digit',
              month: 'long',
            });
            const isToday = dateKey === todayKey;

            html += `
              <section class="agenda-group">
                <h3 class="agenda-date-heading">
                  <span>${escapeHtml(heading)}</span>
                  ${isToday ? '<span class="today-badge">Hoje</span>' : ''}
                </h3>
                ${dayEvents
                  .map((ev) => {
                    const dotColor = CATEGORY_COLORS[ev.category] || '#B86B77';
                    const remLabel = REMINDER_LABELS[String(ev.reminder)] || '30 min antes';
                    return `
                      <button type="button" class="agenda-item" data-event-id="${escapeHtml(ev.id)}">
                        <div class="agenda-item-left">
                          <span class="agenda-time">${escapeHtml(ev.time)}</span>
                          <div class="agenda-details">
                            <div class="agenda-title">${escapeHtml(ev.title)}</div>
                            ${ev.note ? `<div class="agenda-note">${escapeHtml(ev.note)}</div>` : ''}
                          </div>
                        </div>
                        <div class="agenda-meta">
                          <span>Alerta: ${escapeHtml(remLabel)}</span>
                          <span class="category-chip">
                            <span class="cat-dot" style="background-color: ${dotColor};"></span>
                            ${escapeHtml(ev.category)}
                          </span>
                        </div>
                      </button>
                    `;
                  })
                  .join('')}
              </section>
            `;
          }
          html += '</div>';
          calendarSurface.innerHTML = html;

          calendarSurface.querySelectorAll('.agenda-item').forEach((item) => {
            item.addEventListener('click', () => openModalForEdit(item.dataset.eventId));
          });
        }

        function openModalForNew(defaultDateKey) {
          editingId = null;
          modalTitle.textContent = 'Novo evento';
          deleteEventBtn.style.display = 'none';
          document.getElementById('done-event-btn').style.display = 'none';
          titleInput.value = '';
          dateInput.value = defaultDateKey || toDateKey(new Date());
          timeInput.value = '14:00';
          categoryInput.value = 'Edição';
          reminderInput.value = '30';
          noteInput.value = '';
          fillSteps([]);
          modal.classList.add('is-open');
          setTimeout(() => titleInput.focus(), 40);
        }

        function openModalForEdit(id) {
          const ev = events.find((item) => item.id === id);
          if (!ev) return;
          editingId = ev.id;
          modalTitle.textContent = 'Editar evento';
          deleteEventBtn.style.display = 'inline-flex';
          const doneBtn = document.getElementById('done-event-btn');
          doneBtn.style.display = 'inline-flex';
          doneBtn.textContent = ev.done ? '↩ Reabrir' : '✓ Concluir';
          titleInput.value = ev.title || '';
          dateInput.value = ev.date || toDateKey(new Date());
          timeInput.value = ev.time || '14:00';
          categoryInput.value = CATEGORY_COLORS[ev.category] ? ev.category : 'Edição';
          reminderInput.value = String(ev.reminder ?? '30');
          noteInput.value = ev.note || '';
          fillSteps(ev.steps || []);
          modal.classList.add('is-open');
          setTimeout(() => titleInput.focus(), 40);
        }

        function closeModal() {
          modal.classList.remove('is-open');
          editingId = null;
        }

        newEventBtn.addEventListener('click', () => openModalForNew());
        modalCloseBtn.addEventListener('click', closeModal);
        cancelEventBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
          if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
          }
        });

        eventForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const title = titleInput.value.trim();
          const date = dateInput.value;
          const time = timeInput.value;
          if (!title || !date || !time) return;

          const payload = {
            title,
            date,
            time,
            category: categoryInput.value,
            reminder: Number(reminderInput.value),
            note: noteInput.value.trim(),
          };
          if (hasSteps(payload.category)) {
            payload.steps = Array.from(stepsGrid.querySelectorAll('input:checked'), (box) => box.value);
          }

          if (editingId) {
            const idx = events.findIndex((item) => item.id === editingId);
            if (idx !== -1) {
              events[idx] = { ...events[idx], ...payload };
            }
            showToast('Evento atualizado', title, 3200);
          } else {
            events.push({ id: generateId(), ...payload });
            showToast('Evento agendado', `${title} • ${time}`, 3200);
          }

          saveEvents();
          closeModal();
          render();
          checkScheduledAlerts();
        });

        document.getElementById('done-event-btn').addEventListener('click', () => {
          const ev = events.find((item) => item.id === editingId);
          if (!ev || !eventForm.reportValidity() || !titleInput.value.trim()) return;
          const done = !ev.done;
          const id = ev.id;
          eventForm.requestSubmit();
          setDone(id, done);
        });

        deleteEventBtn.addEventListener('click', () => {
          if (!editingId) return;
          events = events.filter((item) => item.id !== editingId);
          saveEvents();
          closeModal();
          render();
          showToast('Evento removido', 'Removido do seu calendário.', 2800);
        });

        prevBtn.addEventListener('click', () => {
          if (prefs.view === 'month') {
            cursorDate = new Date(cursorDate.getFullYear(), cursorDate.getMonth() - 1, 1);
          } else {
            cursorDate = addDays(cursorDate, -7);
          }
          render();
        });

        nextBtn.addEventListener('click', () => {
          if (prefs.view === 'month') {
            cursorDate = new Date(cursorDate.getFullYear(), cursorDate.getMonth() + 1, 1);
          } else {
            cursorDate = addDays(cursorDate, 7);
          }
          render();
        });

        todayBtn.addEventListener('click', () => {
          cursorDate = new Date();
          render();
        });

        viewTabs.forEach((tab) => {
          tab.addEventListener('click', () => {
            const nextView = tab.dataset.view;
            if (!nextView || prefs.view === nextView) return;
            prefs.view = nextView;
            savePrefs();
            render();
          });
        });

        const themeBtn = document.getElementById('theme-btn');
        function applyTheme() {
          const night = prefs.look === 'night';
          document.documentElement.dataset.theme = night ? 'night' : 'day';
          themeBtn.textContent = night ? '☀ Dia' : '☾ Noite';
          themeBtn.setAttribute('aria-pressed', String(night));
        }
        themeBtn.addEventListener('click', () => {
          prefs.look = prefs.look === 'night' ? 'day' : 'night';
          savePrefs();
          applyTheme();
        });

        applyTheme();
        updateAlertsButton();
        render();
        checkScheduledAlerts();
        setInterval(checkScheduledAlerts, 30000);
        sync();
        setInterval(sync, 5000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) sync(); });
        setInterval(renderFocus, 60000);
      })();
    </script>
  </body>
</html>

<?php
// index.php — passprints. DTF CRM
// This file serves the frontend. PHP checks session to decide login vs app.
session_start();
$loggedIn  = !empty($_SESSION['user_id']);
$userName  = $_SESSION['user_name'] ?? 'Admin';
?><!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DTF CRM · passprints.</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg-1: #f4f6f8; --bg-2: #eef2f6; --panel: #ffffff; --card-bg: #ffffff;
      --text: #0b1320; --text-dim: rgba(11,19,32,0.65); --muted: rgba(11,19,32,0.45);
      --accent: #5b4bff; --accent-2: #00a8ff; --magenta: #ff2da8; --cyan: #00b0ff;
      --yellow: #ffd24a; --green: #34C759; --red: #FF3B30; --orange: #FF9500;
      --border: rgba(11,19,32,0.07); --border-strong: rgba(11,19,32,0.12);
      --shadow: 0 8px 22px rgba(11,19,32,0.06); --radius-sm: 8px; --radius-md: 10px;
      --radius-lg: 12px; --font: 'Inter', system-ui, -apple-system, sans-serif;
      --text-secondary: rgba(11,19,32,0.55); --bg: #ffffff; --bg-secondary: #f4f6f8;
      --sidebar-bg: rgba(11,19,32,0.02); --input-bg: #fbfdff; --input-bg-focus: #ffffff;
      --row-hover: #f7f9fb; --row-selected: rgba(91,75,255,0.06);
      --unpaid-card: #fff; --unpaid-card-hover: #fdf6f6;
      --agent-card: linear-gradient(135deg,#f0f2ff,#e8eeff); --agent-card-name: #0b1320;
      --chat-ai: #e9e9eb; --chat-ai-text: #000;
      --toggle-track: rgba(11,19,32,0.12); --toggle-thumb: #fff;
    }
    [data-theme="dark"] {
      --bg-1: #071026; --bg-2: #071229; --panel: #0f1b35; --card-bg: #121e38;
      --text: #e8edf5; --text-dim: rgba(232,237,245,0.65); --muted: rgba(232,237,245,0.45);
      --border: rgba(255,255,255,0.06); --border-strong: rgba(255,255,255,0.10);
      --shadow: 0 8px 22px rgba(0,0,0,0.30); --text-secondary: rgba(232,237,245,0.55);
      --bg: #0f1b35; --bg-secondary: #071026; --sidebar-bg: rgba(0,0,0,0.15);
      --input-bg: rgba(255,255,255,0.04); --input-bg-focus: rgba(255,255,255,0.07);
      --row-hover: rgba(255,255,255,0.03); --row-selected: rgba(91,75,255,0.10);
      --unpaid-card: #121e38; --unpaid-card-hover: #1a2845;
      --agent-card: linear-gradient(135deg,#1C1C2E,#2C2C3E); --agent-card-name: #fff;
      --chat-ai: #1e2b46; --chat-ai-text: #e8edf5;
      --toggle-track: rgba(91,75,255,0.4); --toggle-thumb: #5b4bff;
    }

    body {
      font-family: var(--font); background: linear-gradient(180deg, var(--bg-1) 0%, var(--bg-2) 100%);
      color: var(--text); min-height: 100vh; line-height: 1.5; overflow-x: hidden;
      padding: 24px; transition: background 0.3s ease, color 0.3s ease;
    }

    /* ── LOGIN SCREEN ── */
    .login-wrap {
      display: flex; align-items: center; justify-content: center;
      min-height: calc(100vh - 48px);
    }
    .login-card {
      background: var(--panel); border-radius: 20px; padding: 40px 36px;
      width: 100%; max-width: 400px; box-shadow: var(--shadow);
      border: 1px solid var(--border);
    }
    .login-logo { font-weight: 800; font-size: 26px; color: var(--text); letter-spacing: -0.02em; margin-bottom: 4px; }
    .login-sub  { font-size: 12px; color: var(--muted); margin-bottom: 28px; }
    .login-label { font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 5px; }
    .login-input {
      width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 10px;
      background: var(--input-bg); color: var(--text); font-size: 14px; font-family: var(--font);
      outline: none; margin-bottom: 14px; transition: border-color 0.15s, box-shadow 0.15s;
    }
    .login-input:focus { border-color: var(--accent); box-shadow: 0 4px 14px rgba(91,75,255,0.12); }
    .login-btn {
      width: 100%; padding: 13px; border-radius: 10px; border: none; cursor: pointer;
      background: linear-gradient(135deg, var(--accent), var(--magenta)); color: #fff;
      font-size: 14px; font-weight: 700; font-family: var(--font);
      transition: opacity 0.15s, transform 0.15s;
    }
    .login-btn:hover { opacity: 0.9; transform: translateY(-1px); }
    .login-err { font-size: 12px; color: var(--red); margin-bottom: 12px; display: none; }

    /* ── APP SHELL ── */
    .shell {
      position: relative; z-index: 1; display: flex; min-height: calc(100vh - 48px);
      max-width: 1280px; margin: 0 auto; background: var(--panel); border-radius: 16px;
      box-shadow: var(--shadow); overflow: hidden; transition: background 0.3s ease;
    }
    .shell::after {
      content: ''; position: absolute; inset: 0; z-index: 0; pointer-events: none;
      background: linear-gradient(90deg,rgba(0,176,255,0.04),rgba(91,75,255,0.04),rgba(255,45,168,0.03));
      background-size: 300% 300%; mix-blend-mode: screen; opacity: 0.8;
      animation: bgShift 12s linear infinite;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      width: 230px; padding: 1.25rem 0.9rem; display: flex; flex-direction: column;
      gap: 6px; background: var(--sidebar-bg); border-right: 1px solid var(--border);
      overflow-y: auto; position: relative; z-index: 1; flex-shrink: 0;
      transition: background 0.3s ease;
    }
    .sidebar-logo { padding: 8px 12px; margin-bottom: 0.5rem; }
    .logo-text { font-weight: 800; font-size: 20px; color: var(--text); letter-spacing: -0.02em; }
    .logo-sub  { font-size: 10px; color: var(--muted); margin-top: 1px; }
    .cmyk-bars { display: flex; gap: 5px; margin-top: 5px; }
    .cmyk-bars .bar { display: block; height: 5px; border-radius: 4px; flex: 1; }
    .cmyk-bars .bar-c { background: var(--cyan); }
    .cmyk-bars .bar-m { background: var(--magenta); }
    .cmyk-bars .bar-y { background: var(--yellow); }
    .cmyk-bars .bar-k { background: #0b0b0b; }

    .nav-section-label {
      font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;
      color: var(--muted); padding: 10px 14px 4px;
    }
    .nav-btn {
      display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-radius: 8px;
      border: 1px solid transparent; background: transparent; cursor: pointer; font-size: 13px;
      font-weight: 600; color: var(--muted); width: 100%; text-align: left;
      transition: color 180ms ease, background 180ms ease, border-color 180ms ease;
      position: relative;
    }
    .nav-btn i { font-size: 17px; flex-shrink: 0; }
    .nav-btn:hover { color: var(--accent); background: rgba(91,75,255,0.06); border-color: rgba(91,75,255,0.15); }
    .nav-btn.active { color: var(--accent); background: rgba(91,75,255,0.08); border-color: rgba(91,75,255,0.25); }
    .nav-btn.active::before {
      content: ''; position: absolute; left: 0; top: 20%; height: 60%; width: 3px;
      border-radius: 0 3px 3px 0; background: linear-gradient(180deg, var(--cyan), var(--magenta));
    }
    .theme-toggle-wrap {
      margin-top: auto; padding: 12px 14px 4px; display: flex; align-items: center;
      justify-content: space-between; font-size: 12px; color: var(--muted);
    }
    .theme-toggle { position: relative; width: 48px; height: 26px; }
    .theme-toggle input { opacity: 0; width: 0; height: 0; position: absolute; }
    .toggle-track { position: absolute; inset: 0; border-radius: 13px; background: var(--toggle-track); cursor: pointer; transition: background 0.3s; }
    .toggle-thumb {
      position: absolute; top: 3px; left: 3px; width: 20px; height: 20px; border-radius: 50%;
      background: var(--toggle-thumb); transition: transform 0.3s, background 0.3s;
      display: flex; align-items: center; justify-content: center; font-size: 11px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    [data-theme="dark"] .toggle-thumb { transform: translateX(22px); }

    /* ── MAIN ── */
    .main { flex: 1; padding: 2rem; position: relative; z-index: 1; overflow-y: auto; }
    .topbar { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
    .page-title { font-size: 20px; font-weight: 700; color: var(--text); margin: 0; flex: 1; }
    .top-search {
      padding: 9px 14px; border-radius: 20px; background: transparent; border: 1px solid var(--border);
      color: var(--text); font-size: 13px; font-family: var(--font); outline: none; min-width: 180px;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    .top-search:focus { border-color: var(--accent); box-shadow: 0 4px 14px rgba(91,75,255,0.12); }
    .top-search::placeholder { color: var(--muted); }
    .avatar {
      width: 34px; height: 34px; border-radius: 50%;
      background: linear-gradient(135deg, var(--cyan), var(--magenta));
      display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      animation: floatY 4s ease-in-out infinite; flex-shrink: 0;
    }

    /* ── PAGES ── */
    .page { display: none; }
    .page.active { display: block; }

    /* ── METRICS ── */
    .metric-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 12px; margin-bottom: 1.25rem; }
    .metric-card { background: var(--card-bg); border-radius: 12px; padding: 16px 18px; border: 1px solid var(--border); transition: background 0.3s; }
    .metric-card.big { display: flex; flex-direction: column; justify-content: center; }
    .metric-label { font-size: 11px; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: .06em; }
    .metric-value { font-size: 20px; font-weight: 700; color: var(--text); }
    .dash-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    .section-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--text-secondary); margin-bottom: 8px; }

    .card { background: var(--card-bg); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1rem; border: 1px solid var(--border); box-shadow: var(--shadow); transition: background 0.3s; }
    .project-row { border-radius: 8px; padding: 11px 14px; margin-bottom: 8px; cursor: pointer; background: var(--card-bg); border: 1px solid var(--border); transition: background 0.15s, border-color 0.15s; }
    .project-row:hover { background: var(--row-hover); }
    .row-head { display: flex; justify-content: space-between; align-items: center; }
    .row-meta { display: flex; gap: 8px; align-items: center; margin-top: 4px; font-size: 12px; color: var(--text-secondary); flex-wrap: wrap; }

    .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .badge.paid,  .badge.pd  { background: #EAF3DE; color: #3B6D11; }
    .badge.unpaid              { background: #FCEBEB; color: #A32D2D; }

    .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
    .scard { background: var(--card-bg); border-radius: 12px; padding: 14px; border: 1px solid var(--border); transition: background 0.3s; }
    .slabel { font-size: 11px; color: var(--muted); font-weight: 600; margin-bottom: 2px; }
    .sval { font-size: 20px; font-weight: 800; color: var(--text); }

    .search-bar { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--input-bg); color: var(--text); font-size: 13px; font-family: var(--font); outline: none; margin-bottom: 12px; }
    .filter-row { display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap; }
    .filter-row select { padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--input-bg); color: var(--text); font-size: 13px; font-family: var(--font); outline: none; }

    .btn {
      display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 10px;
      border: none; cursor: pointer; font-size: 13px; font-weight: 700; font-family: var(--font);
      background: linear-gradient(135deg, var(--accent), var(--magenta)); color: #fff;
      box-shadow: 0 4px 14px rgba(91,75,255,0.25); transition: opacity 0.15s, transform 0.15s;
    }
    .btn.sm { padding: 8px 14px; font-size: 12px; }
    .btn:hover { opacity: 0.9; transform: translateY(-1px); }
    .ibtn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 10px 16px; border-radius: 10px; border: none; cursor: pointer; font-size: 13px; font-weight: 700; font-family: var(--font); width: 100%; margin-bottom: 6px; transition: opacity 0.15s, transform 0.15s; }
    .ibtn:hover { opacity: 0.88; transform: translateY(-1px); }
    .ibtn-bl  { background: var(--accent);  color: #fff; }
    .ibtn-gr  { background: var(--green);   color: #fff; }
    .ibtn-or  { background: var(--orange);  color: #fff; }
    .ibtn-re  { background: var(--red);     color: #fff; }

    /* ── TABLE ── */
    .tbl { width: 100%; border-collapse: collapse; font-size: 12px; }
    .tbl th { background: var(--bg-secondary); color: var(--muted); padding: 8px 10px; text-align: left; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; }
    .tbl td { padding: 9px 10px; border-bottom: 1px solid var(--border); color: var(--text); }
    .tbl tr:last-child td { border-bottom: none; }
    .tbl tr:hover td { background: var(--row-hover); }
    .tbl .mark-paid-btn { padding: 4px 10px; border-radius: 6px; border: 1px solid rgba(52,199,89,0.3); background: rgba(52,199,89,0.1); color: var(--green); font-size: 11px; font-weight: 700; cursor: pointer; font-family: var(--font); }
    .tbl .mark-paid-btn:hover { background: rgba(52,199,89,0.2); }

    /* ── CLIENT LIST ── */
    .clist { background: var(--card-bg); border-radius: 12px; overflow: hidden; border: 1px solid var(--border); margin-bottom: 14px; transition: background 0.3s; }
    .crow { display: flex; align-items: center; padding: 11px 14px; border-bottom: 1px solid var(--border); gap: 10px; cursor: pointer; transition: background 0.12s; }
    .crow:last-child { border-bottom: none; }
    .crow:hover { background: var(--row-hover); }
    .ico { width: 36px; height: 36px; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .ico i { font-size: 17px; color: #fff; }
    .rmain { flex: 1; min-width: 0; }
    .rt { font-size: 14px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rs { font-size: 12px; color: var(--muted); margin-top: 1px; }
    .rr { display: flex; align-items: center; gap: 4px; color: var(--muted); font-size: 12px; flex-shrink: 0; }

    /* ── AGENTS ── */
    .agent-card { background: var(--agent-card); border-radius: 12px; margin-bottom: 10px; padding: 14px; display: flex; align-items: center; gap: 12px; cursor: pointer; border: 1px solid var(--border); transition: transform 0.15s, box-shadow 0.15s; }
    .agent-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(91,75,255,0.12); }
    .aico { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
    .ainfo { flex: 1; }
    .aname { font-size: 14px; font-weight: 700; color: var(--agent-card-name); }
    .adesc { font-size: 11px; color: var(--muted); margin-top: 2px; }
    .ast { font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 20px; background: rgba(52,199,89,.2); color: #30D158; }

    /* ── CHAT ── */
    .cbub { padding: 9px 13px; border-radius: 14px; margin: 4px 0; max-width: 82%; font-size: 13px; line-height: 1.45; white-space: pre-wrap; }
    .cai { background: var(--chat-ai); color: var(--chat-ai-text); border-bottom-left-radius: 3px; }
    .cus { background: var(--accent); color: #fff; border-bottom-right-radius: 3px; margin-left: auto; }
    .cinp { flex: 1; background: var(--input-bg); border: 1px solid var(--border); border-radius: 20px; padding: 8px 13px; font-size: 13px; font-family: var(--font); outline: none; color: var(--text); }
    .csend { width: 32px; height: 32px; border-radius: 50%; background: var(--accent); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .csend i { font-size: 15px; color: #fff; }

    /* ── FORMS ── */
    .finput { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--input-bg); color: var(--text); font-size: 13px; font-family: var(--font); outline: none; transition: border-color 0.12s, box-shadow 0.12s; margin-bottom: 8px; }
    .finput:focus { background: var(--input-bg-focus); border-color: var(--accent); box-shadow: 0 4px 14px rgba(91,75,255,0.10); }
    .finput[rows] { resize: vertical; min-height: 70px; }
    .fsec { padding: 14px 18px 18px; }
    .flabel { font-size: 12px; color: var(--text-secondary); margin-bottom: 3px; font-weight: 600; }
    .frow { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }

    /* ── OVERLAY / MODAL ── */
    .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); align-items: flex-end; z-index: 200; }
    .overlay.on { display: flex; }
    .sheet { background: var(--panel); border-radius: 16px 16px 0 0; width: 100%; max-width: 600px; margin: 0 auto; max-height: 88vh; overflow-y: auto; box-shadow: 0 -8px 40px rgba(0,0,0,0.25); }
    .mhdr { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px 10px; border-bottom: 1px solid var(--border); position: sticky; top: 0; background: var(--panel); z-index: 5; }
    .mtitle { font-size: 16px; font-weight: 700; color: var(--text); }
    .mclose { color: var(--accent); background: none; border: none; cursor: pointer; font-size: 14px; font-family: var(--font); }
    .msave  { color: var(--accent); background: none; border: none; cursor: pointer; font-size: 14px; font-weight: 700; font-family: var(--font); }

    /* ── RECEIPT ── */
    .rpaper { background: var(--card-bg); border-radius: 12px; margin: 10px 14px; padding: 18px; border: 1px solid var(--border); }

    /* ── TOAST ── */
    .toast { position: fixed; bottom: 1.5rem; right: 1.5rem; background: var(--text); color: var(--bg); padding: 10px 20px; border-radius: var(--radius-md); font-size: 13px; opacity: 0; transition: opacity 0.25s; pointer-events: none; z-index: 9999; }
    .toast.show { opacity: 1; }

    /* ── LOADING SPINNER ── */
    .spin { display: inline-block; width: 18px; height: 18px; border: 2px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    .divider { height: 1px; background: var(--border); margin: 1rem 0; }
    .empty { text-align: center; padding: 3rem 1rem; color: var(--text-secondary); font-size: 13px; }
    .detail-panel { background: var(--card-bg); border-radius: var(--radius-md); padding: 1.25rem; margin-top: 1rem; border: 1px solid var(--border); box-shadow: var(--shadow); }
    .tone-bar { display: flex; gap: 4px; margin-bottom: 10px; }
    .tone-btn { padding: 5px 14px; border-radius: var(--radius-md); font-size: 12px; cursor: pointer; border: 1px solid var(--border); color: var(--text-secondary); background: transparent; font-family: var(--font); transition: all 0.15s; }
    .tone-btn.active { border-color: var(--text); color: var(--text); background: var(--bg-secondary); }
    .unpaid-card { border: 1px solid rgba(255,59,48,0.2); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 8px; cursor: pointer; transition: all 0.15s; background: var(--unpaid-card); }
    .unpaid-card.selected { border-color: var(--red); }
    .progress { height: 5px; background: var(--border); border-radius: 3px; overflow: hidden; margin-top: 5px; }
    .pfill { height: 100%; border-radius: 3px; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @keyframes bgShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
    .animate-card { animation: fadeUp 480ms cubic-bezier(.2,.9,.2,1) both; }

    .ripple-effect { position: absolute; border-radius: 50%; transform: scale(0); animation: ripple 0.5s linear; background: rgba(255,255,255,0.3); pointer-events: none; width: 60px; height: 60px; margin-top: -30px; margin-left: -30px; }
    @keyframes ripple { to { transform: scale(4); opacity: 0; } }

    /* ── BANK INFO ── */
    .bank-row { display: flex; align-items: center; gap: 14px; padding: 12px 18px; border-bottom: 1px solid var(--border); }
    .bank-ico { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  </style>
</head>
<body>

<?php if (!$loggedIn): ?>
<!-- ══════════════════════════════════════════
     LOGIN SCREEN
══════════════════════════════════════════ -->
<div class="login-wrap" id="loginWrap">
  <div class="login-card animate-card">
    <div class="logo-text">passprints.</div>
    <div class="login-sub">DTF CRM — sign in to continue</div>
    <div class="cmyk-bars" style="margin-bottom:24px;">
      <span class="bar bar-c"></span><span class="bar bar-m"></span>
      <span class="bar bar-y"></span><span class="bar bar-k"></span>
    </div>
    <div class="login-label">Username</div>
    <input class="login-input" id="lu" type="text" placeholder="admin" autocomplete="username">
    <div class="login-label">Password</div>
    <input class="login-input" id="lp" type="password" placeholder="••••••••" autocomplete="current-password" onkeydown="if(event.key==='Enter')doLogin()">
    <div class="login-err" id="lerr">Incorrect username or password.</div>
    <button class="login-btn" id="loginBtn" onclick="doLogin()">Sign In</button>
    <div style="margin-top:14px;font-size:11px;color:var(--muted);text-align:center;">
      Default: <strong>admin</strong> / <strong>passprints2026</strong>
    </div>
  </div>
</div>

<script>
async function doLogin() {
  const u = document.getElementById('lu').value.trim();
  const p = document.getElementById('lp').value;
  const btn = document.getElementById('loginBtn');
  const err = document.getElementById('lerr');
  if (!u || !p) { err.style.display='block'; err.textContent='Please enter username and password.'; return; }
  btn.innerHTML = '<span class="spin"></span>';
  btn.disabled = true;
  try {
    const res = await fetch('api/login.php', {
      method: 'POST', headers: {'Content-Type':'application/json'},
      credentials: 'same-origin', body: JSON.stringify({username:u, password:p})
    });
    const data = await res.json();
    if (res.ok && data.success) {
      window.location.reload();
    } else {
      err.style.display = 'block';
      err.textContent = data.error || 'Login failed.';
      btn.innerHTML = 'Sign In'; btn.disabled = false;
    }
  } catch(e) {
    err.style.display='block'; err.textContent='Server error. Check your connection.';
    btn.innerHTML='Sign In'; btn.disabled=false;
  }
}
</script>

<?php else: ?>
<!-- ══════════════════════════════════════════
     MAIN APP
══════════════════════════════════════════ -->
<div class="shell">
  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-text">passprints.</div>
      <div class="logo-sub">DTF CRM</div>
      <div class="cmyk-bars">
        <span class="bar bar-c"></span><span class="bar bar-m"></span>
        <span class="bar bar-y"></span><span class="bar bar-k"></span>
      </div>
    </div>

    <div class="nav-section-label">Main</div>
    <button class="nav-btn active" id="nb-dash"    onclick="showPage('dash',this)"><i class="ti ti-layout-dashboard"></i> Dashboard</button>
    <button class="nav-btn"        id="nb-clients" onclick="showPage('clients',this)"><i class="ti ti-users"></i> Customers</button>
    <button class="nav-btn"        id="nb-orders"  onclick="showPage('orders',this)"><i class="ti ti-list-details"></i> Orders</button>

    <div class="nav-section-label">Tools</div>
    <button class="nav-btn" onclick="showPage('quotes',this)"><i class="ti ti-receipt"></i> Quote & Receipt</button>
    <button class="nav-btn" onclick="showPage('agents',this)"><i class="ti ti-robot"></i> AI Agents</button>
    <button class="nav-btn" onclick="showPage('bank',this)"><i class="ti ti-building-bank"></i> Bank Info</button>

    <div class="nav-section-label">Account</div>
    <button class="nav-btn" onclick="doLogout()"><i class="ti ti-logout"></i> Sign Out</button>

    <div class="theme-toggle-wrap">
      <span id="themeLabel">Light</span>
      <label class="theme-toggle">
        <input type="checkbox" onchange="toggleTheme(this)">
        <span class="toggle-track"></span>
        <span class="toggle-thumb" id="toggleThumb">☀️</span>
      </label>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="main">

    <!-- DASHBOARD -->
    <div class="page active" id="page-dash">
      <div class="topbar">
        <p class="page-title">Dashboard</p>
        <select id="monthSel" onchange="loadDash()" style="padding:8px 12px;border:1px solid var(--border);border-radius:8px;background:var(--input-bg);color:var(--text);font-size:13px;font-family:var(--font);outline:none;">
          <option value="all">All Months</option>
        </select>
        <input class="top-search" placeholder="Search…" oninput="dashFilter=this.value;renderDashLists()">
        <button class="btn sm" onclick="openNewTxn()"><i class="ti ti-plus"></i> Add Order</button>
        <div class="avatar"></div>
      </div>
      <div class="metric-grid" id="metrics">
        <div class="metric-card big animate-card"><div class="metric-label">Loading…</div></div>
        <div class="metric-card animate-card"><div class="metric-label">Outstanding</div></div>
        <div class="metric-card animate-card"><div class="metric-label">Awaiting</div></div>
      </div>
      <div class="dash-grid">
        <div>
          <div class="section-label">Recent Orders</div>
          <div id="dash-recent"><div class="empty">Loading…</div></div>
        </div>
        <div>
          <div class="section-label">Unpaid Balances</div>
          <div id="dash-unpaid"><div class="empty">Loading…</div></div>
        </div>
      </div>
    </div>

    <!-- CUSTOMERS -->
    <div class="page" id="page-clients">
      <div class="topbar">
        <p class="page-title">Customers</p>
        <button class="btn sm" onclick="openAddClient()"><i class="ti ti-user-plus"></i> Add</button>
      </div>
      <input class="search-bar" placeholder="Search customers…" oninput="filterClients(this.value)">
      <div class="clist" id="clientList"><div class="empty">Loading…</div></div>
    </div>

    <!-- ORDERS -->
    <div class="page" id="page-orders">
      <div class="topbar">
        <p class="page-title">Orders</p>
        <button class="btn sm" onclick="openNewTxn()"><i class="ti ti-plus"></i> Add Order</button>
      </div>
      <div class="filter-row">
        <select id="ord-status" onchange="loadOrders()">
          <option value="">All status</option>
          <option value="paid">Paid</option>
          <option value="unpaid">Unpaid</option>
        </select>
        <select id="ord-month" onchange="loadOrders()">
          <option value="">All months</option>
        </select>
      </div>
      <div class="card" style="padding:0;overflow:hidden;">
        <table class="tbl">
          <thead><tr><th>Date</th><th>Customer</th><th>Meters</th><th>Rate</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody id="ordersBody"><tr><td colspan="7" class="empty">Loading…</td></tr></tbody>
        </table>
      </div>
    </div>

    <!-- QUOTES / RECEIPTS -->
    <div class="page" id="page-quotes">
      <p class="page-title">Quote & Receipt Builder</p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:16px;">
        <div>
          <div class="card">
            <p class="section-label" style="margin-bottom:12px;">New Quote</p>
            <div class="flabel">Customer Name</div>
            <input class="finput" id="qClient" placeholder="e.g. Wearkap…" list="cnames"><datalist id="cnames"></datalist>
            <div class="flabel">Meters (DTF Film)</div>
            <input class="finput" id="qMeters" type="number" placeholder="0.00" oninput="calcQuote()">
            <div id="qResult" style="display:none;background:var(--bg-secondary);border-radius:8px;padding:12px;margin-bottom:10px;font-size:13px;">
              <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted)">Meters</span><span id="qM" style="font-weight:600;"></span></div>
              <div style="display:flex;justify-content:space-between;margin-top:4px;"><span style="color:var(--muted)">Rate</span><span id="qR" style="font-weight:600;"></span></div>
              <div class="divider"></div>
              <div style="display:flex;justify-content:space-between;"><span style="font-weight:700;">Total</span><span id="qT" style="font-weight:800;font-size:16px;color:var(--green);"></span></div>
            </div>
            <button class="ibtn ibtn-bl" onclick="genReceipt()"><i class="ti ti-receipt"></i> Generate Receipt</button>
          </div>
          <div style="background:var(--bg-secondary);border-radius:10px;padding:12px 14px;border:1px solid var(--border);">
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--muted);margin-bottom:8px;">DTF Pricing Tiers</div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px;">
              <div style="background:var(--card-bg);border-radius:8px;padding:8px 6px;text-align:center;border:1px solid var(--border);">
                <div style="font-size:10px;color:var(--muted);margin-bottom:3px;">1–19m</div>
                <div style="font-size:14px;font-weight:800;color:var(--text);">₱170</div>
                <div style="font-size:9px;color:var(--muted);margin-top:1px;">/meter</div>
              </div>
              <div style="background:var(--card-bg);border-radius:8px;padding:8px 6px;text-align:center;border:1px solid var(--border);">
                <div style="font-size:10px;color:var(--muted);margin-bottom:3px;">20–50m</div>
                <div style="font-size:14px;font-weight:800;color:var(--cyan);">₱160</div>
                <div style="font-size:9px;color:var(--muted);margin-top:1px;">/meter</div>
              </div>
              <div style="background:var(--card-bg);border-radius:8px;padding:8px 6px;text-align:center;border:1px solid var(--border);">
                <div style="font-size:10px;color:var(--muted);margin-bottom:3px;">51–100m</div>
                <div style="font-size:14px;font-weight:800;color:var(--accent);">₱150</div>
                <div style="font-size:9px;color:var(--muted);margin-top:1px;">/meter</div>
              </div>
              <div style="background:var(--card-bg);border-radius:8px;padding:8px 6px;text-align:center;border:1px solid var(--border);">
                <div style="font-size:10px;color:var(--muted);margin-bottom:3px;">101–200m</div>
                <div style="font-size:14px;font-weight:800;color:var(--magenta);">₱140</div>
                <div style="font-size:9px;color:var(--muted);margin-top:1px;">/meter</div>
              </div>
              <div style="background:var(--card-bg);border-radius:8px;padding:8px 6px;text-align:center;border:1px solid var(--border);">
                <div style="font-size:10px;color:var(--muted);margin-bottom:3px;">200m+</div>
                <div style="font-size:14px;font-weight:800;color:var(--green);">₱130</div>
                <div style="font-size:9px;color:var(--muted);margin-top:1px;">/meter</div>
              </div>
            </div>
          </div>
        </div>
        <div>
          <div id="receiptOut" style="display:none;">
            <div class="card" style="padding:0;overflow:hidden;">
              <div class="rpaper" id="receiptPaper"></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:8px;">
              <button class="ibtn ibtn-bl" style="font-size:13px;padding:9px" onclick="window.print()"><i class="ti ti-printer"></i> Print</button>
              <button class="ibtn" style="font-size:13px;padding:9px;background:var(--green);color:#fff;" onclick="shareR()"><i class="ti ti-brand-whatsapp"></i> WhatsApp</button>
            </div>
          </div>
          <div id="receiptEmpty" class="empty" style="padding:4rem 1rem;">
            <div style="font-size:2rem;margin-bottom:8px;">🧾</div>
            <div>Fill in the form to generate a receipt</div>
          </div>
        </div>
      </div>
    </div>

    <!-- AI AGENTS -->
    <div class="page" id="page-agents">
      <p class="page-title">AI Agents</p>
      <div style="font-size:12px;color:var(--muted);margin-bottom:16px;">Tap any agent to chat · Powered by Claude AI · Based on your DTF data</div>
      <div class="agent-card" onclick="openAgent('followup')">
        <div class="aico" style="background:var(--red)"><i class="ti ti-bell" style="color:#fff"></i></div>
        <div class="ainfo"><div class="aname">🔔 Payment Chaser</div><div class="adesc">Draft follow-up messages for unpaid orders</div></div>
        <span class="ast">Active</span>
      </div>
      <div class="agent-card" onclick="openAgent('quote')">
        <div class="aico" style="background:var(--accent)"><i class="ti ti-file-invoice" style="color:#fff"></i></div>
        <div class="ainfo"><div class="aname">📄 DTF Quote Builder</div><div class="adesc">Auto-calculate quote based on meters + pricing tier</div></div>
        <span class="ast">Active</span>
      </div>
      <div class="agent-card" onclick="openAgent('report')">
        <div class="aico" style="background:#5AC8FA"><i class="ti ti-chart-bar" style="color:#fff"></i></div>
        <div class="ainfo"><div class="aname">📊 Business Analyst</div><div class="adesc">Ask about your overall sales data and performance</div></div>
        <span class="ast">Active</span>
      </div>
      <div class="agent-card" onclick="openAgent('receipt')">
        <div class="aico" style="background:#AF52DE"><i class="ti ti-receipt" style="color:#fff"></i></div>
        <div class="ainfo"><div class="aname">🧾 Receipt Generator</div><div class="adesc">Generate formatted receipt with bank details</div></div>
        <span class="ast">Active</span>
      </div>
    </div>

    <!-- BANK INFO -->
    <div class="page" id="page-bank">
      <p class="page-title" style="margin-bottom:16px;">Bank & Payment Info</p>
      <div class="card" style="padding:0;overflow:hidden;">
        <div style="padding:12px 18px 8px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
          <span style="font-size:13px;font-weight:700;color:var(--text);">Payment Channels</span>
          <button class="btn sm" onclick="copyAllBankDetails()"><i class="ti ti-copy"></i> Copy All</button>
        </div>
        <div class="bank-row">
          <div class="bank-ico" style="background:#CC0000;"><span style="color:#fff;font-weight:900;font-size:11px;">BPI</span></div>
          <div style="flex:1;"><div style="font-size:12px;color:var(--muted);font-weight:600;">Bank of the Philippine Islands</div><div style="font-size:15px;font-weight:700;color:var(--text);font-family:monospace;margin-top:2px;">9929260433</div></div>
          <button onclick="copyText('9929260433','BPI')" style="background:rgba(91,75,255,0.08);border:1px solid rgba(91,75,255,0.2);color:var(--accent);border-radius:7px;padding:5px 10px;cursor:pointer;font-size:11px;font-weight:700;font-family:var(--font);">Copy</button>
        </div>
        <div class="bank-row">
          <div class="bank-ico" style="background:#0057A8;"><span style="color:#fff;font-weight:900;font-size:11px;">BDO</span></div>
          <div style="flex:1;"><div style="font-size:12px;color:var(--muted);font-weight:600;">BDO Unibank</div><div style="font-size:15px;font-weight:700;color:var(--text);font-family:monospace;margin-top:2px;">005520304611</div></div>
          <button onclick="copyText('005520304611','BDO')" style="background:rgba(91,75,255,0.08);border:1px solid rgba(91,75,255,0.2);color:var(--accent);border-radius:7px;padding:5px 10px;cursor:pointer;font-size:11px;font-weight:700;font-family:var(--font);">Copy</button>
        </div>
        <div class="bank-row" style="border-bottom:none;">
          <div class="bank-ico" style="background:linear-gradient(135deg,#007DFF,#0055D4);"><i class="ti ti-device-mobile" style="color:#fff;font-size:18px;"></i></div>
          <div style="flex:1;"><div style="font-size:12px;color:var(--muted);font-weight:600;">GCash · JOEMAREY S. PASAFORTE</div><div style="font-size:15px;font-weight:700;color:var(--text);font-family:monospace;margin-top:2px;">0956 832 0608</div></div>
          <button onclick="copyText('09568320608','GCash')" style="background:rgba(91,75,255,0.08);border:1px solid rgba(91,75,255,0.2);color:var(--accent);border-radius:7px;padding:5px 10px;cursor:pointer;font-size:11px;font-weight:700;font-family:var(--font);">Copy</button>
        </div>
      </div>
      <div style="margin-top:8px;padding:10px 14px;background:var(--bg-secondary);border-radius:10px;border:1px solid var(--border);font-size:11px;color:var(--muted);display:flex;align-items:center;gap:6px;">
        <i class="ti ti-shield-check" style="font-size:13px;color:var(--green);"></i>
        Always verify payment with customer before releasing order.
      </div>
    </div>

  </main>
</div>

<!-- OVERLAY MODAL -->
<div class="overlay" id="OVL" onclick="if(event.target===this)closeModal()">
  <div class="sheet" id="SHT"></div>
</div>
<div class="toast" id="toast"></div>

<script>
// ═══════════════════════════════════════════
// API HELPERS
// ═══════════════════════════════════════════
const API = {
  get:    (url)       => fetch(url, {credentials:'same-origin'}).then(r=>r.json()),
  post:   (url, body) => fetch(url, {method:'POST',   headers:{'Content-Type':'application/json'}, credentials:'same-origin', body:JSON.stringify(body)}).then(r=>r.json()),
  put:    (url, body) => fetch(url, {method:'PUT',    headers:{'Content-Type':'application/json'}, credentials:'same-origin', body:JSON.stringify(body)}).then(r=>r.json()),
  delete: (url)       => fetch(url, {method:'DELETE', credentials:'same-origin'}).then(r=>r.json()),
};

// ═══════════════════════════════════════════
// STATE
// ═══════════════════════════════════════════
let dtfData    = [];   // orders array (from DB)
let clients    = [];   // clients array (from DB)
let clientMap  = {};   // name → client object
let dashFilter = '';
let statsCache = {};

function fmt(n) { return '₱' + parseFloat(n||0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}); }

function toast(msg) {
  const el = document.getElementById('toast');
  el.textContent = msg; el.classList.add('show');
  setTimeout(() => el.classList.remove('show'), 2500);
}

// ═══════════════════════════════════════════
// INIT — load everything on page load
// ═══════════════════════════════════════════
async function init() {
  await Promise.all([loadClients(), loadStats()]);
  loadOrders();
}

// ═══════════════════════════════════════════
// STATS / DASHBOARD
// ═══════════════════════════════════════════
async function loadStats() {
  const month = document.getElementById('monthSel').value;
  const url = month === 'all' ? 'api/stats.php' : `api/stats.php?month=${month}`;
  const data = await API.get(url);
  statsCache = data;

  // Populate month selectors from available months
  if (data.available_months) {
    ['monthSel','ord-month'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      data.available_months.forEach(m => {
        if (el.querySelector(`option[value="${m}"]`)) return;
        const d = new Date(m+'-01');
        const label = d.toLocaleString('default',{year:'numeric',month:'long'});
        const opt = document.createElement('option');
        opt.value = m; opt.textContent = label;
        el.appendChild(opt);
      });
    });
  }

  const monthLabel = month === 'all' ? 'All Months' : new Date(month+'-01').toLocaleString('default',{year:'numeric',month:'long'});
  document.getElementById('metrics').innerHTML = `
    <div class="metric-card big animate-card">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <div>
          <div class="metric-label">${monthLabel}</div>
          <div style="font-size:24px;font-weight:800;margin-top:6px;color:var(--cyan);">${fmt(data.paid_revenue)}</div>
          <div style="font-size:13px;color:var(--muted);margin-top:8px;">Orders: <strong style="color:var(--text);">${data.total_orders}</strong> &nbsp;|&nbsp; Meters: <strong style="color:var(--text);">${parseFloat(data.total_meters||0).toFixed(1)}m</strong></div>
        </div>
        <div style="font-size:40px;font-weight:900;color:var(--magenta);opacity:0.5;">₱</div>
      </div>
    </div>
    <div class="metric-card animate-card">
      <div class="metric-label">Outstanding Balance</div>
      <div class="metric-value" style="color:var(--red);">${fmt(data.unpaid_total)}</div>
    </div>
    <div class="metric-card animate-card">
      <div class="metric-label">Awaiting Payment</div>
      <div class="metric-value">${data.unpaid_orders} order${data.unpaid_orders!=1?'s':''}</div>
    </div>
  `;

  renderDashLists();
}

function loadDash() { loadStats(); loadOrders(); }

function renderDashLists() {
  // Recent orders
  let recent = dtfData.slice(0,6);
  const month = document.getElementById('monthSel').value;
  if (month !== 'all') recent = dtfData.filter(r => r.order_date && r.order_date.slice(0,7) === month).slice(0,6);
  if (dashFilter) recent = dtfData.filter(r => r.client_name.toLowerCase().includes(dashFilter.toLowerCase())).slice(0,6);

  document.getElementById('dash-recent').innerHTML = recent.length
    ? recent.map(r => `
        <div class="project-row">
          <div class="row-head">
            <span style="font-weight:600;font-size:13px;">${r.client_name}</span>
            <span class="badge ${r.status}">${r.status==='paid'?'Paid':'Unpaid'}</span>
          </div>
          <div class="row-meta">
            <span>${r.order_date}</span>
            <span>${r.qty}m @ ₱${r.rate}/m</span>
            <span style="margin-left:auto;font-weight:600;">${fmt(r.total)}</span>
          </div>
        </div>`).join('')
    : '<div class="empty">No orders for this period</div>';

  // Unpaid from clients
  const unpaid = clients.filter(c => parseFloat(c.unpaid_amount) > 0);
  document.getElementById('dash-unpaid').innerHTML = unpaid.length
    ? unpaid.map(c => `
        <div class="project-row" onclick="openClientById(${c.id})">
          <div class="row-head">
            <span style="font-weight:600;font-size:13px;">${c.name}</span>
            <span class="badge unpaid">${fmt(c.unpaid_amount)}</span>
          </div>
          <div class="row-meta"><span>${c.order_count} order${c.order_count!=1?'s':''}</span></div>
        </div>`).join('')
    : '<div class="empty" style="padding:1.5rem;">✅ All paid up!</div>';
}

// ═══════════════════════════════════════════
// CLIENTS
// ═══════════════════════════════════════════
async function loadClients() {
  clients = await API.get('api/clients.php');
  clientMap = {};
  clients.forEach(c => clientMap[c.id] = c);
  buildClientList();
  // Populate datalist
  const dl = document.getElementById('cnames');
  if (dl) dl.innerHTML = clients.map(c=>`<option value="${c.name}">`).join('');
}

function buildClientList(filter='') {
  const list = filter ? clients.filter(c=>c.name.toLowerCase().includes(filter.toLowerCase())) : clients;
  const el = document.getElementById('clientList');
  el.innerHTML = list.map(c => `
    <div class="crow" onclick="openClientById(${c.id})">
      <div class="ico" style="background:${c.color}"><i class="ti ti-user"></i></div>
      <div class="rmain">
        <div class="rt">${c.name}</div>
        <div class="rs">${c.order_count} orders · Last: ${c.last_order_date||'—'}</div>
      </div>
      <div class="rr" style="gap:8px;">
        ${parseFloat(c.unpaid_amount)>0
          ? `<span class="badge unpaid">${fmt(c.unpaid_amount)}</span>`
          : `<span class="badge paid">Paid ✓</span>`}
        <button onclick="event.stopPropagation();confirmDeleteClient(${c.id},'${c.name.replace(/'/g,"\\'")}');"
          style="background:rgba(255,59,48,0.1);border:1px solid rgba(255,59,48,0.25);color:var(--red);border-radius:7px;width:28px;height:28px;display:flex;align-items:center;justify-content:center;cursor:pointer;"
          title="Delete"><i class="ti ti-trash" style="font-size:14px;"></i></button>
        <i class="ti ti-chevron-right"></i>
      </div>
    </div>`).join('') || '<div class="empty">No customers found</div>';
}

function filterClients(v) { buildClientList(v); }

function openClientById(id) {
  const c = clientMap[id];
  if (c) openClientModal(c);
}

async function openClientModal(c) {
  const full = await API.get(`api/clients.php?id=${c.id}`);
  const orders = full.orders || [];
  openModal(`
    <div class="mhdr">
      <button class="mclose" onclick="closeModal()">← Back</button>
      <span class="mtitle">${c.name}</span>
      <span class="badge ${parseFloat(c.unpaid_amount)>0?'unpaid':'paid'}">${parseFloat(c.unpaid_amount)>0?'Has Balance':'All Paid'}</span>
    </div>
    <div class="fsec">
      <div class="stats-grid" style="margin-bottom:14px;">
        <div class="scard"><div class="slabel">Total Spent</div><div class="sval" style="font-size:16px;">${fmt(c.total_revenue)}</div></div>
        <div class="scard"><div class="slabel">Orders</div><div class="sval" style="font-size:16px;">${c.order_count}</div></div>
      </div>
      <div class="flabel">Transaction History</div>
      <div class="clist" style="margin:0 0 12px;">
        ${orders.map(r=>`
          <div class="crow">
            <div class="ico" style="background:${r.status==='paid'?'var(--green)':'var(--red)'}"><i class="ti ti-${r.status==='paid'?'check':'clock'}"></i></div>
            <div class="rmain"><div class="rt">${r.qty}m @ ₱${r.rate}/m</div><div class="rs">${r.order_date}</div></div>
            <div class="rr">
              <span class="badge ${r.status}">${fmt(r.total)}</span>
              ${r.status==='unpaid'?`<button class="mark-paid-btn" onclick="markPaid(${r.id})">Mark Paid</button>`:''}
            </div>
          </div>`).join('')}
      </div>
      <button class="ibtn ibtn-re" onclick="closeModal();confirmDeleteClient(${c.id},'${c.name.replace(/'/g,"\\'")}');" style="margin-top:6px;"><i class="ti ti-trash"></i> Delete Customer</button>
    </div>
  `);
}

async function markPaid(orderId) {
  await API.put('api/orders.php', {id:orderId, status:'paid'});
  toast('Marked as paid!');
  closeModal();
  await Promise.all([loadClients(), loadStats(), loadOrders()]);
}

function confirmDeleteClient(id, name) {
  openModal(`
    <div class="mhdr" style="border-bottom:1px solid rgba(255,59,48,0.2);">
      <button class="mclose" onclick="closeModal()">Cancel</button>
      <span class="mtitle" style="color:var(--red);">Delete Customer</span><span></span>
    </div>
    <div class="fsec" style="text-align:center;padding:24px 18px 20px;">
      <div style="width:54px;height:54px;border-radius:50%;background:rgba(255,59,48,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
        <i class="ti ti-trash" style="font-size:24px;color:var(--red);"></i>
      </div>
      <div style="font-size:16px;font-weight:700;margin-bottom:6px;">Delete "${name}"?</div>
      <div style="font-size:13px;color:var(--muted);margin-bottom:20px;">All their orders will also be deleted. This cannot be undone.</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <button class="ibtn" style="background:var(--bg-secondary);color:var(--text);border:1px solid var(--border);" onclick="closeModal()">Cancel</button>
        <button class="ibtn ibtn-re" onclick="deleteClient(${id})"><i class="ti ti-trash"></i> Delete</button>
      </div>
    </div>
  `);
}

async function deleteClient(id) {
  await API.delete(`api/clients.php?id=${id}`);
  closeModal(); toast('Customer deleted!');
  await Promise.all([loadClients(), loadStats(), loadOrders()]);
}

function openAddClient() {
  openModal(`
    <div class="mhdr">
      <button class="mclose" onclick="closeModal()">Cancel</button>
      <span class="mtitle">New Customer</span>
      <button class="msave" onclick="addClientSave()">Save</button>
    </div>
    <div class="fsec">
      <div class="flabel">Customer / Business Name</div>
      <input class="finput" id="nc-name" placeholder="e.g. Wearkap, JA Printing…">
      <div class="flabel">Phone Number</div>
      <input class="finput" id="nc-phone" placeholder="+63 9XX XXX XXXX">
      <div class="flabel">Notes</div>
      <textarea class="finput" id="nc-notes" rows="2" placeholder="Bulk buyer, VIP, referral…"></textarea>
      <button class="ibtn ibtn-bl" onclick="addClientSave()"><i class="ti ti-user-plus"></i> Add Customer</button>
    </div>
  `);
}

async function addClientSave() {
  const name  = document.getElementById('nc-name').value.trim();
  const phone = document.getElementById('nc-phone').value.trim();
  const notes = document.getElementById('nc-notes').value.trim();
  if (!name) { toast('Customer name is required'); return; }
  const colors = ['#007AFF','#AF52DE','#34C759','#FF9500','#FF3B30','#5AC8FA','#1B7F3C','#8B4513','#E91E63','#009688'];
  const color = colors[clients.length % colors.length];
  const res = await API.post('api/clients.php', {name, phone, notes, color});
  if (res.error) { toast(res.error); return; }
  closeModal(); toast('Customer added!');
  await loadClients();
}

// ═══════════════════════════════════════════
// ORDERS
// ═══════════════════════════════════════════
async function loadOrders() {
  const status = document.getElementById('ord-status')?.value || '';
  const month  = document.getElementById('ord-month')?.value  || '';
  let url = 'api/orders.php?';
  if (status) url += `status=${status}&`;
  if (month)  url += `month=${month}&`;

  dtfData = await API.get(url);
  renderOrdersTable();
  renderDashLists();
}

function renderOrdersTable() {
  document.getElementById('ordersBody').innerHTML = dtfData.map(r => `
    <tr>
      <td>${r.order_date}</td>
      <td style="font-weight:600;">${r.client_name}</td>
      <td>${r.qty}m</td>
      <td>₱${r.rate}/m</td>
      <td style="font-weight:700;">${fmt(r.total)}</td>
      <td><span class="badge ${r.status}">${r.status==='paid'?'Paid':'Unpaid'}</span></td>
      <td>${r.status==='unpaid'?`<button class="mark-paid-btn" onclick="markPaidInline(${r.id},this)">Mark Paid</button>`:''}</td>
    </tr>`).join('') || '<tr><td colspan="7" class="empty">No orders found</td></tr>';
}

async function markPaidInline(id, btn) {
  btn.disabled = true; btn.textContent = '…';
  await API.put('api/orders.php', {id, status:'paid'});
  toast('Marked as paid!');
  await Promise.all([loadClients(), loadStats(), loadOrders()]);
}

// ═══════════════════════════════════════════
// ADD ORDER MODAL
// ═══════════════════════════════════════════
function openNewTxn() {
  openModal(`
    <div class="mhdr">
      <button class="mclose" onclick="closeModal()">Cancel</button>
      <span class="mtitle">New Order</span>
      <button class="msave" onclick="addTxn()">Save</button>
    </div>
    <div class="fsec">
      <div class="flabel">Customer Name</div>
      <input class="finput" id="nt-name" placeholder="Type customer name…" list="cnames2">
      <datalist id="cnames2">${clients.map(c=>`<option value="${c.name}">`).join('')}</datalist>
      <div class="frow">
        <div>
          <div class="flabel">Meters</div>
          <input class="finput" id="nt-qty" type="number" placeholder="0.00" oninput="autoRate()">
        </div>
        <div>
          <div class="flabel">Rate (₱/m)</div>
          <input class="finput" id="nt-rate" type="number" placeholder="Auto">
        </div>
      </div>
      <div id="nt-calc" style="background:var(--bg-secondary);border-radius:8px;padding:10px;margin-bottom:8px;font-size:14px;display:none;">
        Total: <strong id="nt-tot" style="color:var(--green);">₱0</strong>
      </div>
      <div class="flabel">Payment Status</div>
      <select class="finput" id="nt-status">
        <option value="paid">Paid ✓</option>
        <option value="unpaid">Unpaid</option>
      </select>
      <div class="flabel">Date</div>
      <input class="finput" id="nt-date" type="date">
      <button class="ibtn ibtn-gr" onclick="addTxn()"><i class="ti ti-plus"></i> Add Order</button>
    </div>
  `);
  document.getElementById('nt-date').valueAsDate = new Date();
}

function autoRate() {
  const m = parseFloat(document.getElementById('nt-qty').value) || 0;
  const r = getRate(m);
  document.getElementById('nt-rate').value = r;
  const t = m * r;
  document.getElementById('nt-calc').style.display = 'block';
  document.getElementById('nt-tot').textContent = '₱' + t.toLocaleString();
}

async function addTxn() {
  const name   = document.getElementById('nt-name').value.trim();
  const qty    = parseFloat(document.getElementById('nt-qty').value)  || 0;
  const rate   = parseFloat(document.getElementById('nt-rate').value) || getRate(qty);
  const status = document.getElementById('nt-status').value;
  const date   = document.getElementById('nt-date').value;

  if (!name) { toast('Customer name required'); return; }
  if (!qty)  { toast('Enter meters quantity');  return; }

  // Find or create client
  let client = clients.find(c => c.name.toLowerCase() === name.toLowerCase());
  if (!client) {
    const colors = ['#007AFF','#AF52DE','#34C759','#FF9500','#FF3B30','#5AC8FA'];
    client = await API.post('api/clients.php', {name, color: colors[clients.length % colors.length]});
    if (client.error) { toast(client.error); return; }
  }

  const res = await API.post('api/orders.php', {client_id: client.id, order_date: date, qty, rate, status});
  if (res.error) { toast(res.error); return; }

  closeModal(); toast('Order added!');
  await Promise.all([loadClients(), loadStats(), loadOrders()]);
}

// ═══════════════════════════════════════════
// QUOTES & RECEIPTS
// ═══════════════════════════════════════════
function getRate(m) {
  if (m <= 19) return 170; if (m <= 50) return 160;
  if (m <= 100) return 150; if (m <= 200) return 140;
  return 130;
}

function calcQuote() {
  const m = parseFloat(document.getElementById('qMeters').value) || 0;
  if (!m) { document.getElementById('qResult').style.display='none'; return; }
  const r = getRate(m);
  const t = m * r;
  document.getElementById('qResult').style.display = 'block';
  document.getElementById('qM').textContent = m + 'm';
  document.getElementById('qR').textContent = '₱' + r + '/m';
  document.getElementById('qT').textContent = fmt(t);
}

function genReceipt() {
  const name = document.getElementById('qClient').value || 'Customer';
  const m    = parseFloat(document.getElementById('qMeters').value) || 0;
  if (!m) { toast('Enter meters to generate receipt'); return; }
  const r = getRate(m), t = m * r;
  const now = new Date(), dateStr = now.toLocaleDateString('en-PH',{year:'numeric',month:'long',day:'numeric'});
  const refNum = 'PP-' + Date.now().toString().slice(-6);
  document.getElementById('receiptOut').style.display   = 'block';
  document.getElementById('receiptEmpty').style.display = 'none';
  document.getElementById('receiptPaper').innerHTML = `
    <div style="text-align:center;margin-bottom:16px;">
      <div style="font-weight:800;font-size:20px;color:var(--text);">passprints.</div>
      <div style="font-size:11px;color:var(--muted);">DTF Film Printing · Angeles City, Pampanga</div>
      <div style="font-size:11px;color:var(--muted);">GCash: 0956 832 0608</div>
    </div>
    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:12px;">
      <span style="color:var(--muted);">Receipt #</span><span style="font-weight:700;">${refNum}</span>
    </div>
    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:12px;">
      <span style="color:var(--muted);">Customer</span><span style="font-weight:700;">${name}</span>
    </div>
    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:12px;">
      <span style="color:var(--muted);">Date</span><span style="font-weight:700;">${dateStr}</span>
    </div>
    <div class="divider"></div>
    <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px;">
      <span style="color:var(--muted);">DTF Film (${m}m × ₱${r}/m)</span>
      <span style="font-weight:600;">${fmt(t)}</span>
    </div>
    <div class="divider"></div>
    <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:var(--green);">
      <span>TOTAL</span><span>${fmt(t)}</span>
    </div>
    <div style="margin-top:16px;padding:10px;background:var(--bg-secondary);border-radius:8px;font-size:11px;color:var(--muted);text-align:center;">
      Thank you for your business! · passprints.
    </div>
  `;
}

function shareR() {
  const text = document.getElementById('receiptPaper')?.innerText || '';
  window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank');
}

// ═══════════════════════════════════════════
// AI AGENTS (local logic — no API needed)
// ═══════════════════════════════════════════
const agentDefs = {
  followup: {
    name: '🔔 Payment Chaser', color: 'var(--red)',
    welcome: (c) => c
      ? `Hi! I'll help you chase ${c}'s payment.\nUnpaid: ${fmt(clients.find(cl=>cl.name===c)?.unpaid_amount||0)}\n\nTry: "draft a polite reminder" or "write a firm message"`
      : `I can draft follow-up messages for unpaid customers.\nSelect a customer above or ask me anything!`,
    buildReply: (msg, c) => {
      const cl = clients.find(x=>x.name===c);
      const amount = cl ? fmt(cl.unpaid_amount) : 'the outstanding amount';
      if (msg.toLowerCase().includes('polite') || msg.toLowerCase().includes('reminder'))
        return `📩 Polite Reminder:\n\nHi ${c||'po'},\n\nJust a friendly reminder na may balance pa kayo sa amin na ${amount}.\n\nPwede ba natin i-settle this week? Para maayos ang records natin.\n\nSalamat! 😊\n– passprints.`;
      if (msg.toLowerCase().includes('firm') || msg.toLowerCase().includes('follow'))
        return `📩 Firm Follow-up:\n\nHello ${c||''},\n\nThis is a follow-up regarding your unpaid balance of ${amount} with passprints.\n\nKindly settle this at your earliest convenience.\n\nBPI: 9929260433\nGCash: 0956 832 0608\n\nThank you.`;
      return `For ${c||'this customer'} (${amount} unpaid):\n\nYou can ask me to:\n• "Draft a polite reminder"\n• "Write a firm message"\n• "Suggest payment terms"`;
    }
  },
  quote: {
    name: '📄 DTF Quote Builder', color: 'var(--accent)',
    welcome: () => `I'll calculate quotes for you!\n\nJust tell me the meters, like:\n"Quote for 45 meters"\n"How much for 200m?"`,
    buildReply: (msg) => {
      const match = msg.match(/(\d+\.?\d*)\s*m/i) || msg.match(/(\d+\.?\d*)/);
      if (!match) return `Please tell me the meters, e.g. "Quote for 35 meters"`;
      const m = parseFloat(match[1]), r = getRate(m), t = m * r;
      return `📋 DTF Quote:\n\n${m}m × ₱${r}/m = ${fmt(t)}\n\nTier: ${m<=19?'1–19m (₱170)':m<=50?'20–50m (₱160)':m<=100?'51–100m (₱150)':m<=200?'101–200m (₱140)':'200m+ (₱130)'}\n\n✅ Ready to send!`;
    }
  },
  report: {
    name: '📊 Business Analyst', color: '#5AC8FA',
    welcome: () => `Hi! I can analyze your sales data.\n\nTry:\n• "Show me this month's summary"\n• "Who owes money?"\n• "Top customers"`,
    buildReply: (msg) => {
      const unpaid = clients.filter(c=>parseFloat(c.unpaid_amount)>0);
      if (msg.toLowerCase().includes('unpaid') || msg.toLowerCase().includes('owes'))
        return `❗ Unpaid Balances:\n\n${unpaid.map(c=>`• ${c.name}: ${fmt(c.unpaid_amount)}`).join('\n')||'All customers are paid!'}\n\nTotal outstanding: ${fmt(unpaid.reduce((s,c)=>s+parseFloat(c.unpaid_amount),0))}`;
      if (msg.toLowerCase().includes('top') || msg.toLowerCase().includes('best'))
        return `🏆 Top Customers:\n\n${clients.slice(0,5).map((c,i)=>`${i+1}. ${c.name} – ${fmt(c.total_revenue)}`).join('\n')}`;
      return `📊 Quick Snapshot:\n\n✅ Paid revenue: ${fmt(statsCache.paid_revenue||0)}\n❗ Outstanding: ${fmt(statsCache.unpaid_total||0)}\n📦 Total orders: ${statsCache.total_orders||0}\n🏆 Top: ${clients[0]?.name||'–'} (${fmt(clients[0]?.total_revenue||0)})\n\nAsk me about specific customers or metrics!`;
    }
  },
  receipt: {
    name: '🧾 Receipt Generator', color: '#AF52DE',
    welcome: () => `I can generate receipt text for WhatsApp!\n\nTell me:\n"Receipt for [customer] [meters]m"\nExample: "Receipt for Wearkap 20m"`,
    buildReply: (msg) => {
      const m = (msg.match(/(\d+\.?\d*)\s*m/i)||msg.match(/(\d+\.?\d*)/))?.[1];
      const customer = msg.replace(/receipt/i,'').replace(/for/i,'').replace(/\d+\.?\d*m?/gi,'').trim() || 'Customer';
      if (!m) return `Please include the meters, e.g. "Receipt for Wearkap 20m"`;
      const meters = parseFloat(m), rate = getRate(meters), total = meters * rate;
      const ref = 'PP-' + Date.now().toString().slice(-6);
      return `🧾 *passprints.*\nDTF Film Printing\n\nReceipt #${ref}\nCustomer: ${customer}\nDate: ${new Date().toLocaleDateString('en-PH')}\n\nDTF Film: ${meters}m × ₱${rate}\nTOTAL: ${fmt(total)}\n\nGCash: 0956 832 0608\nThank you! 😊`;
    }
  }
};

let agentSelectedCustomer = {};
function openAgent(type) {
  const a = agentDefs[type];
  const pickerOptions = clients.map(c => {
    const hasUnpaid = parseFloat(c.unpaid_amount) > 0;
    return `<option value="${c.name}">${c.name}${hasUnpaid?' ⚠️ '+fmt(c.unpaid_amount):''}`;
  }).join('');
  const saved = agentSelectedCustomer[type] || '';
  openModal(`
    <div class="mhdr" style="background:${a.color};border-radius:16px 16px 0 0;">
      <button class="mclose" onclick="closeModal()" style="color:#fff;">← Back</button>
      <span class="mtitle" style="color:#fff;">${a.name}</span>
      <span class="ast">Online</span>
    </div>
    <div style="padding:10px 14px 6px;border-bottom:1px solid var(--border);background:var(--bg-secondary);">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--muted);margin-bottom:6px;">👤 Focus on Customer (optional)</div>
      <div style="display:flex;gap:8px;align-items:center;">
        <select id="agentCustomerPick" class="finput" style="margin:0;flex:1;font-size:13px;" onchange="onAgentCustomerChange('${type}')">
          <option value="">— All customers —</option>
          ${pickerOptions}
        </select>
      </div>
    </div>
    <div id="chatBox" style="padding:12px 14px;min-height:220px;max-height:320px;overflow-y:auto;">
      <div style="display:flex;"><div class="cbub cai">${a.welcome(saved).replace(/\n/g,'<br>')}</div></div>
    </div>
    <div style="display:flex;gap:8px;padding:8px 14px 4px;">
      <input class="cinp" id="cInp" placeholder="Type a message…" onkeydown="if(event.key==='Enter')sendMsg('${type}')"/>
      <button class="csend" onclick="sendMsg('${type}')"><i class="ti ti-send"></i></button>
    </div>
    <div style="padding:6px 14px 8px;font-size:10px;color:var(--muted);text-align:center;">AI Agent · Based on your live DTF data</div>
  `);
  if (saved) { const sel=document.getElementById('agentCustomerPick'); if(sel) sel.value=saved; }
}

function onAgentCustomerChange(type) {
  const sel = document.getElementById('agentCustomerPick');
  const c = sel?.value || '';
  agentSelectedCustomer[type] = c;
  const box = document.getElementById('chatBox');
  box.innerHTML = `<div style="display:flex;"><div class="cbub cai">${agentDefs[type].welcome(c).replace(/\n/g,'<br>')}</div></div>`;
}

function sendMsg(type) {
  const inp = document.getElementById('cInp');
  const txt = inp.value.trim(); if (!txt) return;
  const c = document.getElementById('agentCustomerPick')?.value || '';
  const box = document.getElementById('chatBox');
  box.innerHTML += `<div style="display:flex;justify-content:flex-end;"><div class="cbub cus">${txt}</div></div>`;
  inp.value = ''; box.scrollTop = box.scrollHeight;
  setTimeout(() => {
    const reply = agentDefs[type].buildReply(txt, c);
    box.innerHTML += `<div style="display:flex;"><div class="cbub cai">${reply.replace(/\n/g,'<br>')}</div></div>`;
    box.scrollTop = box.scrollHeight;
  }, 600);
}

// ═══════════════════════════════════════════
// MODAL
// ═══════════════════════════════════════════
function openModal(h) { document.getElementById('SHT').innerHTML=h; document.getElementById('OVL').classList.add('on'); }
function closeModal()  { document.getElementById('OVL').classList.remove('on'); }

// ═══════════════════════════════════════════
// NAVIGATION
// ═══════════════════════════════════════════
function showPage(name, btn) {
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('page-'+name).classList.add('active');
  if (btn) btn.classList.add('active');
  if (name==='dash')    loadDash();
  if (name==='clients') loadClients();
  if (name==='orders')  loadOrders();
}

// ═══════════════════════════════════════════
// THEME
// ═══════════════════════════════════════════
function toggleTheme(cb) {
  const html=document.documentElement, label=document.getElementById('themeLabel'), thumb=document.getElementById('toggleThumb');
  if (cb.checked) { html.setAttribute('data-theme','dark'); label.textContent='Dark'; thumb.textContent='🌙'; }
  else            { html.setAttribute('data-theme','light'); label.textContent='Light'; thumb.textContent='☀️'; }
}

// ═══════════════════════════════════════════
// MISC
// ═══════════════════════════════════════════
function copyText(number, label) {
  navigator.clipboard?.writeText(number);
  toast(label + ' number copied!');
}
function copyAllBankDetails() {
  navigator.clipboard?.writeText('BPI: 9929260433\nBDO: 005520304611\nGCash: 0956 832 0608');
  toast('All bank details copied!');
}

async function doLogout() {
  await fetch('api/logout.php', {method:'POST', credentials:'same-origin'});
  window.location.reload();
}

// ═══════════════════════════════════════════
// RIPPLE
// ═══════════════════════════════════════════
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn, .ibtn');
  if (!btn) return;
  const ripple = document.createElement('span');
  ripple.className = 'ripple-effect';
  const rect = btn.getBoundingClientRect();
  ripple.style.left = (e.clientX-rect.left)+'px'; ripple.style.top = (e.clientY-rect.top)+'px';
  btn.style.position='relative'; btn.style.overflow='hidden';
  btn.appendChild(ripple);
  ripple.addEventListener('animationend', ()=>ripple.remove());
});

// ═══════════════════════════════════════════
// START
// ═══════════════════════════════════════════
init();
</script>
<?php endif; ?>
</body>
</html>

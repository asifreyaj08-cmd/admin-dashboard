<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@4.2.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@5.0.8/dist/jspdf.plugin.autotable.min.js"></script>
    <style>
        /* ===== JMI Admin Dashboard: styles (matches the prototype PDF) ===== */
        :root {
            --navy: #0f1f3d; --muted: #64748b; --line: #e5eaf1; --bg: #f4f6fa;
            --green: #1fb65f; --green-d: #16a34a;
            --sb: #102f55; --sb-top: #0a2340; --sb-active: #1d527e; --gold: #d6a446; --sbw: 250px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--navy); font-size: 14px; min-height: 100vh; }
        button, input, select, textarea { font-family: inherit; }
        [hidden] { display: none !important; }
        svg.i { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; flex: none; }

        /* ---------- Sidebar ---------- */
        /* App-style layout: sidebar stays fixed on the left, only the content area scrolls */
        html, body { height: 100%; overflow: hidden; }
        .shell { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { height: 100%; flex: none; width: var(--sbw); background: var(--sb); display: flex; flex-direction: column; z-index: 40; transition: margin-left .25s; }
        .shell.collapsed .sidebar { margin-left: calc(-1 * var(--sbw)); }
        .sb-backdrop { display: none; }
        .sb-top { display: flex; align-items: center; gap: 12px; padding: 18px 16px; background: var(--sb-top); flex: none; }
        .sb-logo { width: 46px; height: 46px; background: #fff; display: grid; place-items: center; flex: none; }
        .sb-logo img { width: 100%; height: 100%; object-fit: contain; padding: 3px; }
        .sb-title b { display: block; color: #fff; font-size: 15px; font-weight: 700; }
        .sb-title small { color: #9fb3cc; font-size: 10px; letter-spacing: .08em; }
        .sb-nav { flex: 1; min-height: 0; overflow-y: auto; padding: 18px 14px; display: flex; flex-direction: column; gap: 6px; scrollbar-width: thin; scrollbar-color: #2a4a73 transparent; }
        .nav-item { display: flex; align-items: center; gap: 14px; width: 100%; padding: 12px 14px; border: 0; border-radius: 8px; background: none;
            color: #cdd8e6; font-size: 14px; font-weight: 500; text-align: left; text-decoration: none; cursor: pointer; }
        .nav-item:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-item.active { background: var(--sb-active); color: #fff; box-shadow: inset 3px 0 0 var(--gold); }
        .nav-item .chev { margin-left: auto; width: 16px; height: 16px; transition: transform .2s; }
        .nav-item[aria-expanded="true"] .chev { transform: rotate(90deg); }
        .sb-sub { flex: none; list-style: none; margin: 0 0 6px 24px; border-left: 2px solid #2a4a73; max-height: 240px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #2a4a73 transparent; }
        .sub-item { display: block; width: 100%; text-align: left; background: none; border: 0; color: #b9c7d8; font-size: 12px; line-height: 1.35; padding: 8px 10px; cursor: pointer; }
        .sub-item:hover { background: #17406b; color: #fff; }
        .sub-item.active { background: #17406b; color: #fff; font-weight: 600; box-shadow: inset 3px 0 0 var(--green); }
        .sb-foot { flex: none; padding: 14px; border-top: 1px solid #234468; }
        .sb-me { display: flex; align-items: center; gap: 12px; color: #fff; font-weight: 600; font-size: 13px; margin-bottom: 12px; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: #dfe6ee; color: var(--navy); display: grid; place-items: center; font-size: 11px; font-weight: 700; }
        .sb-logout { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border: 1px solid #2a4a73; border-radius: 8px;
            background: transparent; color: #cdd8e6; font-size: 13px; cursor: pointer; text-decoration: none; }
        .sb-logout:hover { background: rgba(255,255,255,.07); }

        /* ---------- Main area + top bar ---------- */
        .main { flex: 1; min-width: 0; height: 100%; overflow-y: auto; overflow-x: hidden; }
        .topbar { position: sticky; top: 0; z-index: 30; height: 72px; background: #fff; border-bottom: 1.5px solid var(--green);
            display: flex; align-items: center; justify-content: space-between; padding: 0 24px; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .menu-btn { display: grid; width: 44px; height: 40px; display: grid; place-items: center; background: #fff; border: 1.5px solid var(--green); border-radius: 8px; color: var(--navy); cursor: pointer; }
        .brand img { height: 46px; width: auto; }
        .session { display: flex; align-items: flex-end; gap: 12px; }
        .session label { display: block; font-size: 9px; font-weight: 700; letter-spacing: .04em; margin-bottom: 4px; }
        .sel { position: relative; }
        .sel svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; pointer-events: none; }
        .sel select { appearance: none; width: 150px; padding: 8px 28px 8px 32px; font-size: 12px; font-weight: 600; color: var(--navy);
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 10px center;
            border: 1px solid var(--green); border-radius: 8px; cursor: pointer; }
        .btn-update { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; font-size: 12px; font-weight: 700; color: #fff; background: var(--green-d); border: 0; border-radius: 8px; cursor: pointer; }
        .btn-update:hover { background: #15803d; }
        .btn-update svg { width: 14px; height: 14px; }

        /* ---------- Content ---------- */
        .content { padding: 24px; }
        section[id] { scroll-margin-top: 92px; }
        .cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-bottom: 22px; }
        .card, .panel { background: #fff; border: 1px solid var(--green); border-radius: 10px; }
        .stat { display: flex; align-items: center; gap: 14px; padding: 18px; }
        .stat .ico { width: 44px; height: 44px; border-radius: 10px; display: grid; place-items: center; flex: none; }
        .stat small { display: block; font-size: 11px; color: var(--muted); margin-bottom: 2px; }
        .stat b { font-size: 26px; font-weight: 700; line-height: 1.1; }
        .grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 22px; }
        .panel { padding: 22px; min-width: 0; }
        .panel h3 { font-size: 15px; font-weight: 500; margin-bottom: 14px; }
        .panel h3.bold { font-size: 17px; font-weight: 700; }
        .chart-box { position: relative; height: 270px; }
        .pie-wrap { display: flex; align-items: center; justify-content: center; gap: 36px; flex-wrap: wrap; padding: 10px 0; }
        .pie-box { position: relative; width: 240px; height: 240px; }
        .legend { border-collapse: collapse; font-size: 13px; }
        .legend td { padding: 7px 10px; }
        .legend .num { font-weight: 700; text-align: right; padding-left: 40px; }
        .legend .pct { color: #94a3b8; font-size: 12px; }
        .dot { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 10px; }

        .scope-head { margin-bottom: 18px; }
        .scope-head small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-bottom: 2px; }
        .scope-head h2 { font-size: 22px; font-weight: 700; }

        /* ---------- Student database ---------- */
        .tbl-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 1px 3px rgba(15,31,61,.06); overflow: hidden; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 16px 20px; border-bottom: 1px solid var(--line); }
        .tt { display: flex; align-items: center; gap: 12px; }
        .tt .ico { width: 36px; height: 36px; border-radius: 8px; background: #dff1ec; color: #0f5b4f; display: grid; place-items: center; }
        .tt h3 { font-size: 18px; font-weight: 700; }
        .tools { display: flex; gap: 10px; flex-wrap: wrap; }
        .search { position: relative; }
        .search svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: #94a3b8; pointer-events: none; }
        .tools input, .tools select { font-size: 13px; padding: 9px 12px; border: 1px solid var(--green); border-radius: 8px; background: #fff; color: var(--navy); }
        .tools input { width: 230px; padding-left: 32px; }
        .tools select { width: 190px; }
        .chip { margin: 12px 20px 0; display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px; background: #dcfce7; border-radius: 99px; font-size: 12px; }
        .chip button { border: 0; background: none; cursor: pointer; font-size: 12px; }
        .tbl-wrap { overflow-x: auto; }
        table.stu { width: 100%; min-width: 1060px; border-collapse: collapse; font-size: 13px; }
        table.stu th { text-align: left; padding: 12px 14px; font-size: 11px; font-weight: 600; letter-spacing: .03em; color: var(--muted); background: #f8fafc; white-space: nowrap; }
        table.stu td { padding: 14px; border-top: 1px solid #eef2f7; vertical-align: middle; color: #475569; }
        table.stu tbody tr:hover { background: #fafcff; }
        .sid { font-weight: 700; color: var(--navy) !important; white-space: nowrap; }
        .nm { display: flex; align-items: center; gap: 8px; font-weight: 700; color: var(--navy); white-space: nowrap; }
        .av { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; background: #e8edf5; font-size: 9px; font-weight: 700; flex: none; }
        .badge { background: #edf3f7; color: #475569; border-radius: 4px; padding: 3px 7px; font-size: 11px; font-weight: 500; white-space: nowrap; }
        table.stu a { color: #1d5f8f; text-decoration: none; }
        .btn-edit { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600; color: var(--green-d); background: #fff;
            border: 1px solid #d3e9dc; border-radius: 6px; padding: 5px 10px; cursor: pointer; box-shadow: 0 1px 2px rgba(15,31,61,.05); }
        .btn-edit svg { width: 12px; height: 12px; }
        .btn-edit:hover { background: #f0fdf4; }
        .empty { text-align: center; color: var(--muted); padding: 28px !important; }
        .count { padding: 12px 20px; font-size: 12px; color: var(--muted); border-top: 1px solid #eef2f7; }

        /* ---------- Edit popup + toast ---------- */
        .modal { position: fixed; inset: 0; background: rgba(15,31,61,.5); display: none; align-items: center; justify-content: center; z-index: 60; }
        .modal.open { display: flex; }
        .modal-box { background: #fff; border-radius: 12px; width: min(620px, 92vw); max-height: 90vh; overflow: auto; padding: 22px; }
        .modal-box h3 { font-size: 18px; font-weight: 700; }
        .muted { color: var(--muted); font-size: 12px; margin-bottom: 14px; }
        .fgrid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 12px; }
        .modal-box label { display: block; font-size: 12px; font-weight: 600; }
        .modal-box input, .modal-box select, .modal-box textarea { display: block; width: 100%; margin-top: 4px; font-size: 13px; font-weight: 400; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .modal-box .full { margin-bottom: 16px; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; }
        .btn-ghost:disabled { opacity: .45; cursor: default; }
        .btn-update:disabled { opacity: .6; cursor: default; }
        .tag { display: inline-block; margin-left: 8px; padding: 1px 7px; border-radius: 99px; font-size: 10px; font-weight: 700; letter-spacing: .04em; vertical-align: middle; }
        .tag-new { background: #dcfce7; color: #15803d; }
        .tag-edit { background: #fef3c7; color: #b45309; }
        tr.row-new td { background: #f6fef9; }
        tr.row-edited td { background: #fffbeb; }
        .pager { display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding: 10px 20px 14px; font-size: 12px; color: var(--muted); }
        .pager[hidden] { display: none; }
        .form-error { margin: 0 0 12px; padding: 8px 12px; border-radius: 8px; background: #fef2f2; color: #b91c1c; font-size: 12px; }
        #changes { margin-top: 22px; }
        .changes { list-style: none; margin: 0; padding: 0; }
        .changes li { display: flex; gap: 10px; align-items: flex-start; padding: 10px 0; border-top: 1px solid #eef2f7; font-size: 13px; }
        .changes li .tag { margin: 2px 0 0; flex: none; }
        .changes time { display: block; margin-top: 2px; font-size: 11px; color: var(--muted); }
        .changes .muted2 { color: var(--muted); font-size: 12px; }
        .changes .empty { display: block; color: var(--muted); }
        .btn-ghost { font-size: 12px; font-weight: 600; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 16px; cursor: pointer; }
        .toast { position: fixed; right: 20px; bottom: 20px; background: var(--navy); color: #fff; padding: 10px 16px; border-radius: 8px; font-size: 13px; opacity: 0; transition: opacity .2s; pointer-events: none; z-index: 70; }
        .toast.show { opacity: 1; }

        /* ---------- Small screens ---------- */
        .rep-body { padding: 20px; }
        .rep-body h4 { font-size: 15px; margin: 22px 0 8px; }
        .rep-sub { color: var(--muted); font-size: 13px; }
        .rep-check { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; }
        #rep-session, #rep-dept { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; font-size: 12px; max-width: 260px; }
        @media (max-width: 1100px) { .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } .grid2 { grid-template-columns: minmax(0, 1fr); } }
        @media (max-width: 900px) {
            .brand img { height: 36px; } .fgrid { grid-template-columns: 1fr; }
            /* phone / small tablet: sidebar becomes a drawer, opened with the menu button */
            .menu-btn { display: grid; }
            .shell.collapsed .sidebar { margin-left: 0; }
            .sidebar { position: fixed; inset: 0 auto 0 0; transform: translateX(-100%); transition: transform .25s; }
            .shell.sb-open .sidebar { transform: none; }
            .shell.sb-open .sb-backdrop { display: block; position: fixed; inset: 0; background: rgba(15,31,61,.45); z-index: 35; }
        }
    </style>
</head>
<body>
    {{ $slot }}
</body>
</html>
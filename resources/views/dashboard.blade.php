@php
    // Phase 1: lists are written here. In a later phase they come from the database.
    $departments = [
        'Department Of Adult And Continuing Education And Extension',
        'Department Of Applied Art',
        'Department Of Applied Sciences & Humanities',
        'Department Of Arabic',
        'Department Of Architecture',
        'Department Of Art Education',
        'Department Of Art History & Art Appreciation',
        'Department Of Biosciences',
        'Department Of Biotechnology',
        'Department Of Chemistry',
        'Department Of Civil Engineering',
        'Department Of Commerce And Business Studies',
        'Department Of Computer Engineering',
        'Department Of Computer Science',
        'Department Of Design And Innovation',
        'Department Of Economics',
        'Department Of Educational Studies',
        'Department Of Electrical Engineering',
        'Department Of Electronics & Communication Engineering',
        'Department Of Environmental Science',
        'Department Of English',
        'Department Of Foreign Languages',
        'Department Of Geography',
        'Department Of Graphic Art',
        'Department Of Hindi',
        'Department Of History And Culture',
        'Department Of Hospital Management And Hospice Studies',
        'Department Of Islamic Studies',
        'Department Of Mathematics',
        'Department Of Mechanical Engineering',
        'Department Of Management Studies',
        'Department Of Painting',
        'Department Of Persian',
        'Department Of Physics',
        'Department Of Political Science',
        'Department Of Psychology',
        'Department Of Sanskrit',
        'Department Of Sculpture',
        'Department Of Social Work',
        'Department Of Sociology',
        'Department Of Teacher Training & Non-Formal Education',
        'Department Of Tourism And Hospitality Management',
        'University Polytechnic',
        'Department Of Urdu',
        'Department Of Planning',
        'Department Of Law',
        'Department Of Medical Sciences',
        'Department Of Dental Sciences',
    ];
    $faculties = [
        'Faculty of Architecture And Ekistics',
        'Faculty of Engineering And Technology',
        'Faculty of Education',
        'Faculty of Law',
        'Faculty of Dentistry',
        'Faculty of Fine Arts',
        'Faculty of Humanities And Languages',
        'Faculty of Management Studies',
        'Faculty of Sciences',
        'Faculty of Social Sciences',
        'Faculty of Life Sciences',
    ];
@endphp
<x-layout title="Dashboard">
<div class="shell" id="shell">

    {{-- ================= SIDEBAR ================= --}}
    <div class="sb-backdrop" id="sb-backdrop"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sb-top">
            <div class="sb-logo"><img src="{{ asset('Image/JMI_Logo.png') }}" alt="JMI Logo"></div>
            <div class="sb-title"><b>JMI University</b><small>ADMIN PORTAL</small></div>
        </div>

        <nav class="sb-nav">
            <a href="#overview" class="nav-item active" data-nav data-view="dashboard">
                <svg class="i" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                Dashboard
            </a>

            <button type="button" class="nav-item" id="department-toggle" aria-controls="department-list" aria-expanded="false">
                <svg class="i" viewBox="0 0 24 24"><path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10M2 10l10-6 10 6z"/></svg>
                Department
                <svg class="i chev" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>
            </button>
            <ul class="sb-sub" id="department-list" hidden>
                @foreach ($departments as $d)
                    <li><button type="button" class="sub-item" data-department="{{ $d }}">{{ $d }}</button></li>
                @endforeach
            </ul>

            <a href="#students" class="nav-item" data-nav data-view="students">
                <svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.7a3.5 3.5 0 0 1 0 6.6M18.5 14.3c1.9.8 3 2.6 3 5.7"/></svg>
                Students
            </a>

            <button type="button" class="nav-item" id="faculty-toggle" aria-controls="faculty-list" aria-expanded="false">
                <svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.7a3.5 3.5 0 0 1 0 6.6M18.5 14.3c1.9.8 3 2.6 3 5.7"/></svg>
                Faculty of Studies
                <svg class="i chev" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>
            </button>
            <ul class="sb-sub" id="faculty-list" hidden>
                @foreach ($faculties as $f)
                    <li><button type="button" class="sub-item" data-faculty="{{ $f }}">{{ $f }}</button></li>
                @endforeach
            </ul>

            <a href="#admissions" class="nav-item" data-nav data-view="dashboard" data-target="admissions">
                <svg class="i" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                Admissions
            </a>
            <a href="#" class="nav-item" data-soon="Course Categories">
                <svg class="i" viewBox="0 0 24 24"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
                Course Categories
            </a>
            <a href="#reports" class="nav-item" data-nav data-view="reports">
                <svg class="i" viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6z"/><path d="M10 17v-3M13 17v-5M16 17v-2"/></svg>
                Reports
            </a>
            <a href="#" class="nav-item" data-soon="Settings">
                <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/></svg>
                Settings
            </a>
        </nav>

        <div class="sb-foot">
            <div class="sb-me"><span class="avatar">AA</span> Admin Profile</div>
            <a href="#" class="sb-logout" data-soon="Logout">
                <svg class="i" viewBox="0 0 24 24"><path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/></svg>
                Logout
            </a>
        </div>
    </aside>

    {{-- ================= MAIN AREA ================= --}}
    <div class="main" id="main">

        <header class="topbar">
            <div class="brand">
                <button class="menu-btn" id="menu-btn" type="button" aria-label="Toggle menu">
                    <svg class="i" viewBox="0 0 24 24" style="width:24px;height:24px"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 12h8M8 15h8"/></svg>
                </button>
                <img src="{{ asset('Image/Jamia_logo.png') }}" alt="Jamia Millia Islamia">
            </div>
            <div class="session">
                <div>
                    <label for="session">ACADEMIC SESSION</label>
                    <div class="sel">
                        <svg class="i" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                        <select id="session">
                            @foreach (['2026-2027', '2025-2026', '2024-2025', '2023-2024', '2022-2023'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="button" class="btn-update" id="btn-update">
                    <svg class="i" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
                    Update
                </button>
            </div>
        </header>

        <main class="content">

            <section id="overview" class="cards">
                <div class="card stat">
                    <span class="ico" style="background:#e8f1fb;color:#1d4e89"><svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.7a3.5 3.5 0 0 1 0 6.6M18.5 14.3c1.9.8 3 2.6 3 5.7"/></svg></span>
                    <div><small>Total Students</small><b id="c-total">0</b></div>
                </div>
                <div class="card stat">
                    <span class="ico" style="background:#ece9fb;color:#4c4c9a"><svg class="i" viewBox="0 0 24 24"><path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10M2 10l10-6 10 6z"/></svg></span>
                    <div><small>University Programs</small><b id="c-univ">0</b></div>
                </div>
                <div class="card stat">
                    <span class="ico" style="background:#e0f2ec;color:#1c7a63"><svg class="i" viewBox="0 0 24 24"><path d="M3 21V10l9-6 9 6v11M9 21v-6h6v6"/></svg></span>
                    <div><small>School Programs</small><b id="c-school">0</b></div>
                </div>
                <div class="card stat">
                    <span class="ico" style="background:#fbf0dc;color:#a16207"><svg class="i" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h2M13 8h2M9 12h2M13 12h2M10 21v-4h4v4"/></svg></span>
                    <div><small>R.C.A.</small><b id="c-rca">0</b></div>
                </div>
            </section>

            <section id="admissions">
                <div class="grid2">
                    <div class="panel">
                        <h3 class="bold">Enrollment by Social Category</h3>
                        <div class="pie-wrap">
                            <div class="pie-box"><canvas id="chart-pie"></canvas></div>
                            <table class="legend" id="legend"></table>
                        </div>
                    </div>
                    <div class="panel">
                        <h3>University Admission Overview</h3>
                        <div class="chart-box"><canvas id="chart-uni"></canvas></div>
                    </div>
                    <div class="panel">
                        <h3>School Admission Overview</h3>
                        <div class="chart-box"><canvas id="chart-school"></canvas></div>
                    </div>
                </div>
            </section>

            <section id="students" class="tbl-card" hidden>
                <div class="toolbar">
                    <div class="tt">
                        <span class="ico"><svg class="i" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg></span>
                        <h3>Student Database</h3>
                    </div>
                    <div class="tools">
                        <div class="search">
                            <svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input type="search" id="search" placeholder="Search students..." autocomplete="off">
                        </div>
                        <select id="dept-filter">
                            <option value="">All Departments</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn-update" id="btn-add">+ Add Student</button>
                    </div>
                </div>
                <div class="tbl-wrap">
                    <table class="stu">
                        <thead>
                            <tr>
                                <th>STUDENT ID</th><th>NAME</th><th>FATHER'S NAME</th><th>DEPARTMENT</th><th>COURSE</th>
                                <th>CATEGORY</th><th>PHONE</th><th>EMAIL</th><th>DOB</th><th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="stu-body"></tbody>
                    </table>
                </div>
                <p class="count" id="stu-count"></p>
                <div class="pager" id="stu-pager" hidden></div>
            </section>

            {{-- what was added / edited from this page (read from the student_edits table) --}}
            <section id="changes" class="panel" hidden>
                <h3 class="bold">Recent Changes</h3>
                <ul class="changes" id="changes-list"></ul>
            </section>

            {{-- ================= REPORTS ================= --}}
            <div id="view-reports" hidden>
                <div class="tbl-card">
                    <div class="toolbar">
                        <div class="tt"><h3>Admission Report</h3></div>
                        <div class="tools">
                            <select id="rep-session" aria-label="Year">
                                @foreach (['2026-2027', '2025-2026', '2024-2025', '2023-2024', '2022-2023'] as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                            <select id="rep-dept" aria-label="Branch / Department">
                                <option value="">All Departments</option>
                                @foreach ($departments as $d)
                                    <option value="{{ $d }}">{{ $d }}</option>
                                @endforeach
                            </select>
                            <label class="rep-check"><input type="checkbox" id="rep-students"> Student list</label>
                            <button type="button" class="btn-update" id="rep-download" disabled>Download PDF</button>
                        </div>
                    </div>
                    <div class="rep-body" id="rep-body"></div>
                </div>
            </div>

            {{-- ===== Department and Faculty of Studies: each has its own view (own numbers, own charts, own student list) ===== --}}
            @foreach (['department' => 'Department', 'faculty' => 'Faculty of Studies'] as $key => $label)
            <div id="view-{{ $key }}" hidden>
                <div class="scope-head">
                    <small>{{ $label }}</small>
                    <h2 id="{{ $key }}-title"></h2>
                </div>

                <div class="cards">
                    <div class="card stat">
                        <span class="ico" style="background:#e8f1fb;color:#1d4e89"><svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.7a3.5 3.5 0 0 1 0 6.6M18.5 14.3c1.9.8 3 2.6 3 5.7"/></svg></span>
                        <div><small>Total Students</small><b id="{{ $key }}-c-total">0</b></div>
                    </div>
                    <div class="card stat">
                        <span class="ico" style="background:#ece9fb;color:#4c4c9a"><svg class="i" viewBox="0 0 24 24"><path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10M2 10l10-6 10 6z"/></svg></span>
                        <div><small>Programs</small><b id="{{ $key }}-c-programs">0</b></div>
                    </div>
                    <div class="card stat">
                        <span class="ico" style="background:#e0f2ec;color:#1c7a63"><svg class="i" viewBox="0 0 24 24"><path d="M3 21V10l9-6 9 6v11M9 21v-6h6v6"/></svg></span>
                        <div><small>Took Admission</small><b id="{{ $key }}-c-admitted">0</b></div>
                    </div>
                    <div class="card stat">
                        <span class="ico" style="background:#fbf0dc;color:#a16207"><svg class="i" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h2M13 8h2M9 12h2M13 12h2M10 21v-4h4v4"/></svg></span>
                        <div><small>Seat Vacant</small><b id="{{ $key }}-c-vacant">0</b></div>
                    </div>
                </div>

                <div class="grid2">
                    <div class="panel">
                        <h3 class="bold">Enrollment by Social Category</h3>
                        <div class="pie-wrap">
                            <div class="pie-box"><canvas id="{{ $key }}-pie"></canvas></div>
                            <table class="legend" id="{{ $key }}-legend"></table>
                        </div>
                    </div>
                    <div class="panel">
                        <h3>University Admission Overview</h3>
                        <div class="chart-box"><canvas id="{{ $key }}-uni"></canvas></div>
                    </div>
                </div>

                <div class="tbl-card">
                    <div class="toolbar">
                        <div class="tt">
                            <span class="ico"><svg class="i" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg></span>
                            <h3>Student List</h3>
                        </div>
                        <div class="tools">
                            <div class="search">
                                <svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                                <input type="search" id="{{ $key }}-search" placeholder="Search students..." autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="tbl-wrap">
                        <table class="stu">
                            <thead>
                                <tr>
                                    <th>STUDENT ID</th><th>NAME</th><th>FATHER'S NAME</th><th>DEPARTMENT</th><th>COURSE</th>
                                    <th>CATEGORY</th><th>PHONE</th><th>EMAIL</th><th>DOB</th><th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody id="{{ $key }}-body"></tbody>
                        </table>
                    </div>
                    <p class="count" id="{{ $key }}-count"></p>
                    <div class="pager" id="{{ $key }}-pager" hidden></div>
                </div>
            </div>
            @endforeach

        </main>
    </div>
</div>

{{-- ================= EDIT POPUP (same page) ================= --}}
<div class="modal" id="modal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <h3 id="modal-title">Edit student</h3>
        <p class="muted" id="modal-sub"></p>
        <form id="edit-form">
            <div class="fgrid">
                <label>Name<input id="f-name" required></label>
                <label>Father's name<input id="f-father" required></label>
                <label>Course<select id="f-program" required></select></label>
                <label>Category
                    <select id="f-category" required>
                        <option>General</option><option>OBC</option><option>SC/ST</option><option>PWD</option>
                    </select>
                </label>
                <label>Phone<input id="f-phone" required></label>
                <label>Email<input id="f-email" type="email" required></label>
                <label>Date of birth<input id="f-dob" type="date" required></label>
            </div>
            <label class="full"><span id="reason-text">Reason for correction (required)</span>
                <textarea id="f-reason" rows="2" required placeholder="Example: category certificate shows OBC"></textarea>
            </label>
            <p class="form-error" id="form-error" hidden></p>
            <div class="actions">
                <button type="button" class="btn-ghost" id="modal-cancel">Cancel</button>
                <button type="submit" class="btn-update" id="modal-save">Save changes</button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast" role="status"></div>

@verbatim
<script>
    /* =====================================================================
       This page reads everything from the MySQL database through /api/... (DashboardApiController).
       Nothing on this page is typed in by hand any more.
       ===================================================================== */

    /* ============ HELPERS ============ */
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fmtNum = (v) => Number(v).toLocaleString('en-IN');
    const fmtDob = (iso) => { const d = new Date(String(iso).slice(0, 10) + 'T00:00:00'); return isNaN(d) ? esc(iso) : d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }); };
    const fmtDateTime = (s) => { const d = new Date(String(s).replace(' ', 'T')); return isNaN(d) ? '' : d.toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }); };
    const initials = (n) => { const w = String(n).split(' ').filter(Boolean); return ((w[0] || '')[0] + (w.length > 1 ? w[w.length - 1][0] : '')).toUpperCase(); };
    let toastTimer;
    function toast(msg, ms = 2400) { const t = $('toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toastTimer); toastTimer = setTimeout(() => t.classList.remove('show'), ms); }

    /* ============ TALKING TO THE SERVER ============ */
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    async function api(method, url, body) {
        const res = await fetch(url, {
            method, credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, ...(body ? { 'Content-Type': 'application/json' } : {}) },
            body: body ? JSON.stringify(body) : undefined
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) { const err = new Error(data.message || 'Request failed (' + res.status + ')'); err.errors = data.errors || null; throw err; }
        return data;
    }
    const qs = (o) => new URLSearchParams(Object.entries(o).filter(([, v]) => v !== '' && v != null)).toString();
    const session = () => $('session').value;

    const CAT_COLORS = { 'General': '#4472C4', 'OBC': '#ED7D31', 'SC/ST': '#FFC000', 'PWD': '#C9C9C9' };
    const withColors = (d) => ({ ...d, categories: d.categories.map(c => ({ ...c, color: CAT_COLORS[c.name] })) });

    const fetchDashboard    = async () => withColors(await api('GET', '/api/dashboard?' + qs({ session: session() })));
    const fetchScopedStats  = async (kind, name) => withColors(await api('GET', '/api/stats?' + qs({ kind, name, session: session() })));
    const fetchStudentsPage = (params) => api('GET', '/api/students?' + qs({ session: session(), ...params }));
    const fetchChanges      = () => api('GET', '/api/changes');
    const fetchPrograms     = () => api('GET', '/api/programs');

    /* ============ CHARTS ============ */
    const STAGES = ['Applied', 'Entrance', 'Selected', 'Took Admission', 'Seat Vacant'];
    const valueLabels = {
        id: 'valueLabels',
        afterDatasetsDraw(chart) {
            const ctx = chart.ctx; ctx.save();
            ctx.font = '600 11px "DM Sans", sans-serif'; ctx.fillStyle = '#0f1f3d'; ctx.textAlign = 'center';
            chart.getDatasetMeta(0).data.forEach((bar, i) => ctx.fillText(chart.data.datasets[0].data[i], bar.x, bar.y - 7));
            ctx.restore();
        }
    };
    const pieLabels = {
        id: 'pieLabels',
        afterDatasetsDraw(chart) {
            const ds = chart.data.datasets[0].data, total = ds.reduce((a, b) => a + b, 0) || 1, ctx = chart.ctx;
            ctx.save(); ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = '#1f2937';
            chart.getDatasetMeta(0).data.forEach((arc, i) => {
                const p = arc.getCenterPoint(), pct = Math.round(ds[i] / total * 100);
                const stacked = (arc.endAngle - arc.startAngle) < 0.9 || (p.x - arc.x) > arc.outerRadius * 0.3;
                const small = (arc.endAngle - arc.startAngle) < 0.9;
                ctx.font = (small ? '10px' : '12px') + ' "DM Sans", sans-serif';
                if (stacked) { const lh = small ? 11 : 15; ctx.fillText(pct + '%', p.x, p.y - lh); ctx.fillText('+', p.x, p.y); ctx.fillText(ds[i], p.x, p.y + lh); }
                else ctx.fillText(pct + '% + ' + ds[i], p.x, p.y);
            });
            ctx.restore();
        }
    };
    function makeBar(canvasId, colors) {
        return new Chart($(canvasId), {
            type: 'bar',
            data: { labels: STAGES, datasets: [{ data: [], backgroundColor: colors, borderRadius: 3, maxBarThickness: 42 }] },
            options: {
                maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grace: '8%', border: { display: false }, grid: { color: '#eef2f7' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                    x: { grid: { display: false }, border: { color: '#cbd5e1' }, ticks: { color: '#64748b', font: { size: 11 } } }
                }
            },
            plugins: [valueLabels]
        });
    }
    const UNI_COLORS    = ['#0070C0', '#2F80ED', '#00B050', '#7C3AED', '#9B59B6'];
    const SCHOOL_COLORS = ['#FF0000', '#FFFF00', '#BFF000', '#00FFFF', '#BF00FF'];
    function makePie(canvasId) {
        return new Chart($(canvasId), {
            type: 'pie',
            data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: '#fff', borderWidth: 3 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } } },
            plugins: [pieLabels]
        });
    }
    const pieChart    = makePie('chart-pie');
    const uniChart    = makeBar('chart-uni',    UNI_COLORS);
    const schoolChart = makeBar('chart-school', SCHOOL_COLORS);

    /* draws pie + legend + 2 bar charts from one data object (used by Dashboard, Department and Faculty views) */
    function paintCharts(ch, legendId, d) {
        const total = d.categories.reduce((a, c) => a + c.count, 0) || 1;
        ch.pie.data.labels = d.categories.map(c => c.name);
        ch.pie.data.datasets[0].data = d.categories.map(c => c.count);
        ch.pie.data.datasets[0].backgroundColor = d.categories.map(c => c.color);
        ch.pie.update();
        $(legendId).innerHTML = d.categories.map(c =>
            `<tr><td><span class="dot" style="background:${c.color}"></span>${esc(c.name)}</td><td class="num">${c.count}</td><td class="pct">${Math.round(c.count / total * 100)}%</td></tr>`
        ).join('');
        ch.uni.data.datasets[0].data = d.university;  ch.uni.update();
        if (ch.school) { ch.school.data.datasets[0].data = d.school; ch.school.update(); }
    }
    function renderDashboard(d) {
        $('c-total').textContent = fmtNum(d.summary.total);
        $('c-univ').textContent = fmtNum(d.summary.university);
        $('c-school').textContent = fmtNum(d.summary.school);
        $('c-rca').textContent = fmtNum(d.summary.rca);
        paintCharts({ pie: pieChart, uni: uniChart, school: schoolChart }, 'legend', d);
    }

    const scopedCharts = {};                                // created the first time a view is opened
    function paintScoped(kind, d) {
        if (!scopedCharts[kind]) scopedCharts[kind] = { pie: makePie(kind + '-pie'), uni: makeBar(kind + '-uni', UNI_COLORS) };
        $(kind + '-c-total').textContent    = fmtNum(d.summary.total);
        $(kind + '-c-programs').textContent = fmtNum(d.summary.programs);
        $(kind + '-c-admitted').textContent = fmtNum(d.summary.admitted);
        $(kind + '-c-vacant').textContent   = fmtNum(d.summary.vacant);
        paintCharts(scopedCharts[kind], kind + '-legend', d);
    }


    /* ============ STUDENT TABLES + VIEWS ============ */
    /* Students, Department and Faculty of Studies are 3 separate views. Only one is shown at a time. */
    const VIEW_SECTIONS = { dashboard: ['overview', 'admissions'], department: ['view-department'], faculty: ['view-faculty'], students: ['students', 'changes'], reports: ['view-reports'] };
    const TABLES = {
        students:   { body: 'stu-body',        count: 'stu-count',        pager: 'stu-pager' },
        department: { body: 'department-body', count: 'department-count', pager: 'department-pager' },
        faculty:    { body: 'faculty-body',    count: 'faculty-count',    pager: 'faculty-pager' }
    };
    const pageOf  = { students: 1, department: 1, faculty: 1 };
    const loadSeq = { students: 0, department: 0, faculty: 0 };
    const rowCache = {};                                   // student_id -> row (used by the edit popup)
    const SEARCH_ID = { students: 'search', department: 'department-search', faculty: 'faculty-search' };
    const state = { search: { students: '', department: '', faculty: '' }, deptSelect: '' };   // search text of each list, department filter of the Students list
    const view  = { name: 'dashboard', value: '' };        // which view is open now

    const PENCIL = '<svg class="i" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>';
    function changeBadge(s) {
        const tip = s.last_change ? ` title="Last change: ${esc(fmtDateTime(s.last_change))}"` : '';
        return (s.is_new ? `<span class="tag tag-new"${tip}>NEW</span>` : '') + (s.is_edited ? `<span class="tag tag-edit"${tip}>EDITED</span>` : '');
    }
    function rowHtml(s) {
        return `
            <tr class="${s.is_new ? 'row-new' : (s.is_edited ? 'row-edited' : '')}">
                <td class="sid">${esc(s.student_id)}</td>
                <td><span class="nm"><span class="av">${esc(initials(s.name))}</span>${esc(s.name)}</span>${changeBadge(s)}</td>
                <td>${esc(s.father_name)}</td>
                <td><span class="badge">${esc((s.department || 'School / R.C.A.').replace(/^Department Of /, ''))}</span></td>
                <td>${esc(s.course)}</td>
                <td>${esc(s.category)}</td>
                <td>${esc(s.phone)}</td>
                <td><a href="mailto:${esc(s.email)}">${esc(s.email)}</a></td>
                <td>${fmtDob(s.dob)}</td>
                <td><button type="button" class="btn-edit" data-id="${esc(s.student_id)}">${PENCIL}Edit</button></td>
            </tr>`;
    }
    function renderPager(key, res) {
        const el = $(TABLES[key].pager);
        el.hidden = res.last_page <= 1;
        el.innerHTML = `<button type="button" class="btn-ghost" data-page="${res.page - 1}" ${res.page <= 1 ? 'disabled' : ''}>&larr; Previous</button>`
            + `<span>Page ${res.page} of ${res.last_page}</span>`
            + `<button type="button" class="btn-ghost" data-page="${res.page + 1}" ${res.page >= res.last_page ? 'disabled' : ''}>Next &rarr;</button>`;
    }
    /* asks the server for one page of students (search, department filter, faculty filter all happen in SQL) */
    async function loadTable(key) {
        const cfg = TABLES[key], seq = ++loadSeq[key];
        const params = { page: pageOf[key], per_page: 20, search: state.search[key].trim() };
        if (key === 'students') params.department = state.deptSelect;
        else params[key] = view.value;
        const res = await fetchStudentsPage(params);
        if (seq !== loadSeq[key]) return;                  // an newer request was already made
        pageOf[key] = res.page;
        res.data.forEach(s => { rowCache[s.student_id] = s; });
        $(cfg.body).innerHTML = res.data.length ? res.data.map(rowHtml).join('')
            : `<tr><td colspan="10" class="empty">${res.searching ? 'No student matches your search.' : 'No students are listed here. Type in the search box to find a student.'}</td></tr>`;
        const from = res.total ? (res.page - 1) * res.per_page + 1 : 0, to = Math.min(res.page * res.per_page, res.total);
        $(cfg.count).textContent = res.searching
            ? `Search result: ${fmtNum(res.total)} of ${fmtNum(res.all_total)} students`
            : `Showing ${fmtNum(from)}–${fmtNum(to)} of ${fmtNum(res.total)} listed students. Search to find any of the ${fmtNum(res.all_total)} students.`;
        renderPager(key, res);
    }
    Object.keys(TABLES).forEach(key => $(TABLES[key].pager).addEventListener('click', (e) => {
        const b = e.target.closest('button[data-page]'); if (!b || b.disabled) return;
        pageOf[key] = Number(b.dataset.page);
        loadTable(key).catch(showLoadError);
    }));

    /* ---- "Recent changes": what was added / edited from this page ---- */
    const FIELD_LABELS = { name: 'Name', father_name: "Father's name", course: 'Course', category: 'Category', phone: 'Phone', email: 'Email', dob: 'Date of birth' };
    function renderChanges(list) {
        $('changes-list').innerHTML = list.length ? list.map(c => {
            const when = `<time>${esc(fmtDateTime(c.changed_at))}</time>`;
            if (c.action === 'ADD') {
                return `<li><span class="tag tag-new">NEW</span><div><b>${esc(c.student_name)}</b> <span class="muted2">(${esc(c.student_code)})</span> was added ${c.reason ? `<span class="muted2">· Note: ${esc(c.reason)}</span>` : ''}${when}</div></li>`;
            }
            const show = (v) => c.field_name === 'dob' ? fmtDob(v) : esc(v);
            return `<li><span class="tag tag-edit">EDITED</span><div><b>${esc(c.student_name)}</b> <span class="muted2">(${esc(c.student_code)})</span> · ${esc(FIELD_LABELS[c.field_name] || c.field_name)}: <s>${show(c.old_value)}</s> &rarr; <b>${show(c.new_value)}</b> <span class="muted2">· Reason: ${esc(c.reason)}</span>${when}</div></li>`;
        }).join('') : '<li class="empty">Nothing has been added or edited yet.</li>';
    }
    async function loadChanges() { renderChanges((await fetchChanges()).data); }

    /* ---- Department / Faculty page: cards + charts of that one department / faculty ---- */
    async function renderScoped() {
        const kind = view.name, value = view.value;
        if (kind !== 'department' && kind !== 'faculty') return;
        $(kind + '-title').textContent = value;
        const [d] = await Promise.all([fetchScopedStats(kind, value), loadTable(kind)]);
        if (view.name !== kind || view.value !== value) return;          // user already clicked something else
        paintScoped(kind, d);
    }

    const showLoadError = (e) => toast('Could not load data: ' + e.message, 5000);
    /* reloads whatever is on screen right now */
    async function refreshCurrent() {
        try {
            if (view.name === 'dashboard') renderDashboard(await fetchDashboard());
            else if (view.name === 'students') await Promise.all([loadTable('students'), loadChanges()]);
            else if (view.name === 'reports') await loadReport();
            else await renderScoped();
        } catch (e) { showLoadError(e); }
    }

    function showView(name, value = '') {
        view.name = name; view.value = value; pageOf[name] = 1;
        if (name === 'department' || name === 'faculty') { state.search[name] = ''; $(SEARCH_ID[name]).value = ''; }
        Object.values(VIEW_SECTIONS).flat().forEach(id => { $(id).hidden = true; });
        VIEW_SECTIONS[name].forEach(id => { $(id).hidden = false; });
        document.querySelectorAll('.sub-item').forEach(b => b.classList.toggle('active',
            (name === 'department' && b.dataset.department === value) || (name === 'faculty' && b.dataset.faculty === value)));
        document.querySelectorAll('[data-nav]').forEach(a => a.classList.toggle('active', a.dataset.view === name && !a.dataset.target));
        $('department-toggle').classList.toggle('active', name === 'department');
        $('faculty-toggle').classList.toggle('active', name === 'faculty');
        if (name === 'dashboard') [pieChart, uniChart, schoolChart].forEach(c => c.resize());
        if (scopedCharts[name]) Object.values(scopedCharts[name]).forEach(c => c.resize());
        $('main').scrollTop = 0;
        return refreshCurrent();
    }

    const searchTimer = {};
    Object.keys(TABLES).forEach(key => $(SEARCH_ID[key]).addEventListener('input', (e) => {
        state.search[key] = e.target.value; pageOf[key] = 1;
        clearTimeout(searchTimer[key]); searchTimer[key] = setTimeout(() => loadTable(key).catch(showLoadError), 300);   // asks the database after you stop typing
    }));
    $('dept-filter').addEventListener('change', (e) => { state.deptSelect = e.target.value; pageOf.students = 1; loadTable('students').catch(showLoadError); });

    /* Sidebar: Department / Faculty items open their own view, Students and Dashboard open theirs */
    document.querySelectorAll('.sub-item').forEach(btn => btn.addEventListener('click', () => {
        const isDept = btn.hasAttribute('data-department');
        showView(isDept ? 'department' : 'faculty', isDept ? btn.dataset.department : btn.dataset.faculty);
    }));
    document.querySelectorAll('[data-soon]').forEach(a => a.addEventListener('click', (e) => { e.preventDefault(); toast(a.dataset.soon + ': coming soon'); }));
    document.querySelectorAll('[data-nav]').forEach(a => a.addEventListener('click', async (e) => {
        e.preventDefault();
        await showView(a.dataset.view);
        if (a.dataset.target) { document.querySelectorAll('[data-nav]').forEach(x => x.classList.toggle('active', x === a)); $(a.dataset.target).scrollIntoView({ behavior: 'smooth' }); }
    }));

    /* ============ REPORTS + PDF ============ */
    let report = null, reportSeq = 0;

    /* the same sections are used for the screen and for the PDF, so both always match */
    function reportSections(r) {
        const s = r.summary;
        const total = r.categories.reduce((a, c) => a + c.count, 0) || 1;
        const sections = [
            { title: 'Summary', head: ['Total Students', 'University', 'School', 'R.C.A.'], rows: [[s.total, s.university, s.school, s.rca]] },
            { title: 'Admission Overview', head: ['Level', ...STAGES],
              rows: [['University', ...r.funnel.UNIVERSITY], ['School', ...r.funnel.SCHOOL], ['R.C.A.', ...r.funnel.RCA], ['Total', ...r.funnel.ALL]] },
            { title: 'Students by Social Category', head: ['Category', 'Students', 'Share'],
              rows: r.categories.map(c => [c.name, c.count, Math.round(c.count / total * 100) + '%']) },
            { title: 'Branch and Course wise', head: ['Department', 'Course', 'Seats', 'Applied', 'Selected', 'Admitted', 'Vacant'],
              rows: r.courses.map(c => [c.department.replace(/^Department Of /, ''), c.course, c.seats, c.applied, c.selected, c.admitted, c.vacant]) }
        ];
        if (r.students.length) sections.push({ title: 'Student List' + (s.total > r.students.length ? ` (first ${r.students.length} of ${s.total})` : ''),
            head: ['Student ID', 'Name', 'Department', 'Course', 'Category'],
            rows: r.students.map(x => [x.student_code, x.name, (x.department_name || 'School / R.C.A.').replace(/^Department Of /, ''), x.program_name, x.category]) });
        return sections;
    }

    async function loadReport() {
        const seq = ++reportSeq;
        report = null; $('rep-download').disabled = true;
        $('rep-body').innerHTML = '<p class="empty">Making the report…</p>';
        try {
            const r = await api('GET', '/api/report?' + qs({ session: $('rep-session').value, department: $('rep-dept').value, students: $('rep-students').checked ? 1 : '' }));
            if (seq !== reportSeq) return;
            report = r;
            $('rep-body').innerHTML = `<p class="rep-sub">Session ${esc(r.session)} · ${esc(r.department || 'All Departments')}</p>` + reportSections(r).map(sec =>
                `<h4>${esc(sec.title)}</h4><div class="tbl-wrap"><table class="stu"><thead><tr>${sec.head.map(h => `<th>${esc(h)}</th>`).join('')}</tr></thead>`
                + `<tbody>${sec.rows.length ? sec.rows.map(row => `<tr>${row.map(v => `<td>${esc(v)}</td>`).join('')}</tr>`).join('') : `<tr><td colspan="${sec.head.length}" class="empty">No data for this selection.</td></tr>`}</tbody></table></div>`
            ).join('');
            $('rep-download').disabled = false;
        } catch (e) {
            if (seq !== reportSeq) return;
            $('rep-body').innerHTML = '<p class="empty">The report could not be made. Change a filter to try again.</p>';
            showLoadError(e);
        }
    }

    function downloadReport() {
        if (!report) return;
        if (!window.jspdf) return toast('PDF library did not load. Check your internet and reload the page.', 5000);
        const doc = new window.jspdf.jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const pageW = doc.internal.pageSize.getWidth(), pageH = doc.internal.pageSize.getHeight();
        doc.setFontSize(16); doc.text('Jamia Millia Islamia - Admission Report', 14, 16);
        doc.setFontSize(10);
        doc.text(`Session ${report.session}  |  ${report.department || 'All Departments'}`, 14, 23);
        doc.text('Generated on ' + new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }), pageW - 14, 23, { align: 'right' });
        let y = 31;
        reportSections(report).forEach(sec => {
            if (y > pageH - 40) { doc.addPage(); y = 16; }          // keep a heading with its table
            doc.setFontSize(12); doc.text(sec.title, 14, y);
            doc.autoTable({ head: [sec.head], body: sec.rows.map(r => r.map(String)), startY: y + 3, theme: 'grid',
                styles: { fontSize: 8.5 }, headStyles: { fillColor: [15, 31, 61] }, margin: { left: 14, right: 14 } });
            y = doc.lastAutoTable.finalY + 10;
        });
        const pages = doc.getNumberOfPages();
        for (let i = 1; i <= pages; i++) { doc.setPage(i); doc.setFontSize(8); doc.text(`Page ${i} of ${pages}`, pageW - 14, pageH - 7, { align: 'right' }); }
        const branch = (report.department || 'all').replace(/[^a-z0-9]+/gi, '-');
        doc.save(`JMI-report-${report.session}-${branch}.pdf`);
    }
    ['rep-session', 'rep-dept', 'rep-students'].forEach(id => $(id).addEventListener('change', loadReport));
    $('rep-download').addEventListener('click', downloadReport);

    /* ============ ADD / EDIT POPUP ============ */
    let editing = null;                                    // null = "Add student", otherwise the student being edited
    let programsLoaded = false;
    async function ensurePrograms() {
        if (programsLoaded) return;
        const groups = {};
        (await fetchPrograms()).data.forEach(p => { const g = p.department || (p.level === 'SCHOOL' ? 'School' : 'R.C.A.'); (groups[g] = groups[g] || []).push(p); });
        $('f-program').innerHTML = Object.entries(groups).map(([g, list]) =>
            `<optgroup label="${esc(g)}">${list.map(p => `<option value="${p.id}">${esc(p.name)}</option>`).join('')}</optgroup>`).join('');
        programsLoaded = true;
    }
    function openModal() { $('modal').classList.add('open'); $('modal').setAttribute('aria-hidden', 'false'); $('f-name').focus(); }
    function closeEdit() { $('modal').classList.remove('open'); $('modal').setAttribute('aria-hidden', 'true'); editing = null; $('form-error').hidden = true; }
    async function openEdit(id) {
        const s = rowCache[id]; if (!s) return;
        try { await ensurePrograms(); } catch (e) { return showLoadError(e); }
        editing = s;
        $('modal-title').textContent = 'Edit student'; $('modal-sub').textContent = s.student_id;
        $('reason-text').textContent = 'Reason for correction (required)'; $('f-reason').required = true;
        $('modal-save').textContent = 'Save changes';
        $('f-name').value = s.name;           $('f-father').value = s.father_name;
        $('f-program').value = s.program_id;  $('f-category').value = s.category;
        $('f-phone').value = s.phone;         $('f-email').value = s.email;
        $('f-dob').value = String(s.dob).slice(0, 10); $('f-reason').value = '';
        $('form-error').hidden = true; openModal();
    }
    async function openAdd() {
        try { await ensurePrograms(); } catch (e) { return showLoadError(e); }
        editing = null;
        $('modal-title').textContent = 'Add student'; $('modal-sub').textContent = 'New student is admitted in session ' + session();
        $('reason-text').textContent = 'Note (optional)'; $('f-reason').required = false;
        $('modal-save').textContent = 'Add student';
        $('edit-form').reset(); $('form-error').hidden = true; openModal();
    }
    ['stu-body', 'department-body', 'faculty-body'].forEach(id => $(id).addEventListener('click', (e) => { const b = e.target.closest('.btn-edit'); if (b) openEdit(b.dataset.id); }));
    $('btn-add').addEventListener('click', openAdd);
    $('modal-cancel').addEventListener('click', closeEdit);
    $('modal').addEventListener('click', (e) => { if (e.target.id === 'modal') closeEdit(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeEdit(); closeDrawer(); } });
    $('edit-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            name: $('f-name').value.trim(), father_name: $('f-father').value.trim(), program_id: Number($('f-program').value),
            category: $('f-category').value, phone: $('f-phone').value.trim(), email: $('f-email').value.trim(),
            dob: $('f-dob').value, reason: $('f-reason').value.trim()
        };
        const btn = $('modal-save'); btn.disabled = true; $('form-error').hidden = true;
        try {
            if (editing) {
                const res = await api('PUT', '/api/students/' + encodeURIComponent(editing.student_id), payload);
                closeEdit(); toast(res.message, 3500);
            } else {
                const res = await api('POST', '/api/students', { ...payload, session: session() });
                closeEdit(); toast(res.message, 3500);
                state.search.students = ''; state.deptSelect = ''; $('search').value = ''; $('dept-filter').value = ''; pageOf.students = 1;   // so the new student is visible
            }
            await refreshCurrent();
        } catch (err) {
            const msgs = err.errors ? Object.values(err.errors).flat() : [err.message];
            $('form-error').textContent = msgs.join(' '); $('form-error').hidden = false;
        } finally { btn.disabled = false; }
    });

    /* ============ SIDEBAR OPEN / CLOSE + DROPDOWN LISTS ============ */
    const shell = $('shell');
    /* Desktop: sidebar open by default, menu button next to the logo closes/opens it (content expands). Phone: menu button opens it as a drawer, tap outside to close. */
    const closeDrawer = () => shell.classList.remove('sb-open');
    $('menu-btn').addEventListener('click', () => shell.classList.toggle(window.innerWidth <= 900 ? 'sb-open' : 'collapsed'));
    $('sb-backdrop').addEventListener('click', closeDrawer);
    document.querySelectorAll('.sidebar a.nav-item, .sidebar .sub-item').forEach(el => el.addEventListener('click', closeDrawer));
    window.addEventListener('resize', () => { if (window.innerWidth > 900) closeDrawer(); });
    function toggleList(toggleId, listId) {
        const t = $(toggleId), l = $(listId);
        t.addEventListener('click', () => { const open = !l.hidden; l.hidden = open; t.setAttribute('aria-expanded', String(!open)); });
    }
    toggleList('department-toggle', 'department-list');
    toggleList('faculty-toggle', 'faculty-list');


    /* ============ LOAD ============ */
    function resetAndRefresh() { Object.keys(pageOf).forEach(k => { pageOf[k] = 1; }); return refreshCurrent(); }
    $('session').addEventListener('change', resetAndRefresh);
    $('btn-update').addEventListener('click', async () => { await resetAndRefresh(); toast('Data refreshed'); });
    refreshCurrent();
</script>
@endverbatim
</x-layout>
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
            <a href="#" class="nav-item" data-soon="Reports">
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
            </section>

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
                <label>Course<input id="f-course" required></label>
                <label>Category
                    <select id="f-category" required>
                        <option>General</option><option>OBC</option><option>SC/ST</option><option>PWD</option>
                    </select>
                </label>
                <label>Phone<input id="f-phone" required></label>
                <label>Email<input id="f-email" type="email" required></label>
                <label>Date of birth<input id="f-dob" type="date" required></label>
            </div>
            <label class="full">Reason for correction (required)
                <textarea id="f-reason" rows="2" required placeholder="Example: category certificate shows OBC"></textarea>
            </label>
            <div class="actions">
                <button type="button" class="btn-ghost" id="modal-cancel">Cancel</button>
                <button type="submit" class="btn-update">Save changes</button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast" role="status"></div>

@verbatim
<script>
    /* ============ DEMO DATA (Phase 1) ============ */
    const DEMO = {
        summary: { total: 1500, university: 900, school: 600, rca: 200 },
        categories: [
            { name: 'General', count: 570, color: '#4472C4' },
            { name: 'OBC',     count: 450, color: '#ED7D31' },
            { name: 'SC/ST',   count: 390, color: '#FFC000' },
            { name: 'PWD',     count: 90,  color: '#C9C9C9' }
        ],
        university: [480, 400, 200, 150, 50],
        school:     [480, 400, 200, 150, 50],
        students: [
            { student_id: 'JMI26-1042', name: 'Aarav Sharma',      father_name: 'Rajesh Sharma',   badge: 'Engineering',     department: 'Department Of Computer Engineering', faculty: 'Faculty of Engineering And Technology', course: 'B.Tech. Computer Engineering', category: 'General', phone: '98765 21040', email: 'aarav.sharma@example.com', dob: '2007-04-18' },
            { student_id: 'JMI26-1057', name: 'Zoya A. Khan',      father_name: 'Imran Khan',      badge: 'Science',         department: 'Department Of Physics',              faculty: 'Faculty of Sciences',                   course: 'B.Sc. Physics',                category: 'OBC',     phone: '98102 34567', email: 'zoya.khan@example.com',    dob: '2006-11-03' },
            { student_id: 'JMI26-1091', name: 'Kabir Mehta',       father_name: 'Sanjay Mehta',    badge: 'Management',      department: 'Department Of Management Studies',   faculty: 'Faculty of Management Studies',         course: 'M.B.A.',                       category: 'General', phone: '98910 44552', email: 'kabir.mehta@example.com',  dob: '2003-08-21' },
            { student_id: 'JMI26-1118', name: 'Inaya R. Siddiqui', father_name: 'Rashid Siddiqui', badge: 'Humanities',      department: 'Department Of History And Culture',  faculty: 'Faculty of Humanities And Languages',   course: 'M.A. History',                 category: 'OBC',     phone: '99718 62804', email: 'inaya.s@example.com',      dob: '2002-02-14' },
            { student_id: 'JMI26-1144', name: 'Vihaan Rao',        father_name: 'Nitin Rao',       badge: 'Law',             department: 'Department Of Law',                  faculty: 'Faculty of Law',                        course: 'Ph.D. Law',                    category: 'SC/ST',   phone: '99106 73125', email: 'vihaan.rao@example.com',   dob: '1999-07-29' },
            { student_id: 'JMI26-1173', name: 'Meher Ali',         father_name: 'Sameer Ali',      badge: 'Education',       department: 'Department Of Educational Studies',  faculty: 'Faculty of Education',                  course: 'Diploma in Education',         category: 'PWD',     phone: '98188 21976', email: 'meher.ali@example.com',    dob: '2005-05-09' },
            { student_id: 'JMI26-1206', name: 'Reyansh K. Gupta',  father_name: 'Kunal Gupta',     badge: 'Social Sciences', department: 'Department Of Sociology',            faculty: 'Faculty of Social Sciences',            course: 'M.A. Sociology',               category: 'General', phone: '98684 19230', email: 'reyansh.g@example.com',    dob: '2004-12-17' },
            { student_id: 'JMI26-1231', name: 'Sara Hussain',      father_name: 'Arif Hussain',    badge: 'Engineering',     department: 'Department Of Civil Engineering',    faculty: 'Faculty of Engineering And Technology', course: 'M.Tech. Civil Engineering',    category: 'OBC',     phone: '99582 67041', email: 'sara.hussain@example.com', dob: '2001-09-06' }
        ]
    };

    /* ============ DATA FUNCTIONS: the only 3 things that change in later phases ============ */
    async function fetchDashboard(session) { return DEMO; }                       // Phase 3: fetch('/api/dashboard?session=' + session)
    async function fetchStudents()         { return DEMO.students; }              // Phase 3: fetch('/api/students')
    async function saveStudent(id, data, reason) {                                // Phase 4: PUT /api/students/{id}
        const s = DEMO.students.find(x => x.student_id === id);
        const changes = [];
        Object.keys(data).forEach(k => { if (s[k] !== data[k]) { changes.push({ field: k, old: s[k], new: data[k], reason }); s[k] = data[k]; } });
        console.table(changes);   // Phase 4 will store these rows in the student_edits table
        return s;
    }

    /* ============ HELPERS ============ */
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fmtDob = (iso) => new Date(iso + 'T00:00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    const initials = (n) => { const w = n.split(' ').filter(Boolean); return ((w[0] || '')[0] + (w.length > 1 ? w[w.length - 1][0] : '')).toUpperCase(); };
    let toastTimer;
    function toast(msg) { const t = $('toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toastTimer); toastTimer = setTimeout(() => t.classList.remove('show'), 2200); }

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
    const fmtNum = (v) => v.toLocaleString('en-IN');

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

    /* ---- Department / Faculty views: every department and faculty gets its OWN numbers (dummy data for now) ---- */
    const CAT_COLORS = ['#4472C4', '#ED7D31', '#FFC000', '#C9C9C9'];
    function hashText(str) { let h = 2166136261; for (const c of str) { h ^= c.charCodeAt(0); h = Math.imul(h, 16777619); } return h >>> 0; }
    function seededRandom(seed) {
        return () => { seed = (seed + 0x6D2B79F5) | 0; let t = Math.imul(seed ^ (seed >>> 15), 1 | seed); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; };
    }
    function admissionFunnel(admitted, rand) {            // Applied > Entrance > Selected > Took Admission, Seat Vacant = Selected - Took
        const selected = Math.round(admitted * (1.1 + rand() * 0.2));
        const entrance = Math.round(selected * (1.5 + rand() * 0.8));
        const applied  = Math.round(entrance * (1.1 + rand() * 0.3));
        return [applied, entrance, selected, admitted, selected - admitted];
    }
    function dummyScopedStats(kind, name) {               // same name always gives same numbers. University data only (no school / R.C.A.)
        const rand = seededRandom(hashText(kind + ':' + name));
        const intake   = Math.round(30 + rand() * 170);               // students who took admission this session
        const total    = Math.round(intake * (2 + rand() * 1.2));     // all students studying now (all years)
        const programs = 3 + Math.floor(rand() * 10);
        const funnel   = admissionFunnel(intake, rand);
        const pwdShare = 0.03 + rand() * 0.05, w = [0.35 + rand() * 0.15, 0.25 + rand() * 0.1, 0.15 + rand() * 0.1];
        const wSum = w.reduce((a, b) => a + b, 0);
        const counts = w.map(x => Math.round(total * (1 - pwdShare) * x / wSum));
        counts.push(total - counts.reduce((a, b) => a + b, 0));
        return {
            summary: { total, programs, admitted: funnel[3], vacant: funnel[4] },
            categories: ['General', 'OBC', 'SC/ST', 'PWD'].map((n, i) => ({ name: n, count: counts[i], color: CAT_COLORS[i] })),
            university: funnel
        };
    }
    async function fetchScopedStats(kind, name) { return dummyScopedStats(kind, name); }   // Phase 3: fetch('/api/' + kind + '/' + name + '/stats')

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
    let students = [];
    const state = { search: '', deptSelect: '' };      // filters of the Students view only
    const view  = { name: 'dashboard', value: '' };    // which view is open now
    const VIEW_SECTIONS = { dashboard: ['overview', 'admissions'], department: ['view-department'], faculty: ['view-faculty'], students: ['students'] };

    const PENCIL = '<svg class="i" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>';
    function rowHtml(s) {
        return `
            <tr>
                <td class="sid">${esc(s.student_id)}</td>
                <td><span class="nm"><span class="av">${esc(initials(s.name))}</span>${esc(s.name)}</span></td>
                <td>${esc(s.father_name)}</td>
                <td><span class="badge">${esc(s.badge || s.department.replace(/^Department Of /, ''))}</span></td>
                <td>${esc(s.course)}</td>
                <td>${esc(s.category)}</td>
                <td>${esc(s.phone)}</td>
                <td><a href="mailto:${esc(s.email)}">${esc(s.email)}</a></td>
                <td>${fmtDob(s.dob)}</td>
                <td><button type="button" class="btn-edit" data-id="${esc(s.student_id)}">${PENCIL}Edit</button></td>
            </tr>`;
    }
    function fillTable(bodyId, countId, rows, countText) {
        $(bodyId).innerHTML = rows.length ? rows.map(rowHtml).join('') : '<tr><td colspan="10" class="empty">No students found.</td></tr>';
        $(countId).textContent = countText;
    }
    function renderStudents() {
        const q = state.search.trim().toLowerCase();
        const rows = students.filter(s =>
            (!state.deptSelect || s.department === state.deptSelect) &&
            (!q || [s.student_id, s.name, s.father_name, s.course, s.email, s.phone].some(v => v.toLowerCase().includes(q)))
        );
        fillTable('stu-body', 'stu-count', rows, `Showing ${rows.length} of ${students.length} students`);
    }
    async function renderScoped() {
        const kind = view.name, value = view.value;
        if (kind !== 'department' && kind !== 'faculty') return;
        $(kind + '-title').textContent = value;
        const rows = students.filter(s => s[kind] === value);
        const d = await fetchScopedStats(kind, value);
        if (view.name !== kind || view.value !== value) return;          // user already clicked something else
        paintScoped(kind, d);
        fillTable(kind + '-body', kind + '-count', rows, `Showing ${rows.length} sample record${rows.length === 1 ? '' : 's'} of ${fmtNum(d.summary.total)} students`);
    }
    function renderTable() { renderStudents(); renderScoped(); }

    function showView(name, value = '') {
        view.name = name; view.value = value;
        Object.values(VIEW_SECTIONS).flat().forEach(id => { $(id).hidden = true; });
        VIEW_SECTIONS[name].forEach(id => { $(id).hidden = false; });
        document.querySelectorAll('.sub-item').forEach(b => b.classList.toggle('active',
            (name === 'department' && b.dataset.department === value) || (name === 'faculty' && b.dataset.faculty === value)));
        document.querySelectorAll('[data-nav]').forEach(a => a.classList.toggle('active', a.dataset.view === name && !a.dataset.target));
        $('department-toggle').classList.toggle('active', name === 'department');
        $('faculty-toggle').classList.toggle('active', name === 'faculty');
        renderTable();
        if (name === 'dashboard') [pieChart, uniChart, schoolChart].forEach(c => c.resize());
        if (scopedCharts[name]) Object.values(scopedCharts[name]).forEach(c => c.resize());
        $('main').scrollTop = 0;
    }

    $('search').addEventListener('input', (e) => { state.search = e.target.value; renderStudents(); });
    $('dept-filter').addEventListener('change', (e) => { state.deptSelect = e.target.value; renderStudents(); });

    /* Sidebar: Department / Faculty items open their own view, Students and Dashboard open theirs */
    document.querySelectorAll('.sub-item').forEach(btn => btn.addEventListener('click', () => {
        const isDept = btn.hasAttribute('data-department');
        showView(isDept ? 'department' : 'faculty', isDept ? btn.dataset.department : btn.dataset.faculty);
    }));
    document.querySelectorAll('[data-soon]').forEach(a => a.addEventListener('click', (e) => { e.preventDefault(); toast(a.dataset.soon + ': coming soon'); }));
    document.querySelectorAll('[data-nav]').forEach(a => a.addEventListener('click', (e) => {
        e.preventDefault();
        showView(a.dataset.view);
        if (a.dataset.target) { document.querySelectorAll('[data-nav]').forEach(x => x.classList.toggle('active', x === a)); $(a.dataset.target).scrollIntoView({ behavior: 'smooth' }); }
    }));

    /* ============ EDIT POPUP ============ */
    let editing = null;
    function openEdit(id) {
        editing = students.find(s => s.student_id === id); if (!editing) return;
        $('modal-sub').textContent = editing.student_id;
        $('f-name').value = editing.name;       $('f-father').value = editing.father_name;
        $('f-course').value = editing.course;   $('f-category').value = editing.category;
        $('f-phone').value = editing.phone;     $('f-email').value = editing.email;
        $('f-dob').value = editing.dob;         $('f-reason').value = '';
        $('modal').classList.add('open'); $('modal').setAttribute('aria-hidden', 'false'); $('f-name').focus();
    }
    function closeEdit() { $('modal').classList.remove('open'); $('modal').setAttribute('aria-hidden', 'true'); editing = null; }
    ['stu-body', 'department-body', 'faculty-body'].forEach(id => $(id).addEventListener('click', (e) => { const b = e.target.closest('.btn-edit'); if (b) openEdit(b.dataset.id); }));
    $('modal-cancel').addEventListener('click', closeEdit);
    $('modal').addEventListener('click', (e) => { if (e.target.id === 'modal') closeEdit(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeEdit(); closeDrawer(); } });
    $('edit-form').addEventListener('submit', async (e) => {
        e.preventDefault(); if (!editing) return;
        await saveStudent(editing.student_id, {
            name: $('f-name').value.trim(), father_name: $('f-father').value.trim(), course: $('f-course').value.trim(),
            category: $('f-category').value, phone: $('f-phone').value.trim(), email: $('f-email').value.trim(), dob: $('f-dob').value
        }, $('f-reason').value.trim());
        closeEdit(); await loadAll(); toast('Saved (demo data)');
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
    async function loadAll() {
        renderDashboard(await fetchDashboard($('session').value));
        students = await fetchStudents();
        renderTable();
    }
    $('btn-update').addEventListener('click', async () => { await loadAll(); toast('Data refreshed'); });
    loadAll();
</script>
@endverbatim
</x-layout>
<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardApiController extends Controller
{
    private const CATEGORIES = ['General', 'OBC', 'SC/ST', 'PWD'];

    /* ---------------------------------------------------------------- helpers */

    /** the academic_sessions row for ?session=2026-2027 (falls back to the newest session) */
    private function sessionRow(Request $request): object
    {
        $label = $request->input('session');
        $row = $label ? DB::table('academic_sessions')->where('label', $label)->first() : null;

        return $row ?? DB::table('academic_sessions')->orderByDesc('start_year')->first();
    }

    /** programs + department + faculty, optionally limited to one department / faculty */
    private function programsQuery(?string $kind, ?string $name): Builder
    {
        $q = DB::table('programs as p')
            ->leftJoin('departments as d', 'd.id', '=', 'p.department_id')
            ->leftJoin('faculties as f', 'f.id', '=', 'd.faculty_id');

        return $this->applyScope($q, $kind, $name);
    }

    private function applyScope(Builder $q, ?string $kind, ?string $name): Builder
    {
        if ($kind === 'department') {
            $q->where('d.name', $name);
        } elseif ($kind === 'faculty') {
            $q->where('f.name', $name);
        }

        return $q;
    }

    /** students of one session as rows of v_students (student + program + department + faculty) */
    private function studentsQuery(object $session, ?string $kind = null, ?string $name = null): Builder
    {
        $q = DB::table('v_students as s')->where('s.admission_year', $session->start_year);

        if ($kind === 'department') {
            $q->where('s.department_name', $name);
        } elseif ($kind === 'faculty') {
            $q->where('s.faculty_name', $name);
        }

        return $q;
    }

    /** the 4 categories, always in the same order, with 0 when nobody is in that category */
    private function categoryCounts(Builder $students): array
    {
        $counts = $students->selectRaw('s.category, COUNT(*) AS c')->groupBy('s.category')->pluck('c', 'category');

        return array_map(fn ($name) => ['name' => $name, 'count' => (int) ($counts[$name] ?? 0)], self::CATEGORIES);
    }

    /**
     * Applied > Entrance > Selected > Took Admission > Seat Vacant for one session.
     * Returns ['UNIVERSITY' => [5 numbers], 'SCHOOL' => [...], 'RCA' => [...], 'ALL' => [...]]
     */
    private function funnel(object $session, ?string $kind = null, ?string $name = null): array
    {
        $apps = DB::table('applications as a')
            ->join('programs as p', 'p.id', '=', 'a.program_id')
            ->leftJoin('departments as d', 'd.id', '=', 'p.department_id')
            ->leftJoin('faculties as f', 'f.id', '=', 'd.faculty_id')
            ->where('a.session_id', $session->id);
        $this->applyScope($apps, $kind, $name);

        $rows = $apps->selectRaw("p.level,
                COUNT(*) AS applied,
                SUM(a.status IN ('ENTRANCE','SELECTED','ADMITTED')) AS entrance,
                SUM(a.status IN ('SELECTED','ADMITTED')) AS selected,
                SUM(a.status = 'ADMITTED') AS admitted")
            ->groupBy('p.level')->get()->keyBy('level');

        $seats = $this->programsQuery($kind, $name)
            ->selectRaw('p.level, SUM(p.seats) AS seats')->groupBy('p.level')->pluck('seats', 'level');

        $out = [];
        $all = [0, 0, 0, 0, 0];
        foreach (['UNIVERSITY', 'SCHOOL', 'RCA'] as $level) {
            $r = $rows[$level] ?? null;
            $admitted = (int) ($r->admitted ?? 0);
            $line = [
                (int) ($r->applied ?? 0),
                (int) ($r->entrance ?? 0),
                (int) ($r->selected ?? 0),
                $admitted,
                max(0, (int) ($seats[$level] ?? 0) - $admitted),
            ];
            $out[$level] = $line;
            foreach ($line as $i => $v) {
                $all[$i] += $v;
            }
        }
        $out['ALL'] = $all;

        return $out;
    }

    /* -------------------------------------------------------------- endpoints */

    /** GET /api/dashboard?session=2026-2027 */
    public function dashboard(Request $request): JsonResponse
    {
        $session = $this->sessionRow($request);
        $levels = $this->studentsQuery($session)->selectRaw('s.level, COUNT(*) AS c')->groupBy('s.level')->pluck('c', 'level');
        $funnel = $this->funnel($session);

        return response()->json([
            'session' => $session->label,
            'summary' => [
                'total' => (int) $levels->sum(),
                'university' => (int) ($levels['UNIVERSITY'] ?? 0),
                'school' => (int) ($levels['SCHOOL'] ?? 0),
                'rca' => (int) ($levels['RCA'] ?? 0),
            ],
            'categories' => $this->categoryCounts($this->studentsQuery($session)),
            'university' => $funnel['UNIVERSITY'],
            'school' => $funnel['SCHOOL'],
        ]);
    }

    /** GET /api/stats?kind=department|faculty&name=...&session=... */
    public function stats(Request $request): JsonResponse
    {
        $request->validate(['kind' => ['required', Rule::in(['department', 'faculty'])], 'name' => ['required', 'string']]);
        $session = $this->sessionRow($request);
        $kind = $request->input('kind');
        $name = $request->input('name');
        $funnel = $this->funnel($session, $kind, $name)['ALL'];

        return response()->json([
            'session' => $session->label,
            'summary' => [
                'total' => $this->studentsQuery($session, $kind, $name)->count(),
                'programs' => $this->programsQuery($kind, $name)->count(),
                'admitted' => $funnel[3],
                'vacant' => $funnel[4],
            ],
            'categories' => $this->categoryCounts($this->studentsQuery($session, $kind, $name)),
            'university' => $funnel,
        ]);
    }

    /** GET /api/students?session=&page=&per_page=&search=&department=&faculty= */
    public function students(Request $request): JsonResponse
    {
        $session = $this->sessionRow($request);
        $perPage = max(1, min(100, (int) $request->input('per_page', 20)));
        $search = trim((string) $request->input('search', ''));

        $allTotal = $this->studentsQuery($session)->count();

        $q = $this->studentsQuery($session);
        if ($request->filled('department')) {
            $q->where('s.department_name', $request->input('department'));
        }
        if ($request->filled('faculty')) {
            $q->where('s.faculty_name', $request->input('faculty'));
        }
        if ($search !== '') {
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $q->where(function ($w) use ($like) {
                $w->where('s.name', 'like', $like)
                    ->orWhere('s.student_code', 'like', $like)
                    ->orWhere('s.father_name', 'like', $like)
                    ->orWhere('s.email', 'like', $like)
                    ->orWhere('s.phone', 'like', $like)
                    ->orWhere('s.program_name', 'like', $like);
            });
        }

        $total = (clone $q)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($lastPage, (int) $request->input('page', 1)));

        $rows = $q->orderBy('s.id')->offset(($page - 1) * $perPage)->limit($perPage)
            ->get(['s.id', 's.student_code', 's.name', 's.father_name', 's.category', 's.phone', 's.email', 's.dob',
                's.program_id', 's.program_name', 's.department_name']);

        // which of these students were added / edited from the dashboard
        $changes = DB::table('student_edits')->whereIn('student_id', $rows->pluck('id'))
            ->selectRaw("student_id, SUM(action = 'ADD') AS adds, SUM(action = 'EDIT') AS edits, MAX(changed_at) AS last_change")
            ->groupBy('student_id')->get()->keyBy('student_id');

        $data = $rows->map(function ($s) use ($changes) {
            $c = $changes[$s->id] ?? null;

            return [
                'student_id' => $s->student_code,
                'name' => $s->name,
                'father_name' => $s->father_name,
                'department' => $s->department_name,
                'course' => $s->program_name,
                'program_id' => $s->program_id,
                'category' => $s->category,
                'phone' => $s->phone,
                'email' => $s->email,
                'dob' => $s->dob,
                'is_new' => $c && (int) $c->adds > 0,
                'is_edited' => $c && (int) $c->edits > 0,
                'last_change' => $c->last_change ?? null,
            ];
        })->values();

        return response()->json([
            'data' => $data,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'total' => $total,
            'all_total' => $allTotal,
            'searching' => $search !== '',
        ]);
    }

    /** POST /api/students  (adds an ADMITTED application + the student, and writes the change log) */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules() + ['reason' => ['nullable', 'string', 'max:255']]);
        $session = $this->sessionRow($request);

        $code = DB::transaction(function () use ($data, $session) {
            $appId = DB::table('applications')->insertGetId([
                'session_id' => $session->id,
                'program_id' => $data['program_id'],
                'status' => 'ADMITTED',
                'category' => $data['category'],
                'applicant_name' => $data['name'],
                'father_name' => $data['father_name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'dob' => $data['dob'],
            ]);
            $code = sprintf('JMI%02d-%06d', $session->start_year % 100, $appId);
            $studentId = DB::table('students')->insertGetId([
                'student_code' => $code,
                'application_id' => $appId,
                'program_id' => $data['program_id'],
                'admission_year' => $session->start_year,
                'name' => $data['name'],
                'father_name' => $data['father_name'],
                'category' => $data['category'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'dob' => $data['dob'],
            ]);
            DB::table('student_edits')->insert([
                'student_id' => $studentId,
                'action' => 'ADD',
                'reason' => $data['reason'] ?? null,
            ]);

            return $code;
        });

        return response()->json(['message' => "Student added: $code", 'student_id' => $code], 201);
    }

    /** PUT /api/students/{code}  (every changed field is written to student_edits) */
    public function update(Request $request, string $code): JsonResponse
    {
        $data = $request->validate($this->rules() + ['reason' => ['required', 'string', 'max:255']]);

        $student = DB::table('students')->where('student_code', $code)->first();
        abort_if(! $student, 404, 'Student not found.');

        $programNames = DB::table('programs')->whereIn('id', [$student->program_id, $data['program_id']])->pluck('name', 'id');
        $log = [];
        $update = [];
        $fields = ['name', 'father_name', 'category', 'phone', 'email', 'dob'];
        foreach ($fields as $f) {
            if ((string) $student->$f !== (string) $data[$f]) {
                $log[] = [$f, $student->$f, $data[$f]];
                $update[$f] = $data[$f];
            }
        }
        if ((int) $student->program_id !== (int) $data['program_id']) {
            $log[] = ['course', $programNames[$student->program_id] ?? '', $programNames[$data['program_id']] ?? ''];
            $update['program_id'] = $data['program_id'];
        }

        if (! $log) {
            return response()->json(['message' => 'Nothing was changed.', 'errors' => ['form' => ['Nothing was changed.']]], 422);
        }

        DB::transaction(function () use ($student, $update, $log, $data) {
            DB::table('students')->where('id', $student->id)->update($update);
            foreach ($log as [$field, $old, $new]) {
                DB::table('student_edits')->insert([
                    'student_id' => $student->id,
                    'action' => 'EDIT',
                    'field_name' => $field,
                    'old_value' => mb_substr((string) $old, 0, 255),
                    'new_value' => mb_substr((string) $new, 0, 255),
                    'reason' => $data['reason'],
                ]);
            }
        });

        return response()->json(['message' => 'Changes saved for ' . $code]);
    }

    /** GET /api/changes : latest added / edited students */
    public function changes(): JsonResponse
    {
        $rows = DB::table('student_edits as e')
            ->join('students as s', 's.id', '=', 'e.student_id')
            ->orderByDesc('e.id')->limit(50)
            ->get(['e.action', 'e.field_name', 'e.old_value', 'e.new_value', 'e.reason', 'e.changed_at',
                's.name as student_name', 's.student_code']);

        return response()->json(['data' => $rows]);
    }

    /** GET /api/programs : for the program dropdown of the Add / Edit popup */
    public function programs(): JsonResponse
    {
        $rows = DB::table('programs as p')
            ->leftJoin('departments as d', 'd.id', '=', 'p.department_id')
            ->orderByRaw("FIELD(p.level, 'UNIVERSITY', 'SCHOOL', 'RCA')")->orderBy('d.name')->orderBy('p.name')
            ->get(['p.id', 'p.name', 'p.level', 'd.name as department']);

        return response()->json(['data' => $rows]);
    }

    /** GET /api/report?session=&department=&students=1 : everything the Reports page and its PDF show */
    public function report(Request $request): JsonResponse
    {
        $session = $this->sessionRow($request);
        $department = $request->filled('department') ? (string) $request->input('department') : null;
        $kind = $department ? 'department' : null;
        $funnel = $this->funnel($session, $kind, $department);

        $students = fn () => $this->studentsQuery($session, $kind, $department);
        $levels = $students()->selectRaw('s.level, COUNT(*) AS c')->groupBy('s.level')->pluck('c', 'level');

        // one row per course: how many applied, got selected, took admission, and how many seats are left
        $apps = DB::table('applications')->where('session_id', $session->id)
            ->selectRaw("program_id,
                COUNT(*) AS applied,
                SUM(status IN ('SELECTED','ADMITTED')) AS selected,
                SUM(status = 'ADMITTED') AS admitted")
            ->groupBy('program_id')->get()->keyBy('program_id');

        $courses = $this->programsQuery($kind, $department)
            ->orderBy('d.name')->orderBy('p.name')
            ->get(['p.id', 'p.name', 'p.level', 'p.seats', 'd.name as department'])
            ->map(function ($p) use ($apps) {
                $a = $apps[$p->id] ?? null;
                $admitted = (int) ($a->admitted ?? 0);

                return [
                    'department' => $p->department ?? ($p->level === 'SCHOOL' ? 'School' : 'R.C.A.'),
                    'course' => $p->name,
                    'seats' => (int) $p->seats,
                    'applied' => (int) ($a->applied ?? 0),
                    'selected' => (int) ($a->selected ?? 0),
                    'admitted' => $admitted,
                    'vacant' => max(0, (int) $p->seats - $admitted),
                ];
            });

        // the student list is big, so it is sent only when asked for (and capped)
        $list = $request->boolean('students')
            ? $students()->orderBy('s.department_name')->orderBy('s.program_name')->orderBy('s.name')->limit(5000)
                ->get(['s.student_code', 's.name', 's.department_name', 's.program_name', 's.category'])
            : [];

        return response()->json([
            'session' => $session->label,
            'department' => $department,
            'summary' => [
                'total' => (int) $levels->sum(),
                'university' => (int) ($levels['UNIVERSITY'] ?? 0),
                'school' => (int) ($levels['SCHOOL'] ?? 0),
                'rca' => (int) ($levels['RCA'] ?? 0),
            ],
            'categories' => $this->categoryCounts($students()),
            'funnel' => $funnel,
            'courses' => $courses,
            'students' => $list,
        ]);
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'father_name' => ['required', 'string', 'max:100'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'phone' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:120'],
            'dob' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
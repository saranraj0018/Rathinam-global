@php
    $dash   = fn($v) => filled($v) ? $v : '—';
    $decl   = is_array($app->declaration) ? $app->declaration : (json_decode($app->declaration ?? '', true) ?: []);
    $status = ucfirst(str_replace('_', ' ', $app->status));
    $mode   = ['full_time' => 'Full Time', 'part_time' => 'Part Time'][$app->programme_mode] ?? $dash($app->programme_mode);
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $app->application_no }} — Ph.D. Application</title>
<style>
    @page { margin: 30px 34px 46px 34px; }
    * { font-family: "DejaVu Sans", sans-serif; }
    body { margin: 0; font-size: 9.5px; color: #1f2937; line-height: 1.4; }

    /* ── Header band ── */
    .head { border: 1px solid #d6dde8; border-top: 5px solid #0b2545; }
    .head td { vertical-align: middle; padding: 10px 12px; }
    .head .logo img { height: 52px; }
    .head .uni { text-align: right; }
    .head .uni .n { font-size: 13px; font-weight: bold; color: #0b2545; }
    .head .uni .s { font-size: 8.5px; color: #475569; margin-top: 2px; }

    .titlebar { background: #0b2545; color: #fff; text-align: center; padding: 7px 0; font-size: 11px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
    .accent { height: 3px; background: #10b981; }

    /* ── Summary (applicant + photo) ── */
    .summary { margin-top: 12px; }
    .summary td { vertical-align: top; }
    .summary .photo { width: 96px; text-align: right; }
    .photo-box { width: 90px; height: 110px; border: 1px solid #94a3b8; text-align: center; color: #94a3b8; font-size: 8px; }
    .photo-box img { width: 90px; height: 110px; }
    .meta td { padding: 5px 8px; border: 1px solid #d6dde8; }
    .meta .k { width: 32%; background: #eef2f7; color: #334155; font-weight: bold; font-size: 8.5px; }
    .meta .v { font-weight: bold; color: #0b2545; }
    .chip { display: inline-block; padding: 1px 8px; border-radius: 8px; background: #d1fae5; color: #065f46; font-size: 8.5px; font-weight: bold; }

    /* ── Sections ── */
    h2 { margin: 14px 0 0; padding: 5px 9px; font-size: 9.5px; color: #0b2545; background: #e6f6f0;
         border-left: 4px solid #10b981; text-transform: uppercase; letter-spacing: 1px; page-break-after: avoid; }
    table { width: 100%; border-collapse: collapse; }

    .kv td { padding: 5px 8px; border: 1px solid #d6dde8; vertical-align: top; }
    .kv .k { width: 22%; background: #f5f7fa; color: #475569; font-size: 8.5px; }
    .kv .v { width: 28%; font-weight: bold; color: #111827; }
    .kv tr { page-break-inside: avoid; }

    .data th { background: #0b2545; color: #fff; text-align: left; padding: 5px 7px; font-size: 8px; text-transform: uppercase; letter-spacing: .5px; }
    .data td { padding: 5px 7px; border: 1px solid #d6dde8; }
    .data tr:nth-child(even) td { background: #f8fafc; }
    .data tr { page-break-inside: avoid; }
    .muted { padding: 6px 8px; border: 1px solid #d6dde8; color: #94a3b8; font-style: italic; }

    /* ── Declaration ── */
    .decl { margin-top: 0; border: 1px solid #d6dde8; padding: 8px 10px; page-break-inside: avoid; }
    .decl p { margin: 0 0 10px; text-align: justify; }
    .sign td { vertical-align: bottom; padding: 0; }
    .sign .line { border-top: 1px solid #334155; padding-top: 3px; font-size: 8px; color: #475569; text-align: center; }
    .sign .ink { font-size: 13px; font-style: italic; color: #1e3a8a; text-align: center; padding-bottom: 2px; }

    /* ── Fixed footer on every page ── */
    .foot { position: fixed; bottom: -30px; left: 0; right: 0; border-top: 1px solid #d6dde8; padding-top: 4px; font-size: 7.5px; color: #64748b; }
    .foot td { padding: 0; }
</style>
</head>
<body>

{{-- Footer (repeats on every page; page number added by the script at the bottom) --}}
<div class="foot">
    <table><tr>
        <td>Rathinam Global Deemed to be University · Ph.D. Application · {{ $app->application_no }}
            · Generated {{ now()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
    </tr></table>
</div>

{{-- ════ Header ════ --}}
<table class="head">
    <tr>
        <td class="logo">
            @if($logoSrc)<img src="{{ $logoSrc }}" alt="RGU">@else<strong style="font-size:20px;color:#0b2545;">RGU</strong>@endif
        </td>
        <td class="uni">
            <div class="n">Rathinam Global Deemed to be University</div>
            <div class="s">Doctoral Programmes · Academic Year 2026–27</div>
        </td>
    </tr>
</table>
<div class="titlebar">Application for Admission to Ph.D.</div>
<div class="accent"></div>

{{-- ════ Summary + photo ════ --}}
<table class="summary">
    <tr>
        <td>
            <table class="meta">
                <tr><td class="k">Application No.</td><td class="v">{{ $app->application_no }}</td></tr>
                <tr><td class="k">Applicant Name</td><td class="v">{{ $dash($app->full_name) }}</td></tr>
                <tr><td class="k">Programme Mode</td><td class="v">{{ $mode }}</td></tr>
                <tr><td class="k">Status</td><td class="v"><span class="chip">{{ $status }}</span></td></tr>
                <tr><td class="k">Submitted On</td><td class="v">{{ optional($app->submitted_at)->timezone('Asia/Kolkata')?->format('d M Y, h:i A') ?? 'Not yet submitted' }}</td></tr>
            </table>
        </td>
        <td class="photo">
            <div class="photo-box">
                @if(!empty($photoSrc))<img src="{{ $photoSrc }}" alt="Photo">@else<br><br><br>Affix<br>Photograph @endif
            </div>
        </td>
    </tr>
</table>

{{-- ════ 1. Programme ════ --}}
<h2>1. Programme Details</h2>
<table class="kv">
    <tr><td class="k">School</td><td class="v">{{ $dash($app->school) }}</td>
        <td class="k">Discipline</td><td class="v">{{ $dash($app->discipline) }}</td></tr>
    <tr><td class="k">Specialization</td><td class="v">{{ $dash($app->specialization ?: $app->specialization_other) }}</td>
        <td class="k">Programme Mode</td><td class="v">{{ $mode }}</td></tr>
    <tr><td class="k">Preferred Supervisor</td><td class="v">{{ $dash($app->preferred_supervisor) }}</td>
        <td class="k">Supervisor's Department</td><td class="v">{{ $dash($app->supervisor_department) }}</td></tr>
</table>

{{-- ════ 2. Personal ════ --}}
<h2>2. Personal Details</h2>
<table class="kv">
    <tr><td class="k">Full Name</td><td class="v">{{ $dash($app->full_name) }}</td>
        <td class="k">Date of Birth</td><td class="v">{{ optional($app->dob)->format('d M Y') ?? '—' }}{{ $app->age ? ' (' . $app->age . ' yrs)' : '' }}</td></tr>
    <tr><td class="k">Gender</td><td class="v">{{ $dash($app->gender) }}</td>
        <td class="k">Nationality</td><td class="v">{{ $dash($app->nationality) }}</td></tr>
    <tr><td class="k">Religion</td><td class="v">{{ $dash($app->religion) }}</td>
        <td class="k">Community</td><td class="v">{{ $dash($app->community) }}</td></tr>
    <tr><td class="k">Differently Abled</td><td class="v">{{ $app->differently_abled ? 'Yes' : 'No' }}</td>
        <td class="k">Single Girl Child</td><td class="v">{{ $app->single_girl_child ? 'Yes' : 'No' }}</td></tr>
    <tr><td class="k">Father's Name</td><td class="v">{{ $dash($app->father_name) }}</td>
        <td class="k">Mother's Name</td><td class="v">{{ $dash($app->mother_name) }}</td></tr>
</table>

{{-- ════ 3. Contact ════ --}}
<h2>3. Contact Details</h2>
<table class="kv">
    <tr><td class="k">Mobile</td><td class="v">{{ $dash($app->mobile) }}</td>
        <td class="k">E-mail</td><td class="v">{{ $dash($app->email) }}</td></tr>
    <tr><td class="k">Current Address</td><td class="v" colspan="3">{{ $dash($app->address_current) }}</td></tr>
    <tr><td class="k">Permanent Address</td><td class="v" colspan="3">{{ $app->address_same ? 'Same as current address' : $dash($app->address_permanent) }}</td></tr>
</table>

{{-- ════ 4. Languages ════ --}}
<h2>4. Languages Known</h2>
@if($app->languages->isEmpty())
    <div class="muted">No records available.</div>
@else
    <table class="data">
        <thead><tr><th>Language</th><th>Read</th><th>Write</th><th>Speak</th></tr></thead>
        <tbody>
        @foreach($app->languages as $l)
            <tr><td>{{ $l->language }}</td><td>{{ $l->can_read ? 'Yes' : 'No' }}</td><td>{{ $l->can_write ? 'Yes' : 'No' }}</td><td>{{ $l->can_speak ? 'Yes' : 'No' }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endif

{{-- ════ 5. Education ════ --}}
<h2>5. Educational Qualifications</h2>
@if($app->educations->isEmpty())
    <div class="muted">No records available.</div>
@else
    <table class="data">
        <thead><tr><th>Level</th><th>Subjects</th><th>Institution</th><th>Month &amp; Year</th><th>Marks / CGPA</th></tr></thead>
        <tbody>
        @foreach($app->educations as $e)
            <tr><td>{{ $e->education_level }}</td><td>{{ $e->subjects }}</td><td>{{ $e->institution }}</td>
                <td>{{ optional($e->passing_date)->format('M Y') }}</td><td>{{ $e->marks }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endif

{{-- ════ 6. Eligibility ════ --}}
<h2>6. Eligibility Test</h2>
<table class="kv">
    <tr><td class="k">Qualified</td><td class="v">{{ $app->eligibility_qualified ? 'Yes' : 'No' }}</td>
        <td class="k">Examination</td><td class="v">{{ $dash($app->eligibility_exam) }}</td></tr>
</table>

{{-- ════ 7. Experience ════ --}}
<h2>7. Work Experience</h2>
@if($app->services->isEmpty())
    <div class="muted">No records available.</div>
@else
    <table class="data">
        <thead><tr><th>Designation</th><th>Institution</th><th>From</th><th>To</th><th>Duration</th></tr></thead>
        <tbody>
        @foreach($app->services as $s)
            <tr><td>{{ $s->designation }}</td><td>{{ $s->institution }}</td><td>{{ optional($s->from_date)->format('d M Y') }}</td>
                <td>{{ optional($s->to_date)->format('d M Y') }}</td><td>{{ $s->total_duration }}</td></tr>
        @endforeach
        </tbody>
    </table>
    @if($app->total_service_years || $app->total_service_months)
        <div class="muted" style="font-style:normal;color:#334155;">Total service: <strong>{{ (int) $app->total_service_years }} year(s) {{ (int) $app->total_service_months }} month(s)</strong></div>
    @endif
@endif

{{-- ════ 8. Research ════ --}}
<h2>8. Research Projects</h2>
@if($app->projects->isEmpty())
    <div class="muted">No records available.</div>
@else
    <table class="data">
        <thead><tr><th style="width:8%;">#</th><th>Title</th><th style="width:22%;">Status</th></tr></thead>
        <tbody>@foreach($app->projects as $i => $p)<tr><td>{{ $i + 1 }}</td><td>{{ $p->title }}</td><td>{{ ucfirst($p->status) }}</td></tr>@endforeach</tbody>
    </table>
@endif

<h2>9. Courses Attended</h2>
@if($app->courses->isEmpty())
    <div class="muted">No records available.</div>
@else
    <table class="data">
        <thead><tr><th style="width:8%;">#</th><th>Course</th><th style="width:22%;">Status</th></tr></thead>
        <tbody>@foreach($app->courses as $i => $c)<tr><td>{{ $i + 1 }}</td><td>{{ $c->course_name }}</td><td>{{ $c->completed ? 'Completed' : 'Pending' }}</td></tr>@endforeach</tbody>
    </table>
@endif

<h2>10. Career Aspirations</h2>
@php
    $asp = $app->aspirations->pluck('aspiration')->filter()->push($app->career_other)->filter()->implode(', ');
@endphp
<div class="muted" style="font-style:normal;color:#111827;font-weight:bold;">{{ $asp ?: '—' }}</div>

{{-- ════ 11. Documents ════ --}}
<h2>11. Enclosed Documents</h2>
@if($app->documents->isEmpty())
    <div class="muted">No documents uploaded.</div>
@else
    <table class="data">
        <thead><tr><th style="width:8%;">#</th><th>Document</th><th>File Name</th></tr></thead>
        <tbody>
        @foreach($app->documents as $i => $d)
            <tr><td>{{ $i + 1 }}</td><td>{{ ucwords(str_replace('_', ' ', $d->document_type)) }}</td><td>{{ $d->file_name }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endif

{{-- ════ 12. Declaration ════ --}}
<h2>12. Declaration</h2>
<div class="decl">
    <p>I hereby declare that all the information furnished in this application is true, complete and correct to
       the best of my knowledge and belief. I understand that if any information is found to be false or incorrect,
       my application / admission is liable to be cancelled.</p>
    <table class="sign">
        <tr>
            <td style="width:35%;"><strong>Place:</strong> {{ $dash($decl['station'] ?? null) }}<br>
                <strong>Date:</strong> {{ !empty($decl['date']) ? \Carbon\Carbon::parse($decl['date'])->format('d M Y') : '—' }}</td>
            <td style="width:30%;"></td>
            <td style="width:35%;">
                <div class="ink">{{ $decl['signature'] ?? '' }}</div>
                <div class="line">Signature of the Applicant</div>
            </td>
        </tr>
    </table>
</div>

{{-- ════ Uploaded documents as pages (admin download only) ════ --}}
@foreach(($images ?? []) as $img)
    <div style="page-break-before: always;">
        <h2>Document · {{ ucwords(str_replace('_', ' ', $img['type'])) }}</h2>
        <p style="margin:4px 0 8px; font-size:8.5px; color:#64748b;">{{ $img['name'] }}</p>
        <div style="text-align:center;">
            <img src="{{ $img['src'] }}" style="max-width:100%; max-height:690px; border:1px solid #d6dde8; padding:3px;">
        </div>
    </div>
@endforeach

{{-- Page X of Y in the bottom-right corner of every page --}}
<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->getFont('DejaVu Sans');
        $pdf->page_text($pdf->get_width() - 92, $pdf->get_height() - 24, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, 7, [0.39, 0.45, 0.55]);
    }
</script>
</body>
</html>

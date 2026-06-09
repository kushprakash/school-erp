@extends('layouts.school')
@section('title', 'Class Upgrade')
@section('content')

<style>
.upgrade-card { border-radius: 14px; }
.step-label { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
.source-panel { background: linear-gradient(135deg,#eff6ff,#dbeafe); border: 1.5px solid #93c5fd; border-radius: 12px; padding: 1.2rem; }

/* Promoted row styling */
tr.row-promoted { background: #f0fdf4 !important; }
.promoted-badge { background:#dcfce7; color:#15803d; border:1px solid #86efac; border-radius:20px; padding:3px 10px; font-size:.75rem; font-weight:700; display:inline-flex; align-items:center; gap:4px; }
.promoted-info { font-size:.76rem; display:flex; flex-direction:column; gap:2px; }
.promoted-info span { display:inline-flex; align-items:center; gap:3px; }
.pi-session { color:#7c3aed; font-weight:600; }
.pi-class   { color:#2563eb; font-weight:600; }
.pi-section { color:#0891b2; font-weight:600; }
.pi-roll    { color:#dc2626; font-weight:700; }

/* Per-row inline selects */
.row-sel {
    font-size: 0.76rem;
    padding: 3px 6px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    background: #fff;
    min-width: 100px;
    max-width: 120px;
    cursor: pointer;
    transition: border-color .15s;
}
.row-sel:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 2px #e0e7ff; }
.row-sel:disabled { background: #f3f4f6; color: #9ca3af; cursor: not-allowed; }
.row-sel.is-target { border-color: #22c55e; }

/* Roll preview badges */
.roll-curr  { background:#e0e7ff; color:#4338ca; border-radius:20px; padding:2px 9px; font-size:.75rem; font-weight:700; }
.roll-next  { background:#fef9c3; color:#92400e; border-radius:20px; padding:2px 9px; font-size:.75rem; font-weight:700; border:1px dashed #fcd34d; }
.roll-empty { color:#d1d5db; font-size:.8rem; }

/* Highlight row when all 3 targets selected */
tr.row-ready { background: #f0fdf4 !important; }
</style>

<div class="row g-4">
  <div class="col-12">
    <div class="card-modern upgrade-card">
      <div class="card-header-modern d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Class Upgrade</h5>
        <span class="badge bg-primary" style="font-size:.82rem;padding:5px 14px;border-radius:20px;">
          <i class="bi bi-calendar3 me-1"></i>Active Session: {{ session('school_academic_session_name', 'N/A') }}
        </span>
      </div>

      <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
          <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- ── STEP 1: SOURCE FILTER ─── --}}
        <div class="source-panel mb-4">
          <p class="step-label text-primary mb-2">
            <i class="bi bi-1-circle-fill me-1"></i>Step 1 — Select Source Session, Class &amp; Section
          </p>
          <form action="{{ route('school.student.class_upgrade') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Source Session</label>
              <select name="source_session_id" id="source_session_id" class="form-select">
                @foreach($sessions as $sess)
                  <option value="{{ $sess->id }}"
                    {{ request('source_session_id', session('school_academic_session_id')) == $sess->id ? 'selected' : '' }}>
                    {{ $sess->session_name }}{{ $sess->is_current ? ' ★' : '' }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Current Class <span class="text-danger">*</span></label>
              <select name="class_id" id="class_id" class="form-select" required>
                <option value="">Select Class</option>
                @foreach($classes as $c)
                  <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Current Section <span class="text-danger">*</span></label>
              <select name="section_id" id="section_id" class="form-select" data-old="{{ request('section_id') }}" required>
                <option value="">Select Section</option>
              </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Load Students
              </button>
            </div>
          </form>
        </div>

        @if(request()->has('class_id') && request()->has('section_id'))

        {{-- ── STEP 2: PER-STUDENT TARGET + UPGRADE ── --}}
        <form action="{{ route('school.student.class_upgrade.update') }}" method="POST" id="upgradeForm">
          @csrf
          <input type="hidden" name="source_session_id" value="{{ request('source_session_id', session('school_academic_session_id')) }}">
          <input type="hidden" name="class_id"   value="{{ request('class_id') }}">
          <input type="hidden" name="section_id" value="{{ request('section_id') }}">

          <p class="step-label text-success mb-2">
            <i class="bi bi-2-circle-fill me-1"></i>Step 2 — Per Student: Select Target Session, Class &amp; Section → Roll Preview
          </p>

          <div class="alert alert-info border-0 py-2 mb-3 small">
            <i class="bi bi-shield-check me-1 text-success"></i>
            <strong>Session Isolation:</strong> Each upgrade creates a <em>new row</em> in <code>student_academics</code>.
            The existing source record is <strong>never modified or deleted</strong>.
            Each student can go to a <strong>different</strong> target session/class/section.
          </div>

          {{-- Table Instant Filter Bar --}}
          <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-6 col-lg-5">
              <div class="input-group input-group-sm">
                <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Search by name or adm no...">
              </div>
            </div>
            <div class="col-md-4 col-lg-3">
              <select id="statusFilter" class="form-select form-select-sm">
                <option value="all">All Students</option>
                <option value="not_promoted">Not Promoted</option>
                <option value="promoted">Already Promoted</option>
              </select>
            </div>
            <div class="col-md-2 col-lg-4 text-end">
              <span class="text-muted small" id="filteredCount"></span>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle border" id="upgradeTable">
              <thead style="background:var(--primary);color:#fff;">
                <tr>
                  <th style="width:36px;">
                    <input class="form-check-input" type="checkbox" id="selectAll" title="Select all">
                  </th>
                  <th style="width:55px;">Roll</th>
                  <th>Adm. No</th>
                  <th>Student Name</th>
                  <th>Gender</th>
                  <th colspan="4">Target / Promoted Info</th>
                </tr>
              </thead>
              <tbody>
                @forelse($students as $i => $student)
                @php
                    $acad     = $student->academics->first();
                    $promoted = $acad && $acad->status === 'promoted';
                    $nextAcad = $student->currentAcademic; // studying record = promoted-to
                @endphp
                <tr data-student="{{ $student->id }}" data-idx="{{ $i }}"
                    class="{{ $promoted ? 'row-promoted' : '' }}">

                  {{-- Checkbox or Promoted badge --}}
                  <td class="text-center">
                    @if($promoted)
                      {{-- No checkbox; student already promoted --}}
                      <span class="promoted-badge" title="Already promoted">
                        <i class="bi bi-check-circle-fill"></i> Promoted
                      </span>
                    @else
                      <input type="hidden" name="upgrades[{{ $i }}][student_id]" value="{{ $student->id }}">
                      <input type="hidden" name="upgrades[{{ $i }}][source_session_id]" value="{{ request('source_session_id', session('school_academic_session_id')) }}">
                      <input class="form-check-input student-cb" type="checkbox"
                             name="upgrades[{{ $i }}][selected]" value="1">
                    @endif
                  </td>

                  {{-- Current roll --}}
                  <td class="text-center">
                    <span class="roll-curr">{{ $acad?->roll_no ?? ($i+1) }}</span>
                  </td>

                  {{-- Adm no --}}
                  <td class="small text-muted">{{ $student->admission_no }}</td>

                  {{-- Name --}}
                  <td class="fw-bold">{{ $student->name }}</td>

                  {{-- Gender --}}
                  <td class="small">{{ ucfirst($student->gender) }}</td>

                  @if($promoted)
                  {{-- Show promoted-to details spanning 4 cols --}}
                  <td colspan="4">
                    @if($nextAcad)
                      <div class="promoted-info">
                        <span>
                          <i class="bi bi-calendar3 pi-session"></i>
                          <span class="pi-session">{{ $nextAcad->academicSession?->session_name ?? 'N/A' }}</span>
                        </span>
                        <span>
                          <i class="bi bi-building pi-class"></i>
                          <span class="pi-class">{{ $nextAcad->schoolClass?->name ?? '—' }}</span>
                          <span class="text-muted"> / </span>
                          <i class="bi bi-diagram-3 pi-section"></i>
                          <span class="pi-section">{{ $nextAcad->section?->name ?? '—' }}</span>
                          <span class="text-muted ms-2">Roll:</span>
                          <span class="pi-roll">#{{ $nextAcad->roll_no ?? '—' }}</span>
                        </span>
                      </div>
                    @else
                      <span class="text-muted small">Next session details not found</span>
                    @endif
                  </td>
                  @else
                  {{-- Target Session --}}
                  <td>
                    <select class="row-sel target-session is-target"
                            name="upgrades[{{ $i }}][target_session_id]"
                            data-student="{{ $student->id }}"
                            data-idx="{{ $i }}">
                      <option value="">— Session —</option>
                      @foreach($sessions as $sess)
                        <option value="{{ $sess->id }}"
                          {{ session('school_academic_session_id') == $sess->id ? 'selected' : '' }}>
                          {{ $sess->session_name }}{{ $sess->is_current ? ' ★' : '' }}
                        </option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Target Class --}}
                  <td>
                    <select class="row-sel target-class is-target"
                            name="upgrades[{{ $i }}][target_class_id]"
                            data-student="{{ $student->id }}"
                            data-idx="{{ $i }}">
                      <option value="">— Class —</option>
                      @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                      @endforeach
                    </select>
                  </td>

                  {{-- Target Section (AJAX cascade) --}}
                  <td>
                    <select class="row-sel target-section is-target"
                            name="upgrades[{{ $i }}][target_section_id]"
                            data-student="{{ $student->id }}"
                            data-idx="{{ $i }}"
                            disabled>
                      <option value="">— Section —</option>
                    </select>
                  </td>

                  {{-- New Roll preview --}}
                  <td class="text-center">
                    <span class="roll-preview roll-empty" data-idx="{{ $i }}">—</span>
                  </td>
                  @endif

                </tr>
                @empty
                <tr>
                  <td colspan="9" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>No students found for this source session/class/section.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if(count($students) > 0)
          <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <span class="text-muted small" id="selectedCount">0 student(s) selected</span>
            <button type="submit" class="btn btn-success px-5" id="upgradeBtn" disabled
              onclick="return confirm('Upgrade selected students? Old session records will be kept intact.');">
              <i class="bi bi-arrow-up-circle-fill me-2"></i>Upgrade Selected Students
            </button>
          </div>
          @endif
        </form>

        @endif
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const getSectionsUrl   = '{{ route("school.ajax.get_sections") }}';
    const getNextRollUrl   = '{{ route("school.ajax.get_next_roll_no") }}';
    const selectAll        = document.getElementById('selectAll');
    const upgradeBtn       = document.getElementById('upgradeBtn');
    const selectedCount    = document.getElementById('selectedCount');

    // ── Source: class → section cascade ─────────────────────────
    const srcClassSel   = document.getElementById('class_id');
    const srcSectionSel = document.getElementById('section_id');

    function fetchSectionsInto(classId, targetEl, oldVal = null) {
        targetEl.innerHTML = '<option value="">Select Section</option>';
        if (!classId) return;
        fetch(`${getSectionsUrl}?class_id=${classId}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(sec => {
                    const sel = (oldVal && oldVal == sec.id) ? 'selected' : '';
                    targetEl.innerHTML += `<option value="${sec.id}" ${sel}>${sec.name}</option>`;
                });
                if (oldVal) targetEl.dispatchEvent(new Event('change'));
            });
    }

    if (srcClassSel) {
        srcClassSel.addEventListener('change', () => fetchSectionsInto(srcClassSel.value, srcSectionSel));
        if (srcClassSel.value) fetchSectionsInto(srcClassSel.value, srcSectionSel, srcSectionSel?.getAttribute('data-old'));
    }

    // ── Sections cache per class ────────────────────────────────
    const secCache = {};
    function getSections(classId) {
        if (secCache[classId]) return Promise.resolve(secCache[classId]);
        return fetch(`${getSectionsUrl}?class_id=${classId}`)
            .then(r => r.json())
            .then(data => { secCache[classId] = data; return data; });
    }

    // ── Per-row: wire class → section, then section → roll preview
    document.querySelectorAll('tr[data-student]').forEach(row => {
        const idx          = row.dataset.idx;
        const studentId    = row.dataset.student;
        const sessionSel   = row.querySelector('.target-session');
        const classSel     = row.querySelector('.target-class');
        const sectionSel   = row.querySelector('.target-section');
        const rollPreview  = row.querySelector('.roll-preview');
        const cb           = row.querySelector('.student-cb');

        function clearRoll() {
            rollPreview.textContent = '—';
            rollPreview.className = 'roll-preview roll-empty';
        }

        function fetchRoll() {
            const sess = sessionSel?.value;
            const cls  = classSel?.value;
            const sec  = sectionSel?.value;
            if (!sess || !cls || !sec) { clearRoll(); return; }

            rollPreview.textContent = '…';
            rollPreview.className = 'roll-preview roll-empty';

            fetch(`${getNextRollUrl}?session_id=${sess}&class_id=${cls}&section_id=${sec}`)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        rollPreview.textContent = '~' + data.data.roll_no;
                        rollPreview.className = 'roll-preview roll-next';
                        row.classList.add('row-ready');
                    }
                })
                .catch(clearRoll);
        }

        // class changed → load sections
        if (classSel) {
            classSel.addEventListener('change', function () {
                sectionSel.innerHTML = '<option value="">— Section —</option>';
                sectionSel.disabled = true;
                clearRoll();
                row.classList.remove('row-ready');
                const cid = this.value;
                if (!cid) return;
                getSections(cid).then(secs => {
                    secs.forEach(s => sectionSel.innerHTML += `<option value="${s.id}">${s.name}</option>`);
                    sectionSel.disabled = false;
                });
            });
        }

        // section or session changed → fetch roll
        if (sectionSel) sectionSel.addEventListener('change', fetchRoll);
        if (sessionSel) sessionSel.addEventListener('change', () => { clearRoll(); if (sectionSel.value) fetchRoll(); });

        // checkbox → enable/disable row selects + counter
        if (cb) {
            cb.addEventListener('change', updateCounter);
        }
    });

    // ── Table Instant Filters ────────────────────────────────────
    const tableSearch  = document.getElementById('tableSearch');
    const statusFilter = document.getElementById('statusFilter');
    const filteredCount= document.getElementById('filteredCount');

    function filterTable() {
        if (!tableSearch || !statusFilter) return;

        const query  = tableSearch.value.toLowerCase().trim();
        const status = statusFilter.value;
        const rows   = document.querySelectorAll('tr[data-student]');
        let visibleCount = 0;

        rows.forEach(row => {
            const name = row.querySelector('.fw-bold')?.textContent.toLowerCase() || '';
            const adm  = row.querySelector('.small.text-muted')?.textContent.toLowerCase() || '';
            const isPromoted = row.classList.contains('row-promoted');

            // Search query filter
            const matchesSearch = !query || name.includes(query) || adm.includes(query);

            // Status filter
            let matchesStatus = true;
            if (status === 'promoted') {
                matchesStatus = isPromoted;
            } else if (status === 'not_promoted') {
                matchesStatus = !isPromoted;
            }

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (filteredCount) {
            filteredCount.textContent = `Showing ${visibleCount} of ${rows.length} students`;
        }
    }

    if (tableSearch)  tableSearch.addEventListener('input', filterTable);
    if (statusFilter) statusFilter.addEventListener('change', filterTable);

    // Run once on load
    filterTable();

    // ── Select all ──────────────────────────────────────────────
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            // Only toggle visible checkboxes
            document.querySelectorAll('tr[data-student]').forEach(row => {
                if (row.style.display !== 'none') {
                    const cb = row.querySelector('.student-cb');
                    if (cb) cb.checked = this.checked;
                }
            });
            updateCounter();
        });
    }

    function updateCounter() {
        const n = document.querySelectorAll('.student-cb:checked').length;
        if (selectedCount) selectedCount.textContent = `${n} student(s) selected`;
        if (upgradeBtn)    upgradeBtn.disabled = n === 0;
    }
});
</script>
@endsection

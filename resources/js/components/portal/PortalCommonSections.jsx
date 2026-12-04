import React, { useState } from 'react';
import {
    AlertCircle,
    Award,
    Bell,
    BookOpen,
    Bus,
    Calendar,
    CalendarCheck,
    CheckCircle2,
    Clock,
    CreditCard,
    Download,
    ExternalLink,
    FileText,
    GraduationCap,
    Lock,
    Mail,
    MapPin,
    MessageSquare,
    Paperclip,
    Phone,
    PlayCircle,
    Send,
    ShieldCheck,
    Sparkles,
    Star,
    TrendingUp,
    Trophy,
    Upload,
    User,
    Users,
    Video,
} from 'lucide-react';
import {
    AcademicLineChart,
    AttendanceDonutChart,
    FeeAnalyticsRing,
    MonthlyAttendanceBarChart,
    SubjectComparisonBarChart,
} from './PortalCharts';

export function KpiStatCard({ label, value, sub, icon: Icon, iconBg = '#e0f2fe', iconColor = '#0284c7', badge }) {
    return (
        <div className="portal-card portal-card-hover p-3 h-100 d-flex flex-column justify-content-between">
            <div className="d-flex align-items-start justify-content-between gap-2 mb-2">
                <div className="portal-kpi-icon" style={{ backgroundColor: iconBg, color: iconColor }}>
                    <Icon size={20} />
                </div>
                {badge && (
                    <span className="badge rounded-pill bg-light text-dark border fw-semibold" style={{ fontSize: 10.5 }}>
                        {badge}
                    </span>
                )}
            </div>
            <div>
                <div className="text-muted fw-semibold text-uppercase" style={{ fontSize: 11, letterSpacing: '0.04em' }}>
                    {label}
                </div>
                <div className="portal-heading fw-bold text-dark fs-4 lh-sm my-1">{value}</div>
                {sub && <div className="text-secondary" style={{ fontSize: 12 }}>{sub}</div>}
            </div>
        </div>
    );
}

export function ProfileSection({ profile, isParent, childrenList = [], selectedStudentId, onSelectChild }) {
    if (!profile) return null;
    const initials = (profile.name || 'ST').split(' ').filter(Boolean).slice(0, 2).map((w) => w[0]?.toUpperCase()).join('');

    return (
        <div className="d-flex flex-column gap-4">
            {isParent && childrenList.length > 1 && (
                <div className="portal-card p-4">
                    <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <Users size={18} className="text-primary" /> Linked Children ({childrenList.length})
                    </h6>
                    <div className="row g-3">
                        {childrenList.map((c) => {
                            const active = String(c.id) === String(selectedStudentId);
                            return (
                                <div key={c.id} className="col-md-6 col-xl-4">
                                    <button
                                        type="button"
                                        onClick={() => onSelectChild(String(c.id))}
                                        className={`w-100 text-start p-3 rounded-4 border transition-all ${active ? 'border-primary bg-primary-subtle bg-opacity-25 shadow-sm' : 'bg-white'}`}
                                    >
                                        <div className="d-flex align-items-center justify-content-between">
                                            <div className="fw-bold text-dark">{c.name}</div>
                                            {active && <span className="badge bg-primary">Active</span>}
                                        </div>
                                        <div className="small text-muted mt-1">
                                            {c.class_name} {c.section_name ? `(${c.section_name})` : ''} • Adm: {c.admission_no}
                                        </div>
                                        <div className="d-flex gap-3 mt-2 small">
                                            <span className="text-success fw-semibold">Att: {c.attendance_pct}%</span>
                                            <span className="text-danger fw-semibold">Due: ₹{Number(c.pending_fee || 0).toLocaleString('en-IN')}</span>
                                        </div>
                                    </button>
                                </div>
                            );
                        })}
                    </div>
                </div>
            )}

            <div className="portal-card p-4">
                <div className="d-flex flex-column flex-md-row align-items-md-center gap-4 pb-4 border-bottom mb-4">
                    <div
                        className="rounded-4 overflow-hidden d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                        style={{ width: 92, height: 92, background: 'linear-gradient(135deg, #0284c7, #6366f1)', fontSize: 28 }}
                    >
                        {profile.photo ? (
                            <img src={profile.photo} alt={profile.name} style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
                        ) : (
                            initials
                        )}
                    </div>
                    <div className="flex-grow-1">
                        <div className="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h4 className="portal-heading fw-bold text-dark mb-0">{profile.name}</h4>
                            <span className="badge bg-success-subtle text-success rounded-pill px-3 py-1">Active Student</span>
                        </div>
                        <div className="text-secondary small">
                            Admission No: <strong>{profile.admission_no}</strong> • Class: <strong>{profile.class_name}</strong>{' '}
                            {profile.section_name ? `(${profile.section_name})` : ''} • Roll No: <strong>{profile.roll_no || '-'}</strong>
                        </div>
                        <div className="text-muted small mt-1">
                            Session: <strong>{profile.session_name}</strong> • Branch: <strong>{profile.branch_name}</strong>
                        </div>
                    </div>
                </div>

                <div className="row g-4">
                    <div className="col-md-6">
                        <h6 className="fw-bold text-dark mb-3">Personal &amp; Academic Details</h6>
                        <div className="d-flex flex-column gap-2 small">
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Date of Birth</span><span className="fw-semibold">{profile.dob || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Gender</span><span className="fw-semibold text-capitalize">{profile.gender || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Blood Group</span><span className="fw-semibold">{profile.blood_group || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Student Mobile</span><span className="fw-semibold">{profile.student_mobile || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Student Email</span><span className="fw-semibold">{profile.student_email || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2"><span className="text-muted">Admission Date</span><span className="fw-semibold">{profile.admission_date || '-'}</span></div>
                        </div>
                    </div>

                    <div className="col-md-6">
                        <h6 className="fw-bold text-dark mb-3">Parent &amp; Class Teacher Information</h6>
                        <div className="d-flex flex-column gap-2 small">
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Father&apos;s Name</span><span className="fw-semibold">{profile.parent?.father_name || '-'} ({profile.parent?.father_mobile || '-'})</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Mother&apos;s Name</span><span className="fw-semibold">{profile.parent?.mother_name || '-'} ({profile.parent?.mother_mobile || '-'})</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Parent Email</span><span className="fw-semibold">{profile.parent?.email || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom"><span className="text-muted">Address</span><span className="fw-semibold text-end" style={{ maxWidth: 260 }}>{profile.parent?.address || '-'}</span></div>
                            <div className="d-flex justify-content-between py-2 border-bottom">
                                <span className="text-muted">Class Teacher</span>
                                <span className="fw-semibold">{profile.class_teacher?.name || 'Not Assigned'}</span>
                            </div>
                            {profile.class_teacher?.mobile && (
                                <div className="d-flex justify-content-between py-2">
                                    <span className="text-muted">Teacher Contact</span>
                                    <span className="fw-semibold">{profile.class_teacher.mobile}</span>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export function AttendanceSection({ attendance, selectedMonth, onMonthChange, accent }) {
    const overall = attendance?.overall_summary || {};
    const monthSum = attendance?.month_summary || {};
    const days = attendance?.calendar_days || [];
    const firstDow = days.length > 0 ? days[0].day_of_week : 1; // 1=Mon .. 7=Sun
    const blanks = Array.from({ length: Math.max(0, firstDow - 1) });

    const statusBadge = (status) => {
        if (status === 'present') return { bg: '#dcfce7', color: '#166534', label: 'P' };
        if (status === 'absent') return { bg: '#fee2e2', color: '#991b1b', label: 'A' };
        if (status === 'late') return { bg: '#fef3c7', color: '#92400e', label: 'L' };
        if (status === 'leave' || status === 'half_day') return { bg: '#e0e7ff', color: '#3730a3', label: 'LV' };
        return null;
    };

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-5">
                    <div className="portal-card p-4 h-100">
                        <div className="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 className="fw-bold text-dark mb-0">Overall Session Attendance</h6>
                                <div className="text-muted small">Today: <strong className="text-uppercase">{(attendance?.today_status || 'not_marked').replace('_', ' ')}</strong></div>
                            </div>
                        </div>
                        <AttendanceDonutChart summary={overall} />
                    </div>
                </div>

                <div className="col-lg-7">
                    <div className="portal-card p-4 h-100">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 className="fw-bold text-dark mb-0">Monthly Attendance Trend</h6>
                                <div className="text-muted small">Attendance % across recent months</div>
                            </div>
                        </div>
                        <MonthlyAttendanceBarChart data={attendance?.monthly_trend || []} accent={accent} />
                    </div>
                </div>
            </div>

            <div className="portal-card p-4">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h6 className="fw-bold text-dark mb-0">Monthly Attendance Calendar — {attendance?.selected_month_label}</h6>
                        <div className="text-muted small">
                            Month Stats: <strong>{monthSum.present || 0}</strong> Present • <strong>{monthSum.absent || 0}</strong> Absent •{' '}
                            <strong>{monthSum.late || 0}</strong> Late • <strong>{monthSum.percentage || 0}%</strong>
                        </div>
                    </div>
                    <input
                        type="month"
                        className="form-control form-control-sm"
                        style={{ maxWidth: 180 }}
                        value={selectedMonth}
                        onChange={(e) => onMonthChange(e.target.value)}
                    />
                </div>

                <div className="portal-calendar-grid text-center small fw-bold text-muted mb-2">
                    {['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => (
                        <div key={d} className="py-1">{d}</div>
                    ))}
                </div>
                <div className="portal-calendar-grid">
                    {blanks.map((_, i) => <div key={`b-${i}`} />)}
                    {days.map((d) => {
                        const badge = statusBadge(d.status);
                        return (
                            <div
                                key={d.date}
                                className="rounded-3 p-2 border d-flex flex-column align-items-center justify-content-between"
                                style={{
                                    minHeight: 62,
                                    backgroundColor: badge ? badge.bg : d.is_holiday ? '#fef3c7' : '#fff',
                                    borderColor: d.is_today ? accent : d.is_holiday ? '#f59e0b' : '#e2e8f0',
                                    borderWidth: d.is_today ? 2 : 1,
                                }}
                                title={d.holiday_title ? `Holiday: ${d.holiday_title}` : (d.remarks || d.status || 'No record')}
                            >
                                <span className="small fw-bold text-dark">{d.day}</span>
                                {badge ? (
                                    <span className="fw-bold" style={{ fontSize: 10.5, color: badge.color }}>{badge.label}</span>
                                ) : d.is_holiday ? (
                                    <span className="fw-bold text-truncate w-100 text-center" style={{ fontSize: 9.5, color: '#92400e' }}>HOL</span>
                                ) : (
                                    <span className="text-muted" style={{ fontSize: 10 }}>-</span>
                                )}
                            </div>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}

export function FeesSection({ fees, currency = '₹', accent, onViewReceipt }) {
    const summary = fees?.summary || {};
    const months = fees?.months || [];
    const payments = fees?.payments || [];
    const online = fees?.online_payment || {};

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3">Annual Fee &amp; Payment Analytics</h6>
                        <FeeAnalyticsRing summary={summary} currency={currency} accent={accent} />
                    </div>
                </div>
                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div className="d-flex align-items-center justify-content-between mb-2">
                                <h6 className="fw-bold text-dark mb-0">Online Fee Payment</h6>
                                <span className={`badge ${online.supported ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>
                                    {online.supported ? 'Gateway Active' : 'Counter / Office Payment'}
                                </span>
                            </div>
                            <p className="small text-secondary mb-3">
                                {online.message}
                            </p>
                        </div>
                        <div className="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                            <div>
                                <div className="small text-muted">Current Payable Balance</div>
                                <div className="fw-bold fs-4 text-danger">{currency}{Number(summary.pending_due_now || 0).toLocaleString('en-IN')}</div>
                            </div>
                            <button
                                type="button"
                                disabled={!online.supported || Number(summary.pending_due_now || 0) <= 0}
                                className="btn btn-sm text-white fw-semibold px-3 py-2"
                                style={{ backgroundColor: accent }}
                                title={online.supported ? 'Proceed to Online Payment' : 'School online payment gateway not configured'}
                            >
                                <CreditCard size={14} className="me-1" /> Pay Online
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3">Monthly Fee Ledger &amp; Due Schedule</h6>
                {months.length === 0 ? (
                    <div className="text-muted small py-3">No fee structure assigned for the active session yet.</div>
                ) : (
                    <div className="table-responsive">
                        <table className="table table-sm align-middle small mb-0">
                            <thead className="table-light">
                                <tr>
                                    <th>Month</th>
                                    <th>Due Date</th>
                                    <th className="text-end">Total Fee</th>
                                    <th className="text-end">Paid</th>
                                    <th className="text-end">Balance Due</th>
                                    <th className="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {months.map((m) => (
                                    <tr key={m.key}>
                                        <td className="fw-semibold">{m.label}</td>
                                        <td className="text-muted">{m.due_date}</td>
                                        <td className="text-end">{currency}{Number(m.total_fee || 0).toLocaleString('en-IN')}</td>
                                        <td className="text-end text-success">{currency}{Number(m.total_paid || 0).toLocaleString('en-IN')}</td>
                                        <td className="text-end fw-bold text-danger">{currency}{Number(m.total_due || 0).toLocaleString('en-IN')}</td>
                                        <td className="text-center">
                                            {m.total_due <= 0 ? (
                                                <span className="badge bg-success-subtle text-success">Paid</span>
                                            ) : m.is_due_now ? (
                                                <span className="badge bg-danger-subtle text-danger">Due Now</span>
                                            ) : (
                                                <span className="badge bg-secondary-subtle text-secondary">Upcoming</span>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3">Payment History &amp; Downloadable Receipts</h6>
                {payments.length === 0 ? (
                    <div className="text-muted small py-3">No fee payments recorded yet.</div>
                ) : (
                    <div className="table-responsive">
                        <table className="table table-sm align-middle small mb-0">
                            <thead className="table-light">
                                <tr>
                                    <th>Receipt No</th>
                                    <th>Date</th>
                                    <th>Mode</th>
                                    <th className="text-end">Amount</th>
                                    <th className="text-end">Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                {payments.map((p) => (
                                    <tr key={p.id}>
                                        <td className="fw-semibold text-dark">{p.receipt_no}</td>
                                        <td>{p.payment_date}</td>
                                        <td className="text-uppercase">{p.payment_mode}</td>
                                        <td className="text-end fw-bold text-success">{currency}{Number(p.total_amount || 0).toLocaleString('en-IN')}</td>
                                        <td className="text-end">
                                            <button
                                                type="button"
                                                onClick={() => onViewReceipt(p.id)}
                                                className="btn btn-sm btn-outline-primary py-1 px-2 d-inline-flex align-items-center gap-1"
                                            >
                                                <Download size={13} /> Receipt
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}

export function ExamsSection({ exams, accent, onDownloadReportCard }) {
    const examResults = exams?.exam_results || [];
    const upcoming = exams?.upcoming_exams || [];
    const subjectPerf = exams?.subject_performance || [];
    const delta = exams?.summary?.improvement_delta;

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 className="fw-bold text-dark mb-0">Examination Progress Trend</h6>
                                <div className="text-muted small">Exam-to-exam percentage &amp; comparison</div>
                            </div>
                            {delta !== null && delta !== undefined && (
                                <span className={`badge rounded-pill px-2 py-1 ${delta >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'}`}>
                                    {delta >= 0 ? `+${delta}%` : `${delta}%`} vs prev
                                </span>
                            )}
                        </div>
                        <AcademicLineChart data={examResults} accent={accent} />
                    </div>
                </div>
                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-1">Subject-wise Strengths &amp; Class Comparison</h6>
                        <div className="text-muted small mb-3">Student average vs class average across evaluated exams</div>
                        <SubjectComparisonBarChart data={subjectPerf} accent={accent} />
                    </div>
                </div>
            </div>

            {upcoming.length > 0 && (
                <div className="portal-card p-4">
                    <h6 className="fw-bold text-dark mb-3">Upcoming Examination Schedule</h6>
                    <div className="row g-3">
                        {upcoming.map((ex) => (
                            <div key={ex.id} className="col-md-6">
                                <div className="border rounded-3 p-3 h-100 bg-light-subtle">
                                    <div className="d-flex justify-content-between align-items-center mb-2">
                                        <span className="fw-bold text-dark">{ex.name}</span>
                                        <span className="badge bg-primary-subtle text-primary">{ex.exam_date || 'Scheduled'}</span>
                                    </div>
                                    {(ex.subjects || []).length === 0 ? (
                                        <div className="small text-muted">Subject timetable will be updated shortly.</div>
                                    ) : (
                                        <div className="d-flex flex-column gap-1 small">
                                            {ex.subjects.map((s, idx) => (
                                                <div key={idx} className="d-flex justify-content-between py-1 border-bottom">
                                                    <span className="fw-medium">{s.subject}</span>
                                                    <span className="text-muted">{s.exam_date || '-'} {s.start_time ? `• ${String(s.start_time).slice(0, 5)}` : ''}</span>
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            )}

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3">Published Examination Results &amp; Report Cards</h6>
                {examResults.length === 0 ? (
                    <div className="text-muted small py-3">No examination results published yet.</div>
                ) : (
                    <div className="d-flex flex-column gap-3">
                        {examResults.slice().reverse().map((er) => (
                            <div key={er.exam_id} className="border rounded-4 p-3 p-md-4 bg-white">
                                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 border-bottom mb-3">
                                    <div>
                                        <h6 className="fw-bold text-dark mb-1">{er.exam_name}</h6>
                                        <div className="d-flex flex-wrap gap-2 small">
                                            <span className="badge bg-primary-subtle text-primary">Score: {er.total_obtained} / {er.total_max} ({er.percentage}%)</span>
                                            <span className="badge bg-success-subtle text-success">Grade: {er.grade}</span>
                                            {er.class_rank && <span className="badge bg-warning-subtle text-dark">Class Rank: #{er.class_rank}{er.class_total_students ? ` / ${er.class_total_students}` : ''}</span>}
                                            {er.school_rank && <span className="badge bg-info-subtle text-dark">School Rank: #{er.school_rank}</span>}
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => onDownloadReportCard(er.exam_id)}
                                        className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold"
                                    >
                                        <Download size={14} /> Download Report Card
                                    </button>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-sm align-middle small mb-0">
                                        <thead className="table-light">
                                            <tr><th>Subject</th><th className="text-center">Obtained</th><th className="text-center">Max</th><th className="text-center">%</th><th className="text-center">Grade</th></tr>
                                        </thead>
                                        <tbody>
                                            {(er.subjects || []).map((sub, i) => (
                                                <tr key={i}>
                                                    <td className="fw-medium">{sub.subject_name}</td>
                                                    <td className="text-center fw-bold">{sub.marks_obtained}</td>
                                                    <td className="text-center">{sub.max_marks}</td>
                                                    <td className="text-center">{sub.percentage}%</td>
                                                    <td className="text-center"><span className="badge bg-light text-dark border">{sub.grade}</span></td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}

export function HomeworkStudySection({ homework, accent, onSubmitHomework }) {
    const [filter, setFilter] = useState('all');
    const [activeSubmitId, setActiveSubmitId] = useState(null);
    const [desc, setDesc] = useState('');
    const [file, setFile] = useState(null);
    const [submitting, setSubmitting] = useState(false);

    const items = (homework?.items || []).filter((h) => (filter === 'all' ? true : h.status === filter));
    const resources = homework?.study_resources || {};

    const handleFormSubmit = async (e, hwId) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            await onSubmitHomework(hwId, desc, file);
            setActiveSubmitId(null);
            setDesc('');
            setFile(null);
        } finally {
            setSubmitting(false);
        }
    };

    const statusStyles = {
        reviewed: 'bg-success-subtle text-success',
        submitted: 'bg-primary-subtle text-primary',
        overdue: 'bg-danger-subtle text-danger',
        pending: 'bg-warning-subtle text-dark',
    };

    return (
        <div className="d-flex flex-column gap-4">
            <div className="portal-card p-4">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 className="fw-bold text-dark mb-0">Daily Homework &amp; Assignments</h6>
                        <div className="text-muted small">
                            Completion Rate: <strong>{homework?.summary?.completion_pct || 0}%</strong> ({homework?.summary?.submitted || 0} / {homework?.summary?.total || 0})
                        </div>
                    </div>
                    <div className="d-flex flex-wrap gap-1">
                        {['all', 'pending', 'overdue', 'submitted', 'reviewed'].map((f) => (
                            <button
                                key={f}
                                type="button"
                                onClick={() => setFilter(f)}
                                className={`btn btn-sm rounded-pill px-3 text-capitalize ${filter === f ? 'text-white' : 'btn-light border text-secondary'}`}
                                style={filter === f ? { backgroundColor: accent } : {}}
                            >
                                {f}
                            </button>
                        ))}
                    </div>
                </div>

                {items.length === 0 ? (
                    <div className="text-center text-muted py-4 small">No homework found for this filter.</div>
                ) : (
                    <div className="row g-3">
                        {items.map((hw) => (
                            <div key={hw.id} className="col-md-6">
                                <div className="border rounded-4 p-3 h-100 d-flex flex-column justify-content-between bg-white">
                                    <div>
                                        <div className="d-flex justify-content-between align-items-center mb-2">
                                            <span className="badge text-white" style={{ backgroundColor: accent }}>{hw.subject}</span>
                                            <span className={`badge text-uppercase ${statusStyles[hw.status] || 'bg-light text-dark'}`}>{hw.status}</span>
                                        </div>
                                        <div className="fw-bold text-dark">{hw.title}</div>
                                        <p className="small text-secondary mt-1 mb-2">{hw.description}</p>

                                        {(hw.attachments || []).length > 0 && (
                                            <div className="d-flex flex-wrap gap-2 mb-2">
                                                {hw.attachments.map((att) => (
                                                    <a
                                                        key={att.id}
                                                        href={att.file_path}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="btn btn-sm btn-light border py-1 px-2 small d-inline-flex align-items-center gap-1"
                                                    >
                                                        <Paperclip size={12} /> {att.file_name || 'Attachment'}
                                                    </a>
                                                ))}
                                            </div>
                                        )}

                                        {hw.submission?.review && (
                                            <div className="p-2 rounded-3 bg-success-subtle text-success small mb-2">
                                                <strong>Teacher Review:</strong> {hw.submission.review.remarks || 'Checked'}{' '}
                                                {hw.submission.review.marks_obtained !== null && `(${hw.submission.review.marks_obtained} marks)`}
                                            </div>
                                        )}
                                    </div>

                                    <div className="pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <div className="small text-muted">
                                            Assigned: {hw.homework_date || '-'}
                                            {hw.submission_date && <span className="text-danger fw-semibold ms-2">Due: {hw.submission_date}</span>}
                                        </div>
                                        {hw.status === 'pending' || hw.status === 'overdue' ? (
                                            <button
                                                type="button"
                                                onClick={() => setActiveSubmitId(activeSubmitId === hw.id ? null : hw.id)}
                                                className="btn btn-sm btn-outline-primary py-1 px-2 d-inline-flex align-items-center gap-1"
                                            >
                                                <Upload size={12} /> Submit
                                            </button>
                                        ) : (
                                            <span className="small text-success fw-semibold d-inline-flex align-items-center gap-1">
                                                <CheckCircle2 size={13} /> Submitted
                                            </span>
                                        )}
                                    </div>

                                    {activeSubmitId === hw.id && (
                                        <form onSubmit={(e) => handleFormSubmit(e, hw.id)} className="mt-3 p-3 rounded-3 bg-light border">
                                            <textarea
                                                className="form-control form-control-sm mb-2"
                                                rows={2}
                                                placeholder="Write your homework response or notes..."
                                                value={desc}
                                                onChange={(e) => setDesc(e.target.value)}
                                                required
                                            />
                                            <input
                                                type="file"
                                                className="form-control form-control-sm mb-2"
                                                onChange={(e) => setFile(e.target.files?.[0] || null)}
                                            />
                                            <div className="d-flex gap-2 justify-content-end">
                                                <button type="button" onClick={() => setActiveSubmitId(null)} className="btn btn-sm btn-light border">Cancel</button>
                                                <button type="submit" disabled={submitting} className="btn btn-sm btn-primary">
                                                    {submitting ? 'Uploading...' : 'Submit Work'}
                                                </button>
                                            </div>
                                        </form>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            {/* Smart Study Resources */}
            <div className="row g-4">
                <div className="col-lg-4">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><Video size={17} className="text-primary" /> Video Lessons</h6>
                        {(resources.videos || []).length === 0 ? (
                            <div className="small text-muted">No video lessons assigned to your class yet.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2">
                                {resources.videos.map((v) => (
                                    <a key={v.id} href={v.video_url || '#'} target="_blank" rel="noreferrer" className="p-2 rounded-3 border bg-light-subtle text-decoration-none d-flex justify-content-between align-items-center">
                                        <div>
                                            <div className="fw-semibold text-dark small">{v.title}</div>
                                            <div className="text-muted" style={{ fontSize: 11 }}>{v.subject} {v.chapter ? `• ${v.chapter}` : ''}</div>
                                        </div>
                                        <PlayCircle size={18} className="text-primary flex-shrink-0" />
                                    </a>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                <div className="col-lg-4">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><ExternalLink size={17} className="text-success" /> Live Classes</h6>
                        {(resources.live_classes || []).length === 0 ? (
                            <div className="small text-muted">No live classes scheduled right now.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2">
                                {resources.live_classes.map((lc) => (
                                    <div key={lc.id} className="p-2 rounded-3 border bg-light-subtle">
                                        <div className="fw-semibold text-dark small">{lc.title}</div>
                                        <div className="text-muted mb-1" style={{ fontSize: 11 }}>{lc.subject} • {lc.start_time || '-'}</div>
                                        {lc.join_url && (
                                            <a href={lc.join_url} target="_blank" rel="noreferrer" className="btn btn-sm btn-success py-0 px-2" style={{ fontSize: 11 }}>
                                                Join Session
                                            </a>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                <div className="col-lg-4">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><FileText size={17} className="text-warning" /> Online Tests &amp; Prep</h6>
                        {(resources.online_tests || []).length === 0 ? (
                            <div className="small text-muted">No published online tests available.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2">
                                {resources.online_tests.map((t) => (
                                    <div key={t.id} className="p-2 rounded-3 border bg-light-subtle d-flex justify-content-between align-items-center">
                                        <div>
                                            <div className="fw-semibold text-dark small">{t.title}</div>
                                            <div className="text-muted" style={{ fontSize: 11 }}>{t.duration_minutes} mins • {t.total_marks} marks</div>
                                        </div>
                                        {t.attempt ? (
                                            <span className="badge bg-success-subtle text-success">{t.attempt.percentage}%</span>
                                        ) : (
                                            <span className="badge bg-primary-subtle text-primary">Published</span>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function TimetableSection({ timetable, accent }) {
    const weekly = timetable?.weekly || {};
    const days = Object.keys(weekly);

    return (
        <div className="d-flex flex-column gap-4">
            <div className="portal-card p-4">
                <div className="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 className="fw-bold text-dark mb-0">Today&apos;s Class Schedule ({timetable?.today_day})</h6>
                        <div className="text-muted small">Subject-wise periods &amp; assigned teachers</div>
                    </div>
                    <Clock size={18} className="text-primary" />
                </div>

                {(timetable?.today || []).length === 0 ? (
                    <div className="small text-muted py-2">No classes scheduled in timetable for {timetable?.today_day}.</div>
                ) : (
                    <div className="row g-3">
                        {timetable.today.map((slot) => (
                            <div key={slot.id} className="col-sm-6 col-lg-4">
                                <div className="p-3 rounded-3 border bg-light-subtle h-100">
                                    <div className="d-flex justify-content-between align-items-center mb-1">
                                        <span className="badge text-white" style={{ backgroundColor: accent }}>{slot.period}</span>
                                        <span className="small text-muted fw-semibold">{slot.start_time} - {slot.end_time}</span>
                                    </div>
                                    <div className="fw-bold text-dark">{slot.subject}</div>
                                    <div className="small text-secondary mt-1">Teacher: {slot.teacher} • Room: {slot.room_no}</div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3">Weekly Timetable</h6>
                {days.length === 0 ? (
                    <div className="small text-muted py-2">Weekly timetable has not been published for this class yet.</div>
                ) : (
                    <div className="row g-3">
                        {days.map((day) => (
                            <div key={day} className="col-md-6 col-xl-4">
                                <div className="border rounded-4 p-3 h-100">
                                    <div className="fw-bold text-dark pb-2 border-bottom mb-2 d-flex justify-content-between">
                                        <span>{day}</span>
                                        {day === timetable.today_day && <span className="badge bg-primary">Today</span>}
                                    </div>
                                    <div className="d-flex flex-column gap-2 small">
                                        {weekly[day].map((slot) => (
                                            <div key={slot.id} className="d-flex justify-content-between align-items-center py-1 border-bottom">
                                                <div>
                                                    <div className="fw-semibold text-dark">{slot.subject}</div>
                                                    <div className="text-muted" style={{ fontSize: 11 }}>{slot.teacher}</div>
                                                </div>
                                                <div className="text-end text-muted" style={{ fontSize: 11 }}>
                                                    <div>{slot.start_time} - {slot.end_time}</div>
                                                    <div>Room {slot.room_no}</div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}

export function TransportSection({ transport }) {
    if (!transport?.assigned) {
        return (
            <div className="portal-card p-4 text-center py-5">
                <Bus size={34} className="text-secondary opacity-50 mb-2" />
                <h6 className="fw-bold text-dark">Transport Not Assigned</h6>
                <p className="small text-muted mb-0">{transport?.gps_note || 'No school bus route is assigned to this student.'}</p>
            </div>
        );
    }

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-7">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><Bus size={18} className="text-primary" /> Assigned Route &amp; Vehicle</h6>
                        <div className="row g-3 small">
                            <div className="col-sm-6"><div className="p-3 rounded-3 bg-light"><div className="text-muted">Route Title</div><div className="fw-bold text-dark fs-6">{transport.route_title}</div></div></div>
                            <div className="col-sm-6"><div className="p-3 rounded-3 bg-light"><div className="text-muted">Boarding Stop</div><div className="fw-bold text-dark fs-6">{transport.stop_name}</div></div></div>
                            <div className="col-sm-6"><div className="p-3 rounded-3 bg-light"><div className="text-muted">Bus / Vehicle No</div><div className="fw-bold text-dark">{transport.vehicle_no} {transport.vehicle_model ? `(${transport.vehicle_model})` : ''}</div></div></div>
                            <div className="col-sm-6"><div className="p-3 rounded-3 bg-light"><div className="text-muted">Driver Details</div><div className="fw-bold text-dark">{transport.driver_name} ({transport.driver_phone})</div></div></div>
                        </div>
                        <div className="mt-3 p-3 rounded-3 border bg-light-subtle small d-flex align-items-center gap-2 text-secondary">
                            <MapPin size={16} className="text-warning flex-shrink-0" />
                            <span><strong>Live GPS Status:</strong> {transport.gps_note}</span>
                        </div>
                    </div>
                </div>

                <div className="col-lg-5">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3">Recent Boarding Attendance</h6>
                        {(transport.recent_attendance || []).length === 0 ? (
                            <div className="small text-muted">No transport attendance logs recorded yet.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2 small">
                                {transport.recent_attendance.map((log) => (
                                    <div key={log.id} className="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span>{log.date}</span>
                                        <span className="badge bg-success-subtle text-success text-uppercase">{log.status}</span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function CommunicationSection({ communication, onSubmitComplaint, accent }) {
    const [type, setType] = useState('General Feedback');
    const [desc, setDesc] = useState('');
    const [sending, setSending] = useState(false);

    const handleSend = async (e) => {
        e.preventDefault();
        setSending(true);
        try {
            await onSubmitComplaint(type, desc);
            setDesc('');
        } finally {
            setSending(false);
        }
    };

    const ct = communication?.class_teacher;

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><Bell size={18} className="text-primary" /> Notices &amp; School Events</h6>
                        <div className="d-flex flex-column gap-2" style={{ maxHeight: 360, overflowY: 'auto' }}>
                            {(communication?.notices || []).map((n) => (
                                <div key={`n-${n.id}`} className="p-3 rounded-3 border bg-light-subtle">
                                    <div className="d-flex justify-content-between align-items-center mb-1">
                                        <span className="fw-bold text-dark small">{n.title}</span>
                                        <span className="text-muted" style={{ fontSize: 11 }}>{n.created_at}</span>
                                    </div>
                                    <div className="small text-secondary">{n.description}</div>
                                </div>
                            ))}
                            {(communication?.events || []).map((ev) => (
                                <div key={`e-${ev.id}`} className="p-3 rounded-3 border bg-white">
                                    <span className="badge bg-info-subtle text-dark mb-1" style={{ fontSize: 10 }}>{ev.category}</span>
                                    <div className="fw-bold text-dark small">{ev.title}</div>
                                    <div className="small text-secondary">{ev.description}</div>
                                </div>
                            ))}
                            {(communication?.notices || []).length === 0 && (communication?.events || []).length === 0 && (
                                <div className="small text-muted py-3">No notices or upcoming events published yet.</div>
                            )}
                        </div>
                    </div>
                </div>

                <div className="col-lg-6">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><MessageSquare size={18} className="text-success" /> Contact Teacher / Feedback / PTM Request</h6>
                        {ct && (
                            <div className="p-3 rounded-3 bg-light border mb-3 small">
                                <div className="fw-bold text-dark">Class Teacher: {ct.name}</div>
                                <div className="text-secondary d-flex flex-wrap gap-3 mt-1">
                                    {ct.mobile && <span className="d-inline-flex align-items-center gap-1"><Phone size={12} /> {ct.mobile}</span>}
                                    {ct.email && <span className="d-inline-flex align-items-center gap-1"><Mail size={12} /> {ct.email}</span>}
                                </div>
                            </div>
                        )}
                        <form onSubmit={handleSend} className="d-flex flex-column gap-2">
                            <select className="form-select form-select-sm" value={type} onChange={(e) => setType(e.target.value)}>
                                <option value="General Feedback">General Feedback</option>
                                <option value="Parent-Teacher Meeting Request">Parent-Teacher Meeting (PTM) Request</option>
                                <option value="Academic / Homework Query">Academic / Homework Query</option>
                                <option value="Transport / Route Issue">Transport / Route Issue</option>
                                <option value="Fee / Billing Query">Fee / Billing Query</option>
                            </select>
                            <textarea
                                className="form-control form-control-sm"
                                rows={3}
                                placeholder="Write your message, PTM request, or feedback for school administration..."
                                value={desc}
                                onChange={(e) => setDesc(e.target.value)}
                                required
                            />
                            <button type="submit" disabled={sending} className="btn btn-sm text-white fw-semibold align-self-end px-3" style={{ backgroundColor: accent }}>
                                <Send size={13} className="me-1" /> {sending ? 'Sending...' : 'Submit Message'}
                            </button>
                        </form>

                        {(communication?.complaints || []).length > 0 && (
                            <div className="mt-3 pt-3 border-top">
                                <div className="small fw-bold text-dark mb-2">Recent Submitted Requests</div>
                                <div className="d-flex flex-column gap-2" style={{ maxHeight: 160, overflowY: 'auto' }}>
                                    {communication.complaints.map((c) => (
                                        <div key={c.id} className="p-2 rounded-3 border small d-flex justify-content-between align-items-start gap-2">
                                            <div>
                                                <div className="fw-semibold text-dark">{c.complaint_type}</div>
                                                <div className="text-muted" style={{ fontSize: 11.5 }}>{c.description}</div>
                                            </div>
                                            <span className="badge bg-secondary-subtle text-dark text-uppercase">{c.status}</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function AchievementsSection({ achievements = [], attendance, exams, homework }) {
    const tierStyles = {
        platinum: { bg: 'linear-gradient(135deg, #0f172a, #334155)', badge: '#38bdf8' },
        gold: { bg: 'linear-gradient(135deg, #b45309, #f59e0b)', badge: '#fef3c7' },
        emerald: { bg: 'linear-gradient(135deg, #047857, #10b981)', badge: '#dcfce7' },
        sky: { bg: 'linear-gradient(135deg, #0369a1, #0ea5e9)', badge: '#e0f2fe' },
        violet: { bg: 'linear-gradient(135deg, #6d28d9, #8b5cf6)', badge: '#ede9fe' },
    };

    const milestones = [
        { label: 'Attendance Champion (90%+)', current: attendance?.overall_summary?.percentage || 0, target: 90, unit: '%' },
        { label: 'Academic Excellence (85%+)', current: exams?.summary?.overall_percentage || 0, target: 85, unit: '%' },
        { label: 'Homework Completion (80%+)', current: homework?.summary?.completion_pct || 0, target: 80, unit: '%' },
    ];

    return (
        <div className="d-flex flex-column gap-4">
            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-1 d-flex align-items-center gap-2"><Trophy size={18} className="text-warning" /> Earned Achievement Badges</h6>
                <p className="small text-muted mb-3">Badges unlock automatically based on your real attendance, homework, and exam performance records.</p>

                {achievements.length === 0 ? (
                    <div className="p-4 rounded-4 bg-light text-center text-muted small">
                        <Star size={28} className="mb-2 text-warning opacity-75" />
                        <div className="fw-semibold text-dark">No badges unlocked yet</div>
                        <div>Keep attending classes regularly, completing homework on time, and scoring well in exams to earn badges!</div>
                    </div>
                ) : (
                    <div className="row g-3">
                        {achievements.map((b) => {
                            const st = tierStyles[b.tier] || tierStyles.sky;
                            return (
                                <div key={b.key} className="col-md-6 col-xl-4">
                                    <div className="rounded-4 p-4 text-white h-100 shadow-sm" style={{ background: st.bg }}>
                                        <div className="d-flex align-items-center gap-2 mb-2">
                                            <Award size={22} />
                                            <span className="fw-bold">{b.title}</span>
                                        </div>
                                        <div className="small opacity-90">{b.desc}</div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2"><TrendingUp size={18} className="text-primary" /> Performance Milestones Progress</h6>
                <div className="d-flex flex-column gap-3">
                    {milestones.map((m) => {
                        const pct = Math.min(100, Math.round((Number(m.current) / m.target) * 100));
                        return (
                            <div key={m.label}>
                                <div className="d-flex justify-content-between small mb-1">
                                    <span className="fw-semibold text-dark">{m.label}</span>
                                    <span className="fw-bold text-primary">{m.current}{m.unit} / {m.target}{m.unit}</span>
                                </div>
                                <div className="progress" style={{ height: 9 }}>
                                    <div className="progress-bar bg-primary rounded-pill" style={{ width: `${pct}%` }} />
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}

export function LeaveSection({ leaves, student, isParent, accent, onApplyLeave }) {
    const today = new Date().toISOString().slice(0, 10);
    const [leaveType, setLeaveType] = useState('Sick Leave');
    const [startDate, setStartDate] = useState(today);
    const [endDate, setEndDate] = useState(today);
    const [reason, setReason] = useState('');
    const [attachment, setAttachment] = useState(null);
    const [submitting, setSubmitting] = useState(false);

    const summary = leaves?.summary || { total: 0, pending: 0, approved: 0, rejected: 0 };
    const items = leaves?.items || [];

    const calcDays = () => {
        if (!startDate || !endDate || endDate < startDate) return 1;
        const diff = Math.round((new Date(endDate) - new Date(startDate)) / (1000 * 60 * 60 * 24));
        return Math.max(1, diff + 1);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            await onApplyLeave({ leave_type: leaveType, start_date: startDate, end_date: endDate, reason, attachment });
            setReason('');
            setAttachment(null);
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-3">
                <div className="col-6 col-md-3"><KpiStatCard label="Total Requests" value={summary.total} sub="Leave applications" icon={Calendar} iconBg="#e0f2fe" iconColor="#0284c7" /></div>
                <div className="col-6 col-md-3"><KpiStatCard label="Pending Approval" value={summary.pending} sub="Awaiting review" icon={Clock} iconBg="#fef3c7" iconColor="#d97706" /></div>
                <div className="col-6 col-md-3"><KpiStatCard label="Approved Leaves" value={summary.approved} sub="Synced to attendance" icon={CheckCircle2} iconBg="#dcfce7" iconColor="#16a34a" /></div>
                <div className="col-6 col-md-3"><KpiStatCard label="Rejected" value={summary.rejected} sub="Declined requests" icon={AlertCircle} iconBg="#fee2e2" iconColor="#dc2626" /></div>
            </div>

            <div className="row g-4">
                <div className="col-lg-5">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-1">Apply for Student Leave</h6>
                        <div className="text-muted small mb-3">
                            {isParent
                                ? `Submitting leave application as Parent for ${student?.name || 'your child'}`
                                : `Submitting leave application for ${student?.name || 'yourself'}`}
                        </div>

                        <form onSubmit={handleSubmit} className="d-flex flex-column gap-3">
                            <div>
                                <label className="form-label small fw-semibold mb-1">Leave Type</label>
                                <select className="form-select form-select-sm" value={leaveType} onChange={(e) => setLeaveType(e.target.value)}>
                                    <option value="Sick Leave">Sick Leave</option>
                                    <option value="Casual Leave">Casual Leave</option>
                                    <option value="Family Event">Family Function / Event</option>
                                    <option value="Emergency">Emergency Leave</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div className="row g-2">
                                <div className="col-6">
                                    <label className="form-label small fw-semibold mb-1">From Date</label>
                                    <input
                                        type="date"
                                        className="form-control form-control-sm"
                                        value={startDate}
                                        onChange={(e) => {
                                            setStartDate(e.target.value);
                                            if (endDate < e.target.value) setEndDate(e.target.value);
                                        }}
                                        required
                                    />
                                </div>
                                <div className="col-6">
                                    <label className="form-label small fw-semibold mb-1">To Date ({calcDays()} day{calcDays() > 1 ? 's' : ''})</label>
                                    <input
                                        type="date"
                                        className="form-control form-control-sm"
                                        value={endDate}
                                        min={startDate}
                                        onChange={(e) => setEndDate(e.target.value)}
                                        required
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="form-label small fw-semibold mb-1">Reason for Leave *</label>
                                <textarea
                                    className="form-control form-control-sm"
                                    rows={3}
                                    placeholder="Please explain the reason for leave..."
                                    value={reason}
                                    onChange={(e) => setReason(e.target.value)}
                                    required
                                />
                            </div>
                            <div>
                                <label className="form-label small fw-semibold mb-1">Medical / Supporting Document (Optional)</label>
                                <input
                                    type="file"
                                    className="form-control form-control-sm"
                                    onChange={(e) => setAttachment(e.target.files?.[0] || null)}
                                />
                            </div>
                            <button type="submit" disabled={submitting} className="btn btn-sm text-white fw-semibold py-2" style={{ backgroundColor: accent }}>
                                <Send size={14} className="me-1" /> {submitting ? 'Submitting...' : 'Submit Leave Application'}
                            </button>
                        </form>
                    </div>
                </div>

                <div className="col-lg-7">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3">Leave Application History</h6>
                        {items.length === 0 ? (
                            <div className="text-center text-muted py-5 small">No leave applications submitted yet.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2" style={{ maxHeight: 420, overflowY: 'auto' }}>
                                {items.map((l) => (
                                    <div key={l.id} className="p-3 rounded-3 border bg-light-subtle">
                                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="fw-bold text-dark small">{l.leave_type}</span>
                                                <span className="badge bg-light text-secondary border text-uppercase" style={{ fontSize: 10 }}>
                                                    By {l.applied_by_role}
                                                </span>
                                            </div>
                                            <span className={`badge text-uppercase ${
                                                l.status === 'approved'
                                                    ? 'bg-success-subtle text-success'
                                                    : l.status === 'rejected'
                                                      ? 'bg-danger-subtle text-danger'
                                                      : 'bg-warning-subtle text-dark'
                                            }`}>
                                                {l.status}
                                            </span>
                                        </div>
                                        <div className="small fw-semibold text-primary mb-1">
                                            {l.start_date}{l.end_date !== l.start_date ? ` to ${l.end_date}` : ''} • {l.total_days} day{l.total_days > 1 ? 's' : ''}
                                        </div>
                                        <div className="small text-secondary">{l.reason}</div>
                                        {l.attachment_path && (
                                            <a href={l.attachment_path} target="_blank" rel="noreferrer" className="small d-inline-flex align-items-center gap-1 mt-1">
                                                <Paperclip size={12} /> View Attachment
                                            </a>
                                        )}
                                        {l.admin_remarks && (
                                            <div className="mt-2 p-2 rounded-2 bg-white border small text-dark">
                                                <strong>School Remark:</strong> {l.admin_remarks}
                                            </div>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function HolidayCalendarSection({ holidays, selectedMonth, onMonthChange, accent }) {
    const days = holidays?.calendar_days || [];
    const upcoming = holidays?.upcoming || [];
    const allItems = holidays?.items || [];
    const firstDow = days.length > 0 ? days[0].day_of_week : 1;
    const blanks = Array.from({ length: Math.max(0, firstDow - 1) });

    return (
        <div className="d-flex flex-column gap-4">
            <div className="row g-4">
                <div className="col-lg-7">
                    <div className="portal-card p-4 h-100">
                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h6 className="fw-bold text-dark mb-0">School Holiday Calendar — {holidays?.selected_month_label}</h6>
                                <div className="text-muted small">Official school holidays published by administration</div>
                            </div>
                            <input
                                type="month"
                                className="form-control form-control-sm"
                                style={{ maxWidth: 175 }}
                                value={selectedMonth}
                                onChange={(e) => onMonthChange(e.target.value)}
                            />
                        </div>

                        <div className="portal-calendar-grid text-center small fw-bold text-muted mb-2">
                            {['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => <div key={d}>{d}</div>)}
                        </div>
                        <div className="portal-calendar-grid">
                            {blanks.map((_, i) => <div key={`hb-${i}`} />)}
                            {days.map((d) => {
                                const hol = d.holiday;
                                return (
                                    <div
                                        key={d.date}
                                        className="rounded-3 p-2 border d-flex flex-column justify-content-between"
                                        style={{
                                            minHeight: 68,
                                            backgroundColor: hol ? '#fef3c7' : d.is_sunday ? '#f8fafc' : '#fff',
                                            borderColor: d.is_today ? accent : hol ? '#f59e0b' : '#e2e8f0',
                                            borderWidth: d.is_today ? 2 : 1,
                                        }}
                                        title={hol ? `${hol.title} (${hol.holiday_type})` : ''}
                                    >
                                        <span className={`small fw-bold ${d.is_sunday ? 'text-danger' : 'text-dark'}`}>{d.day}</span>
                                        {hol ? (
                                            <span className="fw-semibold text-truncate" style={{ fontSize: 10, color: '#92400e' }}>
                                                {hol.title}
                                            </span>
                                        ) : d.is_sunday ? (
                                            <span className="text-muted" style={{ fontSize: 9.5 }}>Sunday</span>
                                        ) : null}
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                </div>

                <div className="col-lg-5">
                    <div className="portal-card p-4 h-100">
                        <h6 className="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                            <Calendar size={18} className="text-warning" /> Upcoming Holidays ({upcoming.length})
                        </h6>
                        {upcoming.length === 0 ? (
                            <div className="text-muted small py-4 text-center">No upcoming school holidays scheduled yet.</div>
                        ) : (
                            <div className="d-flex flex-column gap-2" style={{ maxHeight: 380, overflowY: 'auto' }}>
                                {upcoming.map((h) => (
                                    <div key={h.id} className="p-3 rounded-3 border bg-warning-subtle bg-opacity-25">
                                        <div className="d-flex justify-content-between align-items-center mb-1">
                                            <span className="fw-bold text-dark small">{h.title}</span>
                                            <span className="badge bg-warning-subtle text-dark">{h.holiday_type}</span>
                                        </div>
                                        <div className="small fw-semibold text-primary">
                                            {h.start_date}{h.end_date && h.end_date !== h.start_date ? ` to ${h.end_date}` : ''} ({h.total_days} day{h.total_days > 1 ? 's' : ''})
                                        </div>
                                        {h.description && <div className="small text-secondary mt-1">{h.description}</div>}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>

            <div className="portal-card p-4">
                <h6 className="fw-bold text-dark mb-3">All Session Holidays ({allItems.length})</h6>
                {allItems.length === 0 ? (
                    <div className="text-muted small py-2">No holidays published by school administration yet.</div>
                ) : (
                    <div className="table-responsive">
                        <table className="table table-sm align-middle small mb-0">
                            <thead className="table-light">
                                <tr><th>Holiday</th><th>Type</th><th>Start Date</th><th>End Date</th><th>Days</th><th>Details</th></tr>
                            </thead>
                            <tbody>
                                {allItems.map((h) => (
                                    <tr key={h.id}>
                                        <td className="fw-bold text-dark">{h.title}</td>
                                        <td><span className="badge bg-warning-subtle text-dark">{h.holiday_type}</span></td>
                                        <td>{h.start_date}</td>
                                        <td>{h.end_date}</td>
                                        <td>{h.total_days}</td>
                                        <td className="text-secondary">{h.description || '-'}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </div>
    );
}


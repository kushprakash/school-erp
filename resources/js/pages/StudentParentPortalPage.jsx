import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    Award,
    Bell,
    BookOpen,
    CalendarCheck,
    CreditCard,
    GraduationCap,
    LogOut,
    User,
} from 'lucide-react';
import { apiRequest } from '../services/api';

export default function StudentParentPortalPage() {
    const navigate = useNavigate();
    const [loading, setLoading] = useState(true);
    const [me, setMe] = useState(null);
    const [dashboard, setDashboard] = useState(null);
    const [selectedStudentId, setSelectedStudentId] = useState('');
    const [activeTab, setActiveTab] = useState('homework');
    const [error, setError] = useState('');

    const getPortalHeaders = () => {
        const token = localStorage.getItem('enexa_portal_token') || '';
        const code = localStorage.getItem('enexa_portal_school_code') || '';
        const headers = {};
        if (token) headers['Authorization'] = `Bearer ${token}`;
        if (code) headers['X-School-Code'] = code;
        return headers;
    };

    const loadDashboard = async (studentId = '') => {
        try {
            const qs = studentId ? `?student_id=${encodeURIComponent(studentId)}` : '';
            const res = await apiRequest(`/api/portal/dashboard${qs}`, {
                headers: getPortalHeaders(),
            });
            setDashboard(res);
            if (res?.active_student?.id) {
                setSelectedStudentId(String(res.active_student.id));
            }
        } catch (err) {
            setError(err.message || 'Unable to load portal data.');
        }
    };

    useEffect(() => {
        apiRequest('/api/portal/me', { headers: getPortalHeaders() })
            .then(async (res) => {
                setMe(res);
                await loadDashboard();
            })
            .catch(() => {
                const code = localStorage.getItem('enexa_portal_school_code') || '';
                navigate(code ? `/school?school_code=${code}` : '/school');
            })
            .finally(() => setLoading(false));
    }, []);

    const handleStudentChange = async (nextId) => {
        setSelectedStudentId(nextId);
        await loadDashboard(nextId);
    };

    const handleLogout = async () => {
        try {
            await apiRequest('/api/portal/logout', { method: 'POST', headers: getPortalHeaders() });
        } catch {
            // Ignore logout API error
        }
        const code = me?.school?.school_code || localStorage.getItem('enexa_portal_school_code') || '';
        localStorage.removeItem('enexa_portal_token');
        navigate(code ? `/school?school_code=${code}` : '/school');
    };

    if (loading) {
        return <div className="min-vh-100 d-flex align-items-center justify-content-center text-muted">Loading Portal...</div>;
    }

    const school = me?.school || {};
    const accent = school.theme_color || '#0ea5e9';
    const students = dashboard?.students || me?.students || [];
    const activeStudent = dashboard?.active_student || students[0] || {};
    const att = dashboard?.attendance?.summary || { total: 0, present: 0, absent: 0, late: 0 };
    const fee = dashboard?.fees?.summary || { total_fee: 0, total_paid: 0, total_due: 0 };

    return (
        <div className="min-vh-100" style={{ backgroundColor: '#f8fafc' }}>
            {/* Header */}
            <nav className="bg-white border-bottom py-3 px-3 px-md-4 sticky-top">
                <div className="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div className="d-flex align-items-center gap-3">
                        {school.logo ? (
                            <img src={school.logo} alt={school.school_name} style={{ height: 40, objectFit: 'contain' }} className="rounded" />
                        ) : (
                            <div className="rounded-3 d-flex align-items-center justify-content-center text-white" style={{ width: 40, height: 40, backgroundColor: accent }}>
                                <GraduationCap size={20} />
                            </div>
                        )}
                        <div>
                            <div className="fw-bold text-dark">{school.school_name || 'School Portal'}</div>
                            <div className="small text-muted">
                                <span className="badge text-white me-2" style={{ backgroundColor: accent }}>
                                    {me?.role === 'parent' ? 'Parent Portal' : 'Student Portal'}
                                </span>
                                Welcome, <strong>{me?.user?.name}</strong>
                            </div>
                        </div>
                    </div>

                    <div className="d-flex align-items-center gap-2">
                        {me?.role === 'parent' && students.length > 0 && (
                            <select
                                className="form-select form-select-sm"
                                style={{ minWidth: 200 }}
                                value={selectedStudentId}
                                onChange={(e) => handleStudentChange(e.target.value)}
                            >
                                {students.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.name} ({s.class_name}{s.section_name ? ` - ${s.section_name}` : ''})
                                    </option>
                                ))}
                            </select>
                        )}
                        <button type="button" onClick={handleLogout} className="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                            <LogOut size={14} /> Logout
                        </button>
                    </div>
                </div>
            </nav>

            <div className="container-fluid p-3 p-md-4" style={{ maxWidth: 1280 }}>
                {error && <div className="alert alert-danger py-2 small">{error}</div>}

                {/* Student Summary Cards */}
                <div className="row g-3 mb-4">
                    <div className="col-md-3">
                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm">
                            <div className="small text-muted fw-bold mb-1 d-flex align-items-center gap-1"><User size={14} /> STUDENT</div>
                            <div className="fw-bold text-dark fs-6">{activeStudent.name || '-'}</div>
                            <div className="small text-muted">
                                Class: <strong>{activeStudent.class_name}</strong> {activeStudent.section_name ? `(${activeStudent.section_name})` : ''} • Adm: {activeStudent.admission_no}
                            </div>
                        </div>
                    </div>
                    <div className="col-md-3">
                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm">
                            <div className="small text-muted fw-bold mb-1 d-flex align-items-center gap-1"><CalendarCheck size={14} /> ATTENDANCE (LAST 30)</div>
                            <div className="fw-bold text-success fs-5">{att.present} Present</div>
                            <div className="small text-muted">Absent: {att.absent} • Late: {att.late}</div>
                        </div>
                    </div>
                    <div className="col-md-3">
                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm">
                            <div className="small text-muted fw-bold mb-1 d-flex align-items-center gap-1"><CreditCard size={14} /> FEE DUE</div>
                            <div className="fw-bold text-danger fs-5">₹{Number(fee.total_due || 0).toLocaleString('en-IN')}</div>
                            <div className="small text-muted">Paid: ₹{Number(fee.total_paid || 0).toLocaleString('en-IN')}</div>
                        </div>
                    </div>
                    <div className="col-md-3">
                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm">
                            <div className="small text-muted fw-bold mb-1 d-flex align-items-center gap-1"><BookOpen size={14} /> HOMEWORK &amp; NOTICES</div>
                            <div className="fw-bold text-primary fs-5">{(dashboard?.homeworks || []).length} Homeworks</div>
                            <div className="small text-muted">{(dashboard?.notices || []).length} School Notices</div>
                        </div>
                    </div>
                </div>

                {/* Portal Tabs */}
                <div className="d-flex flex-wrap gap-2 mb-3">
                    {[
                        { id: 'homework', label: 'Daily Homework', icon: BookOpen },
                        { id: 'attendance', label: 'Attendance', icon: CalendarCheck },
                        { id: 'fees', label: 'Fees & Receipts', icon: CreditCard },
                        { id: 'marks', label: 'Exam Results', icon: Award },
                        { id: 'notices', label: 'Notices', icon: Bell },
                    ].map((t) => {
                        const Icon = t.icon;
                        const active = activeTab === t.id;
                        return (
                            <button
                                key={t.id}
                                type="button"
                                onClick={() => setActiveTab(t.id)}
                                className={`btn btn-sm rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 ${
                                    active ? 'text-white' : 'bg-white border text-secondary'
                                }`}
                                style={active ? { backgroundColor: accent, borderColor: accent } : {}}
                            >
                                <Icon size={14} /> {t.label}
                            </button>
                        );
                    })}
                </div>

                {/* Tab Content */}
                <div className="bg-white border rounded-4 p-4 shadow-sm">
                    {activeTab === 'homework' && (
                        <div className="row g-3">
                            {(dashboard?.homeworks || []).length === 0 ? (
                                <div className="text-center text-muted py-4 small">No homework assigned for your class yet.</div>
                            ) : (
                                dashboard.homeworks.map((hw) => (
                                    <div key={hw.id} className="col-md-6">
                                        <div className="border rounded-3 p-3 h-100">
                                            <div className="d-flex justify-content-between mb-1">
                                                <span className="badge text-white" style={{ backgroundColor: accent }}>{hw.subject}</span>
                                                <span className="small text-muted">{hw.homework_date}</span>
                                            </div>
                                            <div className="fw-bold text-dark">{hw.title}</div>
                                            <div className="small text-secondary mt-1">{hw.description}</div>
                                            {hw.submission_date && (
                                                <div className="small text-danger mt-2 fw-semibold">Due: {hw.submission_date}</div>
                                            )}
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    )}

                    {activeTab === 'attendance' && (
                        <div className="table-responsive">
                            <table className="table table-sm align-middle small mb-0">
                                <thead className="table-light">
                                    <tr><th>Date</th><th>Status</th><th>Remarks</th></tr>
                                </thead>
                                <tbody>
                                    {(dashboard?.attendance?.logs || []).length === 0 ? (
                                        <tr><td colSpan={3} className="text-center text-muted py-3">No attendance records found.</td></tr>
                                    ) : (
                                        dashboard.attendance.logs.map((a) => (
                                            <tr key={a.id}>
                                                <td>{a.attendance_date}</td>
                                                <td>
                                                    <span className={`badge text-uppercase ${a.status === 'present' ? 'bg-success-subtle text-success' : a.status === 'absent' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning'}`}>
                                                        {a.status}
                                                    </span>
                                                </td>
                                                <td>{a.remarks || '-'}</td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    )}

                    {activeTab === 'fees' && (
                        <div className="table-responsive">
                            <table className="table table-sm align-middle small mb-0">
                                <thead className="table-light">
                                    <tr><th>Receipt No</th><th>Date</th><th>Mode</th><th>Amount</th></tr>
                                </thead>
                                <tbody>
                                    {(dashboard?.fees?.payments || []).length === 0 ? (
                                        <tr><td colSpan={4} className="text-center text-muted py-3">No fee payments recorded yet.</td></tr>
                                    ) : (
                                        dashboard.fees.payments.map((p) => (
                                            <tr key={p.id}>
                                                <td className="fw-semibold">{p.receipt_no}</td>
                                                <td>{p.payment_date}</td>
                                                <td className="text-uppercase">{p.payment_mode}</td>
                                                <td className="fw-bold text-success">₹{Number(p.total_amount || 0).toLocaleString('en-IN')}</td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    )}

                    {activeTab === 'marks' && (
                        <div className="table-responsive">
                            <table className="table table-sm align-middle small mb-0">
                                <thead className="table-light">
                                    <tr><th>Exam</th><th>Subject</th><th>Marks</th><th>Grade</th></tr>
                                </thead>
                                <tbody>
                                    {(dashboard?.marks || []).length === 0 ? (
                                        <tr><td colSpan={4} className="text-center text-muted py-3">No exam results published yet.</td></tr>
                                    ) : (
                                        dashboard.marks.map((m) => (
                                            <tr key={m.id}>
                                                <td className="fw-semibold">{m.exam}</td>
                                                <td>{m.subject}</td>
                                                <td>{m.marks_obtained} / {m.max_marks}</td>
                                                <td><span className="badge bg-primary-subtle text-primary">{m.grade || '-'}</span></td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    )}

                    {activeTab === 'notices' && (
                        <div className="row g-3">
                            {(dashboard?.notices || []).length === 0 ? (
                                <div className="text-center text-muted py-4 small">No notices published yet.</div>
                            ) : (
                                dashboard.notices.map((n) => (
                                    <div key={n.id} className="col-md-6">
                                        <div className="border rounded-3 p-3 h-100">
                                            <div className="fw-bold text-dark">{n.title}</div>
                                            <div className="small text-secondary mt-1">{n.description}</div>
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

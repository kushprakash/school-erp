import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function AttendanceReportsPage() {
    const [month, setMonth] = useState(new Date().toISOString().slice(0, 7));
    const [data, setData] = useState(null);

    const loadData = async (m = month) => {
        const res = await apiRequest(`/api/school/attendance/reports?month=${m}`);
        setData(res);
    };

    useEffect(() => {
        loadData();
    }, []);

    const summary = data?.summary || {};

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Attendance Reports</h6>
                <input type="month" className="form-control form-control-sm" style={{ width: '170px' }} value={month} onChange={(e) => { setMonth(e.target.value); loadData(e.target.value); }} />
            </div>
            <div className="row g-3 mb-4">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">STUDENT PRESENT</div><div className="erp-kpi-value text-success">{summary.student_present ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">STUDENT ABSENT</div><div className="erp-kpi-value text-danger">{summary.student_absent ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TEACHER PRESENT</div><div className="erp-kpi-value text-info">{summary.teacher_present ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">STAFF PRESENT</div><div className="erp-kpi-value text-primary">{summary.staff_present ?? 0}</div></div></div>
            </div>
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>STUDENT</th><th>DATE</th><th>STATUS</th><th>REMARKS</th></tr></thead>
                <tbody>
                    {(data?.recent || []).map((r) => (
                        <tr key={r.id}>
                            <td className="fw-semibold">{r.student?.name || `#${r.student_id}`}</td>
                            <td>{r.attendance_date}</td>
                            <td><span className={`badge ${r.status === 'present' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'}`}>{r.status}</span></td>
                            <td className="text-muted small">{r.remarks || '—'}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


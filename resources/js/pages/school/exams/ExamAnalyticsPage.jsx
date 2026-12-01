import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function ExamAnalyticsPage() {
    const [data, setData] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/exams/analytics').then(setData);
    }, []);

    return (
        <div className="erp-section-card">
            <div className="pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Exam Performance Analytics</h6>
            </div>
            <div className="row g-3 mb-4">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">EVALUATED</div><div className="erp-kpi-value">{data?.total_evaluated ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">PASSED</div><div className="erp-kpi-value text-success">{data?.passed ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">FAILED</div><div className="erp-kpi-value text-danger">{data?.failed ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">AVG PERCENTAGE</div><div className="erp-kpi-value text-info">{data?.avg_percentage ?? 0}%</div></div></div>
            </div>
            <h6 className="fw-bold small text-muted text-uppercase mb-2">Top 10 Performers</h6>
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>#</th><th>STUDENT</th><th>EXAM</th><th>PERCENTAGE</th><th>GRADE</th></tr></thead>
                <tbody>
                    {(data?.toppers || []).map((t, idx) => (
                        <tr key={t.id}>
                            <td className="fw-bold">#{idx + 1}</td>
                            <td className="fw-semibold">{t.student?.name || `#${t.student_id}`}</td>
                            <td>{t.exam?.name || '—'}</td>
                            <td className="fw-bold text-success">{t.percentage}%</td>
                            <td><span className="badge bg-info-subtle text-info">{t.grade}</span></td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


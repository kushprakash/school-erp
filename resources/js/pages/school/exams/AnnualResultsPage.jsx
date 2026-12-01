import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function AnnualResultsPage() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/exams/annual')
            .then((res) => setItems(res.items || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Annual Compiled Results</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Consolidated annual performance &amp; promotion status</div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>STUDENT</th><th>CLASS</th><th>TOTAL MARKS</th><th>OBTAINED</th><th>%</th><th>GRADE</th><th>STATUS</th></tr></thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={7} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={7} className="text-center py-4 text-muted">No annual results compiled yet.</td></tr>
                        ) : items.map((r) => (
                            <tr key={r.id}>
                                <td className="fw-bold">{r.student?.name || `#${r.student_id}`}</td>
                                <td>{r.school_class?.name || '—'}</td>
                                <td>{r.total_marks}</td>
                                <td>{r.obtained_marks}</td>
                                <td className="fw-bold">{r.percentage}%</td>
                                <td><span className="badge bg-info-subtle text-info">{r.grade}</span></td>
                                <td><span className="badge bg-success-subtle text-success">{r.status || 'published'}</span></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


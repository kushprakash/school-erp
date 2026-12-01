import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function OnlineTestResultsPage() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/lms/online-test-results')
            .then((res) => setItems(res.items || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>CBT Result Analysis</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Student online test attempts, scores, and ranks</div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>TEST</th><th>STUDENT</th><th>SCORE</th><th>RANK</th><th>STATUS</th></tr></thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No test attempts recorded yet.</td></tr>
                        ) : items.map((a) => (
                            <tr key={a.id}>
                                <td className="fw-bold">{a.test?.title || `#${a.online_test_id}`}</td>
                                <td>{a.student?.name || `#${a.student_id}`}</td>
                                <td className="fw-bold text-success">{a.score ?? a.obtained_marks ?? 0}</td>
                                <td>#{a.rank || '-'}</td>
                                <td><span className="badge bg-info-subtle text-info">{a.status || 'completed'}</span></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


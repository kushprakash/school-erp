import React, { useEffect, useState } from 'react';
import { CheckCircle } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function HomeworkSubmissionsPage({ mode = 'submission' }) {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/lms/homework-submissions');
            setItems(res.items || []);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleReview = async (id, status) => {
        const res = await apiRequest(`/api/school/lms/homework-submissions/${id}/review`, {
            method: 'POST',
            body: JSON.stringify({ status }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                    {mode === 'review' ? 'Homework Review' : mode === 'reports' ? 'Homework Reports' : 'Homework Submissions'}
                </h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Track and review student homework submissions</div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>HOMEWORK</th><th>STUDENT</th><th>SUBMITTED AT</th><th>STATUS</th><th className="text-end">REVIEW</th></tr></thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No submissions found.</td></tr>
                        ) : items.map((s) => (
                            <tr key={s.id}>
                                <td className="fw-bold">{s.homework?.title || `#${s.homework_id}`}</td>
                                <td>{s.student?.name || `#${s.student_id}`}</td>
                                <td>{s.created_at ? new Date(s.created_at).toLocaleDateString() : '—'}</td>
                                <td><span className={`badge ${s.status === 'reviewed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{s.status || 'submitted'}</span></td>
                                <td className="text-end">
                                    <button type="button" onClick={() => handleReview(s.id, 'reviewed')} className="btn btn-sm btn-light border text-success">
                                        <CheckCircle size={13} /> Mark Reviewed
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


import React, { useEffect, useState } from 'react';
import { CheckCircle2, Paperclip, XCircle } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentLeavesPage() {
    const [items, setItems] = useState([]);
    const [summary, setSummary] = useState({ pending: 0, approved: 0, rejected: 0 });
    const [filter, setFilter] = useState('all');
    const [loading, setLoading] = useState(true);
    const [reviewId, setReviewId] = useState(null);
    const [remarks, setRemarks] = useState('');
    const [feedback, setFeedback] = useState(null);
    const [saving, setSaving] = useState(false);

    const loadLeaves = async (statusFilter = filter) => {
        setLoading(true);
        try {
            const qs = statusFilter !== 'all' ? `?status=${statusFilter}` : '';
            const res = await apiRequest(`/api/school/attendance/student-leaves${qs}`);
            setItems(res.items || []);
            setSummary(res.summary || { pending: 0, approved: 0, rejected: 0 });
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadLeaves(filter);
    }, [filter]);

    const handleReview = async (id, status) => {
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest(`/api/school/attendance/student-leaves/${id}/review`, {
                method: 'POST',
                body: JSON.stringify({ status, admin_remarks: remarks }),
            });
            setFeedback({ type: 'success', text: res.message });
            setReviewId(null);
            setRemarks('');
            await loadLeaves(filter);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Leave Requests</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>
                        Review, approve, or reject leave applications submitted by students &amp; parents
                    </div>
                </div>
                <div className="d-flex flex-wrap gap-2">
                    {[
                        { id: 'all', label: `All (${summary.pending + summary.approved + summary.rejected})` },
                        { id: 'pending', label: `Pending (${summary.pending})` },
                        { id: 'approved', label: `Approved (${summary.approved})` },
                        { id: 'rejected', label: `Rejected (${summary.rejected})` },
                    ].map((tab) => (
                        <button
                            key={tab.id}
                            type="button"
                            onClick={() => setFilter(tab.id)}
                            className={`btn btn-sm ${filter === tab.id ? 'btn-erp-cyan' : 'btn-light border text-secondary'}`}
                        >
                            {tab.label}
                        </button>
                    ))}
                </div>
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            {loading ? (
                <div className="text-muted small py-4 text-center">Loading leave requests...</div>
            ) : items.length === 0 ? (
                <div className="text-muted small py-4 text-center">No student leave requests found.</div>
            ) : (
                <div className="table-responsive">
                    <table className="table table-modern align-middle small">
                        <thead>
                            <tr>
                                <th>STUDENT</th>
                                <th>APPLIED BY</th>
                                <th>TYPE &amp; DATES</th>
                                <th>REASON</th>
                                <th>STATUS</th>
                                <th className="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.map((item) => (
                                <React.Fragment key={item.id}>
                                    <tr>
                                        <td>
                                            <div className="fw-bold text-dark">{item.student_name}</div>
                                            <div className="text-muted" style={{ fontSize: '11px' }}>
                                                {item.class_name}{item.section_name ? `-${item.section_name}` : ''} • {item.admission_no}
                                            </div>
                                        </td>
                                        <td>
                                            <span className="badge bg-light text-dark border text-uppercase me-1">{item.applied_by_role}</span>
                                            <div className="text-muted" style={{ fontSize: '11px' }}>{item.applied_by_name}</div>
                                        </td>
                                        <td>
                                            <div className="fw-semibold text-dark">{item.leave_type}</div>
                                            <div className="text-muted" style={{ fontSize: '11px' }}>
                                                {item.start_date} to {item.end_date} ({item.total_days} day{item.total_days > 1 ? 's' : ''})
                                            </div>
                                        </td>
                                        <td style={{ maxWidth: 260 }}>
                                            <div>{item.reason}</div>
                                            {item.attachment_path && (
                                                <a href={item.attachment_path} target="_blank" rel="noreferrer" className="d-inline-flex align-items-center gap-1 text-primary mt-1">
                                                    <Paperclip size={12} /> Attachment
                                                </a>
                                            )}
                                            {item.admin_remarks && (
                                                <div className="text-secondary mt-1" style={{ fontSize: '11px' }}>
                                                    <strong>Remark:</strong> {item.admin_remarks}
                                                </div>
                                            )}
                                        </td>
                                        <td>
                                            <span className={`badge text-uppercase ${
                                                item.status === 'approved'
                                                    ? 'bg-success-subtle text-success'
                                                    : item.status === 'rejected'
                                                      ? 'bg-danger-subtle text-danger'
                                                      : 'bg-warning-subtle text-dark'
                                            }`}>
                                                {item.status}
                                            </span>
                                        </td>
                                        <td className="text-end">
                                            {item.status === 'pending' ? (
                                                <button
                                                    type="button"
                                                    onClick={() => { setReviewId(reviewId === item.id ? null : item.id); setRemarks(''); }}
                                                    className="btn btn-sm btn-outline-primary"
                                                >
                                                    Review
                                                </button>
                                            ) : (
                                                <span className="text-muted" style={{ fontSize: '11px' }}>Reviewed</span>
                                            )}
                                        </td>
                                    </tr>
                                    {reviewId === item.id && (
                                        <tr>
                                            <td colSpan={6} className="bg-light p-3">
                                                <div className="d-flex flex-wrap align-items-center gap-2">
                                                    <input
                                                        type="text"
                                                        className="form-control form-control-sm flex-grow-1"
                                                        placeholder="Optional remarks for student/parent..."
                                                        value={remarks}
                                                        onChange={(e) => setRemarks(e.target.value)}
                                                    />
                                                    <button
                                                        type="button"
                                                        disabled={saving}
                                                        onClick={() => handleReview(item.id, 'approved')}
                                                        className="btn btn-sm btn-success d-inline-flex align-items-center gap-1"
                                                    >
                                                        <CheckCircle2 size={14} /> Approve (Syncs Leave Attendance)
                                                    </button>
                                                    <button
                                                        type="button"
                                                        disabled={saving}
                                                        onClick={() => handleReview(item.id, 'rejected')}
                                                        className="btn btn-sm btn-danger d-inline-flex align-items-center gap-1"
                                                    >
                                                        <XCircle size={14} /> Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    )}
                                </React.Fragment>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </div>
    );
}


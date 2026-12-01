import React, { useEffect, useState } from 'react';
import { CheckCircle } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function LibraryFinesPage() {
    const [items, setItems] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/library/fines');
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const payFine = async (id) => {
        const res = await apiRequest(`/api/school/library/fines/${id}`, { method: 'PUT' });
        setFeedback({ type: 'success', text: res.message });
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom"><h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Library Fine Management</h6></div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>BOOK</th><th>STUDENT</th><th>AMOUNT</th><th>STATUS</th><th className="text-end">ACTION</th></tr></thead>
                    <tbody>
                        {items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No library fines recorded.</td></tr>
                        ) : items.map((f) => (
                            <tr key={f.id}>
                                <td className="fw-bold">{f.book_issue?.book?.title || 'Book'}</td>
                                <td>{f.book_issue?.student?.name || 'Student'}</td>
                                <td className="fw-bold text-danger">₹{f.amount}</td>
                                <td><span className={`badge ${f.status === 'paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{f.status || 'unpaid'}</span></td>
                                <td className="text-end">
                                    {f.status !== 'paid' && (
                                        <button type="button" onClick={() => payFine(f.id)} className="btn btn-sm btn-light border text-success">
                                            <CheckCircle size={13} /> Mark Paid
                                        </button>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

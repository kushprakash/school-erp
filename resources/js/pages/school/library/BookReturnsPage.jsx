import React, { useEffect, useState } from 'react';
import { RotateCcw } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function BookReturnsPage() {
    const [items, setItems] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/library/returns');
        setItems((res.items || []).filter((i) => i.status === 'issued'));
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleReturn = async (issueId) => {
        const res = await apiRequest('/api/school/library/returns', {
            method: 'POST',
            body: JSON.stringify({ issue_id: issueId }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom"><h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Return Book</h6></div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>BOOK</th><th>STUDENT</th><th>ISSUE DATE</th><th>DUE DATE</th><th className="text-end">ACTION</th></tr></thead>
                    <tbody>
                        {items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No pending issued books to return.</td></tr>
                        ) : items.map((i) => (
                            <tr key={i.id}>
                                <td className="fw-bold">{i.book?.title || `#${i.book_id}`}</td>
                                <td>{i.student?.name || `#${i.student_id}`}</td>
                                <td>{i.issue_date}</td>
                                <td>{i.due_date}</td>
                                <td className="text-end">
                                    <button type="button" onClick={() => handleReturn(i.id)} className="btn btn-sm btn-erp-cyan">
                                        <RotateCcw size={13} /> Return Book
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


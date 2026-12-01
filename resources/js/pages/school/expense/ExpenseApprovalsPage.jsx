import React, { useEffect, useState } from 'react';
import { Check, X } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ExpenseApprovalsPage() {
    const [items, setItems] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/expense/approvals');
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const updateStatus = async (id, status) => {
        const res = await apiRequest(`/api/school/expense/approvals/${id}`, {
            method: 'PUT',
            body: JSON.stringify({ status }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom"><h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Expense Approvals</h6></div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>TITLE</th><th>CATEGORY</th><th>AMOUNT</th><th>DATE</th><th>STATUS</th><th className="text-end">APPROVE</th></tr></thead>
                    <tbody>
                        {items.map((e) => (
                            <tr key={e.id}>
                                <td className="fw-bold">{e.title}</td>
                                <td>{e.category?.name || '—'}</td>
                                <td className="fw-bold text-danger">₹{e.amount}</td>
                                <td>{e.expense_date}</td>
                                <td><span className={`badge ${e.status === 'approved' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{e.status || 'pending'}</span></td>
                                <td className="text-end">
                                    <button type="button" onClick={() => updateStatus(e.id, 'approved')} className="btn btn-sm btn-light text-success border me-1"><Check size={13} /></button>
                                    <button type="button" onClick={() => updateStatus(e.id, 'rejected')} className="btn btn-sm btn-light text-danger border"><X size={13} /></button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


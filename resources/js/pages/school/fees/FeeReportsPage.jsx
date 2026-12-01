import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function FeeReportsPage() {
    const [data, setData] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/fees/reports').then(setData);
    }, []);

    const summary = data?.summary || {};

    return (
        <div className="erp-section-card">
            <div className="pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Fee Collection Reports</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Financial summary of collections, discounts, and refunds</div>
            </div>
            <div className="row g-3 mb-4">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL COLLECTED</div><div className="erp-kpi-value text-success">₹{Number(summary.total_collected || 0).toLocaleString('en-IN')}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL REFUNDED</div><div className="erp-kpi-value text-danger">₹{Number(summary.total_refunded || 0).toLocaleString('en-IN')}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">NET COLLECTION</div><div className="erp-kpi-value text-info">₹{Number(summary.net_collection || 0).toLocaleString('en-IN')}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL RECEIPTS</div><div className="erp-kpi-value">{summary.receipt_count || 0}</div></div></div>
            </div>
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>RECEIPT</th><th>STUDENT</th><th>DATE</th><th>MODE</th><th className="text-end">AMOUNT</th></tr></thead>
                <tbody>
                    {(data?.collections || []).map((c) => (
                        <tr key={c.id}>
                            <td className="fw-bold">{c.receipt_no || `#${c.id}`}</td>
                            <td>{c.student?.name || `#${c.student_id}`}</td>
                            <td>{c.payment_date || '—'}</td>
                            <td>{c.payment_mode || 'Cash'}</td>
                            <td className="text-end fw-bold text-success">₹{c.total_amount}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


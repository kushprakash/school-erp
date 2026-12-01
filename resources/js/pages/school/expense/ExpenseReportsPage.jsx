import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function ExpenseReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/expense/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Office Expense Reports</h6>
            <div className="row g-3 mb-4">
                <div className="col-md-4"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL EXPENSES</div><div className="erp-kpi-value text-danger">₹{Number(data?.total_expense || 0).toLocaleString('en-IN')}</div></div></div>
                <div className="col-md-4"><div className="erp-kpi-card"><div className="erp-kpi-label">APPROVED EXPENSES</div><div className="erp-kpi-value text-success">₹{Number(data?.approved_expense || 0).toLocaleString('en-IN')}</div></div></div>
                <div className="col-md-4"><div className="erp-kpi-card"><div className="erp-kpi-label">PENDING APPROVALS</div><div className="erp-kpi-value text-warning">{data?.pending_count ?? 0}</div></div></div>
            </div>
        </div>
    );
}


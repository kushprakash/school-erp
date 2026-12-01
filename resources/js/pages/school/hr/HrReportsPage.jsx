import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function HrReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/hr/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>HR &amp; Payroll Reports</h6>
            <div className="row g-3">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL EMPLOYEES</div><div className="erp-kpi-value">{data?.total_employees ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">ACTIVE STAFF</div><div className="erp-kpi-value text-success">{data?.active_employees ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">PENDING LEAVES</div><div className="erp-kpi-value text-warning">{data?.pending_leaves ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">PAYROLL PAID</div><div className="erp-kpi-value text-info">₹{Number(data?.total_payroll_paid || 0).toLocaleString('en-IN')}</div></div></div>
            </div>
        </div>
    );
}


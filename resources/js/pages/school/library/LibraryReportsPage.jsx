import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function LibraryReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/library/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Library Reports</h6>
            <div className="row g-3">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL BOOKS</div><div className="erp-kpi-value">{data?.total_books ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">CURRENTLY ISSUED</div><div className="erp-kpi-value text-warning">{data?.issued_books ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">RETURNED</div><div className="erp-kpi-value text-success">{data?.returned_books ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL FINES</div><div className="erp-kpi-value text-danger">₹{Number(data?.total_fines || 0).toLocaleString('en-IN')}</div></div></div>
            </div>
        </div>
    );
}


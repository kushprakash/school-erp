import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function TransportReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/transport/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Transport Summary Reports</h6>
            <div className="row g-3">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">ROUTES</div><div className="erp-kpi-value">{data?.total_routes ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">VEHICLES</div><div className="erp-kpi-value text-info">{data?.total_vehicles ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">DRIVERS</div><div className="erp-kpi-value text-success">{data?.total_drivers ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">ASSIGNED STUDENTS</div><div className="erp-kpi-value text-primary">{data?.assigned_students ?? 0}</div></div></div>
            </div>
        </div>
    );
}


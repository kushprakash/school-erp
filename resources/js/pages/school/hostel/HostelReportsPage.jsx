import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function HostelReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/hostel/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Hostel Summary Reports</h6>
            <div className="row g-3">
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">HOSTELS</div><div className="erp-kpi-value">{data?.total_hostels ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">ROOMS</div><div className="erp-kpi-value text-info">{data?.total_rooms ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">BEDS</div><div className="erp-kpi-value text-success">{data?.total_beds ?? 0}</div></div></div>
                <div className="col-md-3"><div className="erp-kpi-card"><div className="erp-kpi-label">ALLOCATED STUDENTS</div><div className="erp-kpi-value text-primary">{data?.allocated_students ?? 0}</div></div></div>
            </div>
        </div>
    );
}


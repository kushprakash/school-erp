import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function FrontOfficeReportsPage() {
    const [stats, setStats] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/front-office/reports')
            .then(setStats)
            .finally(() => setLoading(false));
    }, []);

    const cards = [
        { label: 'Total Enquiries', value: stats?.totalEnquiries ?? 0, color: '#0284c7', bg: '#ecfeff' },
        { label: 'Visitor Book Entries', value: stats?.totalVisitors ?? 0, color: '#4f46e5', bg: '#eef2ff' },
        { label: 'Phone Call Logs', value: stats?.totalCallLogs ?? 0, color: '#059669', bg: '#ecfdf5' },
        { label: 'Complaints Logged', value: stats?.totalComplaints ?? 0, color: '#dc2626', bg: '#fef2f2' },
        { label: 'Gate Passes Issued', value: stats?.totalGatePasses ?? 0, color: '#d97706', bg: '#fffbeb' },
        { label: 'Postal Receives', value: stats?.totalPostalReceives ?? 0, color: '#7c3aed', bg: '#f5f3ff' },
        { label: 'Postal Dispatches', value: stats?.totalPostalDispatches ?? 0, color: '#0f766e', bg: '#f0fdfa' },
    ];

    return (
        <div className="erp-section-card">
            <div className="pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Front Office Summary Reports</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Live branch-level front desk activity metrics</div>
            </div>
            {loading ? (
                <div className="text-muted py-4 text-center">Loading reports...</div>
            ) : (
                <div className="row g-3">
                    {cards.map((c) => (
                        <div key={c.label} className="col-md-4 col-xl-3">
                            <div className="erp-kpi-card">
                                <div className="erp-kpi-label">{c.label.toUpperCase()}</div>
                                <div className="erp-kpi-value" style={{ color: c.color }}>{c.value}</div>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}


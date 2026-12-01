import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function InventoryReportsPage() {
    const [data, setData] = useState(null);
    useEffect(() => {
        apiRequest('/api/school/inventory/reports').then(setData);
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Inventory Stock Reports</h6>
            <div className="row g-3 mb-4">
                <div className="col-md-6"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL ITEMS</div><div className="erp-kpi-value">{data?.total_items ?? 0}</div></div></div>
                <div className="col-md-6"><div className="erp-kpi-card"><div className="erp-kpi-label">TOTAL PURCHASES</div><div className="erp-kpi-value text-success">₹{Number(data?.total_purchases || 0).toLocaleString('en-IN')}</div></div></div>
            </div>
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>ITEM</th><th>CATEGORY</th><th>UNIT</th><th>AVAILABLE STOCK</th></tr></thead>
                <tbody>
                    {(data?.items || []).map((i) => (
                        <tr key={i.id}><td className="fw-bold">{i.name}</td><td>{i.category?.name || '—'}</td><td>{i.unit || 'Pcs'}</td><td className="fw-bold">{i.quantity ?? 0}</td></tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


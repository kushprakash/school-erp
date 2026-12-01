import React, { useEffect, useState } from 'react';
import { RefreshCw } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function BiometricPage() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/attendance/biometric');
            setItems(res.items || []);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData();
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Biometric Attendance Logs</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Synced device punch logs</div>
                </div>
                <button type="button" onClick={loadData} className="btn btn-erp-outline btn-sm"><RefreshCw size={13} /> Refresh</button>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>DEVICE ID</th><th>USER CODE</th><th>PUNCH TIME</th><th>TYPE</th><th>STATUS</th></tr></thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No biometric logs found.</td></tr>
                        ) : items.map((l) => (
                            <tr key={l.id}>
                                <td className="fw-bold">{l.device_id || 'BIO-01'}</td>
                                <td>{l.user_code || l.employee_code || l.student_id || '—'}</td>
                                <td>{l.punch_time || l.created_at}</td>
                                <td>{l.punch_type || 'IN'}</td>
                                <td><span className="badge bg-info-subtle text-info">{l.status || 'synced'}</span></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

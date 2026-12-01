import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function MessageLogsPage() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/messages/logs')
            .then((res) => setItems(res.items || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Campaign Reports &amp; Message Logs</h6>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>CHANNEL</th><th>RECIPIENTS</th><th>MESSAGE</th><th>STATUS</th><th>DATE</th></tr></thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No message campaigns sent yet.</td></tr>
                        ) : items.map((m) => (
                            <tr key={m.id}>
                                <td><span className="badge bg-info-subtle text-info text-uppercase">{m.channel}</span></td>
                                <td>{m.recipient_group || '—'}</td>
                                <td>{m.message}</td>
                                <td><span className="badge bg-success-subtle text-success">{m.status || 'sent'}</span></td>
                                <td className="small text-muted">{m.created_at ? new Date(m.created_at).toLocaleString() : '—'}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

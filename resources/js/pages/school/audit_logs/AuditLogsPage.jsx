import React, { useEffect, useState } from 'react';
import { Search, RefreshCw } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function AuditLogsPage() {
    const [items, setItems] = useState([]);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);

    const loadData = async (q = search) => {
        setLoading(true);
        try {
            const res = await apiRequest(`/api/school/admin/audit-logs${q ? `?q=${encodeURIComponent(q)}` : ''}`);
            setItems(res.items || []);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData('');
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                        System Audit Logs <span className="badge bg-light text-secondary border ms-1">{items.length}</span>
                    </h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Track user actions across modules</div>
                </div>
                <div className="d-flex gap-2">
                    <form
                        className="input-group input-group-sm"
                        style={{ width: '240px' }}
                        onSubmit={(e) => {
                            e.preventDefault();
                            loadData(search);
                        }}
                    >
                        <span className="input-group-text bg-white"><Search size={13} /></span>
                        <input
                            type="text"
                            className="form-control"
                            placeholder="Search module, action..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </form>
                    <button type="button" onClick={() => loadData(search)} className="btn btn-erp-outline btn-sm">
                        <RefreshCw size={13} />
                    </button>
                </div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>USER</th>
                            <th>MODULE</th>
                            <th>ACTION</th>
                            <th>DESCRIPTION</th>
                            <th>IP ADDRESS</th>
                            <th>TIMESTAMP</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={6} className="text-center py-4 text-muted">Loading audit logs...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={6} className="text-center py-4 text-muted">No audit logs found.</td></tr>
                        ) : (
                            items.map((log) => (
                                <tr key={log.id}>
                                    <td className="fw-semibold">{log.user?.name || `User #${log.user_id || '-'}`}</td>
                                    <td><span className="badge bg-light text-dark border text-uppercase">{log.module}</span></td>
                                    <td>
                                        <span className={`badge ${log.action === 'delete' ? 'bg-danger-subtle text-danger' : log.action === 'create' ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info'}`}>
                                            {log.action}
                                        </span>
                                    </td>
                                    <td>{log.description || '—'}</td>
                                    <td className="text-muted small">{log.ip_address || '—'}</td>
                                    <td className="text-muted small">{log.created_at ? new Date(log.created_at).toLocaleString() : '—'}</td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

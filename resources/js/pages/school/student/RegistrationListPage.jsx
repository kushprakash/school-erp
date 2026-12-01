import React, { useEffect, useState } from 'react';
import { UserPlus } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function RegistrationListPage({ onNavigate }) {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/student/registrations')
            .then((res) => setItems(res.items || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Registration List</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>All student registrations and admission conversion status</div>
                </div>
                {onNavigate && (
                    <button type="button" onClick={() => onNavigate('/school/students/registration')} className="btn btn-erp-cyan btn-sm">
                        <UserPlus size={14} /> New Registration
                    </button>
                )}
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>REG NO</th>
                            <th>STUDENT NAME</th>
                            <th>CLASS</th>
                            <th>FATHER NAME</th>
                            <th>PHONE</th>
                            <th>DATE</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={7} className="text-center py-4 text-muted">Loading registrations...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={7} className="text-center py-4 text-muted">No registrations found.</td></tr>
                        ) : (
                            items.map((r) => (
                                <tr key={r.id}>
                                    <td className="fw-bold">{r.admission_no}</td>
                                    <td className="fw-semibold">{r.name}</td>
                                    <td>{r.current_academic?.school_class?.name || '—'}</td>
                                    <td>{r.family?.father_name || '—'}</td>
                                    <td>{r.family?.father_mobile || r.student_mobile || '—'}</td>
                                    <td>{r.admission_date || '—'}</td>
                                    <td>
                                        <span className={`badge ${r.status === 'active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>
                                            {r.status || 'registered'}
                                        </span>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


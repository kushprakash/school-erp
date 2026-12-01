import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function FamiliesPage() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/school/student/families')
            .then((res) => setItems(res.items || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Family Management</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Parent/guardian family profiles and linked siblings</div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>FATHER NAME</th>
                            <th>PHONE</th>
                            <th>MOTHER NAME</th>
                            <th>LINKED STUDENTS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading families...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No family records found.</td></tr>
                        ) : (
                            items.map((f) => (
                                <tr key={f.id}>
                                    <td className="fw-bold">FAM-{f.id}</td>
                                    <td className="fw-semibold">{f.father_name}</td>
                                    <td>{f.father_mobile || f.primary_contact || '—'}</td>
                                    <td>{f.mother_name || '—'}</td>
                                    <td>
                                        <div className="d-flex flex-wrap gap-1">
                                            {(f.students || []).map((s) => (
                                                <span key={s.id} className="badge bg-info-subtle text-info border border-info-subtle">
                                                    {s.name} ({s.admission_no})
                                                </span>
                                            ))}
                                        </div>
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

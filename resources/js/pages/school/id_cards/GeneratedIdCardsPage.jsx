import React, { useEffect, useState } from 'react';
import { CreditCard, Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function GeneratedIdCardsPage({ mode = 'student', title = 'Student ID Card' }) {
    const [students, setStudents] = useState([]);
    const [selected, setSelected] = useState([]);

    useEffect(() => {
        apiRequest('/api/school/id-cards').then((res) => setStudents(res.students || []));
    }, []);

    const printable = mode === 'bulk' && selected.length > 0
        ? students.filter((s) => selected.includes(s.id))
        : students.slice(0, 12);

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom d-print-none">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>{title}</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Preview and print smart ID cards</div>
                </div>
                <button type="button" onClick={() => window.print()} className="btn btn-erp-cyan btn-sm"><Printer size={14} /> Print ID Cards</button>
            </div>

            {mode === 'bulk' && (
                <div className="mb-3 d-print-none">
                    <div className="small fw-bold text-muted mb-1">Select Students for Bulk Print ({selected.length} selected):</div>
                    <div className="d-flex flex-wrap gap-2">
                        {students.slice(0, 20).map((s) => (
                            <label key={s.id} className="badge bg-light text-dark border p-2 d-inline-flex align-items-center gap-1" style={{ cursor: 'pointer' }}>
                                <input type="checkbox" checked={selected.includes(s.id)} onChange={() => setSelected((p) => p.includes(s.id) ? p.filter((x) => x !== s.id) : [...p, s.id])} />
                                {s.name}
                            </label>
                        ))}
                    </div>
                </div>
            )}

            <div className="row g-3">
                {printable.map((st) => (
                    <div key={st.id} className="col-md-4 col-lg-3">
                        <div className="border rounded-4 overflow-hidden shadow-sm">
                            <div className="p-2 text-white text-center fw-bold small" style={{ background: '#0ea5e9' }}>
                                <CreditCard size={13} className="me-1" /> IDENTITY CARD
                            </div>
                            <div className="p-3 text-center">
                                <div className="fw-bold text-dark">{st.name}</div>
                                <div className="small text-muted mb-2">Adm: {st.admission_no}</div>
                                <div className="small">Class: {st.current_academic?.school_class?.name || '—'} {st.current_academic?.section?.name || ''}</div>
                                <div className="small">Father: {st.family?.father_name || '—'}</div>
                                <div className="small">Phone: {st.phone || st.family?.father_phone || '—'}</div>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

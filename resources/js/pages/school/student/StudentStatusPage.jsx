import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function StudentStatusPage({ targetStatus = 'dropout' }) {
    const [students, setStudents] = useState([]);
    const [selected, setSelected] = useState([]);
    const [viewStatus, setViewStatus] = useState(targetStatus);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (st = viewStatus) => {
        const res = await apiRequest(`/api/school/student/list?status=${st}`);
        setStudents(res.items || []);
        setSelected([]);
    };

    useEffect(() => {
        setViewStatus(targetStatus);
        loadData(targetStatus);
    }, [targetStatus]);

    const handleUpdate = async (newStatus) => {
        if (selected.length === 0) return;
        const res = await apiRequest('/api/school/student/actions/status', {
            method: 'POST',
            body: JSON.stringify({ student_ids: selected, status: newStatus }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData(viewStatus);
    };

    const label = targetStatus === 'alumni' ? 'Alumni Management' : 'Student Dropout Management';

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>{label}</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Mark active students as {targetStatus} or revert back to active</div>
                </div>
                <div className="d-flex gap-2">
                    <button type="button" className={`btn btn-sm ${viewStatus === 'active' ? 'btn-erp-cyan' : 'btn-erp-outline'}`} onClick={() => { setViewStatus('active'); loadData('active'); }}>
                        Active Students
                    </button>
                    <button type="button" className={`btn btn-sm ${viewStatus === targetStatus ? 'btn-erp-cyan' : 'btn-erp-outline'}`} onClick={() => { setViewStatus(targetStatus); loadData(targetStatus); }}>
                        {targetStatus.toUpperCase()} List
                    </button>
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="mb-3">
                {viewStatus === 'active' ? (
                    <button type="button" disabled={selected.length === 0} onClick={() => handleUpdate(targetStatus)} className="btn btn-danger btn-sm">
                        Mark Selected as {targetStatus} ({selected.length})
                    </button>
                ) : (
                    <button type="button" disabled={selected.length === 0} onClick={() => handleUpdate('active')} className="btn btn-success btn-sm">
                        Revert Selected to Active ({selected.length})
                    </button>
                )}
            </div>
            <table className="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th style={{ width: '40px' }}><input type="checkbox" onChange={(e) => setSelected(e.target.checked ? students.map((s) => s.id) : [])} /></th>
                        <th>ADM NO</th>
                        <th>NAME</th>
                        <th>CLASS</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    {students.length === 0 ? (
                        <tr><td colSpan={5} className="text-center py-4 text-muted">No records found.</td></tr>
                    ) : students.map((st) => (
                        <tr key={st.id}>
                            <td><input type="checkbox" checked={selected.includes(st.id)} onChange={() => setSelected((p) => p.includes(st.id) ? p.filter((x) => x !== st.id) : [...p, st.id])} /></td>
                            <td className="fw-bold">{st.admission_no}</td>
                            <td>{st.name}</td>
                            <td>{st.current_academic?.school_class?.name || '—'}</td>
                            <td><span className="badge bg-secondary-subtle text-secondary">{st.status}</span></td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


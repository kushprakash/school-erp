import React, { useEffect, useState } from 'react';
import { Check, Plus, X } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function LeavesPage() {
    const [items, setItems] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [modalOpen, setModalOpen] = useState(false);
    const [form, setForm] = useState({ employee_id: '', leave_type: 'Casual Leave', start_date: '', end_date: '', reason: '' });
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/hr/leaves');
        setItems(res.items || []);
        setEmployees(res.employees || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleSubmit = async (e) => {
        e.preventDefault();
        const res = await apiRequest('/api/school/hr/leaves', {
            method: 'POST',
            body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: res.message });
        setModalOpen(false);
        loadData();
    };

    const updateStatus = async (id, status) => {
        const res = await apiRequest(`/api/school/hr/leaves/${id}/status`, {
            method: 'POST',
            body: JSON.stringify({ status }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Leave Management</h6>
                <button type="button" onClick={() => setModalOpen(true)} className="btn btn-erp-cyan btn-sm"><Plus size={14} /> Apply Leave</button>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>EMPLOYEE</th><th>TYPE</th><th>FROM</th><th>TO</th><th>REASON</th><th>STATUS</th><th className="text-end">ACTION</th></tr></thead>
                    <tbody>
                        {items.map((l) => (
                            <tr key={l.id}>
                                <td className="fw-bold">{l.employee ? `${l.employee.first_name} ${l.employee.last_name || ''}` : `#${l.employee_id}`}</td>
                                <td>{l.leave_type}</td>
                                <td>{l.start_date}</td>
                                <td>{l.end_date}</td>
                                <td>{l.reason || '—'}</td>
                                <td><span className={`badge ${l.status === 'approved' ? 'bg-success-subtle text-success' : l.status === 'rejected' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning'}`}>{l.status}</span></td>
                                <td className="text-end">
                                    {l.status === 'pending' && (
                                        <div className="d-inline-flex gap-1">
                                            <button type="button" onClick={() => updateStatus(l.id, 'approved')} className="btn btn-sm btn-light text-success border"><Check size={13} /></button>
                                            <button type="button" onClick={() => updateStatus(l.id, 'rejected')} className="btn btn-sm btn-light text-danger border"><X size={13} /></button>
                                        </div>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
            {modalOpen && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <form className="modal-content border-0 shadow-lg rounded-4" onSubmit={handleSubmit}>
                            <div className="modal-header border-bottom px-4 py-3"><h6 className="modal-title fw-bold">Apply Leave</h6><button type="button" className="btn btn-sm btn-light border-0" onClick={() => setModalOpen(false)}><X size={16} /></button></div>
                            <div className="modal-body p-4">
                                <div className="mb-2"><label className="form-label small fw-bold text-muted">EMPLOYEE *</label><select className="form-select form-select-sm" value={form.employee_id} onChange={(e) => setForm({ ...form, employee_id: e.target.value })} required><option value="">-- Select --</option>{employees.map((e) => <option key={e.id} value={e.id}>{e.employee_code} - {e.first_name} {e.last_name}</option>)}</select></div>
                                <div className="mb-2"><label className="form-label small fw-bold text-muted">LEAVE TYPE</label><select className="form-select form-select-sm" value={form.leave_type} onChange={(e) => setForm({ ...form, leave_type: e.target.value })}><option value="Casual Leave">Casual Leave</option><option value="Sick Leave">Sick Leave</option><option value="Earned Leave">Earned Leave</option></select></div>
                                <div className="row g-2 mb-2">
                                    <div className="col-6"><label className="form-label small fw-bold text-muted">START DATE *</label><input type="date" className="form-control form-control-sm" value={form.start_date} onChange={(e) => setForm({ ...form, start_date: e.target.value })} required /></div>
                                    <div className="col-6"><label className="form-label small fw-bold text-muted">END DATE *</label><input type="date" className="form-control form-control-sm" value={form.end_date} onChange={(e) => setForm({ ...form, end_date: e.target.value })} required /></div>
                                </div>
                                <div className="mb-2"><label className="form-label small fw-bold text-muted">REASON</label><textarea rows={2} className="form-control form-control-sm" value={form.reason} onChange={(e) => setForm({ ...form, reason: e.target.value })} /></div>
                            </div>
                            <div className="modal-footer border-top px-4 py-3"><button type="submit" className="btn btn-erp-cyan btn-sm">Submit</button></div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}

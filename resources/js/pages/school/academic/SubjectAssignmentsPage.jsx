import React, { useEffect, useState } from 'react';
import { Plus, Pencil, Trash2, X } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function SubjectAssignmentsPage() {
    const [items, setItems] = useState([]);
    const [classes, setClasses] = useState([]);
    const [subjects, setSubjects] = useState([]);
    const [loading, setLoading] = useState(true);
    const [modalOpen, setModalOpen] = useState(false);
    const [classId, setClassId] = useState('');
    const [subjectIds, setSubjectIds] = useState([]);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/academic/subject-assignments');
            setItems(res.items || []);
            setClasses(res.classes || []);
            setSubjects(res.subjects || []);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData();
    }, []);

    const openCreate = () => {
        setClassId('');
        setSubjectIds([]);
        setModalOpen(true);
    };

    const openEdit = (row) => {
        setClassId(String(row.class_id));
        setSubjectIds(row.subject_ids || []);
        setModalOpen(true);
    };

    const toggleSubject = (id) => {
        setSubjectIds((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const res = await apiRequest('/api/school/academic/subject-assignments', {
                method: 'POST',
                body: JSON.stringify({ class_id: Number(classId), subject_ids: subjectIds }),
            });
            setFeedback({ type: 'success', text: res.message || 'Saved.' });
            setModalOpen(false);
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    const handleDelete = async (cid) => {
        if (!window.confirm('Remove all subject assignments for this class?')) return;
        try {
            await apiRequest(`/api/school/academic/subject-assignments/${cid}`, { method: 'DELETE' });
            setFeedback({ type: 'success', text: 'Assignments removed.' });
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Subject Assignment</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Assign multiple subjects to each class</div>
                </div>
                <button type="button" onClick={openCreate} className="btn btn-erp-cyan btn-sm">
                    <Plus size={14} /> Assign Subjects
                </button>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>CLASS</th>
                            <th>ASSIGNED SUBJECTS</th>
                            <th className="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={3} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={3} className="text-center py-4 text-muted">No subject assignments found.</td></tr>
                        ) : (
                            items.map((row) => (
                                <tr key={row.class_id}>
                                    <td className="fw-bold">{row.class_name}</td>
                                    <td>
                                        <div className="d-flex flex-wrap gap-1">
                                            {(row.subjects || []).map((s) => (
                                                <span key={s.id} className="badge bg-info-subtle text-info border border-info-subtle">
                                                    {s.name}
                                                </span>
                                            ))}
                                        </div>
                                    </td>
                                    <td className="text-end">
                                        <button type="button" onClick={() => openEdit(row)} className="btn btn-sm btn-light border me-1"><Pencil size={13} /></button>
                                        <button type="button" onClick={() => handleDelete(row.class_id)} className="btn btn-sm btn-light border text-danger"><Trash2 size={13} /></button>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>

            {modalOpen && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <form className="modal-content border-0 shadow-lg rounded-4" onSubmit={handleSave}>
                            <div className="modal-header border-bottom px-4 py-3">
                                <h6 className="modal-title fw-bold">Assign Subjects to Class</h6>
                                <button type="button" className="btn btn-sm btn-light border-0" onClick={() => setModalOpen(false)}><X size={16} /></button>
                            </div>
                            <div className="modal-body p-4">
                                <div className="mb-3">
                                    <label className="form-label text-muted small fw-bold">CLASS *</label>
                                    <select className="form-select form-select-sm" value={classId} onChange={(e) => setClassId(e.target.value)} required>
                                        <option value="">-- Select Class --</option>
                                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                                    </select>
                                </div>
                                <label className="form-label text-muted small fw-bold">SELECT SUBJECTS *</label>
                                <div className="row g-2">
                                    {subjects.map((s) => (
                                        <div key={s.id} className="col-6">
                                            <label className="form-check small">
                                                <input
                                                    type="checkbox"
                                                    className="form-check-input"
                                                    checked={subjectIds.includes(s.id)}
                                                    onChange={() => toggleSubject(s.id)}
                                                />
                                                <span className="form-check-label">{s.name}</span>
                                            </label>
                                        </div>
                                    ))}
                                </div>
                            </div>
                            <div className="modal-footer border-top px-4 py-3">
                                <button type="button" className="btn btn-erp-outline btn-sm" onClick={() => setModalOpen(false)}>Cancel</button>
                                <button type="submit" disabled={saving || subjectIds.length === 0} className="btn btn-erp-cyan btn-sm">
                                    {saving ? 'Saving...' : 'Save Assignments'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}

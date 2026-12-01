import React, { useEffect, useState } from 'react';
import { Plus, Pencil, Trash2, X, Shield } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function RolesPage() {
    const [roles, setRoles] = useState([]);
    const [permissions, setPermissions] = useState({});
    const [loading, setLoading] = useState(true);
    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [name, setName] = useState('');
    const [selectedPerms, setSelectedPerms] = useState([]);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/admin/roles');
            setRoles(res.roles || []);
            setPermissions(res.permissions || {});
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
        setEditing(null);
        setName('');
        setSelectedPerms([]);
        setModalOpen(true);
    };

    const openEdit = (role) => {
        setEditing(role);
        setName(role.name);
        setSelectedPerms((role.permissions || []).map((p) => p.id));
        setModalOpen(true);
    };

    const togglePerm = (id) => {
        setSelectedPerms((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            if (editing) {
                await apiRequest(`/api/school/admin/roles/${editing.id}`, {
                    method: 'PUT',
                    body: JSON.stringify({ name, permissions: selectedPerms }),
                });
                setFeedback({ type: 'success', text: 'Role updated successfully.' });
            } else {
                await apiRequest('/api/school/admin/roles', {
                    method: 'POST',
                    body: JSON.stringify({ name, permissions: selectedPerms }),
                });
                setFeedback({ type: 'success', text: 'Role created successfully.' });
            }
            setModalOpen(false);
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('Delete this role?')) return;
        try {
            await apiRequest(`/api/school/admin/roles/${id}`, { method: 'DELETE' });
            setFeedback({ type: 'success', text: 'Role deleted.' });
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Role Management</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Define roles and assign module permissions</div>
                </div>
                <button type="button" onClick={openCreate} className="btn btn-erp-cyan btn-sm">
                    <Plus size={14} /> Add Role
                </button>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}

            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ROLE NAME</th>
                            <th>PERMISSIONS</th>
                            <th>STATUS</th>
                            <th className="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading roles...</td></tr>
                        ) : roles.length === 0 ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">No roles found.</td></tr>
                        ) : (
                            roles.map((role, idx) => (
                                <tr key={role.id}>
                                    <td>{idx + 1}</td>
                                    <td className="fw-bold"><Shield size={14} className="me-1 text-info" />{role.name}</td>
                                    <td>
                                        <span className="badge bg-info-subtle text-info border border-info-subtle">
                                            {(role.permissions || []).length} permissions
                                        </span>
                                    </td>
                                    <td><span className="badge bg-success-subtle text-success">{role.status || 'active'}</span></td>
                                    <td className="text-end">
                                        <button type="button" onClick={() => openEdit(role)} className="btn btn-sm btn-light border me-1"><Pencil size={13} /></button>
                                        <button type="button" onClick={() => handleDelete(role.id)} className="btn btn-sm btn-light border text-danger"><Trash2 size={13} /></button>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>

            {modalOpen && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <form className="modal-content border-0 shadow-lg rounded-4" onSubmit={handleSave}>
                            <div className="modal-header border-bottom px-4 py-3">
                                <h6 className="modal-title fw-bold">{editing ? 'Edit Role' : 'Create Role'}</h6>
                                <button type="button" className="btn btn-sm btn-light border-0" onClick={() => setModalOpen(false)}><X size={16} /></button>
                            </div>
                            <div className="modal-body p-4">
                                <div className="mb-3">
                                    <label className="form-label text-muted small fw-bold">ROLE NAME *</label>
                                    <input type="text" className="form-control" value={name} onChange={(e) => setName(e.target.value)} required />
                                </div>
                                <label className="form-label text-muted small fw-bold">ASSIGN PERMISSIONS</label>
                                <div className="row g-2">
                                    {Object.entries(permissions).map(([group, perms]) => (
                                        <div key={group} className="col-md-6">
                                            <div className="border rounded-3 p-2 bg-light-subtle">
                                                <div className="fw-bold small text-dark mb-1">{group}</div>
                                                <div className="d-flex flex-wrap gap-2">
                                                    {perms.map((p) => (
                                                        <label key={p.id} className="form-check form-check-inline small m-0">
                                                            <input
                                                                type="checkbox"
                                                                className="form-check-input"
                                                                checked={selectedPerms.includes(p.id)}
                                                                onChange={() => togglePerm(p.id)}
                                                            />
                                                            <span className="form-check-label">{p.name.split('.')[1] || p.name}</span>
                                                        </label>
                                                    ))}
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                            <div className="modal-footer border-top px-4 py-3">
                                <button type="button" className="btn btn-erp-outline btn-sm" onClick={() => setModalOpen(false)}>Cancel</button>
                                <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">{saving ? 'Saving...' : 'Save Role'}</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}

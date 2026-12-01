import React, { useEffect, useState } from 'react';
import { Save, ShieldCheck } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function UserRolesPage() {
    const [users, setUsers] = useState([]);
    const [roles, setRoles] = useState([]);
    const [permissions, setPermissions] = useState({});
    const [loading, setLoading] = useState(true);
    const [feedback, setFeedback] = useState(null);

    const [permUser, setPermUser] = useState(null);
    const [selectedExtraPerms, setSelectedExtraPerms] = useState([]);
    const [savingPerms, setSavingPerms] = useState(false);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/admin/users');
            setUsers(res.items || []);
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

    const handleRoleChange = async (userId, roleId) => {
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/admin/user-roles', {
                method: 'POST',
                body: JSON.stringify({ user_id: userId, role_id: Number(roleId) }),
            });
            setFeedback({ type: 'success', text: res.message || 'User role updated.' });
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    const openUserPermissions = (user) => {
        setPermUser(user);
        setSelectedExtraPerms((user.permissions || []).map((p) => p.id));
    };

    const toggleExtraPerm = (id) => {
        setSelectedExtraPerms((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const toggleRowAll = (perms, rolePermIds) => {
        const rowIds = ['view', 'add', 'edit', 'delete']
            .map((act) => perms.find((p) => p.name.endsWith(`.${act}`))?.id)
            .filter((id) => id && !rolePermIds.includes(id));
        if (rowIds.length === 0) return;
        const allChecked = rowIds.every((id) => selectedExtraPerms.includes(id));
        setSelectedExtraPerms((prev) =>
            allChecked ? prev.filter((id) => !rowIds.includes(id)) : Array.from(new Set([...prev, ...rowIds]))
        );
    };

    const handleSaveUserPermissions = async (e) => {
        e.preventDefault();
        if (!permUser) return;
        setSavingPerms(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/admin/user-permissions', {
                method: 'POST',
                body: JSON.stringify({ user_id: permUser.id, permissions: selectedExtraPerms }),
            });
            setFeedback({ type: 'success', text: res.message || 'User extra permissions updated.' });
            setPermUser(null);
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSavingPerms(false);
        }
    };

    const rolePermIds = (permUser?.role?.permissions || []).map((p) => p.id);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>User Role Mapping &amp; Extra Permissions</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Assign roles and grant user-specific extra permissions</div>
            </div>
            {feedback && (
                <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>USER</th>
                            <th>EMAIL</th>
                            <th>BRANCH</th>
                            <th>CURRENT ROLE</th>
                            <th style={{ width: '220px' }}>ASSIGN ROLE</th>
                            <th className="text-end">EXTRA PERMISSIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={6} className="text-center py-4 text-muted">Loading users...</td></tr>
                        ) : users.map((u) => (
                            <tr key={u.id}>
                                <td className="fw-bold">{u.name}</td>
                                <td>{u.email}</td>
                                <td>{u.branch?.name || 'Main'}</td>
                                <td><span className="badge bg-info-subtle text-info">{u.role?.name || 'Unassigned'}</span></td>
                                <td>
                                    <select
                                        className="form-select form-select-sm"
                                        value={u.role_id || ''}
                                        onChange={(e) => handleRoleChange(u.id, e.target.value)}
                                    >
                                        <option value="">-- Select Role --</option>
                                        {roles.map((r) => (
                                            <option key={r.id} value={r.id}>{r.name}</option>
                                        ))}
                                    </select>
                                </td>
                                <td className="text-end">
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                        onClick={() => openUserPermissions(u)}
                                    >
                                        <ShieldCheck size={13} /> Permissions ({(u.permissions || []).length})
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {permUser && (
                <div className="modal show d-block" style={{ backgroundColor: 'rgba(15, 23, 42, 0.5)' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div className="modal-content border-0 shadow rounded-4">
                            <div className="modal-header border-0 pb-2 px-4 pt-3">
                                <div>
                                    <h6 className="modal-title fw-bold mb-0">Extra Permissions — {permUser.name}</h6>
                                    <div className="small text-muted">
                                        Role: <strong>{permUser.role?.name || 'Unassigned'}</strong> (checked &amp; locked = inherited from Role; toggle extra boxes below)
                                    </div>
                                </div>
                                <button type="button" className="btn-close" onClick={() => setPermUser(null)} />
                            </div>
                            <form onSubmit={handleSaveUserPermissions}>
                                <div className="modal-body px-4 py-2" style={{ maxHeight: '65vh', overflowY: 'auto' }}>
                                    <table className="table table-sm table-modern align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>MODULE</th>
                                                <th className="text-center">ALL</th>
                                                <th className="text-center">VIEW</th>
                                                <th className="text-center">ADD</th>
                                                <th className="text-center">EDIT</th>
                                                <th className="text-center">DELETE</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {Object.entries(permissions).map(([group, perms]) => {
                                                const selectableIds = ['view', 'add', 'edit', 'delete']
                                                    .map((act) => perms.find((p) => p.name.endsWith(`.${act}`))?.id)
                                                    .filter((id) => id && !rolePermIds.includes(id));
                                                const allRowChecked = selectableIds.length > 0 && selectableIds.every((id) => selectedExtraPerms.includes(id));
                                                return (
                                                    <tr key={group}>
                                                        <td className="fw-bold">{group}</td>
                                                        <td className="text-center">
                                                            <input
                                                                type="checkbox"
                                                                style={{ width: '17px', height: '17px', accentColor: '#0284c7', cursor: 'pointer' }}
                                                                disabled={selectableIds.length === 0}
                                                                checked={allRowChecked}
                                                                onChange={() => toggleRowAll(perms, rolePermIds)}
                                                            />
                                                        </td>
                                                        {['view', 'add', 'edit', 'delete'].map((act) => {
                                                            const perm = perms.find((p) => p.name.endsWith(`.${act}`));
                                                            const fromRole = perm && rolePermIds.includes(perm.id);
                                                            return (
                                                                <td key={act} className="text-center">
                                                                    {perm ? (
                                                                        <input
                                                                            type="checkbox"
                                                                            style={{ width: '17px', height: '17px', accentColor: fromRole ? '#64748b' : '#0284c7', cursor: fromRole ? 'not-allowed' : 'pointer' }}
                                                                            disabled={fromRole}
                                                                            checked={fromRole || selectedExtraPerms.includes(perm.id)}
                                                                            onChange={() => toggleExtraPerm(perm.id)}
                                                                            title={fromRole ? 'Inherited from Role' : `Grant ${perm.name}`}
                                                                        />
                                                                    ) : '—'}
                                                                </td>
                                                            );
                                                        })}
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                                <div className="modal-footer border-0 px-4 py-3">
                                    <button type="button" className="btn btn-light btn-sm" onClick={() => setPermUser(null)}>Cancel</button>
                                    <button type="submit" disabled={savingPerms} className="btn btn-erp-cyan btn-sm">
                                        <Save size={13} /> {savingPerms ? 'Saving...' : 'Save Extra Permissions'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

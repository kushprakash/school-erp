import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function PermissionsPage() {
    const [roles, setRoles] = useState([]);
    const [permissions, setPermissions] = useState({});
    const [selectedRoleId, setSelectedRoleId] = useState('');
    const [selectedPerms, setSelectedPerms] = useState([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (roleId = '') => {
        setLoading(true);
        try {
            const res = await apiRequest(`/api/school/admin/role-permissions${roleId ? `?role_id=${roleId}` : ''}`);
            setRoles(res.roles || []);
            setPermissions(res.permissions || {});
            const activeRole = res.selectedRole || (res.roles || [])[0];
            if (activeRole) {
                setSelectedRoleId(String(activeRole.id));
                setSelectedPerms((activeRole.permissions || []).map((p) => p.id));
            }
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleRoleChange = async (roleId) => {
        setSelectedRoleId(roleId);
        const found = roles.find((r) => String(r.id) === String(roleId));
        if (found) {
            setSelectedPerms((found.permissions || []).map((p) => p.id));
        } else {
            await loadData(roleId);
        }
    };

    const togglePerm = (id) => {
        setSelectedPerms((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const toggleRowAll = (perms) => {
        const rowIds = ['view', 'add', 'edit', 'delete']
            .map((act) => perms.find((p) => p.name.endsWith(`.${act}`))?.id)
            .filter(Boolean);
        if (rowIds.length === 0) return;
        const allChecked = rowIds.every((id) => selectedPerms.includes(id));
        setSelectedPerms((prev) =>
            allChecked ? prev.filter((id) => !rowIds.includes(id)) : Array.from(new Set([...prev, ...rowIds]))
        );
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/admin/role-permissions', {
                method: 'POST',
                body: JSON.stringify({ role_id: Number(selectedRoleId), permissions: selectedPerms }),
            });
            setFeedback({ type: 'success', text: res.message || 'Permissions updated successfully.' });
            await loadData(selectedRoleId);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Role Permissions Matrix</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Select a role and configure granular access permissions</div>
                </div>
                <select
                    className="form-select form-select-sm"
                    style={{ width: '240px' }}
                    value={selectedRoleId}
                    onChange={(e) => handleRoleChange(e.target.value)}
                >
                    {roles.map((r) => (
                        <option key={r.id} value={r.id}>{r.name}</option>
                    ))}
                </select>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}

            {loading ? (
                <div className="text-muted py-4 text-center">Loading permissions matrix...</div>
            ) : (
                <form onSubmit={handleSave}>
                    <div className="table-responsive">
                        <table className="table table-modern align-middle">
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
                                    const rowIds = ['view', 'add', 'edit', 'delete']
                                        .map((act) => perms.find((p) => p.name.endsWith(`.${act}`))?.id)
                                        .filter(Boolean);
                                    const allRowChecked = rowIds.length > 0 && rowIds.every((id) => selectedPerms.includes(id));
                                    return (
                                    <tr key={group}>
                                        <td className="fw-bold">{group}</td>
                                        <td className="text-center">
                                            <input
                                                type="checkbox"
                                                style={{ width: '18px', height: '18px', accentColor: '#0284c7', cursor: 'pointer' }}
                                                checked={allRowChecked}
                                                onChange={() => toggleRowAll(perms)}
                                                title="Toggle All Actions"
                                            />
                                        </td>
                                        {['view', 'add', 'edit', 'delete'].map((act) => {
                                            const perm = perms.find((p) => p.name.endsWith(`.${act}`));
                                            return (
                                                <td key={act} className="text-center">
                                                    {perm ? (
                                                        <input
                                                            type="checkbox"
                                                            style={{ width: '18px', height: '18px', accentColor: '#0284c7', cursor: 'pointer' }}
                                                            checked={selectedPerms.includes(perm.id)}
                                                            onChange={() => togglePerm(perm.id)}
                                                        />
                                                    ) : (
                                                        '—'
                                                    )}
                                                </td>
                                            );
                                        })}
                                    </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                    <div className="mt-3">
                        <button type="submit" disabled={saving || !selectedRoleId} className="btn btn-erp-cyan btn-sm">
                            <Save size={14} /> {saving ? 'Saving...' : 'Save Permissions'}
                        </button>
                    </div>
                </form>
            )}
        </div>
    );
}

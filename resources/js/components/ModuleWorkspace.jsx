import React, { useEffect, useState } from 'react';
import { Plus, Search, Pencil, Trash2, RefreshCw } from 'lucide-react';
import { apiRequest } from '../services/api';

function formatLabel(col) {
    return col
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase());
}

export default function ModuleWorkspace({ moduleSlug, title, readOnly = false }) {
    const [items, setItems] = useState([]);
    const [columns, setColumns] = useState([]);
    const [total, setTotal] = useState(0);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);
    const [modalOpen, setModalOpen] = useState(false);
    const [editingItem, setEditingItem] = useState(null);
    const [formValues, setFormValues] = useState({});
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (q = search) => {
        setLoading(true);
        try {
            const res = await apiRequest(`/api/school/modules/${moduleSlug}${q ? `?q=${encodeURIComponent(q)}` : ''}`);
            setItems(res.items || []);
            setColumns(res.columns || []);
            setTotal(res.total || 0);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        setSearch('');
        setFeedback(null);
        loadData('');
    }, [moduleSlug]);

    const visibleColumns = columns.filter((c) => !['password', 'branch_id'].includes(c)).slice(0, 6);
    const formColumns = columns.filter((c) => !['branch_id'].includes(c));

    const openCreate = () => {
        setEditingItem(null);
        const init = {};
        formColumns.forEach((c) => {
            init[c] = c === 'status' ? 'active' : '';
        });
        setFormValues(init);
        setModalOpen(true);
    };

    const openEdit = (item) => {
        setEditingItem(item);
        const init = {};
        formColumns.forEach((c) => {
            init[c] = c === 'password' ? '' : (item[c] ?? '');
        });
        setFormValues(init);
        setModalOpen(true);
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            if (editingItem) {
                await apiRequest(`/api/school/modules/${moduleSlug}/${editingItem.id}`, {
                    method: 'PUT',
                    body: JSON.stringify(formValues),
                });
                setFeedback({ type: 'success', text: 'Record updated successfully.' });
            } else {
                await apiRequest(`/api/school/modules/${moduleSlug}`, {
                    method: 'POST',
                    body: JSON.stringify(formValues),
                });
                setFeedback({ type: 'success', text: 'Record created successfully.' });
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
        if (!window.confirm('Delete this record?')) return;
        try {
            await apiRequest(`/api/school/modules/${moduleSlug}/${id}`, { method: 'DELETE' });
            setFeedback({ type: 'success', text: 'Record deleted.' });
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                        {title} <span className="badge bg-light text-secondary border ms-1">{total}</span>
                    </h6>
                </div>

                <div className="d-flex align-items-center gap-2 flex-wrap">
                    <form
                        className="d-flex align-items-center gap-1"
                        onSubmit={(e) => {
                            e.preventDefault();
                            loadData(search);
                        }}
                    >
                        <div className="input-group input-group-sm" style={{ width: '210px' }}>
                            <span className="input-group-text bg-white"><Search size={13} /></span>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="Search records..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                        </div>
                    </form>

                    <button type="button" onClick={() => loadData(search)} className="btn btn-erp-outline btn-sm" title="Refresh">
                        <RefreshCw size={13} />
                    </button>

                    {!readOnly && (
                        <button type="button" onClick={openCreate} className="btn btn-erp-cyan btn-sm">
                            <Plus size={14} /> Add New
                        </button>
                    )}
                </div>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>
                    {feedback.text}
                </div>
            )}

            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            {visibleColumns.map((col) => (
                                <th key={col}>{formatLabel(col)}</th>
                            ))}
                            {!readOnly && <th className="text-end">ACTIONS</th>}
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr>
                                <td colSpan={visibleColumns.length + 2} className="text-center py-4 text-muted">
                                    Loading {title}...
                                </td>
                            </tr>
                        ) : items.length === 0 ? (
                            <tr>
                                <td colSpan={visibleColumns.length + 2} className="text-center py-5 text-muted">
                                    No records found in {title}. {!readOnly && 'Click "Add New" to create one.'}
                                </td>
                            </tr>
                        ) : (
                            items.map((item) => (
                                <tr key={item.id}>
                                    <td className="fw-bold text-dark">#{item.id}</td>
                                    {visibleColumns.map((col) => (
                                        <td key={col}>
                                            {col === 'status' ? (
                                                <span
                                                    className="badge"
                                                    style={{
                                                        background: item[col] === 'active' ? '#dcfce7' : '#f1f5f9',
                                                        color: item[col] === 'active' ? '#15803d' : '#475569',
                                                    }}
                                                >
                                                    {String(item[col] ?? '-')}
                                                </span>
                                            ) : (
                                                String(item[col] ?? '-').slice(0, 60)
                                            )}
                                        </td>
                                    ))}
                                    {!readOnly && (
                                        <td className="text-end">
                                            <div className="d-inline-flex gap-1">
                                                <button type="button" onClick={() => openEdit(item)} className="btn btn-erp-outline btn-sm" title="Edit">
                                                    <Pencil size={12} />
                                                </button>
                                                <button type="button" onClick={() => handleDelete(item.id)} className="btn btn-erp-outline btn-sm text-danger" title="Delete">
                                                    <Trash2 size={12} />
                                                </button>
                                            </div>
                                        </td>
                                    )}
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>

            {modalOpen && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <h6 className="modal-title fw-bold mb-0">
                                    {editingItem ? `Edit ${title}` : `Add New ${title}`}
                                </h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setModalOpen(false)} />
                            </div>
                            <form onSubmit={handleSave}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        {formColumns.map((col) => (
                                            <div className="col-md-6" key={col}>
                                                <label className="form-label text-muted small fw-bold">{formatLabel(col)}</label>
                                                {col === 'status' ? (
                                                    <select
                                                        className="form-select"
                                                        value={formValues[col] ?? 'active'}
                                                        onChange={(e) => setFormValues({ ...formValues, [col]: e.target.value })}
                                                    >
                                                        <option value="active">active</option>
                                                        <option value="inactive">inactive</option>
                                                    </select>
                                                ) : (
                                                    <input
                                                        type={col === 'password' ? 'password' : col.includes('date') ? 'date' : 'text'}
                                                        className="form-control"
                                                        value={formValues[col] ?? ''}
                                                        onChange={(e) => setFormValues({ ...formValues, [col]: e.target.value })}
                                                    />
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setModalOpen(false)}>Cancel</button>
                                    <button type="submit" disabled={saving} className="btn btn-erp-cyan">
                                        {saving ? 'Saving...' : 'Save Record'}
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


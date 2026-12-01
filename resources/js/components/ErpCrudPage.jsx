import React, { useEffect, useMemo, useState } from 'react';
import { Plus, Search, Pencil, Trash2, RefreshCw, X } from 'lucide-react';
import { apiRequest } from '../services/api';

export default function ErpCrudPage({
    title,
    subtitle,
    endpoint,
    columns = [],
    fields = [],
    readOnly = false,
    searchPlaceholder = 'Search records...',
    emptyMessage = 'No records found.',
    transformPayload,
    mapEditItem,
    extraActions,
}) {
    const [items, setItems] = useState([]);
    const [meta, setMeta] = useState({});
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);
    const [modalOpen, setModalOpen] = useState(false);
    const [editingItem, setEditingItem] = useState(null);
    const [formValues, setFormValues] = useState({});
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        setLoading(true);
        try {
            const res = await apiRequest(endpoint);
            setItems(res.items || []);
            setMeta(res);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        setSearch('');
        setFeedback(null);
        loadData();
    }, [endpoint]);

    const filteredItems = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return items;
        return items.filter((row) =>
            JSON.stringify(row).toLowerCase().includes(q)
        );
    }, [items, search]);

    const buildDefaults = () => {
        const init = {};
        fields.forEach((f) => {
            if (f.defaultValue !== undefined) {
                init[f.name] = f.defaultValue;
            } else if (f.type === 'checkbox') {
                init[f.name] = false;
            } else if (f.type === 'multiselect') {
                init[f.name] = [];
            } else {
                init[f.name] = '';
            }
        });
        return init;
    };

    const openCreate = () => {
        setEditingItem(null);
        setFormValues(buildDefaults());
        setModalOpen(true);
    };

    const openEdit = (item) => {
        setEditingItem(item);
        if (mapEditItem) {
            setFormValues(mapEditItem(item, meta));
        } else {
            const init = {};
            fields.forEach((f) => {
                if (f.type === 'password') {
                    init[f.name] = '';
                } else if (f.type === 'checkbox') {
                    init[f.name] = Boolean(item[f.name]);
                } else {
                    init[f.name] = item[f.name] ?? f.defaultValue ?? '';
                }
            });
            setFormValues(init);
        }
        setModalOpen(true);
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const payload = transformPayload ? transformPayload(formValues, editingItem) : formValues;
            if (editingItem) {
                const res = await apiRequest(`${endpoint}/${editingItem.id}`, {
                    method: 'PUT',
                    body: JSON.stringify(payload),
                });
                setFeedback({ type: 'success', text: res.message || 'Record updated successfully.' });
            } else {
                const res = await apiRequest(endpoint, {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
                setFeedback({ type: 'success', text: res.message || 'Record created successfully.' });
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
        if (!window.confirm('Are you sure you want to delete this record?')) return;
        try {
            const res = await apiRequest(`${endpoint}/${id}`, { method: 'DELETE' });
            setFeedback({ type: 'success', text: res.message || 'Record deleted.' });
            await loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    const getFieldOptions = (field) => {
        if (Array.isArray(field.options)) return field.options;
        if (field.optionsFrom && Array.isArray(meta[field.optionsFrom])) {
            let list = meta[field.optionsFrom];
            if (field.filterBy && formValues[field.filterBy]) {
                const filterKey = field.filterKey || field.filterBy;
                list = list.filter((opt) => String(opt[filterKey]) === String(formValues[field.filterBy]));
            }
            return list.map((opt) => ({
                value: opt[field.optionValue || 'id'],
                label: field.optionLabelFn ? field.optionLabelFn(opt) : opt[field.optionLabel || 'name'],
            }));
        }
        return [];
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                        {title}{' '}
                        <span className="badge bg-light text-secondary border ms-1">{filteredItems.length}</span>
                    </h6>
                    {subtitle && <div className="text-muted" style={{ fontSize: '11.5px' }}>{subtitle}</div>}
                </div>

                <div className="d-flex align-items-center gap-2 flex-wrap">
                    <div className="input-group input-group-sm" style={{ width: '220px' }}>
                        <span className="input-group-text bg-white"><Search size={13} /></span>
                        <input
                            type="text"
                            className="form-control"
                            placeholder={searchPlaceholder}
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </div>

                    <button type="button" onClick={loadData} className="btn btn-erp-outline btn-sm" title="Refresh">
                        <RefreshCw size={13} />
                    </button>

                    {extraActions}

                    {!readOnly && (
                        <button type="button" onClick={openCreate} className="btn btn-erp-cyan btn-sm">
                            <Plus size={14} /> Add New
                        </button>
                    )}
                </div>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3 d-flex justify-content-between align-items-center`}>
                    <span>{feedback.text}</span>
                    <button type="button" className="btn-close btn-sm" onClick={() => setFeedback(null)} />
                </div>
            )}

            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            {columns.map((col) => (
                                <th key={col.key} className={col.align === 'right' ? 'text-end' : ''}>
                                    {col.label}
                                </th>
                            ))}
                            {!readOnly && <th className="text-end">ACTIONS</th>}
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr>
                                <td colSpan={columns.length + (readOnly ? 1 : 2)} className="text-center py-4 text-muted">
                                    Loading...
                                </td>
                            </tr>
                        ) : filteredItems.length === 0 ? (
                            <tr>
                                <td colSpan={columns.length + (readOnly ? 1 : 2)} className="text-center py-4 text-muted">
                                    {emptyMessage}
                                </td>
                            </tr>
                        ) : (
                            filteredItems.map((row, idx) => (
                                <tr key={row.id || idx}>
                                    <td className="text-muted">{idx + 1}</td>
                                    {columns.map((col) => (
                                        <td key={col.key} className={col.align === 'right' ? 'text-end' : ''}>
                                            {col.render ? col.render(row, meta) : (row[col.key] ?? '—')}
                                        </td>
                                    ))}
                                    {!readOnly && (
                                        <td className="text-end">
                                            <div className="d-inline-flex gap-1">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="btn btn-sm btn-light border"
                                                    title="Edit"
                                                >
                                                    <Pencil size={13} />
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(row.id)}
                                                    className="btn btn-sm btn-light border text-danger"
                                                    title="Delete"
                                                >
                                                    <Trash2 size={13} />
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
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15, 23, 42, 0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <form className="modal-content border-0 shadow-lg rounded-4" onSubmit={handleSave}>
                            <div className="modal-header border-bottom px-4 py-3">
                                <h6 className="modal-title fw-bold">
                                    {editingItem ? `Edit ${title}` : `Add New ${title}`}
                                </h6>
                                <button type="button" className="btn btn-sm btn-light border-0" onClick={() => setModalOpen(false)}>
                                    <X size={16} />
                                </button>
                            </div>
                            <div className="modal-body p-4">
                                <div className="row g-3">
                                    {fields.map((field) => {
                                        const isRequired = editingItem && field.requiredOnEdit === false ? false : Boolean(field.required);
                                        const colClass = field.col || 'col-md-6';

                                        if (field.type === 'checkbox') {
                                            return (
                                                <div key={field.name} className={colClass}>
                                                    <div className="form-check mt-2">
                                                        <input
                                                            id={`field-${field.name}`}
                                                            type="checkbox"
                                                            className="form-check-input"
                                                            checked={Boolean(formValues[field.name])}
                                                            onChange={(e) => setFormValues({ ...formValues, [field.name]: e.target.checked })}
                                                        />
                                                        <label htmlFor={`field-${field.name}`} className="form-check-label small fw-semibold">
                                                            {field.label}
                                                        </label>
                                                    </div>
                                                </div>
                                            );
                                        }

                                        if (field.type === 'select') {
                                            const options = getFieldOptions(field);
                                            return (
                                                <div key={field.name} className={colClass}>
                                                    <label className="form-label text-muted small fw-bold">
                                                        {field.label} {isRequired && <span className="text-danger">*</span>}
                                                    </label>
                                                    <select
                                                        className="form-select form-select-sm"
                                                        value={formValues[field.name] ?? ''}
                                                        required={isRequired}
                                                        disabled={Boolean(field.disabled)}
                                                        onChange={(e) => {
                                                            const val = e.target.value;
                                                            const extra = field.onChange ? field.onChange(val, formValues, meta) : {};
                                                            setFormValues((prev) => ({ ...prev, [field.name]: val, ...extra }));
                                                        }}
                                                    >
                                                        <option value="">{field.placeholder || '-- Select --'}</option>
                                                        {options.map((opt) => (
                                                            <option key={opt.value} value={opt.value}>
                                                                {opt.label}
                                                            </option>
                                                        ))}
                                                    </select>
                                                </div>
                                            );
                                        }

                                        if (field.type === 'textarea') {
                                            return (
                                                <div key={field.name} className={field.col || 'col-12'}>
                                                    <label className="form-label text-muted small fw-bold">
                                                        {field.label} {isRequired && <span className="text-danger">*</span>}
                                                    </label>
                                                    <textarea
                                                        rows={field.rows || 3}
                                                        className="form-control form-control-sm"
                                                        value={formValues[field.name] ?? ''}
                                                        required={isRequired}
                                                        placeholder={field.placeholder || ''}
                                                        onChange={(e) => setFormValues({ ...formValues, [field.name]: e.target.value })}
                                                    />
                                                </div>
                                            );
                                        }

                                        return (
                                            <div key={field.name} className={colClass}>
                                                <label className="form-label text-muted small fw-bold">
                                                    {field.label} {isRequired && <span className="text-danger">*</span>}
                                                </label>
                                                <input
                                                    type={field.type || 'text'}
                                                    step={field.step}
                                                    className={`form-control form-control-sm ${field.readOnly ? 'bg-light' : ''}`}
                                                    value={formValues[field.name] ?? ''}
                                                    required={isRequired}
                                                    readOnly={Boolean(field.readOnly)}
                                                    placeholder={field.placeholder || ''}
                                                    onChange={(e) => {
                                                        if (field.readOnly) return;
                                                        const val = e.target.value;
                                                        const extra = field.onChange ? field.onChange(val, formValues, meta) : {};
                                                        setFormValues((prev) => ({ ...prev, [field.name]: val, ...extra }));
                                                    }}
                                                />
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                            <div className="modal-footer border-top px-4 py-3">
                                <button type="button" className="btn btn-erp-outline btn-sm" onClick={() => setModalOpen(false)}>
                                    Cancel
                                </button>
                                <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                                    {saving ? 'Saving...' : (editingItem ? 'Update Record' : 'Save Record')}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}


import React, { useEffect, useMemo, useState } from 'react';
import axios from 'axios';
import { Pencil, Plus, RefreshCw, Search, Trash2 } from 'lucide-react';

const MONTHS = [
    { value: 4, label: 'Apr' },
    { value: 5, label: 'May' },
    { value: 6, label: 'Jun' },
    { value: 7, label: 'Jul' },
    { value: 8, label: 'Aug' },
    { value: 9, label: 'Sep' },
    { value: 10, label: 'Oct' },
    { value: 11, label: 'Nov' },
    { value: 12, label: 'Dec' },
    { value: 1, label: 'Jan' },
    { value: 2, label: 'Feb' },
    { value: 3, label: 'Mar' },
];

const ALL_MONTH_VALUES = MONTHS.map((m) => m.value);

export default function FeeStructuresPage() {
    const [items, setItems] = useState([]);
    const [classes, setClasses] = useState([]);
    const [feeGroups, setFeeGroups] = useState([]);
    const [feeTypes, setFeeTypes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [search, setSearch] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editingId, setEditingId] = useState(null);
    const [saving, setSaving] = useState(false);
    const [alert, setAlert] = useState(null);

    const [form, setForm] = useState({
        class_id: '',
        fee_group_id: '',
        fee_type_id: '',
        amount: '',
        applicable_months: ALL_MONTH_VALUES,
    });

    const fetchData = async () => {
        setLoading(true);
        try {
            const res = await axios.get('/api/school/fees/fee-structures');
            setItems(res.data.items || []);
            setClasses(res.data.classes || []);
            setFeeGroups(res.data.fee_groups || []);
            setFeeTypes(res.data.fee_types || []);
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Failed to load fee structures.' });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchData();
    }, []);

    const openAdd = () => {
        setEditingId(null);
        setForm({
            class_id: classes[0]?.id ? String(classes[0].id) : '',
            fee_group_id: feeGroups[0]?.id ? String(feeGroups[0].id) : '',
            fee_type_id: feeTypes[0]?.id ? String(feeTypes[0].id) : '',
            amount: '',
            applicable_months: ALL_MONTH_VALUES,
        });
        setShowModal(true);
    };

    const openEdit = (row) => {
        setEditingId(row.id);
        const savedMonths = Array.isArray(row.applicable_months) && row.applicable_months.length > 0
            ? row.applicable_months.map(Number)
            : ALL_MONTH_VALUES;
        setForm({
            class_id: row.class_id ? String(row.class_id) : '',
            fee_group_id: row.fee_group_id ? String(row.fee_group_id) : '',
            fee_type_id: row.fee_type_id ? String(row.fee_type_id) : '',
            amount: row.amount !== undefined && row.amount !== null ? String(row.amount) : '',
            applicable_months: savedMonths,
        });
        setShowModal(true);
    };

    const toggleMonth = (mVal) => {
        setForm((prev) => {
            const exists = prev.applicable_months.includes(mVal);
            return {
                ...prev,
                applicable_months: exists
                    ? prev.applicable_months.filter((x) => x !== mVal)
                    : [...prev.applicable_months, mVal],
            };
        });
    };

    const handleSave = async (e) => {
        e.preventDefault();
        if (form.applicable_months.length === 0) {
            setAlert({ type: 'warning', message: 'Please select at least one month.' });
            return;
        }
        setSaving(true);
        setAlert(null);
        try {
            const payload = {
                class_id: Number(form.class_id),
                fee_group_id: Number(form.fee_group_id),
                fee_type_id: Number(form.fee_type_id),
                amount: Number(form.amount),
                applicable_months: form.applicable_months,
            };
            if (editingId) {
                await axios.put(`/api/school/fees/fee-structures/${editingId}`, payload);
                setAlert({ type: 'success', message: 'Updated successfully.' });
            } else {
                await axios.post('/api/school/fees/fee-structures', payload);
                setAlert({ type: 'success', message: 'Saved successfully.' });
            }
            setShowModal(false);
            await fetchData();
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Failed to save fee structure.' });
        } finally {
            setSaving(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('Delete this fee structure?')) return;
        try {
            await axios.delete(`/api/school/fees/fee-structures/${id}`);
            setAlert({ type: 'success', message: 'Deleted successfully.' });
            await fetchData();
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Delete failed.' });
        }
    };

    const formatMonths = (months) => {
        if (!Array.isArray(months) || months.length === 0 || months.length === 12) {
            return 'All 12 Months';
        }
        return MONTHS.filter((m) => months.map(Number).includes(m.value)).map((m) => m.label).join(', ');
    };

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return items;
        return items.filter((r) => {
            const cls = r.school_class?.name?.toLowerCase() || '';
            const grp = r.fee_group?.name?.toLowerCase() || '';
            const typ = (r.fee_type?.name || r.name || '').toLowerCase();
            return cls.includes(q) || grp.includes(q) || typ.includes(q);
        });
    }, [items, search]);

    return (
        <div className="container-fluid py-3">
            <div className="card border-0 shadow-sm rounded-4">
                <div className="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 className="mb-0 fw-bold">
                            Fee Structure Master <span className="badge bg-light text-dark ms-1">{items.length}</span>
                        </h5>
                        <small className="text-muted">Configure class-wise fee amounts and applicable months</small>
                    </div>
                    <div className="d-flex align-items-center gap-2">
                        <div className="input-group input-group-sm" style={{ width: 220 }}>
                            <span className="input-group-text bg-white border-end-0">
                                <Search size={14} />
                            </span>
                            <input
                                type="text"
                                className="form-control border-start-0"
                                placeholder="Search records..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                        </div>
                        <button className="btn btn-sm btn-outline-secondary" onClick={fetchData} title="Refresh">
                            <RefreshCw size={14} />
                        </button>
                        <button className="btn btn-sm btn-primary d-flex align-items-center gap-1" onClick={openAdd}>
                            <Plus size={14} /> Add New
                        </button>
                    </div>
                </div>

                {alert && (
                    <div className={`alert alert-${alert.type} alert-dismissible mx-4 mb-2 py-2`} role="alert">
                        {alert.message}
                        <button type="button" className="btn-close py-2" onClick={() => setAlert(null)} />
                    </div>
                )}

                <div className="table-responsive px-4 pb-3">
                    <table className="table table-hover align-middle mb-0">
                        <thead className="table-light">
                            <tr className="text-uppercase small text-muted">
                                <th>#</th>
                                <th>CLASS</th>
                                <th>FEE GROUP</th>
                                <th>FEE TYPE</th>
                                <th>AMOUNT</th>
                                <th>APPLICABLE MONTHS</th>
                                <th className="text-end">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td colSpan={7} className="text-center py-4 text-muted">Loading...</td>
                                </tr>
                            ) : filtered.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="text-center py-4 text-muted">No records found.</td>
                                </tr>
                            ) : (
                                filtered.map((r, idx) => (
                                    <tr key={r.id}>
                                        <td>{idx + 1}</td>
                                        <td className="fw-bold">{r.school_class?.name || `Class #${r.class_id}`}</td>
                                        <td>{r.fee_group?.name || '—'}</td>
                                        <td>{r.fee_type?.name || '—'}</td>
                                        <td className="fw-bold text-success">₹{r.amount}</td>
                                        <td className="small text-muted">{formatMonths(r.applicable_months)}</td>
                                        <td className="text-end">
                                            <div className="d-inline-flex gap-1">
                                                <button
                                                    className="btn btn-sm btn-outline-primary"
                                                    onClick={() => openEdit(r)}
                                                    title="Edit"
                                                >
                                                    <Pencil size={14} />
                                                </button>
                                                <button
                                                    className="btn btn-sm btn-outline-danger"
                                                    onClick={() => handleDelete(r.id)}
                                                    title="Delete"
                                                >
                                                    <Trash2 size={14} />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {showModal && (
                <div className="modal show d-block" style={{ backgroundColor: 'rgba(15, 23, 42, 0.45)' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered">
                        <div className="modal-content border-0 shadow rounded-4">
                            <div className="modal-header border-0 pb-0 px-4 pt-4">
                                <h5 className="modal-title fw-bold">
                                    {editingId ? 'Edit Fee Structure Master' : 'Add New Fee Structure Master'}
                                </h5>
                                <button type="button" className="btn-close" onClick={() => setShowModal(false)} />
                            </div>
                            <form onSubmit={handleSave}>
                                <div className="modal-body px-4 py-3">
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">CLASS *</label>
                                            <select
                                                className="form-select"
                                                value={form.class_id}
                                                onChange={(e) => setForm({ ...form, class_id: e.target.value })}
                                                required
                                            >
                                                <option value="">-- Select --</option>
                                                {classes.map((c) => (
                                                    <option key={c.id} value={c.id}>{c.name}</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">FEE GROUP *</label>
                                            <select
                                                className="form-select"
                                                value={form.fee_group_id}
                                                onChange={(e) => setForm({ ...form, fee_group_id: e.target.value })}
                                                required
                                            >
                                                <option value="">-- Select --</option>
                                                {feeGroups.map((fg) => (
                                                    <option key={fg.id} value={fg.id}>{fg.name}</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">FEE TYPE *</label>
                                            <select
                                                className="form-select"
                                                value={form.fee_type_id}
                                                onChange={(e) => setForm({ ...form, fee_type_id: e.target.value })}
                                                required
                                            >
                                                <option value="">-- Select --</option>
                                                {feeTypes.map((ft) => (
                                                    <option key={ft.id} value={ft.id}>{ft.name}</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">AMOUNT (₹) *</label>
                                            <input
                                                type="number"
                                                step="0.01"
                                                className="form-control"
                                                value={form.amount}
                                                onChange={(e) => setForm({ ...form, amount: e.target.value })}
                                                required
                                            />
                                        </div>
                                        <div className="col-12">
                                            <div className="d-flex justify-content-between align-items-center mb-2">
                                                <label className="form-label small fw-bold text-muted mb-0">
                                                    APPLICABLE MONTHS * ({form.applicable_months.length} selected)
                                                </label>
                                                <div className="d-flex gap-2">
                                                    <button
                                                        type="button"
                                                        className="btn btn-link btn-sm p-0 text-decoration-none"
                                                        onClick={() => setForm({ ...form, applicable_months: ALL_MONTH_VALUES })}
                                                    >
                                                        Select All
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className="btn btn-link btn-sm p-0 text-decoration-none text-danger"
                                                        onClick={() => setForm({ ...form, applicable_months: [] })}
                                                    >
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                            <div className="row g-2 border rounded-3 p-2 bg-light bg-opacity-50 mx-0">
                                                {MONTHS.map((m) => {
                                                    const checked = form.applicable_months.includes(m.value);
                                                    return (
                                                        <div key={m.value} className="col-4 col-sm-3 col-md-2">
                                                            <label
                                                                className={`d-flex align-items-center gap-2 p-2 rounded-2 border bg-white small fw-semibold ${checked ? 'border-primary text-primary' : 'text-muted'}`}
                                                                style={{ cursor: 'pointer' }}
                                                            >
                                                                <input
                                                                    type="checkbox"
                                                                    className="form-check-input mt-0"
                                                                    checked={checked}
                                                                    onChange={() => toggleMonth(m.value)}
                                                                />
                                                                <span>{m.label}</span>
                                                            </label>
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer border-0 px-4 pb-4 pt-2">
                                    <button type="button" className="btn btn-light" onClick={() => setShowModal(false)}>
                                        Cancel
                                    </button>
                                    <button type="submit" className="btn btn-primary px-4" disabled={saving}>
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

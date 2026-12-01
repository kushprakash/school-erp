import React, { useEffect, useMemo, useState } from 'react';
import axios from 'axios';
import { Plus, RefreshCw, Search, Trash2, X, CheckSquare } from 'lucide-react';

export default function FeeAssignmentsPage() {
    const [items, setItems] = useState([]);
    const [students, setStudents] = useState([]);
    const [feeGroups, setFeeGroups] = useState([]);
    const [feeStructures, setFeeStructures] = useState([]);
    const [loading, setLoading] = useState(true);
    const [search, setSearch] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [saving, setSaving] = useState(false);
    const [alert, setAlert] = useState(null);

    const [selectedStudentId, setSelectedStudentId] = useState('');
    const [selectedGroupId, setSelectedGroupId] = useState('');
    const [checkedStructureIds, setCheckedStructureIds] = useState([]);

    const fetchData = async () => {
        setLoading(true);
        try {
            const res = await axios.get('/api/school/fees/fee-assignments');
            setItems(res.data.items || []);
            setStudents(res.data.students || []);
            setFeeGroups(res.data.fee_groups || []);
            setFeeStructures(res.data.fee_structures || []);
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Failed to load fee assignments.' });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchData();
    }, []);

    const selectedStudent = useMemo(
        () => students.find((s) => String(s.id) === String(selectedStudentId)) || null,
        [students, selectedStudentId]
    );

    const groupStructures = useMemo(() => {
        if (!selectedGroupId) return [];
        const byGroup = feeStructures.filter((fs) => String(fs.fee_group_id) === String(selectedGroupId));
        if (selectedStudent?.class_id) {
            const byClass = byGroup.filter((fs) => String(fs.class_id) === String(selectedStudent.class_id));
            if (byClass.length > 0) return byClass;
        }
        return byGroup;
    }, [feeStructures, selectedGroupId, selectedStudent]);

    // Pre-check already assigned fee structures whenever student or fee group changes
    useEffect(() => {
        if (!selectedStudentId || !selectedGroupId) {
            setCheckedStructureIds([]);
            return;
        }
        const assignedIds = new Set(
            items
                .filter((a) => String(a.student_id) === String(selectedStudentId))
                .map((a) => Number(a.fee_structure_id))
        );
        const preChecked = groupStructures
            .map((fs) => Number(fs.id))
            .filter((id) => assignedIds.has(id));
        setCheckedStructureIds(preChecked);
    }, [selectedStudentId, selectedGroupId, items, groupStructures]);

    const toggleStructure = (id) => {
        const numId = Number(id);
        setCheckedStructureIds((prev) =>
            prev.includes(numId) ? prev.filter((x) => x !== numId) : [...prev, numId]
        );
    };

    const allChecked =
        groupStructures.length > 0 &&
        groupStructures.every((fs) => checkedStructureIds.includes(Number(fs.id)));

    const toggleAll = () => {
        if (allChecked) {
            setCheckedStructureIds([]);
        } else {
            setCheckedStructureIds(groupStructures.map((fs) => Number(fs.id)));
        }
    };

    const selectedTotal = useMemo(() => {
        return groupStructures
            .filter((fs) => checkedStructureIds.includes(Number(fs.id)))
            .reduce((sum, fs) => sum + Number(fs.amount || 0), 0);
    }, [groupStructures, checkedStructureIds]);

    const openAddModal = () => {
        setSelectedStudentId('');
        setSelectedGroupId('');
        setCheckedStructureIds([]);
        setShowModal(true);
    };

    const handleSave = async (e) => {
        e.preventDefault();
        if (!selectedStudentId || !selectedGroupId) return;
        setSaving(true);
        setAlert(null);
        try {
            const res = await axios.post('/api/school/fees/fee-assignments', {
                student_id: Number(selectedStudentId),
                fee_group_id: Number(selectedGroupId),
                fee_structure_ids: checkedStructureIds,
            });
            setShowModal(false);
            setAlert({ type: 'success', message: res.data?.message || 'Fee assignments saved successfully.' });
            await fetchData();
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Failed to save fee assignments.' });
        } finally {
            setSaving(false);
        }
    };

    const handleDelete = async (id) => {
        if (!window.confirm('Remove this fee assignment?')) return;
        try {
            await axios.delete(`/api/school/fees/fee-assignments/${id}`);
            setAlert({ type: 'success', message: 'Deleted successfully.' });
            await fetchData();
        } catch (err) {
            setAlert({ type: 'danger', message: err.response?.data?.message || 'Delete failed.' });
        }
    };

    const filteredItems = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return items;
        return items.filter((r) => {
            const sName = r.student?.name?.toLowerCase() || '';
            const adm = r.student?.admission_no?.toLowerCase() || '';
            const grp = r.fee_group?.name?.toLowerCase() || '';
            const fName = (r.fee_structure?.fee_type?.name || r.fee_structure?.name || '').toLowerCase();
            return sName.includes(q) || adm.includes(q) || grp.includes(q) || fName.includes(q);
        });
    }, [items, search]);

    return (
        <div className="container-fluid py-3">
            <div className="card border-0 shadow-sm rounded-4">
                <div className="card-header bg-white border-0 py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 className="mb-0 fw-bold">
                            Assign Fees <span className="badge bg-light text-dark ms-1">{items.length}</span>
                        </h5>
                        <small className="text-muted">Assign fee groups and fee structures to individual students</small>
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
                        <button className="btn btn-sm btn-primary d-flex align-items-center gap-1" onClick={openAddModal}>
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
                                <th>STUDENT</th>
                                <th>ADM NO</th>
                                <th>FEE GROUP</th>
                                <th>FEE TYPE</th>
                                <th>AMOUNT</th>
                                <th className="text-end">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td colSpan={7} className="text-center py-4 text-muted">Loading...</td>
                                </tr>
                            ) : filteredItems.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="text-center py-4 text-muted">No records found.</td>
                                </tr>
                            ) : (
                                filteredItems.map((r, idx) => (
                                    <tr key={r.id}>
                                        <td>{idx + 1}</td>
                                        <td className="fw-bold">{r.student?.name || `#${r.student_id}`}</td>
                                        <td>{r.student?.admission_no || '—'}</td>
                                        <td>{r.fee_group?.name || r.fee_structure?.fee_group?.name || '—'}</td>
                                        <td>{r.fee_structure?.fee_type?.name || r.fee_structure?.name || '—'}</td>
                                        <td className="fw-bold text-success">₹{Number(r.fee_structure?.amount ?? r.fee_structure?.total_amount ?? 0).toFixed(2)}</td>
                                        <td className="text-end">
                                            <button
                                                className="btn btn-sm btn-outline-danger"
                                                onClick={() => handleDelete(r.id)}
                                                title="Delete"
                                            >
                                                <Trash2 size={14} />
                                            </button>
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
                                <h5 className="modal-title fw-bold d-flex align-items-center gap-2">
                                    <CheckSquare size={18} className="text-primary" /> Assign Fees to Student
                                </h5>
                                <button type="button" className="btn-close" onClick={() => setShowModal(false)} />
                            </div>
                            <form onSubmit={handleSave}>
                                <div className="modal-body px-4 py-3">
                                    <div className="row g-3 mb-3">
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">STUDENT *</label>
                                            <select
                                                className="form-select"
                                                value={selectedStudentId}
                                                onChange={(e) => setSelectedStudentId(e.target.value)}
                                                required
                                            >
                                                <option value="">-- Select Student --</option>
                                                {students.map((s) => (
                                                    <option key={s.id} value={s.id}>
                                                        {s.name} ({s.admission_no})
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-bold text-muted">FEE GROUP *</label>
                                            <select
                                                className="form-select"
                                                value={selectedGroupId}
                                                onChange={(e) => setSelectedGroupId(e.target.value)}
                                                required
                                            >
                                                <option value="">-- Select Fee Group --</option>
                                                {feeGroups.map((fg) => (
                                                    <option key={fg.id} value={fg.id}>
                                                        {fg.name}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                    </div>

                                    {selectedGroupId && (
                                        <div className="border rounded-3 overflow-hidden">
                                            <div className="bg-light px-3 py-2 d-flex justify-content-between align-items-center border-bottom">
                                                <span className="small fw-bold text-muted text-uppercase">
                                                    Fee List ({groupStructures.length})
                                                </span>
                                                {groupStructures.length > 0 && (
                                                    <button
                                                        type="button"
                                                        className="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                                                        onClick={toggleAll}
                                                    >
                                                        {allChecked ? 'Uncheck All' : 'Check All'}
                                                    </button>
                                                )}
                                            </div>
                                            {groupStructures.length === 0 ? (
                                                <div className="p-3 text-center text-muted small">
                                                    No fee structures found in this Fee Group.
                                                </div>
                                            ) : (
                                                <div className="table-responsive" style={{ maxHeight: 280 }}>
                                                    <table className="table table-sm align-middle mb-0">
                                                        <thead>
                                                            <tr className="small text-muted">
                                                                <th style={{ width: 42 }} className="ps-3">
                                                                    <input
                                                                        type="checkbox"
                                                                        className="form-check-input"
                                                                        checked={allChecked}
                                                                        onChange={toggleAll}
                                                                    />
                                                                </th>
                                                                <th>FEE NAME</th>
                                                                <th>CLASS</th>
                                                                <th className="text-end pe-3">AMOUNT (₹)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {groupStructures.map((fs) => {
                                                                const isChecked = checkedStructureIds.includes(Number(fs.id));
                                                                return (
                                                                    <tr
                                                                        key={fs.id}
                                                                        onClick={() => toggleStructure(fs.id)}
                                                                        style={{ cursor: 'pointer' }}
                                                                        className={isChecked ? 'table-primary bg-opacity-10' : ''}
                                                                    >
                                                                        <td className="ps-3" onClick={(e) => e.stopPropagation()}>
                                                                            <input
                                                                                type="checkbox"
                                                                                className="form-check-input"
                                                                                checked={isChecked}
                                                                                onChange={() => toggleStructure(fs.id)}
                                                                            />
                                                                        </td>
                                                                        <td className="fw-semibold">
                                                                            {fs.fee_type?.name || fs.name}
                                                                        </td>
                                                                        <td className="small text-muted">
                                                                            {fs.school_class?.name || 'All'}
                                                                        </td>
                                                                        <td className="text-end pe-3 fw-bold text-success">
                                                                            ₹{Number(fs.amount || 0).toFixed(2)}
                                                                        </td>
                                                                    </tr>
                                                                );
                                                            })}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            )}
                                            <div className="bg-light px-3 py-2 border-top d-flex justify-content-between align-items-center">
                                                <span className="small text-muted">
                                                    Checked: <strong>{checkedStructureIds.length}</strong> fee(s)
                                                </span>
                                                <span className="fw-bold text-primary">
                                                    Total Selected: ₹{selectedTotal.toFixed(2)}
                                                </span>
                                            </div>
                                        </div>
                                    )}
                                </div>
                                <div className="modal-footer border-0 px-4 pb-4 pt-2">
                                    <button type="button" className="btn btn-light" onClick={() => setShowModal(false)}>
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="btn btn-primary px-4"
                                        disabled={saving || !selectedStudentId || !selectedGroupId}
                                    >
                                        {saving ? 'Saving...' : 'Save Assignments'}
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

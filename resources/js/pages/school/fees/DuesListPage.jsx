import React, { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { IndianRupee, RefreshCw, Search } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function DuesListPage() {
    const navigate = useNavigate();
    const [items, setItems] = useState([]);
    const [classes, setClasses] = useState([]);
    const [summary, setSummary] = useState({ total_students: 0, students_with_dues: 0, total_current_due: 0 });
    const [classId, setClassId] = useState('');
    const [search, setSearch] = useState('');
    const [onlyWithDues, setOnlyWithDues] = useState(true);
    const [loading, setLoading] = useState(true);

    const loadDues = async (cid = classId) => {
        setLoading(true);
        try {
            const params = new URLSearchParams();
            if (cid) params.set('class_id', cid);
            const res = await apiRequest(`/api/school/fees/dues-list?${params.toString()}`);
            setItems(res.items || []);
            setClasses(res.classes || []);
            setSummary(res.summary || { total_students: 0, students_with_dues: 0, total_current_due: 0 });
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadDues('');
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return items.filter((r) => {
            if (onlyWithDues && Number(r.current_due || 0) <= 0) return false;
            if (!q) return true;
            return (
                String(r.admission_no || '').toLowerCase().includes(q) ||
                String(r.name || '').toLowerCase().includes(q) ||
                String(r.father_name || '').toLowerCase().includes(q) ||
                String(r.class_name || '').toLowerCase().includes(q) ||
                String(r.mobile || '').toLowerCase().includes(q)
            );
        });
    }, [items, search, onlyWithDues]);

    const visibleTotalDue = useMemo(
        () => filtered.reduce((sum, r) => sum + Number(r.current_due || 0), 0),
        [filtered]
    );

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                        Student Dues List <span className="badge bg-danger-subtle text-danger ms-1">{filtered.length}</span>
                    </h6>
                    <div className="text-muted small">
                        Total Current Dues: <strong className="text-danger">₹{visibleTotalDue.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</strong>
                        {' '}• Students with Dues: <strong>{summary.students_with_dues}</strong>
                    </div>
                </div>
                <div className="d-flex flex-wrap align-items-center gap-2">
                    <div className="input-group input-group-sm" style={{ width: '230px' }}>
                        <span className="input-group-text bg-white border-end-0"><Search size={13} /></span>
                        <input
                            type="text"
                            className="form-control border-start-0"
                            placeholder="Search Adm No, Name, Father..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </div>
                    <select
                        className="form-select form-select-sm"
                        style={{ width: '150px' }}
                        value={classId}
                        onChange={(e) => {
                            setClassId(e.target.value);
                            loadDues(e.target.value);
                        }}
                    >
                        <option value="">All Classes</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <label className="d-flex align-items-center gap-1 small text-muted mb-0" style={{ cursor: 'pointer' }}>
                        <input
                            type="checkbox"
                            className="form-check-input mt-0"
                            checked={onlyWithDues}
                            onChange={(e) => setOnlyWithDues(e.target.checked)}
                        />
                        Only Dues
                    </label>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => loadDues(classId)} title="Refresh">
                        <RefreshCw size={13} />
                    </button>
                </div>
            </div>

            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ADM NO</th>
                            <th>STUDENT</th>
                            <th>FATHER'S NAME</th>
                            <th>CLASS</th>
                            <th>MOBILE</th>
                            <th className="text-end">TOTAL FEE</th>
                            <th className="text-end">PAID</th>
                            <th className="text-end">CURRENT DUE</th>
                            <th className="text-end">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={10} className="text-center py-4 text-muted">Loading dues list...</td></tr>
                        ) : filtered.length === 0 ? (
                            <tr><td colSpan={10} className="text-center py-4 text-muted">No matching students found.</td></tr>
                        ) : filtered.map((r, idx) => (
                            <tr key={r.student_id}>
                                <td>{idx + 1}</td>
                                <td className="fw-semibold">{r.admission_no}</td>
                                <td className="fw-bold">{r.name}</td>
                                <td>{r.father_name || '—'}</td>
                                <td>{r.class_name}{r.section_name ? ` - ${r.section_name}` : ''}</td>
                                <td>{r.mobile || '—'}</td>
                                <td className="text-end">₹{Number(r.total_fee_up_to_current || 0).toFixed(2)}</td>
                                <td className="text-end text-success fw-semibold">₹{Number(r.total_paid_up_to_current || 0).toFixed(2)}</td>
                                <td className="text-end text-danger fw-bold">₹{Number(r.current_due || 0).toFixed(2)}</td>
                                <td className="text-end">
                                    <button
                                        type="button"
                                        className="btn btn-erp-cyan btn-sm"
                                        onClick={() => navigate(`/school/fees/fee-collections?student_id=${r.student_id}`)}
                                    >
                                        <IndianRupee size={12} /> Collect
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


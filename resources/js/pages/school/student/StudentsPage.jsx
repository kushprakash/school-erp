import React, { useEffect, useState } from 'react';
import { Eye, Pencil, Search, UserPlus } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentsPage({ onNavigate }) {
    const [items, setItems] = useState([]);
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [status, setStatus] = useState('active');
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);

    const loadData = async () => {
        setLoading(true);
        try {
            const params = new URLSearchParams();
            if (classId) params.set('class_id', classId);
            if (sectionId) params.set('section_id', sectionId);
            if (status) params.set('status', status);
            if (search) params.set('q', search);
            const res = await apiRequest(`/api/school/student/list?${params.toString()}`);
            setItems(res.items || []);
            setClasses(res.classes || []);
            setSections(res.sections || []);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadData();
    }, [classId, sectionId, status]);

    const filteredSections = sections.filter((s) => !classId || String(s.class_id) === String(classId));

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                        Student List <span className="badge bg-light text-secondary border ms-1">{items.length}</span>
                    </h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Filter students by class, section, or status</div>
                </div>
                <div className="d-flex flex-wrap gap-2 align-items-center">
                    <select className="form-select form-select-sm" style={{ width: '130px' }} value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">All Classes</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '120px' }} value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">All Sections</option>
                        {filteredSections.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '110px' }} value={status} onChange={(e) => setStatus(e.target.value)}>
                        <option value="active">Active</option>
                        <option value="dropout">Dropout</option>
                        <option value="alumni">Alumni</option>
                        <option value="">All</option>
                    </select>
                    <form className="input-group input-group-sm" style={{ width: '200px' }} onSubmit={(e) => { e.preventDefault(); loadData(); }}>
                        <span className="input-group-text bg-white"><Search size={13} /></span>
                        <input type="text" className="form-control" placeholder="Name / Adm No..." value={search} onChange={(e) => setSearch(e.target.value)} />
                    </form>
                    {onNavigate && (
                        <button type="button" onClick={() => onNavigate('/school/students/new-admission')} className="btn btn-erp-cyan btn-sm">
                            <UserPlus size={14} /> New Admission
                        </button>
                    )}
                </div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ADM NO</th>
                            <th>STUDENT NAME</th>
                            <th>CLASS / SECTION</th>
                            <th>ROLL</th>
                            <th>FATHER NAME</th>
                            <th>PHONE</th>
                            <th>STATUS</th>
                            <th className="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={8} className="text-center py-4 text-muted">Loading students...</td></tr>
                        ) : items.length === 0 ? (
                            <tr><td colSpan={8} className="text-center py-4 text-muted">No students found.</td></tr>
                        ) : (
                            items.map((st) => (
                                <tr key={st.id}>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td className="fw-semibold text-dark">{st.name}</td>
                                    <td>{st.current_academic?.school_class?.name || '—'} {st.current_academic?.section?.name ? `- ${st.current_academic.section.name}` : ''}</td>
                                    <td>{st.current_academic?.roll_no || '—'}</td>
                                    <td>{st.family?.father_name || '—'}</td>
                                    <td>{st.student_mobile || st.family?.father_mobile || '—'}</td>
                                    <td>
                                        <span className={`badge ${st.status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'}`}>
                                            {st.status}
                                        </span>
                                    </td>
                                    <td className="text-end">
                                        {onNavigate && (
                                            <div className="d-inline-flex gap-1">
                                                <button type="button" onClick={() => onNavigate(`/school/students/student-show/${st.id}`)} className="btn btn-sm btn-light border" title="View Profile">
                                                    <Eye size={13} />
                                                </button>
                                                <button type="button" onClick={() => onNavigate(`/school/students/student-edit/${st.id}`)} className="btn btn-sm btn-light border" title="Edit">
                                                    <Pencil size={13} />
                                                </button>
                                            </div>
                                        )}
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

import React, { useEffect, useState } from 'react';
import { ArrowRightLeft } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function SectionTransferPage() {
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [targetSectionId, setTargetSectionId] = useState('');
    const [students, setStudents] = useState([]);
    const [selected, setSelected] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadStudents = async () => {
        const params = new URLSearchParams();
        if (classId) params.set('class_id', classId);
        if (sectionId) params.set('section_id', sectionId);
        const res = await apiRequest(`/api/school/student/actions?${params.toString()}`);
        setClasses(res.classes || []);
        setSections(res.sections || []);
        setStudents(res.students || []);
        setSelected([]);
    };

    useEffect(() => {
        loadStudents();
    }, []);

    const filteredSections = sections.filter((s) => String(s.class_id) === String(classId));

    const handleTransfer = async (e) => {
        e.preventDefault();
        if (selected.length === 0 || !targetSectionId) return;
        const res = await apiRequest('/api/school/student/actions/section-transfer', {
            method: 'POST',
            body: JSON.stringify({ student_ids: selected, target_section_id: Number(targetSectionId) }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadStudents();
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Section Transfer</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Move selected students to another section within the same class</div>
                </div>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- From Section --</option>
                        {filteredSections.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <button type="button" onClick={loadStudents} className="btn btn-erp-cyan btn-sm" disabled={!classId || !sectionId}>Load</button>
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            {students.length > 0 && (
                <form onSubmit={handleTransfer}>
                    <div className="d-flex gap-2 align-items-center mb-3">
                        <select className="form-select form-select-sm" style={{ width: '220px' }} value={targetSectionId} onChange={(e) => setTargetSectionId(e.target.value)} required>
                            <option value="">-- Target Section --</option>
                            {filteredSections.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                        </select>
                        <button type="submit" className="btn btn-erp-cyan btn-sm" disabled={selected.length === 0}>
                            <ArrowRightLeft size={14} /> Transfer ({selected.length})
                        </button>
                    </div>
                    <table className="table table-modern align-middle">
                        <thead><tr><th style={{ width: '40px' }}><input type="checkbox" onChange={(e) => setSelected(e.target.checked ? students.map((s) => s.id) : [])} /></th><th>ADM NO</th><th>NAME</th><th>ROLL</th></tr></thead>
                        <tbody>
                            {students.map((st) => (
                                <tr key={st.id}>
                                    <td><input type="checkbox" checked={selected.includes(st.id)} onChange={() => setSelected((p) => p.includes(st.id) ? p.filter((x) => x !== st.id) : [...p, st.id])} /></td>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td>{st.name}</td>
                                    <td>{st.academics?.[0]?.roll_no || '—'}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </form>
            )}
        </div>
    );
}


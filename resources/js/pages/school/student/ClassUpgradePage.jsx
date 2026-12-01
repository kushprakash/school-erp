import React, { useEffect, useState } from 'react';
import { TrendingUp } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ClassUpgradePage() {
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [sessions, setSessions] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [targetSessionId, setTargetSessionId] = useState('');
    const [targetClassId, setTargetClassId] = useState('');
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
        setSessions(res.sessions || []);
        setStudents(res.students || []);
        setSelected([]);
    };

    useEffect(() => {
        loadStudents();
    }, []);

    const handleUpgrade = async (e) => {
        e.preventDefault();
        if (selected.length === 0) return;
        const res = await apiRequest('/api/school/student/actions/class-upgrade', {
            method: 'POST',
            body: JSON.stringify({
                student_ids: selected,
                target_session_id: Number(targetSessionId),
                target_class_id: Number(targetClassId),
                target_section_id: Number(targetSectionId),
            }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadStudents();
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Class Upgrade / Promotion</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Promote students to the next class and academic session</div>
                </div>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- From Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- Section --</option>
                        {sections.filter((s) => String(s.class_id) === String(classId)).map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <button type="button" onClick={loadStudents} className="btn btn-erp-cyan btn-sm" disabled={!classId}>Load</button>
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            {students.length > 0 && (
                <form onSubmit={handleUpgrade}>
                    <div className="row g-2 mb-3">
                        <div className="col-md-3">
                            <select className="form-select form-select-sm" value={targetSessionId} onChange={(e) => setTargetSessionId(e.target.value)} required>
                                <option value="">-- Target Session --</option>
                                {sessions.map((s) => <option key={s.id} value={s.id}>{s.session_name}</option>)}
                            </select>
                        </div>
                        <div className="col-md-3">
                            <select className="form-select form-select-sm" value={targetClassId} onChange={(e) => { setTargetClassId(e.target.value); setTargetSectionId(''); }} required>
                                <option value="">-- Target Class --</option>
                                {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                            </select>
                        </div>
                        <div className="col-md-3">
                            <select className="form-select form-select-sm" value={targetSectionId} onChange={(e) => setTargetSectionId(e.target.value)} required>
                                <option value="">-- Target Section --</option>
                                {sections.filter((s) => String(s.class_id) === String(targetClassId)).map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                            </select>
                        </div>
                        <div className="col-md-3">
                            <button type="submit" className="btn btn-erp-cyan btn-sm w-100" disabled={selected.length === 0}>
                                <TrendingUp size={14} /> Promote ({selected.length})
                            </button>
                        </div>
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


import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ManageRollPage() {
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [students, setStudents] = useState([]);
    const [rolls, setRolls] = useState({});
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadStudents = async (cid = classId, sid = sectionId) => {
        const params = new URLSearchParams();
        if (cid) params.set('class_id', cid);
        if (sid) params.set('section_id', sid);
        const res = await apiRequest(`/api/school/student/actions?${params.toString()}`);
        setClasses(res.classes || []);
        setSections(res.sections || []);
        const list = res.students || [];
        setStudents(list);
        const map = {};
        list.forEach((s, idx) => {
            map[s.id] = s.academics?.[0]?.roll_no || idx + 1;
        });
        setRolls(map);
    };

    useEffect(() => {
        loadStudents();
    }, []);

    const filteredSections = sections.filter((s) => String(s.class_id) === String(classId));

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const order = students.map((s) => ({ student_id: s.id, roll_no: Number(rolls[s.id] || 0) }));
            const res = await apiRequest('/api/school/student/actions/roll-order', {
                method: 'POST',
                body: JSON.stringify({ class_id: Number(classId), section_id: Number(sectionId), order }),
            });
            setFeedback({ type: 'success', text: res.message });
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
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Manage Roll Numbers</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Assign and update student roll numbers by class &amp; section</div>
                </div>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- Section --</option>
                        {filteredSections.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <button type="button" onClick={() => loadStudents(classId, sectionId)} className="btn btn-erp-cyan btn-sm" disabled={!classId || !sectionId}>
                        Load
                    </button>
                </div>
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            {students.length > 0 && (
                <form onSubmit={handleSave}>
                    <table className="table table-modern align-middle">
                        <thead>
                            <tr><th>ADM NO</th><th>STUDENT NAME</th><th style={{ width: '140px' }}>ROLL NO</th></tr>
                        </thead>
                        <tbody>
                            {students.map((st) => (
                                <tr key={st.id}>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td>{st.name}</td>
                                    <td>
                                        <input
                                            type="number"
                                            className="form-control form-control-sm"
                                            value={rolls[st.id] ?? ''}
                                            onChange={(e) => setRolls({ ...rolls, [st.id]: e.target.value })}
                                            required
                                        />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                        <Save size={14} /> {saving ? 'Saving...' : 'Save Roll Numbers'}
                    </button>
                </form>
            )}
        </div>
    );
}


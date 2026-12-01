import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function MarksEntryPage() {
    const [meta, setMeta] = useState({ exams: [], classes: [], sections: [], subjects: [] });
    const [examId, setExamId] = useState('');
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [subjectId, setSubjectId] = useState('');
    const [students, setStudents] = useState([]);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const params = new URLSearchParams();
        if (examId) params.set('exam_id', examId);
        if (classId) params.set('class_id', classId);
        if (sectionId) params.set('section_id', sectionId);
        if (subjectId) params.set('subject_id', subjectId);
        const res = await apiRequest(`/api/school/exams/marks?${params.toString()}`);
        setMeta(res);
        setStudents(res.students || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/exams/marks', {
                method: 'POST',
                body: JSON.stringify({
                    exam_id: Number(examId),
                    class_id: Number(classId),
                    subject_id: Number(subjectId),
                    records: students.map((s) => ({
                        student_id: s.id,
                        marks_obtained: s.marks_obtained,
                        max_marks: s.max_marks,
                        is_absent: s.is_absent,
                        remarks: s.remarks,
                    })),
                }),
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
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Marks Entry</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Enter subject-wise exam marks for students</div>
                </div>
                <div className="d-flex flex-wrap gap-2">
                    <select className="form-select form-select-sm" style={{ width: '140px' }} value={examId} onChange={(e) => setExamId(e.target.value)}>
                        <option value="">-- Exam --</option>
                        {meta.exams.map((ex) => <option key={ex.id} value={ex.id}>{ex.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '130px' }} value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- Class --</option>
                        {meta.classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '120px' }} value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- Section --</option>
                        {meta.sections.filter((s) => String(s.class_id) === String(classId)).map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '140px' }} value={subjectId} onChange={(e) => setSubjectId(e.target.value)}>
                        <option value="">-- Subject --</option>
                        {meta.subjects.map((sub) => <option key={sub.id} value={sub.id}>{sub.name}</option>)}
                    </select>
                    <button type="button" onClick={loadData} className="btn btn-erp-cyan btn-sm" disabled={!examId || !classId || !subjectId}>Load</button>
                </div>
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            {students.length > 0 && (
                <form onSubmit={handleSave}>
                    <table className="table table-modern align-middle">
                        <thead><tr><th>ROLL</th><th>ADM NO</th><th>STUDENT</th><th style={{ width: '120px' }}>OBTAINED</th><th style={{ width: '100px' }}>MAX</th><th>ABSENT</th><th>REMARKS</th></tr></thead>
                        <tbody>
                            {students.map((st, idx) => (
                                <tr key={st.id}>
                                    <td>{st.roll_no}</td>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td>{st.name}</td>
                                    <td>
                                        <input type="number" step="0.01" className="form-control form-control-sm" value={st.marks_obtained} onChange={(e) => { const n = [...students]; n[idx] = { ...st, marks_obtained: e.target.value }; setStudents(n); }} />
                                    </td>
                                    <td>
                                        <input type="number" className="form-control form-control-sm" value={st.max_marks} onChange={(e) => { const n = [...students]; n[idx] = { ...st, max_marks: e.target.value }; setStudents(n); }} />
                                    </td>
                                    <td>
                                        <input type="checkbox" className="form-check-input" checked={st.is_absent} onChange={(e) => { const n = [...students]; n[idx] = { ...st, is_absent: e.target.checked }; setStudents(n); }} />
                                    </td>
                                    <td>
                                        <input type="text" className="form-control form-control-sm" value={st.remarks} onChange={(e) => { const n = [...students]; n[idx] = { ...st, remarks: e.target.value }; setStudents(n); }} />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm"><Save size={14} /> {saving ? 'Saving...' : 'Save Marks'}</button>
                </form>
            )}
        </div>
    );
}

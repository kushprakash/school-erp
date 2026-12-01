import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentAttendancePage() {
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [date, setDate] = useState(new Date().toISOString().slice(0, 10));
    const [students, setStudents] = useState([]);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (cid = classId, sid = sectionId, dt = date) => {
        const params = new URLSearchParams({ date: dt });
        if (cid) params.set('class_id', cid);
        if (sid) params.set('section_id', sid);
        const res = await apiRequest(`/api/school/attendance/student?${params.toString()}`);
        setClasses(res.classes || []);
        setSections(res.sections || []);
        setStudents(res.students || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const setStatusAll = (status) => {
        setStudents((prev) => prev.map((s) => ({ ...s, status })));
    };

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/attendance/student', {
                method: 'POST',
                body: JSON.stringify({
                    attendance_date: date,
                    records: students.map((s) => ({ student_id: s.id, status: s.status, remarks: s.remarks })),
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
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Attendance</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Mark daily student attendance by class &amp; section</div>
                </div>
                <div className="d-flex flex-wrap gap-2">
                    <select className="form-select form-select-sm" style={{ width: '140px' }} value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" style={{ width: '130px' }} value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- Section --</option>
                        {sections.filter((s) => String(s.class_id) === String(classId)).map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <input type="date" className="form-control form-control-sm" style={{ width: '150px' }} value={date} onChange={(e) => setDate(e.target.value)} />
                    <button type="button" onClick={() => loadData(classId, sectionId, date)} className="btn btn-erp-cyan btn-sm" disabled={!classId || !sectionId}>
                        Load
                    </button>
                </div>
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            {students.length > 0 && (
                <form onSubmit={handleSave}>
                    <div className="d-flex gap-2 mb-3">
                        <button type="button" className="btn btn-sm btn-outline-success" onClick={() => setStatusAll('present')}>Mark All Present</button>
                        <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => setStatusAll('absent')}>Mark All Absent</button>
                    </div>
                    <table className="table table-modern align-middle">
                        <thead>
                            <tr><th>ROLL</th><th>ADM NO</th><th>STUDENT NAME</th><th>STATUS</th><th>REMARKS</th></tr>
                        </thead>
                        <tbody>
                            {students.map((st, idx) => (
                                <tr key={st.id}>
                                    <td>{st.roll_no}</td>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td>{st.name}</td>
                                    <td>
                                        <select
                                            className="form-select form-select-sm"
                                            style={{ width: '130px' }}
                                            value={st.status}
                                            onChange={(e) => {
                                                const next = [...students];
                                                next[idx] = { ...st, status: e.target.value };
                                                setStudents(next);
                                            }}
                                        >
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="late">Late</option>
                                            <option value="half_day">Half Day</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            value={st.remarks}
                                            onChange={(e) => {
                                                const next = [...students];
                                                next[idx] = { ...st, remarks: e.target.value };
                                                setStudents(next);
                                            }}
                                        />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                        <Save size={14} /> {saving ? 'Saving...' : 'Save Attendance'}
                    </button>
                </form>
            )}
        </div>
    );
}

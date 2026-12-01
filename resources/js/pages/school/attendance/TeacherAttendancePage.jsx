import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function TeacherAttendancePage() {
    const [date, setDate] = useState(new Date().toISOString().slice(0, 10));
    const [items, setItems] = useState([]);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (dt = date) => {
        const res = await apiRequest(`/api/school/attendance/teacher?date=${dt}`);
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const res = await apiRequest('/api/school/attendance/teacher', {
                method: 'POST',
                body: JSON.stringify({
                    attendance_date: date,
                    records: items.map((t) => ({ teacher_id: t.id, status: t.status, remarks: t.remarks })),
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
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Teacher Attendance</h6>
                <div className="d-flex gap-2">
                    <input type="date" className="form-control form-control-sm" value={date} onChange={(e) => { setDate(e.target.value); loadData(e.target.value); }} />
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <form onSubmit={handleSave}>
                <table className="table table-modern align-middle">
                    <thead><tr><th>CODE</th><th>TEACHER NAME</th><th>STATUS</th><th>REMARKS</th></tr></thead>
                    <tbody>
                        {items.map((t, idx) => (
                            <tr key={t.id}>
                                <td className="fw-bold">{t.employee_code}</td>
                                <td>{t.name}</td>
                                <td>
                                    <select className="form-select form-select-sm" style={{ width: '130px' }} value={t.status} onChange={(e) => { const n = [...items]; n[idx] = { ...t, status: e.target.value }; setItems(n); }}>
                                        <option value="present">Present</option>
                                        <option value="absent">Absent</option>
                                        <option value="late">Late</option>
                                        <option value="leave">On Leave</option>
                                    </select>
                                </td>
                                <td><input type="text" className="form-control form-control-sm" value={t.remarks} onChange={(e) => { const n = [...items]; n[idx] = { ...t, remarks: e.target.value }; setItems(n); }} /></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
                <button type="submit" disabled={saving || items.length === 0} className="btn btn-erp-cyan btn-sm"><Save size={14} /> {saving ? 'Saving...' : 'Save Teacher Attendance'}</button>
            </form>
        </div>
    );
}

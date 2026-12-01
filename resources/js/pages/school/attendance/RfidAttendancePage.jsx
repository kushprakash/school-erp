import React, { useEffect, useState } from 'react';
import { ScanLine } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function RfidAttendancePage() {
    const [cardNo, setCardNo] = useState('');
    const [items, setItems] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/attendance/rfid');
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleScan = async (e) => {
        e.preventDefault();
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/attendance/rfid', {
                method: 'POST',
                body: JSON.stringify({ card_no: cardNo }),
            });
            setFeedback({ type: 'success', text: res.message });
            setCardNo('');
            loadData();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    return (
        <div className="erp-section-card">
            <div className="pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>RFID Card Attendance</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Scan student RFID or Admission Number to mark present</div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <form onSubmit={handleScan} className="d-flex gap-2 mb-4" style={{ maxWidth: '420px' }}>
                <input type="text" className="form-control form-control-sm" placeholder="Scan RFID / Admission No..." value={cardNo} onChange={(e) => setCardNo(e.target.value)} required autoFocus />
                <button type="submit" className="btn btn-erp-cyan btn-sm"><ScanLine size={14} /> Mark</button>
            </form>
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>STUDENT</th><th>ADM NO</th><th>DATE</th><th>STATUS</th><th>REMARKS</th></tr></thead>
                <tbody>
                    {items.map((r) => (
                        <tr key={r.id}>
                            <td className="fw-bold">{r.student?.name || `#${r.student_id}`}</td>
                            <td>{r.student?.admission_no || '—'}</td>
                            <td>{r.attendance_date}</td>
                            <td><span className="badge bg-success-subtle text-success">{r.status}</span></td>
                            <td className="small text-muted">{r.remarks || '—'}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}


import React, { useEffect, useState } from 'react';
import { Calculator } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ResultGenerationPage() {
    const [exams, setExams] = useState([]);
    const [classes, setClasses] = useState([]);
    const [items, setItems] = useState([]);
    const [examId, setExamId] = useState('');
    const [classId, setClassId] = useState('');
    const [feedback, setFeedback] = useState(null);

    const loadData = async (eid = examId) => {
        const res = await apiRequest(`/api/school/exams/results${eid ? `?exam_id=${eid}` : ''}`);
        setExams(res.exams || []);
        setClasses(res.classes || []);
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleGenerate = async () => {
        if (!examId || !classId) return;
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/exams/results/generate', {
                method: 'POST',
                body: JSON.stringify({ exam_id: Number(examId), class_id: Number(classId) }),
            });
            setFeedback({ type: 'success', text: res.message });
            loadData(examId);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Result Generation</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Compute totals, percentages, grades, and class ranks</div>
                </div>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={examId} onChange={(e) => { setExamId(e.target.value); loadData(e.target.value); }}>
                        <option value="">-- Exam --</option>
                        {exams.map((ex) => <option key={ex.id} value={ex.id}>{ex.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => setClassId(e.target.value)}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <button type="button" onClick={handleGenerate} className="btn btn-erp-cyan btn-sm" disabled={!examId || !classId}>
                        <Calculator size={14} /> Process Results
                    </button>
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <table className="table table-modern align-middle mb-0">
                <thead><tr><th>RANK</th><th>STUDENT</th><th>EXAM</th><th>OBTAINED / TOTAL</th><th>%</th><th>GRADE</th><th>STATUS</th></tr></thead>
                <tbody>
                    {items.length === 0 ? (
                        <tr><td colSpan={7} className="text-center py-4 text-muted">No results generated yet.</td></tr>
                    ) : items.map((r) => (
                        <tr key={r.id}>
                            <td className="fw-bold">#{r.rank || '-'}</td>
                            <td className="fw-semibold">{r.student?.name || `#${r.student_id}`}</td>
                            <td>{r.exam?.name || '—'}</td>
                            <td>{r.obtained_marks} / {r.total_marks}</td>
                            <td className="fw-bold">{r.percentage}%</td>
                            <td><span className="badge bg-info-subtle text-info">{r.grade}</span></td>
                            <td><span className={`badge ${r.status === 'pass' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'}`}>{r.status}</span></td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

import React, { useEffect, useState } from 'react';
import { apiRequest } from '../../../services/api';

export default function ExamRankingPage() {
    const [exams, setExams] = useState([]);
    const [examId, setExamId] = useState('');
    const [items, setItems] = useState([]);

    const loadData = async (eid = examId) => {
        const res = await apiRequest(`/api/school/exams/results${eid ? `?exam_id=${eid}` : ''}`);
        setExams(res.exams || []);
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Ranking &amp; Merit List</h6>
                <select className="form-select form-select-sm" style={{ width: '200px' }} value={examId} onChange={(e) => { setExamId(e.target.value); loadData(e.target.value); }}>
                    <option value="">All Exams</option>
                    {exams.map((ex) => <option key={ex.id} value={ex.id}>{ex.name}</option>)}
                </select>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>RANK</th><th>STUDENT</th><th>CLASS</th><th>MARKS</th><th>PERCENTAGE</th><th>GRADE</th></tr></thead>
                    <tbody>
                        {items.length === 0 ? (
                            <tr><td colSpan={6} className="text-center py-4 text-muted">No ranking data found.</td></tr>
                        ) : items.map((r, i) => (
                            <tr key={r.id}>
                                <td className="fw-bold text-info">#{r.rank || i + 1}</td>
                                <td className="fw-bold">{r.student?.name || `#${r.student_id}`}</td>
                                <td>{r.school_class?.name || '—'}</td>
                                <td>{r.obtained_marks} / {r.total_marks}</td>
                                <td className="fw-bold">{r.percentage}%</td>
                                <td><span className="badge bg-info-subtle text-info">{r.grade}</span></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}


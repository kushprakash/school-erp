import React, { useEffect, useState } from 'react';
import { Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ReportCardPage() {
    const [exams, setExams] = useState([]);
    const [students, setStudents] = useState([]);
    const [examId, setExamId] = useState('');
    const [studentId, setStudentId] = useState('');
    const [card, setCard] = useState(null);

    const loadCard = async () => {
        const params = new URLSearchParams();
        if (examId) params.set('exam_id', examId);
        if (studentId) params.set('student_id', studentId);
        const res = await apiRequest(`/api/school/exams/report-card?${params.toString()}`);
        setExams(res.exams || []);
        setStudents(res.students || []);
        setCard(res.card || null);
    };

    useEffect(() => {
        loadCard();
    }, []);

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom d-print-none">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Report Card</h6>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={examId} onChange={(e) => setExamId(e.target.value)}>
                        <option value="">-- Exam --</option>
                        {exams.map((ex) => <option key={ex.id} value={ex.id}>{ex.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={studentId} onChange={(e) => setStudentId(e.target.value)}>
                        <option value="">-- Student --</option>
                        {students.map((s) => <option key={s.id} value={s.id}>{s.admission_no} - {s.name}</option>)}
                    </select>
                    <button type="button" onClick={loadCard} className="btn btn-erp-cyan btn-sm" disabled={!examId || !studentId}>View</button>
                    {card && <button type="button" onClick={() => window.print()} className="btn btn-erp-outline btn-sm"><Printer size={14} /> Print</button>}
                </div>
            </div>

            {card && (
                <div className="border rounded-4 p-4">
                    <div className="text-center border-bottom pb-3 mb-3">
                        <h5 className="fw-bold mb-1">{card.exam?.name || 'Examination'} - REPORT CARD</h5>
                        <div className="small text-muted">
                            Student: <strong>{card.student?.name}</strong> &bull; Adm No: <strong>{card.student?.admission_no}</strong> &bull; Class: <strong>{card.student?.current_academic?.school_class?.name} - {card.student?.current_academic?.section?.name}</strong>
                        </div>
                    </div>
                    <table className="table table-bordered align-middle mb-3">
                        <thead><tr><th>Subject</th><th className="text-end">Max Marks</th><th className="text-end">Obtained</th><th>Remarks</th></tr></thead>
                        <tbody>
                            {(card.marks || []).map((m) => (
                                <tr key={m.id}>
                                    <td className="fw-semibold">{m.subject?.name || `Subject #${m.subject_id}`}</td>
                                    <td className="text-end">{m.max_marks}</td>
                                    <td className="text-end fw-bold">{m.is_absent ? 'AB' : m.marks_obtained}</td>
                                    <td>{m.remarks || '—'}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                    {card.result && (
                        <div className="d-flex justify-content-between bg-light rounded-3 p-3 small fw-bold">
                            <span>Total: {card.result.obtained_marks} / {card.result.total_marks}</span>
                            <span>Percentage: {card.result.percentage}%</span>
                            <span>Grade: {card.result.grade}</span>
                            <span>Rank: #{card.result.rank || '-'}</span>
                            <span className={card.result.status === 'pass' ? 'text-success' : 'text-danger'}>Result: {card.result.status?.toUpperCase()}</span>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}

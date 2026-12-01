import React, { useEffect, useState } from 'react';
import { Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function AdmitCardPage() {
    const [exams, setExams] = useState([]);
    const [classes, setClasses] = useState([]);
    const [examId, setExamId] = useState('');
    const [classId, setClassId] = useState('');
    const [students, setStudents] = useState([]);
    const [examSubjects, setExamSubjects] = useState([]);

    const loadData = async () => {
        const params = new URLSearchParams();
        if (examId) params.set('exam_id', examId);
        if (classId) params.set('class_id', classId);
        const res = await apiRequest(`/api/school/exams/admit-cards?${params.toString()}`);
        setExams(res.exams || []);
        setClasses(res.classes || []);
        setStudents(res.students || []);
        setExamSubjects(res.exam_subjects || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const activeExam = exams.find((e) => String(e.id) === String(examId));

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom d-print-none">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Admit Card Generator</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Generate and print exam admit cards for students</div>
                </div>
                <div className="d-flex gap-2">
                    <select className="form-select form-select-sm" value={examId} onChange={(e) => setExamId(e.target.value)}>
                        <option value="">-- Exam --</option>
                        {exams.map((ex) => <option key={ex.id} value={ex.id}>{ex.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => setClassId(e.target.value)}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <button type="button" onClick={loadData} className="btn btn-erp-cyan btn-sm" disabled={!examId || !classId}>Generate</button>
                    {students.length > 0 && (
                        <button type="button" onClick={() => window.print()} className="btn btn-erp-outline btn-sm"><Printer size={14} /> Print All</button>
                    )}
                </div>
            </div>

            <div className="row g-3">
                {students.map((st) => (
                    <div key={st.id} className="col-md-6">
                        <div className="border rounded-3 p-3">
                            <div className="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <div>
                                    <div className="fw-bold text-dark">{activeExam?.name || 'Examination'} - ADMIT CARD</div>
                                    <div className="small text-muted">Adm No: {st.admission_no}</div>
                                </div>
                                <span className="badge bg-info-subtle text-info align-self-start">Roll #{st.current_academic?.roll_no || '-'}</span>
                            </div>
                            <div className="small mb-2">
                                <strong>Name:</strong> {st.name} &bull; <strong>Class:</strong> {st.current_academic?.school_class?.name} - {st.current_academic?.section?.name}
                            </div>
                            {examSubjects.length > 0 && (
                                <table className="table table-sm table-bordered mb-0" style={{ fontSize: '11.5px' }}>
                                    <thead><tr><th>Subject</th><th>Date</th></tr></thead>
                                    <tbody>
                                        {examSubjects.map((es) => (
                                            <tr key={es.id}><td>{es.subject?.name}</td><td>{es.exam_date || 'TBA'}</td></tr>
                                        ))}
                                    </tbody>
                                </table>
                            )}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}


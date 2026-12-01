import React, { useEffect, useState } from 'react';
import { Award, Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function IssueCertificatePage({ certType = 'bonafide', title = 'Issue Certificate' }) {
    const [items, setItems] = useState([]);
    const [students, setStudents] = useState([]);
    const [studentId, setStudentId] = useState('');
    const [remarks, setRemarks] = useState('');
    const [printingCert, setPrintingCert] = useState(null);
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest(`/api/school/certificates?type=${certType}`);
        setItems(res.items || []);
        setStudents(res.students || []);
    };

    useEffect(() => {
        loadData();
    }, [certType]);

    const handleIssue = async (e) => {
        e.preventDefault();
        setFeedback(null);
        const res = await apiRequest('/api/school/certificates', {
            method: 'POST',
            body: JSON.stringify({ student_id: Number(studentId), certificate_type: certType, remarks }),
        });
        setFeedback({ type: 'success', text: res.message });
        setStudentId('');
        setRemarks('');
        loadData();
    };

    if (printingCert) {
        return (
            <div className="erp-section-card">
                <div className="d-flex justify-content-between mb-3 d-print-none">
                    <button type="button" onClick={() => setPrintingCert(null)} className="btn btn-erp-outline btn-sm">Back</button>
                    <button type="button" onClick={() => window.print()} className="btn btn-erp-cyan btn-sm"><Printer size={14} /> Print Certificate</button>
                </div>
                <div className="border border-2 rounded-4 p-5 text-center">
                    <h4 className="fw-bold text-uppercase mb-2">{printingCert.certificate_type} CERTIFICATE</h4>
                    <div className="small text-muted mb-4">Certificate No: {printingCert.certificate_no} &bull; Date: {printingCert.issue_date}</div>
                    <p className="fs-6 lh-lg">
                        This is to certify that <strong>{printingCert.student?.name}</strong> (Admission No: <strong>{printingCert.student?.admission_no}</strong>)
                        is/was a bonafide student of this institution. {printingCert.remarks || ''}
                    </p>
                    <div className="mt-5 pt-4 d-flex justify-content-between px-4 small fw-bold">
                        <span>Class Teacher</span>
                        <span>Principal Signature</span>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="row g-3">
            <div className="col-lg-4">
                <div className="erp-section-card">
                    <h6 className="fw-bold text-dark pb-2 mb-3 border-bottom">{title}</h6>
                    {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
                    <form onSubmit={handleIssue}>
                        <div className="mb-2">
                            <label className="form-label small fw-bold text-muted">STUDENT *</label>
                            <select className="form-select form-select-sm" value={studentId} onChange={(e) => setStudentId(e.target.value)} required>
                                <option value="">-- Select Student --</option>
                                {students.map((s) => <option key={s.id} value={s.id}>{s.admission_no} - {s.name}</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label className="form-label small fw-bold text-muted">REMARKS / PURPOSE</label>
                            <textarea rows={3} className="form-control form-control-sm" value={remarks} onChange={(e) => setRemarks(e.target.value)} />
                        </div>
                        <button type="submit" className="btn btn-erp-cyan btn-sm w-100"><Award size={14} /> Issue Certificate</button>
                    </form>
                </div>
            </div>
            <div className="col-lg-8">
                <div className="erp-section-card p-0 overflow-hidden">
                    <div className="px-4 py-3 border-bottom"><h6 className="fw-bold text-dark mb-0">Issued {title}s</h6></div>
                    <table className="table table-modern align-middle mb-0">
                        <thead><tr><th>CERT NO</th><th>STUDENT</th><th>ISSUE DATE</th><th className="text-end">PRINT</th></tr></thead>
                        <tbody>
                            {items.length === 0 ? (
                                <tr><td colSpan={4} className="text-center py-4 text-muted">No certificates issued yet.</td></tr>
                            ) : items.map((c) => (
                                <tr key={c.id}>
                                    <td className="fw-bold">{c.certificate_no}</td>
                                    <td>{c.student?.name || `#${c.student_id}`}</td>
                                    <td>{c.issue_date}</td>
                                    <td className="text-end">
                                        <button type="button" onClick={() => setPrintingCert(c)} className="btn btn-sm btn-erp-outline"><Printer size={13} /> Print</button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}

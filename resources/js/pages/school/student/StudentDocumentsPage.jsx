import React, { useEffect, useState } from 'react';
import { ExternalLink, FolderOpen, Plus, Trash2, X } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentDocumentsPage() {
    const [students, setStudents] = useState([]);
    const [loading, setLoading] = useState(true);
    const [activeStudent, setActiveStudent] = useState(null);
    const [docs, setDocs] = useState([]);
    const [docType, setDocType] = useState('Aadhar Card');
    const [docName, setDocName] = useState('');
    const [docNumber, setDocNumber] = useState('');
    const [file, setFile] = useState(null);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadStudents = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/student/documents');
            setStudents(res.items || []);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadStudents();
    }, []);

    const openDocs = async (st) => {
        setActiveStudent(st);
        setFeedback(null);
        const res = await apiRequest(`/api/school/student/${st.id}/documents`);
        setDocs(res.documents || []);
    };

    const handleAddDoc = async (e) => {
        e.preventDefault();
        if (!activeStudent) return;
        setSaving(true);
        setFeedback(null);
        try {
            const fd = new FormData();
            fd.append('document_type', docType);
            fd.append('document_name', docName);
            if (docNumber) fd.append('document_number', docNumber);
            if (file) fd.append('file', file);

            const res = await apiRequest(`/api/school/student/${activeStudent.id}/documents`, {
                method: 'POST',
                body: fd,
            });
            setFeedback({ type: 'success', text: res.message });
            setDocName('');
            setDocNumber('');
            setFile(null);
            e.target.reset();
            await openDocs(activeStudent);
            loadStudents();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    const handleDeleteDoc = async (docId) => {
        await apiRequest(`/api/school/student/documents/${docId}`, { method: 'DELETE' });
        await openDocs(activeStudent);
        loadStudents();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Documents</h6>
                <div className="text-muted" style={{ fontSize: '11.5px' }}>Manage student birth certificates, Aadhar cards, TC, and uploaded files</div>
            </div>
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ADM NO</th>
                            <th>STUDENT NAME</th>
                            <th>CLASS</th>
                            <th>DOCUMENTS</th>
                            <th className="text-end">MANAGE</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr><td colSpan={5} className="text-center py-4 text-muted">Loading...</td></tr>
                        ) : students.map((st) => (
                            <tr key={st.id}>
                                <td className="fw-bold">{st.admission_no}</td>
                                <td className="fw-semibold">{st.name}</td>
                                <td>{st.current_academic?.school_class?.name || '—'} {st.current_academic?.section?.name ? `- ${st.current_academic.section.name}` : ''}</td>
                                <td><span className="badge bg-info-subtle text-info">{st.documents_count || 0} files</span></td>
                                <td className="text-end">
                                    <button type="button" onClick={() => openDocs(st)} className="btn btn-erp-outline btn-sm">
                                        <FolderOpen size={13} /> Manage
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {activeStudent && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div className="modal-content border-0 shadow-lg rounded-4">
                            <div className="modal-header border-bottom px-4 py-3">
                                <h6 className="modal-title fw-bold">Documents: {activeStudent.name} ({activeStudent.admission_no})</h6>
                                <button type="button" className="btn btn-sm btn-light border-0" onClick={() => setActiveStudent(null)}><X size={16} /></button>
                            </div>
                            <div className="modal-body p-4">
                                {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
                                <form onSubmit={handleAddDoc} className="row g-2 mb-4 align-items-end">
                                    <div className="col-md-3">
                                        <label className="form-label small fw-bold text-muted">DOCUMENT TYPE</label>
                                        <select className="form-select form-select-sm" value={docType} onChange={(e) => setDocType(e.target.value)}>
                                            <option value="Aadhar Card">Aadhar Card</option>
                                            <option value="Birth Certificate">Birth Certificate</option>
                                            <option value="Transfer Certificate">Transfer Certificate</option>
                                            <option value="Marksheet">Marksheet</option>
                                            <option value="Caste Certificate">Caste Certificate</option>
                                            <option value="Income Certificate">Income Certificate</option>
                                            <option value="Passport Photo">Passport Photo</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div className="col-md-3">
                                        <label className="form-label small fw-bold text-muted">DOCUMENT TITLE *</label>
                                        <input type="text" className="form-control form-control-sm" placeholder="e.g. Student Aadhar" value={docName} onChange={(e) => setDocName(e.target.value)} required />
                                    </div>
                                    <div className="col-md-2">
                                        <label className="form-label small fw-bold text-muted">DOCUMENT NUMBER</label>
                                        <input type="text" className="form-control form-control-sm" placeholder="e.g. 1234-5678-9012" value={docNumber} onChange={(e) => setDocNumber(e.target.value)} />
                                    </div>
                                    <div className="col-md-3">
                                        <label className="form-label small fw-bold text-muted">UPLOAD FILE (PDF/IMG)</label>
                                        <input type="file" className="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.webp" onChange={(e) => setFile(e.target.files?.[0] || null)} />
                                    </div>
                                    <div className="col-md-1">
                                        <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm w-100">
                                            <Plus size={13} /> {saving ? '...' : 'Add'}
                                        </button>
                                    </div>
                                </form>
                                <div className="table-responsive">
                                    <table className="table table-sm table-bordered align-middle mb-0">
                                        <thead className="table-light">
                                            <tr>
                                                <th>Type</th>
                                                <th>Title</th>
                                                <th>Document Number</th>
                                                <th>File</th>
                                                <th className="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {docs.length === 0 ? (
                                                <tr><td colSpan={5} className="text-center text-muted py-3">No documents uploaded.</td></tr>
                                            ) : docs.map((d) => (
                                                <tr key={d.id}>
                                                    <td><span className="badge bg-info-subtle text-info">{d.document_type}</span></td>
                                                    <td className="fw-semibold">{d.document_name || '—'}</td>
                                                    <td>{d.document_number || '—'}</td>
                                                    <td>
                                                        {d.file_path ? (
                                                            <a href={`/${d.file_path.replace(/^\/+/, '')}`} target="_blank" rel="noreferrer" className="btn btn-sm btn-light border d-inline-flex align-items-center gap-1">
                                                                <ExternalLink size={12} /> View File
                                                            </a>
                                                        ) : (
                                                            <span className="text-muted small">No file</span>
                                                        )}
                                                    </td>
                                                    <td className="text-end">
                                                        <button type="button" onClick={() => handleDeleteDoc(d.id)} className="btn btn-sm btn-light text-danger border"><Trash2 size={12} /></button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

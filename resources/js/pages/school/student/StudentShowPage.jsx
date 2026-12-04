import React, { useEffect, useState } from 'react';
import { ArrowLeft, Copy, Check, KeyRound, Lock, Pencil } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentShowPage({ routeParam, onNavigate }) {
    const [student, setStudent] = useState(null);
    const [canViewCreds, setCanViewCreds] = useState(false);
    const [creds, setCreds] = useState(null);
    const [copied, setCopied] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        if (!routeParam) return;
        setError('');
        apiRequest(`/api/school/student/${routeParam}`)
            .then((res) => {
                setStudent(res.student);
                setCanViewCreds(Boolean(res.can_view_credentials));
                setCreds(res.portal_credentials || null);
            })
            .catch((err) => {
                setError(err.message || 'Unable to load student profile.');
            })
            .finally(() => setLoading(false));
    }, [routeParam]);

    const copyText = (val, key) => {
        if (!val) return;
        navigator.clipboard?.writeText(String(val));
        setCopied(key);
        setTimeout(() => setCopied(''), 1500);
    };

    if (loading) return <div className="erp-section-card text-muted">Loading student profile...</div>;
    if (error || !student) {
        return (
            <div className="erp-section-card">
                <div className="text-danger small fw-semibold mb-2">{error || 'Student not found.'}</div>
                <button type="button" onClick={() => onNavigate('/school/students/students')} className="btn btn-erp-outline btn-sm">
                    <ArrowLeft size={14} /> Back to List
                </button>
            </div>
        );
    }

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '16px' }}>{student.name}</h6>
                    <div className="text-muted small">Admission No: {student.admission_no} &bull; Status: {student.status}</div>
                </div>
                <div className="d-flex gap-2">
                    <button type="button" onClick={() => onNavigate('/school/students/students')} className="btn btn-erp-outline btn-sm">
                        <ArrowLeft size={14} /> Back to List
                    </button>
                    <button type="button" onClick={() => onNavigate(`/school/students/student-edit/${student.id}`)} className="btn btn-erp-cyan btn-sm">
                        <Pencil size={14} /> Edit Profile
                    </button>
                </div>
            </div>

            <div className="row g-3 mb-3">
                <div className="col-md-6">
                    <div className="border rounded-3 p-3 h-100">
                        <h6 className="fw-bold small text-uppercase text-muted mb-2">Personal Details</h6>
                        <div className="small"><strong>Gender:</strong> {student.gender || '—'}</div>
                        <div className="small"><strong>DOB:</strong> {student.dob ? String(student.dob).slice(0, 10) : '—'}</div>
                        <div className="small"><strong>Blood Group:</strong> {student.blood_group || '—'}</div>
                        <div className="small"><strong>Phone:</strong> {student.student_mobile || student.phone || '—'}</div>
                        <div className="small"><strong>Email:</strong> {student.student_email || student.email || '—'}</div>
                        <div className="small"><strong>Address:</strong> {student.family?.address || student.address || '—'}</div>
                    </div>
                </div>
                <div className="col-md-6">
                    <div className="border rounded-3 p-3 h-100">
                        <h6 className="fw-bold small text-uppercase text-muted mb-2">Family &amp; Current Academic</h6>
                        <div className="small"><strong>Class:</strong> {student.current_academic?.school_class?.name || '—'}</div>
                        <div className="small"><strong>Section:</strong> {student.current_academic?.section?.name || '—'}</div>
                        <div className="small"><strong>Roll No:</strong> {student.current_academic?.roll_no || '—'}</div>
                        <div className="small"><strong>Main Parent:</strong> {student.family?.primary_contact || 'father'}</div>
                        <div className="small"><strong>Father:</strong> {student.family?.father_name || '—'} ({student.family?.father_mobile || '—'})</div>
                        <div className="small"><strong>Father Edu / Occ:</strong> {student.family?.father_education || '—'} / {student.family?.father_occupation || '—'}</div>
                        <div className="small"><strong>Mother:</strong> {student.family?.mother_name || '—'} ({student.family?.mother_mobile || '—'})</div>
                        <div className="small"><strong>Mother Edu / Occ:</strong> {student.family?.mother_education || '—'} / {student.family?.mother_occupation || '—'}</div>
                    </div>
                </div>
            </div>

            {/* Student & Parent Portal Login Credentials (Permission-Gated) */}
            {canViewCreds && creds ? (
                <div className="border rounded-3 p-3 bg-light">
                    <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
                        <h6 className="fw-bold small text-uppercase text-primary mb-0 d-flex align-items-center gap-1">
                            <KeyRound size={15} /> Student &amp; Parent Portal Login Details
                        </h6>
                        <a href={creds.portal_url} target="_blank" rel="noreferrer" className="btn btn-sm btn-erp-outline py-0 px-2">
                            Open Login Page
                        </a>
                    </div>
                    <div className="row g-3 small">
                        <div className="col-md-6">
                            <div className="bg-white border rounded-3 p-2">
                                <div className="fw-bold text-dark mb-1">Student Login</div>
                                <div className="d-flex justify-content-between py-1 border-bottom">
                                    <span className="text-muted">Login ID:</span>
                                    <span className="fw-semibold">
                                        {creds.student_login_id}
                                        <button type="button" onClick={() => copyText(student.admission_no, 'stu_id')} className="btn btn-link btn-sm p-0 ms-2">
                                            {copied === 'stu_id' ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                        </button>
                                    </span>
                                </div>
                                <div className="d-flex justify-content-between pt-1">
                                    <span className="text-muted">Password:</span>
                                    <span className="fw-bold font-monospace">
                                        {creds.student_password}
                                        <button type="button" onClick={() => copyText(creds.student_password, 'stu_pw')} className="btn btn-link btn-sm p-0 ms-2">
                                            {copied === 'stu_pw' ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div className="col-md-6">
                            <div className="bg-white border rounded-3 p-2">
                                <div className="fw-bold text-dark mb-1">Parent Login ({creds.parent_type})</div>
                                <div className="d-flex justify-content-between py-1 border-bottom">
                                    <span className="text-muted">Login ID:</span>
                                    <span className="fw-semibold">
                                        {creds.parent_login_id || '—'}
                                        {creds.parent_login_id && (
                                            <button type="button" onClick={() => copyText(creds.parent_login_id.split(' / ')[0], 'par_id')} className="btn btn-link btn-sm p-0 ms-2">
                                                {copied === 'par_id' ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                            </button>
                                        )}
                                    </span>
                                </div>
                                <div className="d-flex justify-content-between pt-1">
                                    <span className="text-muted">Password:</span>
                                    <span className="fw-bold font-monospace">
                                        {creds.parent_password}
                                        <button type="button" onClick={() => copyText(creds.parent_password, 'par_pw')} className="btn btn-link btn-sm p-0 ms-2">
                                            {copied === 'par_pw' ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            ) : (
                <div className="border rounded-3 p-3 bg-light small text-muted d-flex align-items-center gap-2">
                    <Lock size={15} /> Portal Login Credentials are restricted. Grant <code>portal_credentials.view</code> permission in Role Permissions to view.
                </div>
            )}
        </div>
    );
}


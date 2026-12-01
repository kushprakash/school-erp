import React, { useEffect, useState } from 'react';
import { ArrowLeft, Pencil } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentShowPage({ routeParam, onNavigate }) {
    const [student, setStudent] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        if (!routeParam) return;
        apiRequest(`/api/school/student/${routeParam}`)
            .then((res) => setStudent(res.student))
            .finally(() => setLoading(false));
    }, [routeParam]);

    if (loading) return <div className="erp-section-card text-muted">Loading student profile...</div>;
    if (!student) return <div className="erp-section-card text-danger">Student not found.</div>;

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

            <div className="row g-3">
                <div className="col-md-6">
                    <div className="border rounded-3 p-3 h-100">
                        <h6 className="fw-bold small text-uppercase text-muted mb-2">Personal Details</h6>
                        <div className="small"><strong>Gender:</strong> {student.gender || '—'}</div>
                        <div className="small"><strong>DOB:</strong> {student.dob || '—'}</div>
                        <div className="small"><strong>Blood Group:</strong> {student.blood_group || '—'}</div>
                        <div className="small"><strong>Phone:</strong> {student.phone || '—'}</div>
                        <div className="small"><strong>Email:</strong> {student.email || '—'}</div>
                        <div className="small"><strong>Address:</strong> {student.address || '—'}</div>
                    </div>
                </div>
                <div className="col-md-6">
                    <div className="border rounded-3 p-3 h-100">
                        <h6 className="fw-bold small text-uppercase text-muted mb-2">Family &amp; Current Academic</h6>
                        <div className="small"><strong>Class:</strong> {student.current_academic?.school_class?.name || '—'}</div>
                        <div className="small"><strong>Section:</strong> {student.current_academic?.section?.name || '—'}</div>
                        <div className="small"><strong>Roll No:</strong> {student.current_academic?.roll_no || '—'}</div>
                        <div className="small"><strong>Father:</strong> {student.family?.father_name || '—'} ({student.family?.father_phone || '—'})</div>
                        <div className="small"><strong>Mother:</strong> {student.family?.mother_name || '—'}</div>
                        <div className="small"><strong>House:</strong> {student.house?.name || '—'}</div>
                    </div>
                </div>
            </div>
        </div>
    );
}


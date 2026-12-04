import React, { useEffect, useState } from 'react';
import { ArrowLeft, Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentEditPage({ routeParam, onNavigate }) {
    const [form, setForm] = useState(null);
    const [meta, setMeta] = useState({ blood_groups: [], educations: [], occupations: [] });
    const [loadError, setLoadError] = useState('');
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/student/meta')
            .then((m) => setMeta({
                blood_groups: m?.blood_groups || [],
                educations: m?.educations || [],
                occupations: m?.occupations || [],
            }))
            .catch(() => {});
    }, []);

    useEffect(() => {
        if (!routeParam) {
            setLoadError('Missing student ID in URL.');
            return;
        }
        setLoadError('');
        apiRequest(`/api/school/student/${routeParam}`)
            .then((res) => {
                const s = res.student;
                if (!s) {
                    setLoadError('Student record not found.');
                    return;
                }
                setForm({
                    name: s.name || '',
                    gender: s.gender || 'Male',
                    dob: s.dob ? String(s.dob).slice(0, 10) : '',
                    blood_group: s.blood_group || '',
                    phone: s.student_mobile || s.phone || '',
                    email: s.student_email || s.email || '',
                    address: s.family?.address || s.address || '',
                    status: s.status || 'active',
                    primary_contact: ['father', 'mother', 'guardian'].includes(s.family?.primary_contact) ? s.family.primary_contact : 'father',
                    parent_email: s.family?.parent_email || '',
                    father_name: s.family?.father_name || '',
                    father_phone: s.family?.father_mobile || s.family?.father_phone || '',
                    father_education: s.family?.father_education || '',
                    father_occupation: s.family?.father_occupation || '',
                    mother_name: s.family?.mother_name || '',
                    mother_phone: s.family?.mother_mobile || '',
                    mother_education: s.family?.mother_education || '',
                    mother_occupation: s.family?.mother_occupation || '',
                    guardian_name: s.family?.guardian_name || '',
                    guardian_mobile: s.family?.guardian_mobile || '',
                    guardian_relation: s.family?.guardian_relation || '',
                });
            })
            .catch((err) => {
                setLoadError(err.message || 'Unable to load student details.');
            });
    }, [routeParam]);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest(`/api/school/student/${routeParam}`, {
                method: 'PUT',
                body: JSON.stringify(form),
            });
            setFeedback({ type: 'success', text: res.message });
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    if (loadError) {
        return (
            <div className="erp-section-card">
                <div className="alert alert-danger py-2 px-3 small mb-3">{loadError}</div>
                <button type="button" onClick={() => onNavigate('/school/students/students')} className="btn btn-erp-outline btn-sm">
                    <ArrowLeft size={14} /> Back to Student List
                </button>
            </div>
        );
    }

    if (!form) return <div className="erp-section-card text-muted">Loading student...</div>;

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Edit Student Profile</h6>
                <button type="button" onClick={() => onNavigate('/school/students/students')} className="btn btn-erp-outline btn-sm">
                    <ArrowLeft size={14} /> Back
                </button>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <form onSubmit={handleSubmit}>
                <div className="row g-3">
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">NAME *</label>
                        <input type="text" className="form-control form-control-sm" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">GENDER</label>
                        <select className="form-select form-select-sm" value={form.gender} onChange={(e) => setForm({ ...form, gender: e.target.value })}>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STATUS</label>
                        <select className="form-select form-select-sm" value={form.status} onChange={(e) => setForm({ ...form, status: e.target.value })}>
                            <option value="active">Active</option>
                            <option value="dropout">Dropout</option>
                            <option value="alumni">Alumni</option>
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">DATE OF BIRTH</label>
                        <input type="date" className="form-control form-control-sm" value={form.dob} onChange={(e) => setForm({ ...form, dob: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STUDENT PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STUDENT EMAIL</label>
                        <input type="email" className="form-control form-control-sm" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">BLOOD GROUP</label>
                        <select className="form-select form-select-sm" value={form.blood_group} onChange={(e) => setForm({ ...form, blood_group: e.target.value })}>
                            <option value="">-- Select Blood Group --</option>
                            {meta.blood_groups.map((b) => <option key={b.id} value={b.name}>{b.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">MAIN PARENT / PRIMARY CONTACT</label>
                        <select className="form-select form-select-sm" value={form.primary_contact} onChange={(e) => setForm({ ...form, primary_contact: e.target.value })}>
                            <option value="father">Father</option>
                            <option value="mother">Mother</option>
                            <option value="guardian">Guardian (Other)</option>
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">PARENT EMAIL</label>
                        <input type="email" className="form-control form-control-sm" value={form.parent_email} onChange={(e) => setForm({ ...form, parent_email: e.target.value })} />
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_name} onChange={(e) => setForm({ ...form, father_name: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_phone} onChange={(e) => setForm({ ...form, father_phone: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER EDUCATION</label>
                        <select className="form-select form-select-sm" value={form.father_education} onChange={(e) => setForm({ ...form, father_education: e.target.value })}>
                            <option value="">-- Select Education --</option>
                            {meta.educations.map((ed) => <option key={ed.id} value={ed.name}>{ed.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER OCCUPATION</label>
                        <select className="form-select form-select-sm" value={form.father_occupation} onChange={(e) => setForm({ ...form, father_occupation: e.target.value })}>
                            <option value="">-- Select Occupation --</option>
                            {meta.occupations.map((oc) => <option key={oc.id} value={oc.name}>{oc.name}</option>)}
                        </select>
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_name} onChange={(e) => setForm({ ...form, mother_name: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_phone} onChange={(e) => setForm({ ...form, mother_phone: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER EDUCATION</label>
                        <select className="form-select form-select-sm" value={form.mother_education} onChange={(e) => setForm({ ...form, mother_education: e.target.value })}>
                            <option value="">-- Select Education --</option>
                            {meta.educations.map((ed) => <option key={ed.id} value={ed.name}>{ed.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER OCCUPATION</label>
                        <select className="form-select form-select-sm" value={form.mother_occupation} onChange={(e) => setForm({ ...form, mother_occupation: e.target.value })}>
                            <option value="">-- Select Occupation --</option>
                            {meta.occupations.map((oc) => <option key={oc.id} value={oc.name}>{oc.name}</option>)}
                        </select>
                    </div>

                    {form.primary_contact === 'guardian' && (
                        <>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">GUARDIAN NAME</label>
                                <input type="text" className="form-control form-control-sm" value={form.guardian_name} onChange={(e) => setForm({ ...form, guardian_name: e.target.value })} />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">GUARDIAN PHONE</label>
                                <input type="text" className="form-control form-control-sm" value={form.guardian_mobile} onChange={(e) => setForm({ ...form, guardian_mobile: e.target.value })} />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">GUARDIAN RELATION</label>
                                <input type="text" className="form-control form-control-sm" value={form.guardian_relation} onChange={(e) => setForm({ ...form, guardian_relation: e.target.value })} />
                            </div>
                        </>
                    )}
                    <div className="col-12">
                        <label className="form-label text-muted small fw-bold">ADDRESS</label>
                        <textarea rows={2} className="form-control form-control-sm" value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })} />
                    </div>
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                        <Save size={14} /> {saving ? 'Updating...' : 'Update Student'}
                    </button>
                </div>
            </form>
        </div>
    );
}


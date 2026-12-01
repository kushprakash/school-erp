import React, { useEffect, useState } from 'react';
import { ArrowLeft, Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function StudentEditPage({ routeParam, onNavigate }) {
    const [form, setForm] = useState(null);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        if (!routeParam) return;
        apiRequest(`/api/school/student/${routeParam}`).then((res) => {
            const s = res.student;
            setForm({
                name: s.name || '',
                gender: s.gender || 'Male',
                dob: s.dob || '',
                blood_group: s.blood_group || '',
                phone: s.phone || '',
                email: s.email || '',
                address: s.address || '',
                status: s.status || 'active',
                father_name: s.family?.father_name || '',
                father_phone: s.family?.father_phone || '',
                mother_name: s.family?.mother_name || '',
            });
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
                        <label className="form-label text-muted small fw-bold">PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">EMAIL</label>
                        <input type="email" className="form-control form-control-sm" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">BLOOD GROUP</label>
                        <input type="text" className="form-control form-control-sm" value={form.blood_group} onChange={(e) => setForm({ ...form, blood_group: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">FATHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_name} onChange={(e) => setForm({ ...form, father_name: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">FATHER PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_phone} onChange={(e) => setForm({ ...form, father_phone: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">MOTHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_name} onChange={(e) => setForm({ ...form, mother_name: e.target.value })} />
                    </div>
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


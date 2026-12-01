import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function RegistrationPage({ onNavigate }) {
    const [classes, setClasses] = useState([]);
    const [form, setForm] = useState({
        student_name: '',
        class_id: '',
        gender: 'Male',
        dob: '',
        registration_date: new Date().toISOString().slice(0, 10),
        father_name: '',
        father_phone: '',
        mother_name: '',
        email: '',
        address: '',
        registration_fee: '0',
    });
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/student/meta').then((res) => setClasses(res.classes || []));
    }, []);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/student/registrations', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setFeedback({ type: 'success', text: `${res.message} (${res.item?.registration_no})` });
            setForm((p) => ({ ...p, student_name: '', father_name: '', father_phone: '', mother_name: '', email: '', address: '' }));
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Student Registration</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Register prospective students before admission</div>
                </div>
                {onNavigate && (
                    <button type="button" onClick={() => onNavigate('/school/students/registration-list')} className="btn btn-erp-outline btn-sm">
                        View Registration List
                    </button>
                )}
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            <form onSubmit={handleSubmit}>
                <div className="row g-3">
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STUDENT NAME *</label>
                        <input type="text" className="form-control form-control-sm" value={form.student_name} onChange={(e) => setForm({ ...form, student_name: e.target.value })} required />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">CLASS APPLIED FOR *</label>
                        <select className="form-select form-select-sm" value={form.class_id} onChange={(e) => setForm({ ...form, class_id: e.target.value })} required>
                            <option value="">-- Select Class --</option>
                            {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                        </select>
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
                        <label className="form-label text-muted small fw-bold">DATE OF BIRTH</label>
                        <input type="date" className="form-control form-control-sm" value={form.dob} onChange={(e) => setForm({ ...form, dob: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">REGISTRATION DATE</label>
                        <input type="date" className="form-control form-control-sm" value={form.registration_date} onChange={(e) => setForm({ ...form, registration_date: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">REGISTRATION FEE (₹)</label>
                        <input type="number" step="0.01" className="form-control form-control-sm" value={form.registration_fee} onChange={(e) => setForm({ ...form, registration_fee: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">FATHER NAME *</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_name} onChange={(e) => setForm({ ...form, father_name: e.target.value })} required />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">FATHER PHONE *</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_phone} onChange={(e) => setForm({ ...form, father_phone: e.target.value })} required />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">MOTHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_name} onChange={(e) => setForm({ ...form, mother_name: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">EMAIL</label>
                        <input type="email" className="form-control form-control-sm" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
                    </div>
                    <div className="col-md-8">
                        <label className="form-label text-muted small fw-bold">ADDRESS</label>
                        <input type="text" className="form-control form-control-sm" value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })} />
                    </div>
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                        <Save size={14} /> {saving ? 'Saving...' : 'Submit Registration'}
                    </button>
                </div>
            </form>
        </div>
    );
}


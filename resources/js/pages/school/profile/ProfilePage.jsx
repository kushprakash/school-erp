import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function ProfilePage() {
    const [form, setForm] = useState({ name: '', email: '', mobile: '', password: '' });
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/profile')
            .then((res) => {
                if (res.user) {
                    setForm({
                        name: res.user.name || '',
                        email: res.user.email || '',
                        mobile: res.user.mobile || '',
                        password: '',
                    });
                }
            })
            .catch((err) => setFeedback({ type: 'danger', text: err.message }))
            .finally(() => setLoading(false));
    }, []);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/profile', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setFeedback({ type: 'success', text: res.message });
            setForm((prev) => ({ ...prev, password: '' }));
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    if (loading) {
        return <div className="erp-section-card text-muted">Loading Profile...</div>;
    }

    return (
        <div className="erp-section-card">
            <div className="mb-3 pb-2 border-bottom">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>My Profile</h6>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}

            <form onSubmit={handleSubmit}>
                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">FULL NAME</label>
                        <input type="text" className="form-control" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">EMAIL ADDRESS</label>
                        <input type="email" className="form-control" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} required />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">MOBILE NO</label>
                        <input type="text" className="form-control" value={form.mobile} onChange={(e) => setForm({ ...form, mobile: e.target.value })} />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">NEW PASSWORD (Optional)</label>
                        <input type="password" className="form-control" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} />
                    </div>
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan">
                        <Save size={14} /> {saving ? 'Updating...' : 'Update Profile'}
                    </button>
                </div>
            </form>
        </div>
    );
}


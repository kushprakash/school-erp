import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function IdCardSettingsPage() {
    const [form, setForm] = useState({ school_title: '', header_color: '#0ea5e9', show_qr: true, show_barcode: false, footer_text: '' });
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/id-cards/settings').then((res) => {
            if (res.settings) setForm((p) => ({ ...p, ...res.settings }));
        });
    }, []);

    const handleSave = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            const res = await apiRequest('/api/school/id-cards/settings', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setFeedback({ type: 'success', text: res.message });
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>ID Card Settings</h6>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <form onSubmit={handleSave}>
                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label small fw-bold text-muted">CARD HEADER TITLE</label>
                        <input type="text" className="form-control form-control-sm" value={form.school_title || ''} onChange={(e) => setForm({ ...form, school_title: e.target.value })} />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label small fw-bold text-muted">ACCENT COLOR</label>
                        <input type="color" className="form-control form-control-color form-control-sm" value={form.header_color || '#0ea5e9'} onChange={(e) => setForm({ ...form, header_color: e.target.value })} />
                    </div>
                    <div className="col-12">
                        <label className="form-label small fw-bold text-muted">FOOTER NOTE</label>
                        <input type="text" className="form-control form-control-sm" value={form.footer_text || ''} onChange={(e) => setForm({ ...form, footer_text: e.target.value })} />
                    </div>
                </div>
                <div className="mt-3">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm"><Save size={14} /> {saving ? 'Saving...' : 'Save Settings'}</button>
                </div>
            </form>
        </div>
    );
}


import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function SettingsPage() {
    const [settings, setSettings] = useState({
        school_tagline: '',
        contact_email: '',
        contact_phone: '',
        address: '',
        receipt_prefix: 'RCPT-',
        currency_symbol: '₹',
    });
    const [schoolCode, setSchoolCode] = useState('');
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/settings')
            .then((res) => {
                if (res.school?.school_code) {
                    setSchoolCode(res.school.school_code);
                }
                if (res.settings) {
                    setSettings((prev) => ({ ...prev, ...res.settings }));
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
            const res = await apiRequest('/api/school/settings', {
                method: 'POST',
                body: JSON.stringify({ settings, school_code: schoolCode }),
            });
            setFeedback({ type: 'success', text: res.message });
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    if (loading) {
        return <div className="erp-section-card text-muted">Loading Portal Settings...</div>;
    }

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Portal Settings</h6>
                </div>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}

            <form onSubmit={handleSubmit}>
                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">SCHOOL CODE (LOGIN ID)</label>
                        <input
                            type="text"
                            className="form-control"
                            value={schoolCode}
                            onChange={(e) => setSchoolCode(e.target.value.toUpperCase())}
                            required
                        />
                    </div>
                    {Object.keys(settings).map((key) => (
                        <div className="col-md-6" key={key}>
                            <label className="form-label text-muted small fw-bold">{key.replace(/_/g, ' ').toUpperCase()}</label>
                            <input
                                type="text"
                                className="form-control"
                                value={settings[key] ?? ''}
                                onChange={(e) => setSettings({ ...settings, [key]: e.target.value })}
                            />
                        </div>
                    ))}
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan">
                        <Save size={14} /> {saving ? 'Saving...' : 'Save Settings'}
                    </button>
                </div>
            </form>
        </div>
    );
}


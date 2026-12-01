import React, { useState } from 'react';
import { Send } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function MessageComposerPage({ channel = 'sms', title = 'SMS Dispatcher' }) {
    const [recipientGroup, setRecipientGroup] = useState('All Students & Parents');
    const [subject, setSubject] = useState('');
    const [message, setMessage] = useState('');
    const [sending, setSending] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const handleSend = async (e) => {
        e.preventDefault();
        setSending(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/messages/send', {
                method: 'POST',
                body: JSON.stringify({ channel, recipient_group: recipientGroup, subject, message }),
            });
            setFeedback({ type: 'success', text: res.message });
            setMessage('');
            setSubject('');
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSending(false);
        }
    };

    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>{title}</h6>
            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <form onSubmit={handleSend}>
                <div className="mb-3">
                    <label className="form-label small fw-bold text-muted">RECIPIENT GROUP</label>
                    <select className="form-select form-select-sm" value={recipientGroup} onChange={(e) => setRecipientGroup(e.target.value)}>
                        <option value="All Students & Parents">All Students &amp; Parents</option>
                        <option value="All Teachers & Staff">All Teachers &amp; Staff</option>
                        <option value="Fee Defaulters">Fee Defaulters</option>
                    </select>
                </div>
                {(channel === 'email' || channel === 'push') && (
                    <div className="mb-3">
                        <label className="form-label small fw-bold text-muted">SUBJECT / TITLE *</label>
                        <input type="text" className="form-control form-control-sm" value={subject} onChange={(e) => setSubject(e.target.value)} required />
                    </div>
                )}
                <div className="mb-3">
                    <label className="form-label small fw-bold text-muted">MESSAGE *</label>
                    <textarea rows={4} className="form-control form-control-sm" value={message} onChange={(e) => setMessage(e.target.value)} required />
                </div>
                <button type="submit" disabled={sending} className="btn btn-erp-cyan btn-sm"><Send size={14} /> {sending ? 'Sending...' : `Send ${channel.toUpperCase()}`}</button>
            </form>
        </div>
    );
}


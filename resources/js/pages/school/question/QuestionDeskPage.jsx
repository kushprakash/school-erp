import React, { useEffect, useState } from 'react';
import { MessageSquare, Plus, Send, X } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function QuestionDeskPage() {
    const [items, setItems] = useState([]);
    const [categories, setCategories] = useState([]);
    const [subjects, setSubjects] = useState([]);
    const [createOpen, setCreateOpen] = useState(false);
    const [activeQ, setActiveQ] = useState(null);
    const [form, setForm] = useState({ title: '', category_id: '', subject_id: '', description: '' });
    const [replyText, setReplyText] = useState('');
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/lms/questions');
        setItems(res.items || []);
        setCategories(res.categories || []);
        setSubjects(res.subjects || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleCreate = async (e) => {
        e.preventDefault();
        const res = await apiRequest('/api/school/lms/questions', {
            method: 'POST',
            body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: res.message });
        setCreateOpen(false);
        setForm({ title: '', category_id: '', subject_id: '', description: '' });
        loadData();
    };

    const handleReply = async (e, resolve = false) => {
        e.preventDefault();
        if (!activeQ || !replyText.trim()) return;
        await apiRequest(`/api/school/lms/questions/${activeQ.id}/reply`, {
            method: 'POST',
            body: JSON.stringify({ reply: replyText, resolve }),
        });
        setReplyText('');
        setActiveQ(null);
        loadData();
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Question Desk (Doubt Board)</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Post doubts and collaborate on answers</div>
                </div>
                <button type="button" onClick={() => setCreateOpen(true)} className="btn btn-erp-cyan btn-sm"><Plus size={14} /> Ask Doubt</button>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>QUESTION</th><th>CATEGORY</th><th>SUBJECT</th><th>REPLIES</th><th>STATUS</th><th className="text-end">ACTION</th></tr></thead>
                    <tbody>
                        {items.length === 0 ? (
                            <tr><td colSpan={6} className="text-center py-4 text-muted">No doubts posted yet.</td></tr>
                        ) : items.map((q) => (
                            <tr key={q.id}>
                                <td className="fw-bold">{q.title}</td>
                                <td>{q.category?.name || '—'}</td>
                                <td>{q.subject?.name || '—'}</td>
                                <td><span className="badge bg-light text-dark border">{(q.replies || []).length}</span></td>
                                <td><span className={`badge ${q.status === 'resolved' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{q.status || 'open'}</span></td>
                                <td className="text-end">
                                    <button type="button" onClick={() => setActiveQ(q)} className="btn btn-sm btn-erp-outline"><MessageSquare size={13} /> View &amp; Reply</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {createOpen && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <form className="modal-content border-0 shadow-lg rounded-4" onSubmit={handleCreate}>
                            <div className="modal-header border-bottom px-4 py-3"><h6 className="modal-title fw-bold">Ask a Question / Doubt</h6><button type="button" className="btn btn-sm btn-light border-0" onClick={() => setCreateOpen(false)}><X size={16} /></button></div>
                            <div className="modal-body p-4">
                                <div className="mb-2"><label className="form-label small fw-bold text-muted">TITLE *</label><input type="text" className="form-control form-control-sm" value={form.title} onChange={(e) => setForm({ ...form, title: e.target.value })} required /></div>
                                <div className="row g-2 mb-2">
                                    <div className="col-6"><label className="form-label small fw-bold text-muted">CATEGORY</label><select className="form-select form-select-sm" value={form.category_id} onChange={(e) => setForm({ ...form, category_id: e.target.value })}><option value="">-- Select --</option>{categories.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}</select></div>
                                    <div className="col-6"><label className="form-label small fw-bold text-muted">SUBJECT</label><select className="form-select form-select-sm" value={form.subject_id} onChange={(e) => setForm({ ...form, subject_id: e.target.value })}><option value="">-- Select --</option>{subjects.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}</select></div>
                                </div>
                                <div className="mb-2"><label className="form-label small fw-bold text-muted">DESCRIPTION</label><textarea rows={3} className="form-control form-control-sm" value={form.description} onChange={(e) => setForm({ ...form, description: e.target.value })} /></div>
                            </div>
                            <div className="modal-footer border-top px-4 py-3"><button type="submit" className="btn btn-erp-cyan btn-sm">Post Question</button></div>
                        </form>
                    </div>
                </div>
            )}

            {activeQ && (
                <div className="modal d-block" tabIndex="-1" style={{ background: 'rgba(15,23,42,0.55)', zIndex: 1055 }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg rounded-4">
                            <div className="modal-header border-bottom px-4 py-3"><h6 className="modal-title fw-bold">{activeQ.title}</h6><button type="button" className="btn btn-sm btn-light border-0" onClick={() => setActiveQ(null)}><X size={16} /></button></div>
                            <div className="modal-body p-4">
                                <p className="small text-secondary mb-3">{activeQ.description || 'No description provided.'}</p>
                                <div className="mb-3">
                                    {(activeQ.replies || []).map((rep) => (
                                        <div key={rep.id} className="border rounded-3 p-2 mb-2 bg-light small">{rep.reply}</div>
                                    ))}
                                </div>
                                <form onSubmit={(e) => handleReply(e, false)}>
                                    <textarea rows={2} className="form-control form-control-sm mb-2" placeholder="Write your reply..." value={replyText} onChange={(e) => setReplyText(e.target.value)} required />
                                    <div className="d-flex gap-2">
                                        <button type="submit" className="btn btn-erp-cyan btn-sm"><Send size={13} /> Post Reply</button>
                                        <button type="button" onClick={(e) => handleReply(e, true)} className="btn btn-success btn-sm">Reply &amp; Resolve</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

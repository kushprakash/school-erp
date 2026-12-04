import React, { useEffect, useMemo, useState } from 'react';
import { Calendar, Edit2, Plus, Trash2 } from 'lucide-react';
import { apiRequest } from '../../../services/api';

const HOLIDAY_TYPES = ['National', 'Festival', 'Vacation', 'School Event', 'Exam Break', 'Other'];

export default function HolidaysPage() {
    const [items, setItems] = useState([]);
    const [selectedMonth, setSelectedMonth] = useState(() => new Date().toISOString().slice(0, 7));
    const [editingId, setEditingId] = useState(null);
    const [form, setForm] = useState({
        title: '',
        holiday_type: 'Festival',
        start_date: new Date().toISOString().slice(0, 10),
        end_date: new Date().toISOString().slice(0, 10),
        description: '',
        is_active: true,
    });
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    const loadHolidays = async () => {
        try {
            const res = await apiRequest('/api/school/attendance/holidays');
            setItems(res.items || []);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    useEffect(() => {
        loadHolidays();
    }, []);

    const resetForm = () => {
        const today = new Date().toISOString().slice(0, 10);
        setEditingId(null);
        setForm({ title: '', holiday_type: 'Festival', start_date: today, end_date: today, description: '', is_active: true });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const url = editingId ? `/api/school/attendance/holidays/${editingId}` : '/api/school/attendance/holidays';
            const method = editingId ? 'PUT' : 'POST';
            const res = await apiRequest(url, { method, body: JSON.stringify(form) });
            setFeedback({ type: 'success', text: res.message });
            resetForm();
            await loadHolidays();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    const handleEdit = (h) => {
        setEditingId(h.id);
        setForm({
            title: h.title,
            holiday_type: h.holiday_type || 'Festival',
            start_date: h.start_date,
            end_date: h.end_date || h.start_date,
            description: h.description || '',
            is_active: Boolean(h.is_active),
        });
    };

    const handleDelete = async (id) => {
        if (!window.confirm('Delete this holiday from the school calendar?')) return;
        try {
            const res = await apiRequest(`/api/school/attendance/holidays/${id}`, { method: 'DELETE' });
            setFeedback({ type: 'success', text: res.message });
            await loadHolidays();
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        }
    };

    // Build interactive month grid
    const monthGrid = useMemo(() => {
        const [yrStr, moStr] = selectedMonth.split('-');
        const yr = Number(yrStr);
        const mo = Number(moStr);
        const first = new Date(yr, mo - 1, 1);
        const daysInMonth = new Date(yr, mo, 0).getDate();
        const firstDow = first.getDay() === 0 ? 7 : first.getDay(); // 1=Mon .. 7=Sun
        const cells = [];

        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = `${yrStr}-${moStr}-${String(d).padStart(2, '0')}`;
            const dayHolidays = items.filter((h) => h.is_active && h.start_date <= dateStr && (h.end_date || h.start_date) >= dateStr);
            const dow = new Date(yr, mo - 1, d).getDay();
            cells.push({ day: d, date: dateStr, isSunday: dow === 0, holidays: dayHolidays });
        }

        return { blanks: firstDow - 1, cells };
    }, [selectedMonth, items]);

    return (
        <div className="d-flex flex-column gap-4">
            <div className="erp-section-card">
                <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <div>
                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                            {editingId ? 'Edit School Holiday' : 'Add School Holiday'}
                        </h6>
                        <div className="text-muted" style={{ fontSize: '11.5px' }}>
                            Holidays published here automatically appear on Student &amp; Parent Holiday &amp; Attendance calendars
                        </div>
                    </div>
                    {editingId && (
                        <button type="button" onClick={resetForm} className="btn btn-sm btn-light border">Cancel Edit</button>
                    )}
                </div>

                {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

                <form onSubmit={handleSubmit} className="row g-3">
                    <div className="col-md-4">
                        <label className="form-label small fw-semibold">Holiday Title *</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="e.g. Diwali Break / Republic Day"
                            value={form.title}
                            onChange={(e) => setForm({ ...form, title: e.target.value })}
                            required
                        />
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Type *</label>
                        <select
                            className="form-select form-select-sm"
                            value={form.holiday_type}
                            onChange={(e) => setForm({ ...form, holiday_type: e.target.value })}
                        >
                            {HOLIDAY_TYPES.map((t) => <option key={t} value={t}>{t}</option>)}
                        </select>
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">From Date *</label>
                        <input
                            type="date"
                            className="form-control form-control-sm"
                            value={form.start_date}
                            onChange={(e) => setForm({ ...form, start_date: e.target.value, end_date: form.end_date < e.target.value ? e.target.value : form.end_date })}
                            required
                        />
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">To Date *</label>
                        <input
                            type="date"
                            className="form-control form-control-sm"
                            value={form.end_date}
                            min={form.start_date}
                            onChange={(e) => setForm({ ...form, end_date: e.target.value })}
                            required
                        />
                    </div>
                    <div className="col-md-2 d-flex align-items-end">
                        <div className="form-check form-switch mb-1">
                            <input
                                className="form-check-input"
                                type="checkbox"
                                id="holActiveSwitch"
                                checked={form.is_active}
                                onChange={(e) => setForm({ ...form, is_active: e.target.checked })}
                            />
                            <label className="form-check-label small fw-semibold" htmlFor="holActiveSwitch">Visible to Students</label>
                        </div>
                    </div>
                    <div className="col-md-10">
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Optional description or instructions (e.g. School reopens on Monday)"
                            value={form.description}
                            onChange={(e) => setForm({ ...form, description: e.target.value })}
                        />
                    </div>
                    <div className="col-md-2 d-grid">
                        <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                            <Plus size={14} /> {saving ? 'Saving...' : editingId ? 'Update' : 'Add Holiday'}
                        </button>
                    </div>
                </form>
            </div>

            <div className="row g-4">
                <div className="col-lg-6">
                    <div className="erp-section-card h-100">
                        <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <div className="d-flex align-items-center gap-2 fw-bold text-dark">
                                <Calendar size={17} className="text-primary" /> Monthly Calendar Preview
                            </div>
                            <input
                                type="month"
                                className="form-control form-control-sm"
                                style={{ width: 165 }}
                                value={selectedMonth}
                                onChange={(e) => setSelectedMonth(e.target.value)}
                            />
                        </div>
                        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(7, minmax(0, 1fr))', gap: 6 }} className="text-center small fw-bold text-muted mb-2">
                            {['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => <div key={d}>{d}</div>)}
                        </div>
                        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(7, minmax(0, 1fr))', gap: 6 }}>
                            {Array.from({ length: monthGrid.blanks }).map((_, i) => <div key={`b-${i}`} />)}
                            {monthGrid.cells.map((c) => {
                                const hasHol = c.holidays.length > 0;
                                return (
                                    <div
                                        key={c.date}
                                        className="rounded-3 border p-2 d-flex flex-column justify-content-between"
                                        style={{
                                            minHeight: 62,
                                            backgroundColor: hasHol ? '#fef3c7' : c.isSunday ? '#f8fafc' : '#fff',
                                            borderColor: hasHol ? '#f59e0b' : '#e2e8f0',
                                        }}
                                        title={hasHol ? c.holidays.map((h) => h.title).join(', ') : ''}
                                    >
                                        <span className={`small fw-bold ${c.isSunday ? 'text-danger' : 'text-dark'}`}>{c.day}</span>
                                        {hasHol ? (
                                            <span className="text-truncate fw-semibold" style={{ fontSize: 10, color: '#92400e' }}>
                                                {c.holidays[0].title}
                                            </span>
                                        ) : c.isSunday ? (
                                            <span className="text-muted" style={{ fontSize: 9.5 }}>Sun</span>
                                        ) : null}
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                </div>

                <div className="col-lg-6">
                    <div className="erp-section-card h-100">
                        <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom">Configured School Holidays ({items.length})</h6>
                        {items.length === 0 ? (
                            <div className="text-muted small py-4 text-center">No holidays added yet.</div>
                        ) : (
                            <div className="table-responsive">
                                <table className="table table-modern align-middle small">
                                    <thead>
                                        <tr><th>TITLE</th><th>TYPE</th><th>DATES</th><th className="text-end">ACTIONS</th></tr>
                                    </thead>
                                    <tbody>
                                        {items.map((h) => (
                                            <tr key={h.id}>
                                                <td>
                                                    <div className="fw-bold text-dark">{h.title}</div>
                                                    {!h.is_active && <span className="badge bg-secondary-subtle text-secondary">Hidden</span>}
                                                </td>
                                                <td><span className="badge bg-warning-subtle text-dark">{h.holiday_type}</span></td>
                                                <td>
                                                    <div>{h.start_date}{h.end_date && h.end_date !== h.start_date ? ` → ${h.end_date}` : ''}</div>
                                                    <div className="text-muted" style={{ fontSize: 10.5 }}>{h.total_days} day{h.total_days > 1 ? 's' : ''}</div>
                                                </td>
                                                <td className="text-end text-nowrap">
                                                    <button type="button" onClick={() => handleEdit(h)} className="btn btn-sm btn-light border me-1">
                                                        <Edit2 size={13} />
                                                    </button>
                                                    <button type="button" onClick={() => handleDelete(h.id)} className="btn btn-sm btn-outline-danger">
                                                        <Trash2 size={13} />
                                                    </button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}


import React, { useMemo, useState } from 'react';
import { Bell, BookOpen, Calendar, Newspaper } from 'lucide-react';

export default function StudentParentPortalSection({
    accentColor = '#0ea5e9',
    homeworks = [],
    notices = [],
    news = [],
    classes = [],
    initialTab = 'homework',
}) {
    const [activeTab, setActiveTab] = useState(initialTab);
    const [selectedClassId, setSelectedClassId] = useState('all');

    const filteredHomeworks = useMemo(() => {
        if (selectedClassId === 'all') return homeworks;
        return homeworks.filter((hw) => String(hw.class_id) === String(selectedClassId));
    }, [homeworks, selectedClassId]);

    const tabs = [
        { id: 'homework', label: 'Daily Homework', count: homeworks.length, icon: BookOpen },
        { id: 'notices', label: 'Notifications & Circulars', count: notices.length, icon: Bell },
        { id: 'news', label: 'School News', count: news.length, icon: Newspaper },
    ];

    return (
        <section className="py-5" style={{ backgroundColor: '#f8fafc' }} id="student-parent-corner">
            <div className="container">
                <div className="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div>
                        <span
                            className="badge rounded-pill text-white px-3 py-1 mb-2"
                            style={{ backgroundColor: accentColor, fontSize: '11px', letterSpacing: '0.05em' }}
                        >
                            STUDENT &amp; PARENT CORNER
                        </span>
                        <h3 className="fw-bold text-dark mb-1">Homework, Notifications &amp; Latest News</h3>
                        <p className="text-muted small mb-0">
                            Live updates directly from School ERP for students and parents
                        </p>
                    </div>

                    <div className="d-flex flex-wrap gap-2">
                        {tabs.map((t) => {
                            const Icon = t.icon;
                            const isActive = activeTab === t.id;
                            return (
                                <button
                                    key={t.id}
                                    type="button"
                                    onClick={() => setActiveTab(t.id)}
                                    className="btn btn-sm d-inline-flex align-items-center gap-2 rounded-pill px-3 py-2 fw-semibold"
                                    style={{
                                        backgroundColor: isActive ? accentColor : '#ffffff',
                                        color: isActive ? '#ffffff' : '#334155',
                                        border: `1px solid ${isActive ? accentColor : '#cbd5e1'}`,
                                    }}
                                >
                                    <Icon size={14} />
                                    <span>{t.label}</span>
                                    <span
                                        className="badge rounded-pill"
                                        style={{
                                            backgroundColor: isActive ? 'rgba(255,255,255,0.22)' : '#e2e8f0',
                                            color: isActive ? '#ffffff' : '#334155',
                                        }}
                                    >
                                        {t.count}
                                    </span>
                                </button>
                            );
                        })}
                    </div>
                </div>

                {/* HOMEWORK TAB */}
                {activeTab === 'homework' && (
                    <div>
                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div className="small text-muted fw-semibold">
                                Showing {filteredHomeworks.length} homework assignment(s)
                            </div>
                            <div className="d-flex align-items-center gap-2">
                                <label className="small fw-semibold text-secondary mb-0">Filter by Class:</label>
                                <select
                                    className="form-select form-select-sm bg-white"
                                    style={{ width: 'auto', minWidth: 160 }}
                                    value={selectedClassId}
                                    onChange={(e) => setSelectedClassId(e.target.value)}
                                >
                                    <option value="all">All Classes</option>
                                    {classes.map((c) => (
                                        <option key={c.id} value={c.id}>{c.name}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        {filteredHomeworks.length === 0 ? (
                            <div className="bg-white border rounded-4 p-4 text-center text-muted small">
                                No homework assigned yet{selectedClassId !== 'all' ? ' for the selected class' : ''}.
                            </div>
                        ) : (
                            <div className="row g-3">
                                {filteredHomeworks.map((hw) => (
                                    <div key={hw.id} className="col-md-6 col-lg-4">
                                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm d-flex flex-column justify-content-between">
                                            <div>
                                                <div className="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                    <span
                                                        className="badge rounded-pill text-white"
                                                        style={{ backgroundColor: accentColor, fontSize: '11px' }}
                                                    >
                                                        {hw.class_name}{hw.section_name ? ` - ${hw.section_name}` : ''}
                                                    </span>
                                                    <span className="badge bg-light text-dark border" style={{ fontSize: '11px' }}>
                                                        {hw.subject_name || 'General'}
                                                    </span>
                                                </div>
                                                <h6 className="fw-bold text-dark mb-1">{hw.title}</h6>
                                                {hw.description && (
                                                    <p className="text-secondary small mb-2" style={{ whiteSpace: 'pre-line' }}>
                                                        {hw.description}
                                                    </p>
                                                )}
                                            </div>
                                            <div className="d-flex justify-content-between align-items-center pt-2 border-top text-muted" style={{ fontSize: '11px' }}>
                                                <span className="d-inline-flex align-items-center gap-1">
                                                    <Calendar size={12} /> Assigned: {hw.homework_date || 'Today'}
                                                </span>
                                                {hw.submission_date && (
                                                    <span className="fw-semibold text-danger">
                                                        Due: {hw.submission_date}
                                                    </span>
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                )}

                {/* NOTIFICATIONS / NOTICES TAB */}
                {activeTab === 'notices' && (
                    <div>
                        {notices.length === 0 ? (
                            <div className="bg-white border rounded-4 p-4 text-center text-muted small">
                                No active notifications or circulars at this time.
                            </div>
                        ) : (
                            <div className="row g-3">
                                {notices.map((n) => (
                                    <div key={n.id} className="col-md-6 col-lg-4">
                                        <div className="bg-white border rounded-4 p-3 h-100 shadow-sm">
                                            <div className="d-flex justify-content-between align-items-center mb-2">
                                                <span className="badge bg-warning-subtle text-warning border border-warning-subtle" style={{ fontSize: '10.5px' }}>
                                                    NOTICE
                                                </span>
                                                <span className="text-muted" style={{ fontSize: '11px' }}>
                                                    {n.created_at ? new Date(n.created_at).toLocaleDateString() : 'Recent'}
                                                </span>
                                            </div>
                                            <h6 className="fw-bold text-dark mb-1">{n.title}</h6>
                                            <p className="text-secondary small mb-0" style={{ whiteSpace: 'pre-line' }}>
                                                {n.description}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                )}

                {/* NEWS TAB */}
                {activeTab === 'news' && (
                    <div>
                        {news.length === 0 ? (
                            <div className="bg-white border rounded-4 p-4 text-center text-muted small">
                                No school news published yet. Add news items in School Settings &rarr; Website &amp; CMS.
                            </div>
                        ) : (
                            <div className="row g-3">
                                {news.map((item, idx) => (
                                    <div key={idx} className="col-md-6 col-lg-4">
                                        <div className="bg-white border rounded-4 overflow-hidden h-100 shadow-sm">
                                            {item.image && (
                                                <img
                                                    src={item.image}
                                                    alt={item.title}
                                                    style={{ width: '100%', height: 160, objectFit: 'cover' }}
                                                />
                                            )}
                                            <div className="p-3">
                                                <span
                                                    className="badge rounded-pill text-white mb-2"
                                                    style={{ backgroundColor: accentColor, fontSize: '10px' }}
                                                >
                                                    {item.category || 'News'}
                                                </span>
                                                <h6 className="fw-bold text-dark mb-1">{item.title}</h6>
                                                <p className="text-secondary small mb-0">{item.desc || item.description}</p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                )}
            </div>
        </section>
    );
}

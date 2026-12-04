import React from 'react';
import { Cake, Gift, PartyPopper, Sparkles, BellRing, Calendar } from 'lucide-react';

function Avatar({ src, name, size = 48 }) {
    const initials = (name || 'ST')
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('');

    return (
        <div
            className="rounded-circle overflow-hidden d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0 shadow-sm"
            style={{
                width: size,
                height: size,
                background: 'linear-gradient(135deg, #ec4899, #8b5cf6)',
                fontSize: Math.round(size * 0.35),
                border: '2px solid rgba(255,255,255,0.85)',
            }}
        >
            {src ? (
                <img src={src} alt={name} style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
            ) : (
                initials
            )}
        </div>
    );
}

/**
 * Animated Confetti Birthday Celebration Banner for Today's Birthday Student
 */
export function BirthdayBanner({ birthdays, student }) {
    if (!birthdays?.is_active_student_birthday) {
        return null;
    }

    const confettiColors = ['#f59e0b', '#ec4899', '#38bdf8', '#4ade80', '#a78bfa', '#fb7185'];

    return (
        <div
            className="position-relative overflow-hidden rounded-4 p-4 mb-4 text-white shadow"
            style={{
                background: 'linear-gradient(120deg, #7c3aed 0%, #db2777 52%, #f59e0b 100%)',
            }}
        >
            {/* Subtle CSS Confetti Particles */}
            <div className="portal-confetti-layer" aria-hidden="true">
                {Array.from({ length: 18 }).map((_, i) => (
                    <span
                        key={i}
                        className="portal-confetti-piece"
                        style={{
                            left: `${(i * 5.7) % 100}%`,
                            backgroundColor: confettiColors[i % confettiColors.length],
                            animationDelay: `${(i % 6) * 0.35}s`,
                            animationDuration: `${3.2 + (i % 4) * 0.6}s`,
                        }}
                    />
                ))}
            </div>

            <div className="position-relative d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style={{ zIndex: 2 }}>
                <div className="d-flex align-items-center gap-3">
                    <Avatar src={student?.photo} name={student?.name} size={68} />
                    <div>
                        <div className="d-inline-flex align-items-center gap-1 badge rounded-pill bg-white text-dark fw-bold px-3 py-1 mb-2">
                            <PartyPopper size={14} className="text-danger" /> Happy {birthdays.active_age_turning ? `${birthdays.active_age_turning}th ` : ''}Birthday Celebration!
                        </div>
                        <h4 className="fw-bold mb-1">Happy Birthday, {student?.name}!</h4>
                        <p className="mb-0 small opacity-95" style={{ maxWidth: 640 }}>
                            {birthdays.active_student_wish}
                        </p>
                    </div>
                </div>
                <div className="d-flex align-items-center gap-2 bg-white bg-opacity-15 rounded-3 px-3 py-2 border border-white border-opacity-25 align-self-start align-self-md-center">
                    <Cake size={22} />
                    <div className="small lh-sm">
                        <div className="fw-bold">Special Day</div>
                        <div className="opacity-90" style={{ fontSize: 11 }}>{birthdays.today_date}</div>
                    </div>
                </div>
            </div>
        </div>
    );
}

/**
 * Complete Birthday Widget: Today's Birthdays, Upcoming Birthdays & Notification History
 */
export function BirthdayWidget({ birthdays, isParent = false }) {
    const todayList = birthdays?.today_birthdays || [];
    const upcomingList = birthdays?.upcoming_birthdays || [];
    const history = birthdays?.notification_history || [];

    return (
        <div className="row g-4">
            <div className="col-lg-6">
                <div className="portal-card h-100 p-4">
                    <div className="d-flex align-items-center justify-content-between mb-3">
                        <div className="d-flex align-items-center gap-2">
                            <div className="rounded-3 p-2" style={{ backgroundColor: '#fdf2f8', color: '#db2777' }}>
                                <Cake size={18} />
                            </div>
                            <div>
                                <h6 className="fw-bold mb-0 text-dark">Today&apos;s Birthdays</h6>
                                <div className="text-muted" style={{ fontSize: 12 }}>School timezone: {birthdays?.timezone || 'Asia/Kolkata'}</div>
                            </div>
                        </div>
                        <span className="badge rounded-pill bg-pink-subtle text-danger px-3 py-1" style={{ backgroundColor: '#fce7f3', color: '#be185d' }}>
                            {todayList.length} Today
                        </span>
                    </div>

                    {todayList.length === 0 ? (
                        <div className="text-center py-4 text-muted small">
                            <Sparkles size={24} className="mb-2 opacity-50" />
                            <div>No student birthdays recorded for today ({birthdays?.today_date}).</div>
                        </div>
                    ) : (
                        <div className="d-flex flex-column gap-2">
                            {todayList.map((b) => (
                                <div
                                    key={b.id}
                                    className="d-flex align-items-center justify-content-between p-3 rounded-3 border"
                                    style={{
                                        background: b.is_mine ? 'linear-gradient(90deg, #fdf2f8, #fffbeb)' : '#f8fafc',
                                        borderColor: b.is_mine ? '#f9a8d4' : '#e2e8f0',
                                    }}
                                >
                                    <div className="d-flex align-items-center gap-3">
                                        <Avatar src={b.photo} name={b.name} size={44} />
                                        <div>
                                            <div className="fw-bold text-dark small">
                                                {b.name} {b.is_mine && <span className="badge bg-danger ms-1">You</span>}
                                            </div>
                                            <div className="text-muted" style={{ fontSize: 12 }}>
                                                {b.class_name}{b.section_name ? ` - ${b.section_name}` : ''} • Adm: {b.admission_no}
                                            </div>
                                        </div>
                                    </div>
                                    <span className="badge rounded-pill text-white px-3 py-1" style={{ background: 'linear-gradient(135deg, #ec4899, #f59e0b)' }}>
                                        <Gift size={12} className="me-1" /> Turning {b.age_turning}
                                    </span>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>

            <div className="col-lg-6">
                <div className="portal-card h-100 p-4">
                    <div className="d-flex align-items-center justify-content-between mb-3">
                        <div className="d-flex align-items-center gap-2">
                            <div className="rounded-3 p-2" style={{ backgroundColor: '#eef2ff', color: '#4f46e5' }}>
                                <Calendar size={18} />
                            </div>
                            <div>
                                <h6 className="fw-bold mb-0 text-dark">Upcoming Birthdays (Next 30 Days)</h6>
                                <div className="text-muted" style={{ fontSize: 12 }}>Countdown based on student DOB records</div>
                            </div>
                        </div>
                        <span className="badge rounded-pill bg-light text-dark border px-3 py-1">
                            {upcomingList.length} Upcoming
                        </span>
                    </div>

                    {upcomingList.length === 0 ? (
                        <div className="text-center py-4 text-muted small">No upcoming birthdays in the next 30 days.</div>
                    ) : (
                        <div className="d-flex flex-column gap-2" style={{ maxHeight: 290, overflowY: 'auto' }}>
                            {upcomingList.map((b) => (
                                <div key={b.id} className="d-flex align-items-center justify-content-between p-2 rounded-3 border bg-white">
                                    <div className="d-flex align-items-center gap-2">
                                        <Avatar src={b.photo} name={b.name} size={38} />
                                        <div>
                                            <div className="fw-semibold text-dark small">{b.name}</div>
                                            <div className="text-muted" style={{ fontSize: 11.5 }}>
                                                {b.class_name}{b.section_name ? ` - ${b.section_name}` : ''} • {b.dob_display}
                                            </div>
                                        </div>
                                    </div>
                                    <span className="badge rounded-pill bg-primary-subtle text-primary px-2 py-1" style={{ fontSize: 11 }}>
                                        In {b.days_until} day{b.days_until === 1 ? '' : 's'}
                                    </span>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>

            {(isParent || history.length > 0) && (
                <div className="col-12">
                    <div className="portal-card p-4">
                        <div className="d-flex align-items-center gap-2 mb-3">
                            <div className="rounded-3 p-2" style={{ backgroundColor: '#ecfdf5', color: '#059669' }}>
                                <BellRing size={18} />
                            </div>
                            <div>
                                <h6 className="fw-bold mb-0 text-dark">Birthday Notification History</h6>
                                <div className="text-muted" style={{ fontSize: 12 }}>Automated non-duplicate birthday alerts sent to your account</div>
                            </div>
                        </div>

                        {history.length === 0 ? (
                            <div className="text-muted small py-2">No birthday notifications have been dispatched yet for your account.</div>
                        ) : (
                            <div className="table-responsive">
                                <table className="table table-sm align-middle small mb-0">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Sent At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {history.map((h) => (
                                            <tr key={h.id}>
                                                <td className="fw-semibold text-dark">{h.title}</td>
                                                <td className="text-secondary">{h.message}</td>
                                                <td><span className="badge bg-success-subtle text-success text-uppercase">{h.status}</span></td>
                                                <td className="text-muted text-nowrap">{h.sent_at}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </div>
                </div>
            )}
        </div>
    );
}


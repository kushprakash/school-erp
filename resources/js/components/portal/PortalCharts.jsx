import React, { useState } from 'react';
import { BarChart3 } from 'lucide-react';

export function EmptyChartState({ message = 'No records available yet.' }) {
    return (
        <div className="d-flex flex-column align-items-center justify-content-center text-center py-5 px-3 text-muted">
            <div className="rounded-circle bg-light d-flex align-items-center justify-content-center mb-2" style={{ width: 48, height: 48 }}>
                <BarChart3 size={22} className="text-secondary opacity-75" />
            </div>
            <div className="small fw-medium">{message}</div>
        </div>
    );
}

/**
 * Interactive SVG Line + Area Chart for Exam & Academic Progress
 */
export function AcademicLineChart({ data = [], accent = '#0284c7', height = 220 }) {
    const [hoverIdx, setHoverIdx] = useState(null);

    if (!data || data.length === 0) {
        return <EmptyChartState message="No evaluated exam history available yet." />;
    }

    const width = 560;
    const padL = 42;
    const padR = 20;
    const padT = 20;
    const padB = 34;
    const plotW = width - padL - padR;
    const plotH = height - padT - padB;

    const points = data.map((d, i) => {
        const val = Math.max(0, Math.min(100, Number(d.percentage || 0)));
        const x = data.length === 1 ? padL + plotW / 2 : padL + (i / (data.length - 1)) * plotW;
        const y = padT + plotH - (val / 100) * plotH;
        return { ...d, x, y, val };
    });

    const linePath = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(1)} ${p.y.toFixed(1)}`).join(' ');
    const areaPath = points.length > 1
        ? `${linePath} L ${points[points.length - 1].x.toFixed(1)} ${(padT + plotH).toFixed(1)} L ${points[0].x.toFixed(1)} ${(padT + plotH).toFixed(1)} Z`
        : '';

    const activePoint = hoverIdx !== null ? points[hoverIdx] : null;

    return (
        <div className="position-relative w-100">
            <svg viewBox={`0 0 ${width} ${height}`} className="w-100" style={{ overflow: 'visible', maxHeight: height }}>
                <defs>
                    <linearGradient id="portalLineAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor={accent} stopOpacity="0.28" />
                        <stop offset="100%" stopColor={accent} stopOpacity="0.01" />
                    </linearGradient>
                </defs>

                {[0, 25, 50, 75, 100].map((tick) => {
                    const y = padT + plotH - (tick / 100) * plotH;
                    return (
                        <g key={tick}>
                            <line x1={padL} y1={y} x2={width - padR} y2={y} stroke="#e2e8f0" strokeDasharray="3 3" strokeWidth="1" />
                            <text x={padL - 8} y={y + 4} textAnchor="end" fontSize="10" fill="#64748b">
                                {tick}%
                            </text>
                        </g>
                    );
                })}

                {areaPath && <path d={areaPath} fill="url(#portalLineAreaGrad)" />}
                {points.length > 1 && (
                    <path d={linePath} fill="none" stroke={accent} strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
                )}

                {points.map((p, idx) => {
                    const isHovered = hoverIdx === idx;
                    return (
                        <g
                            key={p.exam_id || idx}
                            onMouseEnter={() => setHoverIdx(idx)}
                            onMouseLeave={() => setHoverIdx(null)}
                            style={{ cursor: 'pointer' }}
                        >
                            <circle cx={p.x} cy={p.y} r={isHovered ? 8 : 5} fill="#fff" stroke={accent} strokeWidth={isHovered ? 3.5 : 2.5} />
                            <text x={p.x} y={height - 10} textAnchor="middle" fontSize="10.5" fill="#475569" fontWeight="600">
                                {(p.exam_name || `Exam ${idx + 1}`).slice(0, 12)}
                            </text>
                        </g>
                    );
                })}

                {activePoint && (
                    <g transform={`translate(${Math.min(Math.max(activePoint.x - 62, 8), width - 134)}, ${Math.max(activePoint.y - 54, 4)})`}>
                        <rect width="124" height="42" rx="8" fill="#0f172a" opacity="0.95" />
                        <text x="62" y="16" textAnchor="middle" fontSize="10" fill="#cbd5e1" fontWeight="600">
                            {(activePoint.exam_name || '').slice(0, 18)}
                        </text>
                        <text x="62" y="32" textAnchor="middle" fontSize="11.5" fill="#fff" fontWeight="700">
                            {activePoint.val}% ({activePoint.grade || '-'})
                        </text>
                    </g>
                )}
            </svg>
        </div>
    );
}

/**
 * Subject-wise Performance Bar Chart with optional Class Average comparison
 */
export function SubjectComparisonBarChart({ data = [], accent = '#0284c7' }) {
    const [hoverIdx, setHoverIdx] = useState(null);

    if (!data || data.length === 0) {
        return <EmptyChartState message="No subject marks available yet." />;
    }

    return (
        <div className="d-flex flex-column gap-3">
            {data.map((item, idx) => {
                const pct = Math.max(0, Math.min(100, Number(item.average_percentage || 0)));
                const clsAvg = item.class_average !== null && item.class_average !== undefined
                    ? Math.max(0, Math.min(100, Number(item.class_average)))
                    : null;
                const barColor = item.tag === 'Strength' ? '#10b981' : item.tag === 'Needs Focus' ? '#f59e0b' : accent;

                return (
                    <div
                        key={item.subject_id || idx}
                        className="p-2 rounded-3 transition-all"
                        style={{ backgroundColor: hoverIdx === idx ? '#f8fafc' : 'transparent' }}
                        onMouseEnter={() => setHoverIdx(idx)}
                        onMouseLeave={() => setHoverIdx(null)}
                    >
                        <div className="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                            <div className="d-flex align-items-center gap-2">
                                <span className="fw-semibold text-dark small">{item.subject}</span>
                                <span
                                    className="badge rounded-pill"
                                    style={{
                                        fontSize: 10,
                                        backgroundColor: item.tag === 'Strength' ? '#dcfce7' : item.tag === 'Needs Focus' ? '#fef3c7' : '#e0f2fe',
                                        color: item.tag === 'Strength' ? '#166534' : item.tag === 'Needs Focus' ? '#92400e' : '#075985',
                                    }}
                                >
                                    {item.tag}
                                </span>
                            </div>
                            <div className="small fw-bold text-dark">
                                {pct}% <span className="text-muted fw-normal">({item.grade})</span>
                                {clsAvg !== null && (
                                    <span className="ms-2 text-secondary fw-normal" style={{ fontSize: 11 }}>
                                        Class Avg: {clsAvg}%
                                    </span>
                                )}
                            </div>
                        </div>

                        <div className="position-relative rounded-pill bg-light overflow-hidden" style={{ height: 10 }}>
                            <div
                                className="h-100 rounded-pill"
                                style={{
                                    width: `${pct}%`,
                                    backgroundColor: barColor,
                                    transition: 'width 0.5s ease',
                                }}
                            />
                            {clsAvg !== null && (
                                <div
                                    title={`Class Average: ${clsAvg}%`}
                                    style={{
                                        position: 'absolute',
                                        left: `${clsAvg}%`,
                                        top: 0,
                                        bottom: 0,
                                        width: 2.5,
                                        backgroundColor: '#0f172a',
                                    }}
                                />
                            )}
                        </div>
                    </div>
                );
            })}
            <div className="d-flex align-items-center gap-3 small text-muted pt-1 border-top" style={{ fontSize: 11 }}>
                <span className="d-inline-flex align-items-center gap-1">
                    <span className="rounded-circle d-inline-block" style={{ width: 8, height: 8, backgroundColor: '#10b981' }} /> Strength
                </span>
                <span className="d-inline-flex align-items-center gap-1">
                    <span className="rounded-circle d-inline-block" style={{ width: 8, height: 8, backgroundColor: accent }} /> On Track
                </span>
                <span className="d-inline-flex align-items-center gap-1">
                    <span className="rounded-circle d-inline-block" style={{ width: 8, height: 8, backgroundColor: '#f59e0b' }} /> Needs Focus
                </span>
                <span className="d-inline-flex align-items-center gap-1">
                    <span className="d-inline-block" style={{ width: 2, height: 10, backgroundColor: '#0f172a' }} /> Class Avg Marker
                </span>
            </div>
        </div>
    );
}

/**
 * Animated Attendance Donut Chart
 */
export function AttendanceDonutChart({ summary }) {
    const total = Number(summary?.total || 0);
    const present = Number(summary?.present || 0);
    const absent = Number(summary?.absent || 0);
    const late = Number(summary?.late || 0);
    const leave = Number(summary?.leave || 0);
    const pct = Number(summary?.percentage || 0);

    if (total === 0) {
        return <EmptyChartState message="No attendance records marked yet." />;
    }

    const r = 52;
    const c = 2 * Math.PI * r;
    const segments = [
        { label: 'Present', value: present, color: '#10b981' },
        { label: 'Late', value: late, color: '#f59e0b' },
        { label: 'Leave', value: leave, color: '#6366f1' },
        { label: 'Absent', value: absent, color: '#ef4444' },
    ];

    let offset = 0;

    return (
        <div className="d-flex flex-column flex-sm-row align-items-center gap-4">
            <div className="position-relative flex-shrink-0" style={{ width: 140, height: 140 }}>
                <svg viewBox="0 0 140 140" className="w-100 h-100" style={{ transform: 'rotate(-90deg)' }}>
                    <circle cx="70" cy="70" r={r} fill="none" stroke="#f1f5f9" strokeWidth="14" />
                    {segments.map((seg) => {
                        if (seg.value <= 0) return null;
                        const dash = (seg.value / total) * c;
                        const currentOffset = offset;
                        offset += dash;
                        return (
                            <circle
                                key={seg.label}
                                cx="70"
                                cy="70"
                                r={r}
                                fill="none"
                                stroke={seg.color}
                                strokeWidth="14"
                                strokeDasharray={`${dash} ${c - dash}`}
                                strokeDashoffset={-currentOffset}
                                strokeLinecap="butt"
                            />
                        );
                    })}
                </svg>
                <div className="position-absolute top-50 start-50 translate-middle text-center">
                    <div className="fw-bold text-dark fs-5 lh-1">{pct}%</div>
                    <div className="text-muted" style={{ fontSize: 10.5 }}>Attendance</div>
                </div>
            </div>

            <div className="flex-grow-1 w-100 d-grid gap-2" style={{ gridTemplateColumns: 'repeat(2, minmax(0, 1fr))' }}>
                {segments.map((seg) => (
                    <div key={seg.label} className="border rounded-3 p-2 bg-light-subtle">
                        <div className="d-flex align-items-center gap-1 small text-muted" style={{ fontSize: 11 }}>
                            <span className="rounded-circle d-inline-block" style={{ width: 8, height: 8, backgroundColor: seg.color }} />
                            {seg.label}
                        </div>
                        <div className="fw-bold text-dark fs-6">{seg.value}</div>
                    </div>
                ))}
            </div>
        </div>
    );
}

/**
 * Monthly Attendance Trend Bar Graph
 */
export function MonthlyAttendanceBarChart({ data = [], accent = '#0284c7' }) {
    if (!data || data.length === 0) {
        return <EmptyChartState message="Monthly attendance trend will appear once attendance is recorded." />;
    }

    return (
        <div className="d-flex align-items-end justify-content-around gap-2 pt-3" style={{ minHeight: 190 }}>
            {data.map((m) => {
                const pct = Math.max(0, Math.min(100, Number(m.percentage || 0)));
                return (
                    <div key={m.month} className="d-flex flex-column align-items-center flex-grow-1" style={{ maxWidth: 64 }}>
                        <div className="small fw-bold text-dark mb-1" style={{ fontSize: 11 }}>{pct}%</div>
                        <div
                            className="w-100 rounded-3 bg-light d-flex align-items-end overflow-hidden"
                            style={{ height: 120 }}
                            title={`${m.label}: ${m.present} Present, ${m.absent} Absent, ${m.late} Late`}
                        >
                            <div
                                className="w-100 rounded-top-3"
                                style={{
                                    height: `${Math.max(4, pct)}%`,
                                    background: pct >= 85 ? 'linear-gradient(180deg, #10b981, #059669)' : pct >= 70 ? accent : '#f59e0b',
                                    transition: 'height 0.5s ease',
                                }}
                            />
                        </div>
                        <div className="text-muted mt-2 text-center fw-semibold" style={{ fontSize: 10.5 }}>
                            {m.label}
                        </div>
                    </div>
                );
            })}
        </div>
    );
}

/**
 * Fee Payment Analytics Ring & Breakdown
 */
export function FeeAnalyticsRing({ summary, currency = '₹', accent = '#0284c7' }) {
    const annual = Number(summary?.total_annual_fee || 0);
    const paid = Number(summary?.total_paid || 0);
    const dueNow = Number(summary?.pending_due_now || 0);
    const sessionDue = Number(summary?.total_session_due || 0);
    const paidPct = annual > 0 ? Math.min(100, Math.round((paid / annual) * 100)) : 0;

    const r = 46;
    const c = 2 * Math.PI * r;
    const dash = (paidPct / 100) * c;

    return (
        <div className="d-flex flex-column flex-sm-row align-items-center gap-4">
            <div className="position-relative flex-shrink-0" style={{ width: 124, height: 124 }}>
                <svg viewBox="0 0 120 120" className="w-100 h-100" style={{ transform: 'rotate(-90deg)' }}>
                    <circle cx="60" cy="60" r={r} fill="none" stroke="#fee2e2" strokeWidth="12" />
                    <circle
                        cx="60"
                        cy="60"
                        r={r}
                        fill="none"
                        stroke="#10b981"
                        strokeWidth="12"
                        strokeDasharray={`${dash} ${c - dash}`}
                        strokeLinecap="round"
                    />
                </svg>
                <div className="position-absolute top-50 start-50 translate-middle text-center">
                    <div className="fw-bold text-dark fs-5 lh-1">{paidPct}%</div>
                    <div className="text-muted" style={{ fontSize: 10 }}>Paid</div>
                </div>
            </div>

            <div className="flex-grow-1 w-100 d-flex flex-column gap-2">
                <div className="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                    <span className="small text-secondary fw-medium">Annual Session Fee</span>
                    <span className="fw-bold text-dark">{currency}{annual.toLocaleString('en-IN')}</span>
                </div>
                <div className="d-flex justify-content-between align-items-center p-2 rounded-3" style={{ backgroundColor: '#ecfdf5' }}>
                    <span className="small text-success fw-medium">Total Paid</span>
                    <span className="fw-bold text-success">{currency}{paid.toLocaleString('en-IN')}</span>
                </div>
                <div className="d-flex justify-content-between align-items-center p-2 rounded-3" style={{ backgroundColor: dueNow > 0 ? '#fef2f2' : '#f8fafc' }}>
                    <span className={`small fw-medium ${dueNow > 0 ? 'text-danger' : 'text-secondary'}`}>Due Till Current Month</span>
                    <span className={`fw-bold ${dueNow > 0 ? 'text-danger' : 'text-dark'}`}>{currency}{dueNow.toLocaleString('en-IN')}</span>
                </div>
                {sessionDue > dueNow && (
                    <div className="d-flex justify-content-between align-items-center px-2 small text-muted">
                        <span>Total Remaining (Full Session)</span>
                        <span className="fw-semibold">{currency}{sessionDue.toLocaleString('en-IN')}</span>
                    </div>
                )}
            </div>
        </div>
    );
}


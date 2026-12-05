import React from 'react';
import { ArrowRight, Check, Database, Sparkles } from 'lucide-react';

const DEFAULT_PLAN_FEATURES = [
    'Student & Admission Management',
    'Fee Collection & GST/Receipts',
    'Attendance & Biometric/RFID',
    'Exams, Marks & Report Cards',
    'HR, Payroll & Expenses',
    'Transport, Hostel & Library',
    'Online CBT, Videos & Live Class',
    'Dedicated Isolated Database',
];

const RIBBON_THEMES = [
    { bg: '#0891b2', accent: '#0284c7', softBg: '#ecfeff' },
    { bg: '#7c3aed', accent: '#7c3aed', softBg: '#f5f3ff' },
    { bg: '#0284c7', accent: '#0ea5e9', softBg: '#f0f9ff' },
    { bg: '#0f172a', accent: '#1e293b', softBg: '#f8fafc' },
    { bg: '#059669', accent: '#10b981', softBg: '#ecfdf5' },
    { bg: '#4f46e5', accent: '#6366f1', softBg: '#eef2ff' },
];

function extractRibbonLabel(plan, idx) {
    const raw = (plan?.name || '').split('(')[0].trim();
    if (raw) {
        return raw.toUpperCase().slice(0, 12);
    }
    return `PLAN ${idx + 1}`;
}

function parseFeatures(plan) {
    let feats = [];
    if (Array.isArray(plan?.features_json)) {
        feats = plan.features_json;
    } else if (typeof plan?.features_json === 'string' && plan.features_json.trim()) {
        try {
            const parsed = JSON.parse(plan.features_json);
            if (Array.isArray(parsed)) feats = parsed;
        } catch {
            feats = plan.features_json.split(/\r?\n|,/).map((s) => s.trim()).filter(Boolean);
        }
    }
    return feats.length > 0 ? feats : DEFAULT_PLAN_FEATURES;
}

export default function PricingPlanCards({ plans = [], onSelectPlan }) {
    if (!plans || plans.length === 0) {
        return (
            <div className="text-center py-5 text-muted small border rounded-4 bg-light-subtle">
                No subscription plans match this student count filter. Clear the filter to see all plans.
            </div>
        );
    }

    return (
        <div className="row g-3 g-xl-4">
            {plans.map((plan, idx) => {
                const theme = RIBBON_THEMES[idx % RIBBON_THEMES.length];
                const ribbonLabel = extractRibbonLabel(plan, idx);
                const features = parseFeatures(plan);
                const isPopular = plan.min_students === 251 || plan.min_students === 751;

                return (
                    <div className="col-12 col-md-6 col-lg-3" key={plan.id}>
                        <div
                            className="bg-white rounded-4 p-3 p-xl-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden transition-all"
                            style={{
                                border: isPopular ? `2px solid ${theme.accent}` : '1px solid #e2e8f0',
                                boxShadow: isPopular
                                    ? '0 18px 36px -12px rgba(2, 132, 199, 0.2)'
                                    : '0 8px 24px -8px rgba(15, 23, 42, 0.08)',
                            }}
                        >
                            {/* Top-Right Diagonal Corner Ribbon */}
                            <div
                                style={{
                                    position: 'absolute',
                                    top: '18px',
                                    right: '-38px',
                                    width: '148px',
                                    backgroundColor: theme.bg,
                                    color: '#ffffff',
                                    textAlign: 'center',
                                    fontSize: '10px',
                                    fontWeight: 800,
                                    letterSpacing: '0.08em',
                                    padding: '5px 0',
                                    transform: 'rotate(45deg)',
                                    boxShadow: '0 4px 10px rgba(0, 0, 0, 0.16)',
                                    zIndex: 2,
                                }}
                            >
                                {ribbonLabel}
                            </div>

                            <div>
                                {/* Tier Capacity Subtitle */}
                                <div
                                    className="fw-bold text-uppercase mb-1 pe-5"
                                    style={{ fontSize: '11px', letterSpacing: '0.07em', color: theme.accent }}
                                >
                                    {plan.min_students || 1} – {plan.max_students} STUDENTS
                                </div>

                                {/* Plan Title */}
                                <h5
                                    className="fw-bold text-dark mb-3 pe-5"
                                    style={{ fontFamily: "'Outfit', sans-serif", fontSize: '19px', lineHeight: 1.25 }}
                                >
                                    {plan.name}
                                </h5>

                                {/* Price Display */}
                                <div className="d-flex align-items-baseline gap-1 mb-2">
                                    <span className="text-muted fw-semibold" style={{ fontSize: '16px' }}>₹</span>
                                    <span
                                        className="fw-bold text-dark"
                                        style={{ fontFamily: "'Outfit', sans-serif", fontSize: '34px', lineHeight: 1 }}
                                    >
                                        {Number(plan.price || 0).toLocaleString('en-IN')}
                                    </span>
                                    <span className="text-muted small fw-medium">/ month</span>
                                </div>

                                {/* Capacity / Popular Pill Row */}
                                <div className="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <span
                                        className="badge rounded-pill fw-bold px-2 py-1"
                                        style={{ backgroundColor: '#dcfce7', color: '#15803d', fontSize: '11px' }}
                                    >
                                        Up to {plan.max_branches || 1} Branch{(plan.max_branches || 1) > 1 ? 'es' : ''}
                                    </span>
                                    <span
                                        className="badge rounded-pill fw-bold px-2 py-1"
                                        style={{ backgroundColor: '#e0f2fe', color: '#0369a1', fontSize: '11px' }}
                                    >
                                        {plan.max_users || 10} Staff Users
                                    </span>
                                    {isPopular && (
                                        <span
                                            className="badge rounded-pill fw-bold px-2 py-1 d-inline-flex align-items-center gap-1"
                                            style={{ backgroundColor: '#fef3c7', color: '#b45309', fontSize: '10.5px' }}
                                        >
                                            <Sparkles size={10} /> MOST POPULAR
                                        </span>
                                    )}
                                </div>

                                {/* Soft Mint Highlight Box (like reference image) */}
                                <div
                                    className="rounded-3 px-3 py-2 mb-4"
                                    style={{
                                        backgroundColor: '#f0fdf4',
                                        border: '1px solid #bbf7d0',
                                    }}
                                >
                                    <div className="d-flex align-items-center gap-2 fw-bold text-dark" style={{ fontSize: '12.5px' }}>
                                        <Database size={14} className="text-success flex-shrink-0" />
                                        <span>Dedicated Isolated MySQL DB</span>
                                    </div>
                                    <div className="text-secondary mt-1" style={{ fontSize: '11.5px' }}>
                                        Includes Parent &amp; Student Portals + Free Cloud Updates
                                    </div>
                                </div>

                                {/* Included Highlights — All Features */}
                                <div
                                    className="fw-bold text-uppercase mb-2"
                                    style={{ fontSize: '10.5px', letterSpacing: '0.07em', color: '#64748b' }}
                                >
                                    INCLUDED HIGHLIGHTS
                                </div>
                                <ul className="list-unstyled d-flex flex-column gap-2 mb-4">
                                    {features.map((feat, fIdx) => (
                                        <li key={fIdx} className="d-flex align-items-start gap-2 text-secondary" style={{ fontSize: '13px', lineHeight: 1.4 }}>
                                            <Check size={15} className="flex-shrink-0 mt-1" style={{ color: '#0ea5e9', strokeWidth: 2.5 }} />
                                            <span>{feat}</span>
                                        </li>
                                    ))}
                                </ul>
                            </div>

                            {/* Sign Up Now Button */}
                            <button
                                type="button"
                                onClick={() => onSelectPlan(plan.id)}
                                className="btn w-100 py-2 fw-bold text-white border-0 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm"
                                style={{
                                    background: 'linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%)',
                                    borderRadius: '10px',
                                    height: '44px',
                                    fontSize: '13px',
                                    letterSpacing: '0.03em',
                                }}
                            >
                                <span>SIGN UP NOW</span>
                                <ArrowRight size={15} />
                            </button>
                        </div>
                    </div>
                );
            })}
        </div>
    );
}


import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    LayoutGrid,
    Building2,
    Wallet,
    IndianRupee,
    Copy,
    CheckCircle2,
    Clock,
    Users,
} from 'lucide-react';
import ErpSidebar from '../components/ErpSidebar';
import ErpTopbar from '../components/ErpTopbar';
import { apiRequest } from '../services/api';

const PARTNER_SECTIONS = [
    {
        label: 'PARTNER PORTAL',
        items: [
            { key: 'dashboard', label: 'Partner Dashboard', icon: LayoutGrid },
            { key: 'schools', label: 'Onboarded Schools', icon: Building2 },
            { key: 'passbook', label: 'Commission Passbook', icon: Wallet },
        ],
    },
];

export default function PartnerDashboard() {
    const navigate = useNavigate();
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [collapsed, setCollapsed] = useState(false);
    const [dark, setDark] = useState(false);
    const [activeKey, setActiveKey] = useState('dashboard');
    const [copied, setCopied] = useState(false);

    useEffect(() => {
        apiRequest('/api/partner/dashboard')
            .then(setData)
            .catch((err) => {
                if (err.status === 401) navigate('/master');
            })
            .finally(() => setLoading(false));
    }, []);

    const handleLogout = async () => {
        await apiRequest('/api/partner/logout', { method: 'POST' });
        navigate('/master');
    };

    const copyCode = () => {
        if (data?.partner?.referral_code) {
            navigator.clipboard?.writeText(data.partner.referral_code);
            setCopied(true);
            setTimeout(() => setCopied(false), 1800);
        }
    };

    if (loading) {
        return <div className="min-vh-100 d-flex align-items-center justify-content-center text-secondary">Loading Partner Dashboard...</div>;
    }

    const partner = data?.partner;
    const schools = data?.schools || [];
    const passbooks = data?.passbooks || [];
    const stats = data?.stats || {};

    return (
        <div className={`app-wrapper ${collapsed ? 'sidebar-collapsed-active' : ''}`}>
            <ErpSidebar
                brandTitle={partner?.name || 'Partner'}
                brandSub={`CODE: ${partner?.referral_code || ''}`}
                brandIcon={Users}
                sections={PARTNER_SECTIONS}
                activeKey={activeKey}
                activeSubKey={null}
                onSelect={(key) => setActiveKey(key)}
                onLogout={handleLogout}
                collapsed={collapsed}
            />

            <div className="main-wrapper">
                <ErpTopbar
                    title="Channel Partner Console"
                    codePill={partner?.referral_code}
                    dbPill={`Commission: ${partner?.commission_percent}%`}
                    userName={partner?.name || 'Partner'}
                    userRole="Channel Partner"
                    initials={(partner?.name || 'PT').slice(0, 2).toUpperCase()}
                    onToggleSidebar={() => setCollapsed((c) => !c)}
                    dark={dark}
                    onToggleTheme={() => {
                        const next = !dark;
                        setDark(next);
                        document.documentElement.setAttribute('data-theme', next ? 'dark' : 'light');
                    }}
                    onLogout={handleLogout}
                />

                <div className="page-container flex-grow-1">
                    {/* Hero Card */}
                    <div className="erp-hero-card">
                        <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                            <div>
                                <div className="d-flex align-items-center gap-2 mb-2">
                                    <span className="badge bg-info-subtle text-info">Referral Code: {partner?.referral_code}</span>
                                    <span className="badge bg-success-subtle text-success">{partner?.commission_percent}% Commission</span>
                                </div>
                                <h3 className="fw-bold text-dark mb-1" style={{ fontSize: '21px' }}>
                                    Welcome back, {partner?.name}
                                </h3>
                                <p className="text-secondary mb-0" style={{ fontSize: '12.5px' }}>
                                    All onboard &amp; renewal commissions are credited on the <strong>1st of next month</strong> ({stats.nextPayoutDate}) with UTR tracking.
                                </p>
                            </div>
                            <button type="button" onClick={copyCode} className="btn btn-erp-cyan">
                                {copied ? <CheckCircle2 size={14} /> : <Copy size={14} />}
                                <span>{copied ? 'Code Copied!' : `Copy Code: ${partner?.referral_code}`}</span>
                            </button>
                        </div>
                    </div>

                    {/* KPI Cards */}
                    <div className="row g-3 mb-3">
                        <div className="col-md-4">
                            <div className="erp-kpi-card">
                                <div className="d-flex justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">ONBOARDED SCHOOLS</div>
                                        <div className="erp-kpi-value">{stats.totalSchools || 0}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#ecfeff', color: '#0284c7' }}><Building2 size={18} /></div>
                                </div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="erp-kpi-card">
                                <div className="d-flex justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">PENDING (NEXT 1ST PAYOUT)</div>
                                        <div className="erp-kpi-value text-warning">₹{Number(stats.pendingCommission || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#fffbeb', color: '#d97706' }}><Clock size={18} /></div>
                                </div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="erp-kpi-card">
                                <div className="d-flex justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">CREDITED COMMISSION</div>
                                        <div className="erp-kpi-value text-success">₹{Number(stats.creditedCommission || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#ecfdf5', color: '#059669' }}><IndianRupee size={18} /></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Onboarded Schools Table */}
                    {(activeKey === 'dashboard' || activeKey === 'schools') && (
                        <div className="erp-section-card p-0 overflow-hidden mb-3">
                            <div className="px-4 py-3 border-bottom">
                                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '14px' }}>My Onboarded Schools ({schools.length})</h6>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-modern align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>SCHOOL</th>
                                            <th>OWNER &amp; CONTACT</th>
                                            <th>PLAN</th>
                                            <th>ONBOARDED</th>
                                            <th>EXPIRY / RENEWAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {schools.length === 0 ? (
                                            <tr><td colSpan={5} className="text-center py-4 text-muted">No schools onboarded with your code yet.</td></tr>
                                        ) : schools.map((s) => (
                                            <tr key={s.id}>
                                                <td>
                                                    <div className="fw-bold text-dark">{s.school_name}</div>
                                                    <span className="badge bg-light text-secondary border">{s.school_code}</span>
                                                </td>
                                                <td className="small">
                                                    <div>{s.owner_name}</div>
                                                    <div className="text-muted">{s.mobile} &bull; {s.email}</div>
                                                </td>
                                                <td>{s.plan?.name || '-'}</td>
                                                <td className="small text-secondary">{new Date(s.created_at).toLocaleString()}</td>
                                                <td className="small">
                                                    <span className="badge bg-info-subtle text-info">
                                                        Exp: {s.latest_subscription?.end_date || 'N/A'}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {/* Passbook Table */}
                    {(activeKey === 'dashboard' || activeKey === 'passbook') && (
                        <div className="erp-section-card p-0 overflow-hidden">
                            <div className="px-4 py-3 border-bottom">
                                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '14px' }}>Commission Passbook ({passbooks.length})</h6>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-modern align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>DATE &amp; TIME</th>
                                            <th>SCHOOL DETAILS</th>
                                            <th>TYPE &amp; PLAN</th>
                                            <th>COMMISSION</th>
                                            <th>PAYOUT DATE</th>
                                            <th>STATUS &amp; UTR</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {passbooks.length === 0 ? (
                                            <tr><td colSpan={6} className="text-center py-4 text-muted">No commission entries yet.</td></tr>
                                        ) : passbooks.map((p) => (
                                            <tr key={p.id}>
                                                <td className="small text-secondary">{new Date(p.created_at).toLocaleString()}</td>
                                                <td className="small">
                                                    <div className="fw-bold text-dark">{p.school?.school_name}</div>
                                                    <div className="text-muted">{p.school?.school_code} &bull; {p.school?.mobile}</div>
                                                </td>
                                                <td className="small">
                                                    <span className="badge bg-light text-dark border text-uppercase me-1">{p.type}</span>
                                                    {p.plan_name} (₹{p.plan_amount})
                                                </td>
                                                <td className="fw-bold text-success">+₹{p.commission_amount} ({p.commission_percent}%)</td>
                                                <td className="small">{p.payout_date}</td>
                                                <td>
                                                    {p.payout_status === 'credited' ? (
                                                        <div>
                                                            <span className="badge" style={{ background: '#dcfce7', color: '#15803d' }}>Credited</span>
                                                            <div className="small text-muted mt-1">UTR: <code>{p.utr_number}</code></div>
                                                        </div>
                                                    ) : (
                                                        <span className="badge" style={{ background: '#fef3c7', color: '#b45309' }}>Pending (1st)</span>
                                                    )}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}


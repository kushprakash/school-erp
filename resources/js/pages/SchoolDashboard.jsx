import React, { Suspense, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
    Users,
    UserCheck,
    IndianRupee,
    Building2,
    GraduationCap,
    ChevronLeft,
    ShieldCheck,
} from 'lucide-react';
import ErpSidebar from '../components/ErpSidebar';
import ErpTopbar from '../components/ErpTopbar';
import { SCHOOL_ERP_SECTIONS } from '../config/erpModules';
import { SCHOOL_PAGE_REGISTRY } from './school/schoolPageRegistry';
import { apiRequest } from '../services/api';

function resolveRouteSelection(section, sub) {
    if (!section || section === 'dashboard') {
        return { activeKey: 'dashboard', activeSubKey: null, activeModule: null };
    }
    for (const group of SCHOOL_ERP_SECTIONS) {
        const item = group.items.find((it) => it.key === section);
        if (item) {
            if (sub && item.children) {
                const subItem = item.children.find((c) => c.key === sub || c.module === sub);
                if (subItem) {
                    return {
                        activeKey: item.key,
                        activeSubKey: subItem.key,
                        activeModule: { slug: subItem.module, title: subItem.label, readOnly: Boolean(subItem.readOnly) },
                    };
                }
            }
            if (item.module) {
                return {
                    activeKey: item.key,
                    activeSubKey: null,
                    activeModule: { slug: item.module, title: item.label, readOnly: Boolean(item.readOnly) },
                };
            }
            return { activeKey: item.key, activeSubKey: null, activeModule: null };
        }
    }
    return { activeKey: 'dashboard', activeSubKey: null, activeModule: null };
}

export default function SchoolDashboard() {
    const navigate = useNavigate();
    const { section, sub } = useParams();
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [collapsed, setCollapsed] = useState(false);
    const [dark, setDark] = useState(false);
    const initial = resolveRouteSelection(section, sub);
    const [activeKey, setActiveKey] = useState(initial.activeKey);
    const [activeSubKey, setActiveSubKey] = useState(initial.activeSubKey);
    const [activeModule, setActiveModule] = useState(initial.activeModule);

    useEffect(() => {
        const resolved = resolveRouteSelection(section, sub);
        setActiveKey(resolved.activeKey);
        setActiveSubKey(resolved.activeSubKey);
        setActiveModule(resolved.activeModule);
    }, [section, sub]);

    const loadDashboard = async () => {
        try {
            const res = await apiRequest('/api/school/dashboard');
            setData(res);
        } catch (err) {
            if (err.status === 401) {
                navigate('/school');
            }
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadDashboard();
    }, []);

    const handleSelect = (key, subKey, item) => {
        setActiveKey(key);
        setActiveSubKey(subKey);
        if (key === 'dashboard') {
            setActiveModule(null);
            navigate('/school/dashboard');
            loadDashboard();
            return;
        }
        if (item?.module) {
            setActiveModule({ slug: item.module, title: item.label, readOnly: Boolean(item.readOnly) });
        }
        if (subKey) {
            navigate(`/school/${key}/${subKey}`);
        } else {
            navigate(`/school/${key}`);
        }
    };

    const handleLogout = async () => {
        await apiRequest('/api/school/logout', { method: 'POST' });
        navigate('/school');
    };

    const toggleTheme = () => {
        const next = !dark;
        setDark(next);
        document.documentElement.setAttribute('data-theme', next ? 'dark' : 'light');
    };

    if (loading) {
        return <div className="min-vh-100 d-flex align-items-center justify-content-center text-secondary">Loading School ERP...</div>;
    }

    const school = data?.school;

    return (
        <div className={`app-wrapper ${collapsed ? 'sidebar-collapsed-active' : ''}`}>
            <ErpSidebar
                brandTitle={school?.school_name || 'SchoolWala ERP'}
                brandSub={`ID: ${school?.school_code || 'SCHOOL'}`}
                brandIcon={GraduationCap}
                sections={SCHOOL_ERP_SECTIONS}
                activeKey={activeKey}
                activeSubKey={activeSubKey}
                onSelect={handleSelect}
                onLogout={handleLogout}
                collapsed={collapsed}
            />

            <div className="main-wrapper">
                <ErpTopbar
                    title={school?.school_name || 'School ERP'}
                    codePill={school?.school_code}
                    dbPill={`Tenant DB: ${school?.database_name || 'Isolated'}`}
                    ctaLabel="Fee Counter"
                    onCtaClick={() => handleSelect('fees', 'fee-collections', { module: 'fee-collections', label: 'Fee Collections' })}
                    userName={data?.userName || 'Admin'}
                    userRole={data?.userRole || 'Admin'}
                    initials={(data?.userName || 'AD').slice(0, 2).toUpperCase()}
                    onToggleSidebar={() => setCollapsed((c) => !c)}
                    dark={dark}
                    onToggleTheme={toggleTheme}
                    onLogout={handleLogout}
                />

                <div className="page-container flex-grow-1">
                    <div className="erp-breadcrumb-bar">
                        <div className="d-flex align-items-center gap-2 text-secondary" style={{ fontSize: '12.5px' }}>
                            <button
                                type="button"
                                onClick={() => handleSelect('dashboard', null, null)}
                                className="erp-back-btn"
                            >
                                <ChevronLeft size={13} />
                            </button>
                            <span>
                                &raquo; Overview &raquo;{' '}
                                <strong className="text-dark">{activeModule ? activeModule.title : 'ERP Dashboard'}</strong>
                            </span>
                        </div>
                        <div className="d-flex align-items-center gap-2 flex-wrap">
                            <span className="erp-pill-db">Tenant DB: {school?.database_name || 'Isolated'}</span>
                            <span className="badge bg-white text-secondary border" style={{ fontSize: '11px' }}>
                                Session: {data?.sessionName || 'Active'}
                            </span>
                        </div>
                    </div>

                    {activeModule && SCHOOL_PAGE_REGISTRY[activeModule.slug] ? (
                        <Suspense fallback={<div className="erp-section-card text-muted">Loading {activeModule.title}...</div>}>
                            {React.createElement(SCHOOL_PAGE_REGISTRY[activeModule.slug])}
                        </Suspense>
                    ) : (
                        <>
                            {/* Hero Card */}
                            <div className="erp-hero-card">
                                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                                    <div>
                                        <div className="d-flex align-items-center gap-2 mb-2">
                                            <span className="badge bg-info-subtle text-info border border-info-subtle" style={{ fontSize: '11px' }}>
                                                {school?.school_name}
                                            </span>
                                            <span className="badge bg-light text-secondary border" style={{ fontSize: '11px' }}>
                                                {school?.school_code}
                                            </span>
                                        </div>
                                        <h3 className="fw-bold text-dark mb-1" style={{ fontSize: '21px' }}>
                                            Welcome back, {data?.userName || 'Administrator'}
                                        </h3>
                                        <p className="text-secondary mb-0" style={{ fontSize: '12.5px' }}>
                                            Live school operations across <strong>{data?.branchesCount || 0} branches</strong>
                                            {' '}&bull; Fees collected <strong>₹{Number(data?.feesCollected || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</strong>
                                            {' '}&bull; {data?.studentsCount || 0} students / {data?.teachersCount || 0} teachers
                                        </p>
                                    </div>
                                    <div className="d-flex gap-2 flex-wrap">
                                        <button
                                            type="button"
                                            onClick={() => handleSelect('students', 'students', { module: 'students', label: 'All Students' })}
                                            className="btn btn-erp-outline"
                                        >
                                            All Students
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => handleSelect('fees', 'fee-collections', { module: 'fee-collections', label: 'Fee Collections' })}
                                            className="btn btn-erp-cyan"
                                        >
                                            Collect Fees
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {/* 4 KPI Cards */}
                            <div className="row g-3 mb-3">
                                <div className="col-md-6 col-xl-3">
                                    <div className="erp-kpi-card">
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">FEES COLLECTED</div>
                                                <div className="erp-kpi-value">₹{Number(data?.feesCollected || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#ecfeff', color: '#0284c7' }}>
                                                <IndianRupee size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-6 col-xl-3">
                                    <div className="erp-kpi-card">
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">TOTAL STUDENTS</div>
                                                <div className="erp-kpi-value">{data?.studentsCount || 0}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#eef2ff', color: '#4f46e5' }}>
                                                <Users size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-6 col-xl-3">
                                    <div className="erp-kpi-card">
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">TEACHERS &amp; STAFF</div>
                                                <div className="erp-kpi-value">{data?.teachersCount || 0}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#ecfdf5', color: '#059669' }}>
                                                <UserCheck size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-md-6 col-xl-3">
                                    <div className="erp-kpi-card">
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">ACTIVE BRANCHES</div>
                                                <div className="erp-kpi-value">{data?.branchesCount || 0}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#fffbeb', color: '#d97706' }}>
                                                <Building2 size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Recent Fee Collections */}
                            <div className="erp-section-card p-0 overflow-hidden">
                                <div className="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '14px' }}>Recent Fee Collections</h6>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>Live JSON data from /api/school/dashboard</div>
                                    </div>
                                    <span className="badge bg-info-subtle text-info d-inline-flex align-items-center gap-1">
                                        <ShieldCheck size={12} /> API Synced
                                    </span>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-modern align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>RECEIPT #</th>
                                                <th>STUDENT</th>
                                                <th>AMOUNT</th>
                                                <th className="text-end">STATUS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {(data?.recentCollections || []).length === 0 ? (
                                                <tr>
                                                    <td colSpan={4} className="text-center py-4 text-muted">
                                                        No recent fee collections found.
                                                    </td>
                                                </tr>
                                            ) : (
                                                (data?.recentCollections || []).map((row) => (
                                                    <tr key={row.id}>
                                                        <td className="fw-bold">#{row.id}</td>
                                                        <td>{row.student?.name || 'Student'}</td>
                                                        <td className="fw-bold text-success">₹{row.total_amount}</td>
                                                        <td className="text-end">
                                                            <span className="badge" style={{ background: '#dcfce7', color: '#15803d' }}>Paid</span>
                                                        </td>
                                                    </tr>
                                                ))
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}

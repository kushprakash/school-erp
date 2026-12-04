import React, { Suspense, useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
    Users,
    UserCheck,
    IndianRupee,
    Building2,
    GraduationCap,
    ChevronLeft,
    ShieldCheck,
    AlertCircle,
    Bus,
    BookOpen,
    BookX,
    UserPlus,
    FileText,
    ClipboardCheck,
    Calendar,
    Award,
    Bell,
    Settings,
    BedDouble,
    Library,
    Receipt,
    BarChart3,
    Video,
    Radio,
    FileSpreadsheet,
    UserSquare2,
    CreditCard,
    HelpCircle,
    Laptop,
    Briefcase,
    Wallet,
    Package,
    MessageSquare,
    User,
} from 'lucide-react';
import ErpSidebar from '../components/ErpSidebar';
import ErpTopbar from '../components/ErpTopbar';
import { SCHOOL_ERP_SECTIONS, STUDENT_ERP_SECTIONS } from '../config/erpModules';
import { SCHOOL_PAGE_REGISTRY } from './school/schoolPageRegistry';
import { apiRequest } from '../services/api';

function resolveRouteSelection(section, sub, sections) {
    if (!section || section === 'dashboard') {
        return { activeKey: 'dashboard', activeSubKey: null, activeModule: null };
    }
    // Direct sub-page registry match (for detail/edit/print routes)
    if (sub && SCHOOL_PAGE_REGISTRY[sub] && !sections.some((g) => g.items.some((it) => it.key === section && it.children?.some((c) => c.key === sub)))) {
        return {
            activeKey: section,
            activeSubKey: sub,
            activeModule: { slug: sub, title: sub.replace(/-/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()), readOnly: false },
        };
    }

    for (const group of sections) {
        const item = group.items.find((it) => it.key === section);
        if (item) {
            if (sub && item.children) {
                for (const c of item.children) {
                    if (c.key === sub || c.module === sub) {
                        return {
                            activeKey: item.key,
                            activeSubKey: c.key,
                            activeModule: { slug: c.module, title: c.label, readOnly: Boolean(c.readOnly) },
                        };
                    }
                    if (c.children) {
                        const nc = c.children.find((n) => n.key === sub || n.module === sub);
                        if (nc) {
                            return {
                                activeKey: item.key,
                                activeSubKey: nc.key,
                                activeModule: { slug: nc.module, title: nc.label, readOnly: Boolean(nc.readOnly) },
                            };
                        }
                    }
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
    const { section, sub, param } = useParams();
    const [data, setData] = useState(null);
    const [sessions, setSessions] = useState([]);
    const [currentSessionId, setCurrentSessionId] = useState('');
    const [showSessionModal, setShowSessionModal] = useState(false);
    const [sessionForm, setSessionForm] = useState({
        session_name: `${new Date().getFullYear()}-${new Date().getFullYear() + 1}`,
        start_date: `${new Date().getFullYear()}-04-01`,
        end_date: `${new Date().getFullYear() + 1}-03-31`,
        is_current: true,
    });
    const [savingSession, setSavingSession] = useState(false);
    const [sessionError, setSessionError] = useState('');
    const [loading, setLoading] = useState(true);
    const [collapsed, setCollapsed] = useState(false);
    const [dark, setDark] = useState(false);
    const todayStr = new Date().toISOString().slice(0, 10);
    const [fromDate, setFromDate] = useState(todayStr);
    const [toDate, setToDate] = useState(todayStr);

    const sections = useMemo(() => {
        return data?.userRole === 'Student' ? STUDENT_ERP_SECTIONS : SCHOOL_ERP_SECTIONS;
    }, [data?.userRole]);

    const resolved = useMemo(() => resolveRouteSelection(section, sub, sections), [section, sub, sections]);
    const [activeKey, setActiveKey] = useState(resolved.activeKey);
    const [activeSubKey, setActiveSubKey] = useState(resolved.activeSubKey);
    const [activeModule, setActiveModule] = useState(resolved.activeModule);

    useEffect(() => {
        setActiveKey(resolved.activeKey);
        setActiveSubKey(resolved.activeSubKey);
        setActiveModule(resolved.activeModule);
    }, [resolved]);

    const loadDashboard = async (fd = fromDate, td = toDate) => {
        try {
            const params = new URLSearchParams();
            if (fd) params.set('from_date', fd);
            if (td) params.set('to_date', td);
            const [dashRes, meRes] = await Promise.all([
                apiRequest(`/api/school/dashboard?${params.toString()}`),
                apiRequest('/api/school/me').catch(() => null),
            ]);
            setData(dashRes);
            if (meRes?.sessions) {
                setSessions(meRes.sessions);
                if (meRes.sessions.length === 0) {
                    setShowSessionModal(true);
                }
            }
            if (meRes?.currentSession?.id) setCurrentSessionId(String(meRes.currentSession.id));
            const iconHref = meRes?.school?.favicon || meRes?.school?.logo || dashRes?.school?.logo;
            if (iconHref) {
                ['icon', 'shortcut icon'].forEach((rel) => {
                    let link = document.head.querySelector(`link[rel='${rel}']`);
                    if (!link) {
                        link = document.createElement('link');
                        link.rel = rel;
                        document.head.appendChild(link);
                    }
                    link.href = iconHref;
                });
            }
            if (meRes?.school?.school_name || dashRes?.school?.school_name) {
                document.title = `${meRes?.school?.school_name || dashRes?.school?.school_name} — ERP`;
            }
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

    const handleSwitchSession = async (sessionId) => {
        try {
            await apiRequest('/api/school/switch-session', {
                method: 'POST',
                body: JSON.stringify({ session_id: Number(sessionId) }),
            });
            setCurrentSessionId(String(sessionId));
            loadDashboard();
        } catch (err) {
            alert(err.message);
        }
    };

    const handleCreateFirstSession = async (e) => {
        e.preventDefault();
        setSavingSession(true);
        setSessionError('');
        try {
            const res = await apiRequest('/api/school/admin/academic-sessions', {
                method: 'POST',
                body: JSON.stringify(sessionForm),
            });
            if (res?.item?.id) {
                await apiRequest('/api/school/switch-session', {
                    method: 'POST',
                    body: JSON.stringify({ session_id: Number(res.item.id) }),
                }).catch(() => {});
            }
            setShowSessionModal(false);
            await loadDashboard();
        } catch (err) {
            setSessionError(err.message || 'Could not create academic session.');
        } finally {
            setSavingSession(false);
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
    const PageComponent = activeModule ? SCHOOL_PAGE_REGISTRY[activeModule.slug] : null;

    return (
        <div className={`app-wrapper ${collapsed ? 'sidebar-collapsed-active' : ''}`}>
            <ErpSidebar
                brandTitle={school?.school_name || 'SchoolWala ERP'}
                brandSub={`ID: ${school?.school_code || 'SCHOOL'}`}
                brandIcon={GraduationCap}
                sections={sections}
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
                    ctaLabel={data?.userRole === 'Student' ? 'My Results' : 'Fee Counter'}
                    onCtaClick={() =>
                        data?.userRole === 'Student'
                            ? handleSelect('my-annual-results', null, { module: 'my-annual-results', label: 'My Annual Results' })
                            : handleSelect('fees', 'fee-collections', { module: 'fee-collections', label: 'Fee Collection' })
                    }
                    userName={data?.userName || 'Admin'}
                    userRole={data?.userRole || 'Admin'}
                    initials={(data?.userName || 'AD').slice(0, 2).toUpperCase()}
                    onToggleSidebar={() => setCollapsed((c) => !c)}
                    dark={dark}
                    onToggleTheme={toggleTheme}
                    onLogout={handleLogout}
                    rightExtra={
                        sessions.length > 0 ? (
                            <select
                                className="form-select form-select-sm d-none d-md-block"
                                style={{ width: '150px', fontSize: '12px' }}
                                value={currentSessionId}
                                onChange={(e) => handleSwitchSession(e.target.value)}
                                title="Academic Session"
                            >
                                {sessions.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.session_name}
                                    </option>
                                ))}
                            </select>
                        ) : null
                    }
                />

                <div className="page-container flex-grow-1">
                    {sessions.length === 0 && (
                        <div className="alert alert-warning border-warning d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3 mb-3 rounded-3 shadow-sm">
                            <div className="small fw-semibold text-dark">
                                ⚠️ <strong>No Active Academic Session found!</strong> Create an Academic Session first — all new insert/entry actions are locked until an active session is created.
                            </div>
                            <button
                                type="button"
                                className="btn btn-sm btn-warning fw-bold"
                                onClick={() => setShowSessionModal(true)}
                            >
                                + Create Academic Session Now
                            </button>
                        </div>
                    )}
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

                    {PageComponent ? (
                        <Suspense fallback={<div className="erp-section-card text-muted">Loading {activeModule.title}...</div>}>
                            <PageComponent routeParam={param} moduleSlug={activeModule.slug} onNavigate={(path) => navigate(path)} />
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
                                    <div className="d-flex gap-2 flex-wrap align-items-center">
                                        <div className="d-inline-flex align-items-center gap-1 bg-light border rounded-3 px-2 py-1">
                                            <span className="small text-muted fw-semibold">From:</span>
                                            <input
                                                type="date"
                                                className="form-control form-control-sm border-0 bg-transparent"
                                                style={{ width: '130px' }}
                                                value={fromDate}
                                                onChange={(e) => setFromDate(e.target.value)}
                                            />
                                            <span className="small text-muted fw-semibold">To:</span>
                                            <input
                                                type="date"
                                                className="form-control form-control-sm border-0 bg-transparent"
                                                style={{ width: '130px' }}
                                                value={toDate}
                                                onChange={(e) => setToDate(e.target.value)}
                                            />
                                            <button
                                                type="button"
                                                onClick={() => loadDashboard(fromDate, toDate)}
                                                className="btn btn-erp-cyan btn-sm"
                                            >
                                                Filter
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setFromDate(todayStr);
                                                    setToDate(todayStr);
                                                    loadDashboard(todayStr, todayStr);
                                                }}
                                                className="btn btn-sm btn-outline-secondary"
                                            >
                                                Today
                                            </button>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={() => handleSelect('fees', 'fee-collections', { module: 'fee-collections', label: 'Fee Collection' })}
                                            className="btn btn-erp-cyan"
                                        >
                                            Collect Fees
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {/* 8 Analytics KPI Cards */}
                            <div className="row g-3 mb-3">
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('fees', 'dues-list', { module: 'dues-list', label: 'Dues List' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">TOTAL DUES</div>
                                                <div className="erp-kpi-value text-danger">₹{Number(data?.totalDues || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#fef2f2', color: '#dc2626' }}>
                                                <AlertCircle size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('fees', 'fee-collections', { module: 'fee-collections', label: 'Fee Collection' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">TOTAL COLLECTION</div>
                                                <div className="erp-kpi-value text-success">₹{Number(data?.feesCollected || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#ecfeff', color: '#0284c7' }}>
                                                <IndianRupee size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('students', 'students', { module: 'students', label: 'Student List' })}>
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
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('attendance', 'student-attendance', { module: 'student-attendance', label: 'Student Attendance' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">STUDENT ATTEND (TODAY)</div>
                                                <div className="erp-kpi-value">{data?.studentPresentToday || 0} <span className="fs-6 text-muted fw-normal">/ {data?.studentsCount || 0}</span></div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#ecfdf5', color: '#059669' }}>
                                                <ClipboardCheck size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('attendance', 'teacher-attendance', { module: 'teacher-attendance', label: 'Teacher Attendance' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">TEACHERS ATTEND (TODAY)</div>
                                                <div className="erp-kpi-value">{data?.teachersPresentToday || 0} <span className="fs-6 text-muted fw-normal">/ {data?.teachersCount || 0}</span></div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#f0fdfa', color: '#0d9488' }}>
                                                <UserCheck size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('transport', 'transport-attendance', { module: 'transport-attendance', label: 'Transport Attendance' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">VEHICLE ATTEND (TODAY)</div>
                                                <div className="erp-kpi-value">{data?.vehiclePresentToday || 0} <span className="fs-6 text-muted fw-normal">/ {data?.vehiclesCount || 0}</span></div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#fffbeb', color: '#d97706' }}>
                                                <Bus size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('homework', 'homework', { module: 'homework', label: 'Homework' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">HOMEWORK ASSIGNED</div>
                                                <div className="erp-kpi-value">{data?.homeworkAssignedToday || 0}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#f5f3ff', color: '#7c3aed' }}>
                                                <BookOpen size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="col-sm-6 col-xl-3">
                                    <div className="erp-kpi-card" style={{ cursor: 'pointer' }} onClick={() => handleSelect('homework', 'homework', { module: 'homework', label: 'Homework' })}>
                                        <div className="d-flex justify-content-between">
                                            <div>
                                                <div className="erp-kpi-label">HOMEWORK MISSING</div>
                                                <div className="erp-kpi-value text-warning">{data?.homeworkMissingSections || 0}</div>
                                            </div>
                                            <div className="erp-icon-tile" style={{ background: '#fff7ed', color: '#ea580c' }}>
                                                <BookX size={18} />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Quick Shortcuts — All Activity Box Buttons */}
                            <div className="erp-section-card mb-3">
                                <div className="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '14px' }}>Quick Activity Shortcuts</h6>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>Direct access to all school modules</div>
                                    </div>
                                </div>
                                <div className="row g-2">
                                    {[
                                        { label: 'Front Office', sec: 'front-office', sub: 'enquiries', mod: 'enquiries', icon: Building2, bg: '#e0f2fe', color: '#0369a1' },
                                        { label: 'Registration', sec: 'students', sub: 'registration', mod: 'registration', icon: UserSquare2, bg: '#fae8ff', color: '#a21caf' },
                                        { label: 'New Admission', sec: 'students', sub: 'new-admission', mod: 'new-admission', icon: UserPlus, bg: '#eef2ff', color: '#4f46e5' },
                                        { label: 'Existing Admission', sec: 'students', sub: 'existing-admission', mod: 'existing-admission', icon: GraduationCap, bg: '#e0e7ff', color: '#4338ca' },
                                        { label: 'Student List', sec: 'students', sub: 'students', mod: 'students', icon: Users, bg: '#f0f9ff', color: '#0284c7' },
                                        { label: 'Student Docs', sec: 'students', sub: 'student-documents', mod: 'student-documents', icon: FileText, bg: '#ecfeff', color: '#0891b2' },
                                        { label: 'Fee Collection', sec: 'fees', sub: 'fee-collections', mod: 'fee-collections', icon: IndianRupee, bg: '#ecfdf5', color: '#059669' },
                                        { label: 'Dues List', sec: 'fees', sub: 'dues-list', mod: 'dues-list', icon: AlertCircle, bg: '#fef2f2', color: '#dc2626' },
                                        { label: 'Demand Slip', sec: 'fees', sub: 'demand-slip', mod: 'demand-slip', icon: Receipt, bg: '#fff7ed', color: '#ea580c' },
                                        { label: 'Fee Reports', sec: 'fees', sub: 'fee-reports', mod: 'fee-reports', icon: BarChart3, bg: '#fefce8', color: '#ca8a04' },
                                        { label: 'Student Attend.', sec: 'attendance', sub: 'student-attendance', mod: 'student-attendance', icon: ClipboardCheck, bg: '#f0fdf4', color: '#16a34a' },
                                        { label: 'Teacher Attend.', sec: 'attendance', sub: 'teacher-attendance', mod: 'teacher-attendance', icon: UserCheck, bg: '#f0fdfa', color: '#0d9488' },
                                        { label: 'Vehicle Attend.', sec: 'transport', sub: 'transport-attendance', mod: 'transport-attendance', icon: Bus, bg: '#fffbeb', color: '#d97706' },
                                        { label: 'Assign Transport', sec: 'transport', sub: 'student-transport', mod: 'student-transport', icon: Bus, bg: '#fef3c7', color: '#b45309' },
                                        { label: 'Homework', sec: 'homework', sub: 'homework-master', mod: 'homeworks', icon: BookOpen, bg: '#f5f3ff', color: '#7c3aed' },
                                        { label: 'Certificates', sec: 'certificates', sub: 'cert-bonafide', mod: 'cert-bonafide', icon: Award, bg: '#fef3c7', color: '#d97706' },
                                        { label: 'ID Cards', sec: 'id-cards', sub: 'id-card-student', mod: 'id-card-student', icon: CreditCard, bg: '#e0f2fe', color: '#0284c7' },
                                        { label: 'Video Class', sec: 'video', sub: 'videos', mod: 'videos', icon: Video, bg: '#ede9fe', color: '#6d28d9' },
                                        { label: 'Live Class', sec: 'live', sub: 'live-classes', mod: 'live-classes', icon: Radio, bg: '#ffe4e6', color: '#e11d48' },
                                        { label: 'Question Desk', sec: 'question', sub: 'questions', mod: 'questions', icon: HelpCircle, bg: '#ecfeff', color: '#0891b2' },
                                        { label: 'Online Test', sec: 'online-test', sub: 'online-test-exam', mod: 'online-test-exam', icon: Laptop, bg: '#eef2ff', color: '#4338ca' },
                                        { label: 'Human Resource', sec: 'hr', sub: 'employees', mod: 'employees', icon: Briefcase, bg: '#f0fdf4', color: '#15803d' },
                                        { label: 'Office Expense', sec: 'expense', sub: 'expenses', mod: 'expenses', icon: Wallet, bg: '#fff1f2', color: '#be123c' },
                                        { label: 'Inventory', sec: 'inventory', sub: 'items', mod: 'items', icon: Package, bg: '#fefce8', color: '#a16207' },
                                        { label: 'Exam Setup', sec: 'exams', sub: 'exams', mod: 'exams', icon: FileSpreadsheet, bg: '#fce7f3', color: '#be185d' },
                                        { label: 'Marks Entry', sec: 'exams', sub: 'marks', mod: 'marks', icon: Award, bg: '#fdf2f8', color: '#db2777' },
                                        { label: 'Timetable', sec: 'academics', sub: 'timetables', mod: 'timetables', icon: Calendar, bg: '#faf5ff', color: '#9333ea' },
                                        { label: 'Hostel', sec: 'hostel', sub: 'hostel-students', mod: 'hostel-students', icon: BedDouble, bg: '#fff1f2', color: '#e11d48' },
                                        { label: 'Library', sec: 'library', sub: 'books', mod: 'books', icon: Library, bg: '#eff6ff', color: '#2563eb' },
                                        { label: 'Message Center', sec: 'messages', sub: 'message-sms', mod: 'message-sms', icon: MessageSquare, bg: '#ecfdf5', color: '#059669' },
                                        { label: 'Notices', sec: 'notices-direct', sub: null, mod: 'notices', icon: Bell, bg: '#fef9c3', color: '#a16207' },
                                        { label: 'Portal Settings', sec: 'settings', sub: null, mod: 'settings', icon: Settings, bg: '#f8fafc', color: '#334155' },
                                        { label: 'My Profile', sec: 'profile', sub: null, mod: 'profile', icon: User, bg: '#f1f5f9', color: '#475569' },
                                    ].map((sc) => {
                                        const Icon = sc.icon;
                                        return (
                                            <div key={sc.label} className="col-6 col-sm-4 col-md-3 col-xl-2">
                                                <button
                                                    type="button"
                                                    onClick={() => handleSelect(sc.sec, sc.sub, { module: sc.mod, label: sc.label })}
                                                    className="w-100 border rounded-3 p-2 bg-white text-center d-flex flex-column align-items-center justify-content-center gap-2 shadow-sm h-100"
                                                    style={{ transition: 'transform 0.15s ease' }}
                                                >
                                                    <div
                                                        className="rounded-3 d-flex align-items-center justify-content-center"
                                                        style={{ width: 40, height: 40, background: sc.bg, color: sc.color }}
                                                    >
                                                        <Icon size={19} />
                                                    </div>
                                                    <span className="fw-semibold text-dark" style={{ fontSize: '11.5px', lineHeight: 1.2 }}>{sc.label}</span>
                                                </button>
                                            </div>
                                        );
                                    })}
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
            {/* Auto-open Academic Session Setup Modal when no active session exists */}
            {showSessionModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.6)', backdropFilter: 'blur(3px)', zIndex: 2100 }}>
                    <div className="modal-dialog modal-dialog-centered" style={{ maxWidth: '460px' }}>
                        <div className="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                                <div>
                                    <h6 className="fw-bold text-dark mb-0">Create Active Academic Session</h6>
                                    <div className="text-muted" style={{ fontSize: '11.5px' }}>
                                        Required before adding students, fees, attendance, or exams
                                    </div>
                                </div>
                                <button type="button" className="btn-close btn-sm" onClick={() => setShowSessionModal(false)} />
                            </div>
                            <form onSubmit={handleCreateFirstSession} className="p-4">
                                {sessionError && <div className="alert alert-danger py-2 px-3 small">{sessionError}</div>}
                                <div className="mb-3">
                                    <label className="form-label small fw-bold text-muted">SESSION NAME *</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="e.g. 2026-2027"
                                        value={sessionForm.session_name}
                                        onChange={(e) => setSessionForm({ ...sessionForm, session_name: e.target.value })}
                                        required
                                    />
                                </div>
                                <div className="row g-3 mb-3">
                                    <div className="col-6">
                                        <label className="form-label small fw-bold text-muted">START DATE *</label>
                                        <input
                                            type="date"
                                            className="form-control"
                                            value={sessionForm.start_date}
                                            onChange={(e) => setSessionForm({ ...sessionForm, start_date: e.target.value })}
                                            required
                                        />
                                    </div>
                                    <div className="col-6">
                                        <label className="form-label small fw-bold text-muted">END DATE *</label>
                                        <input
                                            type="date"
                                            className="form-control"
                                            value={sessionForm.end_date}
                                            onChange={(e) => setSessionForm({ ...sessionForm, end_date: e.target.value })}
                                            required
                                        />
                                    </div>
                                </div>
                                <div className="form-check mb-4">
                                    <input
                                        className="form-check-input"
                                        type="checkbox"
                                        id="modalCurrentSession"
                                        checked={sessionForm.is_current}
                                        onChange={(e) => setSessionForm({ ...sessionForm, is_current: e.target.checked })}
                                    />
                                    <label className="form-check-label small fw-semibold" htmlFor="modalCurrentSession">
                                        Set as Current Active Session
                                    </label>
                                </div>
                                <div className="d-flex justify-content-end gap-2">
                                    <button type="button" className="btn btn-light border btn-sm" onClick={() => setShowSessionModal(false)}>
                                        Later
                                    </button>
                                    <button type="submit" disabled={savingSession} className="btn btn-erp-primary btn-sm px-4">
                                        {savingSession ? 'Creating...' : 'Create & Activate Session'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    LayoutGrid,
    TrendingUp,
    Building2,
    CreditCard,
    Globe,
    ShieldCheck,
    Settings,
    Server,
    CheckCircle2,
    IndianRupee,
    Plus,
    ExternalLink,
    ChevronLeft,
    Database,
    Layers,
    Users,
} from 'lucide-react';
import ErpSidebar from '../components/ErpSidebar';
import ErpTopbar from '../components/ErpTopbar';
import { apiRequest } from '../services/api';

const MASTER_SECTIONS = [
    {
        label: 'OVERVIEW',
        items: [
            { key: 'dashboard', label: 'Master Dashboard', icon: LayoutGrid },
            { key: 'revenue', label: 'Revenue & P&L', icon: TrendingUp },
        ],
    },
    {
        label: 'SAAS MODULES',
        items: [
            {
                key: 'schools',
                label: 'Schools & Tenants',
                icon: Building2,
                children: [
                    { key: 'all-schools', label: 'All Schools' },
                    { key: 'register-school', label: 'Register New School' },
                ],
            },
            {
                key: 'billing',
                label: 'Billing & Plans',
                icon: CreditCard,
                children: [
                    { key: 'plans', label: 'Subscription Tiers' },
                    { key: 'ledger', label: 'Invoices & Ledger' },
                ],
            },
            { key: 'partners', label: 'Partners & Passbook', icon: Users },
            {
                key: 'domains',
                label: 'Domains & DBs',
                icon: Globe,
                children: [
                    { key: 'tenant-dbs', label: 'Tenant Databases' },
                    { key: 'custom-domains', label: 'Custom Domains' },
                ],
            },
        ],
    },
    {
        label: 'SYSTEM & CONFIG',
        items: [
            { key: 'cms', label: 'Website & CMS', icon: Globe },
            { key: 'promotions', label: 'Promotion Gallery', icon: Building2 },
            { key: 'blogs', label: 'Blog Manager', icon: Layers },
            { key: 'health', label: 'System Health', icon: ShieldCheck },
            { key: 'settings', label: 'Master Settings', icon: Settings },
        ],
    },
];

export default function MasterDashboard() {
    const navigate = useNavigate();
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [collapsed, setCollapsed] = useState(false);
    const [dark, setDark] = useState(false);
    const [activeKey, setActiveKey] = useState('dashboard');
    const [activeSubKey, setActiveSubKey] = useState(null);
    const [showModal, setShowModal] = useState(false);
    const [showPlanModal, setShowPlanModal] = useState(false);
    const [editingPlanId, setEditingPlanId] = useState(null);
    const [planForm, setPlanForm] = useState({
        name: '',
        price: '',
        min_students: 1,
        max_students: 100,
        max_branches: 2,
        max_users: 20,
        status: 'active',
    });
    const [submitting, setSubmitting] = useState(false);
    const [toast, setToast] = useState(null);
    const [siteSettings, setSiteSettings] = useState({});
    const [logoFile, setLogoFile] = useState(null);
    const [footerLogoFile, setFooterLogoFile] = useState(null);
    const [faviconFile, setFaviconFile] = useState(null);
    const [savingCms, setSavingCms] = useState(false);
    const [showPromoModal, setShowPromoModal] = useState(false);
    const [promoForm, setPromoForm] = useState({ school_name: '', school_code: '', tagline: '', image_url: '/images/hero-school-erp-3d.jpg', caption: '' });
    const [promoFile, setPromoFile] = useState(null);
    const [showPartnerModal, setShowPartnerModal] = useState(false);
    const [partnerForm, setPartnerForm] = useState({ name: '', email: '', mobile: '', password: 'password', referral_code: '', commission_percent: '20' });
    const [showBlogModal, setShowBlogModal] = useState(false);
    const [editingBlogId, setEditingBlogId] = useState(null);
    const [blogForm, setBlogForm] = useState({
        title: '',
        category: 'School ERP',
        read_time: '4 min read',
        image_url: '/images/hero-school-ecosystem-3d.jpg',
        excerpt: '',
        content: '',
        status: 'published',
    });
    const [form, setForm] = useState({
        school_name: '',
        school_code: '',
        owner_name: '',
        mobile: '',
        email: '',
        plan_id: '',
        subdomain: '',
        custom_domain: '',
        theme_color: '#0ea5e9',
    });

    const loadDashboard = async () => {
        try {
            const [res, cmsRes] = await Promise.all([
                apiRequest('/api/master/dashboard'),
                apiRequest('/api/master/site-settings').catch(() => ({ settings: {} })),
            ]);
            setData(res);
            setSiteSettings(cmsRes.settings || {});
            if (res.plans?.length && !form.plan_id) {
                setForm((prev) => ({ ...prev, plan_id: String(res.plans[0].id) }));
            }
        } catch (err) {
            if (err.status === 401) {
                navigate('/master');
            }
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadDashboard();
    }, []);

    const toggleTheme = () => {
        const next = !dark;
        setDark(next);
        document.documentElement.setAttribute('data-theme', next ? 'dark' : 'light');
    };

    const handleLogout = async () => {
        await apiRequest('/api/master/logout', { method: 'POST' });
        navigate('/master');
    };

    const handleSidebarSelect = (key, subKey) => {
        setActiveKey(key);
        setActiveSubKey(subKey);
        if (subKey === 'register-school') {
            setShowModal(true);
        } else if (subKey === 'plans') {
            openNewPlanModal();
        }
    };

    const openNewPlanModal = () => {
        setEditingPlanId(null);
        setPlanForm({ name: '', price: '', min_students: 1, max_students: 100, max_branches: 2, max_users: 20, status: 'active' });
        setShowPlanModal(true);
    };

    const openEditPlanModal = (p) => {
        setEditingPlanId(p.id);
        setPlanForm({
            name: p.name,
            price: p.price,
            min_students: p.min_students || 1,
            max_students: p.max_students,
            max_branches: p.max_branches || 2,
            max_users: p.max_users || 20,
            status: p.status || 'active',
        });
        setShowPlanModal(true);
    };

    const handleSavePlan = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            if (editingPlanId) {
                const res = await apiRequest(`/api/master/plans/${editingPlanId}`, {
                    method: 'PUT',
                    body: JSON.stringify(planForm),
                });
                setToast({ type: 'success', text: res.message });
            } else {
                const res = await apiRequest('/api/master/plans', {
                    method: 'POST',
                    body: JSON.stringify(planForm),
                });
                setToast({ type: 'success', text: res.message });
            }
            setShowPlanModal(false);
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    const handleDeletePlan = async (id) => {
        if (!window.confirm('Delete this plan?')) return;
        try {
            const res = await apiRequest(`/api/master/plans/${id}`, { method: 'DELETE' });
            setToast({ type: 'success', text: res.message });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        }
    };

    const handleCreateSchool = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        setToast(null);
        try {
            const res = await apiRequest('/api/master/schools', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setToast({ type: 'success', text: res.message });
            setShowModal(false);
            setForm({
                school_name: '',
                school_code: '',
                owner_name: '',
                mobile: '',
                email: '',
                plan_id: data?.plans?.[0]?.id ? String(data.plans[0].id) : '',
                subdomain: '',
                custom_domain: '',
                theme_color: '#0ea5e9',
            });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    const handleSaveSiteSettings = async (e) => {
        e.preventDefault();
        setSavingCms(true);
        setToast(null);
        try {
            const fd = new FormData();
            Object.entries(siteSettings).forEach(([k, v]) => fd.append(k, v ?? ''));
            if (logoFile) fd.append('logo_file', logoFile);
            if (footerLogoFile) fd.append('footer_logo_file', footerLogoFile);
            if (faviconFile) fd.append('favicon_file', faviconFile);
            const res = await fetch('/api/master/site-settings', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Failed to save settings');
            setSiteSettings(json.settings || siteSettings);
            setLogoFile(null);
            setFooterLogoFile(null);
            setFaviconFile(null);
            setToast({ type: 'success', text: json.message });
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSavingCms(false);
        }
    };

    const handleCreatePartner = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            const res = await apiRequest('/api/master/partners', {
                method: 'POST',
                body: JSON.stringify(partnerForm),
            });
            setToast({ type: 'success', text: res.message });
            setShowPartnerModal(false);
            setPartnerForm({ name: '', email: '', mobile: '', password: 'password', referral_code: '', commission_percent: '20' });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    const handlePayoutUtr = async (passbookId) => {
        const utr = window.prompt('Enter Bank / UPI UTR Number for this payout:');
        if (!utr) return;
        try {
            const res = await apiRequest(`/api/master/passbooks/${passbookId}/payout`, {
                method: 'POST',
                body: JSON.stringify({ utr_number: utr }),
            });
            setToast({ type: 'success', text: res.message });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        }
    };

    const handleRenewSchool = async (schoolId) => {
        if (!window.confirm('Renew this school subscription for +1 month?')) return;
        try {
            const res = await apiRequest(`/api/master/schools/${schoolId}/renew`, { method: 'POST' });
            setToast({ type: 'success', text: res.message });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        }
    };

    const handleSavePromo = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            const fd = new FormData();
            Object.entries(promoForm).forEach(([k, v]) => fd.append(k, v ?? ''));
            if (promoFile) fd.append('image_file', promoFile);
            const res = await fetch('/api/master/promotions', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Failed to add promotion');
            setToast({ type: 'success', text: json.message });
            setShowPromoModal(false);
            setPromoFile(null);
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    const handleDeletePromo = async (id) => {
        if (!window.confirm('Delete this promotion slide?')) return;
        try {
            const res = await apiRequest(`/api/master/promotions/${id}`, { method: 'DELETE' });
            setToast({ type: 'success', text: res.message });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        }
    };

    const openNewBlogModal = () => {
        setEditingBlogId(null);
        setBlogForm({
            title: '',
            category: 'School ERP',
            read_time: '4 min read',
            image_url: '/images/hero-school-ecosystem-3d.jpg',
            excerpt: '',
            content: '',
            status: 'published',
        });
        setShowBlogModal(true);
    };

    const openEditBlogModal = (b) => {
        setEditingBlogId(b.id);
        setBlogForm({
            title: b.title || '',
            category: b.category || 'School ERP',
            read_time: b.read_time || '4 min read',
            image_url: b.image_url || '/images/hero-school-ecosystem-3d.jpg',
            excerpt: b.excerpt || '',
            content: b.content || '',
            status: b.status || 'published',
        });
        setShowBlogModal(true);
    };

    const handleSaveBlog = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            if (editingBlogId) {
                const res = await apiRequest(`/api/master/blogs/${editingBlogId}`, {
                    method: 'PUT',
                    body: JSON.stringify(blogForm),
                });
                setToast({ type: 'success', text: res.message });
            } else {
                const res = await apiRequest('/api/master/blogs', {
                    method: 'POST',
                    body: JSON.stringify(blogForm),
                });
                setToast({ type: 'success', text: res.message });
            }
            setShowBlogModal(false);
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    const handleDeleteBlog = async (id) => {
        if (!window.confirm('Delete this blog article?')) return;
        try {
            const res = await apiRequest(`/api/master/blogs/${id}`, { method: 'DELETE' });
            setToast({ type: 'success', text: res.message });
            await loadDashboard();
        } catch (err) {
            setToast({ type: 'danger', text: err.message });
        }
    };

    if (loading) {
        return <div className="min-vh-100 d-flex align-items-center justify-content-center text-secondary">Loading Master Portal...</div>;
    }

    const schools = data?.schools || [];
    const plans = data?.plans || [];

    return (
        <div className={`app-wrapper ${collapsed ? 'sidebar-collapsed-active' : ''}`}>
            <ErpSidebar
                brandTitle="SchoolWala"
                brandSub="ID: SAAS-MASTER"
                brandIcon={Server}
                sections={MASTER_SECTIONS}
                activeKey={activeKey}
                activeSubKey={activeSubKey}
                onSelect={handleSidebarSelect}
                onLogout={handleLogout}
                collapsed={collapsed}
            />

            <div className="main-wrapper">
                <ErpTopbar
                    title="SchoolWala Master"
                    codePill="SAAS-CORE"
                    dbPill="Master DB: Connected"
                    ctaLabel="Register School"
                    onCtaClick={() => setShowModal(true)}
                    userName={data?.adminName || 'Super Admin'}
                    userRole="Super Admin"
                    initials="SA"
                    onToggleSidebar={() => setCollapsed((c) => !c)}
                    dark={dark}
                    onToggleTheme={toggleTheme}
                    onLogout={handleLogout}
                />

                <div className="page-container flex-grow-1">
                    {toast && (
                        <div className={`alert alert-${toast.type} alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3`}>
                            {toast.text}
                            <button type="button" className="btn-close" onClick={() => setToast(null)} />
                        </div>
                    )}

                    {/* Breadcrumb Bar */}
                    <div className="erp-breadcrumb-bar">
                        <div className="d-flex align-items-center gap-2 text-secondary" style={{ fontSize: '12.5px' }}>
                            <button type="button" onClick={() => navigate(-1)} className="erp-back-btn">
                                <ChevronLeft size={13} />
                            </button>
                            <span>&raquo; Overview &raquo; <strong className="text-dark">Master Dashboard</strong></span>
                        </div>
                        <div className="d-flex align-items-center gap-2 flex-wrap">
                            <span className="erp-pill-db">Master DB: {data?.masterDb || 'school'}</span>
                            <span className="badge bg-white text-secondary border" style={{ fontSize: '11px' }}>
                                React + API Mode
                            </span>
                        </div>
                    </div>

                    {activeKey === 'partners' ? (
                        <div className="d-flex flex-column gap-3">
                            <div className="erp-section-card p-0 overflow-hidden mb-0">
                                <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                                            Channel Partners <span className="badge bg-light text-secondary border ms-1">{(data?.partners || []).length}</span>
                                        </h6>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>Partners earn commission on every onboard &amp; renewal</div>
                                    </div>
                                    <button type="button" onClick={() => setShowPartnerModal(true)} className="btn btn-erp-cyan btn-sm">
                                        <Plus size={13} /> Add Partner
                                    </button>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-modern align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>PARTNER</th>
                                                <th>REFERRAL CODE</th>
                                                <th>COMMISSION %</th>
                                                <th>SCHOOLS</th>
                                                <th>STATUS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {(data?.partners || []).map((pt) => (
                                                <tr key={pt.id}>
                                                    <td>
                                                        <div className="fw-bold text-dark">{pt.name}</div>
                                                        <div className="text-muted" style={{ fontSize: '11px' }}>{pt.email} &bull; {pt.mobile}</div>
                                                    </td>
                                                    <td><span className="badge bg-info-subtle text-info">{pt.referral_code}</span></td>
                                                    <td className="fw-bold">{pt.commission_percent}%</td>
                                                    <td>{pt.schools_count || 0}</td>
                                                    <td><span className="badge" style={{ background: '#dcfce7', color: '#15803d' }}>{pt.status}</span></td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div className="erp-section-card p-0 overflow-hidden mb-0">
                                <div className="px-4 py-3 border-bottom">
                                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                                        Partner Passbook &amp; Monthly 1st Payouts ({(data?.passbooks || []).length})
                                    </h6>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-modern align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>DATE</th>
                                                <th>PARTNER</th>
                                                <th>SCHOOL</th>
                                                <th>TYPE &amp; COMMISSION</th>
                                                <th>PAYOUT DATE</th>
                                                <th className="text-end">STATUS / UTR</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {(data?.passbooks || []).length === 0 ? (
                                                <tr><td colSpan={6} className="text-center py-4 text-muted">No passbook entries yet.</td></tr>
                                            ) : (data?.passbooks || []).map((pb) => (
                                                <tr key={pb.id}>
                                                    <td className="small text-secondary">{new Date(pb.created_at).toLocaleDateString()}</td>
                                                    <td className="small"><strong>{pb.partner?.name}</strong> ({pb.partner?.referral_code})</td>
                                                    <td className="small">{pb.school?.school_name} ({pb.school?.school_code})</td>
                                                    <td className="small">
                                                        <span className="badge bg-light text-dark border text-uppercase me-1">{pb.type}</span>
                                                        <strong className="text-success">₹{pb.commission_amount}</strong> ({pb.commission_percent}%)
                                                    </td>
                                                    <td className="small">{pb.payout_date}</td>
                                                    <td className="text-end">
                                                        {pb.payout_status === 'credited' ? (
                                                            <span className="badge" style={{ background: '#dcfce7', color: '#15803d' }}>
                                                                Credited &bull; UTR: {pb.utr_number}
                                                            </span>
                                                        ) : (
                                                            <button type="button" onClick={() => handlePayoutUtr(pb.id)} className="btn btn-erp-cyan btn-sm">
                                                                Credit + UTR
                                                            </button>
                                                        )}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    ) : activeKey === 'promotions' ? (
                        <div className="erp-section-card p-0 overflow-hidden">
                            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                                        Promotion Gallery <span className="badge bg-light text-secondary border ms-1">{(data?.promotions || []).length}</span>
                                    </h6>
                                    <div className="text-muted" style={{ fontSize: '11px' }}>Auto-slid on Home (<code>/</code>) &amp; listed on <code>/gallery</code></div>
                                </div>
                                <button type="button" onClick={() => setShowPromoModal(true)} className="btn btn-erp-cyan btn-sm">
                                    <Plus size={13} /> Add Slide
                                </button>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-modern align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>SCHOOL</th>
                                            <th>TAGLINE</th>
                                            <th>IMAGE</th>
                                            <th className="text-end">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {(data?.promotions || []).map((pr) => (
                                            <tr key={pr.id}>
                                                <td>
                                                    <div className="fw-bold text-dark">{pr.school_name}</div>
                                                    <div className="text-muted" style={{ fontSize: '11px' }}>{pr.school_code}</div>
                                                </td>
                                                <td>{pr.tagline}</td>
                                                <td><img src={pr.image_url} alt={pr.school_name} style={{ width: '68px', height: '42px', objectFit: 'cover', borderRadius: '6px' }} /></td>
                                                <td className="text-end">
                                                    <button type="button" onClick={() => handleDeletePromo(pr.id)} className="btn btn-erp-outline btn-sm text-danger">&times;</button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ) : activeKey === 'blogs' ? (
                        <div className="erp-section-card p-0 overflow-hidden">
                            <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                                        Dynamic Blog Manager <span className="badge bg-light text-secondary border ms-1">{(data?.blogs || []).length}</span>
                                    </h6>
                                    <div className="text-muted" style={{ fontSize: '11px' }}>Articles stored in <code>blogs</code> table and shown on <code>/blog</code></div>
                                </div>
                                <button type="button" onClick={openNewBlogModal} className="btn btn-erp-cyan btn-sm">
                                    <Plus size={13} /> New Article
                                </button>
                            </div>
                            <div className="table-responsive">
                                <table className="table table-modern align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>TITLE</th>
                                            <th>CATEGORY</th>
                                            <th>STATUS</th>
                                            <th className="text-end">ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {(data?.blogs || []).map((b) => (
                                            <tr key={b.id}>
                                                <td>
                                                    <div className="fw-bold text-dark">{b.title}</div>
                                                    <div className="text-muted" style={{ fontSize: '11px' }}>/blog/{b.slug}</div>
                                                </td>
                                                <td><span className="badge bg-info-subtle text-info">{b.category}</span></td>
                                                <td><span className="badge" style={{ background: b.status === 'published' ? '#dcfce7' : '#f1f5f9', color: b.status === 'published' ? '#15803d' : '#475569' }}>{b.status}</span></td>
                                                <td className="text-end">
                                                    <button type="button" onClick={() => openEditBlogModal(b)} className="btn btn-erp-outline btn-sm me-1">Edit</button>
                                                    <button type="button" onClick={() => handleDeleteBlog(b.id)} className="btn btn-erp-outline btn-sm text-danger">&times;</button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ) : (activeKey === 'cms' || activeKey === 'settings') ? (
                        <div className="erp-section-card">
                            <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                                        Public Website CMS (Logo, Meta, Footer &amp; Contact Details)
                                    </h6>
                                    <div className="text-muted" style={{ fontSize: '11px' }}>
                                        Changes here update the live public website at <code>/</code> immediately.
                                    </div>
                                </div>
                                <a href="/" target="_blank" rel="noreferrer" className="btn btn-erp-outline btn-sm text-decoration-none">
                                    <ExternalLink size={13} /> Preview Website
                                </a>
                            </div>

                            <form onSubmit={handleSaveSiteSettings}>
                                <div className="row g-3">
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">SITE TITLE</label>
                                        <input type="text" className="form-control" value={siteSettings.site_name || ''} onChange={(e) => setSiteSettings({ ...siteSettings, site_name: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">TAGLINE (SUBTITLE)</label>
                                        <input type="text" className="form-control" value={siteSettings.tagline || ''} onChange={(e) => setSiteSettings({ ...siteSettings, tagline: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">META TITLE (SEO)</label>
                                        <input type="text" className="form-control" value={siteSettings.meta_title || ''} onChange={(e) => setSiteSettings({ ...siteSettings, meta_title: e.target.value })} />
                                    </div>

                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">HEADER LOGO URL</label>
                                        <input type="text" className="form-control" value={siteSettings.logo_url || ''} onChange={(e) => setSiteSettings({ ...siteSettings, logo_url: e.target.value })} placeholder="/uploads/site/logo.png" />
                                        <input type="file" accept="image/*" className="form-control form-control-sm mt-1" onChange={(e) => setLogoFile(e.target.files?.[0] || null)} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">FOOTER LOGO URL</label>
                                        <input type="text" className="form-control" value={siteSettings.footer_logo_url || ''} onChange={(e) => setSiteSettings({ ...siteSettings, footer_logo_url: e.target.value })} placeholder="/uploads/site/footer_logo.png" />
                                        <input type="file" accept="image/*" className="form-control form-control-sm mt-1" onChange={(e) => setFooterLogoFile(e.target.files?.[0] || null)} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">FAVICON URL</label>
                                        <input type="text" className="form-control" value={siteSettings.favicon_url || ''} onChange={(e) => setSiteSettings({ ...siteSettings, favicon_url: e.target.value })} placeholder="/uploads/site/favicon.png" />
                                        <input type="file" accept="image/*" className="form-control form-control-sm mt-1" onChange={(e) => setFaviconFile(e.target.files?.[0] || null)} />
                                    </div>

                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">META DESCRIPTION</label>
                                        <textarea rows={2} className="form-control" value={siteSettings.meta_description || ''} onChange={(e) => setSiteSettings({ ...siteSettings, meta_description: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">META KEYWORDS</label>
                                        <textarea rows={2} className="form-control" value={siteSettings.meta_keywords || ''} onChange={(e) => setSiteSettings({ ...siteSettings, meta_keywords: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">HERO SUBTITLE</label>
                                        <textarea rows={2} className="form-control" value={siteSettings.hero_subtitle || ''} onChange={(e) => setSiteSettings({ ...siteSettings, hero_subtitle: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">FOOTER DESCRIPTION</label>
                                        <textarea rows={2} className="form-control" value={siteSettings.footer_description || ''} onChange={(e) => setSiteSettings({ ...siteSettings, footer_description: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">COMPANY NAME</label>
                                        <input type="text" className="form-control" value={siteSettings.company_name || ''} onChange={(e) => setSiteSettings({ ...siteSettings, company_name: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">CONTACT ADDRESS</label>
                                        <input type="text" className="form-control" value={siteSettings.contact_address || ''} onChange={(e) => setSiteSettings({ ...siteSettings, contact_address: e.target.value })} />
                                    </div>
                                    <div className="col-md-12">
                                        <label className="form-label text-muted small fw-bold">GOOGLE MAP EMBED URL (for Contact Page)</label>
                                        <input type="text" className="form-control" value={siteSettings.google_map_embed || ''} onChange={(e) => setSiteSettings({ ...siteSettings, google_map_embed: e.target.value })} placeholder="https://www.google.com/maps?q=Patna,Bihar&output=embed" />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">CONTACT PHONE</label>
                                        <input type="text" className="form-control" value={siteSettings.contact_phone || ''} onChange={(e) => setSiteSettings({ ...siteSettings, contact_phone: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">CONTACT EMAIL</label>
                                        <input type="email" className="form-control" value={siteSettings.contact_email || ''} onChange={(e) => setSiteSettings({ ...siteSettings, contact_email: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">WHATSAPP NUMBER</label>
                                        <input type="text" className="form-control" value={siteSettings.whatsapp_number || ''} onChange={(e) => setSiteSettings({ ...siteSettings, whatsapp_number: e.target.value })} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">RECEIVING UPI VPA (FOR QR SIGNUP)</label>
                                        <input type="text" className="form-control" value={siteSettings.upi_vpa || ''} onChange={(e) => setSiteSettings({ ...siteSettings, upi_vpa: e.target.value })} placeholder="e.g. schoolwala@paytm" />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label text-muted small fw-bold">UPI MERCHANT NAME</label>
                                        <input type="text" className="form-control" value={siteSettings.upi_merchant_name || ''} onChange={(e) => setSiteSettings({ ...siteSettings, upi_merchant_name: e.target.value })} placeholder="e.g. SchoolWala ERP" />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">CIN NUMBER</label>
                                        <input type="text" className="form-control" value={siteSettings.cin_number || ''} onChange={(e) => setSiteSettings({ ...siteSettings, cin_number: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">GSTIN NUMBER</label>
                                        <input type="text" className="form-control" value={siteSettings.gstin_number || ''} onChange={(e) => setSiteSettings({ ...siteSettings, gstin_number: e.target.value })} />
                                    </div>
                                    <div className="col-md-4">
                                        <label className="form-label text-muted small fw-bold">COPYRIGHT TEXT</label>
                                        <input type="text" className="form-control" value={siteSettings.copyright_text || ''} onChange={(e) => setSiteSettings({ ...siteSettings, copyright_text: e.target.value })} />
                                    </div>
                                </div>
                                <div className="mt-4">
                                    <button type="submit" disabled={savingCms} className="btn btn-erp-cyan">
                                        {savingCms ? 'Saving Website Settings...' : 'Save Website Settings'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    ) : (
                        <>
                    {/* Welcome Hero Card */}
                    <div className="erp-hero-card">
                        <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                            <div>
                                <div className="d-flex align-items-center gap-2 flex-wrap mb-2">
                                    <span className="badge bg-info-subtle text-info border border-info-subtle" style={{ fontSize: '11px' }}>
                                        SchoolWala SaaS
                                    </span>
                                    <span className="badge bg-light text-secondary border" style={{ fontSize: '11px' }}>MASTER-CONTROL</span>
                                </div>
                                <h3 className="fw-bold text-dark mb-1" style={{ fontSize: '21px' }}>
                                    Welcome back, {data?.adminName || 'Super Admin'}
                                </h3>
                                <p className="text-secondary mb-0" style={{ fontSize: '12.5px' }}>
                                    Live SaaS operations across <strong>{data?.totalSchools || 0} registered schools</strong>
                                    {' '}&bull; Annual revenue <strong>₹{Number(data?.totalRevenue || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</strong>
                                    {' '}&bull; {data?.activeSubscriptions || 0} active subscriptions
                                </p>
                            </div>
                            <div className="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" onClick={() => navigate('/school')} className="btn btn-erp-outline">
                                    <ExternalLink size={14} />
                                    <span>School Portal</span>
                                </button>
                                <button type="button" onClick={() => setShowModal(true)} className="btn btn-erp-cyan">
                                    <Plus size={14} />
                                    <span>Register New School</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Top 4 KPI Cards */}
                    <div className="row g-3 mb-3">
                        <div className="col-md-6 col-xl-3">
                            <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-start justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">TOTAL SCHOOLS</div>
                                        <div className="erp-kpi-value">{data?.totalSchools || 0}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#ecfeff', color: '#0284c7' }}>
                                        <Building2 size={18} />
                                    </div>
                                </div>
                                <div className="d-flex justify-content-between mt-2 pt-2 border-top" style={{ fontSize: '11px' }}>
                                    <span className="text-secondary">Provisioned tenants</span>
                                    <span className="badge bg-info-subtle text-info" style={{ fontSize: '10px' }}>Multi-DB</span>
                                </div>
                            </div>
                        </div>

                        <div className="col-md-6 col-xl-3">
                            <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-start justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">ACTIVE SUBSCRIPTIONS</div>
                                        <div className="erp-kpi-value">{data?.activeSubscriptions || 0}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#ecfdf5', color: '#059669' }}>
                                        <CheckCircle2 size={18} />
                                    </div>
                                </div>
                                <div className="d-flex justify-content-between mt-2 pt-2 border-top" style={{ fontSize: '11px' }}>
                                    <span className="text-success fw-semibold">Live portals</span>
                                    <span className="text-muted">Auto-synced</span>
                                </div>
                            </div>
                        </div>

                        <div className="col-md-6 col-xl-3">
                            <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-start justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">ANNUAL REVENUE</div>
                                        <div className="erp-kpi-value">₹{Number(data?.totalRevenue || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#fffbeb', color: '#d97706' }}>
                                        <IndianRupee size={18} />
                                    </div>
                                </div>
                                <div className="d-flex justify-content-between mt-2 pt-2 border-top" style={{ fontSize: '11px' }}>
                                    <span className="text-success fw-semibold">SaaS Billing</span>
                                    <span className="text-muted">{plans.length} Plans</span>
                                </div>
                            </div>
                        </div>

                        <div className="col-md-6 col-xl-3">
                            <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                <div className="d-flex align-items-start justify-content-between">
                                    <div>
                                        <div className="erp-kpi-label">SYSTEM STATUS</div>
                                        <div className="erp-kpi-value text-success" style={{ fontSize: '20px' }}>Healthy</div>
                                    </div>
                                    <div className="erp-icon-tile" style={{ background: '#eef2ff', color: '#4f46e5' }}>
                                        <Database size={18} />
                                    </div>
                                </div>
                                <div className="d-flex justify-content-between mt-2 pt-2 border-top" style={{ fontSize: '11px' }}>
                                    <span className="text-secondary">API Connected</span>
                                    <span className="text-success fw-semibold">99.9% Uptime</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="erp-section-card">
                        <div className="d-flex justify-content-between align-items-center mb-3">
                            <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '13.5px' }}>Quick Actions &amp; SaaS Shortcuts</h6>
                            <span className="text-muted" style={{ fontSize: '11px' }}>Powered by /api/master/*</span>
                        </div>
                        <div className="row g-2 row-cols-1 row-cols-sm-2 row-cols-md-4">
                            <div className="col">
                                <button type="button" onClick={() => setShowModal(true)} className="erp-shortcut-tile w-100 text-start">
                                    <div className="erp-icon-tile" style={{ width: '34px', height: '34px', background: '#ecfeff', color: '#0284c7' }}>
                                        <Plus size={16} />
                                    </div>
                                    <div>
                                        <div className="erp-shortcut-title">New School</div>
                                        <div className="erp-shortcut-sub">Auto DB &amp; portal</div>
                                    </div>
                                </button>
                            </div>
                            <div className="col">
                                <button type="button" onClick={() => navigate('/school')} className="erp-shortcut-tile w-100 text-start">
                                    <div className="erp-icon-tile" style={{ width: '34px', height: '34px', background: '#ecfdf5', color: '#059669' }}>
                                        <ExternalLink size={16} />
                                    </div>
                                    <div>
                                        <div className="erp-shortcut-title">School Login</div>
                                        <div className="erp-shortcut-sub">Open React ERP</div>
                                    </div>
                                </button>
                            </div>
                            <div className="col">
                                <div className="erp-shortcut-tile">
                                    <div className="erp-icon-tile" style={{ width: '34px', height: '34px', background: '#fffbeb', color: '#d97706' }}>
                                        <Layers size={16} />
                                    </div>
                                    <div>
                                        <div className="erp-shortcut-title">Plans &amp; Tiers</div>
                                        <div className="erp-shortcut-sub">{plans.length} active plans</div>
                                    </div>
                                </div>
                            </div>
                            <div className="col">
                                <div className="erp-shortcut-tile">
                                    <div className="erp-icon-tile" style={{ width: '34px', height: '34px', background: '#f5f3ff', color: '#7c3aed' }}>
                                        <Database size={16} />
                                    </div>
                                    <div>
                                        <div className="erp-shortcut-title">Tenant DBs</div>
                                        <div className="erp-shortcut-sub">Isolated schemas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Registered Schools + Plans */}
                    <div className="row g-3">
                        <div className="col-lg-8">
                            <div className="erp-section-card p-0 overflow-hidden h-100 mb-0">
                                <div className="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '14px' }}>
                                            Registered Schools <span className="badge bg-light text-secondary border ms-1">{schools.length}</span>
                                        </h6>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>Live tenant databases fetched from /api/master/dashboard</div>
                                    </div>
                                    <button type="button" onClick={() => setShowModal(true)} className="btn btn-erp-cyan btn-sm">
                                        <Plus size={13} /> Add School
                                    </button>
                                </div>
                                <div className="table-responsive">
                                    <table className="table table-modern align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>SCHOOL</th>
                                                <th>DOMAIN &amp; DB</th>
                                                <th>PLAN</th>
                                                <th>STATS</th>
                                                <th>STATUS</th>
                                                <th className="text-end">PORTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {schools.length === 0 ? (
                                                <tr>
                                                    <td colSpan={6} className="text-center py-5 text-muted">
                                                        No schools registered yet. Click <strong>Register New School</strong> to create your first tenant!
                                                    </td>
                                                </tr>
                                            ) : (
                                                schools.map((school) => (
                                                    <tr key={school.id}>
                                                        <td>
                                                            <div className="fw-bold text-dark">{school.school_name}</div>
                                                            <div className="text-muted" style={{ fontSize: '11px' }}>
                                                                <span className="badge bg-light text-secondary border me-1">{school.school_code}</span>
                                                                {school.owner_name}
                                                                {school.partner && <span className="ms-1 text-info">&bull; Ref: {school.partner.referral_code}</span>}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div className="text-info fw-semibold" style={{ fontSize: '12px' }}>{school.subdomain}.schoolwala.com</div>
                                                            <code className="text-secondary" style={{ fontSize: '11px' }}>{school.database_name}</code>
                                                        </td>
                                                        <td>
                                                            <div>{school.plan?.name || 'No Plan'}</div>
                                                            {school.latest_subscription?.end_date && (
                                                                <div className="text-muted" style={{ fontSize: '10.5px' }}>
                                                                    Exp: <strong>{school.latest_subscription.end_date}</strong>
                                                                </div>
                                                            )}
                                                        </td>
                                                        <td style={{ fontSize: '11.5px' }}>
                                                            S: <strong>{school.statistics?.students || 0}</strong> | T: <strong>{school.statistics?.teachers || 0}</strong>
                                                        </td>
                                                        <td>
                                                            <span className="badge" style={{ background: '#dcfce7', color: '#15803d' }}>
                                                                {school.status}
                                                            </span>
                                                        </td>
                                                        <td className="text-end">
                                                            <div className="d-inline-flex gap-1">
                                                                <button
                                                                    type="button"
                                                                    onClick={() => handleRenewSchool(school.id)}
                                                                    className="btn btn-erp-cyan btn-sm"
                                                                    title="Renew +1 Month"
                                                                >
                                                                    Renew
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => navigate(`/school?school_code=${school.school_code}`)}
                                                                    className="btn btn-erp-outline btn-sm"
                                                                >
                                                                    Open
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                ))
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div className="col-lg-4 d-flex flex-column gap-3">
                            <div className="erp-section-card mb-0">
                                <div className="d-flex justify-content-between align-items-center mb-1">
                                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '13.5px' }}>Subscription Plans</h6>
                                    <button type="button" onClick={openNewPlanModal} className="btn btn-erp-cyan btn-sm">
                                        <Plus size={12} /> Add Plan
                                    </button>
                                </div>
                                <p className="text-muted mb-3" style={{ fontSize: '11px' }}>Dynamic plans shown on public website (/)</p>
                                {plans.map((p) => (
                                    <div key={p.id} className="d-flex justify-content-between align-items-center py-2 border-bottom" style={{ fontSize: '12px' }}>
                                        <div>
                                            <div className="fw-semibold text-dark">{p.name}</div>
                                            <div className="text-muted" style={{ fontSize: '10.5px' }}>
                                                {p.min_students || 1} - {p.max_students} students &bull; {p.max_branches} branches
                                            </div>
                                        </div>
                                        <div className="d-flex align-items-center gap-2">
                                            <span className="fw-bold text-info">₹{Number(p.price).toLocaleString('en-IN')}/mo</span>
                                            <button type="button" onClick={() => openEditPlanModal(p)} className="btn btn-erp-outline btn-sm py-0 px-2" title="Edit Plan">
                                                Edit
                                            </button>
                                            <button type="button" onClick={() => handleDeletePlan(p.id)} className="btn btn-erp-outline btn-sm py-0 px-2 text-danger" title="Delete Plan">
                                                &times;
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                        </>
                    )}
                </div>
            </div>

            {/* Add Partner Modal */}
            {showPartnerModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <h6 className="modal-title fw-bold mb-0">Create Channel Partner</h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setShowPartnerModal(false)} />
                            </div>
                            <form onSubmit={handleCreatePartner}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">PARTNER NAME</label>
                                            <input type="text" className="form-control" required value={partnerForm.name} onChange={(e) => setPartnerForm({ ...partnerForm, name: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">REFERRAL CODE</label>
                                            <input type="text" className="form-control" required value={partnerForm.referral_code} onChange={(e) => setPartnerForm({ ...partnerForm, referral_code: e.target.value.toUpperCase() })} placeholder="e.g. PARTNER20" />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">EMAIL</label>
                                            <input type="email" className="form-control" required value={partnerForm.email} onChange={(e) => setPartnerForm({ ...partnerForm, email: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MOBILE</label>
                                            <input type="text" className="form-control" value={partnerForm.mobile} onChange={(e) => setPartnerForm({ ...partnerForm, mobile: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">COMMISSION %</label>
                                            <input type="number" step="0.5" min="0" max="100" className="form-control" required value={partnerForm.commission_percent} onChange={(e) => setPartnerForm({ ...partnerForm, commission_percent: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">PASSWORD</label>
                                            <input type="password" className="form-control" required value={partnerForm.password} onChange={(e) => setPartnerForm({ ...partnerForm, password: e.target.value })} />
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setShowPartnerModal(false)}>Cancel</button>
                                    <button type="submit" disabled={submitting} className="btn btn-erp-cyan">{submitting ? 'Creating...' : 'Create Partner'}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Promotion Modal */}
            {showPromoModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <h6 className="modal-title fw-bold mb-0">Add School Promotion Slide</h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setShowPromoModal(false)} />
                            </div>
                            <form onSubmit={handleSavePromo}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        <div className="col-md-8">
                                            <label className="form-label text-muted small fw-bold">SCHOOL NAME</label>
                                            <input type="text" className="form-control" required value={promoForm.school_name} onChange={(e) => setPromoForm({ ...promoForm, school_name: e.target.value })} />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label text-muted small fw-bold">CODE</label>
                                            <input type="text" className="form-control" value={promoForm.school_code} onChange={(e) => setPromoForm({ ...promoForm, school_code: e.target.value })} />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">TAGLINE</label>
                                            <input type="text" className="form-control" value={promoForm.tagline} onChange={(e) => setPromoForm({ ...promoForm, tagline: e.target.value })} placeholder="e.g. 1,200+ Students • Patna" />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">UPLOAD BANNER IMAGE</label>
                                            <input type="file" accept="image/*" className="form-control" onChange={(e) => setPromoFile(e.target.files?.[0] || null)} />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">CAPTION</label>
                                            <textarea rows={2} className="form-control" value={promoForm.caption} onChange={(e) => setPromoForm({ ...promoForm, caption: e.target.value })} />
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setShowPromoModal(false)}>Cancel</button>
                                    <button type="submit" disabled={submitting} className="btn btn-erp-cyan">{submitting ? 'Saving...' : 'Add Slide'}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Blog Modal */}
            {showBlogModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <h6 className="modal-title fw-bold mb-0">{editingBlogId ? 'Edit Blog Article' : 'Publish Blog Article'}</h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setShowBlogModal(false)} />
                            </div>
                            <form onSubmit={handleSaveBlog}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        <div className="col-md-8">
                                            <label className="form-label text-muted small fw-bold">TITLE</label>
                                            <input type="text" className="form-control" required value={blogForm.title} onChange={(e) => setBlogForm({ ...blogForm, title: e.target.value })} />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label text-muted small fw-bold">CATEGORY</label>
                                            <input type="text" className="form-control" value={blogForm.category} onChange={(e) => setBlogForm({ ...blogForm, category: e.target.value })} />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label text-muted small fw-bold">READ TIME</label>
                                            <input type="text" className="form-control" value={blogForm.read_time} onChange={(e) => setBlogForm({ ...blogForm, read_time: e.target.value })} />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label text-muted small fw-bold">IMAGE URL</label>
                                            <input type="text" className="form-control" value={blogForm.image_url} onChange={(e) => setBlogForm({ ...blogForm, image_url: e.target.value })} />
                                        </div>
                                        <div className="col-md-4">
                                            <label className="form-label text-muted small fw-bold">STATUS</label>
                                            <select className="form-select" value={blogForm.status} onChange={(e) => setBlogForm({ ...blogForm, status: e.target.value })}>
                                                <option value="published">published</option>
                                                <option value="draft">draft</option>
                                            </select>
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">EXCERPT</label>
                                            <input type="text" className="form-control" value={blogForm.excerpt} onChange={(e) => setBlogForm({ ...blogForm, excerpt: e.target.value })} />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">CONTENT</label>
                                            <textarea rows={5} className="form-control" required value={blogForm.content} onChange={(e) => setBlogForm({ ...blogForm, content: e.target.value })} />
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setShowBlogModal(false)}>Cancel</button>
                                    <button type="submit" disabled={submitting} className="btn btn-erp-cyan">{submitting ? 'Saving...' : 'Save Article'}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Dynamic Plan Modal */}
            {showPlanModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <h6 className="modal-title fw-bold mb-0">{editingPlanId ? 'Edit Subscription Plan' : 'Create Subscription Plan'}</h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setShowPlanModal(false)} />
                            </div>
                            <form onSubmit={handleSavePlan}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        <div className="col-12">
                                            <label className="form-label text-muted small fw-bold">PLAN NAME</label>
                                            <input type="text" className="form-control" required value={planForm.name} onChange={(e) => setPlanForm({ ...planForm, name: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MONTHLY PRICE (₹)</label>
                                            <input type="number" className="form-control" required value={planForm.price} onChange={(e) => setPlanForm({ ...planForm, price: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">STATUS</label>
                                            <select className="form-select" value={planForm.status} onChange={(e) => setPlanForm({ ...planForm, status: e.target.value })}>
                                                <option value="active">active</option>
                                                <option value="inactive">inactive</option>
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MIN STUDENTS</label>
                                            <input type="number" className="form-control" required value={planForm.min_students} onChange={(e) => setPlanForm({ ...planForm, min_students: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MAX STUDENTS</label>
                                            <input type="number" className="form-control" required value={planForm.max_students} onChange={(e) => setPlanForm({ ...planForm, max_students: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MAX BRANCHES</label>
                                            <input type="number" className="form-control" required value={planForm.max_branches} onChange={(e) => setPlanForm({ ...planForm, max_branches: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MAX STAFF USERS</label>
                                            <input type="number" className="form-control" required value={planForm.max_users} onChange={(e) => setPlanForm({ ...planForm, max_users: e.target.value })} />
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setShowPlanModal(false)}>Cancel</button>
                                    <button type="submit" disabled={submitting} className="btn btn-erp-cyan">
                                        {submitting ? 'Saving...' : 'Save Plan'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}

            {/* Register School Modal */}
            {showModal && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.55)' }}>
                    <div className="modal-dialog modal-lg modal-dialog-centered">
                        <div className="modal-content border-0 shadow-lg">
                            <div className="modal-header p-4 text-white" style={{ background: '#0f2133' }}>
                                <h5 className="modal-title fw-bold">Register New School Tenant</h5>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setShowModal(false)} />
                            </div>
                            <form onSubmit={handleCreateSchool}>
                                <div className="modal-body p-4">
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">SCHOOL NAME</label>
                                            <input type="text" className="form-control" required value={form.school_name} onChange={(e) => setForm({ ...form, school_name: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">SCHOOL CODE</label>
                                            <input type="text" className="form-control" required value={form.school_code} onChange={(e) => setForm({ ...form, school_code: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">OWNER NAME</label>
                                            <input type="text" className="form-control" required value={form.owner_name} onChange={(e) => setForm({ ...form, owner_name: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">MOBILE NO</label>
                                            <input type="text" className="form-control" required value={form.mobile} onChange={(e) => setForm({ ...form, mobile: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">ADMIN EMAIL</label>
                                            <input type="email" className="form-control" required value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">PLAN</label>
                                            <select className="form-select" required value={form.plan_id} onChange={(e) => setForm({ ...form, plan_id: e.target.value })}>
                                                {plans.map((p) => (
                                                    <option key={p.id} value={p.id}>{p.name} - ₹{p.price}/mo</option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">SUBDOMAIN</label>
                                            <div className="input-group">
                                                <input type="text" className="form-control" required value={form.subdomain} onChange={(e) => setForm({ ...form, subdomain: e.target.value })} />
                                                <span className="input-group-text">.schoolwala.com</span>
                                            </div>
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label text-muted small fw-bold">THEME COLOR</label>
                                            <input type="color" className="form-control form-control-color" value={form.theme_color} onChange={(e) => setForm({ ...form, theme_color: e.target.value })} />
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer p-3 bg-light border-top-0">
                                    <button type="button" className="btn btn-erp-outline" onClick={() => setShowModal(false)}>Cancel</button>
                                    <button type="submit" disabled={submitting} className="btn btn-erp-cyan">
                                        {submitting ? 'Installing Tenant...' : 'Run Pipeline & Install'}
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


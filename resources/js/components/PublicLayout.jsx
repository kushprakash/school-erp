import React, { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import {
    GraduationCap,
    ArrowRight,
    RefreshCw,
    Menu,
    X,
    Building2,
    MapPin,
    Phone,
    Mail,
    MessageCircle,
} from 'lucide-react';
import { apiRequest } from '../services/api';

export const WIDE_CONTAINER = { maxWidth: '1480px', margin: '0 auto' };

export const ORANGE_BTN = {
    background: 'linear-gradient(135deg, #fb923c 0%, #f59e0b 100%)',
    color: '#ffffff',
    border: 'none',
    borderRadius: '10px',
    fontWeight: 600,
    fontSize: '14px',
    padding: '10px 20px',
    boxShadow: '0 6px 18px rgba(245, 158, 11, 0.28)',
};

export const SKY_OUTLINE_BTN = {
    background: '#ffffff',
    color: '#0284c7',
    border: '1px solid #bae6fd',
    borderRadius: '10px',
    fontWeight: 600,
    fontSize: '14px',
    padding: '10px 18px',
};

const NAV_LINKS = [
    { to: '/', label: 'Home' },
    { to: '/about', label: 'About' },
    { to: '/services', label: 'Services' },
    { to: '/pricing', label: 'Pricing' },
    { to: '/apps', label: 'Apps' },
    { to: '/gallery', label: 'Gallery' },
    { to: '/blog', label: 'Blog' },
    { to: '/contact', label: 'Contact' },
];

let cachedSiteData = typeof window !== 'undefined' && window.__INITIAL_SITE__ ? window.__INITIAL_SITE__ : null;

export default function PublicLayout({ children, siteData: externalSiteData }) {
    const location = useLocation();
    const [siteData, setSiteData] = useState(
        () => externalSiteData || cachedSiteData || { settings: {}, plans: [], blogs: [], promotions: [] }
    );
    const [mobileOpen, setMobileOpen] = useState(false);

    useEffect(() => {
        if (externalSiteData) {
            cachedSiteData = externalSiteData;
            setSiteData(externalSiteData);
            return;
        }
        if (cachedSiteData) {
            setSiteData(cachedSiteData);
            return;
        }
        apiRequest('/api/public/site')
            .then((res) => {
                cachedSiteData = res;
                setSiteData(res);
            })
            .catch(() => {});
    }, [externalSiteData]);

    useEffect(() => {
        setMobileOpen(false);
        window.scrollTo(0, 0);
    }, [location.pathname]);

    const settings = siteData?.settings || {};
    const siteName = settings.site_name || 'SchoolWala ERP';

    useEffect(() => {
        if (settings.meta_title) document.title = settings.meta_title;
        const descMeta = document.querySelector('meta[name="description"]');
        if (descMeta && settings.meta_description) descMeta.setAttribute('content', settings.meta_description);
        const kwMeta = document.querySelector('meta[name="keywords"]');
        if (kwMeta && settings.meta_keywords) kwMeta.setAttribute('content', settings.meta_keywords);
        if (settings.favicon_url) {
            let link = document.querySelector("link[rel~='icon']");
            if (!link) {
                link = document.createElement('link');
                link.rel = 'icon';
                document.head.appendChild(link);
            }
            link.href = settings.favicon_url;
        }
    }, [settings]);

    return (
        <div className="min-vh-100 d-flex flex-column" style={{ background: '#f4f7fa', fontFamily: "'Plus Jakarta Sans', system-ui, sans-serif", color: '#1e293b' }}>
            {/* Exact shoppy.live Responsive Header */}
            <header className="sticky-top" style={{ background: 'rgba(255, 255, 255, 0.96)', backdropFilter: 'blur(10px)', borderBottom: '1px solid rgba(226, 232, 240, 0.75)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5 d-flex align-items-center justify-content-between gap-2" style={{ ...WIDE_CONTAINER, height: '72px' }}>
                    <Link to="/" className="d-flex align-items-center gap-2 text-decoration-none">
                        {settings.logo_url ? (
                            <img src={settings.logo_url} alt={siteName} style={{ height: '40px', maxWidth: '185px', objectFit: 'contain' }} />
                        ) : (
                            <div className="d-flex align-items-center gap-2">
                                <div className="sidebar-brand-icon" style={{ width: '38px', height: '38px' }}>
                                    <GraduationCap size={20} />
                                </div>
                                <div style={{ lineHeight: 1.1 }}>
                                    <div className="fw-bold" style={{ fontFamily: "'Outfit', sans-serif", fontSize: '19px', color: '#1e293b' }}>
                                        {siteName.split(' ')[0]} <span style={{ color: '#0ea5e9' }}>{siteName.split(' ').slice(1).join(' ') || 'ERP'}</span>
                                    </div>
                                    <div className="text-muted d-none d-sm-block" style={{ fontSize: '10px', fontWeight: 600 }}>
                                        {settings.tagline || 'Cloud School ERP Platform'}
                                    </div>
                                </div>
                            </div>
                        )}
                    </Link>

                    {/* Desktop Navigation */}
                    <nav className="d-none d-lg-flex align-items-center gap-4" style={{ fontSize: '14.5px', fontWeight: 500 }}>
                        {NAV_LINKS.map((item) => {
                            const active = item.to === '/'
                                ? location.pathname === '/'
                                : location.pathname.startsWith(item.to);
                            return (
                                <Link
                                    key={item.to}
                                    to={item.to}
                                    className="text-decoration-none py-2"
                                    style={{
                                        color: active ? '#0ea5e9' : '#475569',
                                        fontWeight: active ? 600 : 500,
                                        borderBottom: active ? '2px solid #0ea5e9' : '2px solid transparent',
                                    }}
                                >
                                    {item.label}
                                </Link>
                            );
                        })}
                    </nav>

                    {/* Right Action Buttons (Get Started hidden on mobile!) */}
                    <div className="d-flex align-items-center gap-2">
                        <Link to="/master" className="btn btn-sm d-none d-xl-inline-flex align-items-center gap-1 text-secondary text-decoration-none fw-semibold" style={{ fontSize: '12.5px' }}>
                            <RefreshCw size={12} className="text-info" /> Renew Plan
                        </Link>
                        <Link to="/school" className="btn text-decoration-none" style={{ ...SKY_OUTLINE_BTN, padding: '7px 14px', fontSize: '13px', borderRadius: '8px' }}>
                            School Login
                        </Link>
                        {/* Hidden on mobile (< lg), visible on desktop */}
                        <Link to="/master" className="btn text-decoration-none d-none d-lg-inline-flex align-items-center gap-1" style={{ ...ORANGE_BTN, padding: '8px 16px', fontSize: '13.5px', borderRadius: '8px' }}>
                            <span>Get Started</span> <ArrowRight size={14} />
                        </Link>
                        {/* Mobile Hamburger Toggle */}
                        <button
                            type="button"
                            className="btn btn-erp-outline d-lg-none p-2"
                            onClick={() => setMobileOpen((o) => !o)}
                            aria-label="Toggle navigation"
                        >
                            {mobileOpen ? <X size={18} /> : <Menu size={18} />}
                        </button>
                    </div>
                </div>

                {/* Mobile Dropdown Drawer */}
                {mobileOpen && (
                    <div className="d-lg-none bg-white border-top px-3 py-3 shadow-sm">
                        <div className="d-flex flex-column gap-2">
                            {NAV_LINKS.map((item) => {
                                const active = item.to === '/' ? location.pathname === '/' : location.pathname.startsWith(item.to);
                                return (
                                    <Link
                                        key={item.to}
                                        to={item.to}
                                        className="text-decoration-none px-3 py-2 rounded-3"
                                        style={{
                                            background: active ? '#f0f9ff' : 'transparent',
                                            color: active ? '#0284c7' : '#334155',
                                            fontWeight: active ? 700 : 500,
                                            fontSize: '14px',
                                        }}
                                    >
                                        {item.label}
                                    </Link>
                                );
                            })}
                            <div className="pt-2 mt-1 border-top d-flex gap-2">
                                <Link to="/master" className="btn w-100 justify-content-center text-decoration-none" style={ORANGE_BTN}>
                                    Super Admin / Get Started
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </header>

            <main className="flex-grow-1">
                {typeof children === 'function' ? children(siteData) : children}
            </main>

            {/* Dark Slate Footer */}
            <footer className="mt-auto text-light pt-5 pb-4" style={{ background: 'linear-gradient(#1e293b 0%, #0f172a 100%)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                    <div className="row g-4 pb-4 border-bottom" style={{ borderColor: 'rgba(255,255,255,0.1)' }}>
                        <div className="col-lg-4">
                            <div className="d-flex align-items-center gap-2 mb-3">
                                {(settings.footer_logo_url || settings.logo_url) ? (
                                    <img src={settings.footer_logo_url || settings.logo_url} alt={siteName} style={{ height: '38px', maxWidth: '170px', objectFit: 'contain' }} />
                                ) : (
                                    <>
                                        <div className="sidebar-brand-icon" style={{ width: '36px', height: '36px' }}>
                                            <GraduationCap size={18} />
                                        </div>
                                        <span className="fw-bold text-white fs-5" style={{ fontFamily: "'Outfit', sans-serif" }}>{siteName}</span>
                                    </>
                                )}
                            </div>
                            <p style={{ color: '#cbd5e1', fontSize: '13px', lineHeight: 1.7 }}>
                                {settings.footer_description || 'Complete Cloud School ERP platform with isolated databases and white-label portals.'}
                            </p>
                            <div className="d-flex gap-2 mt-3">
                                <a href={`mailto:${settings.contact_email || ''}`} className="btn btn-sm btn-outline-light rounded-circle p-2"><Mail size={14} /></a>
                                <a href={`tel:${settings.contact_phone || ''}`} className="btn btn-sm btn-outline-light rounded-circle p-2"><Phone size={14} /></a>
                                <a href={`https://wa.me/${settings.whatsapp_number || ''}`} target="_blank" rel="noreferrer" className="btn btn-sm btn-outline-light rounded-circle p-2"><MessageCircle size={14} /></a>
                            </div>
                        </div>

                        <div className="col-6 col-lg-2">
                            <h6 className="fw-bold text-white mb-3" style={{ fontSize: '14px' }}>Quick Links</h6>
                            <ul className="list-unstyled d-flex flex-column gap-2" style={{ fontSize: '13px' }}>
                                {NAV_LINKS.map((l) => (
                                    <li key={l.to}><Link to={l.to} className="text-decoration-none" style={{ color: '#cbd5e1' }}>{l.label}</Link></li>
                                ))}
                            </ul>
                        </div>

                        <div className="col-6 col-lg-3">
                            <h6 className="fw-bold text-white mb-3" style={{ fontSize: '14px' }}>ERP Solutions</h6>
                            <ul className="list-unstyled d-flex flex-column gap-2" style={{ fontSize: '13px', color: '#cbd5e1' }}>
                                <li>High-Speed Fee Counter</li>
                                <li>School Bus GPS Live Tracker</li>
                                <li>Biometric &amp; RFID Attendance</li>
                                <li>CBSE / ICSE Report Cards</li>
                                <li><Link to="/school" className="text-decoration-none text-info">School Admin Login</Link></li>
                            </ul>
                        </div>

                        <div className="col-lg-3">
                            <h6 className="fw-bold text-white mb-3" style={{ fontSize: '14px' }}>Contact Information</h6>
                            <div className="d-flex flex-column gap-2" style={{ fontSize: '13px', color: '#cbd5e1' }}>
                                <div className="d-flex gap-2"><Building2 size={15} className="text-info flex-shrink-0 mt-1" /> <span>{settings.company_name}</span></div>
                                <div className="d-flex gap-2"><MapPin size={15} className="text-info flex-shrink-0 mt-1" /> <span>{settings.contact_address}</span></div>
                                <div className="d-flex gap-2"><Phone size={15} className="text-info flex-shrink-0 mt-1" /> <span>{settings.contact_phone}</span></div>
                                <div className="d-flex gap-2"><Mail size={15} className="text-info flex-shrink-0 mt-1" /> <span>{settings.contact_email}</span></div>
                                {settings.cin_number && <div className="small text-secondary">CIN: {settings.cin_number}</div>}
                                {settings.gstin_number && <div className="small text-secondary">GSTIN: {settings.gstin_number}</div>}
                            </div>
                        </div>
                    </div>

                    <div className="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style={{ fontSize: '12px', color: '#94a3b8' }}>
                        <div>{settings.copyright_text || '© 2026 SchoolWala ERP. All rights reserved.'}</div>
                        <div>Privacy Policy &bull; Terms of Service &bull; Refund Policy</div>
                    </div>
                </div>
            </footer>

            {settings.whatsapp_number && (
                <a
                    href={`https://wa.me/${settings.whatsapp_number}`}
                    target="_blank"
                    rel="noreferrer"
                    className="btn btn-erp-emerald position-fixed shadow-lg text-decoration-none"
                    style={{ bottom: '20px', right: '20px', zIndex: 1050, borderRadius: '9999px', padding: '10px 18px' }}
                >
                    <MessageCircle size={16} /> <span className="d-none d-sm-inline">Chat on WhatsApp</span>
                </a>
            )}
        </div>
    );
}


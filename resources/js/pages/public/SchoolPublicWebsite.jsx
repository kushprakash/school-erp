import React, { useEffect, useState } from 'react';
import { Link, useLocation, useNavigate, useParams } from 'react-router-dom';
import { Building2 } from 'lucide-react';
import { apiRequest } from '../../services/api';
import ThemeOnePreschool from './themes/ThemeOnePreschool';
import ThemeTwoInternational from './themes/ThemeTwoInternational';
import StudentParentPortalSection from '../../components/public/StudentParentPortalSection';

function EnquiryBox({ schoolCode, classes, accentColor, buttonText = 'Submit Enquiry' }) {
    const [form, setForm] = useState({ name: '', phone: '', email: '', class_id: '', address: '' });
    const [submitting, setSubmitting] = useState(false);
    const [status, setStatus] = useState(null);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        setStatus(null);
        try {
            const res = await apiRequest(`/api/school/public-site/${schoolCode}/enquiry`, {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setStatus({ type: 'success', text: res.message });
            setForm({ name: '', phone: '', email: '', class_id: '', address: '' });
        } catch (err) {
            setStatus({ type: 'danger', text: err.message });
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <form onSubmit={handleSubmit} className="bg-white p-4 rounded-4 shadow-sm border text-dark">
            <h5 className="fw-bold mb-1">Admission Enquiry</h5>
            <p className="text-muted small mb-3">Fill in your details and our admissions team will contact you.</p>
            {status && <div className={`alert alert-${status.type} py-2 small`}>{status.text}</div>}
            <div className="row g-2">
                <div className="col-md-6">
                    <input
                        type="text"
                        className="form-control form-control-sm"
                        placeholder="Student / Parent Name *"
                        value={form.name}
                        onChange={(e) => setForm({ ...form, name: e.target.value })}
                        required
                    />
                </div>
                <div className="col-md-6">
                    <input
                        type="text"
                        className="form-control form-control-sm"
                        placeholder="Mobile Number *"
                        value={form.phone}
                        onChange={(e) => setForm({ ...form, phone: e.target.value })}
                        required
                    />
                </div>
                <div className="col-md-6">
                    <input
                        type="email"
                        className="form-control form-control-sm"
                        placeholder="Email Address"
                        value={form.email}
                        onChange={(e) => setForm({ ...form, email: e.target.value })}
                    />
                </div>
                <div className="col-md-6">
                    <select
                        className="form-select form-select-sm"
                        value={form.class_id}
                        onChange={(e) => setForm({ ...form, class_id: e.target.value })}
                    >
                        <option value="">-- Applying For Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                </div>
                <div className="col-12">
                    <input
                        type="text"
                        className="form-control form-control-sm"
                        placeholder="Residential Address"
                        value={form.address}
                        onChange={(e) => setForm({ ...form, address: e.target.value })}
                    />
                </div>
                <div className="col-12 mt-2">
                    <button
                        type="submit"
                        disabled={submitting}
                        className="btn w-100 text-white fw-semibold btn-sm py-2"
                        style={{ backgroundColor: accentColor }}
                    >
                        {submitting ? 'Submitting...' : buttonText}
                    </button>
                </div>
            </div>
        </form>
    );
}

const EXTRA_THEMES = {
    theme3: { primary: '#4f46e5', secondary: '#0d9488', bg: '#f5f3ff' },
    theme4: { primary: '#047857', secondary: '#d97706', bg: '#ecfdf5' },
    theme5: { primary: '#0f172a', secondary: '#0ea5e9', bg: '#f0f9ff' },
};

function ExtraThemeLayout({ themeKey, school, cms, notices, homeworks = [], news = [], classes }) {
    const palette = EXTRA_THEMES[themeKey] || EXTRA_THEMES.theme3;
    return (
        <div style={{ fontFamily: "'Inter', sans-serif", backgroundColor: '#fff' }}>
            <nav className="navbar navbar-expand-lg text-white py-3 sticky-top" style={{ backgroundColor: palette.primary }}>
                <div className="container">
                    <span className="navbar-brand fw-bold text-white d-flex align-items-center gap-2">
                        {school.logo && <img src={school.logo} alt={school.school_name} style={{ height: 40, background: '#fff', padding: 2, borderRadius: 6 }} />}
                        {school.school_name}
                    </span>
                    <div className="d-flex align-items-center gap-3 small">
                        <a href="#student-parent-corner" className="text-white text-decoration-none fw-semibold">Homework &amp; Notices</a>
                        <span>Session: {school.session_name}</span>
                        <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="btn btn-sm btn-light fw-semibold">ERP Login</Link>
                    </div>
                </div>
            </nav>
            <section className="py-5" style={{ backgroundColor: palette.bg }}>
                <div className="container">
                    <div className="row align-items-center g-4">
                        <div className="col-lg-7">
                            <span className="badge text-white mb-2" style={{ backgroundColor: palette.secondary }}>Admissions Open {school.session_name}</span>
                            <h1 className="display-5 fw-bold text-dark mb-3">{cms.hero_title || school.school_name}</h1>
                            <p className="lead text-secondary">{cms.hero_subtitle || 'Empowering students with knowledge, discipline, and innovation.'}</p>
                        </div>
                        <div className="col-lg-5">
                            <EnquiryBox schoolCode={school.school_code} classes={classes} accentColor={palette.primary} />
                        </div>
                    </div>
                </div>
            </section>
            <section className="py-5">
                <div className="container">
                    <h3 className="fw-bold mb-3" style={{ color: palette.primary }}>About Our School</h3>
                    <p className="text-secondary">{cms.about_description || `${school.school_name} is committed to academic excellence and all-round student development.`}</p>
                </div>
            </section>
            <StudentParentPortalSection
                accentColor={palette.primary}
                homeworks={homeworks}
                notices={notices}
                news={news}
                classes={classes}
            />
            <footer className="py-4 text-white text-center small" style={{ backgroundColor: palette.primary }}>
                &copy; {new Date().getFullYear()} {school.school_name} • {school.address} • {school.phone}
            </footer>
        </div>
    );
}

function upsertMeta(selector, attrs) {
    let el = document.head.querySelector(selector);
    if (!el) {
        el = document.createElement(attrs.rel ? 'link' : 'meta');
        document.head.appendChild(el);
    }
    Object.entries(attrs).forEach(([k, v]) => {
        if (v !== undefined && v !== null) el.setAttribute(k, String(v));
    });
}

export default function SchoolPublicWebsite({ schoolCode: propCode, initialPage = 'home' }) {
    const { section, sub } = useParams();
    const location = useLocation();
    const navigate = useNavigate();
    const schoolCode = propCode || section || window.__SCHOOL_CODE__ || '';
    const page = (initialPage && initialPage !== 'home') ? initialPage : (sub || 'home');
    const [site, setSite] = useState(null);
    const [error, setError] = useState(null);
    const [loading, setLoading] = useState(true);

    const isSchoolPrefix = location.pathname.toLowerCase().startsWith(`/school/${String(schoolCode || '').toLowerCase()}`);
    const basePath = isSchoolPrefix ? `/school/${schoolCode}` : '';

    const handleNavigatePage = (nextPage) => {
        const target = !nextPage || nextPage === 'home' ? (basePath || '/') : `${basePath}/${nextPage}`;
        navigate(target);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    useEffect(() => {
        if (!schoolCode) return;
        setLoading(true);
        apiRequest(`/api/school/public-site/${schoolCode}`)
            .then((res) => {
                setSite(res);
            })
            .catch((err) => setError(err.message || 'School website not found.'))
            .finally(() => setLoading(false));
    }, [schoolCode]);

    useEffect(() => {
        if (!site?.school) return;
        const { school, cms = {} } = site;
        const schoolName = school.school_name || 'School';
        const addr = school.address ? ` in ${school.address}` : '';
        const session = school.session_name ? ` | Admissions Open ${school.session_name}` : '';
        const pageMeta = {
            home: {
                title: `${schoolName}${addr}${session}`,
                desc: cms.hero_subtitle || cms.about_description || `${schoolName}${addr} — Nurturing curiosity, creativity, and academic excellence.`,
            },
            about: {
                title: `About Us — ${schoolName}${addr}`,
                desc: cms.about_description || `Learn about ${schoolName}${addr}, our educational legacy, vision, and leadership.`,
            },
            curriculum: {
                title: `Curriculum & Learning Levels — ${schoolName}`,
                desc: `Explore the holistic, activity-based curriculum and learning levels offered at ${schoolName}${addr}.`,
            },
            news: {
                title: `Latest News & Notices — ${schoolName}`,
                desc: `Stay updated with latest news, announcements, and events from ${schoolName}${addr}.`,
            },
            admissions: {
                title: `Admission Enquiry — ${schoolName}`,
                desc: `Submit your Admission Enquiry online for ${schoolName}${addr}.`,
            },
            contact: {
                title: `Contact & Admission Enquiry — ${schoolName}`,
                desc: `Contact ${schoolName}${addr}. Call ${school.phone || ''} or submit an online admission enquiry for ${school.session_name || 'upcoming session'}.`,
            },
        };
        const current = pageMeta[page] || {
            title: `${page.replace(/-/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase())} — ${schoolName}`,
            desc: pageMeta.home.desc,
        };

        document.title = current.title;
        upsertMeta('meta[name="description"]', { name: 'description', content: current.desc.slice(0, 160) });
        upsertMeta('meta[name="keywords"]', {
            name: 'keywords',
            content: `${schoolName}, ${school.address || ''}, admissions ${school.session_name || ''}, preschool, school, curriculum`.replace(/,\s*,/g, ','),
        });
        upsertMeta('meta[property="og:title"]', { property: 'og:title', content: current.title });
        upsertMeta('meta[property="og:description"]', { property: 'og:description', content: current.desc.slice(0, 160) });
        upsertMeta('meta[property="og:type"]', { property: 'og:type', content: 'website' });
        upsertMeta('meta[property="og:url"]', { property: 'og:url', content: window.location.href });
        if (school.logo) {
            upsertMeta('meta[property="og:image"]', { property: 'og:image', content: school.logo });
        }
        const iconUrl = school.favicon || school.logo;
        if (iconUrl) {
            upsertMeta('link[rel="icon"]', { rel: 'icon', href: iconUrl });
            upsertMeta('link[rel="shortcut icon"]', { rel: 'shortcut icon', href: iconUrl });
        }
        upsertMeta('link[rel="canonical"]', { rel: 'canonical', href: window.location.href });
    }, [site, page, location.pathname]);

    if (loading) {
        return <div className="min-vh-100 d-flex align-items-center justify-content-center text-muted">Loading School Website...</div>;
    }

    if (error || !site?.school) {
        return (
            <div className="min-vh-100 d-flex flex-column align-items-center justify-content-center p-4 text-center">
                <Building2 size={42} className="text-muted mb-2" />
                <h4 className="fw-bold">School Website Not Found</h4>
                <p className="text-muted small">{error || `No school found for code "${schoolCode}".`}</p>
                <Link to="/school" className="btn btn-primary btn-sm">Go to School Portal Login</Link>
            </div>
        );
    }

    const { school, theme, cms, notices, homeworks, news, classes } = site;

    if (theme === 'theme2') {
        return <ThemeTwoInternational school={school} cms={cms || {}} notices={notices || []} homeworks={homeworks || []} news={news || []} classes={classes || []} EnquiryBox={EnquiryBox} initialPage={page} onNavigatePage={handleNavigatePage} />;
    }
    if (theme === 'theme3' || theme === 'theme4' || theme === 'theme5') {
        return <ExtraThemeLayout themeKey={theme} school={school} cms={cms || {}} notices={notices || []} homeworks={homeworks || []} news={news || []} classes={classes || []} />;
    }
    return <ThemeOnePreschool school={school} cms={cms || {}} notices={notices || []} homeworks={homeworks || []} news={news || []} classes={classes || []} EnquiryBox={EnquiryBox} initialPage={page} onNavigatePage={handleNavigatePage} />;
}

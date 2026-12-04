import React, { useEffect, useState } from 'react';
import {
    Building2,
    CreditCard,
    ExternalLink,
    Globe,
    Layout,
    Mail,
    MessageSquare,
    Palette,
    Plus,
    Printer,
    Save,
    Search,
    Send,
    ShieldCheck,
    Trash2,
} from 'lucide-react';
import { apiRequest } from '../../../services/api';
import CustomDomainSettings from '../../../components/settings/CustomDomainSettings';

const DEFAULT_HERO_BIRD = '/images/themes/hero-bird.png';

const DEFAULT_CURRICULUM_FEATURES = [
    { title: 'Integrated and Thematic', desc: 'Our curriculum blends various subjects into engaging themes, making learning holistic and enjoyable.', image: DEFAULT_HERO_BIRD },
    { title: 'Focuses on learning through play', desc: 'We believe children learn best through play, promoting thinking, social skills, and creativity.', image: DEFAULT_HERO_BIRD },
    { title: 'Multiple Intelligence', desc: 'Every child is unique. Our approach nurtures linguistic, musical, kinesthetic, and logical intelligence.', image: DEFAULT_HERO_BIRD },
    { title: 'Experiential learning', desc: 'Hands-on experiences like field visits, experiments, and role-play foster real-world understanding.', image: DEFAULT_HERO_BIRD },
];

const DEFAULT_WHY_CHOOSE = [
    { title: 'Child Centered Approach', image: '' },
    { title: 'Globally Designed Child-Friendly Curriculum', image: '' },
    { title: 'Environment Tailored for Children', image: '' },
    { title: 'Health and Safety Standards', image: '' },
    { title: 'Certified and Experienced Care Providers', image: '' },
    { title: 'Secure and Dynamic Learning Settings', image: '' },
];

const WEBSITE_THEMES = [
    { id: 'theme1', name: 'Theme 1: Vibrant Orange', desc: 'Preschool & K-12', color: '#F05C2B' },
    { id: 'theme2', name: 'Theme 2: Royal Maroon', desc: 'International Editorial', color: '#7b1f24' },
    { id: 'theme3', name: 'Theme 3: Indigo & Teal', desc: 'Modern Academy', color: '#4f46e5' },
    { id: 'theme4', name: 'Theme 4: Emerald Heritage', desc: 'Classic Green Campus', color: '#047857' },
    { id: 'theme5', name: 'Theme 5: Navy & Sky', desc: 'Tech & STEM School', color: '#0f172a' },
];

const SETTINGS_TABS = [
    { id: 'branding', label: 'Branding & Identity', icon: Palette },
    { id: 'website', label: 'Website & CMS', icon: Layout },
    { id: 'domain', label: 'Custom Domain', icon: Globe },
    { id: 'legal', label: 'Legal & Receipts', icon: ShieldCheck },
    { id: 'footer', label: 'Footer & Contact', icon: Building2 },
    { id: 'seo', label: 'SEO & Meta', icon: Search },
    { id: 'sms', label: 'SMS / WhatsApp', icon: MessageSquare },
    { id: 'smtp', label: 'SMTP Email', icon: Mail },
    { id: 'hardware', label: 'Hardware & Printers', icon: Printer },
    { id: 'subscription', label: 'Subscription & Billing', icon: CreditCard },
];

export default function SettingsPage() {
    const [activeTab, setActiveTab] = useState('branding');
    const [schoolInfo, setSchoolInfo] = useState(null);
    const [schoolCode, setSchoolCode] = useState('');
    const [subscriptionData, setSubscriptionData] = useState(null);

    const [settings, setSettings] = useState({
        school_name: '',
        owner_name: '',
        affiliated_school_code: '',
        school_tagline: '',
        theme_color: '#0ea5e9',
        secondary_color: '#0b4a8b',
        contact_email: '',
        contact_phone: '',
        address: '',
        website_url: '',
        app_playstore_url: '',
        contact_map_iframe: '',
        footer_about_us: '',
        footer_copyright: '',
        legal_trust_name: '',
        udise_code: '',
        gst_number: '',
        pan_number: '',
        receipt_prefix: 'RCPT-',
        currency_symbol: '₹',
        receipt_footer_note: 'Thank you for your payment. This is a computer-generated receipt.',
        meta_title: '',
        meta_keyword: '',
        meta_description: '',
        sms_is_enabled: '0',
        sms_provider: 'fast2sms',
        sms_sender_id: 'SCHWLA',
        sms_dlt_entity_id: '',
        sms_dlt_template_id: '',
        sms_api_key: '',
        sms_notify_fee: '1',
        sms_notify_attendance: '1',
        sms_notify_enquiry: '1',
        smtp_is_enabled: '0',
        smtp_host: 'smtp.gmail.com',
        smtp_port: '587',
        smtp_encryption: 'tls',
        smtp_username: '',
        smtp_password: '',
        smtp_from_address: '',
        smtp_from_name: '',
        hw_receipt_size: 'A4',
        hw_thermal_printer: '80mm',
        hw_idcard_orientation: 'portrait',
        hw_biometric_ip: '',
        hw_rfid_mode: 'auto',
    });

    const [leftLogoUrl, setLeftLogoUrl] = useState('');
    const [rightLogoUrl, setRightLogoUrl] = useState('');
    const [footerLogoUrl, setFooterLogoUrl] = useState('');
    const [faviconUrl, setFaviconUrl] = useState('');
    const [leftLogoFile, setLeftLogoFile] = useState(null);
    const [rightLogoFile, setRightLogoFile] = useState(null);
    const [footerLogoFile, setFooterLogoFile] = useState(null);
    const [faviconFile, setFaviconFile] = useState(null);

    const [websiteTheme, setWebsiteTheme] = useState('theme1');
    const [cms, setCms] = useState({
        hero_title: '',
        hero_subtitle: '',
        hero_image: DEFAULT_HERO_BIRD,
        about_title: '',
        about_description: '',
        about_image: '',
        about_video_url: 'https://www.youtube.com/watch?v=9NLV-mFBSyU&t=1s',
        timings: '10:00 a.m to 5:00 p.m',
        school_timings: '10:00 a.m to 01:00 p.m',
        curriculum_features: DEFAULT_CURRICULUM_FEATURES,
        why_choose_items: DEFAULT_WHY_CHOOSE,
        programs_text: 'Learning Year 1 | 2-3 years | Joyful sensory play and early socialization.\nLearning Year 2 | 3-4 years | Foundational literacy and numeracy skills.',
        leader_1_name: '',
        leader_1_role: '',
        leader_1_image: '',
        leader_1_msg: '',
        leader_2_name: '',
        leader_2_role: '',
        leader_2_image: '',
        leader_2_msg: '',
        testimonial_1_name: '',
        testimonial_1_text: '',
        news_items: [
            { category: 'Education', title: 'Admissions Open for New Session', desc: 'Online enquiries and campus tours are now open for all classes.' },
            { category: 'Events', title: 'Annual Science & Innovation Fair', desc: 'Students showcase creative STEM projects, robotics, and art exhibits.' },
        ],
    });

    const [testSmsPhone, setTestSmsPhone] = useState('');
    const [testSmtpEmail, setTestSmtpEmail] = useState('');
    const [testingSms, setTestingSms] = useState(false);
    const [testingSmtp, setTestingSmtp] = useState(false);

    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [savingCms, setSavingCms] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        Promise.all([
            apiRequest('/api/school/settings'),
            apiRequest('/api/school/website-cms').catch(() => null),
        ])
            .then(([res, cmsRes]) => {
                if (res.school) {
                    setSchoolInfo(res.school);
                    setSchoolCode(res.school.school_code || '');
                }
                if (res.settings) {
                    const { school_logo, right_logo, footer_logo, favicon, website_theme, website_cms, ...rest } = res.settings;
                    setSettings((prev) => ({
                        ...prev,
                        school_name: res.school?.school_name || prev.school_name,
                        owner_name: res.school?.owner_name || prev.owner_name,
                        contact_email: res.school?.email || prev.contact_email,
                        contact_phone: res.school?.mobile || prev.contact_phone,
                        theme_color: res.school?.theme_color || prev.theme_color,
                        ...rest,
                    }));
                    setLeftLogoUrl(school_logo || res.school?.logo || '');
                    setRightLogoUrl(right_logo || '');
                    setFooterLogoUrl(footer_logo || '');
                    setFaviconUrl(favicon || '');
                } else if (res.school) {
                    setSettings((prev) => ({
                        ...prev,
                        school_name: res.school.school_name || '',
                        owner_name: res.school.owner_name || '',
                        contact_email: res.school.email || '',
                        contact_phone: res.school.mobile || '',
                        theme_color: res.school.theme_color || '#0ea5e9',
                    }));
                    if (res.school.logo) setLeftLogoUrl(res.school.logo);
                }
                if (cmsRes) {
                    if (cmsRes.theme) setWebsiteTheme(cmsRes.theme);
                    if (cmsRes.cms) setCms((prev) => ({ ...prev, ...cmsRes.cms }));
                }
            })
            .catch((err) => setFeedback({ type: 'danger', text: err.message }))
            .finally(() => setLoading(false));
    }, []);

    useEffect(() => {
        if (activeTab === 'subscription' && !subscriptionData) {
            apiRequest('/api/school/subscription')
                .then((res) => setSubscriptionData(res))
                .catch(() => {});
        }
    }, [activeTab, subscriptionData]);

    const notify = (type, text) => {
        setFeedback({ type: type === 'error' ? 'danger' : 'success', text });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const fd = new FormData();
            fd.append('school_code', schoolCode);
            fd.append('settings', JSON.stringify(settings));
            if (leftLogoFile) fd.append('left_logo', leftLogoFile);
            if (rightLogoFile) fd.append('right_logo', rightLogoFile);
            if (footerLogoFile) fd.append('footer_logo', footerLogoFile);
            if (faviconFile) fd.append('favicon', faviconFile);

            const res = await apiRequest('/api/school/settings', {
                method: 'POST',
                body: fd,
            });
            if (res?.school) setSchoolInfo(res.school);
            if (res?.settings) {
                setLeftLogoUrl(res.settings.school_logo || res.school?.logo || leftLogoUrl);
                setRightLogoUrl(res.settings.right_logo || rightLogoUrl);
                setFooterLogoUrl(res.settings.footer_logo || footerLogoUrl);
                const nextFav = res.settings.favicon || faviconUrl;
                setFaviconUrl(nextFav);
                if (nextFav) {
                    let link = document.head.querySelector("link[rel='icon']");
                    if (!link) {
                        link = document.createElement('link');
                        link.rel = 'icon';
                        document.head.appendChild(link);
                    }
                    link.href = nextFav;
                }
            }
            setLeftLogoFile(null);
            setRightLogoFile(null);
            setFooterLogoFile(null);
            setFaviconFile(null);
            setFeedback({ type: 'success', text: res?.message || 'School settings saved successfully!' });
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    const handleSaveWebsiteCms = async (e) => {
        e.preventDefault();
        setSavingCms(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/website-cms', {
                method: 'POST',
                body: JSON.stringify({ theme: websiteTheme, cms }),
            });
            setFeedback({ type: 'success', text: res?.message || 'Website theme & CMS updated successfully.' });
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSavingCms(false);
        }
    };

    const handleTestSms = async () => {
        if (!testSmsPhone.trim()) {
            notify('error', 'Enter a 10-digit mobile number for Test SMS.');
            return;
        }
        setTestingSms(true);
        try {
            const res = await apiRequest('/api/school/settings/test-sms', {
                method: 'POST',
                body: JSON.stringify({
                    phone: testSmsPhone,
                    provider: settings.sms_provider,
                    sender_id: settings.sms_sender_id,
                    dlt_template_id: settings.sms_dlt_template_id,
                }),
            });
            notify('success', res.message || 'Test SMS dispatched!');
        } catch (err) {
            notify('error', err.message);
        } finally {
            setTestingSms(false);
        }
    };

    const handleTestSmtp = async () => {
        if (!testSmtpEmail.trim()) {
            notify('error', 'Enter a recipient email address for Test SMTP.');
            return;
        }
        setTestingSmtp(true);
        try {
            const res = await apiRequest('/api/school/settings/test-smtp', {
                method: 'POST',
                body: JSON.stringify({
                    test_email: testSmtpEmail,
                    host: settings.smtp_host,
                    port: settings.smtp_port,
                    encryption: settings.smtp_encryption,
                    username: settings.smtp_username || settings.contact_email,
                    from_address: settings.smtp_from_address || settings.contact_email,
                }),
            });
            notify('success', res.message || 'SMTP connection verified!');
        } catch (err) {
            notify('error', err.message);
        } finally {
            setTestingSmtp(false);
        }
    };

    if (loading) {
        return <div className="erp-section-card text-muted">Loading School Settings...</div>;
    }

    const renderSaveButton = (label = 'Save Settings') => (
        <div className="d-flex justify-content-end pt-3 border-top mt-4">
            <button type="submit" disabled={saving} className="btn btn-erp-primary d-inline-flex align-items-center gap-2">
                <Save size={15} />
                <span>{saving ? 'Saving...' : label}</span>
            </button>
        </div>
    );

    return (
        <div className="d-flex flex-column gap-3">
            {/* Header Bar */}
            <div className="erp-section-card py-3">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 className="fw-bold text-dark mb-0">School Settings &amp; Branding Hub</h5>
                        <div className="text-muted small">
                            Manage branding, website CMS, custom domain, legal/receipts, SEO, SMS, SMTP, hardware &amp; subscription
                        </div>
                    </div>
                    {schoolCode && (
                        <a
                            href={`/school/${schoolCode}`}
                            target="_blank"
                            rel="noreferrer"
                            className="btn btn-erp-outline btn-sm d-inline-flex align-items-center gap-2"
                        >
                            <Globe size={14} />
                            <span>Live School Website</span>
                            <ExternalLink size={12} />
                        </a>
                    )}
                </div>

                {/* Shoppy-style Horizontal Tab Navigation */}
                <div className="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                    {SETTINGS_TABS.map((tab) => {
                        const Icon = tab.icon;
                        const isActive = activeTab === tab.id;
                        return (
                            <button
                                key={tab.id}
                                type="button"
                                onClick={() => setActiveTab(tab.id)}
                                className={`btn btn-sm d-inline-flex align-items-center gap-2 rounded-pill px-3 py-2 fw-semibold ${
                                    isActive ? 'btn-erp-primary shadow-sm' : 'btn-light border text-secondary'
                                }`}
                            >
                                <Icon size={14} />
                                <span>{tab.label}</span>
                            </button>
                        );
                    })}
                </div>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3 mb-0 d-flex justify-content-between align-items-center`}>
                    <span>{feedback.text}</span>
                    <button type="button" className="btn-close btn-sm" onClick={() => setFeedback(null)} />
                </div>
            )}

            {/* TAB 1: BRANDING & IDENTITY */}
            {activeTab === 'branding' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">School Identity, Logos &amp; Theme Colors</h6>
                    <div className="row g-3 mb-4">
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">SCHOOL NAME *</label>
                            <input
                                type="text"
                                className="form-control"
                                value={settings.school_name}
                                onChange={(e) => setSettings({ ...settings, school_name: e.target.value })}
                                required
                            />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">OWNER / PRINCIPAL NAME</label>
                            <input
                                type="text"
                                className="form-control"
                                value={settings.owner_name}
                                onChange={(e) => setSettings({ ...settings, owner_name: e.target.value })}
                            />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">AFFILIATED SCHOOL CODE</label>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="e.g. CBSE-112233"
                                value={settings.affiliated_school_code}
                                onChange={(e) => setSettings({ ...settings, affiliated_school_code: e.target.value })}
                            />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">SCHOOL TAGLINE</label>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="e.g. Excellence in Education Since 1998"
                                value={settings.school_tagline}
                                onChange={(e) => setSettings({ ...settings, school_tagline: e.target.value })}
                            />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">PRIMARY THEME COLOR</label>
                            <div className="input-group">
                                <input
                                    type="color"
                                    className="form-control form-control-color"
                                    value={settings.theme_color || '#0ea5e9'}
                                    onChange={(e) => setSettings({ ...settings, theme_color: e.target.value })}
                                />
                                <input
                                    type="text"
                                    className="form-control font-monospace"
                                    value={settings.theme_color || '#0ea5e9'}
                                    onChange={(e) => setSettings({ ...settings, theme_color: e.target.value })}
                                />
                            </div>
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">SECONDARY ACCENT COLOR</label>
                            <div className="input-group">
                                <input
                                    type="color"
                                    className="form-control form-control-color"
                                    value={settings.secondary_color || '#0b4a8b'}
                                    onChange={(e) => setSettings({ ...settings, secondary_color: e.target.value })}
                                />
                                <input
                                    type="text"
                                    className="form-control font-monospace"
                                    value={settings.secondary_color || '#0b4a8b'}
                                    onChange={(e) => setSettings({ ...settings, secondary_color: e.target.value })}
                                />
                            </div>
                        </div>
                    </div>

                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Dynamic Logos &amp; Browser Favicon</h6>
                    <div className="row g-3">
                        {[
                            { label: 'SCHOOL LOGO (LEFT SIDE)', url: leftLogoUrl, setFile: setLeftLogoFile, setUrl: setLeftLogoUrl },
                            { label: 'SECOND LOGO (RIGHT SIDE)', url: rightLogoUrl, setFile: setRightLogoFile, setUrl: setRightLogoUrl },
                            { label: 'FOOTER LOGO (WEBSITE FOOTER)', url: footerLogoUrl, setFile: setFooterLogoFile, setUrl: setFooterLogoUrl },
                            { label: 'FAVICON ICON (BROWSER TAB)', url: faviconUrl, setFile: setFaviconFile, setUrl: setFaviconUrl },
                        ].map((item, idx) => (
                            <div key={idx} className="col-md-6">
                                <label className="form-label text-muted small fw-bold">{item.label}</label>
                                <div className="d-flex align-items-center gap-3 border rounded-3 p-2 bg-light">
                                    {item.url ? (
                                        <img src={item.url} alt={item.label} style={{ width: 50, height: 50, objectFit: 'contain' }} className="rounded border bg-white p-1" />
                                    ) : (
                                        <div className="rounded border bg-white d-flex align-items-center justify-content-center text-muted small" style={{ width: 50, height: 50 }}>None</div>
                                    )}
                                    <input
                                        type="file"
                                        accept="image/*"
                                        className="form-control form-control-sm"
                                        onChange={(e) => {
                                            const f = e.target.files?.[0] || null;
                                            item.setFile(f);
                                            if (f) item.setUrl(URL.createObjectURL(f));
                                        }}
                                    />
                                </div>
                            </div>
                        ))}
                    </div>

                    {renderSaveButton('Save Branding Settings')}
                </form>
            )}

            {/* TAB 2: WEBSITE & CMS */}
            {activeTab === 'website' && (
                <form onSubmit={handleSaveWebsiteCms} className="erp-section-card">
                    <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h6 className="fw-bold text-dark mb-0">Public School Website &amp; Theme Builder</h6>
                            <div className="small text-muted">Choose one of 5 responsive themes and customize your public website content</div>
                        </div>
                        <button type="submit" disabled={savingCms} className="btn btn-erp-primary btn-sm d-inline-flex align-items-center gap-2">
                            <Save size={14} />
                            <span>{savingCms ? 'Saving CMS...' : 'Save Website & Theme'}</span>
                        </button>
                    </div>

                    <div className="row g-3 mb-4">
                        {WEBSITE_THEMES.map((t) => {
                            const selected = websiteTheme === t.id;
                            return (
                                <div key={t.id} className="col-md-4 col-lg-2" style={{ minWidth: '175px' }}>
                                    <div
                                        onClick={() => setWebsiteTheme(t.id)}
                                        className={`p-3 rounded-3 border h-100 ${selected ? 'border-primary shadow-sm bg-primary-subtle' : 'bg-white'}`}
                                        style={{ cursor: 'pointer' }}
                                    >
                                        <div className="rounded-2 mb-2" style={{ height: 18, background: t.color }} />
                                        <div className="fw-bold small text-dark">{t.name}</div>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>{t.desc}</div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    <div className="row g-3">
                        <div className="col-md-6">
                            <label className="form-label small fw-bold text-muted">HERO TITLE</label>
                            <input type="text" className="form-control" value={cms.hero_title || ''} onChange={(e) => setCms({ ...cms, hero_title: e.target.value })} placeholder="Shaping Bright Futures Today" />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label small fw-bold text-muted">HERO SUBTITLE</label>
                            <input type="text" className="form-control" value={cms.hero_subtitle || ''} onChange={(e) => setCms({ ...cms, hero_subtitle: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label small fw-bold text-muted">ABOUT TITLE</label>
                            <input type="text" className="form-control" value={cms.about_title || ''} onChange={(e) => setCms({ ...cms, about_title: e.target.value })} />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label small fw-bold text-muted">OFFICE TIMINGS</label>
                            <input type="text" className="form-control" value={cms.timings || ''} onChange={(e) => setCms({ ...cms, timings: e.target.value })} />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label small fw-bold text-muted">SCHOOL TIMINGS</label>
                            <input type="text" className="form-control" value={cms.school_timings || ''} onChange={(e) => setCms({ ...cms, school_timings: e.target.value })} />
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-bold text-muted">ABOUT DESCRIPTION</label>
                            <textarea rows={3} className="form-control" value={cms.about_description || ''} onChange={(e) => setCms({ ...cms, about_description: e.target.value })} />
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-bold text-muted">PROGRAMS (Title | Age | Description per line)</label>
                            <textarea rows={3} className="form-control font-monospace small" value={cms.programs_text || ''} onChange={(e) => setCms({ ...cms, programs_text: e.target.value })} />
                        </div>

                        <div className="col-12">
                            <div className="d-flex justify-content-between align-items-center mb-2">
                                <label className="form-label small fw-bold text-muted mb-0">CURRICULUM HIGHLIGHTS</label>
                                <button
                                    type="button"
                                    className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                    onClick={() => setCms({ ...cms, curriculum_features: [...(cms.curriculum_features || []), { title: '', desc: '', image: DEFAULT_HERO_BIRD }] })}
                                >
                                    <Plus size={13} /> Add Feature
                                </button>
                            </div>
                            <div className="row g-2">
                                {(cms.curriculum_features || []).map((item, idx) => (
                                    <div key={idx} className="col-md-6">
                                        <div className="p-2 border rounded-3 bg-light">
                                            <div className="d-flex justify-content-between mb-1">
                                                <input
                                                    type="text"
                                                    className="form-control form-control-sm fw-bold me-2"
                                                    placeholder="Feature Title"
                                                    value={item.title || ''}
                                                    onChange={(e) => {
                                                        const arr = [...(cms.curriculum_features || [])];
                                                        arr[idx] = { ...arr[idx], title: e.target.value };
                                                        setCms({ ...cms, curriculum_features: arr });
                                                    }}
                                                />
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-danger"
                                                    onClick={() => setCms({ ...cms, curriculum_features: (cms.curriculum_features || []).filter((_, i) => i !== idx) })}
                                                >
                                                    <Trash2 size={13} />
                                                </button>
                                            </div>
                                            <textarea
                                                rows={2}
                                                className="form-control form-control-sm"
                                                placeholder="Description"
                                                value={item.desc || ''}
                                                onChange={(e) => {
                                                    const arr = [...(cms.curriculum_features || [])];
                                                    arr[idx] = { ...arr[idx], desc: e.target.value };
                                                    setCms({ ...cms, curriculum_features: arr });
                                                }}
                                            />
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="col-12 mt-3">
                            <div className="d-flex justify-content-between align-items-center mb-2">
                                <label className="form-label small fw-bold text-muted mb-0">SCHOOL NEWS &amp; UPDATES (SHOWN ON WEBSITE)</label>
                                <button
                                    type="button"
                                    className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                    onClick={() => setCms({ ...cms, news_items: [...(cms.news_items || []), { category: 'News', title: '', desc: '' }] })}
                                >
                                    <Plus size={13} /> Add News
                                </button>
                            </div>
                            <div className="row g-2">
                                {(cms.news_items || []).map((item, idx) => (
                                    <div key={idx} className="col-md-6">
                                        <div className="p-2 border rounded-3 bg-light">
                                            <div className="d-flex gap-2 mb-1">
                                                <input
                                                    type="text"
                                                    className="form-control form-control-sm"
                                                    style={{ maxWidth: 110 }}
                                                    placeholder="Category"
                                                    value={item.category || ''}
                                                    onChange={(e) => {
                                                        const arr = [...(cms.news_items || [])];
                                                        arr[idx] = { ...arr[idx], category: e.target.value };
                                                        setCms({ ...cms, news_items: arr });
                                                    }}
                                                />
                                                <input
                                                    type="text"
                                                    className="form-control form-control-sm fw-bold"
                                                    placeholder="News Title"
                                                    value={item.title || ''}
                                                    onChange={(e) => {
                                                        const arr = [...(cms.news_items || [])];
                                                        arr[idx] = { ...arr[idx], title: e.target.value };
                                                        setCms({ ...cms, news_items: arr });
                                                    }}
                                                />
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-danger"
                                                    onClick={() => setCms({ ...cms, news_items: (cms.news_items || []).filter((_, i) => i !== idx) })}
                                                >
                                                    <Trash2 size={13} />
                                                </button>
                                            </div>
                                            <textarea
                                                rows={2}
                                                className="form-control form-control-sm"
                                                placeholder="News summary / details"
                                                value={item.desc || ''}
                                                onChange={(e) => {
                                                    const arr = [...(cms.news_items || [])];
                                                    arr[idx] = { ...arr[idx], desc: e.target.value };
                                                    setCms({ ...cms, news_items: arr });
                                                }}
                                            />
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </form>
            )}

            {/* TAB 3: CUSTOM DOMAIN */}
            {activeTab === 'domain' && (
                <CustomDomainSettings schoolCode={schoolCode} schoolName={settings.school_name} onNotify={notify} />
            )}

            {/* TAB 4: LEGAL & RECEIPTS */}
            {activeTab === 'legal' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Trust / Legal Identity &amp; Fee Receipt Configuration</h6>
                    <div className="row g-3">
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">LEGAL / SOCIETY / TRUST NAME</label>
                            <input type="text" className="form-control" value={settings.legal_trust_name} onChange={(e) => setSettings({ ...settings, legal_trust_name: e.target.value })} placeholder="e.g. Bright Future Educational Trust" />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">UDISE / REGISTRATION CODE</label>
                            <input type="text" className="form-control" value={settings.udise_code} onChange={(e) => setSettings({ ...settings, udise_code: e.target.value })} placeholder="e.g. 08123456789" />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">GSTIN (OPTIONAL)</label>
                            <input type="text" className="form-control text-uppercase" value={settings.gst_number} onChange={(e) => setSettings({ ...settings, gst_number: e.target.value.toUpperCase() })} placeholder="08AABCR1290M1Z5" />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">PAN NUMBER</label>
                            <input type="text" className="form-control text-uppercase" value={settings.pan_number} onChange={(e) => setSettings({ ...settings, pan_number: e.target.value.toUpperCase() })} placeholder="AABCR1290M" />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">FEE RECEIPT PREFIX</label>
                            <input type="text" className="form-control" value={settings.receipt_prefix} onChange={(e) => setSettings({ ...settings, receipt_prefix: e.target.value })} />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">CURRENCY SYMBOL</label>
                            <input type="text" className="form-control" value={settings.currency_symbol} onChange={(e) => setSettings({ ...settings, currency_symbol: e.target.value })} />
                        </div>
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">RECEIPT / DEMAND SLIP FOOTER NOTE</label>
                            <input type="text" className="form-control" value={settings.receipt_footer_note} onChange={(e) => setSettings({ ...settings, receipt_footer_note: e.target.value })} />
                        </div>
                    </div>
                    {renderSaveButton('Save Legal & Receipt Settings')}
                </form>
            )}

            {/* TAB 5: FOOTER & CONTACT */}
            {activeTab === 'footer' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Footer, Campus Contact &amp; Map Embed</h6>
                    <div className="row g-3">
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">CONTACT EMAIL</label>
                            <input type="email" className="form-control" value={settings.contact_email} onChange={(e) => setSettings({ ...settings, contact_email: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">CONTACT PHONE</label>
                            <input type="text" className="form-control" value={settings.contact_phone} onChange={(e) => setSettings({ ...settings, contact_phone: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">SCHOOL WEBSITE URL</label>
                            <input type="text" className="form-control" value={settings.website_url} onChange={(e) => setSettings({ ...settings, website_url: e.target.value })} placeholder={`https://schoolwala.com/school/${schoolCode}`} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">MOBILE APP PLAYSTORE URL</label>
                            <input type="text" className="form-control" value={settings.app_playstore_url} onChange={(e) => setSettings({ ...settings, app_playstore_url: e.target.value })} />
                        </div>
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">CAMPUS ADDRESS (SHOWN ON WEBSITE &amp; RECEIPTS)</label>
                            <textarea rows={2} className="form-control" value={settings.address} onChange={(e) => setSettings({ ...settings, address: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">FOOTER ABOUT US</label>
                            <textarea rows={3} className="form-control" value={settings.footer_about_us} onChange={(e) => setSettings({ ...settings, footer_about_us: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">GOOGLE MAPS EMBED IFRAME</label>
                            <textarea rows={3} className="form-control font-monospace small" value={settings.contact_map_iframe} onChange={(e) => setSettings({ ...settings, contact_map_iframe: e.target.value })} placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>' />
                        </div>
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">FOOTER COPYRIGHT TEXT</label>
                            <input type="text" className="form-control" value={settings.footer_copyright} onChange={(e) => setSettings({ ...settings, footer_copyright: e.target.value })} placeholder={`© ${new Date().getFullYear()} ${settings.school_name || 'School'}. All Rights Reserved.`} />
                        </div>
                    </div>
                    {renderSaveButton('Save Footer & Contact Settings')}
                </form>
            )}

            {/* TAB 6: SEO & META */}
            {activeTab === 'seo' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Search Engine Optimization (SEO &amp; Meta Tags)</h6>
                    <div className="row g-3">
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">META TITLE</label>
                            <input type="text" className="form-control" value={settings.meta_title} onChange={(e) => setSettings({ ...settings, meta_title: e.target.value })} placeholder={`${settings.school_name || 'School'} | Admissions Open`} />
                        </div>
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">META KEYWORDS (COMMA SEPARATED)</label>
                            <input type="text" className="form-control" value={settings.meta_keyword} onChange={(e) => setSettings({ ...settings, meta_keyword: e.target.value })} placeholder="best school, cbse school, admissions, smart classes" />
                        </div>
                        <div className="col-12">
                            <label className="form-label text-muted small fw-bold">META DESCRIPTION</label>
                            <textarea rows={3} className="form-control" value={settings.meta_description} onChange={(e) => setSettings({ ...settings, meta_description: e.target.value })} />
                        </div>
                        <div className="col-12">
                            <div className="p-3 rounded-3 border bg-light">
                                <div className="small text-muted fw-bold mb-1">GOOGLE SEARCH PREVIEW</div>
                                <div className="text-primary fw-semibold" style={{ fontSize: '16px' }}>
                                    {settings.meta_title || `${settings.school_name || 'Your School'} | Official Website`}
                                </div>
                                <div className="text-success small">{settings.website_url || `https://schoolwala.com/school/${schoolCode}`}</div>
                                <div className="text-secondary small mt-1">
                                    {settings.meta_description || 'Official school portal for admissions, fee payment, academic updates, and student results.'}
                                </div>
                            </div>
                        </div>
                    </div>
                    {renderSaveButton('Save SEO Settings')}
                </form>
            )}

            {/* TAB 7: SMS / WHATSAPP */}
            {activeTab === 'sms' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h6 className="fw-bold text-dark mb-0">SMS &amp; WhatsApp Notification Gateway</h6>
                        <div className="form-check form-switch">
                            <input
                                className="form-check-input"
                                type="checkbox"
                                id="smsEnabledSwitch"
                                checked={settings.sms_is_enabled === '1' || settings.sms_is_enabled === true}
                                onChange={(e) => setSettings({ ...settings, sms_is_enabled: e.target.checked ? '1' : '0' })}
                            />
                            <label className="form-check-label small fw-bold" htmlFor="smsEnabledSwitch">Enable SMS Alerts</label>
                        </div>
                    </div>
                    <div className="row g-3">
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">SMS PROVIDER</label>
                            <select className="form-select" value={settings.sms_provider} onChange={(e) => setSettings({ ...settings, sms_provider: e.target.value })}>
                                <option value="fast2sms">Fast2SMS (India DLT)</option>
                                <option value="msg91">MSG91</option>
                                <option value="twilio">Twilio</option>
                                <option value="whatsapp_cloud">WhatsApp Cloud API</option>
                            </select>
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">SENDER ID (6 CHARS)</label>
                            <input type="text" className="form-control text-uppercase" value={settings.sms_sender_id} onChange={(e) => setSettings({ ...settings, sms_sender_id: e.target.value.toUpperCase() })} />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">DLT ENTITY ID</label>
                            <input type="text" className="form-control" value={settings.sms_dlt_entity_id} onChange={(e) => setSettings({ ...settings, sms_dlt_entity_id: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">DLT TEMPLATE ID</label>
                            <input type="text" className="form-control" value={settings.sms_dlt_template_id} onChange={(e) => setSettings({ ...settings, sms_dlt_template_id: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">GATEWAY API KEY</label>
                            <input type="password" className="form-control" value={settings.sms_api_key} onChange={(e) => setSettings({ ...settings, sms_api_key: e.target.value })} placeholder="Enter API Key" />
                        </div>

                        <div className="col-12">
                            <div className="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-end gap-2">
                                <div className="flex-grow-1" style={{ minWidth: 220 }}>
                                    <label className="form-label small fw-bold text-muted mb-1">TEST SMS NUMBER</label>
                                    <input type="text" className="form-control form-control-sm" placeholder="10-digit mobile number" value={testSmsPhone} onChange={(e) => setTestSmsPhone(e.target.value)} />
                                </div>
                                <button type="button" onClick={handleTestSms} disabled={testingSms} className="btn btn-erp-outline btn-sm d-inline-flex align-items-center gap-1">
                                    <Send size={13} />
                                    <span>{testingSms ? 'Sending...' : 'Send Test SMS'}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    {renderSaveButton('Save SMS Settings')}
                </form>
            )}

            {/* TAB 8: SMTP EMAIL */}
            {activeTab === 'smtp' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h6 className="fw-bold text-dark mb-0">Custom SMTP Mail Server</h6>
                        <div className="form-check form-switch">
                            <input
                                className="form-check-input"
                                type="checkbox"
                                id="smtpEnabledSwitch"
                                checked={settings.smtp_is_enabled === '1' || settings.smtp_is_enabled === true}
                                onChange={(e) => setSettings({ ...settings, smtp_is_enabled: e.target.checked ? '1' : '0' })}
                            />
                            <label className="form-check-label small fw-bold" htmlFor="smtpEnabledSwitch">Use Custom SMTP</label>
                        </div>
                    </div>
                    <div className="row g-3">
                        <div className="col-md-5">
                            <label className="form-label text-muted small fw-bold">SMTP HOST</label>
                            <input type="text" className="form-control" value={settings.smtp_host} onChange={(e) => setSettings({ ...settings, smtp_host: e.target.value })} />
                        </div>
                        <div className="col-md-3">
                            <label className="form-label text-muted small fw-bold">SMTP PORT</label>
                            <input type="text" className="form-control" value={settings.smtp_port} onChange={(e) => setSettings({ ...settings, smtp_port: e.target.value })} />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">ENCRYPTION</label>
                            <select className="form-select" value={settings.smtp_encryption} onChange={(e) => setSettings({ ...settings, smtp_encryption: e.target.value })}>
                                <option value="tls">TLS (Recommended)</option>
                                <option value="ssl">SSL</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">SMTP USERNAME</label>
                            <input type="text" className="form-control" value={settings.smtp_username} onChange={(e) => setSettings({ ...settings, smtp_username: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">SMTP PASSWORD / APP PASSWORD</label>
                            <input type="password" className="form-control" value={settings.smtp_password} onChange={(e) => setSettings({ ...settings, smtp_password: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">FROM EMAIL ADDRESS</label>
                            <input type="email" className="form-control" value={settings.smtp_from_address} onChange={(e) => setSettings({ ...settings, smtp_from_address: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">FROM DISPLAY NAME</label>
                            <input type="text" className="form-control" value={settings.smtp_from_name} onChange={(e) => setSettings({ ...settings, smtp_from_name: e.target.value })} />
                        </div>

                        <div className="col-12">
                            <div className="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-end gap-2">
                                <div className="flex-grow-1" style={{ minWidth: 220 }}>
                                    <label className="form-label small fw-bold text-muted mb-1">TEST RECIPIENT EMAIL</label>
                                    <input type="email" className="form-control form-control-sm" placeholder="admin@school.com" value={testSmtpEmail} onChange={(e) => setTestSmtpEmail(e.target.value)} />
                                </div>
                                <button type="button" onClick={handleTestSmtp} disabled={testingSmtp} className="btn btn-erp-outline btn-sm d-inline-flex align-items-center gap-1">
                                    <Send size={13} />
                                    <span>{testingSmtp ? 'Testing...' : 'Test SMTP Connection'}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    {renderSaveButton('Save SMTP Settings')}
                </form>
            )}

            {/* TAB 9: HARDWARE & PRINTERS */}
            {activeTab === 'hardware' && (
                <form onSubmit={handleSubmit} className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Printers, ID Cards &amp; Biometric / RFID Hardware</h6>
                    <div className="row g-3">
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">FEE RECEIPT PAPER SIZE</label>
                            <select className="form-select" value={settings.hw_receipt_size} onChange={(e) => setSettings({ ...settings, hw_receipt_size: e.target.value })}>
                                <option value="A4">A4 Standard (2 Copies)</option>
                                <option value="A5">A5 Half-Page</option>
                                <option value="thermal">Thermal Roll</option>
                            </select>
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">THERMAL PRINTER WIDTH</label>
                            <select className="form-select" value={settings.hw_thermal_printer} onChange={(e) => setSettings({ ...settings, hw_thermal_printer: e.target.value })}>
                                <option value="80mm">80mm POS Thermal</option>
                                <option value="58mm">58mm Compact Thermal</option>
                            </select>
                        </div>
                        <div className="col-md-4">
                            <label className="form-label text-muted small fw-bold">ID CARD ORIENTATION</label>
                            <select className="form-select" value={settings.hw_idcard_orientation} onChange={(e) => setSettings({ ...settings, hw_idcard_orientation: e.target.value })}>
                                <option value="portrait">Portrait (CR80 Vertical)</option>
                                <option value="landscape">Landscape (CR80 Horizontal)</option>
                            </select>
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">BIOMETRIC DEVICE IP / ENDPOINT</label>
                            <input type="text" className="form-control font-monospace" placeholder="e.g. 192.168.1.201:4370" value={settings.hw_biometric_ip} onChange={(e) => setSettings({ ...settings, hw_biometric_ip: e.target.value })} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label text-muted small fw-bold">RFID ATTENDANCE SYNC MODE</label>
                            <select className="form-select" value={settings.hw_rfid_mode} onChange={(e) => setSettings({ ...settings, hw_rfid_mode: e.target.value })}>
                                <option value="auto">Real-time Auto Push</option>
                                <option value="scheduled">Every 15 Minutes</option>
                                <option value="manual">Manual Sync</option>
                            </select>
                        </div>
                    </div>
                    {renderSaveButton('Save Hardware Settings')}
                </form>
            )}

            {/* TAB 10: SUBSCRIPTION & BILLING */}
            {activeTab === 'subscription' && (
                <div className="erp-section-card">
                    <h6 className="fw-bold text-dark mb-3 pb-2 border-bottom">Cloud Plan, Limits &amp; Billing History</h6>
                    <div className="row g-3 mb-4">
                        <div className="col-md-4">
                            <div className="p-3 rounded-3 border bg-light h-100">
                                <div className="small text-muted fw-bold">ACTIVE PLAN</div>
                                <div className="h5 fw-bold text-primary mb-1">{subscriptionData?.plan?.name || schoolInfo?.plan?.name || 'Active Plan'}</div>
                                <div className="small text-muted">Status: <strong className="text-success text-uppercase">{schoolInfo?.status || 'active'}</strong></div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="p-3 rounded-3 border bg-light h-100">
                                <div className="small text-muted fw-bold">VALIDITY &amp; EXPIRY</div>
                                <div className="h5 fw-bold text-dark mb-1">
                                    {subscriptionData?.latest_subscription?.end_date || schoolInfo?.latest_subscription?.end_date || 'Active'}
                                </div>
                                <div className="small text-muted">Cloud Status: <strong className="text-success">Active &amp; Isolated</strong></div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="p-3 rounded-3 border bg-light h-100">
                                <div className="small text-muted fw-bold">QUOTA LIMITS</div>
                                <div className="small text-dark">Students: <strong>{subscriptionData?.plan?.max_students || schoolInfo?.plan?.max_students || 'Unlimited'}</strong></div>
                                <div className="small text-dark">Branches: <strong>{subscriptionData?.plan?.max_branches || schoolInfo?.plan?.max_branches || 'Unlimited'}</strong></div>
                                <div className="small text-dark">Staff Users: <strong>{subscriptionData?.plan?.max_users || schoolInfo?.plan?.max_users || 'Unlimited'}</strong></div>
                            </div>
                        </div>
                    </div>

                    <h6 className="fw-bold small text-muted mb-2">PAYMENT &amp; SUBSCRIPTION HISTORY</h6>
                    <div className="table-responsive">
                        <table className="table table-sm table-bordered align-middle small mb-0">
                            <thead className="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(subscriptionData?.history || []).length === 0 ? (
                                    <tr><td colSpan={6} className="text-center text-muted py-3">No subscription records found.</td></tr>
                                ) : (
                                    subscriptionData.history.map((sub, i) => (
                                        <tr key={sub.id || i}>
                                            <td>{i + 1}</td>
                                            <td className="fw-semibold">{sub.plan?.name || `Plan #${sub.plan_id}`}</td>
                                            <td>₹{Number(sub.amount || 0).toLocaleString('en-IN')}</td>
                                            <td>{sub.start_date}</td>
                                            <td>{sub.end_date}</td>
                                            <td><span className="badge bg-success-subtle text-success text-uppercase">{sub.status}</span></td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}
        </div>
    );
}

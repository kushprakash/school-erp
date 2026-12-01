import React, { useEffect, useState } from 'react';
import { ExternalLink, Globe, Plus, Save, Trash2 } from 'lucide-react';
import { apiRequest } from '../../../services/api';

const DEFAULT_HERO_BIRD = '/images/themes/hero-bird.png';

const DEFAULT_CURRICULUM_FEATURES = [
    { title: 'Integrated and Thematic', desc: 'Our curriculum blends various subjects into engaging themes, making learning holistic and enjoyable. Children connect concepts naturally through stories, activities, and play.', image: DEFAULT_HERO_BIRD },
    { title: 'Focuses on learning through play', desc: 'We believe children learn best through play. Our classrooms are rich with games and activities that promote thinking, social skills, and creativity in fun ways.', image: DEFAULT_HERO_BIRD },
    { title: 'Multiple Intelligence', desc: 'Every child is unique. Our approach nurtures different types of intelligence—be it linguistic, musical, kinesthetic, or logical—encouraging well-rounded development.', image: DEFAULT_HERO_BIRD },
    { title: 'Experiential learning', desc: 'Children learn by doing. We provide hands-on experiences like field visits, experiments, and role-play to help concepts stick and foster real-world understanding.', image: DEFAULT_HERO_BIRD },
    { title: 'Developmentally Appropriate', desc: 'Our teaching practices are aligned with the age and stage of each child. We meet children where they are and help them grow at their own pace.', image: DEFAULT_HERO_BIRD },
    { title: 'Individualized formative assessment', desc: 'Continuous and personalized assessments help us understand each child’s learning journey, strengths, and areas of improvement—without pressure or comparison.', image: DEFAULT_HERO_BIRD },
    { title: 'Activity Based Learning', desc: 'Lessons are designed around interactive activities, promoting participation, curiosity, and discovery in every classroom moment.', image: DEFAULT_HERO_BIRD },
    { title: 'Teacher Student ratio - 1:12', desc: 'With a low student-to-teacher ratio, every child receives individual attention, ensuring safety, connection, and deeper learning.', image: DEFAULT_HERO_BIRD },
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
    { id: 'theme1', name: 'Theme 1: Vibrant Orange', desc: 'Preschool & K-12 (Ref 1)', color: '#F05C2B' },
    { id: 'theme2', name: 'Theme 2: Royal Maroon', desc: 'International Editorial (Ref 2)', color: '#7b1f24' },
    { id: 'theme3', name: 'Theme 3: Indigo & Teal', desc: 'Modern Academy', color: '#4f46e5' },
    { id: 'theme4', name: 'Theme 4: Emerald Heritage', desc: 'Classic Green Campus', color: '#047857' },
    { id: 'theme5', name: 'Theme 5: Navy & Sky', desc: 'Tech & STEM School', color: '#0f172a' },
];

export default function SettingsPage() {
    const [settings, setSettings] = useState({
        affiliated_school_code: '',
        school_tagline: '',
        contact_email: '',
        contact_phone: '',
        address: '',
        receipt_prefix: 'RCPT-',
        currency_symbol: '₹',
    });
    const [schoolCode, setSchoolCode] = useState('');
    const [leftLogoUrl, setLeftLogoUrl] = useState('');
    const [rightLogoUrl, setRightLogoUrl] = useState('');
    const [footerLogoUrl, setFooterLogoUrl] = useState('');
    const [faviconUrl, setFaviconUrl] = useState('');
    const [leftLogoFile, setLeftLogoFile] = useState(null);
    const [rightLogoFile, setRightLogoFile] = useState(null);
    const [footerLogoFile, setFooterLogoFile] = useState(null);
    const [faviconFile, setFaviconFile] = useState(null);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [savingCms, setSavingCms] = useState(false);
    const [feedback, setFeedback] = useState(null);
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
        theme2_events: 'ACADEMIC EXPO 2026 | UPCOMING\nINVESTITURE CEREMONY 2026 | COMPLETED',
        theme2_stages: [
            { num: '01', age: 'AGES 3-5', title: 'Early Years', tagline: 'JOY, WONDER & DISCOVERY', desc: 'Sensory play, foundational literacy, curiosity, and joyful discovery.', image: '/images/theme2/campus-2.webp' },
            { num: '02', age: 'GRADES I-V', title: 'Primary School', tagline: 'FOUNDATIONS FOR LIFE', desc: 'Conceptual numeracy, reading fluency, project inquiry, and arts.', image: '/images/theme2/campus-3.webp' },
            { num: '03', age: 'GRADES VI-VIII', title: 'Middle School', tagline: 'THINKING INDEPENDENTLY', desc: 'Analytical thinking across sciences, humanities, coding, and leadership.', image: '/images/theme2/campus-4.webp' },
            { num: '04', age: 'GRADES IX-XII', title: 'Senior School', tagline: 'READY FOR WHAT COMES NEXT', desc: 'Board mastery, career readiness, laboratories, and holistic mentoring.', image: '/images/theme2/campus-5.webp' },
        ],
        curriculum_features: DEFAULT_CURRICULUM_FEATURES,
        why_choose_items: DEFAULT_WHY_CHOOSE,
        news_items: [
            { category: 'Education', title: 'Reimagining Education for the Learner of Tomorrow', desc: 'Interactive digital classrooms and smart learning tools shaping future-ready students.', image: '' },
            { category: 'Education', title: 'The Importance of Early Childhood Development & Joyful Play', desc: 'Building strong social, emotional, and cognitive foundations through joyful play.', image: '' },
            { category: 'Education', title: 'Empowering Educators with 21st Century Skills', desc: 'Continuous educator training, experiential pedagogy, and caring mentorship.', image: '' },
        ],
        footprint_stats: [
            { value: '280+', label: 'Institutions', desc: 'A growing network of educational institutions delivering excellence and shaping young minds across the nation.' },
            { value: '160+', label: 'Cities', desc: 'Our presence spans across 160+ cities, making quality education accessible to communities in urban and rural areas alike.' },
            { value: '24+', label: 'States', desc: 'With a footprint in 24+ states, we are committed to nurturing talent and inspiring learners across India.' },
            { value: '1,00,000+', label: 'Students', desc: 'Empowering over 1,00,000+ students with world-class education, holistic development, and lifelong learning opportunities.' },
        ],
        programs_text: 'Learning Year 1 | 2-3 years | LY 1 focuses on joyful sensory play, early socialization, motor skills, and curiosity through guided exploration.\nLearning Year 2 | 3-4 years | LY 2 focuses on children developing their literacy skills and numeracy skills for laying a strong foundation in early learning.\nLearning Year 3 | 4-5 years | LY 3 nurtures independent thinking, phonics, early math concepts, creative expression, and collaborative play.\nLearning Year 4 | 5-6 years | LY 4 prepares young learners for primary school with reading fluency, logical reasoning, and confident communication.',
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
    });

    useEffect(() => {
        Promise.all([
            apiRequest('/api/school/settings'),
            apiRequest('/api/school/website-cms').catch(() => null),
        ])
            .then(([res, cmsRes]) => {
                if (res.school?.school_code) {
                    setSchoolCode(res.school.school_code);
                }
                if (res.settings) {
                    const { school_logo, right_logo, footer_logo, favicon, website_theme, website_cms, ...rest } = res.settings;
                    setSettings((prev) => ({ ...prev, ...rest }));
                    setLeftLogoUrl(school_logo || res.school?.logo || '');
                    setRightLogoUrl(right_logo || '');
                    setFooterLogoUrl(footer_logo || '');
                    setFaviconUrl(favicon || '');
                } else if (res.school?.logo) {
                    setLeftLogoUrl(res.school.logo);
                }
                if (cmsRes) {
                    if (cmsRes.theme) setWebsiteTheme(cmsRes.theme);
                    if (cmsRes.cms) setCms((prev) => ({ ...prev, ...cmsRes.cms }));
                }
            })
            .catch((err) => setFeedback({ type: 'danger', text: err.message }))
            .finally(() => setLoading(false));
    }, []);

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
            setFeedback({ type: 'success', text: res?.message || 'Portal settings updated successfully.' });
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

    if (loading) {
        return <div className="erp-section-card text-muted">Loading Portal Settings...</div>;
    }

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Portal Settings</h6>
                    <div className="text-muted small">Configure school details and dynamic logos for Receipts &amp; Demand Slips</div>
                </div>
            </div>

            {feedback && (
                <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>
            )}

            <form onSubmit={handleSubmit}>
                <div className="row g-3 mb-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">SCHOOL LOGO (LEFT SIDE)</label>
                        <div className="d-flex align-items-center gap-3 border rounded-3 p-2 bg-light">
                            {leftLogoUrl ? (
                                <img src={leftLogoUrl} alt="School Logo" style={{ width: 52, height: 52, objectFit: 'contain' }} className="rounded border bg-white p-1" />
                            ) : (
                                <div className="rounded border bg-white d-flex align-items-center justify-content-center text-muted small" style={{ width: 52, height: 52 }}>No Logo</div>
                            )}
                            <input
                                type="file"
                                accept="image/*"
                                className="form-control form-control-sm"
                                onChange={(e) => {
                                    const f = e.target.files?.[0] || null;
                                    setLeftLogoFile(f);
                                    if (f) setLeftLogoUrl(URL.createObjectURL(f));
                                }}
                            />
                        </div>
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">SECOND LOGO (RIGHT SIDE)</label>
                        <div className="d-flex align-items-center gap-3 border rounded-3 p-2 bg-light">
                            {rightLogoUrl ? (
                                <img src={rightLogoUrl} alt="Right Logo" style={{ width: 52, height: 52, objectFit: 'contain' }} className="rounded border bg-white p-1" />
                            ) : (
                                <div className="rounded border bg-white d-flex align-items-center justify-content-center text-muted small" style={{ width: 52, height: 52 }}>No Logo</div>
                            )}
                            <input
                                type="file"
                                accept="image/*"
                                className="form-control form-control-sm"
                                onChange={(e) => {
                                    const f = e.target.files?.[0] || null;
                                    setRightLogoFile(f);
                                    if (f) setRightLogoUrl(URL.createObjectURL(f));
                                }}
                            />
                        </div>
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">FOOTER LOGO (WEBSITE FOOTER)</label>
                        <div className="d-flex align-items-center gap-3 border rounded-3 p-2 bg-light">
                            {footerLogoUrl ? (
                                <img src={footerLogoUrl} alt="Footer Logo" style={{ width: 52, height: 52, objectFit: 'contain' }} className="rounded border bg-white p-1" />
                            ) : (
                                <div className="rounded border bg-white d-flex align-items-center justify-content-center text-muted small" style={{ width: 52, height: 52 }}>No Logo</div>
                            )}
                            <input
                                type="file"
                                accept="image/*"
                                className="form-control form-control-sm"
                                onChange={(e) => {
                                    const f = e.target.files?.[0] || null;
                                    setFooterLogoFile(f);
                                    if (f) setFooterLogoUrl(URL.createObjectURL(f));
                                }}
                            />
                        </div>
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">FAVICON ICON (WEBSITE &amp; ERP BROWSER TAB)</label>
                        <div className="d-flex align-items-center gap-3 border rounded-3 p-2 bg-light">
                            {faviconUrl ? (
                                <img src={faviconUrl} alt="Favicon" style={{ width: 52, height: 52, objectFit: 'contain' }} className="rounded border bg-white p-1" />
                            ) : (
                                <div className="rounded border bg-white d-flex align-items-center justify-content-center text-muted small" style={{ width: 52, height: 52 }}>No Icon</div>
                            )}
                            <input
                                type="file"
                                accept="image/*"
                                className="form-control form-control-sm"
                                onChange={(e) => {
                                    const f = e.target.files?.[0] || null;
                                    setFaviconFile(f);
                                    if (f) setFaviconUrl(URL.createObjectURL(f));
                                }}
                            />
                        </div>
                    </div>
                </div>

                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">ENEXA SCHOOL CODE (LOGIN ID — READ ONLY)</label>
                        <input
                            type="text"
                            className="form-control bg-light"
                            value={schoolCode}
                            readOnly
                            disabled
                        />
                    </div>
                    {Object.keys(settings).map((key) => (
                        <div className="col-md-6" key={key}>
                            <label className="form-label text-muted small fw-bold">{key.replace(/_/g, ' ').toUpperCase()}</label>
                            <input
                                type="text"
                                className="form-control"
                                value={settings[key] ?? ''}
                                onChange={(e) => setSettings({ ...settings, [key]: e.target.value })}
                            />
                        </div>
                    ))}
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan">
                        <Save size={14} /> {saving ? 'Saving...' : 'Save Settings'}
                    </button>
                </div>
            </form>

            <hr className="my-4" />

            {/* Website Theme & Dynamic CMS */}
            <form onSubmit={handleSaveWebsiteCms}>
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 className="fw-bold text-dark mb-0 d-flex align-items-center gap-2" style={{ fontSize: '15px' }}>
                            <Globe size={16} className="text-primary" /> Public Website Theme &amp; CMS
                        </h6>
                        <div className="text-muted small">
                            Live URL: <strong>{window.location.origin}/school/{schoolCode}</strong>
                        </div>
                    </div>
                    {schoolCode && (
                        <a
                            href={`/school/${schoolCode}`}
                            target="_blank"
                            rel="noreferrer"
                            className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                        >
                            <ExternalLink size={13} /> Open Live Website
                        </a>
                    )}
                </div>

                <label className="form-label text-muted small fw-bold">SELECT ACTIVE WEBSITE THEME (5 THEMES)</label>
                <div className="row g-2 mb-3">
                    {WEBSITE_THEMES.map((t) => {
                        const active = websiteTheme === t.id;
                        return (
                            <div key={t.id} className="col-md-4 col-lg-2" style={{ minWidth: '170px' }}>
                                <div
                                    onClick={() => setWebsiteTheme(t.id)}
                                    className={`border rounded-3 p-2 h-100 ${active ? 'border-primary shadow-sm bg-primary bg-opacity-10' : 'bg-white'}`}
                                    style={{ cursor: 'pointer' }}
                                >
                                    <div className="d-flex align-items-center justify-content-between mb-1">
                                        <span className="rounded-circle d-inline-block" style={{ width: 16, height: 16, backgroundColor: t.color }} />
                                        {active && <span className="badge bg-primary" style={{ fontSize: '10px' }}>Active</span>}
                                    </div>
                                    <div className="fw-bold small text-dark">{t.name}</div>
                                    <div className="text-muted" style={{ fontSize: '10.5px' }}>{t.desc}</div>
                                </div>
                            </div>
                        );
                    })}
                </div>

                <div className="alert alert-info py-2 px-3 small mb-3 d-flex align-items-center justify-content-between">
                    <span>
                        <strong>Active Theme CMS:</strong>{' '}
                        {WEBSITE_THEMES.find((t) => t.id === websiteTheme)?.name || websiteTheme}
                    </span>
                    <span className="text-muted">Only inputs for the selected theme are shown below.</span>
                </div>

                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">HERO HEADLINE</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Welcome to our school..."
                            value={cms.hero_title || ''}
                            onChange={(e) => setCms({ ...cms, hero_title: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">HERO MASCOT / IMAGE URL</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder={DEFAULT_HERO_BIRD}
                            value={cms.hero_image || ''}
                            onChange={(e) => setCms({ ...cms, hero_image: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">ENQUIRY TIMING</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            value={cms.timings || ''}
                            onChange={(e) => setCms({ ...cms, timings: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">SCHOOL TIMINGS</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            value={cms.school_timings || ''}
                            onChange={(e) => setCms({ ...cms, school_timings: e.target.value })}
                        />
                    </div>
                    <div className="col-12">
                        <label className="form-label text-muted small fw-bold">HERO SUBTITLE</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            value={cms.hero_subtitle || ''}
                            onChange={(e) => setCms({ ...cms, hero_subtitle: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">ABOUT TITLE</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            value={cms.about_title || ''}
                            onChange={(e) => setCms({ ...cms, about_title: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">ABOUT YOUTUBE VIDEO URL</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="https://www.youtube.com/watch?v=9NLV-mFBSyU&t=1s"
                            value={cms.about_video_url || ''}
                            onChange={(e) => setCms({ ...cms, about_video_url: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 1 NAME (CHAIRMAN)</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Mr. Rajeshwar Birla"
                            value={cms.leader_1_name || ''}
                            onChange={(e) => setCms({ ...cms, leader_1_name: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 1 ROLE / TITLE</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Chairman, School Name"
                            value={cms.leader_1_role || ''}
                            onChange={(e) => setCms({ ...cms, leader_1_role: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 1 PHOTO URL</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="https://..."
                            value={cms.leader_1_image || ''}
                            onChange={(e) => setCms({ ...cms, leader_1_image: e.target.value })}
                        />
                    </div>
                    <div className="col-12">
                        <label className="form-label text-muted small fw-bold">LEADER 1 MESSAGE</label>
                        <textarea
                            rows={2}
                            className="form-control form-control-sm"
                            value={cms.leader_1_msg || ''}
                            onChange={(e) => setCms({ ...cms, leader_1_msg: e.target.value })}
                        />
                    </div>

                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 2 NAME (MD / PRINCIPAL)</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Mr. Aarav Verma"
                            value={cms.leader_2_name || ''}
                            onChange={(e) => setCms({ ...cms, leader_2_name: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 2 ROLE / TITLE</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Managing Director, School Name"
                            value={cms.leader_2_role || ''}
                            onChange={(e) => setCms({ ...cms, leader_2_role: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">LEADER 2 PHOTO URL</label>
                        <input
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="https://..."
                            value={cms.leader_2_image || ''}
                            onChange={(e) => setCms({ ...cms, leader_2_image: e.target.value })}
                        />
                    </div>
                    <div className="col-12">
                        <label className="form-label text-muted small fw-bold">LEADER 2 MESSAGE</label>
                        <textarea
                            rows={2}
                            className="form-control form-control-sm"
                            value={cms.leader_2_msg || ''}
                            onChange={(e) => setCms({ ...cms, leader_2_msg: e.target.value })}
                        />
                    </div>

                    {websiteTheme === 'theme1' && (
                        <>
                    <div className="col-12">
                        <label className="form-label text-dark small fw-bold">ABOUT US — NATIONWIDE FOOTPRINT STATS (4 CARDS)</label>
                        <div className="row g-2">
                            {(Array.isArray(cms.footprint_stats) && cms.footprint_stats.length > 0 ? cms.footprint_stats : [
                                { value: '280+', label: 'Institutions', desc: 'A growing network of educational institutions.' },
                                { value: '160+', label: 'Cities', desc: 'Our presence spans across 160+ cities.' },
                                { value: '24+', label: 'States', desc: 'With a footprint in 24+ states across India.' },
                                { value: '1,00,000+', label: 'Students', desc: 'Empowering over 1,00,000+ students.' },
                            ]).map((st, idx) => (
                                <div key={idx} className="col-md-3">
                                    <div className="border rounded-3 p-2 bg-light">
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1 fw-bold"
                                            placeholder="Value (e.g. 280+)"
                                            value={st.value || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.footprint_stats) ? [...cms.footprint_stats] : [];
                                                current[idx] = { ...st, value: e.target.value };
                                                setCms({ ...cms, footprint_stats: current });
                                            }}
                                        />
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Label (e.g. Institutions)"
                                            value={st.label || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.footprint_stats) ? [...cms.footprint_stats] : [];
                                                current[idx] = { ...st, label: e.target.value };
                                                setCms({ ...cms, footprint_stats: current });
                                            }}
                                        />
                                        <textarea
                                            rows={2}
                                            className="form-control form-control-sm"
                                            placeholder="Description"
                                            value={st.desc || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.footprint_stats) ? [...cms.footprint_stats] : [];
                                                current[idx] = { ...st, desc: e.target.value };
                                                setCms({ ...cms, footprint_stats: current });
                                            }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">ABOUT DESCRIPTION</label>
                        <textarea
                            rows={3}
                            className="form-control form-control-sm"
                            value={cms.about_description || ''}
                            onChange={(e) => setCms({ ...cms, about_description: e.target.value })}
                        />
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">PROGRAMS / LEVELS (One per line: Name | Age | Desc)</label>
                        <textarea
                            rows={3}
                            className="form-control form-control-sm"
                            value={cms.programs_text || ''}
                            onChange={(e) => setCms({ ...cms, programs_text: e.target.value })}
                        />
                    </div>

                    {/* Dynamic Curriculum Features Cards */}
                    <div className="col-12 mt-4">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <label className="form-label text-dark small fw-bold mb-0">CURRICULUM FEATURES CARDS (IMAGE, TITLE &amp; DESCRIPTION)</label>
                            <button
                                type="button"
                                className="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                                onClick={() => setCms({
                                    ...cms,
                                    curriculum_features: [
                                        ...(Array.isArray(cms.curriculum_features) ? cms.curriculum_features : DEFAULT_CURRICULUM_FEATURES),
                                        { title: 'New Feature', desc: 'Feature description...', image: DEFAULT_HERO_BIRD },
                                    ],
                                })}
                            >
                                <Plus size={14} /> Add Feature Card
                            </button>
                        </div>
                        <div className="row g-2">
                            {(Array.isArray(cms.curriculum_features) && cms.curriculum_features.length > 0 ? cms.curriculum_features : DEFAULT_CURRICULUM_FEATURES).map((feat, idx) => (
                                <div key={idx} className="col-md-6">
                                    <div className="border rounded-3 p-2 bg-light">
                                        <div className="d-flex justify-content-between align-items-center mb-1">
                                            <span className="small fw-bold text-muted">Card #{idx + 1}</span>
                                            <button
                                                type="button"
                                                className="btn btn-link text-danger p-0 btn-sm"
                                                onClick={() => {
                                                    const current = Array.isArray(cms.curriculum_features) ? [...cms.curriculum_features] : [...DEFAULT_CURRICULUM_FEATURES];
                                                    current.splice(idx, 1);
                                                    setCms({ ...cms, curriculum_features: current });
                                                }}
                                            >
                                                <Trash2 size={14} />
                                            </button>
                                        </div>
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Feature Title"
                                            value={feat.title || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.curriculum_features) ? [...cms.curriculum_features] : [...DEFAULT_CURRICULUM_FEATURES];
                                                current[idx] = { ...current[idx], title: e.target.value };
                                                setCms({ ...cms, curriculum_features: current });
                                            }}
                                        />
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Image URL"
                                            value={feat.image || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.curriculum_features) ? [...cms.curriculum_features] : [...DEFAULT_CURRICULUM_FEATURES];
                                                current[idx] = { ...current[idx], image: e.target.value };
                                                setCms({ ...cms, curriculum_features: current });
                                            }}
                                        />
                                        <textarea
                                            rows={2}
                                            className="form-control form-control-sm"
                                            placeholder="Feature Description"
                                            value={feat.desc || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.curriculum_features) ? [...cms.curriculum_features] : [...DEFAULT_CURRICULUM_FEATURES];
                                                current[idx] = { ...current[idx], desc: e.target.value };
                                                setCms({ ...cms, curriculum_features: current });
                                            }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Dynamic Why Choose Cards */}
                    <div className="col-12 mt-3">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <label className="form-label text-dark small fw-bold mb-0">WHY CHOOSE CARDS (TITLE &amp; OPTIONAL IMAGE URL)</label>
                            <button
                                type="button"
                                className="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                                onClick={() => setCms({
                                    ...cms,
                                    why_choose_items: [
                                        ...(Array.isArray(cms.why_choose_items) ? cms.why_choose_items : DEFAULT_WHY_CHOOSE),
                                        { title: 'New Highlight', image: '' },
                                    ],
                                })}
                            >
                                <Plus size={14} /> Add Why Choose Card
                            </button>
                        </div>
                        <div className="row g-2">
                            {(Array.isArray(cms.why_choose_items) && cms.why_choose_items.length > 0 ? cms.why_choose_items : DEFAULT_WHY_CHOOSE).map((item, idx) => (
                                <div key={idx} className="col-md-4">
                                    <div className="border rounded-3 p-2 bg-light">
                                        <div className="d-flex justify-content-between align-items-center mb-1">
                                            <span className="small fw-bold text-muted">Item #{idx + 1}</span>
                                            <button
                                                type="button"
                                                className="btn btn-link text-danger p-0 btn-sm"
                                                onClick={() => {
                                                    const current = Array.isArray(cms.why_choose_items) ? [...cms.why_choose_items] : [...DEFAULT_WHY_CHOOSE];
                                                    current.splice(idx, 1);
                                                    setCms({ ...cms, why_choose_items: current });
                                                }}
                                            >
                                                <Trash2 size={14} />
                                            </button>
                                        </div>
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Title"
                                            value={item.title || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.why_choose_items) ? [...cms.why_choose_items] : [...DEFAULT_WHY_CHOOSE];
                                                current[idx] = { ...current[idx], title: e.target.value };
                                                setCms({ ...cms, why_choose_items: current });
                                            }}
                                        />
                                        <input
                                            type="text"
                                            className="form-control form-control-sm"
                                            placeholder="Image URL (optional)"
                                            value={item.image || ''}
                                            onChange={(e) => {
                                                const current = Array.isArray(cms.why_choose_items) ? [...cms.why_choose_items] : [...DEFAULT_WHY_CHOOSE];
                                                current[idx] = { ...current[idx], image: e.target.value };
                                                setCms({ ...cms, why_choose_items: current });
                                            }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Dynamic News & Blog Cards */}
                    <div className="col-12 mt-3">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <label className="form-label text-dark small fw-bold mb-0">NEWS &amp; BLOG CARDS (CATEGORY, TITLE, IMAGE URL &amp; DESCRIPTION)</label>
                            <button
                                type="button"
                                className="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                                onClick={() => setCms({
                                    ...cms,
                                    news_items: [
                                        ...(Array.isArray(cms.news_items) ? cms.news_items : []),
                                        { category: 'Education', title: 'New Headline', desc: 'News summary...', image: '' },
                                    ],
                                })}
                            >
                                <Plus size={14} /> Add News Card
                            </button>
                        </div>
                        <div className="row g-2">
                            {(Array.isArray(cms.news_items) ? cms.news_items : []).map((n, idx) => (
                                <div key={idx} className="col-md-4">
                                    <div className="border rounded-3 p-2 bg-light">
                                        <div className="d-flex justify-content-between align-items-center mb-1">
                                            <span className="small fw-bold text-muted">News #{idx + 1}</span>
                                            <button
                                                type="button"
                                                className="btn btn-link text-danger p-0 btn-sm"
                                                onClick={() => {
                                                    const current = [...(cms.news_items || [])];
                                                    current.splice(idx, 1);
                                                    setCms({ ...cms, news_items: current });
                                                }}
                                            >
                                                <Trash2 size={14} />
                                            </button>
                                        </div>
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Category (e.g. Education)"
                                            value={n.category || ''}
                                            onChange={(e) => {
                                                const current = [...(cms.news_items || [])];
                                                current[idx] = { ...n, category: e.target.value };
                                                setCms({ ...cms, news_items: current });
                                            }}
                                        />
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Headline Title"
                                            value={n.title || ''}
                                            onChange={(e) => {
                                                const current = [...(cms.news_items || [])];
                                                current[idx] = { ...n, title: e.target.value };
                                                setCms({ ...cms, news_items: current });
                                            }}
                                        />
                                        <input
                                            type="text"
                                            className="form-control form-control-sm mb-1"
                                            placeholder="Image URL (optional)"
                                            value={n.image || ''}
                                            onChange={(e) => {
                                                const current = [...(cms.news_items || [])];
                                                current[idx] = { ...n, image: e.target.value };
                                                setCms({ ...cms, news_items: current });
                                            }}
                                        />
                                        <textarea
                                            rows={2}
                                            className="form-control form-control-sm"
                                            placeholder="Description"
                                            value={n.desc || ''}
                                            onChange={(e) => {
                                                const current = [...(cms.news_items || [])];
                                                current[idx] = { ...n, desc: e.target.value };
                                                setCms({ ...cms, news_items: current });
                                            }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                        </>
                    )}

                    {websiteTheme === 'theme2' && (
                        <>
                            <div className="col-md-6">
                                <label className="form-label text-muted small fw-bold">WELCOME / ABOUT PHOTO URL</label>
                                <input
                                    type="text"
                                    className="form-control form-control-sm"
                                    placeholder="/images/theme2/campus-1.webp"
                                    value={cms.about_image || ''}
                                    onChange={(e) => setCms({ ...cms, about_image: e.target.value })}
                                />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label text-muted small fw-bold">SCHOOL EVENTS (One per line: Event Title | Status)</label>
                                <textarea
                                    rows={2}
                                    className="form-control form-control-sm"
                                    value={cms.theme2_events || ''}
                                    onChange={(e) => setCms({ ...cms, theme2_events: e.target.value })}
                                />
                            </div>
                            <div className="col-12 mt-2">
                                <div className="d-flex justify-content-between align-items-center mb-2">
                                    <label className="form-label text-dark small fw-bold mb-0">ACADEMIC STAGES (01..04 — AGE, TITLE, TAGLINE &amp; IMAGE)</label>
                                    <button
                                        type="button"
                                        className="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                                        onClick={() => setCms({
                                            ...cms,
                                            theme2_stages: [
                                                ...(Array.isArray(cms.theme2_stages) ? cms.theme2_stages : []),
                                                { num: String((cms.theme2_stages?.length || 0) + 1).padStart(2, '0'), age: 'GRADES', title: 'New Stage', tagline: 'TAGLINE', desc: '', image: '/images/theme2/campus-2.webp' },
                                            ],
                                        })}
                                    >
                                        <Plus size={14} /> Add Stage
                                    </button>
                                </div>
                                <div className="row g-2">
                                    {(Array.isArray(cms.theme2_stages) ? cms.theme2_stages : []).map((st, idx) => (
                                        <div key={idx} className="col-md-6">
                                            <div className="border rounded-3 p-2 bg-light">
                                                <div className="d-flex justify-content-between align-items-center mb-1">
                                                    <span className="small fw-bold text-muted">Stage #{idx + 1}</span>
                                                    <button
                                                        type="button"
                                                        className="btn btn-link text-danger p-0 btn-sm"
                                                        onClick={() => {
                                                            const current = [...(cms.theme2_stages || [])];
                                                            current.splice(idx, 1);
                                                            setCms({ ...cms, theme2_stages: current });
                                                        }}
                                                    >
                                                        <Trash2 size={14} />
                                                    </button>
                                                </div>
                                                <div className="row g-1">
                                                    <div className="col-4">
                                                        <input
                                                            type="text"
                                                            className="form-control form-control-sm"
                                                            placeholder="Age/Grades"
                                                            value={st.age || ''}
                                                            onChange={(e) => {
                                                                const current = [...(cms.theme2_stages || [])];
                                                                current[idx] = { ...st, age: e.target.value };
                                                                setCms({ ...cms, theme2_stages: current });
                                                            }}
                                                        />
                                                    </div>
                                                    <div className="col-8">
                                                        <input
                                                            type="text"
                                                            className="form-control form-control-sm"
                                                            placeholder="Stage Title"
                                                            value={st.title || ''}
                                                            onChange={(e) => {
                                                                const current = [...(cms.theme2_stages || [])];
                                                                current[idx] = { ...st, title: e.target.value };
                                                                setCms({ ...cms, theme2_stages: current });
                                                            }}
                                                        />
                                                    </div>
                                                    <div className="col-6">
                                                        <input
                                                            type="text"
                                                            className="form-control form-control-sm"
                                                            placeholder="Tagline"
                                                            value={st.tagline || ''}
                                                            onChange={(e) => {
                                                                const current = [...(cms.theme2_stages || [])];
                                                                current[idx] = { ...st, tagline: e.target.value };
                                                                setCms({ ...cms, theme2_stages: current });
                                                            }}
                                                        />
                                                    </div>
                                                    <div className="col-6">
                                                        <input
                                                            type="text"
                                                            className="form-control form-control-sm"
                                                            placeholder="Image URL"
                                                            value={st.image || ''}
                                                            onChange={(e) => {
                                                                const current = [...(cms.theme2_stages || [])];
                                                                current[idx] = { ...st, image: e.target.value };
                                                                setCms({ ...cms, theme2_stages: current });
                                                            }}
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </>
                    )}

                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">PARENT TESTIMONIAL (Name &amp; Quote)</label>
                        <div className="d-flex gap-2">
                            <input
                                type="text"
                                className="form-control form-control-sm"
                                style={{ width: '35%' }}
                                placeholder="Parent Name"
                                value={cms.testimonial_1_name || ''}
                                onChange={(e) => setCms({ ...cms, testimonial_1_name: e.target.value })}
                            />
                            <input
                                type="text"
                                className="form-control form-control-sm"
                                placeholder="Testimonial text..."
                                value={cms.testimonial_1_text || ''}
                                onChange={(e) => setCms({ ...cms, testimonial_1_text: e.target.value })}
                            />
                        </div>
                    </div>
                </div>

                <div className="mt-3">
                    <button type="submit" disabled={savingCms} className="btn btn-primary btn-sm">
                        <Save size={14} /> {savingCms ? 'Saving Website CMS...' : 'Save Website Theme & CMS'}
                    </button>
                </div>
            </form>
        </div>
    );
}

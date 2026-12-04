import React, { useEffect, useState } from 'react';
import StudentParentPortalSection from '../../../components/public/StudentParentPortalSection';
import { Link } from 'react-router-dom';
import {
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    Award,
    Bell,
    BookOpen,
    Building2,
    Calendar,
    Compass,
    CreditCard,
    FileText,
    Heart,
    Mail,
    MapPin,
    Menu,
    Phone,
    Search,
    Sparkles,
    User,
    UserPlus,
    Users,
    X,
} from 'lucide-react';
import ThemeTwoSubPages from './ThemeTwoSubPages';

export default function ThemeTwoInternational({ school, cms, notices, homeworks = [], news = [], classes, EnquiryBox, initialPage = 'home', onNavigatePage }) {
    const [activePage, setActivePage] = useState(initialPage || 'home');
    const [menuOpen, setMenuOpen] = useState(false);
    const [expandedLeader, setExpandedLeader] = useState(null);

    useEffect(() => {
        setActivePage(initialPage || 'home');
    }, [initialPage]);

    useEffect(() => {
        if (!document.getElementById('bomis-theme2-fonts')) {
            const link = document.createElement('link');
            link.id = 'bomis-theme2-fonts';
            link.rel = 'stylesheet';
            link.href = 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap';
            document.head.appendChild(link);
        }
    }, []);

    const goPage = (page) => {
        setActivePage(page);
        setMenuOpen(false);
        if (typeof onNavigatePage === 'function') {
            onNavigatePage(page);
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    const maroon = '#7b1f24';
    const maroonDark = '#4c1117';
    const gold = '#c79b52';
    const ivory = '#f7f3eb';
    const cream = '#eee7da';
    const footerBg = '#241d1b';
    const serif = { fontFamily: "'Playfair Display', Georgia, serif" };
    const sans = { fontFamily: "'Plus Jakarta Sans', Inter, system-ui, sans-serif" };

    const heroTitle = cms.hero_title || 'Open Minds today. Extraordinary possibilities tomorrow.';
    const heroSubtitle = cms.hero_subtitle || `${school.school_name} — Learning with purpose. Growing with confidence.`;
    const aboutDesc = cms.about_description || `${school.school_name} nurtures intellectual curiosity, strong moral character, and lifelong confidence in a warm, structured academic environment.`;

    const defaultStages = [
        { num: '01', age: 'AGES 3-5', title: 'Early Years', tagline: 'JOY, WONDER & DISCOVERY', desc: 'Sensory play, foundational literacy, curiosity, and joyful discovery.', image: '/images/theme2/campus-2.webp' },
        { num: '02', age: 'GRADES I-V', title: 'Primary School', tagline: 'FOUNDATIONS FOR LIFE', desc: 'Conceptual numeracy, reading fluency, project inquiry, and arts.', image: '/images/theme2/campus-3.webp' },
        { num: '03', age: 'GRADES VI-VIII', title: 'Middle School', tagline: 'THINKING INDEPENDENTLY', desc: 'Analytical thinking across sciences, humanities, coding, and leadership.', image: '/images/theme2/campus-4.webp' },
        { num: '04', age: 'GRADES IX-XII', title: 'Senior School', tagline: 'READY FOR WHAT COMES NEXT', desc: 'Board mastery, career readiness, laboratories, and holistic mentoring.', image: '/images/theme2/campus-5.webp' },
    ];
    const stages = Array.isArray(cms.theme2_stages) && cms.theme2_stages.length > 0
        ? cms.theme2_stages.map((st, idx) => ({
            ...defaultStages[idx % defaultStages.length],
            num: st?.num || String(idx + 1).padStart(2, '0'),
            age: st?.age || defaultStages[idx % defaultStages.length].age,
            title: st?.title || defaultStages[idx % defaultStages.length].title,
            tagline: st?.tagline || defaultStages[idx % defaultStages.length].tagline,
            desc: st?.desc || defaultStages[idx % defaultStages.length].desc,
            image: st?.image || defaultStages[idx % defaultStages.length].image,
        }))
        : defaultStages;

    const pillars = [
        { title: 'Academic depth', desc: 'Structured conceptual clarity across all subjects.', icon: BookOpen },
        { title: 'Character & values', desc: 'Integrity, empathy, respect, and civic responsibility.', icon: Compass },
        { title: 'Future-ready learning', desc: 'STEM integration, digital fluency, and collaboration.', icon: Sparkles },
        { title: 'Parent partnership', desc: 'Open communication and shared student progress.', icon: Users },
    ];

    const leaders = [
        {
            name: cms.leader_1_name || 'Principal',
            role: cms.leader_1_role || 'PRINCIPAL',
            quote: 'Learning should make children confident, curious, capable, and kind.',
            msg: cms.leader_1_msg || `At ${school.school_name}, every child's uniqueness is recognised, nurtured, and treasured. Students receive meaningful technological exposure while staying connected to values, morals, and cultural legacy.`,
        },
        {
            name: cms.leader_2_name || 'Managing Director',
            role: cms.leader_2_role || 'MANAGING DIRECTOR',
            quote: 'Education should awaken possibility and prepare young people to lead with purpose.',
            msg: cms.leader_2_msg || `Our responsibility is to create a learning environment that combines academic rigour with character, creativity, and future readiness at ${school.school_name}.`,
        },
        {
            name: 'Trustee',
            role: 'TRUSTEE & FOUNDER',
            quote: 'Transforming ordinary lives into extraordinary ones through values, leadership, and character building.',
            msg: `${school.school_name} is committed to empowering students with holistic education, strong moral foundations, and lifelong curiosity.`,
        },
    ];

    const galleryPhotos = [
        { title: 'Campus & Classrooms', image: '/images/theme2/campus-1.webp' },
        { title: 'Science & Robotics Lab', image: '/images/theme2/gallery-1.webp' },
        { title: 'Annual Sports Day', image: '/images/theme2/gallery-2.webp' },
        { title: 'Cultural Celebrations', image: '/images/theme2/gallery-4.webp' },
        { title: 'Library & Reading', image: '/images/theme2/campus-3.webp' },
        { title: 'Art & Craft Studio', image: '/images/theme2/campus-4.webp' },
    ];

    const navItems = [
        { key: 'home', label: 'Home' },
        { key: 'about', label: 'About' },
        { key: 'academics', label: 'Academics' },
        { key: 'homework', label: 'Homework' },
        { key: 'campus-life', label: 'Campus life' },
        { key: 'admissions', label: 'Admissions' },
        { key: 'news', label: 'News' },
        { key: 'articles', label: 'Articles' },
        { key: 'gallery', label: 'Gallery' },
        { key: 'contact', label: 'Contact' },
    ];

    return (
        <div className="bomis-site" style={{ ...sans, backgroundColor: '#fff', color: '#20201e' }}>
            <style>{`
                .bomis-wrap {
                    width: 100%;
                    padding-left: clamp(16px, 7.5vw, 144px);
                    padding-right: clamp(16px, 7.5vw, 144px);
                    margin-left: auto;
                    margin-right: auto;
                }
                .bomis-site h2 {
                    font-size: clamp(2.65rem, 4.5vw, 4.45rem) !important;
                    line-height: 1.06;
                }
                .bomis-circle {
                    border-radius: 50% !important;
                    width: 40px !important;
                    height: 40px !important;
                    padding: 0 !important;
                }
                .bomis-pill {
                    border-radius: 9999px !important;
                }
            `}</style>
            {/* Top Utility Bar */}
            <div className="text-white px-3" style={{ backgroundColor: maroonDark, fontSize: '11px', letterSpacing: '0.85px' }}>
                <div className="bomis-wrap d-flex flex-wrap justify-content-between align-items-center gap-2" style={{ minHeight: '36px' }}>
                    <div className="text-uppercase fw-medium opacity-90">
                        ADMISSIONS OPEN FOR THE {school.session_name} ACADEMIC SESSION
                    </div>
                    <div className="d-flex flex-wrap align-items-center gap-4 text-uppercase fw-medium">
                        {school.phone && (
                            <a href={`tel:${school.phone}`} className="text-white text-decoration-none opacity-90">
                                CALL {school.phone}
                            </a>
                        )}
                        {school.email && (
                            <a href={`mailto:${school.email}`} className="text-white text-decoration-none d-none d-sm-inline opacity-90">
                                EMAIL
                            </a>
                        )}
                        <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="text-white text-decoration-none opacity-90">
                            ERP LOGIN
                        </Link>
                    </div>
                </div>
            </div>

            {/* Site Header */}
            <header className="sticky-top bg-white" style={{ borderBottom: '1px solid rgba(123, 31, 36, 0.1)', zIndex: 20 }}>
                <nav style={{ minHeight: '80px', display: 'flex', alignItems: 'center' }}>
                    <div className="bomis-wrap d-flex align-items-center justify-content-between gap-3">
                        <button type="button" onClick={() => goPage('home')} className="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2 text-start">
                            {school.logo && <img src={school.logo} alt={school.school_name} style={{ height: 64, maxWidth: 210, objectFit: 'contain' }} />}
                            {!school.logo && (
                                <div className="fw-bold lh-sm" style={{ ...serif, fontSize: '21px', color: maroon }}>{school.school_name}</div>
                            )}
                        </button>

                        {/* Desktop Nav (right-aligned next to Search & Apply) */}
                        <div className="d-none d-xl-flex align-items-center gap-3 ms-auto me-2" style={{ fontSize: '13.5px', fontWeight: 500 }}>
                            {navItems.map((it) => (
                                <button
                                    key={it.key}
                                    type="button"
                                    onClick={() => goPage(it.key)}
                                    className="btn btn-link text-decoration-none px-1 py-1"
                                    style={activePage === it.key ? { color: maroon, fontWeight: 700, fontSize: '13.5px' } : { color: '#1f2937', fontWeight: 500, fontSize: '13.5px' }}
                                >
                                    {it.label}
                                </button>
                            ))}
                        </div>

                        <div className="d-none d-xl-flex align-items-center gap-2">
                            <button
                                type="button"
                                onClick={() => goPage('news')}
                                className="btn btn-sm bomis-circle rounded-circle d-flex align-items-center justify-content-center border shadow-sm"
                                style={{ color: '#374151', backgroundColor: '#fff', borderRadius: '50%' }}
                                aria-label="Search updates"
                            >
                                <Search size={16} />
                            </button>
                            <button
                                type="button"
                                onClick={() => goPage('admissions')}
                                className="btn bomis-pill rounded-pill text-white fw-bold text-uppercase border-0"
                                style={{
                                    backgroundColor: maroon,
                                    borderRadius: '9999px',
                                    padding: '10px 26px',
                                    fontSize: '11.5px',
                                    letterSpacing: '0.8px',
                                }}
                            >
                                APPLY NOW
                            </button>
                        </div>

                        <button className="btn btn-sm d-xl-none border" type="button" onClick={() => setMenuOpen(!menuOpen)}>
                            {menuOpen ? <X size={22} /> : <Menu size={22} />}
                        </button>
                    </div>

                    {menuOpen && (
                        <div className="bomis-wrap d-xl-none pt-2 pb-3 border-top mt-2">
                            <div className="d-flex flex-column gap-1 small fw-semibold">
                                {navItems.map((it) => (
                                    <button
                                        key={it.key}
                                        type="button"
                                        onClick={() => goPage(it.key)}
                                        className="btn btn-link text-start text-decoration-none px-2 py-1"
                                        style={{ color: activePage === it.key ? maroon : '#20201e' }}
                                    >
                                        {it.label}
                                    </button>
                                ))}
                                <button
                                    type="button"
                                    onClick={() => goPage('admissions')}
                                    className="btn btn-sm text-white mt-2 fw-semibold rounded-pill"
                                    style={{ backgroundColor: maroon }}
                                >
                                    APPLY NOW
                                </button>
                            </div>
                        </div>
                    )}
                </nav>
            </header>

            {/* HOME PAGE */}
            {activePage === 'home' && (
                <>
                    {/* Hero with Local Campus Banner */}
                    <section
                        className="position-relative text-white d-flex align-items-center"
                        style={{
                            minHeight: '78vh',
                            padding: '64px 0',
                            backgroundImage: `linear-gradient(90deg, rgba(36,10,12,0.72) 0%, rgba(44,12,15,0.48) 42%, rgba(28,8,10,0.12) 74%, rgba(28,8,10,0.04) 100%), url('/images/theme2/hero.webp')`,
                            backgroundSize: 'cover',
                            backgroundPosition: 'center right',
                        }}
                    >
                        <div className="bomis-wrap position-relative" style={{ zIndex: 2 }}>
                            <div style={{ maxWidth: '680px' }}>
                                <div className="text-uppercase fw-semibold mb-3" style={{ ...sans, color: '#e5c589', fontSize: '10.5px', letterSpacing: '2.2px' }}>
                                    {school.school_name}{school.address ? ` • ${school.address}` : ''}
                                </div>
                                {(() => {
                                    const raw = (cms.hero_title || '').trim();
                                    if (!raw || raw.toLowerCase().includes('open minds today')) {
                                        return (
                                            <h1 className="mb-4" style={{ ...serif, fontSize: 'clamp(48px, 5.4vw, 84px)', fontWeight: 500, lineHeight: 1.0, letterSpacing: '-0.02em' }}>
                                                Open Minds today.
                                                <br />
                                                <em style={{ color: '#e8cc8f', fontStyle: 'italic', fontWeight: 500 }}>Extraordinary</em>
                                                <br />
                                                <em style={{ color: '#e8cc8f', fontStyle: 'italic', fontWeight: 500 }}>possibilities</em>
                                                <br />
                                                tomorrow.
                                            </h1>
                                        );
                                    }
                                    const words = raw.split(/\s+/);
                                    if (words.length <= 2) {
                                        return (
                                            <h1 className="mb-4" style={{ ...serif, fontSize: 'clamp(48px, 5.4vw, 84px)', fontWeight: 500, lineHeight: 1.0, letterSpacing: '-0.02em' }}>
                                                {words[0]}
                                                {words[1] && (
                                                    <>
                                                        <br />
                                                        <em style={{ color: '#e8cc8f', fontStyle: 'italic', fontWeight: 500 }}>{words[1]}</em>
                                                    </>
                                                )}
                                            </h1>
                                        );
                                    }
                                    const firstLine = words.slice(0, Math.ceil(words.length / 3)).join(' ');
                                    const midLine = words.slice(Math.ceil(words.length / 3), Math.max(Math.ceil(words.length / 3) + 1, words.length - 1)).join(' ');
                                    const lastLine = words.slice(Math.max(Math.ceil(words.length / 3) + 1, words.length - 1)).join(' ');
                                    return (
                                        <h1 className="mb-4" style={{ ...serif, fontSize: 'clamp(48px, 5.4vw, 84px)', fontWeight: 500, lineHeight: 1.0, letterSpacing: '-0.02em' }}>
                                            {firstLine}
                                            <br />
                                            <em style={{ color: '#e8cc8f', fontStyle: 'italic', fontWeight: 500 }}>{midLine}</em>
                                            {lastLine && (
                                                <>
                                                    <br />
                                                    {lastLine}
                                                </>
                                            )}
                                        </h1>
                                    );
                                })()}
                                <p className="mb-4" style={{ ...serif, fontSize: '19px', fontWeight: 400, color: 'rgba(255,255,255,0.92)', maxWidth: '540px', lineHeight: 1.55 }}>
                                    {cms.hero_subtitle || 'A purposeful learning journey that helps every child grow in knowledge, character, confidence, and curiosity.'}
                                </p>
                                <div className="d-flex flex-wrap align-items-center gap-4 pt-2">
                                    <button
                                        type="button"
                                        onClick={() => goPage('about')}
                                        className="btn bomis-pill bg-white fw-bold text-uppercase border-0 shadow-sm"
                                        style={{
                                            ...sans,
                                            color: '#20201e',
                                            borderRadius: '9999px',
                                            padding: '13px 30px',
                                            fontSize: '11px',
                                            letterSpacing: '1.2px',
                                        }}
                                    >
                                        EXPLORE OUR SCHOOL
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => goPage('admissions')}
                                        className="btn btn-link text-white text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                                        style={{ ...sans, fontSize: '11px', letterSpacing: '1.2px' }}
                                    >
                                        <span>ADMISSIONS {school.session_name}</span>
                                        <ArrowRight size={14} />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            onClick={() => window.scrollBy({ top: 620, behavior: 'smooth' })}
                            className="btn btn-sm position-absolute d-none d-md-inline-flex align-items-center gap-2 text-white text-uppercase"
                            style={{
                                ...sans,
                                right: '32px',
                                bottom: '24px',
                                backgroundColor: 'rgba(20, 12, 10, 0.45)',
                                backdropFilter: 'blur(6px)',
                                border: '1px solid rgba(255,255,255,0.22)',
                                borderRadius: '999px',
                                padding: '8px 16px',
                                fontSize: '10px',
                                letterSpacing: '1.3px',
                            }}
                        >
                            <span>SCROLL TO DISCOVER</span>
                            <span
                                className="d-inline-flex align-items-center justify-content-center rounded-circle"
                                style={{ width: 20, height: 20, border: '1px solid rgba(255,255,255,0.45)' }}
                            >
                                <ArrowDown size={11} />
                            </span>
                        </button>
                    </section>

                    {/* Floating 4-Card Quick Action Strip */}
                    <section style={{ backgroundColor: ivory, paddingBottom: '20px' }}>
                        <div className="bomis-wrap" style={{ marginTop: '-38px', position: 'relative', zIndex: 5 }}>
                            <div className="row g-3">
                                <div className="col-sm-6 col-lg-3">
                                    <button
                                        type="button"
                                        onClick={() => goPage('admissions')}
                                        className="w-100 bg-white border-0 shadow-sm d-flex align-items-center justify-content-between text-start"
                                        style={{ borderRadius: '14px', padding: '16px 20px' }}
                                    >
                                        <span className="d-flex align-items-center gap-3">
                                            <span className="rounded-circle d-inline-flex align-items-center justify-content-center" style={{ width: 38, height: 38, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <UserPlus size={17} />
                                            </span>
                                            <span className="fw-semibold" style={{ fontSize: '13.5px', color: '#20201e' }}>Apply for admission</span>
                                        </span>
                                        <ArrowUpRight size={15} color="#6b7280" />
                                    </button>
                                </div>
                                <div className="col-sm-6 col-lg-3">
                                    <Link
                                        to={`/school?school_code=${encodeURIComponent(school.school_code)}`}
                                        className="w-100 bg-white text-decoration-none shadow-sm d-flex align-items-center justify-content-between"
                                        style={{ borderRadius: '14px', padding: '16px 20px' }}
                                    >
                                        <span className="d-flex align-items-center gap-3">
                                            <span className="rounded-circle d-inline-flex align-items-center justify-content-center" style={{ width: 38, height: 38, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <CreditCard size={17} />
                                            </span>
                                            <span className="fw-semibold" style={{ fontSize: '13.5px', color: '#20201e' }}>Pay school fees</span>
                                        </span>
                                        <ArrowUpRight size={15} color="#6b7280" />
                                    </Link>
                                </div>
                                <div className="col-sm-6 col-lg-3">
                                    <Link
                                        to={`/school?school_code=${encodeURIComponent(school.school_code)}`}
                                        className="w-100 bg-white text-decoration-none shadow-sm d-flex align-items-center justify-content-between"
                                        style={{ borderRadius: '14px', padding: '16px 20px' }}
                                    >
                                        <span className="d-flex align-items-center gap-3">
                                            <span className="rounded-circle d-inline-flex align-items-center justify-content-center" style={{ width: 38, height: 38, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <User size={17} />
                                            </span>
                                            <span className="fw-semibold" style={{ fontSize: '13.5px', color: '#20201e' }}>Parent login</span>
                                        </span>
                                        <ArrowUpRight size={15} color="#6b7280" />
                                    </Link>
                                </div>
                                <div className="col-sm-6 col-lg-3">
                                    <button
                                        type="button"
                                        onClick={() => goPage('news')}
                                        className="w-100 bg-white border-0 shadow-sm d-flex align-items-center justify-content-between text-start"
                                        style={{ borderRadius: '14px', padding: '16px 20px' }}
                                    >
                                        <span className="d-flex align-items-center gap-3">
                                            <span className="rounded-circle d-inline-flex align-items-center justify-content-center" style={{ width: 38, height: 38, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <Bell size={17} />
                                            </span>
                                            <span className="fw-semibold" style={{ fontSize: '13.5px', color: '#20201e' }}>Latest notices</span>
                                        </span>
                                        <ArrowUpRight size={15} color="#6b7280" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Student & Parent Corner: Dynamic Homework, Notifications & News */}
                    <StudentParentPortalSection
                        accentColor={maroon}
                        homeworks={homeworks}
                        notices={notices}
                        news={news}
                        classes={classes}
                    />

                    {/* News, events and notices in one place */}
                    <section className="py-5" style={{ backgroundColor: ivory }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-4 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: maroon, fontSize: '10.5px', letterSpacing: '1.6px' }}>LATEST SCHOOL UPDATES</div>
                                    <h2 className="mb-0" style={{ ...serif, fontSize: 'clamp(30px, 3.2vw, 44px)', fontWeight: 500, lineHeight: 1.1 }}>
                                        News, events and notices
                                        <br />
                                        <em style={{ color: maroon, fontStyle: 'italic' }}>in one place.</em>
                                    </h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="text-muted small mb-2" style={{ lineHeight: 1.65 }}>
                                        Quick access to recent announcements, upcoming programmes and important circulars from {school.school_name}.
                                    </p>
                                    <button
                                        type="button"
                                        onClick={() => goPage('news')}
                                        className="btn btn-link text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                                        style={{ color: maroon, fontSize: '11px', letterSpacing: '1px', borderBottom: `1px solid ${maroon}`, borderRadius: 0, paddingBottom: '3px' }}
                                    >
                                        <span>VIEW ALL UPDATES</span>
                                        <ArrowRight size={13} />
                                    </button>
                                </div>
                            </div>

                            <div className="row g-4">
                                <div className="col-md-4">
                                    <div className="bg-white h-100 shadow-sm" style={{ borderRadius: '18px', padding: '28px', border: '1px solid #ece5d8' }}>
                                        <div className="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                                            <span className="rounded-3 d-inline-flex align-items-center justify-content-center" style={{ width: 42, height: 42, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <FileText size={18} />
                                            </span>
                                            <div>
                                                <div className="text-uppercase fw-bold" style={{ fontSize: '9.5px', letterSpacing: '1.2px', color: maroon }}>SCHOOL INFORMATION</div>
                                                <h5 className="mb-0" style={{ ...serif, fontSize: '21px' }}>Latest news</h5>
                                            </div>
                                        </div>
                                        {(notices.length > 0 ? notices.slice(0, 3) : [
                                            { id: 'd1', title: `Admissions Open for Session ${school.session_name}`, created_at: '2026-07-30' },
                                            { id: 'd2', title: 'Annual Academic & Science Showcase', created_at: '2026-06-15' },
                                        ]).map((n) => (
                                            <div key={n.id} className="py-2 border-bottom">
                                                <div className="fw-semibold" style={{ fontSize: '13px', color: '#20201e' }}>{n.title}</div>
                                                <div className="text-muted" style={{ fontSize: '11.5px' }}>{String(n.created_at || '').slice(0, 10)}</div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                                <div className="col-md-4">
                                    <div className="bg-white h-100 shadow-sm" style={{ borderRadius: '18px', padding: '28px', border: '1px solid #ece5d8' }}>
                                        <div className="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                                            <span className="rounded-3 d-inline-flex align-items-center justify-content-center" style={{ width: 42, height: 42, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <Calendar size={18} />
                                            </span>
                                            <div>
                                                <div className="text-uppercase fw-bold" style={{ fontSize: '9.5px', letterSpacing: '1.2px', color: maroon }}>SCHOOL INFORMATION</div>
                                                <h5 className="mb-0" style={{ ...serif, fontSize: '21px' }}>School events</h5>
                                            </div>
                                        </div>
                                        {(cms.theme2_events || 'ACADEMIC EXPO 2026 | UPCOMING\nINVESTITURE CEREMONY 2026 | COMPLETED').split('\n').filter(Boolean).map((line, idx) => {
                                            const [evTitle, evStatus] = line.split('|').map((s) => s.trim());
                                            return (
                                                <div key={idx} className="py-2 border-bottom">
                                                    <div className="fw-semibold mb-1" style={{ fontSize: '13px', color: '#20201e' }}>{evTitle}</div>
                                                    <span className="badge rounded-pill" style={{ backgroundColor: '#fdf3dc', color: maroon, fontSize: '10px' }}>
                                                        {evStatus || 'EVENT'}
                                                    </span>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                                <div className="col-md-4">
                                    <div className="bg-white h-100 shadow-sm" style={{ borderRadius: '18px', padding: '28px', border: '1px solid #ece5d8' }}>
                                        <div className="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                                            <span className="rounded-3 d-inline-flex align-items-center justify-content-center" style={{ width: 42, height: 42, backgroundColor: '#fdf3dc', color: maroon }}>
                                                <Bell size={18} />
                                            </span>
                                            <div>
                                                <div className="text-uppercase fw-bold" style={{ fontSize: '9.5px', letterSpacing: '1.2px', color: maroon }}>SCHOOL INFORMATION</div>
                                                <h5 className="mb-0" style={{ ...serif, fontSize: '21px' }}>Notice board</h5>
                                            </div>
                                        </div>
                                        {notices.length > 0 ? notices.slice(0, 3).map((n) => (
                                            <div key={n.id} className="py-2 border-bottom">
                                                <div className="fw-semibold" style={{ fontSize: '13px' }}>{n.title}</div>
                                                <div className="text-muted" style={{ fontSize: '11.5px' }}>{String(n.created_at || '').slice(0, 10)}</div>
                                            </div>
                                        )) : (
                                            <div className="text-muted small py-2">No published items at present.</div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Welcome / About Card */}
                    <section className="py-5" style={{ backgroundColor: '#fff' }}>
                        <div className="bomis-wrap">
                            <div className="bg-white shadow-sm overflow-hidden" style={{ borderRadius: '22px', border: '1px solid #ece5d8' }}>
                                <div className="row g-0 align-items-stretch">
                                    <div className="col-lg-5">
                                        <img
                                            src={cms.about_image || '/images/theme2/campus-1.webp'}
                                            alt={school.school_name}
                                            className="w-100 h-100"
                                            style={{ minHeight: '380px', objectFit: 'cover' }}
                                        />
                                    </div>
                                    <div className="col-lg-7 d-flex flex-column justify-content-center" style={{ padding: '40px 44px' }}>
                                        <div className="text-uppercase fw-bold mb-2" style={{ color: maroon, fontSize: '10.5px', letterSpacing: '1.8px' }}>
                                            WELCOME TO {school.school_name}
                                        </div>
                                        <h2 className="mb-3" style={{ ...serif, fontSize: 'clamp(30px, 3.1vw, 42px)', fontWeight: 500, lineHeight: 1.12 }}>
                                            {cms.about_title || 'Learning with purpose.'}
                                            <br />
                                            <em style={{ color: maroon, fontStyle: 'italic' }}>Growing with confidence.</em>
                                        </h2>
                                        <p className="text-secondary mb-3" style={{ fontSize: '14px', lineHeight: 1.75 }}>
                                            {aboutDesc}
                                        </p>
                                        <p className="text-secondary mb-4" style={{ fontSize: '14px', lineHeight: 1.75 }}>
                                            Our learning environment brings together academic depth, thoughtful teaching, meaningful activities, and a strong partnership with families.
                                        </p>
                                        <div className="d-flex flex-wrap gap-2 mb-4">
                                            <span className="badge rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-medium" style={{ backgroundColor: '#fdf3dc', color: '#20201e', fontSize: '12px' }}>
                                                <BookOpen size={13} color={maroon} /> K-12 pathway
                                            </span>
                                            <span className="badge rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-medium" style={{ backgroundColor: '#fdf3dc', color: '#20201e', fontSize: '12px' }}>
                                                <Heart size={13} color={maroon} /> Whole-child growth
                                            </span>
                                            <span className="badge rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-medium" style={{ backgroundColor: '#fdf3dc', color: '#20201e', fontSize: '12px' }}>
                                                <Users size={13} color={maroon} /> Parent partnership
                                            </span>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                onClick={() => goPage('about')}
                                                className="btn btn-link text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                                                style={{ color: maroon, fontSize: '11px', letterSpacing: '1.1px', borderBottom: `1px solid ${maroon}`, borderRadius: 0, paddingBottom: '3px' }}
                                            >
                                                <span>DISCOVER OUR STORY</span>
                                                <ArrowRight size={13} />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Every stage has a purpose of its own (Horizontal Rows) */}
                    <section className="py-5" style={{ backgroundColor: ivory }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-4 g-3">
                                <div className="col-lg-6">
                                    <h2 className="mb-0" style={{ ...serif, fontSize: 'clamp(30px, 3.2vw, 44px)', fontWeight: 500, lineHeight: 1.1 }}>
                                        Every stage has a
                                        <br />
                                        <em style={{ color: maroon, fontStyle: 'italic' }}>purpose of its own.</em>
                                    </h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="text-muted small mb-0" style={{ lineHeight: 1.65 }}>
                                        Age-appropriate learning experiences build strong foundations and help learners progress with confidence.
                                    </p>
                                </div>
                            </div>
                            <div className="d-flex flex-column gap-3">
                                {stages.map((s, i) => (
                                    <div
                                        key={i}
                                        onClick={() => goPage('academics')}
                                        className="bg-white shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-3"
                                        style={{ borderRadius: '18px', padding: '16px 26px', border: '1px solid #ece5d8', cursor: 'pointer' }}
                                    >
                                        <div className="d-flex align-items-center gap-3 gap-md-4 flex-wrap">
                                            <span style={{ ...serif, fontStyle: 'italic', fontSize: '20px', color: maroon, minWidth: '28px' }}>{s.num}</span>
                                            <img src={s.image} alt={s.title} style={{ width: 108, height: 66, objectFit: 'cover', borderRadius: '10px' }} />
                                            <span className="text-uppercase fw-semibold text-muted" style={{ fontSize: '10.5px', letterSpacing: '1.2px', minWidth: '105px' }}>
                                                {s.age}
                                            </span>
                                            <span style={{ ...serif, fontSize: '24px', fontWeight: 500, color: '#20201e', minWidth: '190px' }}>
                                                {s.title}
                                            </span>
                                        </div>
                                        <div className="d-flex align-items-center gap-4 ms-auto">
                                            <span className="text-uppercase text-muted d-none d-md-inline" style={{ fontSize: '10.5px', letterSpacing: '1.2px' }}>
                                                {s.tagline}
                                            </span>
                                            <span
                                                className="rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style={{ width: 38, height: 38, border: '1px solid #d6cbb9', color: maroon }}
                                            >
                                                <ArrowRight size={15} />
                                            </span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Why Families Choose — Deep Maroon Section */}
                    <section
                        className="text-white"
                        style={{
                            backgroundColor: maroonDark,
                            backgroundImage: 'radial-gradient(circle at 12% 18%, rgba(205,154,75,0.22), transparent 36%)',
                            padding: '84px 0',
                        }}
                    >
                        <div className="bomis-wrap">
                            <div className="mb-5">
                                <div className="text-uppercase fw-bold mb-2" style={{ color: '#e5c589', fontSize: '10.5px', letterSpacing: '1.8px' }}>
                                    WHY FAMILIES CHOOSE {school.school_name}
                                </div>
                                <h2 className="mb-0 text-white" style={{ ...serif, fontWeight: 400 }}>
                                    An education that
                                    <br />
                                    <em style={{ color: '#e8cc8f', fontStyle: 'italic' }}>sees the whole child.</em>
                                </h2>
                            </div>
                            <div className="row g-3">
                                {pillars.map((p, i) => {
                                    const Icon = p.icon;
                                    return (
                                        <div key={i} className="col-md-6 col-lg-3">
                                            <div
                                                className="h-100"
                                                style={{
                                                    backgroundColor: 'rgba(255,255,255,0.055)',
                                                    border: '1px solid rgba(255,255,255,0.14)',
                                                    borderRadius: '18px',
                                                    padding: '28px 24px',
                                                }}
                                            >
                                                <div
                                                    className="d-inline-flex align-items-center justify-content-center rounded-circle mb-4"
                                                    style={{
                                                        width: 46,
                                                        height: 46,
                                                        border: '1px solid rgba(229,197,137,0.45)',
                                                        backgroundColor: 'rgba(255,255,255,0.06)',
                                                        color: '#e5c589',
                                                    }}
                                                >
                                                    <Icon size={20} />
                                                </div>
                                                <h5 className="text-white mb-2" style={{ ...serif, fontSize: '21px', fontWeight: 500 }}>
                                                    {p.title}
                                                </h5>
                                                <p className="mb-0" style={{ fontSize: '13.5px', color: 'rgba(255,255,255,0.74)', lineHeight: 1.65 }}>
                                                    {p.desc}
                                                </p>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </section>

                    {/* Life at School — Learning happens everywhere. Collage */}
                    <section
                        className="py-5"
                        style={{
                            backgroundColor: '#f5efe6',
                            backgroundImage:
                                'radial-gradient(circle at 50% 58%, transparent 0, transparent 220px, rgba(123,31,36,0.035) 221px, transparent 222px, transparent 340px, rgba(123,31,36,0.03) 341px, transparent 342px)',
                        }}
                    >
                        <div className="bomis-wrap py-3">
                            <div className="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                                <div>
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: maroon, fontSize: '10.5px', letterSpacing: '1.6px' }}>
                                        LIFE AT {school.school_name}
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>
                                        Learning happens
                                        <br />
                                        <em style={{ color: maroon, fontStyle: 'italic' }}>everywhere.</em>
                                    </h2>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => goPage('gallery')}
                                    className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                    style={{ color: maroon, fontSize: '11px', letterSpacing: '0.1em', borderBottom: `1px solid ${maroon}`, borderRadius: 0, paddingBottom: 3 }}
                                >
                                    <span>EXPLORE THE GALLERY</span>
                                    <ArrowRight size={13} />
                                </button>
                            </div>

                            <div className="row g-3 align-items-center">
                                {/* Left column: 1 smaller square-ish photo aligned right + 1 wider photo below */}
                                <div className="col-lg-3 d-flex flex-column gap-3 align-items-lg-end">
                                    <div className="bg-white p-1 shadow-sm" style={{ width: '65%', maxWidth: 210, cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                        <img src="/images/theme2/gallery-1.webp" alt="STEAM Activity" className="w-100 d-block object-fit-cover" style={{ height: 155 }} />
                                    </div>
                                    <div className="bg-white p-1 shadow-sm w-100" style={{ cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                        <img src="/images/theme2/campus-2.webp" alt="Campus Activity" className="w-100 d-block object-fit-cover" style={{ height: 185 }} />
                                    </div>
                                </div>

                                {/* Center column: 1 large wide photo on top + 2 photos below */}
                                <div className="col-lg-6 d-flex flex-column gap-3">
                                    <div className="bg-white p-1 shadow-sm w-100" style={{ cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                        <img src="/images/theme2/gallery-2.webp" alt="Cultural Celebration" className="w-100 d-block object-fit-cover" style={{ height: 255 }} />
                                    </div>
                                    <div className="row g-3">
                                        <div className="col-7">
                                            <div className="bg-white p-1 shadow-sm h-100" style={{ cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                                <img src="/images/theme2/gallery-4.webp" alt="Art & Craft" className="w-100 d-block object-fit-cover" style={{ height: 165 }} />
                                            </div>
                                        </div>
                                        <div className="col-5">
                                            <div className="bg-white p-1 shadow-sm h-100" style={{ cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                                <img src="/images/theme2/campus-4.webp" alt="Student Performance" className="w-100 d-block object-fit-cover" style={{ height: 165 }} />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {/* Right column: 1 smaller square-ish photo aligned left + 1 wider photo below */}
                                <div className="col-lg-3 d-flex flex-column gap-3 align-items-lg-start">
                                    <div className="bg-white p-1 shadow-sm" style={{ width: '65%', maxWidth: 210, cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                        <img src="/images/theme2/campus-3.webp" alt="Robotics & STEAM" className="w-100 d-block object-fit-cover" style={{ height: 155 }} />
                                    </div>
                                    <div className="bg-white p-1 shadow-sm w-100" style={{ cursor: 'pointer' }} onClick={() => goPage('gallery')}>
                                        <img src="/images/theme2/campus-5.webp" alt="Indoor Sports & Dance" className="w-100 d-block object-fit-cover" style={{ height: 180 }} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Leadership */}
                    <section className="py-5" style={{ backgroundColor: '#ffffff' }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-4 g-3">
                                <div className="col-lg-6">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: maroon, fontSize: '10.5px', letterSpacing: '1.6px' }}>
                                        MESSAGES FROM OUR LEADERSHIP
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontSize: 'clamp(30px, 3.2vw, 44px)', fontWeight: 500, lineHeight: 1.08 }}>
                                        Guided by care.
                                        <br />
                                        <em style={{ color: maroon, fontStyle: 'italic' }}>Grounded in purpose.</em>
                                    </h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="text-muted small mb-0" style={{ lineHeight: 1.65 }}>
                                        Our Principal, Managing Director, and Trustee share a commitment to confident learners, strong values, and a school community where every child is known.
                                    </p>
                                </div>
                            </div>
                            <div className="row g-4">
                                {leaders.map((l, i) => {
                                    const initials = l.name
                                        .replace(/^(Mr\.|Mrs\.|Ms\.|Dr\.)\s*/i, '')
                                        .split(/\s+/)
                                        .filter(Boolean)
                                        .slice(0, 2)
                                        .map((w) => w[0]?.toUpperCase() || '')
                                        .join('') || 'BM';
                                    const isOpen = expandedLeader === i;
                                    return (
                                        <div key={i} className="col-md-4">
                                            <div className="h-100 d-flex flex-column overflow-hidden shadow-sm" style={{ borderRadius: '18px', border: '1px solid #ece5d8', backgroundColor: '#faf7f0' }}>
                                                <div
                                                    className="position-relative d-flex align-items-center justify-content-center text-white"
                                                    style={{
                                                        height: '142px',
                                                        background: 'radial-gradient(circle at 75% 20%, rgba(205,154,75,0.45), transparent 45%), linear-gradient(135deg, #4b1217 0%, #7b1f24 100%)',
                                                    }}
                                                >
                                                    <span style={{ ...serif, fontSize: '38px', fontWeight: 500, letterSpacing: '1px' }}>{initials}</span>
                                                    <span
                                                        className="position-absolute"
                                                        style={{ ...serif, right: '20px', bottom: '8px', fontSize: '42px', lineHeight: 1, color: '#e5c589', fontWeight: 700 }}
                                                    >
                                                        &ldquo;
                                                    </span>
                                                </div>
                                                <div className="d-flex flex-column flex-grow-1" style={{ padding: '26px 26px 28px' }}>
                                                    <div className="text-uppercase fw-bold mb-1" style={{ fontSize: '10px', letterSpacing: '1.3px', color: maroon }}>
                                                        {l.role}
                                                    </div>
                                                    <h5 className="mb-3" style={{ ...serif, fontSize: '23px', color: '#20201e', fontWeight: 500 }}>
                                                        {l.name}
                                                    </h5>
                                                    <p className="mb-3" style={{ ...serif, fontStyle: 'italic', fontSize: '14.5px', color: '#20201e', lineHeight: 1.45 }}>
                                                        {l.quote}
                                                    </p>
                                                    <p className="text-muted flex-grow-1 mb-3" style={{ fontSize: '12.5px', lineHeight: 1.65 }}>
                                                        {isOpen ? l.msg : (l.msg.length > 145 ? `${l.msg.slice(0, 145)}...` : l.msg)}
                                                    </p>
                                                    <div>
                                                        <button
                                                            type="button"
                                                            onClick={() => setExpandedLeader(isOpen ? null : i)}
                                                            className="btn btn-link text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                                                            style={{ color: maroon, fontSize: '10.5px', letterSpacing: '1px', borderBottom: `1px solid ${maroon}`, borderRadius: 0, paddingBottom: '3px' }}
                                                        >
                                                            <span>{isOpen ? 'SHOW LESS' : 'READ FULL MESSAGE'}</span>
                                                            <ArrowRight size={13} />
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </section>

                </>
            )
            }

            {/* DEDICATED MENU PAGES */}
            {activePage !== 'home' && (
                <ThemeTwoSubPages
                    activePage={activePage}
                    school={school}
                    cms={cms}
                    notices={notices}
                    homeworks={homeworks}
                    news={news}
                    classes={classes}
                    stages={stages}
                    leaders={leaders}
                    galleryPhotos={galleryPhotos}
                    aboutDesc={aboutDesc}
                    goPage={goPage}
                    serif={serif}
                />
            )}

            {/* Brighter Learning Journey Split Card (Home Above Footer) */}
            {activePage === 'home' && (
            <section style={{ background: 'linear-gradient(135deg, #4b1217 0%, #681a21 100%)', padding: '64px 0' }}>
                <div className="bomis-wrap">
                    <div
                        className="overflow-hidden shadow-lg"
                        style={{ borderRadius: '22px', border: '1px solid rgba(255,255,255,0.12)' }}
                    >
                        <div className="row g-0 align-items-stretch">
                            <div className="col-lg-5 d-flex flex-column justify-content-center text-white" style={{ backgroundColor: '#561b20', padding: '48px 42px' }}>
                                <div className="text-uppercase fw-semibold mb-3" style={{ color: '#e5c589', fontSize: '10.5px', letterSpacing: '2px' }}>
                                    ADMISSIONS {school.session_name}
                                </div>
                                <h2 className="mb-3" style={{ ...serif, fontSize: 'clamp(32px, 3.1vw, 44px)', fontWeight: 500, lineHeight: 1.08 }}>
                                    A brighter learning
                                    <br />
                                    journey
                                    <br />
                                    <em style={{ color: '#e8cc8f', fontStyle: 'italic' }}>starts here.</em>
                                </h2>
                                <p className="mb-4" style={{ fontSize: '13.5px', color: 'rgba(255,255,255,0.82)', lineHeight: 1.65 }}>
                                    Meet our educators, explore the campus, and discover whether {school.school_name} is the right fit for your child.
                                </p>
                                <div className="d-flex flex-wrap align-items-center gap-4">
                                    <button
                                        type="button"
                                        onClick={() => goPage('admissions')}
                                        className="btn bg-white fw-bold text-uppercase border-0 shadow-sm"
                                        style={{ color: '#20201e', borderRadius: '999px', padding: '12px 26px', fontSize: '11px', letterSpacing: '1px' }}
                                    >
                                        BEGIN AN ENQUIRY
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => goPage('contact')}
                                        className="btn btn-link text-white text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-2"
                                        style={{ fontSize: '11px', letterSpacing: '1px', borderBottom: '1px solid rgba(255,255,255,0.45)', borderRadius: 0, paddingBottom: '3px' }}
                                    >
                                        <span>BOOK A CAMPUS VISIT</span>
                                        <ArrowRight size={13} />
                                    </button>
                                </div>
                            </div>
                            <div className="col-lg-7 d-flex align-items-center justify-content-center" style={{ backgroundColor: '#2c0c10', padding: '32px 40px' }}>
                                <img
                                    src={cms.cta_image || '/images/theme2/gallery-1.webp'}
                                    alt={school.school_name}
                                    style={{ maxHeight: '380px', maxWidth: '100%', width: 'auto', height: 'auto', display: 'block', borderRadius: '6px' }}
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            )}

            {/* Footer */}
            <footer className="text-white" style={{ backgroundColor: footerBg, padding: '72px 0 32px' }}>
                <div className="bomis-wrap">
                    <div className="row g-5 pb-5" style={{ borderBottom: '1px solid rgba(255,255,255,0.1)' }}>
                        <div className="col-lg-4">
                            {(school.footer_logo || school.logo) && (
                                <img src={school.footer_logo || school.logo} alt={school.school_name} style={{ maxHeight: 54, objectFit: 'contain' }} className="mb-3 bg-white rounded p-1" />
                            )}
                            {!school.footer_logo && !school.logo && (
                                <div className="fw-bold fs-5 mb-2" style={{ ...serif, color: '#fff' }}>{school.school_name}</div>
                            )}
                            <p className="mb-0" style={{ ...serif, fontSize: '14px', color: 'rgba(255,255,255,0.72)', maxWidth: '280px', lineHeight: 1.65 }}>
                                Nurturing open minds, strong character, and lifelong curiosity.
                            </p>
                        </div>

                        <div className="col-lg-2 col-md-4">
                            <div className="d-flex align-items-center gap-2 text-uppercase fw-bold mb-3" style={{ color: '#e5c589', fontSize: '11px', letterSpacing: '1.5px' }}>
                                <Compass size={13} />
                                <span>EXPLORE</span>
                            </div>
                            <div className="d-flex flex-column gap-2" style={{ fontSize: '13px' }}>
                                {['about', 'academics', 'campus-life', 'admissions', 'gallery'].map((k) => (
                                    <button key={k} type="button" onClick={() => goPage(k)} className="btn btn-link text-start p-0 text-white-50 text-decoration-none" style={{ fontSize: '13px' }}>
                                        &rsaquo; {navItems.find((n) => n.key === k)?.label}
                                    </button>
                                ))}
                            </div>
                        </div>

                        <div className="col-lg-3 col-md-4">
                            <div className="d-flex align-items-center gap-2 text-uppercase fw-bold mb-3" style={{ color: '#e5c589', fontSize: '11px', letterSpacing: '1.5px' }}>
                                <Sparkles size={13} />
                                <span>INFORMATION</span>
                            </div>
                            <div className="d-flex flex-column gap-2" style={{ fontSize: '13px' }}>
                                {['news', 'articles', 'contact'].map((k) => (
                                    <button key={k} type="button" onClick={() => goPage(k)} className="btn btn-link text-start p-0 text-white-50 text-decoration-none" style={{ fontSize: '13px' }}>
                                        &rsaquo; {navItems.find((n) => n.key === k)?.label}
                                    </button>
                                ))}
                                <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="text-white-50 text-decoration-none">
                                    &rsaquo; Parent / ERP Login
                                </Link>
                            </div>
                        </div>

                        <div className="col-lg-3 col-md-4">
                            <div className="d-flex align-items-center gap-2 text-uppercase fw-bold mb-3" style={{ color: '#e5c589', fontSize: '11px', letterSpacing: '1.5px' }}>
                                <MapPin size={13} />
                                <span>VISIT US</span>
                            </div>
                            <div className="d-flex flex-column gap-2 text-white-50" style={{ fontSize: '13px', lineHeight: 1.6 }}>
                                {school.address && (
                                    <div className="d-flex align-items-start gap-2">
                                        <MapPin size={14} className="flex-shrink-0 mt-1" color="#e5c589" />
                                        <span>{school.address}</span>
                                    </div>
                                )}
                                {school.phone && (
                                    <div className="d-flex align-items-center gap-2">
                                        <Phone size={14} className="flex-shrink-0" color="#e5c589" />
                                        <span>{school.phone}</span>
                                    </div>
                                )}
                                {school.email && (
                                    <div className="d-flex align-items-center gap-2">
                                        <Mail size={14} className="flex-shrink-0" color="#e5c589" />
                                        <span>{school.email}</span>
                                    </div>
                                )}
                                {school.affiliated_code && <div className="small text-white-50">Affiliated Code: {school.affiliated_code}</div>}
                                <div className="d-flex flex-wrap gap-2 mt-2">
                                    <span className="rounded-pill px-3 py-1" style={{ border: '1px solid rgba(255,255,255,0.18)', fontSize: '11.5px' }}>Facebook</span>
                                    <span className="rounded-pill px-3 py-1" style={{ border: '1px solid rgba(255,255,255,0.18)', fontSize: '11.5px' }}>Instagram</span>
                                    <span className="rounded-pill px-3 py-1" style={{ border: '1px solid rgba(255,255,255,0.18)', fontSize: '11.5px' }}>YouTube</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="pt-4 d-flex flex-wrap justify-content-between align-items-center gap-2 text-white-50" style={{ fontSize: '12px' }}>
                        <div>&copy; {new Date().getFullYear()} {school.school_name}. All rights reserved.</div>
                        <div className="d-flex gap-3">
                            <button type="button" onClick={() => goPage('contact')} className="btn btn-link p-0 text-white-50 text-decoration-none" style={{ fontSize: '12px' }}>Privacy</button>
                            <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="text-white-50 text-decoration-none">ERP Login</Link>
                        </div>
                    </div>
                </div>
            </footer>
        </div >
    );
}

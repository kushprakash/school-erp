import React, { useEffect, useRef, useState } from 'react';
import StudentParentPortalSection from '../../../components/public/StudentParentPortalSection';
import { Link } from 'react-router-dom';
import {
    ArrowUp,
    BookOpen,
    Calendar,
    Clock,
    Compass,
    GraduationCap,
    HeartHandshake,
    Layers,
    Mail,
    MapPin,
    Menu,
    MessageSquare,
    Phone,
    Puzzle,
    ShieldCheck,
    Sparkles,
    Star,
    Users,
    X,
} from 'lucide-react';

export default function ThemeOnePreschool({ school, cms, notices, homeworks = [], news = [], classes, EnquiryBox, initialPage = 'home', onNavigatePage }) {
    const [activePage, setActivePage] = useState(initialPage || 'home');
    const [menuOpen, setMenuOpen] = useState(false);
    const [enquiryModal, setEnquiryModal] = useState(false);
    const [aboutVisible, setAboutVisible] = useState(false);
    const [expandedPillar, setExpandedPillar] = useState(null);
    const [expandedNews, setExpandedNews] = useState(null);
    const aboutRef = useRef(null);

    useEffect(() => {
        if (!document.getElementById('bomps-fonts')) {
            const link = document.createElement('link');
            link.id = 'bomps-fonts';
            link.rel = 'stylesheet';
            link.href = 'https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Montserrat:wght@400;500;600;700&display=swap';
            document.head.appendChild(link);
        }
    }, []);

    useEffect(() => {
        const el = aboutRef.current;
        if (!el) return;
        const obs = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    setAboutVisible(true);
                    obs.disconnect();
                }
            },
            { threshold: 0.15 }
        );
        obs.observe(el);
        return () => obs.disconnect();
    }, [activePage]);

    const toYoutubeEmbed = (rawUrl) => {
        const fallback = 'https://www.youtube.com/embed/9NLV-mFBSyU?start=1&rel=0';
        if (!rawUrl || typeof rawUrl !== 'string') return fallback;
        if (rawUrl.includes('/embed/')) return rawUrl;
        const match = rawUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
        if (!match) return fallback;
        return `https://www.youtube.com/embed/${match[1]}?start=1&rel=0`;
    };

    useEffect(() => {
        setActivePage(initialPage || 'home');
    }, [initialPage]);

    const goPage = (page) => {
        setActivePage(page);
        setMenuOpen(false);
        if (typeof onNavigatePage === 'function') {
            onNavigatePage(page);
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    const orange = '#F05C2B';
    const goldTop = '#f9a226';
    const goldBg = '#fbc97a';
    const maroon = '#ad2627';
    const cream = '#fff9f2';

    const timings = cms.timings || '10:00 a.m to 5:00 p.m';
    const schoolTimings = cms.school_timings || '10:00 a.m to 01:00 p.m';
    const heroTitle = cms.hero_title || school.school_name;
    const heroSubtitle = cms.hero_subtitle || 'A Legacy of Educational Excellence — Fostering curiosity, creativity, and foundational skills.';
    const aboutTitle = cms.about_title || 'A Legacy of Educational Excellence';
    const aboutDesc = cms.about_description || `${school.school_name}, with a proud commitment to nurturing young learners, stands as a trusted center of joyful education. We follow a progressive, age-appropriate curriculum that sparks curiosity, builds strong academic foundations, and shapes confident, compassionate minds. Our innovative, child-centric approach ensures every student becomes 'ever-ready for life'—focusing not only on scholastic excellence but also on creativity, self-reliance, teamwork, and holistic personal growth.`;

    const defaultHeroBird = '/images/themes/hero-bird.png';
    const defaultCurriculumFeatures = [
        { title: 'Integrated and Thematic', desc: 'Our curriculum blends various subjects into engaging themes, making learning holistic and enjoyable. Children connect concepts naturally through stories, activities, and play.', image: defaultHeroBird },
        { title: 'Focuses on learning through play', desc: 'We believe children learn best through play. Our classrooms are rich with games and activities that promote thinking, social skills, and creativity in fun ways.', image: defaultHeroBird },
        { title: 'Multiple Intelligence', desc: 'Every child is unique. Our approach nurtures different types of intelligence—be it linguistic, musical, kinesthetic, or logical—encouraging well-rounded development.', image: defaultHeroBird },
        { title: 'Experiential learning', desc: 'Children learn by doing. We provide hands-on experiences like field visits, experiments, and role-play to help concepts stick and foster real-world understanding.', image: defaultHeroBird },
        { title: 'Developmentally Appropriate', desc: 'Our teaching practices are aligned with the age and stage of each child. We meet children where they are and help them grow at their own pace.', image: defaultHeroBird },
        { title: 'Individualized formative assessment', desc: 'Continuous and personalized assessments help us understand each child’s learning journey, strengths, and areas of improvement—without pressure or comparison.', image: defaultHeroBird },
        { title: 'Activity Based Learning', desc: 'Lessons are designed around interactive activities, promoting participation, curiosity, and discovery in every classroom moment.', image: defaultHeroBird },
        { title: 'Teacher Student ratio - 1:12', desc: 'With a low student-to-teacher ratio, every child receives individual attention, ensuring safety, connection, and deeper learning.', image: defaultHeroBird },
    ];
    const curriculumFeatures = Array.isArray(cms.curriculum_features) && cms.curriculum_features.length > 0
        ? cms.curriculum_features.map((item) => ({
            title: item?.title || 'Curriculum Feature',
            desc: item?.desc || '',
            image: item?.image || defaultHeroBird,
        }))
        : defaultCurriculumFeatures;

    const defaultWhyChoose = [
        { title: 'Child Centered Approach', icon: HeartHandshake, color: '#F05C2B', bg: '#FFF1EB', image: '' },
        { title: 'Globally Designed Child-Friendly Curriculum', icon: BookOpen, color: '#0284C7', bg: '#E0F2FE', image: '' },
        { title: 'Environment Tailored for Children', icon: Sparkles, color: '#16A34A', bg: '#DCFCE7', image: '' },
        { title: 'Health and Safety Standards', icon: ShieldCheck, color: '#E11D48', bg: '#FFE4E6', image: '' },
        { title: 'Certified and Experienced Care Providers', icon: Users, color: '#D97706', bg: '#FEF3C7', image: '' },
        { title: 'Secure and Dynamic Learning Settings', icon: Compass, color: '#7C3AED', bg: '#EDE9FE', image: '' },
    ];
    const whyChoose = Array.isArray(cms.why_choose_items) && cms.why_choose_items.length > 0
        ? cms.why_choose_items.map((item, idx) => ({
            ...defaultWhyChoose[idx % defaultWhyChoose.length],
            title: item?.title || defaultWhyChoose[idx % defaultWhyChoose.length].title,
            image: item?.image || '',
        }))
        : defaultWhyChoose;

    const defaultProgramImages = [
        'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1544776193-352d25ca82cd?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80',
    ];
    const programs = (cms.programs_text || 'Learning Year 1 | 2-3 years | LY 1 focuses on joyful sensory play, early socialization, motor skills, and curiosity through guided exploration.\nLearning Year 2 | 3-4 years | LY 2 focuses on children developing their literacy skills and numeracy skills for laying a strong foundation in early learning.\nLearning Year 3 | 4-5 years | LY 3 nurtures independent thinking, phonics, early math concepts, creative expression, and collaborative play.\nLearning Year 4 | 5-6 years | LY 4 prepares young learners for primary school with reading fluency, logical reasoning, and confident communication.')
        .split('\n')
        .filter(Boolean)
        .map((line, i) => {
            const [name, age, desc, imageUrl, duration, days] = line.split('|').map((s) => s.trim());
            const colors = ['#F05C2B', '#4CAF50', '#2196F3', '#F8A326'];
            return {
                name,
                age: age || '2-3 years',
                desc: desc || 'Exclusive activity-based learning program designed for holistic early childhood growth.',
                image: imageUrl || defaultProgramImages[i % defaultProgramImages.length],
                duration: duration || '3 Hours 30 Minutes',
                days: days || '5 Days a Week',
                color: colors[i % colors.length],
            };
        });

    const defaultNewsImages = [
        'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80',
    ];
    const newsItems = Array.isArray(cms.news_items) && cms.news_items.length > 0
        ? cms.news_items.map((n, i) => ({
            category: n?.category || 'Education',
            title: n?.title || 'School Update',
            desc: n?.desc || '',
            image: n?.image || defaultNewsImages[i % defaultNewsImages.length],
            bg: ['linear-gradient(135deg,#6366f1,#a855f7)', 'linear-gradient(135deg,#38bdf8,#4ade80)', 'linear-gradient(135deg,#fb923c,#f43f5e)'][i % 3],
        }))
        : notices.length > 0
            ? notices.slice(0, 6).map((n, i) => ({
                category: 'School Notice',
                title: n.title,
                desc: n.description,
                image: defaultNewsImages[i % defaultNewsImages.length],
                bg: ['linear-gradient(135deg,#6366f1,#a855f7)', 'linear-gradient(135deg,#38bdf8,#4ade80)', 'linear-gradient(135deg,#fb923c,#f43f5e)'][i % 3],
            }))
            : [
                {
                    category: 'Education',
                    title: 'Reimagining Education for the Learner of Tomorrow',
                    desc: 'Interactive digital classrooms and smart learning tools shaping future-ready students.',
                    image: defaultNewsImages[0],
                    bg: 'linear-gradient(135deg,#6366f1,#a855f7)',
                },
                {
                    category: 'Education',
                    title: 'The Importance of Early Childhood Development & Joyful Play',
                    desc: 'Building strong social, emotional, and cognitive foundations through joyful play.',
                    image: defaultNewsImages[1],
                    bg: 'linear-gradient(135deg,#38bdf8,#4ade80)',
                },
                {
                    category: 'Education',
                    title: `Empowering Educators with 21st Century Skills at ${school.school_name}`,
                    desc: 'Continuous educator training, experiential pedagogy, and caring mentorship.',
                    image: defaultNewsImages[2],
                    bg: 'linear-gradient(135deg,#fb923c,#f43f5e)',
                },
            ];

    const navItems = [
        { key: 'home', label: 'Home' },
        { key: 'about', label: 'About Us' },
        { key: 'curriculum', label: 'Curriculum' },
        { key: 'homework', label: 'Homework' },
        { key: 'news', label: 'News' },
        { key: 'contact', label: 'Contact' },
    ];

    const heading = { fontFamily: "'Fredoka', sans-serif" };

    return (
        <div style={{ fontFamily: "'Montserrat', sans-serif", backgroundColor: goldBg, color: '#222' }}>
            <style>{`
                .bomps-topbar { background: ${orange}; border-radius: 0 0 28px 28px; }
                .bomps-curve-card {
                    background: #fff;
                    border: 1px solid ${orange};
                    border-top-left-radius: 130px 46px;
                    border-top-right-radius: 44px 28px;
                    border-bottom-left-radius: 44px 28px;
                    border-bottom-right-radius: 130px 46px;
                    max-width: 285px;
                    margin: 0 auto;
                    min-height: 405px;
                    padding: 28px 24px 32px;
                    box-shadow: 0 10px 24px rgba(173, 38, 39, 0.08);
                    transition: transform 0.28s ease, box-shadow 0.28s ease, background-color 0.28s ease, border-color 0.28s ease;
                    cursor: pointer;
                }
                .bomps-curve-title {
                    color: ${maroon};
                    transition: color 0.28s ease;
                }
                .bomps-curve-desc {
                    color: #1f2937;
                    transition: color 0.28s ease;
                }
                .bomps-curve-card:hover {
                    transform: translateY(-6px);
                    background: ${orange};
                    border-color: ${orange};
                    box-shadow: 0 14px 30px rgba(240, 92, 43, 0.28);
                }
                .bomps-curve-card:hover .bomps-curve-title,
                .bomps-curve-card:hover .bomps-curve-desc {
                    color: #ffffff;
                }
                .bomps-why-card {
                    background: #fff;
                    border: 1px solid ${orange};
                    border-top-left-radius: 90px 28px;
                    border-top-right-radius: 34px 20px;
                    border-bottom-left-radius: 34px 20px;
                    border-bottom-right-radius: 90px 28px;
                    min-height: 230px;
                    padding: 24px 16px;
                    box-shadow: 0 8px 20px rgba(173, 38, 39, 0.07);
                    transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
                    cursor: pointer;
                }
                .bomps-why-title {
                    color: ${maroon};
                    transition: color 0.25s ease;
                }
                .bomps-why-card:hover {
                    transform: translateY(-5px);
                    background: ${orange};
                    box-shadow: 0 12px 26px rgba(240, 92, 43, 0.25);
                }
                .bomps-why-card:hover .bomps-why-title {
                    color: #ffffff;
                }
                .bomps-flip-card {
                    perspective: 1100px;
                    height: 390px;
                    cursor: pointer;
                }
                .bomps-flip-inner {
                    position: relative;
                    width: 100%;
                    height: 100%;
                    transition: transform 0.68s cubic-bezier(0.22, 1, 0.36, 1);
                    transform-style: preserve-3d;
                }
                .bomps-flip-card:hover .bomps-flip-inner {
                    transform: rotateY(180deg);
                }
                .bomps-flip-front,
                .bomps-flip-back {
                    position: absolute;
                    inset: 0;
                    width: 100%;
                    height: 100%;
                    backface-visibility: hidden;
                    -webkit-backface-visibility: hidden;
                    border-radius: 12px;
                    overflow: hidden;
                }
                .bomps-flip-front {
                    background: #fff;
                    border: 1.5px solid ${orange};
                    display: flex;
                    flex-direction: column;
                    box-shadow: 0 10px 24px rgba(173, 38, 39, 0.08);
                }
                .bomps-flip-back {
                    background: #ffffff;
                    border: 2px dashed ${orange};
                    transform: rotateY(180deg);
                    padding: 26px 22px;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    box-shadow: 0 12px 28px rgba(173, 38, 39, 0.12);
                }
                .bomps-contact-form form {
                    height: 100%;
                    padding: 36px !important;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    border: 1.5px solid rgba(240, 92, 43, 0.25) !important;
                    border-radius: 20px !important;
                }
                .bomps-contact-form h5 {
                    font-family: 'Fredoka', sans-serif;
                    font-size: 26px !important;
                    color: ${maroon};
                    margin-bottom: 6px !important;
                }
                .bomps-contact-form p {
                    font-size: 14.5px !important;
                    margin-bottom: 22px !important;
                }
                .bomps-contact-form .row {
                    --bs-gutter-x: 1rem;
                    --bs-gutter-y: 1rem;
                }
                .bomps-contact-form .form-control,
                .bomps-contact-form .form-select {
                    padding: 12px 16px !important;
                    font-size: 15px !important;
                    border-radius: 10px !important;
                    min-height: 48px;
                }
                .bomps-contact-form button[type="submit"] {
                    padding: 13px 24px !important;
                    font-size: 16px !important;
                    font-weight: 600 !important;
                    border-radius: 10px !important;
                    margin-top: 6px;
                }
                .bomps-news-card {
                    background: #fff;
                    border-radius: 36px 12px 36px 12px;
                    overflow: hidden;
                    border: 1px solid rgba(240,92,43,0.25);
                }
                .bomps-eyebrow {
                    display: inline-block;
                    color: ${orange};
                    font-weight: 700;
                    font-size: 14px;
                    border-bottom: 2px solid ${orange};
                    padding-bottom: 3px;
                }
                .bomps-media-frame {
                    background: #e03140;
                    border: 3px dashed #ff7a00;
                    padding: 6px;
                    border-radius: 26px;
                    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.14);
                }
                .bomps-btn {
                    background-color: ${orange};
                    color: #ffffff;
                    border: none;
                    font-family: 'Montserrat', sans-serif;
                    font-size: 13.5px;
                    font-weight: 600;
                    padding: 11px 34px;
                    border-radius: 28px 6px 28px 6px;
                    box-shadow: 0 6px 16px rgba(240, 92, 43, 0.25);
                    transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    text-decoration: none;
                    cursor: pointer;
                }
                .bomps-btn:hover {
                    background-color: #d94d1e;
                    color: #ffffff;
                    transform: translateY(-2px);
                    box-shadow: 0 10px 20px rgba(240, 92, 43, 0.32);
                }
                .bomps-btn-sm {
                    padding: 8px 24px;
                    font-size: 12.5px;
                    border-radius: 22px 5px 22px 5px;
                }
                @keyframes bompsHeroTextIn {
                    0% { opacity: 0; transform: translateX(85px); }
                    100% { opacity: 1; transform: translateX(0); }
                }
                @keyframes bompsHeroBirdIn {
                    0% { opacity: 0; transform: translateX(-85px); }
                    100% { opacity: 1; transform: translateX(0); }
                }
                .bomps-hero-text-in {
                    animation: bompsHeroTextIn 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
                }
                .bomps-hero-bird-in {
                    animation: bompsHeroBirdIn 0.95s cubic-bezier(0.22, 1, 0.36, 1) both;
                }
                @keyframes bompsMascotFloat {
                    0%, 100% { transform: translateY(0px); }
                    50% { transform: translateY(-12px); }
                }
                @keyframes bompsCloudDriftRight {
                    0% { transform: translateX(-8%); }
                    50% { transform: translateX(18%); }
                    100% { transform: translateX(-8%); }
                }
                @keyframes bompsCloudDriftLeft {
                    0% { transform: translateX(12%); }
                    50% { transform: translateX(-16%); }
                    100% { transform: translateX(12%); }
                }
                @keyframes bompsBirdFlyA {
                    0% { transform: translate(0px, 0px) scale(0.95); opacity: 0.9; }
                    50% { transform: translate(110px, -22px) scale(1.05); opacity: 1; }
                    100% { transform: translate(220px, 6px) scale(0.9); opacity: 0.85; }
                }
                @keyframes bompsBirdFlyB {
                    0% { transform: translate(0px, 0px) scale(0.9); opacity: 0.85; }
                    50% { transform: translate(-95px, -18px) scale(1.05); opacity: 1; }
                    100% { transform: translate(-185px, 8px) scale(0.9); opacity: 0.85; }
                }
                .bomps-mascot-float {
                    animation: bompsMascotFloat 3.6s ease-in-out infinite;
                }
                .bomps-cloud-1 {
                    animation: bompsCloudDriftRight 14s ease-in-out infinite;
                }
                .bomps-cloud-2 {
                    animation: bompsCloudDriftLeft 18s ease-in-out infinite;
                }
                .bomps-cloud-3 {
                    animation: bompsCloudDriftRight 22s ease-in-out infinite;
                }
                .bomps-bird-1 {
                    animation: bompsBirdFlyA 9s ease-in-out infinite alternate;
                }
                .bomps-bird-2 {
                    animation: bompsBirdFlyB 11s ease-in-out infinite alternate;
                }
                .bomps-bird-3 {
                    animation: bompsBirdFlyA 13s ease-in-out infinite alternate-reverse;
                }
            `}</style>

            {/* Topbar + Frosted Cream-White Header */}
            <div className="sticky-top w-100" style={{ zIndex: 30, backgroundColor: 'rgba(255, 249, 242, 0.94)', backdropFilter: 'blur(10px)', WebkitBackdropFilter: 'blur(10px)', boxShadow: '0 2px 10px rgba(0,0,0,0.05)' }}>
                <div style={{ padding: '0 10px' }}>
                    <div
                        className="bomps-topbar w-100 text-white d-flex flex-wrap justify-content-between align-items-center gap-2"
                        style={{
                            fontFamily: "'Montserrat', sans-serif",
                            fontSize: '13.5px',
                            fontWeight: 600,
                            minHeight: '42px',
                            padding: '8px 44px',
                            borderRadius: '0 0 30px 30px',
                        }}
                    >
                        <div className="d-flex flex-wrap align-items-center" style={{ gap: '20px' }}>
                            {school.address && (
                                <span className="d-inline-flex align-items-center gap-2">
                                    <MapPin size={14} color="#FCD34D" />
                                    <span>{school.address}</span>
                                </span>
                            )}
                            {school.email && (
                                <a href={`mailto:${school.email}`} className="text-white text-decoration-none d-none d-md-inline-flex align-items-center gap-2">
                                    <Mail size={14} color="#FCD34D" />
                                    <span>{school.email}</span>
                                </a>
                            )}
                            {school.phone && (
                                <a href={`tel:${school.phone}`} className="text-white text-decoration-none d-inline-flex align-items-center gap-2">
                                    <Phone size={14} color="#FCD34D" />
                                    <span>{school.phone}</span>
                                </a>
                            )}
                        </div>
                        <div className="d-flex align-items-center" style={{ gap: '16px' }}>
                            <span className="d-none d-sm-inline" style={{ fontWeight: 700 }}>Admissions Open {school.session_name}</span>
                            <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="text-white text-decoration-underline" style={{ fontWeight: 700 }}>ERP Login</Link>
                        </div>
                    </div>
                </div>

                <nav className="w-100" style={{ minHeight: '82px', padding: '10px 0', display: 'flex', alignItems: 'center' }}>
                    <div className="w-100 d-flex align-items-center justify-content-between gap-3" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                        <button type="button" onClick={() => goPage('home')} className="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2 text-start">
                            {school.logo && <img src={school.logo} alt={school.school_name} style={{ height: 62, maxWidth: 112, objectFit: 'contain' }} />}
                            <div>
                                <div className="fw-bold lh-sm" style={{ ...heading, fontSize: '20px', color: maroon }}>{school.school_name}</div>
                                {school.tagline && <div className="text-muted" style={{ fontSize: '11px', fontFamily: "'Montserrat', sans-serif", fontWeight: 600 }}>{school.tagline}</div>}
                            </div>
                        </button>

                        {/* Desktop Nav */}
                        <div className="d-none d-lg-flex align-items-center" style={{ gap: '30px', fontFamily: "'Montserrat', sans-serif", fontSize: '15.5px' }}>
                            {navItems.map((it) => (
                                <button
                                    key={it.key}
                                    type="button"
                                    onClick={() => goPage(it.key)}
                                    className="btn btn-link text-decoration-none p-0"
                                    style={{
                                        fontFamily: "'Montserrat', sans-serif",
                                        fontSize: '15.5px',
                                        color: activePage === it.key ? orange : '#111827',
                                        fontWeight: activePage === it.key ? 700 : 600,
                                    }}
                                >
                                    {it.label}
                                </button>
                            ))}
                        </div>

                        <div className="d-none d-lg-flex align-items-center gap-3">
                            <div
                                style={{
                                    fontFamily: "'Montserrat', sans-serif",
                                    fontSize: '13.5px',
                                    lineHeight: 1.45,
                                    paddingRight: school.right_logo ? '20px' : '0',
                                    borderRight: school.right_logo ? `1.5px solid ${orange}` : 'none',
                                }}
                            >
                                <div style={{ fontWeight: 700, color: '#111827' }}>Admissions Open:</div>
                                <div style={{ fontWeight: 600, color: orange }}>{school.session_name}</div>
                                <div style={{ fontWeight: 700, color: '#111827', marginTop: '2px' }}>Enquiry Timing:</div>
                                <div style={{ fontWeight: 600, color: orange }}>{timings}</div>
                            </div>
                            {school.right_logo && <img src={school.right_logo} alt="Badge" style={{ height: 60, maxWidth: 80, objectFit: 'contain' }} />}
                        </div>

                        <button className="btn btn-sm d-lg-none border" type="button" onClick={() => setMenuOpen(!menuOpen)}>
                            {menuOpen ? <X size={22} /> : <Menu size={22} />}
                        </button>
                    </div>

                    {/* Mobile Nav Drawer */}
                    {menuOpen && (
                        <div className="container d-lg-none pt-2 pb-3 border-top mt-2 bg-white rounded-bottom-3">
                            <div className="d-flex flex-column gap-2 fw-semibold small">
                                {navItems.map((it) => (
                                    <button
                                        key={it.key}
                                        type="button"
                                        onClick={() => goPage(it.key)}
                                        className="btn btn-link text-start text-decoration-none px-2 py-1"
                                        style={{ color: activePage === it.key ? orange : '#222' }}
                                    >
                                        {it.label}
                                    </button>
                                ))}
                                <div className="px-2 py-1 border-top small text-muted">
                                    <div><strong>Admissions Open:</strong> <span style={{ color: orange }}>{school.session_name}</span></div>
                                    <div><strong>Enquiry Timing:</strong> <span style={{ color: orange }}>{timings}</span></div>
                                </div>
                                <button type="button" onClick={() => { setMenuOpen(false); setEnquiryModal(true); }} className="btn btn-sm text-white rounded-pill mt-1" style={{ backgroundColor: orange }}>
                                    Admissions Enquiry ({school.session_name})
                                </button>
                            </div>
                        </div>
                    )}
                </nav>
            </div>

            {/* HOME PAGE */}
            {activePage === 'home' && (
                <>
                    {/* Animated Hero Section */}
                    <section
                        className="position-relative overflow-hidden py-5"
                        style={{
                            background: `linear-gradient(to bottom, ${goldTop}, ${goldBg})`,
                            minHeight: '560px',
                            display: 'flex',
                            alignItems: 'center',
                        }}
                    >
                        {/* Animated Floating Clouds */}
                        <svg className="bomps-cloud-1 position-absolute d-none d-md-block" style={{ top: '16%', left: '3%', width: 112, height: 68, zIndex: 1, pointerEvents: 'none', filter: 'drop-shadow(0 6px 10px rgba(0,0,0,0.08))' }} viewBox="0 0 120 72" fill="none">
                            <path d="M28 60h64c13 0 22-9 22-21 0-11-8-20-19-21-4-11-15-18-27-18-15 0-27 10-29 24-2-1-5-1-8-1-12 0-21 9-21 20 0 10 8 17 18 17z" fill="#e0f2fe" />
                            <path d="M28 56h64c12 0 20-8 20-19 0-10-7-18-17-19-4-10-14-16-25-16-14 0-25 9-27 22-2-1-5-1-7-1-10 0-18 8-18 17 0 9 7 16 16 16z" fill="#ffffff" />
                        </svg>
                        <svg className="bomps-cloud-2 position-absolute" style={{ bottom: '18%', left: '43%', width: 68, height: 42, zIndex: 1, pointerEvents: 'none', filter: 'drop-shadow(0 4px 8px rgba(0,0,0,0.08))' }} viewBox="0 0 120 72" fill="none">
                            <path d="M28 60h64c13 0 22-9 22-21 0-11-8-20-19-21-4-11-15-18-27-18-15 0-27 10-29 24-2-1-5-1-8-1-12 0-21 9-21 20 0 10 8 17 18 17z" fill="#bae6fd" />
                            <path d="M28 56h64c12 0 20-8 20-19 0-10-7-18-17-19-4-10-14-16-25-16-14 0-25 9-27 22-2-1-5-1-7-1-10 0-18 8-18 17 0 9 7 16 16 16z" fill="#ffffff" />
                        </svg>
                        <svg className="bomps-cloud-3 position-absolute d-none d-lg-block" style={{ top: '12%', right: '8%', width: 84, height: 50, zIndex: 1, opacity: 0.9, pointerEvents: 'none', filter: 'drop-shadow(0 4px 8px rgba(0,0,0,0.06))' }} viewBox="0 0 120 72" fill="none">
                            <path d="M28 60h64c13 0 22-9 22-21 0-11-8-20-19-21-4-11-15-18-27-18-15 0-27 10-29 24-2-1-5-1-8-1-12 0-21 9-21 20 0 10 8 17 18 17z" fill="#e0f2fe" />
                            <path d="M28 56h64c12 0 20-8 20-19 0-10-7-18-17-19-4-10-14-16-25-16-14 0-25 9-27 22-2-1-5-1-7-1-10 0-18 8-18 17 0 9 7 16 16 16z" fill="#ffffff" />
                        </svg>

                        {/* Animated Small Flying Birds */}
                        <svg className="bomps-bird-1 position-absolute" style={{ top: '24%', left: '34%', width: 22, height: 14, zIndex: 1, pointerEvents: 'none' }} viewBox="0 0 32 18" fill="none">
                            <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill="#F05C2B" />
                        </svg>
                        <svg className="bomps-bird-2 position-absolute" style={{ top: '31%', left: '54%', width: 28, height: 18, zIndex: 1, pointerEvents: 'none' }} viewBox="0 0 32 18" fill="none">
                            <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill="#F05C2B" />
                        </svg>
                        <svg className="bomps-bird-3 position-absolute d-none d-md-block" style={{ top: '18%', left: '45%', width: 18, height: 12, zIndex: 1, pointerEvents: 'none' }} viewBox="0 0 32 18" fill="none">
                            <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill="#ea580c" />
                        </svg>

                        <div className="w-100 position-relative" style={{ maxWidth: '1500px', margin: '0 auto', padding: '16px 24px', zIndex: 3 }}>
                            <div className="row align-items-center g-4">
                                <div className="col-lg-6 bomps-hero-text-in">
                                    <h1
                                        className="text-white"
                                        style={{
                                            ...heading,
                                            fontSize: 'clamp(75px, 3.6vw, 46px)',
                                            fontWeight: 500,
                                            lineHeight: 1.18,
                                            marginBottom: '26px',
                                            textShadow: '0 2px 10px rgba(0,0,0,0.06)',
                                        }}
                                    >
                                        {heroTitle}

                                        {school.address ? (
                                            <>
                                                <br />
                                                <span style={{ fontSize: '0.88em' }}>{school.address}</span>
                                            </>
                                        ) : null}
                                    </h1>
                                    <button
                                        type="button"
                                        onClick={() => setEnquiryModal(true)}
                                        className="btn text-white d-inline-flex align-items-center gap-2 shadow-sm border-0"
                                        style={{
                                            backgroundColor: orange,
                                            fontFamily: "'Montserrat', sans-serif",
                                            fontSize: '25px',
                                            fontWeight: 600,
                                            padding: '20px 24px',
                                            borderRadius: '8px',
                                        }}
                                    >
                                        <MessageSquare size={17} /> Admissions Enquiry
                                    </button>
                                </div>
                                <div className="col-lg-6 text-center bomps-hero-bird-in">
                                    <img
                                        src={cms.hero_image || '/images/themes/hero-bird.png'}
                                        alt={school.school_name}
                                        className="img-fluid bomps-mascot-float mx-auto"
                                        style={{ maxHeight: '700px', width: 'auto', objectFit: 'contain', filter: 'drop-shadow(0 18px 28px rgba(0,0,0,0.12))' }}
                                        onError={(e) => {
                                            e.currentTarget.style.display = 'none';
                                        }}
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* About Us Section */}
                    <section ref={aboutRef} className="overflow-hidden" style={{ backgroundColor: goldBg, padding: '72px 0 48px' }}>
                        <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                            <div className="row align-items-center g-4 g-lg-5">
                                <div
                                    className="col-lg-6"
                                    style={{
                                        transform: aboutVisible ? 'translateX(0)' : 'translateX(72px)',
                                        opacity: aboutVisible ? 1 : 0,
                                        transition: 'transform 0.85s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.85s ease',
                                    }}
                                >
                                    <div className="bomps-media-frame">
                                        <div className="ratio ratio-16x9 overflow-hidden" style={{ borderRadius: '18px', backgroundColor: '#111827' }}>
                                            <iframe
                                                src={toYoutubeEmbed(cms.about_video_url)}
                                                title={`${school.school_name} Journey`}
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowFullScreen
                                                style={{ border: 0 }}
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div
                                    className="col-lg-6 position-relative"
                                    style={{
                                        transform: aboutVisible ? 'translateX(0)' : 'translateX(-72px)',
                                        opacity: aboutVisible ? 1 : 0,
                                        transition: 'transform 0.85s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.85s ease',
                                    }}
                                >
                                    {/* Subtle Watermark Bird */}
                                    <svg
                                        className="position-absolute d-none d-md-block"
                                        style={{ top: '-12px', left: '-10px', width: 130, height: 130, opacity: 0.18, pointerEvents: 'none' }}
                                        viewBox="0 0 120 120"
                                        fill="none"
                                    >
                                        <path d="M32 108C26 76 34 42 56 20C50 44 62 66 86 72C68 82 54 94 46 108H32Z" fill={orange} />
                                        <path d="M68 38C76 28 90 26 98 30C90 36 88 46 92 54C78 52 70 46 68 38Z" fill={orange} />
                                    </svg>

                                    <div className="position-relative" style={{ zIndex: 1 }}>
                                        <div className="d-inline-flex align-items-center gap-2 mb-3" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                            <span style={{ ...heading, color: '#d94f21', fontSize: '16px', fontWeight: 600 }}>About Us</span>
                                            <svg width="16" height="10" viewBox="0 0 32 18" fill="none">
                                                <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill={orange} />
                                            </svg>
                                        </div>
                                        <h2
                                            style={{
                                                ...heading,
                                                color: maroon,
                                                fontSize: 'clamp(32px, 3.3vw, 42px)',
                                                fontWeight: 700,
                                                lineHeight: 1.16,
                                                marginBottom: '16px',
                                            }}
                                        >
                                            {aboutTitle}
                                        </h2>
                                        <p
                                            style={{
                                                fontFamily: "'Montserrat', sans-serif",
                                                fontSize: '14.5px',
                                                fontWeight: 500,
                                                color: '#2b2118',
                                                lineHeight: 1.75,
                                                marginBottom: '26px',
                                            }}
                                        >
                                            {aboutDesc}
                                        </p>
                                        <button
                                            type="button"
                                            onClick={() => goPage('about')}
                                            className="bomps-btn"
                                        >
                                            More Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Curriculum Features Of School */}
                    <section className="py-5" style={{ backgroundColor: goldBg }}>
                        <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                            <div className="text-center mb-5">
                                <div className="d-inline-flex align-items-center gap-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                    <span style={{ ...heading, color: '#d94f21', fontSize: '30px', fontWeight: 500 }}>Curriculum Features Of {school.school_name}</span>
                                    <svg width="15" height="10" viewBox="0 0 32 18" fill="none">
                                        <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill={orange} />
                                    </svg>
                                </div>
                            </div>
                            <div className="row g-4 justify-content-center">
                                {curriculumFeatures.map((f, i) => (
                                    <div key={i} className="col-sm-6 col-lg-3">
                                        <div className="bomps-curve-card h-100 text-center d-flex flex-column align-items-center">
                                            <div className="mb-3 d-flex align-items-center justify-content-center" style={{ height: '132px', width: '100%' }}>
                                                <img
                                                    src={f.image || defaultHeroBird}
                                                    alt={f.title}
                                                    style={{ maxHeight: '128px', maxWidth: '140px', objectFit: 'contain' }}
                                                />
                                            </div>
                                            <h6 className="bomps-curve-title fw-bold mb-2" style={{ ...heading, marginBottom: '26px', fontSize: '25px', lineHeight: 1.25 }}>
                                                {f.title}
                                            </h6>
                                            <p className="bomps-curve-desc mb-0" style={{ fontFamily: "'Montserrat', sans-serif", lineHeight: 1.65, fontSize: '18px', fontWeight: 500 }}>
                                                {f.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Why Choose */}
                    <section className="py-5" style={{ backgroundColor: goldBg }}>
                        <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                            <div className="text-center mb-5">
                                <h2 className="fw-bold" style={{ ...heading, color: maroon, fontSize: 'clamp(30px, 3vw, 40px)', lineHeight: 1.2 }}>
                                    Why Choose {school.school_name}?
                                </h2>
                            </div>
                            <div className="row g-4 justify-content-center">
                                {whyChoose.map((w, i) => {
                                    const Icon = w.icon;
                                    return (
                                        <div key={i} className="col-6 col-md-4 col-lg-2">
                                            <div className="bomps-why-card h-100 text-center d-flex flex-column align-items-center justify-content-center">
                                                {w.image ? (
                                                    <div className="mb-3 d-flex align-items-center justify-content-center" style={{ height: '74px' }}>
                                                        <img src={w.image} alt={w.title} style={{ maxHeight: '72px', maxWidth: '72px', objectFit: 'contain' }} />
                                                    </div>
                                                ) : (
                                                    <div
                                                        className="rounded-circle d-flex align-items-center justify-content-center mb-3 shadow-sm"
                                                        style={{ width: 72, height: 72, backgroundColor: w.bg || '#FFF5EE', color: w.color }}
                                                    >
                                                        <Icon size={34} />
                                                    </div>
                                                )}
                                                <div className="bomps-why-title" style={{ ...heading, fontSize: '20px', fontWeight: 500, lineHeight: 1.38 }}>
                                                    {w.title}
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </section>

                    {/* Our Learning Levels */}
                    <section className="py-5" style={{ backgroundColor: goldBg }}>
                        <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                            <div className="text-center mb-5">
                                <div className="d-inline-flex align-items-center gap-2 mb-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                    <span style={{ ...heading, color: '#d94f21', fontSize: '16px', fontWeight: 600 }}>Our Learning Levels</span>
                                    <svg width="15" height="10" viewBox="0 0 32 18" fill="none">
                                        <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill={orange} />
                                    </svg>
                                </div>
                                <h2 className="fw-bold mt-2" style={{ ...heading, color: maroon, fontSize: 'clamp(30px, 3vw, 40px)', lineHeight: 1.2 }}>
                                    We Offer An Exclusive Program For Kids
                                </h2>
                            </div>
                            <div className="row g-4">
                                {programs.map((p, i) => (
                                    <div key={i} className="col-sm-6 col-lg-3">
                                        <div className="bomps-flip-card">
                                            <div className="bomps-flip-inner">
                                                {/* Front Face: Photo + Label Bar */}
                                                <div className="bomps-flip-front">
                                                    <div style={{ flex: 1, overflow: 'hidden', backgroundColor: '#f8fafc' }}>
                                                        <img
                                                            src={p.image}
                                                            alt={p.name}
                                                            className="w-100 h-100"
                                                            style={{ objectFit: 'cover' }}
                                                        />
                                                    </div>
                                                    <div
                                                        className="d-flex align-items-center justify-content-center gap-2 px-3"
                                                        style={{
                                                            height: '54px',
                                                            backgroundColor: '#fcd37c',
                                                            borderTop: `1.5px solid ${orange}`,
                                                        }}
                                                    >
                                                        <svg width="14" height="9" viewBox="0 0 32 18" fill="none">
                                                            <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill={orange} />
                                                        </svg>
                                                        <span style={{ ...heading, color: '#2b2118', fontSize: '16.5px', fontWeight: 600 }}>{p.name}</span>
                                                    </div>
                                                </div>

                                                {/* Back Face: Dotted Border + Details */}
                                                <div className="bomps-flip-back position-relative text-start">
                                                    <span
                                                        className="position-absolute rounded-circle"
                                                        style={{ top: '12px', left: '12px', width: '12px', height: '12px', backgroundColor: '#fbbf24' }}
                                                    />
                                                    <span
                                                        className="position-absolute rounded-circle"
                                                        style={{ bottom: '12px', right: '12px', width: '14px', height: '14px', backgroundColor: maroon }}
                                                    />

                                                    <div className="d-flex flex-column gap-2" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13px', color: '#374151' }}>
                                                        <div className="d-flex align-items-center gap-2">
                                                            <Users size={15} color={maroon} />
                                                            <span><strong>Age:</strong> {p.age}</span>
                                                        </div>
                                                        <div className="d-flex align-items-center gap-2">
                                                            <Clock size={15} color={orange} />
                                                            <span>{p.duration}</span>
                                                        </div>
                                                        <div className="d-flex align-items-center gap-2">
                                                            <Calendar size={15} color="#eab308" />
                                                            <span>{p.days}</span>
                                                        </div>
                                                        <div className="d-flex align-items-start gap-2 mt-2 pt-1">
                                                            <BookOpen size={15} color={orange} className="flex-shrink-0 mt-1" />
                                                            <p className="mb-0" style={{ fontSize: '12.5px', lineHeight: 1.65, color: '#374151' }}>
                                                                {p.desc}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Student & Parent Corner: Dynamic Homework, Notifications & News */}
                    <StudentParentPortalSection
                        accentColor={orange}
                        homeworks={homeworks}
                        notices={notices}
                        news={news}
                        classes={classes}
                    />

                    {/* Read Latest News & Blog */}
                    <section className="py-5" style={{ backgroundColor: goldBg }}>
                        <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                            <div className="text-center mb-5">
                                <h2 className="fw-bold" style={{ ...heading, color: maroon, fontSize: 'clamp(30px, 3vw, 40px)', lineHeight: 1.22 }}>
                                    Read{' '}
                                    <span
                                        style={{
                                            color: orange,
                                            textDecoration: 'underline',
                                            textUnderlineOffset: '6px',
                                            textDecorationThickness: '3px',
                                        }}
                                    >
                                        {school.school_name}
                                    </span>
                                    <br />
                                    Latest News &amp; Blog
                                </h2>
                            </div>
                            <div className="row g-4 justify-content-center">
                                {newsItems.map((n, i) => (
                                    <div key={i} className="col-md-4">
                                        <div
                                            className="h-100 d-flex flex-column shadow-sm"
                                            style={{
                                                backgroundColor: '#FFF8EE',
                                                borderRadius: '18px 18px 14px 14px',
                                                overflow: 'hidden',
                                                border: '1px solid rgba(240, 92, 43, 0.16)',
                                            }}
                                        >
                                            <div style={{ padding: '0 0 14px' }}>
                                                <div
                                                    style={{
                                                        height: '210px',
                                                        overflow: 'hidden',
                                                        borderRadius: '44px 44px 28px 64px / 18px 18px 14px 36px',
                                                        background: n.bg,
                                                    }}
                                                >
                                                    <img
                                                        src={n.image}
                                                        alt={n.title}
                                                        className="w-100 h-100"
                                                        style={{ objectFit: 'cover' }}
                                                    />
                                                </div>
                                            </div>
                                            <div style={{ borderTop: '1px solid rgba(240, 92, 43, 0.45)', margin: '0 22px' }} />
                                            <div className="d-flex flex-column flex-grow-1" style={{ padding: '14px 22px 24px' }}>
                                                <div style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '12px', fontWeight: 500, color: '#e05b2c', marginBottom: '8px' }}>
                                                    {n.category}
                                                </div>
                                                <h6
                                                    className="flex-grow-1"
                                                    style={{
                                                        ...heading,
                                                        color: maroon,
                                                        fontSize: '17px',
                                                        fontWeight: 600,
                                                        lineHeight: 1.38,
                                                        marginBottom: '20px',
                                                    }}
                                                >
                                                    {n.title}
                                                </h6>
                                                <div className="text-center">
                                                    <button type="button" onClick={() => goPage('news')} className="bomps-btn bomps-btn-sm">
                                                        View Details
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                </>
            )}

            {/* ABOUT PAGE */}
            {activePage === 'about' && (() => {
                const defaultFootprint = [
                    { value: '280+', label: 'Institutions', desc: 'A growing network of educational institutions delivering excellence and shaping young minds across the nation.', color: '#F05C2B', bg: '#FFF1EB', progress: '78%', icon: GraduationCap },
                    { value: '160+', label: 'Cities', desc: 'Our presence spans across 160+ cities, making quality education accessible to communities in urban and rural areas alike.', color: '#F97316', bg: '#FFEDD5', progress: '70%', icon: Layers },
                    { value: '24+', label: 'States', desc: 'With a footprint in 24+ states, we are committed to nurturing talent and inspiring learners across India.', color: '#DC2626', bg: '#FEE2E2', progress: '62%', icon: MapPin },
                    { value: '1,00,000+', label: 'Students', desc: 'Empowering over 1,00,000+ students with world-class education, holistic development, and lifelong learning opportunities.', color: '#EAB308', bg: '#FEF9C3', progress: '88%', icon: Users },
                ];
                const footprintStats = Array.isArray(cms.footprint_stats) && cms.footprint_stats.length > 0
                    ? cms.footprint_stats.map((st, idx) => ({
                        ...defaultFootprint[idx % defaultFootprint.length],
                        value: st?.value || defaultFootprint[idx % defaultFootprint.length].value,
                        label: st?.label || defaultFootprint[idx % defaultFootprint.length].label,
                        desc: st?.desc || defaultFootprint[idx % defaultFootprint.length].desc,
                    }))
                    : defaultFootprint;

                const leader1Name = cms.leader_1_name || 'Mr. Rajeshwar Birla';
                const leader1Role = cms.leader_1_role || `Chairman, ${school.school_name}`;
                const leader1Msg = cms.leader_1_msg || `${school.school_name} carries forward a proud legacy of nation building through a high-quality education system. We have embarked on a journey to transform learning by becoming educational change agents for young minds—building a uniting culture, nurturing curiosity, and fostering sensitivity towards Society, Economy, and Environment.`;
                const leader1Img = cms.leader_1_image || 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80';

                const leader2Name = cms.leader_2_name || 'Mr. Aarav Verma';
                const leader2Role = cms.leader_2_role || `Managing Director, ${school.school_name}`;
                const leader2Msg = cms.leader_2_msg || `Education is the cornerstone of progress, and at ${school.school_name}, we are committed to revolutionizing the educational landscape. Our vision is not just about imparting knowledge; it is about instilling a sense of purpose, fostering innovation, and nurturing holistic development for tomorrow's leaders.`;
                const leader2Img = cms.leader_2_image || 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80';

                return (
                    <>
                        {/* 1. About Us Hero */}
                        <section style={{ background: `linear-gradient(to bottom, ${goldTop}, ${goldBg})`, padding: '64px 0 56px' }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="row align-items-center g-4 g-lg-5">
                                    <div className="col-lg-6">
                                        <div className="bomps-media-frame">
                                            <div className="ratio ratio-16x9 overflow-hidden" style={{ borderRadius: '18px', backgroundColor: '#111827' }}>
                                                <iframe
                                                    src={toYoutubeEmbed(cms.about_video_url)}
                                                    title={`${school.school_name} Journey`}
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowFullScreen
                                                    style={{ border: 0 }}
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div className="col-lg-6">
                                        <div className="d-inline-flex align-items-center gap-2 mb-3" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                            <span style={{ ...heading, color: '#d94f21', fontSize: '16px', fontWeight: 600 }}>About Us</span>
                                        </div>
                                        <h1 style={{ ...heading, color: maroon, fontSize: 'clamp(32px, 3.2vw, 42px)', fontWeight: 700, lineHeight: 1.16, marginBottom: '16px' }}>
                                            {aboutTitle}
                                        </h1>
                                        <p style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '14px', fontWeight: 500, color: '#2b2118', lineHeight: 1.78, marginBottom: 0 }}>
                                            {aboutDesc}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {/* 2. Our Nationwide Footprint */}
                        <section style={{ backgroundColor: goldBg, padding: '56px 0' }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="text-center mb-5">
                                    <div className="d-inline-block mb-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '3px' }}>
                                        <span style={{ ...heading, color: '#d94f21', fontSize: '14.5px', fontWeight: 600 }}>{school.school_name}</span>
                                    </div>
                                    <h2 style={{ ...heading, color: maroon, fontSize: 'clamp(30px, 3vw, 40px)', fontWeight: 700 }}>
                                        Our Nationwide Footprint
                                    </h2>
                                </div>

                                <div className="row g-4">
                                    {footprintStats.map((st, idx) => {
                                        const Icon = st.icon;
                                        return (
                                            <div key={idx} className="col-sm-6 col-lg-3">
                                                <div
                                                    className="bg-white h-100 d-flex flex-column text-center shadow-sm overflow-hidden"
                                                    style={{ borderRadius: '14px', borderTop: `4px solid ${st.color}` }}
                                                >
                                                    <div className="p-4 flex-grow-1 d-flex flex-column align-items-center">
                                                        <div
                                                            className="rounded-circle d-flex align-items-center justify-content-center mb-3"
                                                            style={{ width: 56, height: 56, backgroundColor: st.bg, color: st.color }}
                                                        >
                                                            <Icon size={26} />
                                                        </div>
                                                        <div style={{ ...heading, fontSize: '26px', fontWeight: 700, color: st.color, lineHeight: 1.15 }}>
                                                            {st.value}
                                                        </div>
                                                        <div style={{ ...heading, fontSize: '16px', fontWeight: 600, color: maroon, margin: '6px 0 12px' }}>
                                                            {st.label}
                                                        </div>
                                                        <p className="mb-4 flex-grow-1" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '12px', color: '#4b5563', lineHeight: 1.6 }}>
                                                            {st.desc}
                                                        </p>
                                                        <div className="w-100 rounded-pill overflow-hidden" style={{ height: '5px', backgroundColor: '#f1f5f9' }}>
                                                            <div className="h-100 rounded-pill" style={{ width: st.progress, backgroundColor: st.color }} />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </section>

                        {/* 3. Chairman / Leader 1 Vision */}
                        <section style={{ backgroundColor: goldBg, padding: '56px 0' }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="row align-items-center g-4 g-lg-5">
                                    <div className="col-lg-5">
                                        <div className="position-relative overflow-hidden shadow" style={{ borderRadius: '14px', backgroundColor: '#fff' }}>
                                            <img
                                                src={leader1Img}
                                                alt={leader1Name}
                                                className="w-100"
                                                style={{ height: '390px', objectFit: 'cover', display: 'block' }}
                                            />
                                            <div
                                                className="position-absolute bottom-0 start-0 text-white fw-bold px-3 py-2"
                                                style={{ backgroundColor: orange, fontFamily: "'Fredoka', sans-serif", fontSize: '16px', borderTopRightRadius: '8px' }}
                                            >
                                                {leader1Name}
                                            </div>
                                        </div>
                                    </div>
                                    <div className="col-lg-7">
                                        <div className="d-inline-block mb-3" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                            <span style={{ ...heading, color: '#d94f21', fontSize: '15px', fontWeight: 600 }}>{leader1Role}</span>
                                        </div>
                                        <h2 style={{ ...heading, color: maroon, fontSize: 'clamp(28px, 3vw, 38px)', fontWeight: 700, lineHeight: 1.18, marginBottom: '20px' }}>
                                            A Vision for <span style={{ color: orange }}>Future-Ready</span><br />Education
                                        </h2>
                                        <div style={{ borderLeft: `2px solid ${orange}`, paddingLeft: '16px', marginBottom: '22px' }}>
                                            <p className="mb-0" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13.5px', fontWeight: 500, color: '#2b2118', lineHeight: 1.75 }}>
                                                {leader1Msg}
                                            </p>
                                        </div>
                                        <div className="d-flex align-items-center gap-3">
                                            {school.logo && <img src={school.logo} alt={school.school_name} style={{ height: 42, objectFit: 'contain' }} />}
                                            <div style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '12px', color: '#1f2937' }}>
                                                <div className="fw-bold">{school.school_name}</div>
                                                <div>Trusted Excellence | Holistic Education</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {/* 4. Managing Director / Leader 2 Vision */}
                        <section style={{ backgroundColor: goldBg, padding: '48px 0 0' }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="row align-items-center g-4 g-lg-5">
                                    <div className="col-lg-7 order-2 order-lg-1 pb-lg-5">
                                        <div className="d-inline-block mb-3" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                            <span style={{ ...heading, color: '#d94f21', fontSize: '15px', fontWeight: 600 }}>{leader2Role}</span>
                                        </div>
                                        <h2 style={{ ...heading, color: maroon, fontSize: 'clamp(28px, 3vw, 38px)', fontWeight: 700, lineHeight: 1.18, marginBottom: '20px' }}>
                                            Innovating Education for<br /><span style={{ color: orange }}>Tomorrow&apos;s India</span>
                                        </h2>
                                        <div style={{ borderLeft: `2px solid ${maroon}`, paddingLeft: '16px', marginBottom: '22px' }}>
                                            <p className="mb-0" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13.5px', fontWeight: 500, color: '#2b2118', lineHeight: 1.75 }}>
                                                {leader2Msg}
                                            </p>
                                        </div>
                                        <div className="d-flex align-items-center gap-3">
                                            {school.logo && <img src={school.logo} alt={school.school_name} style={{ height: 42, objectFit: 'contain' }} />}
                                            <div style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '12px', color: '#1f2937' }}>
                                                <div className="fw-bold">{school.school_name}</div>
                                                <div>Building Purpose, Innovation &amp; Confidence</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div className="col-lg-5 order-1 order-lg-2">
                                        <div className="position-relative overflow-hidden shadow" style={{ borderRadius: '14px 14px 0 0', backgroundColor: '#e2e8f0' }}>
                                            <img
                                                src={leader2Img}
                                                alt={leader2Name}
                                                className="w-100"
                                                style={{ height: '390px', objectFit: 'cover', display: 'block' }}
                                            />
                                            <div
                                                className="position-absolute bottom-0 start-0 text-white fw-bold px-3 py-2"
                                                style={{ backgroundColor: orange, fontFamily: "'Fredoka', sans-serif", fontSize: '16px', borderTopRightRadius: '8px' }}
                                            >
                                                {leader2Name}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </>
                );
            })()}

            {/* CURRICULUM PAGE */}
            {activePage === 'curriculum' && (() => {
                const defaultPillars = [
                    {
                        title: 'Developmentally Appropriate',
                        desc: 'Our approach honours the development of the whole child, intellectually, physically, emotionally, and socially across ages.',
                        more: 'Every classroom activity is thoughtfully paced to match each child’s natural readiness, encouraging joyful curiosity without academic pressure.',
                        image: 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80',
                        borderColor: '#F05C2B',
                        iconBg: '#F05C2B',
                        icon: Users,
                    },
                    {
                        title: 'Integrated Learning',
                        desc: 'Since children learn in different ways and learn better if learning experiences are interconnected or integrated, our curriculum too is theme based and investigates ideas from multiple perspectives.',
                        more: 'Language, numeracy, science, art, and music are woven together into meaningful monthly themes so children connect concepts to real life.',
                        image: 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=800&q=80',
                        borderColor: '#DC2626',
                        iconBg: '#DC2626',
                        icon: Puzzle,
                    },
                    {
                        title: 'Creativity',
                        desc: 'We engage learners through creative learning experiences. Creative expression across learning domains is invited, encouraged and celebrated.',
                        more: 'Hands-on art studios, storytelling, role-play, and open-ended building materials help children express original ideas with confidence.',
                        image: 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80',
                        borderColor: '#EAB308',
                        iconBg: '#EAB308',
                        icon: Sparkles,
                    },
                ];
                const pillars = Array.isArray(cms.curriculum_pillars) && cms.curriculum_pillars.length > 0
                    ? cms.curriculum_pillars.map((p, idx) => ({
                        ...defaultPillars[idx % defaultPillars.length],
                        title: p?.title || defaultPillars[idx % defaultPillars.length].title,
                        desc: p?.desc || defaultPillars[idx % defaultPillars.length].desc,
                        more: p?.more || defaultPillars[idx % defaultPillars.length].more,
                        image: p?.image || defaultPillars[idx % defaultPillars.length].image,
                    }))
                    : defaultPillars;

                return (
                    <>
                        <section style={{ backgroundColor: goldBg, padding: '64px 0' }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="text-center mb-5">
                                    <div className="d-inline-flex align-items-center gap-2 mb-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                        <span style={{ ...heading, color: '#d94f21', fontSize: '15px', fontWeight: 600 }}>Our Curriculum</span>
                                        <svg width="14" height="9" viewBox="0 0 32 18" fill="none">
                                            <path d="M2 12 C8 3, 14 6, 16 10 C18 6, 24 3, 30 12 C23 9, 19 10, 16 14 C13 10, 9 9, 2 12 Z" fill={orange} />
                                        </svg>
                                    </div>
                                    <h1 className="fw-bold mt-2" style={{ ...heading, color: maroon, fontSize: 'clamp(32px, 3.2vw, 42px)', lineHeight: 1.18 }}>
                                        A Holistic Approach to<br />Education
                                    </h1>
                                </div>

                                <div className="row g-4">
                                    {pillars.map((p, i) => {
                                        const Icon = p.icon;
                                        const isOpen = expandedPillar === i;
                                        return (
                                            <div key={i} className="col-md-4">
                                                <div
                                                    className="bg-white h-100 d-flex flex-column shadow-sm overflow-hidden"
                                                    style={{
                                                        borderRadius: '16px',
                                                        border: `1.5px solid ${p.borderColor}`,
                                                    }}
                                                >
                                                    <div className="position-relative" style={{ height: '215px', backgroundColor: '#f8fafc' }}>
                                                        <img
                                                            src={p.image}
                                                            alt={p.title}
                                                            className="w-100 h-100"
                                                            style={{ objectFit: 'cover' }}
                                                        />
                                                        <div
                                                            className="position-absolute rounded-circle d-flex align-items-center justify-content-center shadow"
                                                            style={{
                                                                width: 50,
                                                                height: 50,
                                                                right: '18px',
                                                                bottom: '-22px',
                                                                backgroundColor: p.iconBg,
                                                                color: '#fff',
                                                                border: '3px solid #fff',
                                                            }}
                                                        >
                                                            <Icon size={22} />
                                                        </div>
                                                    </div>

                                                    <div className="d-flex flex-column flex-grow-1 text-center" style={{ padding: '32px 24px 24px' }}>
                                                        <h5 className="fw-bold mb-3" style={{ ...heading, color: maroon, fontSize: '19px' }}>
                                                            {p.title}
                                                        </h5>
                                                        <p className="mb-3 flex-grow-1" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13px', color: '#4b5563', lineHeight: 1.7 }}>
                                                            {p.desc}
                                                        </p>
                                                        {isOpen && (
                                                            <p className="mb-3" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '12.5px', color: '#1f2937', lineHeight: 1.65 }}>
                                                                {p.more}
                                                            </p>
                                                        )}
                                                        <div>
                                                            <button
                                                                type="button"
                                                                onClick={() => setExpandedPillar(isOpen ? null : i)}
                                                                className="btn btn-link text-decoration-none p-0 fw-semibold"
                                                                style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13px', color: p.borderColor }}
                                                            >
                                                                {isOpen ? 'Show Less ▲' : 'Read More ⌄'}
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

                        {/* Curriculum Features Grid */}
                        <section className="py-5" style={{ backgroundColor: goldBg }}>
                            <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                                <div className="text-center mb-5">
                                    <div className="d-inline-flex align-items-center gap-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                        <span style={{ ...heading, color: '#d94f21', fontSize: '16px', fontWeight: 600 }}>Curriculum Features Of {school.school_name}</span>
                                    </div>
                                </div>
                                <div className="row g-4 justify-content-center">
                                    {curriculumFeatures.map((f, i) => (
                                        <div key={i} className="col-sm-6 col-lg-3">
                                            <div className="bomps-curve-card h-100 text-center d-flex flex-column align-items-center">
                                                <div className="mb-3 d-flex align-items-center justify-content-center" style={{ height: '132px', width: '100%' }}>
                                                    <img src={f.image || defaultHeroBird} alt={f.title} style={{ maxHeight: '128px', maxWidth: '140px', objectFit: 'contain' }} />
                                                </div>
                                                <h6 className="bomps-curve-title fw-bold mb-2" style={{ ...heading, fontSize: '18.5px', lineHeight: 1.25 }}>{f.title}</h6>
                                                <p className="bomps-curve-desc mb-0" style={{ fontFamily: "'Montserrat', sans-serif", lineHeight: 1.65, fontSize: '12.5px', fontWeight: 500 }}>{f.desc}</p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </section>
                    </>
                );
            })()}

            {/* HOMEWORK PAGE */}
            {activePage === 'homework' && (
                <StudentParentPortalSection
                    accentColor={orange}
                    homeworks={homeworks}
                    notices={notices}
                    news={news}
                    classes={classes}
                    initialTab="homework"
                />
            )}

            {/* NEWS PAGE */}
            {activePage === 'news' && (
                <section style={{ backgroundColor: goldBg, padding: '64px 0' }}>
                    <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                        <div className="text-center mb-5">
                            <div className="d-inline-block mb-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                <span style={{ ...heading, color: '#d94f21', fontSize: '15px', fontWeight: 600 }}>Bright Beginnings</span>
                            </div>
                            <h1 className="fw-bold mt-2" style={{ ...heading, color: maroon, fontSize: 'clamp(32px, 3.2vw, 42px)' }}>
                                Big Headlines
                            </h1>
                        </div>
                        <div className="row g-4">
                            {newsItems.map((n, i) => {
                                const isOpen = expandedNews === i;
                                return (
                                    <div key={i} className="col-md-4">
                                        <div
                                            className="bg-white h-100 d-flex flex-column shadow-sm overflow-hidden"
                                            style={{ borderRadius: '14px' }}
                                        >
                                            <div style={{ height: '220px', background: n.bg, overflow: 'hidden' }}>
                                                <img
                                                    src={n.image}
                                                    alt={n.title}
                                                    className="w-100 h-100"
                                                    style={{ objectFit: 'cover' }}
                                                />
                                            </div>
                                            <div className="d-flex flex-column flex-grow-1" style={{ padding: '20px 22px 24px' }}>
                                                <div className="mb-3">
                                                    <span
                                                        className="d-inline-block text-white fw-semibold rounded-pill"
                                                        style={{ backgroundColor: orange, fontSize: '11.5px', padding: '4px 12px' }}
                                                    >
                                                        {n.category}
                                                    </span>
                                                </div>
                                                <h6 className="fw-bold mb-2" style={{ ...heading, color: maroon, fontSize: '16.5px', lineHeight: 1.4 }}>
                                                    {n.title}
                                                </h6>
                                                <p
                                                    className="flex-grow-1 mb-3"
                                                    style={{
                                                        fontFamily: "'Montserrat', sans-serif",
                                                        fontSize: '13px',
                                                        color: '#4b5563',
                                                        lineHeight: 1.65,
                                                    }}
                                                >
                                                    {isOpen ? n.desc : (n.desc && n.desc.length > 105 ? `${n.desc.slice(0, 105)}...` : n.desc)}
                                                </p>
                                                <div>
                                                    <button
                                                        type="button"
                                                        onClick={() => setExpandedNews(isOpen ? null : i)}
                                                        className="btn btn-link text-decoration-none p-0 fw-semibold"
                                                        style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '13px', color: maroon }}
                                                    >
                                                        {isOpen ? 'Show Less ↑' : 'Read More →'}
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
            )}

            {/* CONTACT PAGE */}
            {activePage === 'contact' && (
                <section style={{ backgroundColor: goldBg, padding: '64px 0' }}>
                    <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                        <div className="text-center mb-5">
                            <div className="d-inline-block mb-2" style={{ borderBottom: `1.5px solid ${orange}`, paddingBottom: '4px' }}>
                                <span style={{ ...heading, color: '#d94f21', fontSize: '15px', fontWeight: 600 }}>Contact Us</span>
                            </div>
                            <h1 className="fw-bold mt-2" style={{ ...heading, color: maroon, fontSize: 'clamp(32px, 3.2vw, 42px)' }}>
                                Get In Touch With {school.school_name}
                            </h1>
                        </div>
                        <div className="row g-4 align-items-stretch">
                            <div className="col-lg-5">
                                <div
                                    className="bg-white shadow-sm h-100 d-flex flex-column justify-content-center"
                                    style={{ borderRadius: '20px', padding: '36px', minHeight: '420px', border: '1.5px solid rgba(240, 92, 43, 0.25)' }}
                                >
                                    <h3 className="fw-bold mb-4" style={{ ...heading, color: maroon, fontSize: '26px' }}>Contact &amp; Schedule</h3>
                                    <div className="d-flex flex-column gap-4" style={{ fontFamily: "'Montserrat', sans-serif", fontSize: '15.5px', color: '#374151' }}>
                                        <div className="d-flex align-items-start gap-3">
                                            <div className="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style={{ width: 42, height: 42, backgroundColor: '#FFF1EB', color: orange }}>
                                                <MapPin size={20} />
                                            </div>
                                            <div>
                                                <strong className="text-dark d-block" style={{ fontSize: '14px' }}>Address</strong>
                                                <span>{school.address || 'School Campus'}</span>
                                            </div>
                                        </div>
                                        <div className="d-flex align-items-start gap-3">
                                            <div className="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style={{ width: 42, height: 42, backgroundColor: '#FFF1EB', color: orange }}>
                                                <Phone size={20} />
                                            </div>
                                            <div>
                                                <strong className="text-dark d-block" style={{ fontSize: '14px' }}>Phone</strong>
                                                <span>{school.phone}</span>
                                            </div>
                                        </div>
                                        <div className="d-flex align-items-start gap-3">
                                            <div className="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style={{ width: 42, height: 42, backgroundColor: '#FFF1EB', color: orange }}>
                                                <Mail size={20} />
                                            </div>
                                            <div>
                                                <strong className="text-dark d-block" style={{ fontSize: '14px' }}>Email</strong>
                                                <span>{school.email}</span>
                                            </div>
                                        </div>
                                        <div className="d-flex align-items-start gap-3">
                                            <div className="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style={{ width: 42, height: 42, backgroundColor: '#FFF1EB', color: orange }}>
                                                <Clock size={20} />
                                            </div>
                                            <div>
                                                <strong className="text-dark d-block" style={{ fontSize: '14px' }}>Enquiry Timings</strong>
                                                <span>{timings}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div className="col-lg-7 bomps-contact-form">
                                <EnquiryBox schoolCode={school.school_code} classes={classes} accentColor={orange} />
                            </div>
                        </div>
                    </div>
                </section>
            )}

            {/* Ready to Begin CTA Banner */}
            <section className="py-5 text-white text-center" style={{ backgroundColor: orange }}>
                <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                    <h2 className="fw-bold mb-2" style={heading}>
                        Ready to Begin Your Child&apos;s <span style={{ color: '#ffe066' }}>Learning Journey?</span>
                    </h2>
                    <p className="small opacity-90 mb-4">Schedule a campus visit or speak with our admissions team today.</p>
                    <div className="d-flex justify-content-center gap-3 flex-wrap">
                        {school.phone && (
                            <a href={`tel:${school.phone}`} className="btn btn-light fw-bold px-4 rounded-3" style={{ color: '#222' }}>
                                Call Us
                            </a>
                        )}
                        <button type="button" onClick={() => setEnquiryModal(true)} className="btn btn-outline-light fw-bold px-4 rounded-3">
                            Contact Us
                        </button>
                    </div>
                </div>
            </section>

            {/* 4-Column Schedule, Location & Map Pre-Footer */}
            <section className="py-5" style={{ backgroundColor: cream }}>
                <div className="w-100" style={{ maxWidth: '1500px', margin: '0 auto', padding: '0 24px' }}>
                    <div className="row g-4 align-items-start">
                        <div className="col-12 col-sm-6 col-lg-3">
                            {(school.footer_logo || school.logo) && <img src={school.footer_logo || school.logo} alt={school.school_name} style={{ maxHeight: 72, maxWidth: 140, objectFit: 'contain' }} className="mb-2" />}
                            <h6 className="fw-bold mb-1" style={{ ...heading, color: maroon }}>{school.school_name}</h6>
                            {school.affiliated_code && <div className="small fw-semibold text-dark mb-1">Affiliated Code: {school.affiliated_code}</div>}
                            <p className="small text-secondary mb-0" style={{ lineHeight: 1.6 }}>{aboutDesc.slice(0, 150)}</p>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <h6 className="fw-bold mb-3" style={{ color: orange, borderBottom: `2px solid ${orange}`, display: 'inline-block', paddingBottom: 3 }}>SCHEDULE</h6>
                            <table className="table table-sm table-bordered small mb-0 bg-white">
                                <thead style={{ backgroundColor: goldBg }}>
                                    <tr><th>Day</th><th>Opening Hours</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>School Timings<br /><span className="text-muted">Monday to Friday</span></td><td>{schoolTimings}</td></tr>
                                    <tr><td>Enquiry Timings</td><td>Mon - Sat<br />{timings}</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <h6 className="fw-bold mb-3" style={{ color: orange, borderBottom: `2px solid ${orange}`, display: 'inline-block', paddingBottom: 3 }}>LOCATION</h6>
                            <div className="small text-secondary d-flex flex-column gap-2">
                                <div><MapPin size={13} className="me-1" style={{ color: orange }} /><strong>Address:</strong> {school.address || 'Campus Address'}</div>
                                {school.phone && <div><Phone size={13} className="me-1" style={{ color: orange }} /><strong>Contact Number:</strong> {school.phone}</div>}
                                <div><Clock size={13} className="me-1" style={{ color: orange }} /><strong>Enquiry Timings:</strong> {timings}</div>
                            </div>
                        </div>
                        <div className="col-12 col-sm-6 col-lg-3">
                            <h6 className="fw-bold mb-3" style={{ color: orange, borderBottom: `2px solid ${orange}`, display: 'inline-block', paddingBottom: 3 }}>Find Us On Map</h6>
                            <div className="rounded-3 overflow-hidden bg-white" style={{ height: 155, border: `1px solid ${orange}` }}>
                                <iframe
                                    title="School Location Map"
                                    width="100%"
                                    height="155"
                                    style={{ border: 0 }}
                                    loading="lazy"
                                    src={`https://maps.google.com/maps?q=${encodeURIComponent(school.address || school.school_name)}&t=&z=14&ie=UTF8&iwloc=&output=embed`}
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Bottom Maroon Copyright Strip */}
            <footer className="text-white py-3 px-3 small" style={{ backgroundColor: maroon }}>
                <div className="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>&copy; {school.school_name}, All rights reserved.</div>
                    <div className="d-flex align-items-center gap-3">
                        <button type="button" onClick={() => goPage('about')} className="btn btn-link text-white text-decoration-none p-0 small">About Us</button>
                        <span>|</span>
                        <button type="button" onClick={() => goPage('curriculum')} className="btn btn-link text-white text-decoration-none p-0 small">Curriculum</button>
                        <span>|</span>
                        <Link to={`/school?school_code=${encodeURIComponent(school.school_code)}`} className="text-warning text-decoration-none">ERP Login</Link>
                    </div>
                </div>
            </footer>

            {/* Scroll To Top */}
            <button
                type="button"
                onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
                className="btn text-white rounded-circle shadow position-fixed"
                style={{ bottom: 20, right: 20, width: 42, height: 42, backgroundColor: orange, zIndex: 40 }}
                title="Back to top"
            >
                <ArrowUp size={18} />
            </button>

            {/* Admissions Enquiry Modal */}
            {enquiryModal && (
                <div className="modal show d-block" style={{ backgroundColor: 'rgba(15, 23, 42, 0.55)', zIndex: 1050 }}>
                    <div className="modal-dialog modal-dialog-centered">
                        <div className="modal-content border-0 rounded-4 overflow-hidden">
                            <div className="modal-header text-white border-0" style={{ backgroundColor: orange }}>
                                <h6 className="modal-title fw-bold" style={heading}>Admissions Enquiry — {school.school_name}</h6>
                                <button type="button" className="btn-close btn-close-white" onClick={() => setEnquiryModal(false)} />
                            </div>
                            <div className="modal-body p-0">
                                <EnquiryBox schoolCode={school.school_code} classes={classes} accentColor={orange} />
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

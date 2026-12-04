import React, { useState } from 'react';
import {
    ArrowRight,
    ArrowUpRight,
    Award,
    BookOpen,
    Building2,
    Camera,
    CheckCircle2,
    ChevronDown,
    ChevronRight,
    Compass,
    Globe,
    GraduationCap,
    Heart,
    Home,
    Lightbulb,
    Mail,
    MapPin,
    MessageSquare,
    Phone,
    ShieldCheck,
    Smile,
    Sparkles,
    Target,
    Trophy,
    Users,
    X,
} from 'lucide-react';
import { apiRequest } from '../../../services/api';
import StudentParentPortalSection from '../../../components/public/StudentParentPortalSection';

const MAROON = '#7b1f24';
const MAROON_DARK = '#4c1117';
const IVORY = '#faf8f4';
const CREAM = '#f3eee5';
const SAND = '#eee7da';
const GOLD_LIGHT = '#e5c992';
const BADGE_BG = '#f8e9b6';
const TEXT_DARK = '#20201e';
const TEXT_MUTED = '#69655e';

function IconBadge({ icon: Icon, dark = false }) {
    return (
        <div
            className="d-inline-flex align-items-center justify-content-center flex-shrink-0"
            style={{
                width: 58,
                height: 58,
                borderRadius: 18,
                backgroundColor: dark ? 'rgba(255,255,255,0.1)' : BADGE_BG,
                border: dark ? '1px solid rgba(255,255,255,0.22)' : 'none',
                color: dark ? '#ffffff' : MAROON,
            }}
        >
            <Icon size={24} />
        </div>
    );
}

function BreadcrumbBar({ label, goPage }) {
    return (
        <nav
            aria-label="Breadcrumb"
            style={{
                backgroundColor: 'rgba(255,255,255,0.82)',
                borderBottom: '1px solid rgba(123,31,36,0.08)',
            }}
        >
            <div
                className="bomis-wrap d-flex align-items-center gap-2 py-2"
                style={{ fontSize: '11px', fontWeight: 700, letterSpacing: '0.06em' }}
            >
                <button
                    type="button"
                    onClick={() => goPage('home')}
                    className="btn btn-link p-0 text-decoration-none d-inline-flex align-items-center gap-1"
                    style={{ color: MAROON, fontSize: '11px', fontWeight: 700 }}
                >
                    <Home size={12} />
                    <span>Home</span>
                </button>
                <ChevronRight size={12} style={{ color: '#aaa096' }} />
                <span style={{ color: '#716b63' }}>{label}</span>
            </div>
        </nav>
    );
}

function InnerHero({ eyebrow, title, summary, serif }) {
    return (
        <section
            className="text-white"
            style={{
                backgroundImage: 'linear-gradient(120deg, #3E0E13 0%, #6D1920 55%, #A54334 115%)',
                borderRadius: '0 0 30px 30px',
                padding: '72px 0',
            }}
        >
            <div className="bomis-wrap">
                <div className="row align-items-center g-4 g-lg-5">
                    <div className="col-lg-7">
                        <div
                            className="text-uppercase fw-bold mb-3"
                            style={{ color: GOLD_LIGHT, fontSize: '11px', letterSpacing: '0.17em' }}
                        >
                            {eyebrow}
                        </div>
                        <h1
                            className="mb-0 text-white"
                            style={{
                                ...serif,
                                fontSize: 'clamp(2.5rem, 4.4vw, 4.6rem)',
                                fontWeight: 400,
                                lineHeight: 1.06,
                                maxWidth: 760,
                            }}
                        >
                            {title}
                        </h1>
                    </div>
                    <div className="col-lg-5">
                        <div
                            style={{
                                backgroundColor: 'rgba(255,255,255,0.075)',
                                border: '1px solid rgba(255,255,255,0.16)',
                                borderRadius: 18,
                                padding: '22px 24px',
                                ...serif,
                                fontSize: '18.5px',
                                lineHeight: 1.55,
                                color: 'rgba(255,255,255,0.82)',
                            }}
                        >
                            {summary}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}

function HeroVisual({ src, alt }) {
    return (
        <section style={{ backgroundColor: IVORY, paddingTop: 42 }}>
            <div className="bomis-wrap">
                <figure
                    className="mb-0 overflow-hidden shadow-sm"
                    style={{
                        backgroundColor: '#EBE6DD',
                        border: `8px solid ${IVORY}`,
                        borderRadius: 30,
                    }}
                >
                    <img
                        src={src}
                        alt={alt}
                        className="w-100 d-block object-fit-cover"
                        style={{ maxHeight: 500 }}
                    />
                </figure>
            </div>
        </section>
    );
}

function BottomPageCta({ eyebrow, title, primaryLabel, primaryPage, secondaryLabel, secondaryPage, goPage, serif }) {
    return (
        <section
            className="text-white"
            style={{
                backgroundColor: MAROON,
                backgroundImage: 'radial-gradient(circle at 80% 20%, rgba(218,176,98,0.18), transparent 28%)',
                padding: '54px 0',
            }}
        >
            <div className="bomis-wrap">
                <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                    <div>
                        <div
                            className="text-uppercase fw-bold mb-2"
                            style={{ color: GOLD_LIGHT, fontSize: '11px', letterSpacing: '0.17em' }}
                        >
                            {eyebrow}
                        </div>
                        <h2
                            className="mb-0 text-white"
                            style={{ ...serif, fontWeight: 400, maxWidth: 760 }}
                        >
                            {title}
                        </h2>
                    </div>
                    <div className="d-flex flex-wrap align-items-center gap-4 flex-shrink-0">
                        <button
                            type="button"
                            onClick={() => goPage(primaryPage)}
                            className="btn bomis-pill bg-white fw-bold text-uppercase border-0 shadow-sm"
                            style={{ color: MAROON, padding: '13px 28px', fontSize: '11.5px', letterSpacing: '0.08em' }}
                        >
                            {primaryLabel}
                        </button>
                        <button
                            type="button"
                            onClick={() => goPage(secondaryPage)}
                            className="btn btn-link text-white text-decoration-none p-0 fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                            style={{ fontSize: '12px', letterSpacing: '0.08em', borderBottom: '1px solid rgba(255,255,255,0.45)', borderRadius: 0, paddingBottom: 3 }}
                        >
                            <span>{secondaryLabel}</span>
                            <ArrowUpRight size={14} />
                        </button>
                    </div>
                </div>
            </div>
        </section>
    );
}

export default function ThemeTwoSubPages({
    activePage,
    school,
    cms,
    notices,
    homeworks = [],
    news = [],
    classes,
    stages,
    leaders,
    galleryPhotos,
    aboutDesc,
    goPage,
    serif,
}) {
    const [expandedLeader, setExpandedLeader] = useState(null);
    const [openAccordion, setOpenAccordion] = useState(0);
    const [activeStory, setActiveStory] = useState(null);
    const [lightboxItem, setLightboxItem] = useState(null);

    // Admission enquiry form state
    const [admForm, setAdmForm] = useState({
        student_name: '',
        dob: '',
        class_id: '',
        current_school: '',
        parent_name: '',
        city: '',
        phone: '',
        email: '',
        preferred_contact: 'Phone call',
        transport: 'Not sure yet',
        visit_date: '',
        source: 'Google search',
        notes: '',
    });
    const [admSubmitting, setAdmSubmitting] = useState(false);
    const [admStatus, setAdmStatus] = useState(null);

    // Contact form state
    const [contactForm, setContactForm] = useState({
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: '',
    });
    const [contactSubmitting, setContactSubmitting] = useState(false);
    const [contactStatus, setContactStatus] = useState(null);

    const submitAdmission = async (e) => {
        e.preventDefault();
        setAdmSubmitting(true);
        setAdmStatus(null);
        try {
            const payload = {
                name: admForm.student_name || admForm.parent_name,
                phone: admForm.phone,
                email: admForm.email,
                class_id: admForm.class_id,
                address: [
                    admForm.city ? `City: ${admForm.city}` : '',
                    admForm.parent_name ? `Parent: ${admForm.parent_name}` : '',
                    admForm.preferred_contact ? `Contact: ${admForm.preferred_contact}` : '',
                    admForm.transport ? `Transport: ${admForm.transport}` : '',
                    admForm.visit_date ? `Visit: ${admForm.visit_date}` : '',
                    admForm.notes || '',
                ]
                    .filter(Boolean)
                    .join(' | '),
            };
            const res = await apiRequest(`/api/school/public-site/${school.school_code}/enquiry`, {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            setAdmStatus({ type: 'success', text: res.message || 'Admission enquiry submitted successfully!' });
            setAdmForm({
                student_name: '',
                dob: '',
                class_id: '',
                current_school: '',
                parent_name: '',
                city: '',
                phone: '',
                email: '',
                preferred_contact: 'Phone call',
                transport: 'Not sure yet',
                visit_date: '',
                source: 'Google search',
                notes: '',
            });
        } catch (err) {
            setAdmStatus({ type: 'danger', text: err.message || 'Unable to submit enquiry right now.' });
        } finally {
            setAdmSubmitting(false);
        }
    };

    const submitContact = async (e) => {
        e.preventDefault();
        setContactSubmitting(true);
        setContactStatus(null);
        try {
            const payload = {
                name: contactForm.name,
                phone: contactForm.phone,
                email: contactForm.email,
                address: [contactForm.subject ? `Subject: ${contactForm.subject}` : '', contactForm.message].filter(Boolean).join(' | '),
            };
            const res = await apiRequest(`/api/school/public-site/${school.school_code}/enquiry`, {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            setContactStatus({ type: 'success', text: res.message || 'Thank you! Your message has been sent.' });
            setContactForm({ name: '', phone: '', email: '', subject: '', message: '' });
        } catch (err) {
            setContactStatus({ type: 'danger', text: err.message || 'Unable to send message right now.' });
        } finally {
            setContactSubmitting(false);
        }
    };

    const trustItems = [
        { icon: ShieldCheck, title: 'Registered Educational Trust', desc: 'Committed to accessible, value-based K–12 education with transparent governance.' },
        { icon: Globe, title: 'National Area of Operation', desc: 'Aligned with modern national curriculum standards while rooted in local community.' },
        { icon: Building2, title: 'Urban–Rural Amenities', desc: 'Bridging urban educational quality and modern learning infrastructure for all families.' },
        { icon: Heart, title: 'Social Responsibility', desc: 'Instilling empathy, community service, and environmental stewardship in learners.' },
        { icon: Users, title: 'Human Resource Development', desc: 'Empowering teachers through continuous training and contemporary pedagogy.' },
        { icon: BookOpen, title: 'Diffusion of Knowledge', desc: 'Promoting reading, scientific inquiry, cultural expression, and lifelong learning.' },
    ];

    const coreValues = [
        { icon: Sparkles, title: 'Aspiration', desc: 'Encouraging every learner to dream purposefully and strive for personal excellence.' },
        { icon: Users, title: 'Collaboration', desc: 'Learning together with respect, teamwork, and shared responsibility.' },
        { icon: ShieldCheck, title: 'Integrity', desc: 'Acting honestly and standing by strong ethical principles in every setting.' },
        { icon: Trophy, title: 'Resilience', desc: 'Developing courage, adaptability, and calm determination through challenges.' },
        { icon: Smile, title: 'Happiness', desc: 'Creating joyful classrooms where curiosity thrives without fear.' },
        { icon: Lightbulb, title: 'Creativity', desc: 'Nurturing original thinking across arts, sciences, and problem-solving.' },
        { icon: Award, title: 'Respect', desc: 'Valuing every individual, perspective, culture, and shared space.' },
        { icon: Heart, title: 'Kindness', desc: 'Building a caring school community grounded in empathy and warmth.' },
    ];

    const methodologyItems = [
        { icon: Compass, title: 'Inquiry & exploration', desc: 'Lessons begin with questions, observation, and hands-on discovery rather than rote memorisation.' },
        { icon: Users, title: 'Collaboration', desc: 'Group projects, discussions, and peer learning strengthen communication and teamwork.' },
        { icon: Target, title: 'Application & reflection', desc: 'Learners apply concepts to real-world tasks and reflect regularly on their progress.' },
        { icon: Sparkles, title: 'Technology with purpose', desc: 'Digital tools and smart classrooms enhance understanding while preserving human connection.' },
    ];

    const campusLifeCards = [
        {
            num: '01',
            icon: Trophy,
            title: 'Sport & wellbeing',
            desc: 'Structured physical education, team games, yoga, and outdoor play that build stamina, teamwork, and healthy daily habits.',
            image: '/images/theme2/campus-5.webp',
        },
        {
            num: '02',
            icon: Sparkles,
            title: 'Arts & expression',
            desc: 'Music, dance, visual arts, drama, and cultural celebrations that give every child space to create and perform with confidence.',
            image: '/images/theme2/gallery-2.webp',
        },
        {
            num: '03',
            icon: Award,
            title: 'Leadership & service',
            desc: 'Student councils, house activities, assemblies, and community initiatives that nurture responsibility, voice, and care for others.',
            image: '/images/theme2/campus-4.webp',
        },
    ];

    const admissionSteps = [
        { num: '01', title: 'Enquire', desc: 'Share basic details about your child online or at our admissions desk.' },
        { num: '02', title: 'Visit', desc: 'Tour the campus, meet our educators, and experience the learning environment.' },
        { num: '03', title: 'Documents', desc: 'Submit birth certificate, photographs, and previous academic records.' },
        { num: '04', title: 'Confirmation', desc: 'Complete registration formalities and welcome your child to the school.' },
    ];

    const admissionAccordions = [
        {
            title: 'General admission guidance',
            content: (
                <ul className="mb-0 ps-3 d-flex flex-column gap-2" style={{ color: TEXT_MUTED, fontSize: '15px', lineHeight: 1.7 }}>
                    <li>Admissions are open across Early Years, Primary, Middle, and Senior School subject to seat availability.</li>
                    <li>Interaction sessions are friendly and age-appropriate, designed to understand the child’s readiness.</li>
                    <li>Parents are encouraged to visit the campus together with their child before completing enrolment.</li>
                    <li>Transfer Certificate (TC) from the previous recognised school is required for Grade II onward.</li>
                    <li>All fee structures and academic schedules are shared transparently at the admissions office.</li>
                </ul>
            ),
        },
        {
            title: 'Documents normally required',
            content: (
                <div>
                    <div className="row g-2 mb-3" style={{ fontSize: '14.5px', color: TEXT_DARK }}>
                        {[
                            'Copy of Birth Certificate',
                            '4 passport-size student photographs',
                            '2 photographs each of parents / guardians',
                            'Previous class report card / progress record',
                            'Original Transfer Certificate (Grade II+)',
                            'Student Aadhaar Card copy (if available)',
                            'Parent ID & address proof',
                            'Medical / immunisation record',
                        ].map((doc, idx) => (
                            <div key={idx} className="col-md-6 d-flex align-items-center gap-2">
                                <CheckCircle2 size={15} style={{ color: MAROON }} className="flex-shrink-0" />
                                <span>{doc}</span>
                            </div>
                        ))}
                    </div>
                    <div className="small" style={{ color: TEXT_MUTED }}>
                        Note: Original documents may be requested for verification at the time of admission confirmation.
                    </div>
                </div>
            ),
        },
        {
            title: 'Indicative age guidance',
            content: (
                <div>
                    <div className="table-responsive">
                        <table className="table table-sm mb-2" style={{ fontSize: '14.5px' }}>
                            <thead>
                                <tr style={{ borderBottom: '1px solid #ded7ca' }}>
                                    <th className="py-2 text-uppercase" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.08em' }}>Entry stage</th>
                                    <th className="py-2 text-uppercase" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.08em' }}>Indicative age</th>
                                </tr>
                            </thead>
                            <tbody style={{ color: TEXT_DARK }}>
                                {[
                                    ['Nursery / K1', '3+ years'],
                                    ['LKG / K2', '4+ years'],
                                    ['UKG / K3', '5+ years'],
                                    ['Grade I', '6+ years'],
                                    ['Grade II onward', 'Based on previous completed grade'],
                                ].map(([stage, age], idx) => (
                                    <tr key={idx}>
                                        <td className="py-2 fw-semibold">{stage}</td>
                                        <td className="py-2" style={{ color: TEXT_MUTED }}>{age}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <div className="small" style={{ color: TEXT_MUTED }}>
                        Age criteria follow NEP 2020 and CBSE / state cut-off norms for the academic session.
                    </div>
                </div>
            ),
        },
        {
            title: 'Common questions',
            content: (
                <div className="d-flex flex-column gap-3" style={{ fontSize: '14.5px' }}>
                    <div>
                        <div className="fw-bold mb-1" style={{ color: TEXT_DARK }}>How do we reserve a seat?</div>
                        <div style={{ color: TEXT_MUTED }}>Submit an admission enquiry first; our admissions team will confirm seat availability and guide you through registration.</div>
                    </div>
                    <div>
                        <div className="fw-bold mb-1" style={{ color: TEXT_DARK }}>Can we visit the campus before applying?</div>
                        <div style={{ color: TEXT_MUTED }}>Yes, campus tours are available Monday to Saturday between 9:00 AM and 3:00 PM with prior appointment.</div>
                    </div>
                    <div>
                        <div className="fw-bold mb-1" style={{ color: TEXT_DARK }}>Is there an entrance test?</div>
                        <div style={{ color: TEXT_MUTED }}>For Early Years, we conduct an informal interaction. For Primary and above, a grade-appropriate readiness assessment helps us support the student.</div>
                    </div>
                </div>
            ),
        },
    ];

    const fallbackNews = [
        {
            id: 'n1',
            title: `Admissions Open for ${school.session_name} Academic Session`,
            date: '30 JUL 2026',
            image: '/images/theme2/article-1.webp',
            description: `Registrations and campus visits are now open across Early Years, Primary, Middle, and Senior School at ${school.school_name}.`,
        },
        {
            id: 'n2',
            title: 'Annual Science & Robotics Exhibition Highlights',
            date: '15 JUL 2026',
            image: null,
            description: 'Students showcased working prototypes, environmental solutions, and coding projects to visiting parents and educators.',
        },
        {
            id: 'n3',
            title: 'Inter-House Sports & Yoga Wellness Week',
            date: '21 JUN 2026',
            image: null,
            description: 'A week dedicated to fitness, mindfulness, team spirit, and joyful outdoor participation across all grades.',
        },
    ];

    const newsItems = notices.length > 0
        ? notices.map((n, idx) => ({
            id: n.id || idx,
            title: n.title,
            date: String(n.created_at || '').slice(0, 10) || 'RECENT',
            image: idx === 0 ? '/images/theme2/article-1.webp' : null,
            description: n.description || 'Official school update and circular.',
        }))
        : fallbackNews;

    const pastEvents = [
        {
            title: 'Academic Expo & Learning Showcase',
            date: '24 Oct 2026',
            image: '/images/theme2/campus-2.webp',
            desc: 'Learners presented interdisciplinary projects across science, humanities, art, and mathematics.',
        },
        {
            title: 'Investiture Ceremony & Student Council',
            date: '01 Aug 2026',
            image: '/images/theme2/campus-4.webp',
            desc: 'Newly elected house captains and student leaders took their oath of service and responsibility.',
        },
    ];

    const articleItems = [
        {
            title: 'Why joyful foundations matter in the early years',
            date: '27 JUL 2026',
            image: '/images/theme2/campus-1.webp',
            excerpt: 'How curiosity-led classrooms help young learners develop language, confidence, and emotional security naturally.',
            author: leaders[0]?.name || 'Principal',
            role: leaders[0]?.role || 'Principal',
        },
        {
            title: 'Balancing academic rigour with character and empathy',
            date: '14 JUL 2026',
            image: '/images/theme2/gallery-2.webp',
            excerpt: 'Education achieves its highest purpose when knowledge is paired with integrity, collaboration, and care.',
            author: leaders[1]?.name || 'Managing Director',
            role: leaders[1]?.role || 'Managing Director',
        },
        {
            title: 'Partnering with families for whole-child growth',
            date: '02 JUL 2026',
            image: '/images/theme2/campus-3.webp',
            excerpt: 'When home and school share common values and open dialogue, every child feels supported to thrive.',
            author: school.school_name,
            role: 'Editorial Team',
        },
    ];

    const albumCards = [
        ...galleryPhotos.map((g, idx) => ({
            ...g,
            tag: idx % 2 === 0 ? 'SCHOOL LIFE' : 'CAMPUS ALBUM',
            desc: `Moments from ${g.title.toLowerCase()} at ${school.school_name}.`,
            count: `${8 + idx * 2} PHOTOGRAPHS`,
        })),
        {
            title: 'Yoga & Morning Wellness',
            image: '/images/theme2/campus-2.webp',
            tag: 'WELLBEING',
            desc: `Daily mindfulness, yoga, and physical activity sessions for students.`,
            count: '12 PHOTOGRAPHS',
        },
        {
            title: 'Annual Cultural Showcase',
            image: '/images/theme2/campus-5.webp',
            tag: 'CELEBRATIONS',
            desc: `Stage performances, music, dance, and student creative expression.`,
            count: '16 PHOTOGRAPHS',
        },
        {
            title: 'STEAM & Innovation Lab',
            image: '/images/theme2/article-1.webp',
            tag: 'ACADEMICS',
            desc: `Hands-on robotics, science experiments, and collaborative discovery.`,
            count: '10 PHOTOGRAPHS',
        },
    ];

    return (
        <div style={{ backgroundColor: IVORY }}>
            {/* HOMEWORK PAGE */}
            {activePage === 'homework' && (
                <>
                    <section style={{ background: `linear-gradient(135deg, ${MAROON_DARK}, ${MAROON})`, color: '#fff', padding: '56px 0' }}>
                        <div className="bomis-wrap">
                            <div className="text-uppercase fw-bold mb-2" style={{ color: GOLD_LIGHT, fontSize: '11px', letterSpacing: '1.6px' }}>
                                STUDENT &amp; PARENT PORTAL
                            </div>
                            <h1 className="mb-2" style={{ ...serif, fontSize: 'clamp(32px, 3.6vw, 48px)', fontWeight: 500 }}>
                                Daily Homework &amp; Notices
                            </h1>
                            <p className="mb-0" style={{ color: 'rgba(255,255,255,0.85)', maxWidth: 620, fontSize: '14.5px' }}>
                                Filter by your class to view daily homework assignments, submission dates, and live school circulars from {school.school_name}.
                            </p>
                        </div>
                    </section>
                    <StudentParentPortalSection
                        accentColor={MAROON}
                        homeworks={homeworks}
                        notices={notices}
                        news={news}
                        classes={classes}
                        initialTab="homework"
                    />
                </>
            )}

            {/* 1. ABOUT PAGE */}
            {activePage === 'about' && (
                <>
                    <BreadcrumbBar label="About" goPage={goPage} />
                    <InnerHero
                        eyebrow="OUR SCHOOL"
                        title="Education for open minds and purposeful lives."
                        summary="A contemporary K–12 learning community where every child is known, challenged, and encouraged to grow with confidence and character."
                        serif={serif}
                    />
                    <HeroVisual src="/images/theme2/campus-1.webp" alt={school.school_name} />

                    {/* Introduction */}
                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-start g-4 g-lg-5">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        ABOUT {school.school_name}
                                    </div>
                                    <h2 style={{ ...serif, fontWeight: 400, color: TEXT_DARK }}>
                                        A complete education journey, <em style={{ color: MAROON }}>guided by purpose.</em>
                                    </h2>
                                </div>
                                <div className="col-lg-5">
                                    <p className="mb-4" style={{ color: TEXT_MUTED, fontSize: '18px', lineHeight: 1.7 }}>
                                        {aboutDesc}
                                    </p>
                                    <button
                                        type="button"
                                        onClick={() => goPage('contact')}
                                        className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                        style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: `1px solid ${MAROON}`, borderRadius: 0, paddingBottom: 3 }}
                                    >
                                        <span>Plan a campus visit</span>
                                        <ArrowUpRight size={14} />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Mission & Vision */}
                    <section style={{ backgroundColor: MAROON_DARK, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row g-4">
                                {[
                                    {
                                        num: '01',
                                        icon: Target,
                                        eyebrow: 'WHAT WE DO EVERY DAY',
                                        title: 'Our Mission',
                                        text: `To provide a joyful, student-centred K–12 education that blends academic depth, experiential discovery, technology, and strong moral values so every child thrives.`,
                                    },
                                    {
                                        num: '02',
                                        icon: Compass,
                                        eyebrow: 'WHERE WE ARE GOING',
                                        title: 'Our Vision',
                                        text: `To nurture curious thinkers, compassionate citizens, and confident leaders prepared to contribute meaningfully to a rapidly evolving world.`,
                                    },
                                ].map((card) => (
                                    <div key={card.num} className="col-lg-6">
                                        <article
                                            className="h-100 text-white"
                                            style={{
                                                backgroundColor: 'rgba(255,255,255,0.055)',
                                                border: '1px solid rgba(255,255,255,0.14)',
                                                borderRadius: 22,
                                                padding: '44px 38px',
                                            }}
                                        >
                                            <div className="d-flex align-items-center justify-content-between mb-4">
                                                <span style={{ ...serif, fontSize: '34px', color: 'rgba(255,255,255,0.28)' }}>{card.num}</span>
                                                <IconBadge icon={card.icon} dark />
                                            </div>
                                            <div className="text-uppercase fw-bold mb-2" style={{ color: GOLD_LIGHT, fontSize: '11px', letterSpacing: '0.16em' }}>
                                                {card.eyebrow}
                                            </div>
                                            <h2 className="text-white mb-3" style={{ ...serif, fontWeight: 400 }}>{card.title}</h2>
                                            <p className="mb-0" style={{ color: 'rgba(255,255,255,0.74)', fontSize: '16px', lineHeight: 1.7 }}>
                                                {card.text}
                                            </p>
                                        </article>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Leadership Stories */}
                    <section style={{ backgroundColor: '#ffffff', padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        SCHOOL LEADERSHIP
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>
                                        Thoughtful leadership. A shared educational purpose.
                                    </h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Our Principal, Managing Director, and Trust guide every decision around student wellbeing, academic quality, and character.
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
                                        <div key={i} className="col-lg-4">
                                            <div
                                                className="h-100 d-flex flex-column overflow-hidden"
                                                style={{ backgroundColor: '#FFFDF9', border: '1px solid rgba(123,31,36,0.1)', borderRadius: 22 }}
                                            >
                                                <div
                                                    className="d-flex align-items-center justify-content-center text-white"
                                                    style={{
                                                        height: 150,
                                                        background: 'radial-gradient(circle at 50% 30%, #842A2E, #4C1117)',
                                                    }}
                                                >
                                                    <span style={{ ...serif, fontSize: '40px', fontWeight: 500 }}>{initials}</span>
                                                </div>
                                                <div className="p-4 d-flex flex-column flex-grow-1">
                                                    <div className="text-uppercase fw-bold mb-1" style={{ color: MAROON, fontSize: '10.5px', letterSpacing: '0.14em' }}>
                                                        {l.role}
                                                    </div>
                                                    <h3 className="mb-3" style={{ ...serif, fontSize: '28px', color: TEXT_DARK, fontWeight: 400 }}>
                                                        {l.name}
                                                    </h3>
                                                    <p className="fst-italic mb-3" style={{ ...serif, fontSize: '15px', color: TEXT_DARK }}>
                                                        &ldquo;{l.quote}&rdquo;
                                                    </p>
                                                    <p className="flex-grow-1 mb-3" style={{ color: TEXT_MUTED, fontSize: '14px', lineHeight: 1.65 }}>
                                                        {isOpen ? l.msg : `${l.msg.slice(0, 150)}${l.msg.length > 150 ? '...' : ''}`}
                                                    </p>
                                                    <div>
                                                        <button
                                                            type="button"
                                                            onClick={() => setExpandedLeader(isOpen ? null : i)}
                                                            className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                                            style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.1em', borderBottom: `1px solid ${MAROON}`, borderRadius: 0 }}
                                                        >
                                                            <span>{isOpen ? 'Show less' : 'Read full message'}</span>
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

                    {/* Trust & Objective Section */}
                    <section style={{ backgroundColor: CREAM, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="text-center mx-auto mb-5" style={{ maxWidth: 780 }}>
                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                    OUR OBJECTIVE
                                </div>
                                <h2 className="mb-3" style={{ ...serif, fontWeight: 400 }}>
                                    Foundation &amp; <em style={{ color: MAROON }}>Educational Trust</em>
                                </h2>
                                <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16.5px', lineHeight: 1.65 }}>
                                    Built on long-term educational stewardship, community upliftment, and strong institutional values.
                                </p>
                            </div>
                            <div className="row g-3">
                                {trustItems.map((item, idx) => (
                                    <div key={idx} className="col-md-6 col-lg-4">
                                        <div
                                            className="h-100"
                                            style={{
                                                backgroundColor: 'rgba(255,255,255,0.78)',
                                                border: '1px solid rgba(123,31,36,0.09)',
                                                borderRadius: 22,
                                                padding: 26,
                                            }}
                                        >
                                            <div className="mb-3">
                                                <IconBadge icon={item.icon} />
                                            </div>
                                            <h3 className="mb-2" style={{ ...serif, fontSize: '23px', fontWeight: 400, color: TEXT_DARK }}>
                                                {item.title}
                                            </h3>
                                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '14.5px', lineHeight: 1.65 }}>
                                                {item.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Core Values */}
                    <section style={{ backgroundColor: IVORY, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="text-center mx-auto mb-5" style={{ maxWidth: 760 }}>
                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                    THE SCHOOL CULTURE
                                </div>
                                <h2 className="mb-3" style={{ ...serif, fontWeight: 400 }}>Our Core Values</h2>
                                <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16.5px', lineHeight: 1.65 }}>
                                    Eight shared principles that shape everyday life across classrooms, playgrounds, and relationships.
                                </p>
                            </div>
                            <div className="row g-3">
                                {coreValues.map((val, idx) => (
                                    <div key={idx} className="col-sm-6 col-lg-3">
                                        <div
                                            className="h-100"
                                            style={{
                                                backgroundColor: 'rgba(255,255,255,0.78)',
                                                border: '1px solid rgba(123,31,36,0.09)',
                                                borderRadius: 22,
                                                padding: 24,
                                            }}
                                        >
                                            <div className="mb-3">
                                                <IconBadge icon={val.icon} />
                                            </div>
                                            <h3 className="mb-2" style={{ ...serif, fontSize: '22px', fontWeight: 400, color: TEXT_DARK }}>
                                                {val.title}
                                            </h3>
                                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '14px', lineHeight: 1.65 }}>
                                                {val.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    <BottomPageCta
                        eyebrow={`EXPERIENCE ${school.school_name}`}
                        title="See where your child’s next chapter can begin."
                        primaryLabel="Book a campus visit"
                        primaryPage="contact"
                        secondaryLabel="Explore admissions"
                        secondaryPage="admissions"
                        goPage={goPage}
                        serif={serif}
                    />
                </>
            )}

            {/* 2. ACADEMICS PAGE */}
            {activePage === 'academics' && (
                <>
                    <BreadcrumbBar label="Academics" goPage={goPage} />
                    <InnerHero
                        eyebrow="THE LEARNING JOURNEY"
                        title="Learning that becomes understanding."
                        summary="A progressive academic pathway that builds strong foundations, independent thought, and the confidence to apply knowledge in the real world."
                        serif={serif}
                    />
                    <HeroVisual src="/images/theme2/campus-2.webp" alt="Academics" />

                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-start g-4 g-lg-5">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        OUR ACADEMIC APPROACH
                                    </div>
                                    <h2 style={{ ...serif, fontWeight: 400 }}>Strong foundations. Confident progression.</h2>
                                </div>
                                <div className="col-lg-5">
                                    <p className="mb-4" style={{ color: TEXT_MUTED, fontSize: '18px', lineHeight: 1.7 }}>
                                        At {school.school_name}, each academic stage is thoughtfully structured to match the developmental needs of the learner—moving from joyful discovery in Early Years to independent mastery in Senior School.
                                    </p>
                                    <button
                                        type="button"
                                        onClick={() => goPage('campus-life')}
                                        className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                        style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: `1px solid ${MAROON}`, borderRadius: 0 }}
                                    >
                                        <span>Explore learning beyond academics</span>
                                        <ArrowRight size={14} />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section style={{ backgroundColor: SAND, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        PROGRESSIVE PATHWAY
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>
                                        Learning that grows with the learner.
                                    </h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Four connected stages designed around curiosity, conceptual clarity, and readiness.
                                    </p>
                                </div>
                            </div>
                            <div className="row g-3">
                                {stages.map((s, idx) => (
                                    <div key={idx} className="col-md-6">
                                        <div
                                            className="h-100"
                                            style={{
                                                backgroundColor: '#F7F3EB',
                                                border: '1px solid rgba(123,31,36,0.1)',
                                                borderRadius: 22,
                                                padding: '38px 34px',
                                            }}
                                        >
                                            <div className="d-flex align-items-center justify-content-between mb-4">
                                                <span style={{ ...serif, fontSize: '20px', color: 'rgba(123,31,36,0.42)' }}>{s.num}</span>
                                                <IconBadge icon={GraduationCap} />
                                            </div>
                                            <div className="text-uppercase fw-bold mb-1" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.12em' }}>
                                                {s.age} · {s.tagline}
                                            </div>
                                            <h3 className="mb-3" style={{ ...serif, fontSize: '36px', fontWeight: 400, color: TEXT_DARK }}>
                                                {s.title}
                                            </h3>
                                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16.5px', lineHeight: 1.65 }}>
                                                {s.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    <section style={{ backgroundColor: '#ffffff', padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="text-center mx-auto mb-5" style={{ maxWidth: 760 }}>
                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                    HOW LEARNING HAPPENS
                                </div>
                                <h2 className="mb-3" style={{ ...serif, fontWeight: 400 }}>Purposeful methodology</h2>
                                <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16.5px' }}>
                                    Classroom practice that turns curiosity into lasting understanding.
                                </p>
                            </div>
                            <div className="row g-3">
                                {methodologyItems.map((m, idx) => (
                                    <div key={idx} className="col-sm-6 col-lg-3">
                                        <div
                                            className="h-100"
                                            style={{
                                                backgroundColor: '#FFFDF9',
                                                border: '1px solid rgba(123,31,36,0.1)',
                                                borderRadius: 22,
                                                padding: 26,
                                            }}
                                        >
                                            <div className="mb-3">
                                                <IconBadge icon={m.icon} />
                                            </div>
                                            <h3 className="mb-2" style={{ ...serif, fontSize: '23px', fontWeight: 400, color: TEXT_DARK }}>
                                                {m.title}
                                            </h3>
                                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '14.5px', lineHeight: 1.65 }}>
                                                {m.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    <BottomPageCta
                        eyebrow={`VISIT ${school.school_name}`}
                        title="Experience an environment designed for growth."
                        primaryLabel="Book a campus visit"
                        primaryPage="contact"
                        secondaryLabel="Admission information"
                        secondaryPage="admissions"
                        goPage={goPage}
                        serif={serif}
                    />
                </>
            )}

            {/* 3. CAMPUS LIFE PAGE */}
            {activePage === 'campus-life' && (
                <>
                    <BreadcrumbBar label="Campus Life" goPage={goPage} />
                    <InnerHero
                        eyebrow="BEYOND THE CLASSROOM"
                        title="A fuller school experience."
                        summary="Sport, creativity, leadership, wellbeing, celebrations, and community experiences help learners discover interests and grow in confidence."
                        serif={serif}
                    />
                    <HeroVisual src="/images/theme2/campus-5.webp" alt="Campus Life" />

                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-start g-4 g-lg-5">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        A CONNECTED SCHOOL EXPERIENCE
                                    </div>
                                    <h2 style={{ ...serif, fontWeight: 400 }}>Belong. Participate. Grow beyond the classroom.</h2>
                                </div>
                                <div className="col-lg-5">
                                    <p className="mb-4" style={{ color: TEXT_MUTED, fontSize: '18px', lineHeight: 1.7 }}>
                                        School life at {school.school_name} extends well beyond textbooks—giving every student meaningful opportunities in sport, arts, leadership, and community participation.
                                    </p>
                                    <button
                                        type="button"
                                        onClick={() => goPage('gallery')}
                                        className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                        style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: `1px solid ${MAROON}`, borderRadius: 0 }}
                                    >
                                        <span>See campus life in pictures</span>
                                        <ArrowRight size={14} />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section style={{ backgroundColor: SAND, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        EVERYDAY OPPORTUNITIES
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>A fuller school experience.</h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Balanced co-curricular programmes woven into the rhythm of every week.
                                    </p>
                                </div>
                            </div>

                            <div className="row g-3">
                                {campusLifeCards.map((c) => (
                                    <div key={c.num} className="col-lg-6">
                                        <article
                                            className="h-100 overflow-hidden"
                                            style={{
                                                backgroundColor: '#F7F3EB',
                                                border: '1px solid rgba(123,31,36,0.1)',
                                                borderRadius: 22,
                                            }}
                                        >
                                            <div className="row g-0 h-100">
                                                <div className="col-sm-5" style={{ backgroundColor: '#EBE6DD' }}>
                                                    <img
                                                        src={c.image}
                                                        alt={c.title}
                                                        className="w-100 h-100 object-fit-cover"
                                                        style={{ minHeight: 240 }}
                                                    />
                                                </div>
                                                <div className="col-sm-7 p-4 p-xl-5 d-flex flex-column justify-content-center">
                                                    <div className="d-flex align-items-center justify-content-between mb-3">
                                                        <span style={{ ...serif, fontSize: '20px', color: 'rgba(123,31,36,0.4)' }}>{c.num}</span>
                                                        <IconBadge icon={c.icon} />
                                                    </div>
                                                    <h3 className="mb-2" style={{ ...serif, fontSize: '32px', fontWeight: 400, color: TEXT_DARK }}>
                                                        {c.title}
                                                    </h3>
                                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '15.5px', lineHeight: 1.65 }}>
                                                        {c.desc}
                                                    </p>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    <BottomPageCta
                        eyebrow={`VISIT ${school.school_name}`}
                        title="Experience an environment designed for growth."
                        primaryLabel="Book a campus visit"
                        primaryPage="contact"
                        secondaryLabel="Admission information"
                        secondaryPage="admissions"
                        goPage={goPage}
                        serif={serif}
                    />
                </>
            )}

            {/* 4. ADMISSIONS PAGE */}
            {activePage === 'admissions' && (
                <>
                    <BreadcrumbBar label="Admissions" goPage={goPage} />
                    <InnerHero
                        eyebrow={`ADMISSIONS ${school.session_name}`}
                        title="A clear first step towards a brighter learning journey."
                        summary="Tell us a little about your child and our admissions team will guide you through availability, a campus visit, documents, and the next steps."
                        serif={serif}
                    />
                    <HeroVisual src="/images/theme2/article-1.webp" alt="Admissions" />

                    {/* Intro */}
                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-start g-4 g-lg-5">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        ADMISSIONS AT {school.school_name}
                                    </div>
                                    <h2 style={{ ...serif, fontWeight: 400 }}>A welcoming process. Clear at every step.</h2>
                                </div>
                                <div className="col-lg-5">
                                    <p className="mb-4" style={{ color: TEXT_MUTED, fontSize: '18px', lineHeight: 1.7 }}>
                                        Choosing the right school is an important family decision. Our admissions team makes every step transparent, personal, and reassuring.
                                    </p>
                                    <div className="d-flex flex-wrap align-items-center gap-4">
                                        <a
                                            href="#admission-enquiry-form"
                                            className="btn bomis-pill text-white fw-bold text-uppercase border-0"
                                            style={{ backgroundColor: MAROON, padding: '12px 26px', fontSize: '11.5px', letterSpacing: '0.08em' }}
                                        >
                                            Begin an enquiry
                                        </a>
                                        <button
                                            type="button"
                                            onClick={() => goPage('contact')}
                                            className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                            style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: `1px solid ${MAROON}`, borderRadius: 0 }}
                                        >
                                            <span>Book a campus visit</span>
                                            <ArrowUpRight size={14} />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Highlights */}
                    <section style={{ backgroundColor: IVORY, paddingBottom: 88 }}>
                        <div className="bomis-wrap">
                            <div className="row g-3">
                                {[
                                    { icon: GraduationCap, title: 'Complete K–12 pathway', desc: 'Seamless progression from Early Years through Senior School under one caring campus.' },
                                    { icon: Heart, title: 'Whole-child development', desc: 'Equal attention to academic depth, values, sport, creative expression, and wellbeing.' },
                                    { icon: MessageSquare, title: 'Guided support', desc: 'Personal assistance from enquiry and campus tour right through to orientation.' },
                                ].map((h, idx) => (
                                    <div key={idx} className="col-lg-4">
                                        <div
                                            className="h-100 text-white"
                                            style={{
                                                background: 'linear-gradient(145deg, #4B1217, #6E1A20)',
                                                border: '1px solid rgba(255,255,255,0.12)',
                                                borderRadius: 22,
                                                padding: 34,
                                            }}
                                        >
                                            <div className="mb-3">
                                                <IconBadge icon={h.icon} />
                                            </div>
                                            <h3 className="text-white mb-2" style={{ ...serif, fontSize: '30px', fontWeight: 400 }}>{h.title}</h3>
                                            <p className="mb-0" style={{ color: 'rgba(255,255,255,0.72)', fontSize: '16px', lineHeight: 1.65 }}>
                                                {h.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Process */}
                    <section style={{ backgroundColor: SAND, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="text-uppercase fw-bold mb-4" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                HOW ADMISSION WORKS
                            </div>
                            <div className="row g-3">
                                {admissionSteps.map((st) => (
                                    <div key={st.num} className="col-sm-6 col-lg-3">
                                        <div
                                            className="h-100"
                                            style={{
                                                backgroundColor: '#FFFDF9',
                                                border: '1px solid rgba(123,31,36,0.1)',
                                                borderRadius: 22,
                                                padding: 26,
                                            }}
                                        >
                                            <div
                                                className="d-inline-flex align-items-center justify-content-center fw-bold mb-3"
                                                style={{
                                                    width: 40,
                                                    height: 40,
                                                    borderRadius: '50%',
                                                    backgroundColor: '#FBF1D7',
                                                    color: MAROON,
                                                    ...serif,
                                                    fontSize: '16px',
                                                }}
                                            >
                                                {st.num}
                                            </div>
                                            <h3 className="mb-2" style={{ ...serif, fontSize: '26px', fontWeight: 400, color: TEXT_DARK }}>
                                                {st.title}
                                            </h3>
                                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '14.5px', lineHeight: 1.65 }}>
                                                {st.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Essential Information Accordions */}
                    <section style={{ backgroundColor: '#ffffff', padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row g-5">
                                <div className="col-lg-4">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        BEFORE YOU APPLY
                                    </div>
                                    <h2 className="mb-3" style={{ ...serif, fontWeight: 400 }}>Essential information.</h2>
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '17px', lineHeight: 1.65 }}>
                                        Everything parents typically review before submitting an admission enquiry.
                                    </p>
                                </div>
                                <div className="col-lg-8">
                                    <div className="d-flex flex-column gap-3">
                                        {admissionAccordions.map((acc, idx) => {
                                            const isOpen = openAccordion === idx;
                                            return (
                                                <div
                                                    key={idx}
                                                    style={{
                                                        backgroundColor: '#FFFDF9',
                                                        border: isOpen ? '1px solid rgba(123,31,36,0.28)' : '1px solid rgba(123,31,36,0.11)',
                                                        borderRadius: 18,
                                                        overflow: 'hidden',
                                                    }}
                                                >
                                                    <button
                                                        type="button"
                                                        onClick={() => setOpenAccordion(isOpen ? -1 : idx)}
                                                        className="btn w-100 text-start d-flex align-items-center justify-content-between"
                                                        style={{ padding: '20px 24px', ...serif, fontSize: '23px', color: TEXT_DARK }}
                                                    >
                                                        <span>{acc.title}</span>
                                                        <ChevronDown
                                                            size={20}
                                                            style={{
                                                                color: MAROON,
                                                                transform: isOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                                                                transition: 'transform 0.2s ease',
                                                            }}
                                                        />
                                                    </button>
                                                    {isOpen && (
                                                        <div style={{ padding: '0 24px 22px' }}>
                                                            {acc.content}
                                                        </div>
                                                    )}
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Admission Enquiry Form */}
                    <section id="admission-enquiry-form" style={{ backgroundColor: '#ffffff', padding: '40px 0 96px' }}>
                        <div className="bomis-wrap">
                            <div className="row g-5">
                                <div className="col-lg-4">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        ADMISSION ENQUIRY
                                    </div>
                                    <h2 className="mb-3" style={{ ...serif, fontWeight: 400 }}>Start the conversation.</h2>
                                    <p className="mb-4" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        This form takes about one minute. Required fields are marked with an asterisk.
                                    </p>
                                    <div className="pt-4 border-top">
                                        <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '10.5px', letterSpacing: '0.14em' }}>
                                            PREFER TO SPEAK?
                                        </div>
                                        {school.phone && <div className="fw-semibold mb-1" style={{ color: TEXT_DARK }}>{school.phone}</div>}
                                        {school.email && <div style={{ color: TEXT_MUTED }}>{school.email}</div>}
                                    </div>
                                </div>

                                <div className="col-lg-8">
                                    <form
                                        onSubmit={submitAdmission}
                                        style={{
                                            backgroundColor: CREAM,
                                            border: '1px solid rgba(123,31,36,0.1)',
                                            borderRadius: 22,
                                            padding: 34,
                                        }}
                                    >
                                        {admStatus && (
                                            <div className={`alert alert-${admStatus.type} py-2 small mb-3`}>{admStatus.text}</div>
                                        )}
                                        <div className="row g-3">
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Student name *
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.student_name}
                                                    onChange={(e) => setAdmForm({ ...admForm, student_name: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Date of birth
                                                </label>
                                                <input
                                                    type="date"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.dob}
                                                    onChange={(e) => setAdmForm({ ...admForm, dob: e.target.value })}
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Grade applying for *
                                                </label>
                                                <select
                                                    className="form-select"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.class_id}
                                                    onChange={(e) => setAdmForm({ ...admForm, class_id: e.target.value })}
                                                    required
                                                >
                                                    <option value="">Select grade</option>
                                                    {(classes.length > 0 ? classes : [
                                                        { id: 'Nursery', name: 'Nursery' },
                                                        { id: 'LKG', name: 'LKG' },
                                                        { id: 'UKG', name: 'UKG' },
                                                        { id: 'Grade I', name: 'Grade I' },
                                                        { id: 'Grade II', name: 'Grade II' },
                                                        { id: 'Grade III', name: 'Grade III' },
                                                        { id: 'Grade IV', name: 'Grade IV' },
                                                        { id: 'Grade V', name: 'Grade V' },
                                                        { id: 'Grade VI', name: 'Grade VI' },
                                                        { id: 'Grade VII', name: 'Grade VII' },
                                                        { id: 'Grade VIII', name: 'Grade VIII' },
                                                        { id: 'Grade IX', name: 'Grade IX' },
                                                        { id: 'Grade X', name: 'Grade X' },
                                                        { id: 'Grade XI', name: 'Grade XI' },
                                                        { id: 'Grade XII', name: 'Grade XII' },
                                                    ]).map((c) => (
                                                        <option key={c.id} value={c.id}>{c.name}</option>
                                                    ))}
                                                </select>
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Current school
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.current_school}
                                                    onChange={(e) => setAdmForm({ ...admForm, current_school: e.target.value })}
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Parent / guardian name *
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.parent_name}
                                                    onChange={(e) => setAdmForm({ ...admForm, parent_name: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Town / city
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.city}
                                                    onChange={(e) => setAdmForm({ ...admForm, city: e.target.value })}
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Mobile number *
                                                </label>
                                                <input
                                                    type="tel"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.phone}
                                                    onChange={(e) => setAdmForm({ ...admForm, phone: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Email address
                                                </label>
                                                <input
                                                    type="email"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.email}
                                                    onChange={(e) => setAdmForm({ ...admForm, email: e.target.value })}
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Preferred contact *
                                                </label>
                                                <select
                                                    className="form-select"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.preferred_contact}
                                                    onChange={(e) => setAdmForm({ ...admForm, preferred_contact: e.target.value })}
                                                >
                                                    <option>Phone call</option>
                                                    <option>WhatsApp</option>
                                                    <option>Email</option>
                                                </select>
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    School transport
                                                </label>
                                                <select
                                                    className="form-select"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.transport}
                                                    onChange={(e) => setAdmForm({ ...admForm, transport: e.target.value })}
                                                >
                                                    <option>Not sure yet</option>
                                                    <option>Yes, please share availability</option>
                                                    <option>Not required</option>
                                                </select>
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Preferred campus visit
                                                </label>
                                                <input
                                                    type="date"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.visit_date}
                                                    onChange={(e) => setAdmForm({ ...admForm, visit_date: e.target.value })}
                                                />
                                            </div>
                                            <div className="col-md-6">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    How did you hear about us?
                                                </label>
                                                <select
                                                    className="form-select"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.source}
                                                    onChange={(e) => setAdmForm({ ...admForm, source: e.target.value })}
                                                >
                                                    <option>Google search</option>
                                                    <option>Social media</option>
                                                    <option>Friend or family</option>
                                                    <option>Outdoor advertising</option>
                                                    <option>School event</option>
                                                    <option>Other</option>
                                                </select>
                                            </div>
                                            <div className="col-12">
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Anything we should know?
                                                </label>
                                                <textarea
                                                    rows={3}
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '11px 13px' }}
                                                    value={admForm.notes}
                                                    onChange={(e) => setAdmForm({ ...admForm, notes: e.target.value })}
                                                />
                                            </div>
                                        </div>
                                        <div className="mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                            <button
                                                type="submit"
                                                disabled={admSubmitting}
                                                className="btn bomis-pill text-white fw-bold text-uppercase border-0"
                                                style={{ backgroundColor: MAROON, padding: '13px 28px', fontSize: '12px', letterSpacing: '0.08em' }}
                                            >
                                                {admSubmitting ? 'Sending...' : 'Send admission enquiry'}
                                            </button>
                                            <span className="small" style={{ color: TEXT_MUTED }}>
                                                Your details are shared only with our school admissions office.
                                            </span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>
                </>
            )}

            {/* 5. NEWS & EVENTS PAGE */}
            {activePage === 'news' && (
                <>
                    <BreadcrumbBar label="News & Events" goPage={goPage} />
                    <InnerHero
                        eyebrow="SCHOOL UPDATES"
                        title="News, events & school life."
                        summary="Current information, upcoming dates, and stories from our classrooms, campus, and wider school community."
                        serif={serif}
                    />

                    {/* Latest News Feed */}
                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        FROM THE SCHOOL
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>Latest news.</h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Recent learning, achievements, celebrations, and community stories.
                                    </p>
                                </div>
                            </div>

                            <div className="row g-3">
                                {newsItems.map((item) => (
                                    <div key={item.id} className="col-lg-4">
                                        <article
                                            className="h-100 d-flex flex-column overflow-hidden bg-white"
                                            style={{ border: '1px solid rgba(123,31,36,0.1)', borderRadius: 22 }}
                                        >
                                            {item.image && (
                                                <img src={item.image} alt={item.title} className="w-100 object-fit-cover" style={{ height: 220 }} />
                                            )}
                                            <div className="p-4 d-flex flex-column flex-grow-1">
                                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.08em' }}>
                                                    NEWS · {item.date}
                                                </div>
                                                <h3 className="mb-3" style={{ ...serif, fontSize: '25px', fontWeight: 400, color: TEXT_DARK }}>
                                                    {item.title}
                                                </h3>
                                                <p className="flex-grow-1 mb-4" style={{ color: TEXT_MUTED, fontSize: '15.5px', lineHeight: 1.65 }}>
                                                    {item.description}
                                                </p>
                                                <div>
                                                    <button
                                                        type="button"
                                                        onClick={() => setActiveStory({ ...item, kind: 'NEWS' })}
                                                        className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase"
                                                        style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: '1px solid rgba(123,31,36,0.35)', borderRadius: 0 }}
                                                    >
                                                        READ STORY
                                                    </button>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    {/* Past Events Archive */}
                    <section style={{ backgroundColor: CREAM, padding: '88px 0' }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        EVENT ARCHIVE
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>Recently completed.</h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Recaps and approved photographs from events that have already taken place.
                                    </p>
                                </div>
                            </div>

                            <div className="row g-3">
                                {pastEvents.map((ev, idx) => (
                                    <div key={idx} className="col-lg-6">
                                        <article
                                            className="h-100 overflow-hidden"
                                            style={{ backgroundColor: '#FFFDF9', border: '1px solid rgba(123,31,36,0.1)', borderRadius: 22 }}
                                        >
                                            <div className="row g-0 h-100">
                                                <div className="col-sm-5">
                                                    <img src={ev.image} alt={ev.title} className="w-100 h-100 object-fit-cover" style={{ minHeight: 230 }} />
                                                </div>
                                                <div className="col-sm-7 p-4 d-flex flex-column justify-content-between">
                                                    <div>
                                                        <div className="d-flex align-items-center gap-2 mb-3">
                                                            <span
                                                                className="rounded-pill fw-bold text-uppercase"
                                                                style={{ backgroundColor: '#F0E6C8', color: '#675931', padding: '4px 10px', fontSize: '10px', letterSpacing: '0.08em' }}
                                                            >
                                                                COMPLETED
                                                            </span>
                                                            <span className="small" style={{ color: TEXT_MUTED }}>{ev.date}</span>
                                                        </div>
                                                        <h3 className="mb-2" style={{ ...serif, fontSize: '25px', fontWeight: 400, color: TEXT_DARK }}>
                                                            {ev.title}
                                                        </h3>
                                                        <p className="mb-3" style={{ color: TEXT_MUTED, fontSize: '14px', lineHeight: 1.65 }}>
                                                            {ev.desc}
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <button
                                                            type="button"
                                                            onClick={() => setActiveStory({ title: ev.title, date: ev.date, image: ev.image, description: ev.desc, kind: 'EVENT RECAP' })}
                                                            className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase"
                                                            style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: '1px solid rgba(123,31,36,0.35)', borderRadius: 0 }}
                                                        >
                                                            VIEW RECAP
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                </>
            )}

            {/* 6. ARTICLES PAGE */}
            {activePage === 'articles' && (
                <>
                    <BreadcrumbBar label="Articles & Insights" goPage={goPage} />
                    <InnerHero
                        eyebrow="IDEAS FROM OUR COMMUNITY"
                        title="Articles & insights."
                        summary="Thoughtful perspectives on learning, childhood, school culture, and the experiences shaping tomorrow’s learners."
                        serif={serif}
                    />
                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row align-items-end justify-content-between mb-5 g-3">
                                <div className="col-lg-7">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        FROM OUR AUTHORS
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>Latest perspectives.</h2>
                                </div>
                                <div className="col-lg-4">
                                    <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.65 }}>
                                        Written by educators and approved contributors from the school community.
                                    </p>
                                </div>
                            </div>

                            <div className="row g-3">
                                {articleItems.map((art, idx) => (
                                    <div key={idx} className="col-lg-4">
                                        <article
                                            className="h-100 d-flex flex-column overflow-hidden bg-white"
                                            style={{ border: '1px solid rgba(123,31,36,0.1)', borderRadius: 22 }}
                                        >
                                            <img src={art.image} alt={art.title} className="w-100 object-fit-cover" style={{ height: 210 }} />
                                            <div className="p-4 d-flex flex-column flex-grow-1">
                                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.08em' }}>
                                                    INSIGHT · {art.date}
                                                </div>
                                                <h3 className="mb-3" style={{ ...serif, fontSize: '25px', fontWeight: 400, color: TEXT_DARK }}>
                                                    {art.title}
                                                </h3>
                                                <p className="flex-grow-1 mb-4" style={{ color: TEXT_MUTED, fontSize: '15.5px', lineHeight: 1.65 }}>
                                                    {art.excerpt}
                                                </p>
                                                <div className="pt-3 mb-3 border-top">
                                                    <div className="fw-bold" style={{ fontSize: '13.5px', color: TEXT_DARK }}>{art.author}</div>
                                                    <div className="small" style={{ color: TEXT_MUTED }}>{art.role}</div>
                                                </div>
                                                <div>
                                                    <button
                                                        type="button"
                                                        onClick={() => setActiveStory({ title: art.title, date: art.date, image: art.image, description: art.excerpt, kind: 'ARTICLE' })}
                                                        className="btn btn-link p-0 text-decoration-none fw-bold text-uppercase"
                                                        style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: '1px solid rgba(123,31,36,0.35)', borderRadius: 0 }}
                                                    >
                                                        READ ARTICLE
                                                    </button>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                </>
            )}

            {/* 7. GALLERY PAGE */}
            {activePage === 'gallery' && (
                <>
                    <BreadcrumbBar label="Gallery" goPage={goPage} />
                    <InnerHero
                        eyebrow="SCHOOL GALLERY"
                        title={`Moments from life at ${school.school_name}.`}
                        summary="Browse albums from school events, activities, celebrations, and our learning community."
                        serif={serif}
                    />
                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row g-3">
                                {albumCards.map((alb, idx) => (
                                    <div key={idx} className="col-md-6 col-lg-4">
                                        <div
                                            role="button"
                                            tabIndex={0}
                                            onClick={() => setLightboxItem(alb)}
                                            onKeyDown={(e) => e.key === 'Enter' && setLightboxItem(alb)}
                                            className="h-100 d-flex flex-column overflow-hidden bg-white shadow-sm"
                                            style={{ border: '1px solid rgba(123,31,36,0.1)', borderRadius: 22, cursor: 'pointer' }}
                                        >
                                            <img src={alb.image} alt={alb.title} className="w-100 object-fit-cover" style={{ height: 270 }} />
                                            <div className="p-4 d-flex flex-column flex-grow-1">
                                                <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.08em' }}>
                                                    {alb.tag}
                                                </div>
                                                <h3 className="mb-2" style={{ ...serif, fontSize: '27px', fontWeight: 400, color: TEXT_DARK }}>
                                                    {alb.title}
                                                </h3>
                                                <p className="flex-grow-1 mb-3" style={{ color: TEXT_MUTED, fontSize: '13.5px', lineHeight: 1.6 }}>
                                                    {alb.desc}
                                                </p>
                                                <div className="d-flex align-items-center gap-2 text-uppercase fw-semibold" style={{ color: TEXT_MUTED, fontSize: '12px' }}>
                                                    <Camera size={14} style={{ color: MAROON }} />
                                                    <span>{alb.count}</span>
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

            {/* 8. CONTACT PAGE */}
            {activePage === 'contact' && (
                <>
                    <BreadcrumbBar label={`Contact ${school.school_name}`} goPage={goPage} />
                    <InnerHero
                        eyebrow="CONTACT THE SCHOOL"
                        title="We would be happy to hear from you."
                        summary="Ask a question, arrange a campus visit, or speak with the admissions team using the details below."
                        serif={serif}
                    />

                    <section style={{ padding: '88px 0', backgroundColor: IVORY }}>
                        <div className="bomis-wrap">
                            <div className="row g-5">
                                <div className="col-lg-5">
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        {school.school_name}
                                    </div>
                                    <h2 className="mb-4" style={{ ...serif, fontWeight: 400 }}>
                                        Visit, call,
                                        <br />
                                        <em style={{ color: MAROON }}>or write to us.</em>
                                    </h2>

                                    <dl className="mb-0">
                                        {[
                                            { label: 'CAMPUS', value: school.address || 'Main Campus Road' },
                                            { label: 'TELEPHONE', value: school.phone || '+91 92629 90933', href: school.phone ? `tel:${school.phone}` : null },
                                            { label: 'EMAIL', value: school.email || 'info@school.edu', href: school.email ? `mailto:${school.email}` : null },
                                            { label: 'OFFICE HOURS', value: 'Monday–Saturday, 8:00 AM–4:00 PM' },
                                        ].map((row, idx) => (
                                            <div key={idx} style={{ padding: '20px 0', borderTop: '1px solid #DED7CA' }}>
                                                <dt className="text-uppercase fw-bold mb-1" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.12em' }}>
                                                    {row.label}
                                                </dt>
                                                <dd className="mb-0" style={{ ...serif, fontSize: '17px', color: TEXT_MUTED }}>
                                                    {row.href ? (
                                                        <a href={row.href} className="text-decoration-none" style={{ color: TEXT_MUTED }}>
                                                            {row.value}
                                                        </a>
                                                    ) : (
                                                        row.value
                                                    )}
                                                </dd>
                                            </div>
                                        ))}
                                    </dl>
                                </div>

                                <div className="col-lg-7">
                                    <form
                                        onSubmit={submitContact}
                                        style={{
                                            backgroundColor: CREAM,
                                            border: '1px solid rgba(123,31,36,0.1)',
                                            borderRadius: 22,
                                            padding: 34,
                                        }}
                                    >
                                        {contactStatus && (
                                            <div className={`alert alert-${contactStatus.type} py-2 small mb-3`}>{contactStatus.text}</div>
                                        )}
                                        <div className="d-flex flex-column gap-3">
                                            <div>
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Your name *
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '12px 14px' }}
                                                    value={contactForm.name}
                                                    onChange={(e) => setContactForm({ ...contactForm, name: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Mobile number *
                                                </label>
                                                <input
                                                    type="tel"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '12px 14px' }}
                                                    value={contactForm.phone}
                                                    onChange={(e) => setContactForm({ ...contactForm, phone: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Email address
                                                </label>
                                                <input
                                                    type="email"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '12px 14px' }}
                                                    value={contactForm.email}
                                                    onChange={(e) => setContactForm({ ...contactForm, email: e.target.value })}
                                                />
                                            </div>
                                            <div>
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    Subject
                                                </label>
                                                <input
                                                    type="text"
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '12px 14px' }}
                                                    value={contactForm.subject}
                                                    onChange={(e) => setContactForm({ ...contactForm, subject: e.target.value })}
                                                />
                                            </div>
                                            <div>
                                                <label className="form-label text-uppercase fw-bold" style={{ fontSize: '11px', color: '#4E4841', letterSpacing: '0.06em' }}>
                                                    How can we help? *
                                                </label>
                                                <textarea
                                                    rows={5}
                                                    className="form-control"
                                                    style={{ borderRadius: 12, border: '1px solid #CFC5B7', padding: '12px 14px' }}
                                                    value={contactForm.message}
                                                    onChange={(e) => setContactForm({ ...contactForm, message: e.target.value })}
                                                    required
                                                />
                                            </div>
                                            <div className="pt-2">
                                                <button
                                                    type="submit"
                                                    disabled={contactSubmitting}
                                                    className="btn bomis-pill text-white fw-bold text-uppercase border-0"
                                                    style={{ backgroundColor: MAROON, padding: '13px 28px', fontSize: '12px', letterSpacing: '0.08em' }}
                                                >
                                                    {contactSubmitting ? 'Sending...' : 'Send message'}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Campus Map Section */}
                    <section style={{ backgroundColor: SAND, paddingTop: 72 }}>
                        <div className="bomis-wrap pb-4">
                            <div className="d-flex flex-wrap align-items-end justify-content-between gap-3">
                                <div>
                                    <div className="text-uppercase fw-bold mb-2" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.17em' }}>
                                        FIND THE CAMPUS
                                    </div>
                                    <h2 className="mb-0" style={{ ...serif, fontWeight: 400 }}>Plan your visit.</h2>
                                </div>
                                <a
                                    href={`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(school.address || school.school_name)}`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                    style={{ color: MAROON, fontSize: '12px', letterSpacing: '0.08em', borderBottom: `1px solid ${MAROON}`, paddingBottom: 3 }}
                                >
                                    <span>OPEN DIRECTIONS IN GOOGLE MAPS</span>
                                    <ArrowRight size={14} />
                                </a>
                            </div>
                        </div>
                        <div style={{ backgroundColor: '#DDD3C4' }}>
                            <iframe
                                title="Campus Location Map"
                                src={`https://maps.google.com/maps?q=${encodeURIComponent(school.address || school.school_name)}&t=&z=14&ie=UTF8&iwloc=&output=embed`}
                                width="100%"
                                height="480"
                                style={{ border: 0, display: 'block' }}
                                loading="lazy"
                            />
                        </div>
                    </section>
                </>
            )}

            {/* Story / Article Reader Modal */}
            {activeStory && (
                <div
                    className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                    style={{ backgroundColor: 'rgba(20,10,12,0.72)', zIndex: 1050 }}
                    onClick={() => setActiveStory(null)}
                >
                    <div
                        className="bg-white overflow-hidden shadow-lg"
                        style={{ maxWidth: 680, width: '100%', borderRadius: 22 }}
                        onClick={(e) => e.stopPropagation()}
                    >
                        {activeStory.image && (
                            <img src={activeStory.image} alt={activeStory.title} className="w-100 object-fit-cover" style={{ maxHeight: 260 }} />
                        )}
                        <div className="p-4 p-md-5">
                            <div className="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <span className="text-uppercase fw-bold" style={{ color: MAROON, fontSize: '11px', letterSpacing: '0.1em' }}>
                                    {activeStory.kind} · {activeStory.date}
                                </span>
                                <button type="button" className="btn btn-sm btn-light rounded-circle" onClick={() => setActiveStory(null)}>
                                    <X size={16} />
                                </button>
                            </div>
                            <h3 className="mb-3" style={{ ...serif, fontSize: '30px', color: TEXT_DARK }}>{activeStory.title}</h3>
                            <p className="mb-0" style={{ color: TEXT_MUTED, fontSize: '16px', lineHeight: 1.75 }}>
                                {activeStory.description}
                            </p>
                        </div>
                    </div>
                </div>
            )}

            {/* Gallery Lightbox Modal */}
            {lightboxItem && (
                <div
                    className="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                    style={{ backgroundColor: 'rgba(20,10,12,0.84)', zIndex: 1050 }}
                    onClick={() => setLightboxItem(null)}
                >
                    <div
                        className="bg-white overflow-hidden shadow-lg"
                        style={{ maxWidth: 780, width: '100%', borderRadius: 22 }}
                        onClick={(e) => e.stopPropagation()}
                    >
                        <img src={lightboxItem.image} alt={lightboxItem.title} className="w-100 d-block" style={{ maxHeight: '72vh', objectFit: 'contain', backgroundColor: '#1a1412' }} />
                        <div className="p-3 px-4 d-flex align-items-center justify-content-between">
                            <div>
                                <div className="fw-bold" style={{ ...serif, fontSize: '20px', color: TEXT_DARK }}>{lightboxItem.title}</div>
                                <div className="small" style={{ color: TEXT_MUTED }}>{lightboxItem.desc}</div>
                            </div>
                            <button type="button" className="btn btn-sm btn-light rounded-circle" onClick={() => setLightboxItem(null)}>
                                <X size={18} />
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}


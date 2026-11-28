import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
    CheckCircle2,
    ArrowRight,
    Users,
    IndianRupee,
    FileSpreadsheet,
    Bus,
    MessageCircle,
    Zap,
    Database,
    Award,
    Clock,
    ChevronLeft,
    ChevronRight,
    Building2,
} from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN, SKY_OUTLINE_BTN } from '../components/PublicLayout';
import Hero3DGraphic from '../components/Hero3DGraphic';
import Cta3DGraphic from '../components/Cta3DGraphic';
import SchoolSignupModal from '../components/SchoolSignupModal';

const TYPING_WORDS = ['School ERP', 'Mobile App', 'GPS Bus Tracker', 'Fee Counter'];

export default function LandingPage() {
    const [studentFilter, setStudentFilter] = useState('');
    const [previewTab, setPreviewTab] = useState('receipt');
    const [wordIdx, setWordIdx] = useState(0);
    const [charIdx, setCharIdx] = useState(0);
    const [deleting, setDeleting] = useState(false);
    const [slideIdx, setSlideIdx] = useState(0);
    const [signupOpen, setSignupOpen] = useState(false);
    const [signupPlanId, setSignupPlanId] = useState('');

    const openSignup = (planId = '') => {
        setSignupPlanId(planId ? String(planId) : '');
        setSignupOpen(true);
    };

    useEffect(() => {
        const timer = setInterval(() => {
            setSlideIdx((i) => i + 1);
        }, 4500);
        return () => clearInterval(timer);
    }, []);

    useEffect(() => {
        const current = TYPING_WORDS[wordIdx];
        const timeout = setTimeout(() => {
            if (!deleting && charIdx < current.length) {
                setCharIdx((c) => c + 1);
            } else if (!deleting && charIdx === current.length) {
                setTimeout(() => setDeleting(true), 1200);
            } else if (deleting && charIdx > 0) {
                setCharIdx((c) => c - 1);
            } else {
                setDeleting(false);
                setWordIdx((i) => (i + 1) % TYPING_WORDS.length);
            }
        }, deleting ? 55 : 95);
        return () => clearTimeout(timeout);
    }, [charIdx, deleting, wordIdx]);

    return (
        <PublicLayout>
            {({ settings, plans = [], blogs = [], promotions = [] }) => {
                const siteName = settings.site_name || 'SchoolWala ERP';
                const activeSlide = promotions.length > 0 ? promotions[slideIdx % promotions.length] : null;
                const filteredPlans = studentFilter
                    ? plans.filter((p) => {
                          const c = Number(studentFilter);
                          return !c || (c >= (p.min_students || 1) && c <= (p.max_students || 999999));
                      })
                    : plans;

                return (
                    <>
                        {/* 1. Hero Section */}
                        <section className="py-5 position-relative overflow-hidden" style={{ background: 'linear-gradient(135deg, #fff9f2 0%, #fff7ee 50%, #fffbf6 100%)' }}>
                            <div
                                className="position-absolute d-none d-md-block"
                                style={{
                                    top: '28px',
                                    left: '48px',
                                    width: '120px',
                                    height: '120px',
                                    backgroundImage: 'radial-gradient(#cbd5e1 1.5px, transparent 1.5px)',
                                    backgroundSize: '14px 14px',
                                    opacity: 0.45,
                                    pointerEvents: 'none',
                                }}
                            />
                            <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 py-lg-5 position-relative" style={WIDE_CONTAINER}>
                                <div className="row align-items-center g-4 g-lg-5">
                                    <div className="col-lg-6">
                                        <h1 className="fw-bold mb-3" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(32px, 4.2vw, 49.6px)', lineHeight: 1.15, color: '#1e293b' }}>
                                            Elevating Your Modern
                                            <span className="d-block" style={{ color: '#0ea5e9', minHeight: '1.15em' }}>
                                                {TYPING_WORDS[wordIdx].slice(0, charIdx)}
                                                <span style={{ borderRight: '3px solid #0ea5e9', marginLeft: '2px' }} />
                                            </span>
                                        </h1>
                                        <p className="mb-4" style={{ color: '#334155', fontSize: '16px', lineHeight: 1.65 }}>
                                            {settings.hero_subtitle || 'Your Best School ERP, Mobile App, Security & GPS Bus Tracker Provider awaits you!'}
                                        </p>
                                        <div className="d-flex flex-wrap gap-3 mb-3">
                                            <Link to="/pricing" className="btn text-decoration-none" style={ORANGE_BTN}>
                                                Get Started <ArrowRight size={15} className="ms-1" />
                                            </Link>
                                            <Link to="/pricing" className="btn text-decoration-none" style={SKY_OUTLINE_BTN}>
                                                View Pricing &amp; Plans
                                            </Link>
                                        </div>
                                        <Link to="/master" className="btn text-decoration-none" style={{ ...SKY_OUTLINE_BTN, background: 'transparent', fontSize: '13px', padding: '7px 14px' }}>
                                            Start School Setup in Under 5 Minutes
                                        </Link>
                                    </div>
                                    <div className="col-lg-6">
                                        <Hero3DGraphic />
                                    </div>
                                </div>
                            </div>
                        </section>

                        {/* 2. Why Choose Us */}
                        <section className="py-5 bg-white">
                            <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                <div className="text-center mb-5">
                                    <span className="erp-pill-id">WHY CHOOSE {siteName.toUpperCase()}</span>
                                    <h2 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                        {settings.about_title || 'Built for High-Speed Indian Schools & Multi-Branch Institutions'}
                                    </h2>
                                    <p className="text-secondary mb-0">Website, Mobile App, Database Security, and Google Map Bus Tracking in one suite</p>
                                </div>
                                <div className="row g-3">
                                    {[
                                        { icon: Zap, badge: '<50ms Speed', title: 'Lightning Fee Counter', desc: 'Collect tuition, transport & hostel fees with instant thermal or A4 receipts.', tags: ['Thermal 80mm', 'UPI & Cash'] },
                                        { icon: Bus, badge: 'Google Map GPS', title: 'School Bus Live Tracker', desc: 'Track school buses in real time on Google Maps with stop alerts & route fees.', tags: ['Live Route', 'Driver App'] },
                                        { icon: MessageCircle, badge: '98% Open Rate', title: 'Mobile App & WhatsApp', desc: 'Parent & student mobile app with instant attendance, homework & fee alerts.', tags: ['Android App', 'Circulars'] },
                                        { icon: Database, badge: 'Isolated Vault', title: 'Zero-Leak DB Security', desc: 'Each school gets its own dedicated MySQL database, subdomain & white-label theme.', tags: ['99.9% Uptime', 'Encrypted'] },
                                    ].map((card) => {
                                        const Icon = card.icon;
                                        return (
                                            <div className="col-md-6 col-xl-3" key={card.title}>
                                                <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                                    <div>
                                                        <div className="d-flex justify-content-between align-items-center mb-3">
                                                            <div className="erp-icon-tile" style={{ background: '#f0f9ff', color: '#0284c7' }}>
                                                                <Icon size={18} />
                                                            </div>
                                                            <span className="badge bg-info-subtle text-info">{card.badge}</span>
                                                        </div>
                                                        <h6 className="fw-bold text-dark mb-2">{card.title}</h6>
                                                        <p className="text-secondary mb-3" style={{ fontSize: '12.5px' }}>{card.desc}</p>
                                                    </div>
                                                    <div className="d-flex gap-2 flex-wrap">
                                                        {card.tags.map((t) => (
                                                            <span key={t} className="badge bg-light text-secondary border" style={{ fontSize: '10.5px' }}>{t}</span>
                                                        ))}
                                                    </div>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </section>

                        {/* 3. Live ERP Preview */}
                        <section className="py-5" style={{ background: 'linear-gradient(#f0f9ff 0%, #e8f6ff 52%, #f5faff 100%)' }}>
                            <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                <div className="row align-items-center g-4">
                                    <div className="col-lg-6">
                                        <div className="bg-white rounded-4 p-4 shadow-sm border" style={{ borderColor: '#bae6fd' }}>
                                            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                                <span className="fw-bold text-dark">Live ERP Suite Preview</span>
                                                <div className="btn-group btn-group-sm">
                                                    <button type="button" onClick={() => setPreviewTab('receipt')} className={`btn ${previewTab === 'receipt' ? 'btn-erp-cyan' : 'btn-erp-outline'}`}>Fee Receipt</button>
                                                    <button type="button" onClick={() => setPreviewTab('attendance')} className={`btn ${previewTab === 'attendance' ? 'btn-erp-cyan' : 'btn-erp-outline'}`}>Attendance</button>
                                                    <button type="button" onClick={() => setPreviewTab('exam')} className={`btn ${previewTab === 'exam' ? 'btn-erp-cyan' : 'btn-erp-outline'}`}>Report Card</button>
                                                </div>
                                            </div>
                                            {previewTab === 'receipt' && (
                                                <div className="p-3 rounded-3 bg-light border">
                                                    <div className="d-flex justify-content-between small fw-bold text-dark mb-2">
                                                        <span>FEE RECEIPT #RCPT-0842</span>
                                                        <span className="text-success">PAID (UPI)</span>
                                                    </div>
                                                    <div className="d-flex justify-content-between small text-secondary py-1 border-bottom"><span>Tuition Fee (Class 8-A)</span><span>₹1,800.00</span></div>
                                                    <div className="d-flex justify-content-between small text-secondary py-1 border-bottom"><span>Transport Route #04</span><span>₹650.00</span></div>
                                                    <div className="d-flex justify-content-between fw-bold text-dark pt-2"><span>Total Paid</span><span className="text-info">₹2,450.00</span></div>
                                                </div>
                                            )}
                                            {previewTab === 'attendance' && (
                                                <div className="p-3 rounded-3 bg-light border">
                                                    <div className="d-flex justify-content-between small fw-bold text-dark mb-2"><span>BIOMETRIC &amp; RFID SYNC</span><span className="text-success">LIVE</span></div>
                                                    <div className="small text-secondary py-1 border-bottom">Present Today: <strong className="text-dark">1,142 / 1,185</strong></div>
                                                    <div className="small text-secondary py-1">Absent Alerts Sent: <strong className="text-info">43 Parents Notified</strong></div>
                                                </div>
                                            )}
                                            {previewTab === 'exam' && (
                                                <div className="p-3 rounded-3 bg-light border">
                                                    <div className="d-flex justify-content-between small fw-bold text-dark mb-2"><span>ANNUAL RESULT &amp; RANKING</span><span className="text-info">GRADE A+</span></div>
                                                    <div className="small text-secondary py-1 border-bottom">Mathematics: <strong>96/100</strong> &bull; Science: <strong>94/100</strong></div>
                                                    <div className="small text-secondary py-1">Percentage: <strong className="text-success">95.0% (Rank #2)</strong></div>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                    <div className="col-lg-6">
                                        <span className="erp-pill-id">HIGH-SPEED SCHOOL ENGINE</span>
                                        <h2 className="fw-bold mt-2 mb-3" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                            Get Reliable Speed on Admissions, Fee Receipts &amp; Bus GPS
                                        </h2>
                                        <div className="row g-2 mb-4" style={{ fontSize: '13.5px' }}>
                                            {[
                                                'Thermal 80mm & A4 Fee Receipts',
                                                'Biometric & RFID Attendance Sync',
                                                'CBSE / ICSE Report Card Builder',
                                                'Online CBT & Video Classes',
                                                'HR, Staff Payroll & Leave Desk',
                                                'Google Map Bus GPS & Hostel',
                                            ].map((item) => (
                                                <div className="col-sm-6 d-flex align-items-center gap-2" key={item}>
                                                    <CheckCircle2 size={16} className="text-info flex-shrink-0" />
                                                    <span className="fw-medium">{item}</span>
                                                </div>
                                            ))}
                                        </div>
                                        <div className="d-flex gap-2 flex-wrap">
                                            <Link to="/services" className="btn text-decoration-none" style={ORANGE_BTN}>Explore All Modules</Link>
                                            <Link to="/school" className="btn text-decoration-none" style={SKY_OUTLINE_BTN}>School Login</Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {/* 4. Dynamic Monthly Pricing Plans */}
                        <section className="py-5 bg-white">
                            <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                <div className="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                                    <div>
                                        <span className="erp-pill-id">TRANSPARENT MONTHLY PRICING</span>
                                        <h2 className="fw-bold mt-2 mb-1" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                            Choose the Right Plan for Your School
                                        </h2>
                                        <p className="text-secondary mb-0">Dynamic student-capacity plans managed directly from Super Admin</p>
                                    </div>
                                    <div style={{ minWidth: '240px' }}>
                                        <label className="form-label small fw-bold text-secondary mb-1">FILTER BY STUDENT COUNT</label>
                                        <input type="number" min="1" max="10000" className="form-control" placeholder="e.g. 350 students..." value={studentFilter} onChange={(e) => setStudentFilter(e.target.value)} />
                                    </div>
                                </div>
                                <div className="row g-3">
                                    {filteredPlans.map((plan) => {
                                        const popular = plan.min_students === 251 || plan.min_students === 751;
                                        return (
                                            <div className="col-md-6 col-lg-4 col-xl-3" key={plan.id}>
                                                <div className="erp-kpi-card d-flex flex-column justify-content-between" style={{ borderColor: popular ? '#0ea5e9' : '#e2e8f0' }}>
                                                    <div>
                                                        <div className="d-flex justify-content-between align-items-center mb-2">
                                                            <span className="badge bg-info-subtle text-info">{plan.min_students || 1} - {plan.max_students} Students</span>
                                                            {popular && <span className="badge bg-primary">Popular</span>}
                                                        </div>
                                                        <h6 className="fw-bold text-dark mb-2">{plan.name}</h6>
                                                        <div className="d-flex align-items-baseline gap-1 mb-3">
                                                            <span className="fw-bold text-dark" style={{ fontFamily: "'Outfit', sans-serif", fontSize: '28px' }}>
                                                                ₹{Number(plan.price).toLocaleString('en-IN')}
                                                            </span>
                                                            <span className="text-muted small">/ month</span>
                                                        </div>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onClick={() => openSignup(plan.id)}
                                                        className="btn w-100 justify-content-center"
                                                        style={popular ? ORANGE_BTN : SKY_OUTLINE_BTN}
                                                    >
                                                        SIGN UP NOW
                                                    </button>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </section>

                        {/* 4.5 Onboarded Schools Promotion Slider */}
                        {promotions.length > 0 && activeSlide && (
                            <section className="py-5" style={{ background: 'linear-gradient(#fff8f0 0%, #fff1e0 50%, #fff9f2 100%)' }}>
                                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                    <div className="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                                        <div>
                                            <span className="erp-pill-id">PROMOTION GALLERY</span>
                                            <h2 className="fw-bold mt-2 mb-0" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                                Schools Onboarded on {siteName}
                                            </h2>
                                        </div>
                                        <Link to="/gallery" className="btn btn-erp-outline text-decoration-none">View Full Gallery &rarr;</Link>
                                    </div>

                                    <div className="bg-white rounded-4 shadow-sm border overflow-hidden" style={{ borderColor: '#fed7aa' }}>
                                        <div className="row g-0 align-items-center">
                                            <div className="col-lg-6 position-relative">
                                                <img
                                                    src={activeSlide.image_url || '/images/hero-school-erp-3d.jpg'}
                                                    alt={activeSlide.school_name}
                                                    className="w-100 d-block"
                                                    style={{ height: '300px', objectFit: 'cover' }}
                                                />
                                                {activeSlide.school_code && (
                                                    <span className="badge bg-dark position-absolute" style={{ top: '14px', left: '14px', opacity: 0.88 }}>
                                                        {activeSlide.school_code}
                                                    </span>
                                                )}
                                            </div>
                                            <div className="col-lg-6 p-4 p-lg-5">
                                                <div className="d-flex align-items-center gap-2 text-info fw-semibold small mb-2">
                                                    <Building2 size={15} />
                                                    <span>{activeSlide.tagline || 'Onboarded School'}</span>
                                                </div>
                                                <h3 className="fw-bold text-dark mb-2" style={{ fontFamily: "'Outfit', sans-serif" }}>
                                                    {activeSlide.school_name}
                                                </h3>
                                                <p className="text-secondary mb-4" style={{ fontSize: '14.5px', lineHeight: 1.65 }}>
                                                    {activeSlide.caption}
                                                </p>

                                                <div className="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <div className="d-flex align-items-center gap-2">
                                                        <button
                                                            type="button"
                                                            onClick={() => setSlideIdx((i) => (i - 1 + promotions.length) % promotions.length)}
                                                            className="btn btn-erp-outline btn-sm"
                                                            aria-label="Previous school"
                                                        >
                                                            <ChevronLeft size={16} />
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setSlideIdx((i) => (i + 1) % promotions.length)}
                                                            className="btn btn-erp-outline btn-sm"
                                                            aria-label="Next school"
                                                        >
                                                            <ChevronRight size={16} />
                                                        </button>
                                                        <span className="text-muted small ms-2">
                                                            {(slideIdx % promotions.length) + 1} / {promotions.length}
                                                        </span>
                                                    </div>
                                                    <Link to="/gallery" className="btn text-decoration-none" style={ORANGE_BTN}>
                                                        Explore Gallery
                                                    </Link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        )}

                        {/* 5. Dynamic Blog Section (From DB blogs table) */}
                        {blogs.length > 0 && (
                            <section className="py-5" style={{ background: '#f8fafc' }}>
                                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                    <div className="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                                        <div>
                                            <span className="erp-pill-id">LATEST INSIGHTS</span>
                                            <h2 className="fw-bold mt-2 mb-0" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                                School ERP Blog &amp; Updates
                                            </h2>
                                        </div>
                                        <Link to="/blog" className="btn btn-erp-outline text-decoration-none">View All Articles</Link>
                                    </div>
                                    <div className="row g-3">
                                        {blogs.slice(0, 3).map((blog) => (
                                            <div className="col-md-4" key={blog.id}>
                                                <div className="erp-kpi-card p-0 overflow-hidden d-flex flex-column justify-content-between">
                                                    <div>
                                                        <img src={blog.image_url || '/images/hero-school-ecosystem-3d.jpg'} alt={blog.title} className="w-100" style={{ height: '170px', objectFit: 'cover' }} />
                                                        <div className="p-3">
                                                            <div className="d-flex justify-content-between align-items-center mb-2">
                                                                <span className="badge bg-info-subtle text-info">{blog.category}</span>
                                                                <span className="text-muted small d-inline-flex align-items-center gap-1"><Clock size={12} /> {blog.read_time}</span>
                                                            </div>
                                                            <h6 className="fw-bold text-dark mb-1">{blog.title}</h6>
                                                            <p className="text-secondary small mb-0">{blog.excerpt}</p>
                                                        </div>
                                                    </div>
                                                    <div className="px-3 pb-3">
                                                        <Link to={`/blog/${blog.slug}`} className="text-info fw-bold text-decoration-none small">Read Article &rarr;</Link>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </section>
                        )}

                        {/* 6. Final CTA Banner */}
                        <section className="py-5" style={{ background: 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 60%, #eef7ff 100%)' }}>
                            <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                                <div className="row align-items-center g-4">
                                    <div className="col-lg-7 text-center text-lg-start">
                                        <h2 className="fw-bold mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3vw, 34px)', color: '#1e293b' }}>
                                            Ready to Transform Your School &amp; Go Paperless?
                                        </h2>
                                        <p className="text-secondary mb-4">Provision your isolated school database and launch your white-label portal in under 10 seconds.</p>
                                        <div className="d-flex justify-content-center justify-content-lg-start gap-3 flex-wrap">
                                            <Link to="/master" className="btn text-decoration-none" style={ORANGE_BTN}>Start Setup Now</Link>
                                            <Link to="/school" className="btn text-decoration-none" style={SKY_OUTLINE_BTN}>School Admin Login</Link>
                                        </div>
                                    </div>
                                    <div className="col-lg-5">
                                        <Cta3DGraphic />
                                    </div>
                                </div>
                            </div>
                        </section>

                        <SchoolSignupModal
                            open={signupOpen}
                            onClose={() => setSignupOpen(false)}
                            plans={plans}
                            initialPlanId={signupPlanId}
                        />
                    </>
                );
            }}
        </PublicLayout>
    );
}

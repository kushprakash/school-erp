import React from 'react';
import { Link } from 'react-router-dom';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN, SKY_OUTLINE_BTN } from '../../components/PublicLayout';
import Hero3DGraphic from '../../components/Hero3DGraphic';

export default function AboutPage() {
    return (
        <PublicLayout>
            {({ settings }) => (
                <>
                    <section className="py-5" style={{ background: 'linear-gradient(135deg, #fff9f2 0%, #fff7ee 50%, #fffbf6 100%)' }}>
                        <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                            <div className="row align-items-center g-4">
                                <div className="col-lg-6">
                                    <span className="erp-pill-id">ABOUT US</span>
                                    <h1 className="fw-bold mt-2 mb-3" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                                        {settings.about_title || 'Built for High-Speed Indian Schools & Multi-Branch Institutions'}
                                    </h1>
                                    <p className="text-secondary mb-4" style={{ fontSize: '15.5px', lineHeight: 1.7 }}>
                                        {settings.about_description || 'We empower schools, coaching institutes, and multi-branch academies with automated admissions, zero-error fee ledgers, smart attendance, GPS bus tracking, and isolated tenant databases.'}
                                    </p>
                                    <div className="d-flex flex-wrap gap-2">
                                        <Link to="/pricing" className="btn text-decoration-none" style={ORANGE_BTN}>View Monthly Plans</Link>
                                        <Link to="/contact" className="btn text-decoration-none" style={SKY_OUTLINE_BTN}>Contact Us</Link>
                                    </div>
                                </div>
                                <div className="col-lg-6">
                                    <Hero3DGraphic />
                                </div>
                            </div>
                        </div>
                    </section>

                    <section className="py-5 bg-white">
                        <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                            <div className="row g-3 text-center">
                                {[
                                    { num: '500+', label: 'Schools & Academies Live' },
                                    { num: '28 States', label: 'CBSE / ICSE / State Boards' },
                                    { num: '10L+', label: 'Monthly Fee Receipts' },
                                    { num: '99.9%', label: 'Cloud Uptime SLA' },
                                ].map((s) => (
                                    <div className="col-6 col-lg-3" key={s.label}>
                                        <div className="erp-kpi-card">
                                            <div className="fw-bold text-info" style={{ fontFamily: "'Outfit', sans-serif", fontSize: '30px' }}>{s.num}</div>
                                            <div className="text-secondary small mt-1">{s.label}</div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                </>
            )}
        </PublicLayout>
    );
}

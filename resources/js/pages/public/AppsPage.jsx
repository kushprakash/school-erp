import React from 'react';
import { Monitor, Smartphone, MapPin, ShieldCheck, CheckCircle2 } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN, SKY_OUTLINE_BTN } from '../../components/PublicLayout';
import { Link } from 'react-router-dom';

export default function AppsPage() {
    return (
        <PublicLayout>
            <section className="py-5" style={{ background: 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 text-center" style={WIDE_CONTAINER}>
                    <span className="erp-pill-id">CROSS-PLATFORM SUITE</span>
                    <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                        School ERP for Web, Windows &amp; Android Apps
                    </h1>
                    <p className="text-secondary mb-0">One cloud account across Fee Counter PC, Parent Mobile App, and School Bus GPS Tracker</p>
                </div>
            </section>

            <section className="py-5 bg-white">
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                    <div className="row g-4">
                        {[
                            {
                                icon: Monitor,
                                title: 'Windows Desktop Fee Counter',
                                badge: 'Win 10 / 11 (64-bit)',
                                desc: 'High-speed fee counter with 80mm thermal printer, barcode ID card scanner, and instant offline sync.',
                                points: ['Sub-50ms thermal receipt print', 'USB barcode & biometric ready', 'Auto cloud backup'],
                            },
                            {
                                icon: Smartphone,
                                title: 'Parent & Student Android App',
                                badge: 'Android 8.0+ APK',
                                desc: 'Parents track daily attendance, homework, online fee payment, live classes, and report cards.',
                                points: ['Instant WhatsApp & Push alerts', 'Online fee & receipt PDF', 'CBT exams & video classes'],
                            },
                            {
                                icon: MapPin,
                                title: 'School Bus GPS Driver App',
                                badge: 'Live Google Map',
                                desc: 'Real-time school bus location tracking on Google Maps with stop alerts and boarding attendance.',
                                points: ['Live route map for parents', 'Stop arrival notifications', 'Driver & vehicle logs'],
                            },
                        ].map((app) => {
                            const Icon = app.icon;
                            return (
                                <div className="col-lg-4" key={app.title}>
                                    <div className="erp-kpi-card d-flex flex-column justify-content-between">
                                        <div>
                                            <div className="d-flex justify-content-between align-items-center mb-3">
                                                <div className="erp-icon-tile" style={{ background: '#ecfeff', color: '#0284c7' }}>
                                                    <Icon size={20} />
                                                </div>
                                                <span className="badge bg-info-subtle text-info">{app.badge}</span>
                                            </div>
                                            <h5 className="fw-bold text-dark mb-2">{app.title}</h5>
                                            <p className="text-secondary small mb-3">{app.desc}</p>
                                            <div className="d-flex flex-column gap-2 small text-secondary mb-4">
                                                {app.points.map((pt) => (
                                                    <div className="d-flex align-items-center gap-2" key={pt}>
                                                        <CheckCircle2 size={14} className="text-success" /> {pt}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                        <Link to="/contact" className="btn w-100 justify-content-center text-decoration-none" style={ORANGE_BTN}>
                                            Request App Access
                                        </Link>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    <div className="mt-4 p-3 rounded-4 bg-light border d-flex flex-wrap justify-content-center align-items-center gap-3 small text-secondary">
                        <span className="d-inline-flex align-items-center gap-1 fw-semibold text-dark"><ShieldCheck size={16} className="text-success" /> 100% Verified &amp; Secure</span>
                        <span>&bull; Auto Cloud Sync</span>
                        <span>&bull; Single Login Across Web &amp; Mobile</span>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}


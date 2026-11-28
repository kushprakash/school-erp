import React, { useState } from 'react';
import { MapPin, Phone, Mail, Send } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN } from '../../components/PublicLayout';

export default function ContactPage() {
    const [sent, setSent] = useState(false);

    return (
        <PublicLayout>
            {({ settings }) => (
                <>
                    <section className="py-5" style={{ background: 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%)' }}>
                        <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 text-center" style={WIDE_CONTAINER}>
                            <span className="erp-pill-id">CONTACT &amp; LOCATION</span>
                            <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                                Get in Touch with {settings.site_name || 'SchoolWala ERP'}
                            </h1>
                            <p className="text-secondary mb-0">Reach out for live school demos, custom integrations, or onboarding support</p>
                        </div>
                    </section>

                    <section className="py-5 bg-white">
                        <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                            <div className="row g-4">
                                <div className="col-lg-5 d-flex flex-column gap-3">
                                    <div className="erp-kpi-card">
                                        <h5 className="fw-bold text-dark mb-3">{settings.company_name || 'SchoolWala ERP'}</h5>
                                        <div className="d-flex flex-column gap-3 small text-secondary">
                                            <div className="d-flex gap-2"><MapPin size={16} className="text-info flex-shrink-0 mt-1" /> <span>{settings.contact_address}</span></div>
                                            <div className="d-flex gap-2"><Phone size={16} className="text-info flex-shrink-0" /> <span>{settings.contact_phone}</span></div>
                                            <div className="d-flex gap-2"><Mail size={16} className="text-info flex-shrink-0" /> <span>{settings.contact_email}</span></div>
                                            {settings.cin_number && <div><strong>CIN:</strong> {settings.cin_number}</div>}
                                            {settings.gstin_number && <div><strong>GSTIN:</strong> {settings.gstin_number}</div>}
                                        </div>
                                    </div>

                                    <div className="erp-kpi-card">
                                        <h6 className="fw-bold text-dark mb-3">Request a Live Demo</h6>
                                        {sent && <div className="alert alert-success py-2 small">Thank you! Our team will contact you shortly.</div>}
                                        <form onSubmit={(e) => { e.preventDefault(); setSent(true); }}>
                                            <div className="mb-2"><input type="text" className="form-control" placeholder="Your Name / Principal Name" required /></div>
                                            <div className="mb-2"><input type="text" className="form-control" placeholder="School Name & City" required /></div>
                                            <div className="mb-2"><input type="tel" className="form-control" placeholder="Phone / WhatsApp Number" required /></div>
                                            <div className="mb-3"><textarea rows={2} className="form-control" placeholder="Message..." /></div>
                                            <button type="submit" className="btn w-100 justify-content-center" style={ORANGE_BTN}>
                                                <Send size={14} /> Send Inquiry
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div className="col-lg-7">
                                    <div className="erp-kpi-card p-2 h-100" style={{ minHeight: '420px' }}>
                                        <iframe
                                            title="Office Location Google Map"
                                            src={settings.google_map_embed || 'https://www.google.com/maps?q=Patna,Bihar&output=embed'}
                                            width="100%"
                                            height="100%"
                                            style={{ border: 0, borderRadius: '10px', minHeight: '400px' }}
                                            loading="lazy"
                                            referrerPolicy="no-referrer-when-downgrade"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </>
            )}
        </PublicLayout>
    );
}


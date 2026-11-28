import React from 'react';
import { Link } from 'react-router-dom';
import { Users, IndianRupee, CalendarCheck, Award, Bus, BedDouble, Laptop, ShieldCheck } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN } from '../../components/PublicLayout';

const MODULES = [
    { icon: Users, title: 'Admissions & Student CRM', items: ['Enquiry & Follow-ups', 'Admission & Family Profiles', 'ID Cards & Certificates'] },
    { icon: IndianRupee, title: 'Fee Counter & Accounting', items: ['Fee Groups & Fine Rules', 'Thermal 80mm & A4 Receipts', 'Expenses & Refunds'] },
    { icon: CalendarCheck, title: 'Attendance & Biometric', items: ['Student & Staff Attendance', 'Biometric & RFID Sync', 'Parent Absent Alerts'] },
    { icon: Award, title: 'Exams & Report Cards', items: ['CBSE/ICSE Grade Setup', 'Marks Entry & Ranking', 'Bulk Admit & Report Cards'] },
    { icon: Bus, title: 'Transport & GPS Tracker', items: ['Google Map Bus Tracking', 'Drivers, Vehicles & Stops', 'Route Fee Structures'] },
    { icon: BedDouble, title: 'Hostel, Store & Library', items: ['Hostel Rooms & Beds', 'Inventory & Purchases', 'Library Books & Fines'] },
    { icon: Laptop, title: 'Online CBT & LMS', items: ['Online Exams & Question Bank', 'Video Classes & Playlists', 'Live Classes & Homework'] },
    { icon: ShieldCheck, title: 'Isolated Multi-Tenant DB', items: ['Dedicated MySQL Schema', 'White-Label Subdomain', 'Role & Permission Control'] },
];

export default function ServicesPage() {
    return (
        <PublicLayout>
            <section className="py-5" style={{ background: 'linear-gradient(#f0f9ff 0%, #e8f6ff 52%, #f5faff 100%)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 text-center" style={WIDE_CONTAINER}>
                    <span className="erp-pill-id">ALL-IN-ONE ERP MODULES</span>
                    <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                        End-to-End School ERP &amp; Campus Modules
                    </h1>
                    <p className="text-secondary mb-0">Every module works seamlessly across web, mobile app, and isolated school databases</p>
                </div>
            </section>

            <section className="py-5 bg-white">
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                    <div className="row g-3">
                        {MODULES.map((m) => {
                            const Icon = m.icon;
                            return (
                                <div className="col-md-6 col-xl-3" key={m.title}>
                                    <div className="erp-kpi-card">
                                        <div className="erp-icon-tile mb-3" style={{ background: '#ecfeff', color: '#0284c7' }}>
                                            <Icon size={18} />
                                        </div>
                                        <h6 className="fw-bold text-dark mb-2">{m.title}</h6>
                                        <ul className="list-unstyled text-secondary small mb-0 d-flex flex-column gap-1">
                                            {m.items.map((i) => <li key={i}>&bull; {i}</li>)}
                                        </ul>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                    <div className="text-center mt-5">
                        <Link to="/pricing" className="btn text-decoration-none" style={ORANGE_BTN}>Compare Monthly Plans</Link>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}


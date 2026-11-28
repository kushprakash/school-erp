import React, { useState } from 'react';
import { CheckCircle2 } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN, SKY_OUTLINE_BTN } from '../../components/PublicLayout';
import SchoolSignupModal from '../../components/SchoolSignupModal';

export default function PricingPage() {
    const [studentFilter, setStudentFilter] = useState('');
    const [signupOpen, setSignupOpen] = useState(false);
    const [signupPlanId, setSignupPlanId] = useState('');

    return (
        <PublicLayout>
            {({ plans = [] }) => {
                const filtered = studentFilter
                    ? plans.filter((p) => {
                          const c = Number(studentFilter);
                          return !c || (c >= (p.min_students || 1) && c <= (p.max_students || 999999));
                      })
                    : plans;

                return (
                    <section className="py-5 bg-white">
                        <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                            <div className="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                                <div>
                                    <span className="erp-pill-id">TRANSPARENT MONTHLY PRICING</span>
                                    <h1 className="fw-bold mt-2 mb-1" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 40px)', color: '#1e293b' }}>
                                        Choose the Right Plan for Your School
                                    </h1>
                                    <p className="text-secondary mb-0">Dynamic student-capacity plans managed directly from Super Admin</p>
                                </div>
                                <div style={{ minWidth: '240px' }}>
                                    <label className="form-label small fw-bold text-secondary mb-1">FILTER BY STUDENT COUNT</label>
                                    <input
                                        type="number"
                                        min="1"
                                        max="10000"
                                        className="form-control"
                                        placeholder="e.g. 350 students..."
                                        value={studentFilter}
                                        onChange={(e) => setStudentFilter(e.target.value)}
                                    />
                                </div>
                            </div>

                            <div className="row g-3">
                                {filtered.map((plan) => {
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
                                                    <div className="d-flex flex-column gap-2 mb-3 small text-secondary">
                                                        <div className="d-flex align-items-center gap-2"><CheckCircle2 size={14} className="text-success" /> {plan.min_students || 1} to {plan.max_students} Students</div>
                                                        <div className="d-flex align-items-center gap-2"><CheckCircle2 size={14} className="text-success" /> Up to {plan.max_branches} Branches</div>
                                                        <div className="d-flex align-items-center gap-2"><CheckCircle2 size={14} className="text-success" /> Up to {plan.max_users} Staff Users</div>
                                                        <div className="d-flex align-items-center gap-2"><CheckCircle2 size={14} className="text-success" /> Isolated MySQL Database</div>
                                                    </div>
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() => { setSignupPlanId(String(plan.id)); setSignupOpen(true); }}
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

                        <SchoolSignupModal
                            open={signupOpen}
                            onClose={() => setSignupOpen(false)}
                            plans={plans}
                            initialPlanId={signupPlanId}
                        />
                    </section>
                );
            }}
        </PublicLayout>
    );
}


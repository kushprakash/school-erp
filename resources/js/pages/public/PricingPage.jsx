import React, { useState } from 'react';
import PublicLayout, { WIDE_CONTAINER } from '../../components/PublicLayout';
import SchoolSignupModal from '../../components/SchoolSignupModal';
import PricingPlanCards from '../../components/PricingPlanCards';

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
                    <section className="py-5" style={{ background: 'linear-gradient(180deg, #ffffff 0%, #f8fafc 100%)' }}>
                        <div className="container-fluid px-3 px-md-4 px-xl-5 py-3" style={WIDE_CONTAINER}>
                            <div className="text-center mx-auto mb-4" style={{ maxWidth: '720px' }}>
                                <span className="erp-pill-id">TRANSPARENT SUBSCRIPTION PACKAGES</span>
                                <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 40px)', color: '#0f172a' }}>
                                    Choose the Right Plan for Your School
                                </h1>
                                <p className="text-secondary mb-3" style={{ fontSize: '15px' }}>
                                    Real-time MySQL synchronized pricing. Includes isolated database, free cloud updates, and dedicated school support.
                                </p>
                                <div className="mx-auto" style={{ maxWidth: '280px' }}>
                                    <input
                                        type="number"
                                        min="1"
                                        max="25000"
                                        className="form-control form-control-sm text-center rounded-pill"
                                        placeholder="Filter by student count (e.g. 350)"
                                        value={studentFilter}
                                        onChange={(e) => setStudentFilter(e.target.value)}
                                    />
                                </div>
                            </div>

                            <PricingPlanCards
                                plans={filtered}
                                onSelectPlan={(id) => {
                                    setSignupPlanId(String(id));
                                    setSignupOpen(true);
                                }}
                            />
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

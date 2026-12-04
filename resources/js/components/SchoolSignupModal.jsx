import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
    X,
    CheckCircle2,
    ArrowRight,
    QrCode,
    Smartphone,
    ShieldCheck,
    Copy,
    ExternalLink,
} from 'lucide-react';
import { apiRequest } from '../services/api';
import { openEnexaBlankPopup, navigateEnexaPopup } from '../utils/enexaPopup';

export default function SchoolSignupModal({ open, onClose, plans = [], initialPlanId = '' }) {
    const [step, setStep] = useState(1); // 1: Plan Summary, 2: School Form, 3: Paytm QR, 4: Done
    const [form, setForm] = useState({
        plan_id: initialPlanId || (plans[0]?.id ? String(plans[0].id) : ''),
        referral_code: '',
        school_name: '',
        owner_name: '',
        mobile: '',
        email: '',
    });
    const [referralInfo, setReferralInfo] = useState(null);
    const [submitting, setSubmitting] = useState(false);
    const [error, setError] = useState('');
    const [qrData, setQrData] = useState(null);
    const [copiedUpi, setCopiedUpi] = useState(false);
    const [result, setResult] = useState(null);

    useEffect(() => {
        if (open) {
            setStep(1);
            setResult(null);
            setQrData(null);
            setReferralInfo(null);
            setError('');
            setForm((prev) => ({
                ...prev,
                plan_id: initialPlanId ? String(initialPlanId) : (prev.plan_id || (plans[0]?.id ? String(plans[0].id) : '')),
            }));
        }
    }, [open, initialPlanId, plans]);

    // Auto-verify payment every 2 seconds on Step 3 + listen for popup postMessage
    useEffect(() => {
        if (step !== 3 || !qrData?.order_id || result) return;
        let locked = false;

        const completeOnboard = async () => {
            if (locked) return;
            locked = true;
            try {
                const onboardRes = await apiRequest('/api/public/onboard/verify-qr', {
                    method: 'POST',
                    body: JSON.stringify({ order_id: qrData.order_id }),
                });
                setResult(onboardRes.credentials);
                setStep(4);
            } catch (err) {
                locked = false;
                setError(err.message || 'Verification failed. Please try again.');
            }
        };

        const handleMessage = (event) => {
            if (event?.data?.type === 'ENEXA_PAYMENT_RESULT' && qrData?.bridge_token && event.data.bridge_token === qrData.bridge_token) {
                if (event.data.is_paid) {
                    clearInterval(timer);
                    completeOnboard();
                } else {
                    clearInterval(timer);
                    setError('Payment was cancelled or failed. Please try again.');
                }
            }
        };
        window.addEventListener('message', handleMessage);

        const timer = setInterval(async () => {
            if (locked) return;
            try {
                const statusRes = await apiRequest(`/api/public/onboard/order-status?order_id=${encodeURIComponent(qrData.order_id)}`);
                if (statusRes.status === 'TXN_SUCCESS') {
                    clearInterval(timer);
                    completeOnboard();
                } else if (statusRes.status === 'TXN_FAILURE') {
                    clearInterval(timer);
                    setError(statusRes.resp_msg || 'Payment failed or cancelled. Please try again.');
                }
            } catch {
                // Keep polling silently
            }
        }, 2000);

        return () => {
            window.removeEventListener('message', handleMessage);
            clearInterval(timer);
        };
    }, [step, qrData, result]);

    if (!open) return null;

    const selectedPlan = plans.find((p) => String(p.id) === String(form.plan_id)) || plans[0];

    const handleVerifyReferral = async () => {
        if (!form.referral_code.trim()) return;
        setError('');
        try {
            const res = await apiRequest(`/api/public/verify-referral?code=${encodeURIComponent(form.referral_code.trim())}`);
            setReferralInfo({ valid: true, text: `Verified: ${res.partner_name}` });
        } catch (err) {
            setReferralInfo({ valid: false, text: err.message });
        }
    };

    const handleInitiateQr = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        setError('');
        const popup = openEnexaBlankPopup();
        try {
            const res = await apiRequest('/api/public/onboard/initiate-qr', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setQrData(res);
            if (res.checkout_url) {
                navigateEnexaPopup(popup, res.checkout_url);
            } else if (popup && !popup.closed) {
                popup.close();
            }
            setStep(3);
        } catch (err) {
            if (popup && !popup.closed) popup.close();
            setError(err.message || 'Could not initiate payment');
        } finally {
            setSubmitting(false);
        }
    };

    const copyUpi = () => {
        if (qrData?.vpa) {
            navigator.clipboard?.writeText(qrData.vpa);
            setCopiedUpi(true);
            setTimeout(() => setCopiedUpi(false), 1500);
        }
    };

    const gradientBtn = {
        background: 'linear-gradient(90deg, #0b4a8b 0%, #0ea5e9 100%)',
        color: '#ffffff',
        border: 'none',
        borderRadius: '10px',
        fontWeight: 600,
        padding: '10px 20px',
        boxShadow: '0 6px 18px rgba(14, 165, 233, 0.25)',
    };

    return (
        <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.58)', backdropFilter: 'blur(4px)', zIndex: 2050 }}>
            <div className="modal-dialog modal-dialog-centered" style={{ maxWidth: '520px' }}>
                <div className="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                    {/* Clean Header matching Shoppy Screenshots */}
                    <div className="px-4 pt-4 pb-3 border-bottom d-flex justify-content-between align-items-start">
                        <div>
                            <h5 className="fw-bold text-dark mb-1" style={{ fontSize: '18px' }}>
                                Onboard Your School — {selectedPlan?.name || 'Monthly Package'}
                            </h5>
                            <div className="text-muted" style={{ fontSize: '12px' }}>
                                Step {step} of 4 &bull; Dedicated Database Provisioning
                            </div>
                        </div>
                        <button type="button" className="btn btn-link text-secondary p-1 border-0" onClick={onClose}>
                            <X size={18} />
                        </button>
                    </div>

                    {/* STEP 1: Product / Plan Details & Subscription Amount */}
                    {step === 1 && selectedPlan && (
                        <div className="p-4">
                            <div className="p-3 rounded-4 border mb-3" style={{ background: 'linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%)', borderColor: '#bae6fd' }}>
                                <div className="d-flex justify-content-between align-items-center mb-2">
                                    <span className="badge bg-info-subtle text-info">SELECTED PLAN</span>
                                    <span className="badge bg-success-subtle text-success">Monthly Billing</span>
                                </div>
                                <h5 className="fw-bold text-dark mb-1">{selectedPlan.name}</h5>
                                <div className="d-flex align-items-baseline gap-1 mb-3">
                                    <span className="fw-bold text-dark" style={{ fontSize: '30px' }}>
                                        ₹{Number(selectedPlan.price).toLocaleString('en-IN')}
                                    </span>
                                    <span className="text-muted small">/ month</span>
                                </div>
                                <div className="row g-2 small text-secondary">
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> {selectedPlan.min_students || 1} - {selectedPlan.max_students} Students</div>
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> Up to {selectedPlan.max_branches} Branches</div>
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> Up to {selectedPlan.max_users} Staff Users</div>
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> Isolated MySQL DB</div>
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> All 80+ ERP Modules</div>
                                    <div className="col-6 d-flex align-items-center gap-1"><CheckCircle2 size={14} className="text-success" /> GPS Bus &amp; Mobile App</div>
                                </div>
                            </div>

                            <div className="mb-3">
                                <label className="form-label text-muted small fw-bold">CHANGE PLAN (OPTIONAL)</label>
                                <select className="form-select" value={form.plan_id} onChange={(e) => setForm({ ...form, plan_id: e.target.value })}>
                                    {plans.map((p) => (
                                        <option key={p.id} value={p.id}>
                                            {p.name} — ₹{Number(p.price).toLocaleString('en-IN')}/mo
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="d-flex justify-content-between align-items-center pt-2">
                                <button type="button" className="btn btn-link text-secondary text-decoration-none p-0" onClick={onClose}>Cancel</button>
                                <button type="button" onClick={() => setStep(2)} className="btn d-inline-flex align-items-center gap-2" style={gradientBtn}>
                                    <span>Continue to School Details</span> <ArrowRight size={15} />
                                </button>
                            </div>
                        </div>
                    )}

                    {/* STEP 2: School & Referral Form (Matches Screenshot 1) */}
                    {step === 2 && (
                        <form onSubmit={handleInitiateQr} className="p-4">
                            {error && <div className="alert alert-danger py-2 px-3 small rounded-3">{error}</div>}

                            <div className="p-3 rounded-3 border bg-light mb-3">
                                <div className="d-flex justify-content-between align-items-center mb-2">
                                    <label className="form-label small fw-bold text-dark mb-0">Referral Code / Agent Code</label>
                                    <span className="text-muted" style={{ fontSize: '11px' }}>Optional Partner Code</span>
                                </div>
                                <div className="input-group">
                                    <input
                                        type="text"
                                        className="form-control bg-white"
                                        placeholder="E.G. PARTNER10"
                                        value={form.referral_code}
                                        onChange={(e) => {
                                            setForm({ ...form, referral_code: e.target.value.toUpperCase() });
                                            setReferralInfo(null);
                                        }}
                                    />
                                    <button type="button" onClick={handleVerifyReferral} className="btn btn-erp-outline">Verify</button>
                                </div>
                                {referralInfo && (
                                    <div className={`small mt-1 fw-semibold ${referralInfo.valid ? 'text-success' : 'text-danger'}`}>
                                        {referralInfo.text}
                                    </div>
                                )}
                            </div>

                            <div className="mb-3">
                                <label className="form-label small fw-bold text-dark">School Name *</label>
                                <input
                                    type="text"
                                    className="form-control"
                                    placeholder="e.g. Bright Future Academy"
                                    value={form.school_name}
                                    onChange={(e) => setForm({ ...form, school_name: e.target.value })}
                                    required
                                />
                            </div>

                            <div className="row g-3 mb-3">
                                <div className="col-md-6">
                                    <label className="form-label small fw-bold text-dark">Owner Name *</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="e.g. Rajesh Kumar"
                                        value={form.owner_name}
                                        onChange={(e) => setForm({ ...form, owner_name: e.target.value })}
                                        required
                                    />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-bold text-dark">Mobile Number *</label>
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="e.g. 9876543210"
                                        value={form.mobile}
                                        onChange={(e) => setForm({ ...form, mobile: e.target.value })}
                                        required
                                    />
                                </div>
                            </div>

                            <div className="mb-4">
                                <label className="form-label small fw-bold text-dark">Email Address (Login ID &amp; Credentials Delivery) *</label>
                                <input
                                    type="email"
                                    className="form-control"
                                    placeholder="principal@school.com"
                                    value={form.email}
                                    onChange={(e) => setForm({ ...form, email: e.target.value })}
                                    required
                                />
                                <div className="form-text" style={{ fontSize: '11px' }}>
                                    Your school access credentials &amp; invoice will be sent to this email.
                                </div>
                            </div>

                            <div className="d-flex justify-content-between align-items-center pt-2 border-top">
                                <button type="button" className="btn btn-link text-secondary text-decoration-none p-0" onClick={() => setStep(1)}>
                                    Back
                                </button>
                                <button type="submit" disabled={submitting} className="btn d-inline-flex align-items-center gap-2" style={gradientBtn}>
                                    <span>{submitting ? 'Generating QR...' : 'Proceed to Paytm UPI Payment'}</span>
                                    <ArrowRight size={15} />
                                </button>
                            </div>
                        </form>
                    )}

                    {/* STEP 3: Paytm UPI & Dynamic QR (Auto-Detecting Every 1s — Matches Screenshot 2) */}
                    {step === 3 && qrData && (
                        <div className="p-4">
                            <div className="p-3 rounded-3 border mb-3 d-flex align-items-center justify-content-between" style={{ background: 'linear-gradient(90deg, #f0f9ff 0%, #ffffff 100%)', borderColor: '#bae6fd' }}>
                                <div className="d-flex align-items-center gap-3">
                                    <div className="d-flex align-items-center justify-content-center rounded-3 text-white" style={{ width: 38, height: 38, background: '#0ea5e9' }}>
                                        <QrCode size={20} />
                                    </div>
                                    <div>
                                        <div className="d-flex align-items-center gap-2">
                                            <strong className="text-dark" style={{ fontSize: '13px' }}>Paytm UPI &amp; Dynamic QR</strong>
                                            <span className="badge bg-info text-white" style={{ fontSize: '9.5px' }}>INSTANT ACTIVATION</span>
                                        </div>
                                        <div className="text-muted" style={{ fontSize: '11px' }}>Scan with any UPI App &bull; Instant Automatic Database Provisioning</div>
                                    </div>
                                </div>
                                <ShieldCheck size={18} className="text-success flex-shrink-0" />
                            </div>

                            {qrData.checkout_url ? (
                                <div className="p-4 rounded-4 border text-center mb-3" style={{ background: '#fafcff', borderColor: '#e2e8f0' }}>
                                    <div className="text-muted small fw-semibold mb-3">
                                        AMOUNT TO PAY: <strong className="text-dark fs-4 ms-1">₹{qrData.formatted_amount}</strong>
                                    </div>
                                    <div className="py-3">
                                        <div className="spinner-border text-primary mb-3" role="status" />
                                        <div className="fw-bold text-dark mb-1">Waiting for payment confirmation...</div>
                                        <div className="text-muted small mb-3">
                                            Complete your payment in the popup window. It will close automatically once verified.
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => navigateEnexaPopup(null, qrData.checkout_url)}
                                        className="btn w-100 justify-content-center d-flex align-items-center gap-2"
                                        style={gradientBtn}
                                    >
                                        <ExternalLink size={15} />
                                        <span>Open / Reopen Payment Window</span>
                                    </button>
                                </div>
                            ) : (
                            <>
                            <div className="p-4 rounded-4 border text-center mb-3" style={{ background: '#fafcff', borderColor: '#e2e8f0' }}>
                                <div className="text-muted small fw-semibold mb-2">
                                    AMOUNT TO PAY: <strong className="text-dark fs-4 ms-1">₹{qrData.formatted_amount}</strong>
                                </div>

                                <div className="d-inline-block p-3 bg-white rounded-4 border shadow-sm mb-3">
                                    <img src={qrData.qr_image_url} alt="Paytm UPI QR" style={{ width: '210px', height: '210px' }} />
                                    <div className="small fw-semibold text-dark mt-2">Scan &amp; Pay via Any UPI App</div>
                                </div>

                                <div className="d-flex justify-content-center align-items-center gap-2 mb-2" style={{ fontSize: '12px' }}>
                                    <span className="text-muted">Merchant UPI:</span>
                                    <code className="px-2 py-1 bg-white border rounded text-dark">{qrData.vpa}</code>
                                    <button type="button" onClick={copyUpi} className="btn btn-sm btn-link p-0 text-secondary" title="Copy UPI ID">
                                        {copiedUpi ? <CheckCircle2 size={14} className="text-success" /> : <Copy size={14} />}
                                    </button>
                                </div>
                                <div className="text-muted" style={{ fontSize: '10.5px' }}>
                                    Supported: Paytm &bull; Google Pay &bull; PhonePe &bull; BHIM &bull; CRED &bull; Any Bank UPI
                                </div>
                            </div>

                            <a href={qrData.upi_intent_url} className="btn w-100 justify-content-center text-decoration-none d-flex align-items-center gap-2 mb-3" style={gradientBtn}>
                                <Smartphone size={15} />
                                <span>Pay via UPI App (Mobile GPay / PhonePe / Paytm)</span>
                                <ExternalLink size={14} />
                            </a>
                            </>
                            )}

                            <div className="d-flex justify-content-between align-items-center small pt-2">
                                <button type="button" className="btn btn-link text-secondary text-decoration-none p-0 small" onClick={() => setStep(2)}>
                                    &larr; Back to School Details
                                </button>
                                <span className="text-success fw-semibold d-inline-flex align-items-center gap-2">
                                    <span className="rounded-circle bg-success d-inline-block" style={{ width: 8, height: 8 }} />
                                    Auto-detecting payment...
                                </span>
                            </div>
                            <div className="text-center text-muted mt-2" style={{ fontSize: '10.5px' }}>
                                Payment will be auto-verified within 1 second of UPI success. No manual action needed.
                            </div>
                        </div>
                    )}

                    {/* STEP 4: School Onboarded Credentials */}
                    {step === 4 && result && (
                        <div className="p-4 text-center">
                            <div className="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style={{ width: 54, height: 54, background: '#dcfce7', color: '#15803d' }}>
                                <CheckCircle2 size={28} />
                            </div>
                            <h5 className="fw-bold text-dark mb-1">Payment Verified &amp; School Created!</h5>
                            <p className="text-secondary small mb-3">
                                Save your auto-generated School Code. You can customize it later in School Settings.
                            </p>

                            <div className="p-3 rounded-3 bg-light border text-start small mb-4">
                                <div className="d-flex justify-content-between py-1 border-bottom"><span className="text-muted">School Name</span><strong className="text-dark">{result.school_name}</strong></div>
                                <div className="d-flex justify-content-between py-1 border-bottom"><span className="text-muted">Unique School Code</span><strong className="text-info fs-6">{result.school_code}</strong></div>
                                <div className="d-flex justify-content-between py-1 border-bottom"><span className="text-muted">Admin Email</span><strong className="text-dark">{result.email}</strong></div>
                                <div className="d-flex justify-content-between py-1 border-bottom"><span className="text-muted">Default Password</span><strong className="text-dark">{result.password}</strong></div>
                                <div className="d-flex justify-content-between pt-1"><span className="text-muted">Plan Expiry Date</span><strong className="text-success">{result.expiry_date}</strong></div>
                            </div>

                            <Link
                                to={`/school?school_code=${result.school_code}`}
                                className="btn w-100 justify-content-center text-decoration-none py-2 d-inline-flex align-items-center gap-2"
                                style={gradientBtn}
                                onClick={onClose}
                            >
                                <span>Login to School ERP</span> <ArrowRight size={15} />
                            </Link>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

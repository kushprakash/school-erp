import React, { useEffect, useState } from 'react';
import { useNavigate, useSearchParams, Link } from 'react-router-dom';
import {
    GraduationCap,
    Building2,
    Lock,
    ArrowRight,
    ArrowLeft,
    CheckCircle2,
    UserCheck,
    Eye,
    EyeOff,
} from 'lucide-react';
import { apiRequest } from '../services/api';

function resolveAssetUrl(url) {
    if (!url) return '';
    if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('/')) {
        return url;
    }
    return `/${url}`;
}

export default function SchoolLogin() {
    const navigate = useNavigate();
    const [searchParams] = useSearchParams();
    const initialCode = (searchParams.get('school_code') || '').trim().toUpperCase();

    const [brand, setBrand] = useState(() => {
        const s = (typeof window !== 'undefined' && window.__INITIAL_SITE__?.settings) || {};
        return {
            name: s.site_name || 'Enexa ERP',
            logo: resolveAssetUrl(s.logo_url || s.footer_logo_url || ''),
            tagline: s.tagline || s.hero_subtitle || 'Cloud School ERP & Student Management Platform',
        };
    });

    const [step, setStep] = useState(1); // 1 = School Code, 2 = Employee Code / Login ID & Password
    const [schoolCode, setSchoolCode] = useState(initialCode);
    const [previewSchool, setPreviewSchool] = useState(null);
    const [verifiedSchool, setVerifiedSchool] = useState(null);

    const initialMode = ['staff', 'parent', 'student'].includes((searchParams.get('mode') || '').toLowerCase())
        ? searchParams.get('mode').toLowerCase()
        : 'staff';
    const [loginMode, setLoginMode] = useState(initialMode); // 'staff' | 'parent' | 'student'
    const [loginId, setLoginId] = useState('');
    const [password, setPassword] = useState('');
    const [showPassword, setShowPassword] = useState(false);
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        apiRequest('/api/public/site')
            .then((res) => {
                const s = res?.settings || {};
                setBrand({
                    name: s.site_name || 'Enexa ERP',
                    logo: resolveAssetUrl(s.logo_url || s.footer_logo_url || ''),
                    tagline: s.tagline || s.hero_subtitle || 'Cloud School ERP & Student Management Platform',
                });
            })
            .catch(() => {});
    }, []);

    // Live school preview as soon as user enters a valid School Code
    useEffect(() => {
        const cleanCode = schoolCode.trim().toUpperCase();
        if (step !== 1 || cleanCode.length < 3) {
            setPreviewSchool(null);
            return;
        }

        const timer = setTimeout(() => {
            apiRequest('/api/school/select-school', {
                method: 'POST',
                body: JSON.stringify({ school_code: cleanCode }),
            })
                .then((res) => {
                    if (res?.school) {
                        setPreviewSchool(res.school);
                        setError('');
                    }
                })
                .catch(() => {
                    setPreviewSchool(null);
                });
        }, 350);

        return () => clearTimeout(timer);
    }, [schoolCode, step]);

    const verifySchoolCode = async (codeToVerify) => {
        const cleanCode = (codeToVerify || '').trim().toUpperCase();
        if (!cleanCode) {
            setError('Please enter your School Code.');
            return;
        }
        setError('');
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/select-school', {
                method: 'POST',
                body: JSON.stringify({ school_code: cleanCode }),
            });
            setVerifiedSchool(res.school);
            setPreviewSchool(res.school);
            setSchoolCode(res.school.school_code);
            const iconHref = res.school?.favicon || res.school?.logo;
            if (iconHref) {
                ['icon', 'shortcut icon'].forEach((rel) => {
                    let link = document.head.querySelector(`link[rel='${rel}']`);
                    if (!link) {
                        link = document.createElement('link');
                        link.rel = rel;
                        document.head.appendChild(link);
                    }
                    link.href = iconHref;
                });
            }
            if (res.school?.school_name) {
                document.title = `${res.school.school_name} — ERP Login`;
            }
            setStep(2);
        } catch (err) {
            setPreviewSchool(null);
            setError(err.message || 'Invalid School Code. Please check and try again.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        if (initialCode) {
            verifySchoolCode(initialCode);
        }
    }, [initialCode]);

    const handleStep1Submit = (e) => {
        e.preventDefault();
        verifySchoolCode(schoolCode);
    };

    const handleStep2Submit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        const code = verifiedSchool?.school_code || schoolCode;
        try {
            if (loginMode === 'staff') {
                await apiRequest('/api/school/login', {
                    method: 'POST',
                    headers: { 'X-School-Code': code },
                    body: JSON.stringify({ login_id: loginId.trim(), password }),
                });
                navigate('/school/dashboard');
            } else {
                const res = await apiRequest('/api/portal/login', {
                    method: 'POST',
                    headers: { 'X-School-Code': code },
                    body: JSON.stringify({
                        school_code: code,
                        login_type: loginMode,
                        identifier: loginId.trim(),
                        password,
                    }),
                });
                if (res?.token) {
                    localStorage.setItem('enexa_portal_token', res.token);
                    localStorage.setItem('enexa_portal_school_code', code);
                }
                navigate('/portal');
            }
        } catch (err) {
            setError(err.message || 'Login failed. Please check your credentials.');
        } finally {
            setLoading(false);
        }
    };

    const handleChangeSchool = () => {
        setStep(1);
        setVerifiedSchool(null);
        setError('');
        setPassword('');
    };

    const activeSchool = verifiedSchool || previewSchool;
    const schoolLogoUrl = resolveAssetUrl(activeSchool?.logo || '');
    const schoolInitials = (activeSchool?.school_name || 'SC')
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('');
    const accentColor = activeSchool?.theme_color || '#0ea5e9';

    return (
        <div
            className="min-vh-100 d-flex align-items-center justify-content-center p-3 p-md-4"
            style={{
                backgroundColor: '#f4f6f9',
                backgroundImage:
                    'linear-gradient(rgba(59, 130, 246, 0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(59, 130, 246, 0.08) 1px, transparent 1px)',
                backgroundSize: '30px 30px',
                backgroundAttachment: 'fixed',
            }}
        >
            <div
                className="w-100 overflow-hidden"
                style={{
                    maxWidth: '960px',
                    minHeight: '520px',
                    background: 'rgba(255, 255, 255, 0.96)',
                    backdropFilter: 'blur(20px)',
                    borderRadius: '20px',
                    boxShadow: '0 15px 45px rgba(0, 0, 0, 0.1)',
                    border: '1px solid rgba(255, 255, 255, 0.6)',
                }}
            >
                <div className="row g-0 h-100" style={{ minHeight: '520px' }}>
                    {/* LEFT SIDE: Enexa ERP Logo & Branding (Theme Navy-to-Sky Gradient) */}
                    <div
                        className="col-lg-5 d-flex flex-column align-items-center justify-content-center text-center p-4 p-md-5 text-white"
                        style={{
                            background: 'linear-gradient(145deg, #0f2133 0%, #0d3b66 55%, #0284c7 100%)',
                        }}
                    >
                        <div
                            className="rounded-4 bg-white d-flex align-items-center justify-content-center mb-4 shadow"
                            style={{
                                minWidth: '90px',
                                maxWidth: '220px',
                                height: '76px',
                                border: '3px solid rgba(255, 255, 255, 0.85)',
                                padding: '10px 18px',
                                overflow: 'hidden',
                            }}
                        >
                            {brand.logo ? (
                                <img
                                    src={brand.logo}
                                    alt={brand.name}
                                    style={{ maxWidth: '100%', maxHeight: '100%', objectFit: 'contain' }}
                                />
                            ) : (
                                <GraduationCap size={38} color="#0284c7" />
                            )}
                        </div>

                        <h3 className="fw-bold mb-2" style={{ color: '#38bdf8', letterSpacing: '0.5px' }}>
                            {brand.name}
                        </h3>
                        <p
                            className="mb-4"
                            style={{
                                fontSize: '13px',
                                color: 'rgba(255, 255, 255, 0.88)',
                                maxWidth: '300px',
                                lineHeight: 1.6,
                            }}
                        >
                            {brand.tagline}
                        </p>

                        <div className="d-flex flex-column gap-2 w-100 align-items-center">
                            {(loginMode === 'parent'
                                ? [
                                      'Real-time Child Analytics & Rank',
                                      'Fee Ledger, Receipts & Alerts',
                                      'Attendance, Homework & Birthdays',
                                  ]
                                : loginMode === 'student'
                                  ? [
                                        'Smart Study Hub & Timetable',
                                        'Achievement Badges & Class Rank',
                                        'Exam Results & Birthday Wishes',
                                    ]
                                  : [
                                        'Dedicated School Database',
                                        'Employee Code Secure Login',
                                        '100% Cloud ERP Access',
                                    ]
                            ).map((item) => (
                                <div
                                    key={item}
                                    className="d-flex align-items-center gap-2 px-4 py-2 rounded-pill w-100"
                                    style={{
                                        maxWidth: '275px',
                                        backgroundColor: 'rgba(255, 255, 255, 0.1)',
                                        border: '1px solid rgba(255, 255, 255, 0.25)',
                                        fontSize: '13px',
                                        fontWeight: 600,
                                    }}
                                >
                                    <CheckCircle2 size={16} color="#4ade80" className="flex-shrink-0" />
                                    <span>{item}</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* RIGHT SIDE: School Logo (top), School Name & Code (below), then Login Form */}
                    <div className="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
                        {/* Dynamic Centered School Logo -> Name -> Code */}
                        <div className="text-center mb-4 pb-3 border-bottom position-relative">
                            <span
                                className="badge bg-light text-dark border fw-semibold px-3 py-1 position-absolute top-0 end-0"
                                style={{ fontSize: '11px' }}
                            >
                                Step {step} of 2
                            </span>

                            <div className="d-flex justify-content-center mb-3">
                                {activeSchool ? (
                                    <div
                                        className="rounded-circle d-flex align-items-center justify-content-center overflow-hidden shadow-sm"
                                        style={{
                                            width: '74px',
                                            height: '74px',
                                            background: schoolLogoUrl ? '#f8fafc' : accentColor,
                                            border: '3px solid #e0f2fe',
                                            color: '#fff',
                                            fontWeight: 800,
                                            fontSize: '24px',
                                        }}
                                    >
                                        {schoolLogoUrl ? (
                                            <img
                                                src={schoolLogoUrl}
                                                alt={activeSchool.school_name}
                                                style={{ width: '100%', height: '100%', objectFit: 'contain', padding: '6px' }}
                                            />
                                        ) : (
                                            <span>{schoolInitials || 'SC'}</span>
                                        )}
                                    </div>
                                ) : (
                                    <div
                                        className="rounded-circle bg-light border d-flex align-items-center justify-content-center text-secondary"
                                        style={{ width: '74px', height: '74px' }}
                                    >
                                        <Building2 size={30} />
                                    </div>
                                )}
                            </div>

                            <h5 className="fw-bold text-dark mb-1">
                                {activeSchool ? activeSchool.school_name : 'School Portal Login'}
                            </h5>

                            <div className="text-muted small d-inline-flex align-items-center justify-content-center gap-1">
                                {activeSchool ? (
                                    <>
                                        <CheckCircle2 size={14} className="text-success" />
                                        <span className="text-success fw-semibold">
                                            School Code: {activeSchool.school_code}
                                        </span>
                                    </>
                                ) : (
                                    <span>Enter your School Code to continue</span>
                                )}
                            </div>
                        </div>

                        {error && (
                            <div className="alert alert-danger border-0 py-2 px-3 small rounded-3 mb-3">
                                {error}
                            </div>
                        )}

                        {step === 1 ? (
                            <form onSubmit={handleStep1Submit}>
                                <div className="mb-3">
                                    <label className="form-label small fw-bold text-secondary">
                                        SCHOOL CODE
                                    </label>
                                    <div
                                        className="d-flex align-items-center border rounded-3 bg-white overflow-hidden"
                                        style={{ height: '50px', borderColor: '#cbd5e1' }}
                                    >
                                        <span
                                            className="d-flex align-items-center justify-content-center bg-light border-end h-100 text-secondary flex-shrink-0"
                                            style={{ width: '46px' }}
                                        >
                                            <Building2 size={18} />
                                        </span>
                                        <input
                                            type="text"
                                            className="form-control border-0 shadow-none h-100 px-3 fw-bold text-uppercase"
                                            style={{ borderRadius: 0, fontSize: '15px' }}
                                            placeholder="e.g. SCH29600"
                                            value={schoolCode}
                                            onChange={(e) => setSchoolCode(e.target.value.toUpperCase())}
                                            autoFocus
                                            required
                                        />
                                    </div>
                                    <div className="form-text small text-muted mt-2">
                                        School Code dalte hi aapke school ka logo aur naam upar load ho jayega.
                                    </div>
                                    {loginMode !== 'staff' && (
                                        <div className="form-text small text-muted mt-1">
                                            {loginMode === 'parent'
                                                ? 'Tip: Use your portal password, registered mobile, or child DOB (YYYY-MM-DD).'
                                                : 'Tip: Use your portal password or your Date of Birth (YYYY-MM-DD).'}
                                        </div>
                                    )}
                                </div>

                                <button
                                    type="submit"
                                    disabled={loading || !schoolCode.trim()}
                                    className="btn w-100 py-2 mt-2 d-flex align-items-center justify-content-center gap-2 text-white fw-semibold border-0 shadow-sm"
                                    style={{
                                        background: 'linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%)',
                                        borderRadius: '10px',
                                        height: '48px',
                                    }}
                                >
                                    <span>{loading ? 'Verifying School...' : 'Continue to Login'}</span>
                                    <ArrowRight size={16} />
                                </button>
                            </form>
                        ) : (
                            <form onSubmit={handleStep2Submit}>
                                <div className="d-flex justify-content-between align-items-center mb-3">
                                    <span className="small text-muted fw-medium">
                                        Select Portal &amp; Sign In
                                    </span>
                                    <button
                                        type="button"
                                        onClick={handleChangeSchool}
                                        className="btn btn-sm btn-link text-decoration-none p-0 d-inline-flex align-items-center gap-1 text-secondary fw-semibold"
                                    >
                                        <ArrowLeft size={13} /> Change School
                                    </button>
                                </div>

                                {/* Role Switcher: Staff / Parent / Student */}
                                <div className="btn-group w-100 mb-3" role="group">
                                    {[
                                        { id: 'staff', label: 'Staff / Admin' },
                                        { id: 'parent', label: 'Parent' },
                                        { id: 'student', label: 'Student' },
                                    ].map((m) => (
                                        <button
                                            key={m.id}
                                            type="button"
                                            onClick={() => {
                                                setLoginMode(m.id);
                                                setError('');
                                            }}
                                            className={`btn btn-sm fw-semibold py-2 ${
                                                loginMode === m.id ? 'text-white' : 'btn-outline-secondary'
                                            }`}
                                            style={loginMode === m.id ? { backgroundColor: accentColor, borderColor: accentColor } : {}}
                                        >
                                            {m.label}
                                        </button>
                                    ))}
                                </div>

                                <div className="mb-3">
                                    <label className="form-label small fw-bold text-secondary">
                                        {loginMode === 'staff'
                                            ? 'EMPLOYEE CODE / LOGIN ID'
                                            : loginMode === 'parent'
                                                ? 'REGISTERED MOBILE NUMBER / EMAIL'
                                                : 'ADMISSION NO / MOBILE / EMAIL'}
                                    </label>
                                    <div
                                        className="d-flex align-items-center border rounded-3 bg-white overflow-hidden"
                                        style={{ height: '48px', borderColor: '#cbd5e1' }}
                                    >
                                        <span
                                            className="d-flex align-items-center justify-content-center bg-light border-end h-100 text-secondary flex-shrink-0"
                                            style={{ width: '46px' }}
                                        >
                                            <UserCheck size={17} />
                                        </span>
                                        <input
                                            type="text"
                                            className="form-control border-0 shadow-none h-100 px-3"
                                            style={{ borderRadius: 0, fontSize: '14px' }}
                                            placeholder={
                                                loginMode === 'staff'
                                                    ? 'e.g. EMP001 or registered email'
                                                    : loginMode === 'parent'
                                                        ? 'e.g. 9876543210'
                                                        : 'e.g. ADM-001 or mobile'
                                            }
                                            value={loginId}
                                            onChange={(e) => setLoginId(e.target.value)}
                                            autoFocus
                                            required
                                        />
                                    </div>
                                </div>

                                <div className="mb-4">
                                    <label className="form-label small fw-bold text-secondary">
                                        {loginMode === 'staff' ? 'PASSWORD' : 'PASSWORD / DOB (YYYY-MM-DD)'}
                                    </label>
                                    <div
                                        className="d-flex align-items-center border rounded-3 bg-white overflow-hidden"
                                        style={{ height: '48px', borderColor: '#cbd5e1' }}
                                    >
                                        <span
                                            className="d-flex align-items-center justify-content-center bg-light border-end h-100 text-secondary flex-shrink-0"
                                            style={{ width: '46px' }}
                                        >
                                            <Lock size={17} />
                                        </span>
                                        <input
                                            type={showPassword ? 'text' : 'password'}
                                            className="form-control border-0 shadow-none h-100 px-3"
                                            style={{ borderRadius: 0, fontSize: '14px' }}
                                            placeholder="Enter your password"
                                            value={password}
                                            onChange={(e) => setPassword(e.target.value)}
                                            required
                                        />
                                        <button
                                            type="button"
                                            className="d-flex align-items-center justify-content-center bg-light border-0 border-start h-100 text-secondary flex-shrink-0"
                                            style={{ width: '46px', cursor: 'pointer' }}
                                            onClick={() => setShowPassword((prev) => !prev)}
                                            aria-label="Toggle password visibility"
                                        >
                                            {showPassword ? <EyeOff size={17} /> : <Eye size={17} />}
                                        </button>
                                    </div>
                                    {loginMode !== 'staff' && (
                                        <div className="form-text small text-muted mt-1">
                                            {loginMode === 'parent'
                                                ? 'Tip: Use your portal password, registered mobile, or child DOB (YYYY-MM-DD).'
                                                : 'Tip: Use your portal password or your Date of Birth (YYYY-MM-DD).'}
                                        </div>
                                    )}
                                </div>

                                <button
                                    type="submit"
                                    disabled={loading || !loginId.trim() || !password}
                                    className="btn w-100 py-2 d-flex align-items-center justify-content-center gap-2 text-white fw-semibold border-0 shadow-sm"
                                    style={{
                                        background: `linear-gradient(135deg, #0284c7 0%, ${accentColor} 100%)`,
                                        borderRadius: '10px',
                                        height: '48px',
                                    }}
                                >
                                    <span>
                                        {loading
                                            ? 'Signing in...'
                                            : loginMode === 'staff'
                                                ? 'Login to School ERP'
                                                : loginMode === 'parent'
                                                    ? 'Login to Parent Portal'
                                                    : 'Login to Student Portal'}
                                    </span>
                                    <ArrowRight size={16} />
                                </button>
                            </form>
                        )}

                        <div className="text-center mt-4 pt-3 border-top">
                            <button
                                type="button"
                                onClick={() => {
                                    if (window.history.length > 1) {
                                        navigate(-1);
                                    } else {
                                        navigate(initialCode ? `/school/${initialCode}` : '/');
                                    }
                                }}
                                className="btn btn-link text-decoration-none small fw-semibold text-secondary p-0"
                            >
                                &larr; Back
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

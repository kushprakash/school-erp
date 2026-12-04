import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    Award,
    Bell,
    BookOpen,
    Bus,
    Cake,
    Calendar,
    CalendarCheck,
    CalendarOff,
    CheckCheck,
    Clock,
    CreditCard,
    FilePlus2,
    GraduationCap,
    LayoutDashboard,
    LogOut,
    Menu,
    MessageSquare,
    Sparkles,
    TrendingUp,
    Trophy,
    User,
    X,
} from 'lucide-react';
import { apiRequest } from '../services/api';
import {
    AcademicLineChart,
    AttendanceDonutChart,
    FeeAnalyticsRing,
    SubjectComparisonBarChart,
} from '../components/portal/PortalCharts';
import { BirthdayBanner, BirthdayWidget } from '../components/portal/BirthdayCelebration';
import { PrintableReceiptModal, PrintableReportCardModal } from '../components/portal/PrintableDocuments';
import { PortalLoadingSkeleton, PortalStyles } from '../components/portal/PortalSkeletons';
import {
    AchievementsSection,
    AttendanceSection,
    CommunicationSection,
    ExamsSection,
    FeesSection,
    HolidayCalendarSection,
    HomeworkStudySection,
    KpiStatCard,
    LeaveSection,
    ProfileSection,
    TimetableSection,
    TransportSection,
} from '../components/portal/PortalCommonSections';

export default function StudentParentPortalPage() {
    const navigate = useNavigate();
    const [loading, setLoading] = useState(true);
    const [me, setMe] = useState(null);
    const [dashboard, setDashboard] = useState(null);
    const [selectedStudentId, setSelectedStudentId] = useState('');
    const [selectedMonth, setSelectedMonth] = useState(() => new Date().toISOString().slice(0, 7));
    const [activeSection, setActiveSection] = useState('overview');
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [notifOpen, setNotifOpen] = useState(false);
    const [toast, setToast] = useState('');
    const [error, setError] = useState('');
    const [receiptModal, setReceiptModal] = useState(null);
    const [reportModal, setReportModal] = useState(null);

    const getPortalHeaders = () => {
        const token = localStorage.getItem('enexa_portal_token') || '';
        const code = localStorage.getItem('enexa_portal_school_code') || '';
        const headers = {};
        if (token) headers['Authorization'] = `Bearer ${token}`;
        if (code) headers['X-School-Code'] = code;
        return headers;
    };

    const showToast = (msg) => {
        setToast(msg);
        setTimeout(() => setToast(''), 3500);
    };

    const loadDashboard = async (studentId = selectedStudentId, month = selectedMonth) => {
        try {
            const params = new URLSearchParams();
            if (studentId) params.set('student_id', studentId);
            if (month) params.set('month', month);
            const qs = params.toString() ? `?${params.toString()}` : '';
            const res = await apiRequest(`/api/portal/dashboard${qs}`, {
                headers: getPortalHeaders(),
            });
            setDashboard(res);
            if (res?.active_student?.id) {
                setSelectedStudentId(String(res.active_student.id));
            }
            setError('');
        } catch (err) {
            setError(err.message || 'Unable to load portal data.');
        }
    };

    useEffect(() => {
        apiRequest('/api/portal/me', { headers: getPortalHeaders() })
            .then(async (res) => {
                setMe(res);
                if (res?.school?.school_name) {
                    document.title = `${res.school.school_name} — ${res.role === 'parent' ? 'Parent' : 'Student'} Portal`;
                }
                await loadDashboard('', selectedMonth);
            })
            .catch(() => {
                const code = localStorage.getItem('enexa_portal_school_code') || '';
                navigate(code ? `/school?school_code=${code}` : '/school');
            })
            .finally(() => setLoading(false));
    }, []);

    const handleChildChange = async (nextId) => {
        setSelectedStudentId(nextId);
        await loadDashboard(nextId, selectedMonth);
    };

    const handleMonthChange = async (nextMonth) => {
        if (!nextMonth) return;
        setSelectedMonth(nextMonth);
        await loadDashboard(selectedStudentId, nextMonth);
    };

    const handleLogout = async () => {
        try {
            await apiRequest('/api/portal/logout', { method: 'POST', headers: getPortalHeaders() });
        } catch {
            // Ignore
        }
        const code = me?.school?.school_code || localStorage.getItem('enexa_portal_school_code') || '';
        localStorage.removeItem('enexa_portal_token');
        navigate(code ? `/school?school_code=${code}` : '/school');
    };

    const handleSubmitHomework = async (hwId, description, file) => {
        const formData = new FormData();
        formData.append('student_id', selectedStudentId);
        formData.append('description', description);
        if (file) formData.append('attachment', file);

        const res = await apiRequest(`/api/portal/homework/${hwId}/submit`, {
            method: 'POST',
            headers: getPortalHeaders(),
            body: formData,
        });
        showToast(res.message || 'Homework submitted!');
        await loadDashboard(selectedStudentId, selectedMonth);
    };

    const handleSubmitComplaint = async (complaintType, description) => {
        const res = await apiRequest('/api/portal/complaints', {
            method: 'POST',
            headers: getPortalHeaders(),
            body: JSON.stringify({
                student_id: selectedStudentId,
                complaint_type: complaintType,
                description,
            }),
        });
        showToast(res.message || 'Message submitted!');
        await loadDashboard(selectedStudentId, selectedMonth);
    };

    const handleApplyLeave = async ({ leave_type, start_date, end_date, reason, attachment }) => {
        const formData = new FormData();
        formData.append('student_id', selectedStudentId);
        formData.append('leave_type', leave_type);
        formData.append('start_date', start_date);
        formData.append('end_date', end_date);
        formData.append('reason', reason);
        if (attachment) formData.append('attachment', attachment);

        const res = await apiRequest('/api/portal/leaves', {
            method: 'POST',
            headers: getPortalHeaders(),
            body: formData,
        });
        showToast(res.message || 'Leave application submitted!');
        await loadDashboard(selectedStudentId, selectedMonth);
    };

    const handleMarkRead = async (id = null, markAll = false) => {
        const alertKeys = (dashboard?.notifications || []).filter((n) => typeof n.id === 'string').map((n) => n.id);
        await apiRequest('/api/portal/notifications/read', {
            method: 'POST',
            headers: getPortalHeaders(),
            body: JSON.stringify({ id, all: markAll, alert_keys: alertKeys }),
        });
        await loadDashboard(selectedStudentId, selectedMonth);
    };

    const handleViewReceipt = async (collectionId) => {
        try {
            const res = await apiRequest(`/api/portal/receipt/${collectionId}`, { headers: getPortalHeaders() });
            setReceiptModal(res);
        } catch (err) {
            showToast(err.message || 'Unable to load receipt.');
        }
    };

    const handleDownloadReportCard = async (examId) => {
        try {
            const res = await apiRequest(`/api/portal/report-card/${examId}?student_id=${selectedStudentId}`, { headers: getPortalHeaders() });
            setReportModal(res);
        } catch (err) {
            showToast(err.message || 'Unable to load report card.');
        }
    };

    if (loading) {
        return (
            <>
                <PortalStyles />
                <PortalLoadingSkeleton />
            </>
        );
    }

    const isParent = (dashboard?.role || me?.role) === 'parent';
    const school = me?.school || {};
    const accent = school.theme_color || (isParent ? '#0284c7' : '#4f46e5');
    const currency = dashboard?.currency_symbol || '₹';
    const profile = dashboard?.active_student || {};
    const studentsList = dashboard?.students || me?.students || [];
    const ov = dashboard?.overview || {};
    const notifications = dashboard?.notifications || [];
    const unreadCount = ov.unread_notifications || 0;

    const navItems = isParent
        ? [
              { id: 'overview', label: 'Parent Overview', icon: LayoutDashboard },
              { id: 'analytics', label: 'Child Analytics', icon: TrendingUp },
              { id: 'profile', label: 'Child Profile', icon: User },
              { id: 'attendance', label: 'Attendance', icon: CalendarCheck },
              { id: 'leaves', label: 'Apply Leave', icon: FilePlus2, badge: ov.pending_leaves_count || 0 },
              { id: 'holidays', label: 'Holiday Calendar', icon: CalendarOff },
              { id: 'fees', label: 'Fees & Payments', icon: CreditCard },
              { id: 'exams', label: 'Exams & Report Cards', icon: Award },
              { id: 'homework', label: 'Homework & Study', icon: BookOpen },
              { id: 'timetable', label: 'Class Timetable', icon: Clock },
              { id: 'transport', label: 'Transport Tracking', icon: Bus },
              { id: 'communication', label: 'School Communication', icon: MessageSquare },
              { id: 'birthdays', label: 'Birthday Center', icon: Cake },
              { id: 'notifications', label: 'Notifications', icon: Bell, badge: unreadCount },
          ]
        : [
              { id: 'overview', label: 'Student Dashboard', icon: LayoutDashboard },
              { id: 'analytics', label: 'Performance & Rank', icon: TrendingUp },
              { id: 'achievements', label: 'Achievements', icon: Trophy },
              { id: 'homework', label: 'Smart Study Hub', icon: BookOpen },
              { id: 'timetable', label: 'Timetable', icon: Clock },
              { id: 'attendance', label: 'Attendance', icon: CalendarCheck },
              { id: 'leaves', label: 'Apply Leave', icon: FilePlus2, badge: ov.pending_leaves_count || 0 },
              { id: 'holidays', label: 'Holiday Calendar', icon: CalendarOff },
              { id: 'exams', label: 'Results & Report Cards', icon: Award },
              { id: 'fees', label: 'Fee Ledger', icon: CreditCard },
              { id: 'profile', label: 'My Profile', icon: User },
              { id: 'communication', label: 'Notices & Queries', icon: MessageSquare },
              { id: 'birthdays', label: 'Birthdays', icon: Cake },
              { id: 'notifications', label: 'Notifications', icon: Bell, badge: unreadCount },
          ];

    const selectNav = (id) => {
        setActiveSection(id);
        setSidebarOpen(false);
        setNotifOpen(false);
    };

    const studentInitials = (profile.name || 'ST').split(' ').filter(Boolean).slice(0, 2).map((w) => w[0]?.toUpperCase()).join('');

    return (
        <div className="portal-shell d-flex">
            <PortalStyles accent={accent} />

            {/* Mobile Sidebar Overlay */}
            {sidebarOpen && (
                <div
                    className="d-lg-none position-fixed inset-0 bg-dark bg-opacity-50"
                    style={{ zIndex: 1045 }}
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Sidebar */}
            <aside className={`portal-sidebar portal-sidebar-desktop d-flex flex-column justify-content-between p-3 flex-shrink-0 ${sidebarOpen ? 'open' : ''}`} style={{ minHeight: '100vh' }}>
                <div>
                    <div className="d-flex align-items-center justify-content-between px-2 py-2 mb-3 border-bottom pb-3">
                        <div className="d-flex align-items-center gap-2 overflow-hidden">
                            {school.logo ? (
                                <img src={school.logo} alt={school.school_name} style={{ width: 38, height: 38, objectFit: 'contain' }} className="rounded-3 bg-light p-1 flex-shrink-0" />
                            ) : (
                                <div className="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0" style={{ width: 38, height: 38, backgroundColor: accent }}>
                                    <GraduationCap size={20} />
                                </div>
                            )}
                            <div className="overflow-hidden">
                                <div className="fw-bold text-dark text-truncate" style={{ fontSize: 13.5 }}>{school.school_name || 'School ERP'}</div>
                                <div className="text-muted fw-semibold" style={{ fontSize: 11 }}>
                                    {isParent ? 'Parent Portal' : 'Student Portal'}
                                </div>
                            </div>
                        </div>
                        <button type="button" className="btn btn-sm btn-light d-lg-none" onClick={() => setSidebarOpen(false)}>
                            <X size={16} />
                        </button>
                    </div>

                    <div className="d-flex flex-column gap-1">
                        {navItems.map((item) => {
                            const Icon = item.icon;
                            const active = activeSection === item.id;
                            return (
                                <button
                                    key={item.id}
                                    type="button"
                                    onClick={() => selectNav(item.id)}
                                    className={`portal-nav-btn ${active ? 'active' : ''}`}
                                >
                                    <Icon size={17} className="flex-shrink-0" />
                                    <span className="flex-grow-1 text-truncate">{item.label}</span>
                                    {item.badge > 0 && (
                                        <span className={`badge rounded-pill ${active ? 'bg-white text-dark' : 'bg-danger text-white'}`} style={{ fontSize: 10 }}>
                                            {item.badge}
                                        </span>
                                    )}
                                </button>
                            );
                        })}
                    </div>
                </div>

                <div className="pt-3 border-top mt-3">
                    <div className="p-2 rounded-3 bg-light mb-2 d-flex align-items-center gap-2">
                        <div className="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style={{ width: 34, height: 34, backgroundColor: accent, fontSize: 12 }}>
                            {studentInitials}
                        </div>
                        <div className="overflow-hidden">
                            <div className="fw-bold text-dark text-truncate" style={{ fontSize: 12.5 }}>{me?.user?.name}</div>
                            <div className="text-muted text-truncate" style={{ fontSize: 11 }}>{school.school_code}</div>
                        </div>
                    </div>
                    <button type="button" onClick={handleLogout} className="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-1 fw-semibold">
                        <LogOut size={14} /> Sign Out
                    </button>
                </div>
            </aside>

            {/* Main Content Column */}
            <div className="flex-grow-1 d-flex flex-column min-w-0">
                {/* Top Header */}
                <header className="bg-white border-bottom sticky-top px-3 px-md-4 py-2" style={{ zIndex: 1020 }}>
                    <div className="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div className="d-flex align-items-center gap-2">
                            <button type="button" className="btn btn-sm btn-light border d-lg-none" onClick={() => setSidebarOpen(true)}>
                                <Menu size={18} />
                            </button>
                            <div>
                                <div className="portal-heading fw-bold text-dark" style={{ fontSize: 16 }}>
                                    {navItems.find((n) => n.id === activeSection)?.label || 'Dashboard'}
                                </div>
                                <div className="text-muted" style={{ fontSize: 11.5 }}>
                                    {profile.name} • {profile.class_name}{profile.section_name ? ` (${profile.section_name})` : ''} • {profile.session_name}
                                </div>
                            </div>
                        </div>

                        <div className="d-flex align-items-center gap-2">
                            {isParent && studentsList.length > 0 && (
                                <select
                                    className="form-select form-select-sm fw-semibold"
                                    style={{ minWidth: 190 }}
                                    value={selectedStudentId}
                                    onChange={(e) => handleChildChange(e.target.value)}
                                >
                                    {studentsList.map((s) => (
                                        <option key={s.id} value={s.id}>
                                            {s.name} ({s.class_name}{s.section_name ? `-${s.section_name}` : ''})
                                        </option>
                                    ))}
                                </select>
                            )}

                            {/* Notification Dropdown Trigger */}
                            <div className="position-relative">
                                <button
                                    type="button"
                                    onClick={() => setNotifOpen((p) => !p)}
                                    className="btn btn-sm btn-light border position-relative rounded-circle d-flex align-items-center justify-content-center"
                                    style={{ width: 36, height: 36 }}
                                    aria-label="Notifications"
                                >
                                    <Bell size={16} />
                                    {unreadCount > 0 && (
                                        <span className="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style={{ fontSize: 9.5 }}>
                                            {unreadCount}
                                        </span>
                                    )}
                                </button>

                                {notifOpen && (
                                    <div className="position-absolute end-0 mt-2 bg-white border rounded-4 shadow-lg p-3" style={{ width: 330, zIndex: 1055 }}>
                                        <div className="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2">
                                            <span className="fw-bold small text-dark">Smart Notifications ({unreadCount} unread)</span>
                                            <button type="button" onClick={() => handleMarkRead(null, true)} className="btn btn-link btn-sm p-0 text-decoration-none" style={{ fontSize: 11 }}>
                                                Mark all read
                                            </button>
                                        </div>
                                        <div className="d-flex flex-column gap-2" style={{ maxHeight: 280, overflowY: 'auto' }}>
                                            {notifications.length === 0 ? (
                                                <div className="text-muted small py-3 text-center">All caught up!</div>
                                            ) : (
                                                notifications.slice(0, 6).map((n) => (
                                                    <div
                                                        key={n.id}
                                                        onClick={() => { handleMarkRead(n.id, false); }}
                                                        className={`p-2 rounded-3 small border ${n.is_read ? 'bg-white' : 'bg-primary-subtle bg-opacity-25 border-primary-subtle'}`}
                                                        style={{ cursor: 'pointer' }}
                                                    >
                                                        <div className="fw-semibold text-dark">{n.title}</div>
                                                        <div className="text-secondary" style={{ fontSize: 11.5 }}>{n.message}</div>
                                                    </div>
                                                ))
                                            )}
                                        </div>
                                        <button type="button" onClick={() => selectNav('notifications')} className="btn btn-sm btn-light border w-100 mt-2 fw-semibold">
                                            View All Notifications
                                        </button>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </header>

                {/* Page Body */}
                <main className="p-3 p-md-4 flex-grow-1" style={{ maxWidth: 1380, width: '100%', margin: '0 auto' }}>
                    {toast && (
                        <div className="alert alert-success border-0 shadow-sm py-2 px-3 small rounded-3 mb-3 d-flex justify-content-between align-items-center">
                            <span>{toast}</span>
                            <button type="button" className="btn-close btn-sm" onClick={() => setToast('')} />
                        </div>
                    )}
                    {error && <div className="alert alert-danger border-0 py-2 px-3 small rounded-3 mb-3">{error}</div>}

                    {/* Birthday Celebration Banner when today is active student's birthday */}
                    <BirthdayBanner birthdays={dashboard?.birthdays} student={profile} />

                    {/* ══════════════ OVERVIEW (DISTINCT FOR PARENT vs STUDENT) ══════════════ */}
                    {activeSection === 'overview' && (
                        <div className="d-flex flex-column gap-4">
                            {isParent ? (
                                /* PARENT HERO + 8 KPIs */
                                <>
                                    <div className="rounded-4 p-4 text-white shadow-sm" style={{ background: `linear-gradient(135deg, #0f172a 0%, ${accent} 100%)` }}>
                                        <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                            <div>
                                                <div className="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 mb-2">Parent Intelligence Dashboard</div>
                                                <h4 className="portal-heading fw-bold mb-1">Welcome back, {me?.user?.name}</h4>
                                                <div className="small opacity-90">
                                                    Monitoring <strong>{profile.name}</strong> ({profile.class_name}{profile.section_name ? ` - ${profile.section_name}` : ''}) • Class Teacher: <strong>{profile.class_teacher?.name || 'Not Assigned'}</strong>
                                                </div>
                                            </div>
                                            <div className="d-flex flex-wrap gap-2">
                                                <button type="button" onClick={() => selectNav('leaves')} className="btn btn-sm btn-light fw-semibold">Apply Leave</button>
                                                <button type="button" onClick={() => selectNav('holidays')} className="btn btn-sm btn-outline-light fw-semibold">Holidays</button>
                                                <button type="button" onClick={() => selectNav('fees')} className="btn btn-sm btn-outline-light fw-semibold">Fee Ledger</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div className="row g-3">
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Total Children" value={ov.total_children || 1} sub="Linked active students" icon={GraduationCap} iconBg="#e0f2fe" iconColor="#0284c7" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Current Attendance" value={`${ov.attendance_pct ?? 0}%`} sub={`Today: ${(ov.today_attendance || 'not_marked').replace('_', ' ')}`} icon={CalendarCheck} iconBg="#dcfce7" iconColor="#16a34a" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Monthly Attendance" value={`${ov.monthly_attendance_pct ?? 0}%`} sub={dashboard?.attendance?.selected_month_label} icon={Calendar} iconBg="#f0fdf4" iconColor="#15803d" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Pending Fees" value={`${currency}${Number(ov.pending_fees || 0).toLocaleString('en-IN')}`} sub={`Paid: ${currency}${Number(ov.paid_fees || 0).toLocaleString('en-IN')}`} icon={CreditCard} iconBg="#fee2e2" iconColor="#dc2626" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Upcoming Exams" value={ov.upcoming_exams_count ?? 0} sub="Scheduled exams" icon={Award} iconBg="#ede9fe" iconColor="#7c3aed" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Upcoming Events" value={ov.upcoming_events_count ?? 0} sub="Campus announcements" icon={Sparkles} iconBg="#fef3c7" iconColor="#d97706" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Homework Pending" value={ov.homework_pending_count ?? 0} sub={`${ov.homework_total_count ?? 0} total assigned`} icon={BookOpen} iconBg="#ffedd5" iconColor="#ea580c" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Academic Score" value={ov.overall_percentage !== null && ov.overall_percentage !== undefined ? `${ov.overall_percentage}%` : 'N/A'} sub={ov.class_rank ? `Class Rank #${ov.class_rank}` : 'Evaluated average'} icon={TrendingUp} iconBg="#e0e7ff" iconColor="#4f46e5" /></div>
                                    </div>
                                </>
                            ) : (
                                /* STUDENT MOTIVATIONAL HERO + STUDENT KPIs */
                                <>
                                    <div className="rounded-4 p-4 text-white shadow-sm" style={{ background: `linear-gradient(135deg, #1e1b4b 0%, ${accent} 100%)` }}>
                                        <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                            <div className="d-flex align-items-center gap-3">
                                                <div className="rounded-4 overflow-hidden bg-white bg-opacity-20 d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style={{ width: 68, height: 68, fontSize: 22 }}>
                                                    {profile.photo ? <img src={profile.photo} alt={profile.name} style={{ width: '100%', height: '100%', objectFit: 'cover' }} /> : studentInitials}
                                                </div>
                                                <div>
                                                    <div className="d-flex flex-wrap gap-2 mb-1">
                                                        <span className="badge bg-white text-dark rounded-pill px-2">Student Portal</span>
                                                        {ov.class_rank && <span className="badge bg-warning text-dark rounded-pill px-2">Class Rank #{ov.class_rank}</span>}
                                                        {ov.school_rank && <span className="badge bg-info text-dark rounded-pill px-2">School Rank #{ov.school_rank}</span>}
                                                    </div>
                                                    <h4 className="portal-heading fw-bold mb-1">Hello, {profile.name}!</h4>
                                                    <div className="small opacity-90">
                                                        {profile.class_name}{profile.section_name ? ` (${profile.section_name})` : ''} • Adm: {profile.admission_no} • Roll: {profile.roll_no || '-'}
                                                    </div>
                                                </div>
                                            </div>
                                            <div className="d-flex flex-wrap gap-2">
                                                <button type="button" onClick={() => selectNav('homework')} className="btn btn-sm btn-light fw-semibold">Open Study Hub</button>
                                                <button type="button" onClick={() => selectNav('leaves')} className="btn btn-sm btn-outline-light fw-semibold">Apply Leave</button>
                                                <button type="button" onClick={() => selectNav('holidays')} className="btn btn-sm btn-outline-light fw-semibold">Holiday Calendar</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div className="row g-3">
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Overall Performance" value={ov.overall_percentage !== null && ov.overall_percentage !== undefined ? `${ov.overall_percentage}%` : 'N/A'} sub={ov.class_rank ? `Class Rank #${ov.class_rank}` : 'Across exams'} icon={TrendingUp} iconBg="#e0e7ff" iconColor="#4f46e5" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Today's Attendance" value={(ov.today_attendance || 'not_marked').replace('_', ' ').toUpperCase()} sub={`Overall: ${ov.attendance_pct ?? 0}%`} icon={CalendarCheck} iconBg="#dcfce7" iconColor="#16a34a" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Pending Homework" value={ov.homework_pending_count ?? 0} sub={`${dashboard?.homework?.summary?.completion_pct || 0}% completed`} icon={BookOpen} iconBg="#ffedd5" iconColor="#ea580c" /></div>
                                        <div className="col-6 col-md-4 col-xl-3"><KpiStatCard label="Upcoming Exams" value={ov.upcoming_exams_count ?? 0} sub={`${(dashboard?.achievements || []).length} badges earned`} icon={Trophy} iconBg="#fef3c7" iconColor="#d97706" /></div>
                                    </div>
                                </>
                            )}

                            {/* Analytics Row */}
                            <div className="row g-4">
                                <div className="col-lg-7">
                                    <div className="portal-card p-4 h-100">
                                        <div className="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h6 className="fw-bold text-dark mb-0">Academic Progress Overview</h6>
                                                <div className="text-muted small">Real exam-by-exam performance trajectory</div>
                                            </div>
                                            <button type="button" onClick={() => selectNav('analytics')} className="btn btn-sm btn-light border">Full Analytics</button>
                                        </div>
                                        <AcademicLineChart data={dashboard?.exams?.exam_results || []} accent={accent} />
                                    </div>
                                </div>
                                <div className="col-lg-5">
                                    <div className="portal-card p-4 h-100">
                                        <div className="d-flex justify-content-between align-items-center mb-3">
                                            <h6 className="fw-bold text-dark mb-0">Attendance Summary</h6>
                                            <button type="button" onClick={() => selectNav('attendance')} className="btn btn-sm btn-light border">Calendar</button>
                                        </div>
                                        <AttendanceDonutChart summary={dashboard?.attendance?.overall_summary} />
                                    </div>
                                </div>
                            </div>

                            {/* Bottom Quick Panels */}
                            <div className="row g-4">
                                <div className="col-lg-6">
                                    <div className="portal-card p-4 h-100">
                                        <div className="d-flex justify-content-between align-items-center mb-3">
                                            <h6 className="fw-bold text-dark mb-0">{isParent ? 'Fee Payment Snapshot' : `Today's Timetable (${dashboard?.timetable?.today_day || ''})`}</h6>
                                            <button type="button" onClick={() => selectNav(isParent ? 'fees' : 'timetable')} className="btn btn-sm btn-light border">View All</button>
                                        </div>
                                        {isParent ? (
                                            <FeeAnalyticsRing summary={dashboard?.fees?.summary} currency={currency} accent={accent} />
                                        ) : (dashboard?.timetable?.today || []).length === 0 ? (
                                            <div className="small text-muted py-3">No periods scheduled for today in timetable.</div>
                                        ) : (
                                            <div className="d-flex flex-column gap-2">
                                                {dashboard.timetable.today.slice(0, 5).map((slot) => (
                                                    <div key={slot.id} className="d-flex justify-content-between align-items-center p-2 rounded-3 border bg-light-subtle small">
                                                        <div>
                                                            <div className="fw-bold text-dark">{slot.subject}</div>
                                                            <div className="text-muted" style={{ fontSize: 11 }}>{slot.teacher} • Room {slot.room_no}</div>
                                                        </div>
                                                        <span className="badge bg-primary-subtle text-primary">{slot.start_time} - {slot.end_time}</span>
                                                    </div>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                </div>

                                <div className="col-lg-6">
                                    <div className="portal-card p-4 h-100">
                                        <div className="d-flex justify-content-between align-items-center mb-3">
                                            <h6 className="fw-bold text-dark mb-0">Recent Notices &amp; Birthdays</h6>
                                            <button type="button" onClick={() => selectNav('birthdays')} className="btn btn-sm btn-light border">Birthdays</button>
                                        </div>
                                        <div className="d-flex flex-column gap-2">
                                            {(dashboard?.birthdays?.today_birthdays || []).slice(0, 2).map((b) => (
                                                <div key={`b-${b.id}`} className="p-2 rounded-3 border bg-warning-subtle bg-opacity-25 small d-flex justify-content-between align-items-center">
                                                    <span><strong>🎂 Birthday Today:</strong> {b.name} ({b.class_name})</span>
                                                    <span className="badge bg-danger">Turning {b.age_turning}</span>
                                                </div>
                                            ))}
                                            {(dashboard?.communication?.notices || []).slice(0, 4).map((n) => (
                                                <div key={`n-${n.id}`} className="p-2 rounded-3 border bg-light-subtle small">
                                                    <div className="d-flex justify-content-between">
                                                        <span className="fw-semibold text-dark">{n.title}</span>
                                                        <span className="text-muted" style={{ fontSize: 11 }}>{n.created_at}</span>
                                                    </div>
                                                    <div className="text-secondary text-truncate">{n.description}</div>
                                                </div>
                                            ))}
                                            {(dashboard?.communication?.notices || []).length === 0 && (dashboard?.birthdays?.today_birthdays || []).length === 0 && (
                                                <div className="small text-muted py-3">No recent notices or birthdays today.</div>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ══════════════ PERFORMANCE ANALYTICS ══════════════ */}
                    {activeSection === 'analytics' && (
                        <div className="d-flex flex-column gap-4">
                            <div className="row g-3">
                                <div className="col-6 col-md-3"><KpiStatCard label="Overall Average" value={ov.overall_percentage !== null && ov.overall_percentage !== undefined ? `${ov.overall_percentage}%` : 'N/A'} sub="Across all exams" icon={TrendingUp} iconBg="#e0e7ff" iconColor="#4f46e5" /></div>
                                <div className="col-6 col-md-3"><KpiStatCard label="Latest Grade" value={dashboard?.exams?.summary?.latest_grade || '-'} sub="Most recent exam" icon={Award} iconBg="#dcfce7" iconColor="#16a34a" /></div>
                                <div className="col-6 col-md-3"><KpiStatCard label="Class Rank" value={ov.class_rank ? `#${ov.class_rank}` : '-'} sub="Within class" icon={Trophy} iconBg="#fef3c7" iconColor="#d97706" /></div>
                                <div className="col-6 col-md-3"><KpiStatCard label="School Rank" value={ov.school_rank ? `#${ov.school_rank}` : '-'} sub="Across school" icon={GraduationCap} iconBg="#e0f2fe" iconColor="#0284c7" /></div>
                            </div>

                            <div className="row g-4">
                                <div className="col-lg-6">
                                    <div className="portal-card p-4 h-100">
                                        <h6 className="fw-bold text-dark mb-2">Exam Progress &amp; Comparison</h6>
                                        <AcademicLineChart data={dashboard?.exams?.exam_results || []} accent={accent} />
                                    </div>
                                </div>
                                <div className="col-lg-6">
                                    <div className="portal-card p-4 h-100">
                                        <h6 className="fw-bold text-dark mb-2">Subject-wise Strengths &amp; Improvement Areas</h6>
                                        <SubjectComparisonBarChart data={dashboard?.exams?.subject_performance || []} accent={accent} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {activeSection === 'profile' && (
                        <ProfileSection
                            profile={profile}
                            isParent={isParent}
                            childrenList={studentsList}
                            selectedStudentId={selectedStudentId}
                            onSelectChild={handleChildChange}
                        />
                    )}

                    {activeSection === 'attendance' && (
                        <AttendanceSection
                            attendance={dashboard?.attendance}
                            selectedMonth={selectedMonth}
                            onMonthChange={handleMonthChange}
                            accent={accent}
                        />
                    )}

                    {activeSection === 'leaves' && (
                        <LeaveSection
                            leaves={dashboard?.leaves}
                            student={profile}
                            isParent={isParent}
                            accent={accent}
                            onApplyLeave={handleApplyLeave}
                        />
                    )}

                    {activeSection === 'holidays' && (
                        <HolidayCalendarSection
                            holidays={dashboard?.holidays}
                            selectedMonth={selectedMonth}
                            onMonthChange={handleMonthChange}
                            accent={accent}
                        />
                    )}

                    {activeSection === 'fees' && (
                        <FeesSection
                            fees={dashboard?.fees}
                            currency={currency}
                            accent={accent}
                            onViewReceipt={handleViewReceipt}
                        />
                    )}

                    {activeSection === 'exams' && (
                        <ExamsSection
                            exams={dashboard?.exams}
                            accent={accent}
                            onDownloadReportCard={handleDownloadReportCard}
                        />
                    )}

                    {activeSection === 'homework' && (
                        <HomeworkStudySection
                            homework={dashboard?.homework}
                            accent={accent}
                            onSubmitHomework={handleSubmitHomework}
                        />
                    )}

                    {activeSection === 'timetable' && (
                        <TimetableSection timetable={dashboard?.timetable} accent={accent} />
                    )}

                    {activeSection === 'transport' && (
                        <TransportSection transport={dashboard?.transport} />
                    )}

                    {activeSection === 'communication' && (
                        <CommunicationSection
                            communication={dashboard?.communication}
                            onSubmitComplaint={handleSubmitComplaint}
                            accent={accent}
                        />
                    )}

                    {activeSection === 'achievements' && (
                        <AchievementsSection
                            achievements={dashboard?.achievements || []}
                            attendance={dashboard?.attendance}
                            exams={dashboard?.exams}
                            homework={dashboard?.homework}
                        />
                    )}

                    {activeSection === 'birthdays' && (
                        <BirthdayWidget birthdays={dashboard?.birthdays} isParent={isParent} />
                    )}

                    {activeSection === 'notifications' && (
                        <div className="portal-card p-4">
                            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h6 className="fw-bold text-dark mb-0">Notification Center</h6>
                                    <div className="text-muted small">Homework alerts, exam reminders, fee dues, attendance alerts, notices &amp; birthday wishes</div>
                                </div>
                                {notifications.length > 0 && (
                                    <button type="button" onClick={() => handleMarkRead(null, true)} className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                                        <CheckCheck size={14} /> Mark All Read
                                    </button>
                                )}
                            </div>
                            {notifications.length === 0 ? (
                                <div className="text-center py-5 text-muted small">No notifications right now.</div>
                            ) : (
                                <div className="d-flex flex-column gap-2">
                                    {notifications.map((n) => (
                                        <div
                                            key={n.id}
                                            className={`p-3 rounded-3 border d-flex justify-content-between align-items-start gap-3 ${n.is_read ? 'bg-white' : 'bg-primary-subtle bg-opacity-25 border-primary-subtle'}`}
                                        >
                                            <div>
                                                <div className="d-flex align-items-center gap-2 mb-1">
                                                    <span className="badge bg-light text-dark border text-uppercase" style={{ fontSize: 10 }}>{n.category}</span>
                                                    <span className="fw-bold text-dark small">{n.title}</span>
                                                    {!n.is_read && <span className="badge bg-danger" style={{ fontSize: 9.5 }}>NEW</span>}
                                                </div>
                                                <div className="small text-secondary">{n.message}</div>
                                            </div>
                                            <div className="text-end flex-shrink-0">
                                                <div className="text-muted mb-1" style={{ fontSize: 11 }}>{n.time}</div>
                                                {!n.is_read && (
                                                    <button type="button" onClick={() => handleMarkRead(n.id, false)} className="btn btn-sm btn-light border py-0 px-2" style={{ fontSize: 11 }}>
                                                        Mark read
                                                    </button>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    )}
                </main>
            </div>

            {/* Printable Modals */}
            <PrintableReceiptModal data={receiptModal} currency={currency} onClose={() => setReceiptModal(null)} />
            <PrintableReportCardModal data={reportModal} onClose={() => setReportModal(null)} />
        </div>
    );
}

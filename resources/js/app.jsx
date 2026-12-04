import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate, useParams } from 'react-router-dom';
import LandingPage from './pages/LandingPage';
import AboutPage from './pages/public/AboutPage';
import ServicesPage from './pages/public/ServicesPage';
import PricingPage from './pages/public/PricingPage';
import AppsPage from './pages/public/AppsPage';
import GalleryPage from './pages/public/GalleryPage';
import BlogPage from './pages/public/BlogPage';
import BlogDetailPage from './pages/public/BlogDetailPage';
import ContactPage from './pages/public/ContactPage';
import MasterLogin from './pages/MasterLogin';
import MasterDashboard from './pages/MasterDashboard';
import PartnerDashboard from './pages/PartnerDashboard';
import SchoolLogin from './pages/SchoolLogin';
import SchoolDashboard from './pages/SchoolDashboard';
import SchoolPublicWebsite from './pages/public/SchoolPublicWebsite';
import TestOnboardPage from './pages/public/TestOnboardPage';
import StudentParentPortalPage from './pages/StudentParentPortalPage';

const KNOWN_ERP_SECTIONS = new Set([
    'dashboard', 'admin-access', 'front-office', 'academics', 'students',
    'fees', 'transport', 'hostel', 'attendance', 'homework', 'library',
    'certificates', 'id-cards', 'video', 'live', 'question', 'online-test',
    'hr', 'expense', 'inventory', 'exams', 'messages', 'notices-direct',
    'settings', 'profile',
]);

function SchoolSectionOrWebsite() {
    const { section, sub } = useParams();
    if (section && !KNOWN_ERP_SECTIONS.has(section) && !section.startsWith('my-')) {
        return <SchoolPublicWebsite schoolCode={section} initialPage={sub || 'home'} />;
    }
    return <SchoolDashboard />;
}

function App() {
    const customSchoolCode = window.__CUSTOM_SCHOOL_CODE__ || import.meta.env.VITE_SCHOOL_CODE || '';

    return (
        <BrowserRouter>
            <Routes>
                {customSchoolCode ? (
                    <>
                        <Route path="/" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="home" />} />
                        <Route path="/about" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="about" />} />
                        <Route path="/curriculum" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="curriculum" />} />
                        <Route path="/homework" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="homework" />} />
                        <Route path="/news" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="news" />} />
                        <Route path="/contact" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="contact" />} />
                        <Route path="/admissions" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="admissions" />} />
                        <Route path="/academics" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="academics" />} />
                        <Route path="/campus-life" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="campus-life" />} />
                        <Route path="/gallery" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="gallery" />} />
                        <Route path="/articles" element={<SchoolPublicWebsite schoolCode={customSchoolCode} initialPage="articles" />} />
                    </>
                ) : (
                    <>
                        <Route path="/" element={<LandingPage />} />
                        <Route path="/about" element={<AboutPage />} />
                        <Route path="/services" element={<ServicesPage />} />
                        <Route path="/pricing" element={<PricingPage />} />
                        <Route path="/apps" element={<AppsPage />} />
                        <Route path="/gallery" element={<GalleryPage />} />
                        <Route path="/blog" element={<BlogPage />} />
                        <Route path="/blog/:slug" element={<BlogDetailPage />} />
                        <Route path="/contact" element={<ContactPage />} />
                        <Route path="/test-onboard" element={<TestOnboardPage />} />
                    </>
                )}

                <Route path="/master" element={<MasterLogin />} />
                <Route path="/master/dashboard" element={<MasterDashboard />} />
                <Route path="/partner/dashboard" element={<PartnerDashboard />} />
                <Route path="/school" element={<SchoolLogin />} />
                <Route path="/portal" element={<StudentParentPortalPage />} />
                <Route path="/school/dashboard" element={<SchoolDashboard />} />
                <Route path="/school/:section" element={<SchoolSectionOrWebsite />} />
                <Route path="/school/:section/:sub" element={<SchoolSectionOrWebsite />} />
                <Route path="/school/:section/:sub/:param" element={<SchoolDashboard />} />

                <Route path="*" element={<Navigate to="/" replace />} />
            </Routes>
        </BrowserRouter>
    );
}

const el = document.getElementById('react-root');
if (el) {
    createRoot(el).render(<App />);
}

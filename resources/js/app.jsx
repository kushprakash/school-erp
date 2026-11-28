import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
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

function App() {
    return (
        <BrowserRouter>
            <Routes>
                <Route path="/" element={<LandingPage />} />
                <Route path="/about" element={<AboutPage />} />
                <Route path="/services" element={<ServicesPage />} />
                <Route path="/pricing" element={<PricingPage />} />
                <Route path="/apps" element={<AppsPage />} />
                <Route path="/gallery" element={<GalleryPage />} />
                <Route path="/blog" element={<BlogPage />} />
                <Route path="/blog/:slug" element={<BlogDetailPage />} />
                <Route path="/contact" element={<ContactPage />} />

                <Route path="/master" element={<MasterLogin />} />
                <Route path="/master/dashboard" element={<MasterDashboard />} />
                <Route path="/partner/dashboard" element={<PartnerDashboard />} />
                <Route path="/school" element={<SchoolLogin />} />
                <Route path="/school/dashboard" element={<SchoolDashboard />} />
                <Route path="/school/:section" element={<SchoolDashboard />} />
                <Route path="/school/:section/:sub" element={<SchoolDashboard />} />

                <Route path="*" element={<Navigate to="/" replace />} />
            </Routes>
        </BrowserRouter>
    );
}

const el = document.getElementById('react-root');
if (el) {
    createRoot(el).render(<App />);
}

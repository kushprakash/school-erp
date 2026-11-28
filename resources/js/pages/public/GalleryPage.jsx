import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { Image as ImageIcon, X, Building2 } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER, ORANGE_BTN } from '../../components/PublicLayout';
import { apiRequest } from '../../services/api';

export default function GalleryPage() {
    const initialPromos = typeof window !== 'undefined' && window.__INITIAL_SITE__?.promotions ? window.__INITIAL_SITE__.promotions : [];
    const [promotions, setPromotions] = useState(initialPromos);
    const [loading, setLoading] = useState(initialPromos.length === 0);
    const [lightbox, setLightbox] = useState(null);

    useEffect(() => {
        apiRequest('/api/public/promotions')
            .then((res) => setPromotions(res.promotions || []))
            .catch(() => {})
            .finally(() => setLoading(false));
    }, []);

    return (
        <PublicLayout>
            <section className="py-5" style={{ background: 'linear-gradient(135deg, #fff9f2 0%, #fff7ee 100%)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 text-center" style={WIDE_CONTAINER}>
                    <span className="erp-pill-id">PROMOTION GALLERY</span>
                    <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                        Onboarded Schools &amp; Campus Showcase
                    </h1>
                    <p className="text-secondary mb-0">Explore schools running live on SchoolWala Cloud ERP across India</p>
                </div>
            </section>

            <section className="py-5 bg-white">
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                    {loading ? (
                        <div className="text-center py-5 text-muted">Loading promotion gallery...</div>
                    ) : promotions.length === 0 ? (
                        <div className="text-center py-5 text-muted">No schools in gallery yet.</div>
                    ) : (
                        <div className="row g-4">
                            {promotions.map((item) => (
                                <div className="col-md-6 col-lg-4" key={item.id}>
                                    <div
                                        role="button"
                                        tabIndex={0}
                                        onClick={() => setLightbox(item)}
                                        onKeyDown={(e) => e.key === 'Enter' && setLightbox(item)}
                                        className="erp-kpi-card p-0 overflow-hidden h-100"
                                    >
                                        <div className="position-relative">
                                            <img
                                                src={item.image_url || '/images/hero-school-erp-3d.jpg'}
                                                alt={item.school_name}
                                                className="w-100"
                                                style={{ height: '220px', objectFit: 'cover' }}
                                            />
                                            {item.school_code && (
                                                <span className="badge bg-dark position-absolute" style={{ top: '12px', right: '12px', opacity: 0.85 }}>
                                                    {item.school_code}
                                                </span>
                                            )}
                                        </div>
                                        <div className="p-4">
                                            <div className="d-flex align-items-center gap-2 mb-1">
                                                <Building2 size={15} className="text-info" />
                                                <h5 className="fw-bold text-dark mb-0" style={{ fontSize: '16.5px' }}>{item.school_name}</h5>
                                            </div>
                                            {item.tagline && <div className="text-info small fw-semibold mb-2">{item.tagline}</div>}
                                            <p className="text-secondary small mb-0">{item.caption}</p>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}

                    <div className="text-center mt-5">
                        <Link to="/master" className="btn text-decoration-none" style={ORANGE_BTN}>
                            <ImageIcon size={15} /> Onboard Your School Today
                        </Link>
                    </div>
                </div>
            </section>

            {lightbox && (
                <div className="modal d-block" style={{ background: 'rgba(15, 23, 42, 0.78)', zIndex: 2000 }} onClick={() => setLightbox(null)}>
                    <div className="modal-dialog modal-lg modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                        <div className="modal-content border-0 overflow-hidden shadow-lg">
                            <div className="modal-header p-3 px-4 text-white" style={{ background: '#0f2133' }}>
                                <div>
                                    <h6 className="modal-title fw-bold mb-0">{lightbox.school_name}</h6>
                                    <small className="text-info">{lightbox.tagline}</small>
                                </div>
                                <button type="button" className="btn btn-sm btn-outline-light border-0" onClick={() => setLightbox(null)}>
                                    <X size={18} />
                                </button>
                            </div>
                            <img src={lightbox.image_url} alt={lightbox.school_name} className="w-100" style={{ maxHeight: '460px', objectFit: 'cover' }} />
                            <div className="p-3 px-4 bg-white text-secondary small">{lightbox.caption}</div>
                        </div>
                    </div>
                </div>
            )}
        </PublicLayout>
    );
}


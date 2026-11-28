import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Clock } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER } from '../../components/PublicLayout';
import { apiRequest } from '../../services/api';

export default function BlogPage() {
    const initialBlogs = typeof window !== 'undefined' && window.__INITIAL_SITE__?.blogs ? window.__INITIAL_SITE__.blogs : [];
    const [blogs, setBlogs] = useState(initialBlogs);
    const [loading, setLoading] = useState(initialBlogs.length === 0);

    useEffect(() => {
        apiRequest('/api/public/blogs')
            .then((res) => setBlogs(res.blogs || []))
            .catch(() => {})
            .finally(() => setLoading(false));
    }, []);

    return (
        <PublicLayout>
            <section className="py-5" style={{ background: 'linear-gradient(135deg, #fff9f2 0%, #fff7ee 100%)' }}>
                <div className="container-fluid px-3 px-md-4 px-xl-5 py-3 text-center" style={WIDE_CONTAINER}>
                    <span className="erp-pill-id">KNOWLEDGE &amp; INSIGHTS</span>
                    <h1 className="fw-bold mt-2 mb-2" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(28px, 3.6vw, 42px)', color: '#1e293b' }}>
                        Latest School ERP &amp; EdTech Insights
                    </h1>
                    <p className="text-secondary mb-0">Dynamic articles managed directly from the Super Admin database</p>
                </div>
            </section>

            <section className="py-5 bg-white">
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={WIDE_CONTAINER}>
                    {loading ? (
                        <div className="text-center py-5 text-muted">Loading articles...</div>
                    ) : blogs.length === 0 ? (
                        <div className="text-center py-5 text-muted">No blog articles published yet.</div>
                    ) : (
                        <div className="row g-4">
                            {blogs.map((blog) => (
                                <div className="col-md-6 col-lg-4" key={blog.id}>
                                    <div className="erp-kpi-card p-0 overflow-hidden d-flex flex-column justify-content-between">
                                        <div>
                                            <img
                                                src={blog.image_url || '/images/hero-school-erp-3d.jpg'}
                                                alt={blog.title}
                                                className="w-100"
                                                style={{ height: '190px', objectFit: 'cover' }}
                                            />
                                            <div className="p-4">
                                                <div className="d-flex justify-content-between align-items-center mb-2">
                                                    <span className="badge bg-info-subtle text-info">{blog.category}</span>
                                                    <span className="text-muted small d-inline-flex align-items-center gap-1">
                                                        <Clock size={12} /> {blog.read_time}
                                                    </span>
                                                </div>
                                                <h5 className="fw-bold text-dark mb-2" style={{ fontSize: '16.5px' }}>{blog.title}</h5>
                                                <p className="text-secondary small mb-0">{blog.excerpt}</p>
                                            </div>
                                        </div>
                                        <div className="px-4 pb-4">
                                            <Link to={`/blog/${blog.slug}`} className="text-info fw-bold text-decoration-none small d-inline-flex align-items-center gap-1">
                                                Read Article <ArrowRight size={14} />
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}


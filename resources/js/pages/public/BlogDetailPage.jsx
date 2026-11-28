import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { ArrowLeft, Clock } from 'lucide-react';
import PublicLayout, { WIDE_CONTAINER } from '../../components/PublicLayout';
import { apiRequest } from '../../services/api';

export default function BlogDetailPage() {
    const { slug } = useParams();
    const [blog, setBlog] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest(`/api/public/blogs/${slug}`)
            .then((res) => setBlog(res.blog))
            .catch(() => setBlog(null))
            .finally(() => setLoading(false));
    }, [slug]);

    return (
        <PublicLayout>
            <section className="py-5 bg-white">
                <div className="container-fluid px-3 px-md-4 px-xl-5" style={{ ...WIDE_CONTAINER, maxWidth: '920px' }}>
                    <Link to="/blog" className="btn btn-erp-outline btn-sm mb-4 text-decoration-none">
                        <ArrowLeft size={14} /> Back to All Articles
                    </Link>
                    {loading ? (
                        <div className="text-muted py-5">Loading article...</div>
                    ) : !blog ? (
                        <div className="text-muted py-5">Article not found.</div>
                    ) : (
                        <article>
                            <div className="d-flex align-items-center gap-3 mb-3">
                                <span className="badge bg-info-subtle text-info">{blog.category}</span>
                                <span className="text-muted small d-inline-flex align-items-center gap-1">
                                    <Clock size={13} /> {blog.read_time}
                                </span>
                            </div>
                            <h1 className="fw-bold text-dark mb-4" style={{ fontFamily: "'Outfit', sans-serif", fontSize: 'clamp(26px, 3.5vw, 38px)' }}>
                                {blog.title}
                            </h1>
                            {blog.image_url && (
                                <img
                                    src={blog.image_url}
                                    alt={blog.title}
                                    className="img-fluid w-100 rounded-4 mb-4 shadow-sm"
                                    style={{ maxHeight: '380px', objectFit: 'cover' }}
                                />
                            )}
                            <div className="text-secondary" style={{ fontSize: '16px', lineHeight: 1.8, whiteSpace: 'pre-line' }}>
                                {blog.content}
                            </div>
                        </article>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}


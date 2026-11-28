import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { Server, Lock, Mail, ArrowRight, Users } from 'lucide-react';
import { apiRequest } from '../services/api';

export default function MasterLogin() {
    const navigate = useNavigate();
    const [tab, setTab] = useState('admin'); // 'admin' | 'partner'
    const [email, setEmail] = useState('admin@schoolwala.com');
    const [password, setPassword] = useState('password');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const switchTab = (next) => {
        setTab(next);
        setError('');
        if (next === 'admin') {
            setEmail('admin@schoolwala.com');
            setPassword('password');
        } else {
            setEmail('partner@schoolwala.com');
            setPassword('password');
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        try {
            if (tab === 'admin') {
                await apiRequest('/api/master/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password }),
                });
                navigate('/master/dashboard');
            } else {
                await apiRequest('/api/partner/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password }),
                });
                navigate('/partner/dashboard');
            }
        } catch (err) {
            setError(err.message || 'Login failed');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-vh-100 d-flex align-items-center justify-content-center p-3" style={{ background: 'linear-gradient(135deg, #0f2133 0%, #16324d 100%)' }}>
            <div className="bg-white rounded-4 shadow-lg p-4 p-md-5" style={{ width: '100%', maxWidth: '430px' }}>
                <div className="d-flex align-items-center gap-3 mb-4">
                    <div className="sidebar-brand-icon" style={{ width: '44px', height: '44px' }}>
                        {tab === 'admin' ? <Server size={20} /> : <Users size={20} />}
                    </div>
                    <div>
                        <h5 className="fw-bold text-dark mb-0">
                            {tab === 'admin' ? 'SchoolWala Master' : 'Channel Partner Portal'}
                        </h5>
                        <div className="text-muted" style={{ fontSize: '12px' }}>
                            {tab === 'admin' ? 'SaaS Super Admin Console' : 'Partner Commission & Passbook'}
                        </div>
                    </div>
                </div>

                {/* 2 Tabs: Admin & Partner */}
                <div className="d-flex gap-2 p-1 rounded-3 bg-light border mb-4">
                    <button
                        type="button"
                        onClick={() => switchTab('admin')}
                        className={`btn btn-sm flex-fill fw-bold ${tab === 'admin' ? 'btn-erp-cyan' : 'text-secondary border-0 bg-transparent'}`}
                    >
                        Admin
                    </button>
                    <button
                        type="button"
                        onClick={() => switchTab('partner')}
                        className={`btn btn-sm flex-fill fw-bold ${tab === 'partner' ? 'btn-erp-cyan' : 'text-secondary border-0 bg-transparent'}`}
                    >
                        Partner
                    </button>
                </div>

                {error && (
                    <div className="alert alert-danger py-2 px-3 small rounded-3">{error}</div>
                )}

                <form onSubmit={handleSubmit}>
                    <div className="mb-3">
                        <label className="form-label small fw-bold text-secondary">EMAIL ADDRESS</label>
                        <div className="input-group">
                            <span className="input-group-text bg-light"><Mail size={15} /></span>
                            <input type="email" className="form-control" value={email} onChange={(e) => setEmail(e.target.value)} required />
                        </div>
                    </div>
                    <div className="mb-4">
                        <label className="form-label small fw-bold text-secondary">PASSWORD</label>
                        <div className="input-group">
                            <span className="input-group-text bg-light"><Lock size={15} /></span>
                            <input type="password" className="form-control" value={password} onChange={(e) => setPassword(e.target.value)} required />
                        </div>
                    </div>
                    <button type="submit" disabled={loading} className="btn btn-erp-cyan w-100 py-2 justify-content-center">
                        <span>{loading ? 'Signing in...' : (tab === 'admin' ? 'Sign In as Super Admin' : 'Sign In as Partner')}</span>
                        <ArrowRight size={15} />
                    </button>
                </form>

                <div className="text-center mt-4 pt-3 border-top d-flex justify-content-between">
                    <Link to="/" className="text-decoration-none small fw-semibold text-secondary">&larr; Website</Link>
                    <Link to="/school" className="text-decoration-none small fw-semibold text-info">School Login &rarr;</Link>
                </div>
            </div>
        </div>
    );
}

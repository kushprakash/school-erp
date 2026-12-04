import React, { useEffect, useState } from 'react';
import {
    Globe,
    CheckCircle2,
    AlertCircle,
    Clock,
    ShieldCheck,
    RefreshCw,
    Copy,
    Check,
    ExternalLink,
    Trash2,
    Server,
    Lock,
    Info,
} from 'lucide-react';
import { apiRequest } from '../../services/api';

export default function CustomDomainSettings({ schoolCode, schoolName, onNotify }) {
    const [loading, setLoading] = useState(true);
    const [domainData, setDomainData] = useState(null);
    const [dnsInstructions, setDnsInstructions] = useState(null);
    const [defaultPortalUrl, setDefaultPortalUrl] = useState('');
    const [serverIp, setServerIp] = useState('82.29.167.224');

    const [inputDomain, setInputDomain] = useState('');
    const [wwwEnabled, setWwwEnabled] = useState(true);
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [formError, setFormError] = useState('');

    const [isVerifying, setIsVerifying] = useState(false);
    const [isRemoving, setIsRemoving] = useState(false);
    const [copiedKey, setCopiedKey] = useState(null);

    const fetchDomainData = async (silent = false) => {
        if (!silent) setLoading(true);
        try {
            const data = await apiRequest('/api/school/domains');
            if (data.success) {
                setDomainData(data.domain || null);
                setDnsInstructions(data.dns_instructions || null);
                if (data.default_portal_url) setDefaultPortalUrl(data.default_portal_url);
                if (data.server_ip) setServerIp(data.server_ip);
            }
        } catch (err) {
            // Keep silent on initial load if no domain
        } finally {
            if (!silent) setLoading(false);
        }
    };

    useEffect(() => {
        fetchDomainData();
    }, [schoolCode]);

    const handleCopy = (text, key) => {
        try {
            navigator.clipboard?.writeText(text);
            setCopiedKey(key);
            setTimeout(() => setCopiedKey(null), 1800);
            onNotify?.('success', 'Copied to clipboard!');
        } catch {
            // Ignore clipboard errors
        }
    };

    const handleConnectDomain = async (e) => {
        e.preventDefault();
        setFormError('');

        let clean = inputDomain.trim().toLowerCase();
        clean = clean.replace(/^https?:\/\//i, '').replace(/[/\\?#].*$/, '').replace(/:\d+$/, '');

        if (!clean || !clean.includes('.') || clean.endsWith('.')) {
            setFormError('Please enter a valid domain name (e.g. myschool.in or portal.myschool.edu).');
            return;
        }

        setIsSubmitting(true);
        try {
            const data = await apiRequest('/api/school/domains', {
                method: 'POST',
                body: JSON.stringify({ domain: clean, www_enabled: wwwEnabled }),
            });
            onNotify?.('success', data.message || 'Domain registered! Configure your DNS records below.');
            setInputDomain('');
            await fetchDomainData(true);
        } catch (err) {
            setFormError(err.message || 'Failed to register domain.');
        } finally {
            setIsSubmitting(false);
        }
    };

    const handleVerifyDns = async () => {
        if (!domainData?.id) return;
        setIsVerifying(true);
        try {
            const data = await apiRequest(`/api/school/domains/${domainData.id}/verify`, { method: 'POST' });
            onNotify?.('success', data.message || 'DNS verified & custom domain activated!');
            await fetchDomainData(true);
        } catch (err) {
            onNotify?.('error', err.message || 'DNS verification failed. Please check your DNS records.');
            await fetchDomainData(true);
        } finally {
            setIsVerifying(false);
        }
    };

    const handleRemoveDomain = async () => {
        if (!domainData?.id) return;
        setIsRemoving(true);
        try {
            const data = await apiRequest(`/api/school/domains/${domainData.id}`, { method: 'DELETE' });
            onNotify?.('success', data.message || 'Custom domain removed.');
            setDomainData(null);
            setDnsInstructions(null);
        } catch (err) {
            onNotify?.('error', err.message || 'Could not remove domain.');
        } finally {
            setIsRemoving(false);
        }
    };

    if (loading) {
        return <div className="erp-card p-5 text-center text-muted">Loading Custom Domain configuration...</div>;
    }

    const isActive = domainData?.status === 'active';

    return (
        <div className="d-flex flex-column gap-4">
            {/* Default School Portal URL Card */}
            <div className="erp-card p-4">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="rounded-3 d-flex align-items-center justify-content-center text-white" style={{ width: 44, height: 44, background: 'linear-gradient(135deg, #0b4a8b 0%, #0ea5e9 100%)' }}>
                            <Globe size={22} />
                        </div>
                        <div>
                            <div className="fw-bold text-dark">Default School Website URL</div>
                            <div className="small text-muted">
                                Always active for {schoolName || schoolCode}:{' '}
                                <a href={defaultPortalUrl || `/school/${schoolCode}`} target="_blank" rel="noreferrer" className="fw-semibold text-primary text-decoration-none">
                                    {defaultPortalUrl || `/school/${schoolCode}`} <ExternalLink size={12} />
                                </a>
                            </div>
                        </div>
                    </div>
                    <span className="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                        <CheckCircle2 size={13} className="me-1" /> Always Online
                    </span>
                </div>
            </div>

            {/* Connect New Domain OR Manage Existing Domain */}
            {!domainData ? (
                <div className="erp-card p-4">
                    <h6 className="fw-bold text-dark mb-1">Connect Your Custom Domain</h6>
                    <p className="small text-muted mb-3">
                        Point your own school domain (e.g. <code>www.brightfuture.edu.in</code> or <code>myschool.in</code>) to your SchoolWala Cloud Website &amp; ERP.
                    </p>

                    {formError && <div className="alert alert-danger py-2 small">{formError}</div>}

                    <form onSubmit={handleConnectDomain} className="row g-3 align-items-end">
                        <div className="col-md-7">
                            <label className="form-label small fw-bold text-muted">CUSTOM DOMAIN NAME *</label>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="e.g. myschool.in or portal.myschool.com"
                                value={inputDomain}
                                onChange={(e) => setInputDomain(e.target.value)}
                                required
                            />
                        </div>
                        <div className="col-md-3">
                            <div className="form-check form-switch pb-2">
                                <input
                                    className="form-check-input"
                                    type="checkbox"
                                    id="wwwEnabledSwitch"
                                    checked={wwwEnabled}
                                    onChange={(e) => setWwwEnabled(e.target.checked)}
                                />
                                <label className="form-check-label small fw-semibold" htmlFor="wwwEnabledSwitch">
                                    Also enable <code>www</code>
                                </label>
                            </div>
                        </div>
                        <div className="col-md-2">
                            <button type="submit" disabled={isSubmitting} className="btn btn-erp-primary w-100">
                                {isSubmitting ? 'Adding...' : 'Connect'}
                            </button>
                        </div>
                    </form>

                    <div className="mt-3 p-3 rounded-3 bg-light border small text-muted d-flex align-items-start gap-2">
                        <Info size={16} className="text-primary flex-shrink-0 mt-1" />
                        <div>
                            After clicking <strong>Connect</strong>, you will receive an <strong>A Record</strong> (Server IP: <code>{serverIp}</code>) and a <strong>TXT Verification Record</strong> to add in your domain registrar (GoDaddy, Namecheap, Cloudflare, Hostinger, etc.).
                        </div>
                    </div>
                </div>
            ) : (
                <div className="erp-card p-4">
                    <div className="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 border-bottom mb-3">
                        <div>
                            <div className="d-flex align-items-center gap-2">
                                <h5 className="fw-bold text-dark mb-0">{domainData.domain}</h5>
                                {isActive ? (
                                    <span className="badge bg-success-subtle text-success border border-success-subtle">
                                        <CheckCircle2 size={12} className="me-1" /> Active &amp; Live
                                    </span>
                                ) : (
                                    <span className="badge bg-warning-subtle text-warning border border-warning-subtle">
                                        <Clock size={12} className="me-1" /> {domainData.status?.toUpperCase() || 'PENDING DNS'}
                                    </span>
                                )}
                                <span className={`badge ${domainData.ssl_status === 'active' ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary'}`}>
                                    <Lock size={11} className="me-1" /> SSL: {domainData.ssl_status || 'pending'}
                                </span>
                            </div>
                            <div className="small text-muted mt-1">
                                DNS Status: <strong>{domainData.dns_status || 'pending'}</strong>
                                {domainData.verified_at ? ` • Verified on ${new Date(domainData.verified_at).toLocaleString()}` : ''}
                            </div>
                        </div>

                        <div className="d-flex gap-2">
                            <button
                                type="button"
                                className="btn btn-erp-primary btn-sm d-inline-flex align-items-center gap-1"
                                onClick={handleVerifyDns}
                                disabled={isVerifying}
                            >
                                <RefreshCw size={14} className={isVerifying ? 'spin' : ''} />
                                <span>{isVerifying ? 'Verifying...' : 'Verify DNS & Activate'}</span>
                            </button>
                            <button
                                type="button"
                                className="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1"
                                onClick={handleRemoveDomain}
                                disabled={isRemoving}
                            >
                                <Trash2 size={14} />
                                <span>{isRemoving ? 'Removing...' : 'Remove'}</span>
                            </button>
                        </div>
                    </div>

                    {domainData.error_message && (
                        <div className="alert alert-warning py-2 px-3 small d-flex align-items-start gap-2 mb-3">
                            <AlertCircle size={16} className="flex-shrink-0 mt-1" />
                            <div>{domainData.error_message}</div>
                        </div>
                    )}

                    {/* DNS Instructions Table */}
                    {dnsInstructions && (
                        <div className="mb-3">
                            <div className="fw-bold small text-dark mb-2 d-flex align-items-center gap-1">
                                <Server size={14} className="text-primary" /> Required DNS Records (Add at your Domain Registrar)
                            </div>
                            <div className="table-responsive">
                                <table className="table table-sm table-bordered align-middle small mb-0">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Type</th>
                                            <th>Host / Name</th>
                                            <th>Value / Target</th>
                                            <th>Purpose</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {[dnsInstructions.root, domainData.www_enabled ? dnsInstructions.www : null, dnsInstructions.txt]
                                            .filter(Boolean)
                                            .map((rec, i) => (
                                                <tr key={i}>
                                                    <td><span className="badge bg-dark-subtle text-dark">{rec.type}</span></td>
                                                    <td className="font-monospace">
                                                        {rec.host}
                                                        <button
                                                            type="button"
                                                            className="btn btn-link btn-sm p-0 ms-2 text-secondary"
                                                            onClick={() => handleCopy(rec.host, `host-${i}`)}
                                                            title="Copy Host"
                                                        >
                                                            {copiedKey === `host-${i}` ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                                        </button>
                                                    </td>
                                                    <td className="font-monospace">
                                                        {rec.value}
                                                        <button
                                                            type="button"
                                                            className="btn btn-link btn-sm p-0 ms-2 text-secondary"
                                                            onClick={() => handleCopy(rec.value, `val-${i}`)}
                                                            title="Copy Value"
                                                        >
                                                            {copiedKey === `val-${i}` ? <Check size={12} className="text-success" /> : <Copy size={12} />}
                                                        </button>
                                                    </td>
                                                    <td className="text-muted">{rec.description}</td>
                                                </tr>
                                            ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {/* Provisioning Logs */}
                    {Array.isArray(domainData.logs) && domainData.logs.length > 0 && (
                        <div>
                            <div className="fw-bold small text-muted mb-2 d-flex align-items-center gap-1">
                                <ShieldCheck size={14} /> Recent Domain Activity Logs
                            </div>
                            <div className="p-2 rounded-3 bg-light border" style={{ maxHeight: 160, overflowY: 'auto', fontSize: '11.5px' }}>
                                {domainData.logs.map((log, idx) => (
                                    <div key={idx} className="py-1 border-bottom last:border-0 d-flex justify-content-between gap-2">
                                        <span>
                                            <strong className="text-uppercase me-1">[{log.step}]</strong>
                                            {log.message}
                                        </span>
                                        <span className="text-muted text-nowrap">
                                            {log.created_at ? new Date(log.created_at).toLocaleTimeString() : ''}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}

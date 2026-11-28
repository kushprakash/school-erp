import React from 'react';
import { PanelLeft, Moon, Sun, LogOut, Plus } from 'lucide-react';

export default function ErpTopbar({
    title,
    codePill,
    dbPill,
    ctaLabel,
    onCtaClick,
    userName,
    userRole,
    initials,
    onToggleSidebar,
    dark,
    onToggleTheme,
    onLogout,
    rightExtra,
}) {
    return (
        <nav className="navbar-modern">
            <div className="d-flex align-items-center gap-2 flex-wrap">
                <button
                    type="button"
                    className="btn btn-link text-secondary p-1 me-1 border-0"
                    onClick={onToggleSidebar}
                    title="Toggle Sidebar"
                    style={{ boxShadow: 'none' }}
                >
                    <PanelLeft size={18} />
                </button>
                <div className="d-flex align-items-center gap-2">
                    <span className="fw-bold text-dark" style={{ fontSize: '14px' }}>{title}</span>
                    {codePill && <span className="erp-pill-id d-none d-md-inline-block">{codePill}</span>}
                    {dbPill && <span className="erp-pill-db d-none d-lg-inline-flex">{dbPill}</span>}
                </div>
            </div>

            <div className="d-flex align-items-center gap-2 gap-md-3">
                {ctaLabel && (
                    <button type="button" onClick={onCtaClick} className="btn btn-erp-emerald d-none d-sm-inline-flex">
                        <Plus size={14} />
                        <span>{ctaLabel}</span>
                    </button>
                )}

                {rightExtra}

                <button
                    type="button"
                    className="btn btn-link text-secondary p-1 border-0"
                    onClick={onToggleTheme}
                    title="Toggle Theme"
                    style={{ boxShadow: 'none' }}
                >
                    {dark ? <Sun size={16} /> : <Moon size={16} />}
                </button>

                <div className="d-flex align-items-center gap-2">
                    <div
                        className="d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                        style={{
                            width: '32px',
                            height: '32px',
                            borderRadius: '50%',
                            background: 'linear-gradient(135deg,#0ea5e9,#0284c7)',
                            fontSize: '12px',
                        }}
                        title={`${userName} (${userRole})`}
                    >
                        {initials}
                    </div>
                    <button
                        type="button"
                        onClick={onLogout}
                        className="btn btn-erp-outline btn-sm d-none d-md-inline-flex"
                        title="Logout"
                    >
                        <LogOut size={13} />
                    </button>
                </div>
            </div>
        </nav>
    );
}


import React from 'react';

export function PortalStyles({ accent = '#0284c7' }) {
    return (
        <style>{`
            .portal-shell {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
                background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
                min-height: 100vh;
                color: #0f172a;
            }
            .portal-heading {
                font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
                letter-spacing: -0.02em;
            }
            .portal-sidebar {
                width: 268px;
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(16px);
                border-right: 1px solid #e2e8f0;
                transition: transform 0.25s ease;
            }
            .portal-nav-btn {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 10px 14px;
                border-radius: 12px;
                border: none;
                background: transparent;
                color: #475569;
                font-size: 13.5px;
                font-weight: 600;
                text-align: left;
                transition: all 0.18s ease;
                cursor: pointer;
            }
            .portal-nav-btn:hover {
                background: #f1f5f9;
                color: #0f172a;
                transform: translateX(2px);
            }
            .portal-nav-btn.active {
                background: ${accent};
                color: #ffffff;
                box-shadow: 0 6px 18px -4px ${accent}66;
            }
            .portal-card {
                background: #ffffff;
                border: 1px solid rgba(226, 232, 240, 0.9);
                border-radius: 18px;
                box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            .portal-card-hover:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 26px -6px rgba(15, 23, 42, 0.1);
            }
            .portal-kpi-icon {
                width: 44px;
                height: 44px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .portal-skeleton {
                background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
                background-size: 200% 100%;
                animation: portalShimmer 1.4s infinite;
                border-radius: 12px;
            }
            @keyframes portalShimmer {
                0% { background-position: 200% 0; }
                100% { background-position: -200% 0; }
            }
            .portal-confetti-layer {
                position: absolute;
                inset: 0;
                overflow: hidden;
                pointer-events: none;
            }
            .portal-confetti-piece {
                position: absolute;
                top: -12px;
                width: 9px;
                height: 16px;
                border-radius: 3px;
                opacity: 0.85;
                animation: portalConfettiFall linear infinite;
            }
            @keyframes portalConfettiFall {
                0% { transform: translateY(-10px) rotate(0deg); opacity: 0.9; }
                100% { transform: translateY(220px) rotate(360deg); opacity: 0; }
            }
            .portal-modal-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.55);
                backdrop-filter: blur(4px);
                z-index: 1060;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 16px;
            }
            .portal-calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, minmax(0, 1fr));
                gap: 6px;
            }
            @media (max-width: 991.98px) {
                .portal-sidebar-desktop {
                    position: fixed;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    z-index: 1050;
                    transform: translateX(-100%);
                }
                .portal-sidebar-desktop.open {
                    transform: translateX(0);
                }
            }
            @media print {
                body * { visibility: hidden !important; }
                .printable-area, .printable-area * { visibility: visible !important; }
                .printable-area { position: fixed; inset: 0; width: 100%; background: #fff; }
                .no-print { display: none !important; }
            }
        `}</style>
    );
}

export function PortalLoadingSkeleton() {
    return (
        <div className="portal-shell p-4">
            <div className="container-fluid" style={{ maxWidth: 1360 }}>
                <div className="portal-skeleton mb-4" style={{ height: 72 }} />
                <div className="row g-3 mb-4">
                    {[1, 2, 3, 4].map((i) => (
                        <div key={i} className="col-sm-6 col-xl-3">
                            <div className="portal-skeleton" style={{ height: 112 }} />
                        </div>
                    ))}
                </div>
                <div className="row g-4">
                    <div className="col-lg-8">
                        <div className="portal-skeleton" style={{ height: 300 }} />
                    </div>
                    <div className="col-lg-4">
                        <div className="portal-skeleton" style={{ height: 300 }} />
                    </div>
                </div>
            </div>
        </div>
    );
}


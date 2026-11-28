import React from 'react';

export default function Hero3DGraphic() {
    return (
        <div className="position-relative mx-auto" style={{ maxWidth: '620px', background: 'transparent' }}>
            <svg
                viewBox="0 0 640 460"
                className="w-100 h-auto d-block"
                style={{ background: 'transparent', overflow: 'visible' }}
                aria-label="Connected School ERP Web, Mobile App, Security, GPS & Bus Ecosystem"
            >
                <defs>
                    <linearGradient id="skyGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#38bdf8" />
                        <stop offset="100%" stopColor="#0284c7" />
                    </linearGradient>
                    <linearGradient id="navyGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#1e293b" />
                        <stop offset="100%" stopColor="#0f172a" />
                    </linearGradient>
                    <linearGradient id="amberGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#fbbf24" />
                        <stop offset="100%" stopColor="#f59e0b" />
                    </linearGradient>
                    <linearGradient id="emeraldGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#34d399" />
                        <stop offset="100%" stopColor="#059669" />
                    </linearGradient>
                    <filter id="softShadow" x="-15%" y="-15%" width="130%" height="130%">
                        <feDropShadow dx="0" dy="10" stdDeviation="8" floodColor="#0f172a" floodOpacity="0.12" />
                    </filter>
                </defs>

                {/* Subtle Floor Ellipses (No Box Background) */}
                <ellipse cx="320" cy="245" rx="220" ry="120" fill="rgba(14, 165, 233, 0.04)" />

                {/* Connected Isometric Circuit Paths (Linking All Features) */}
                <g fill="none" stroke="#334155" strokeWidth="4" strokeLinecap="round" strokeLinejoin="round">
                    {/* Laptop (Top) -> Center Mobile App */}
                    <path d="M 320 138 L 320 185" />
                    {/* Left Security Shield -> Center Mobile App */}
                    <path d="M 145 225 L 220 260 L 285 230" />
                    {/* Center Mobile App -> Right Fee Terminal */}
                    <path d="M 355 230 L 420 260 L 485 228" />
                    {/* Center Mobile App -> Bottom Bus & GPS */}
                    <path d="M 320 285 L 320 330 L 385 362" />
                    {/* Left Security -> Bottom Bus */}
                    <path d="M 145 265 L 225 345 L 285 372" stroke="#0ea5e9" strokeWidth="2.5" strokeDasharray="6 6" />
                    {/* Right Fee -> Bottom GPS */}
                    <path d="M 505 265 L 470 335 L 425 358" stroke="#f59e0b" strokeWidth="2.5" strokeDasharray="6 6" />
                </g>

                {/* Connection Junction Dots */}
                <circle cx="320" cy="185" r="5" fill="#0ea5e9" />
                <circle cx="285" cy="230" r="5" fill="#0ea5e9" />
                <circle cx="355" cy="230" r="5" fill="#f59e0b" />
                <circle cx="320" cy="315" r="5" fill="#10b981" />

                {/* 1. TOP NODE: School ERP Web Dashboard Laptop */}
                <g transform="translate(230, 22)" filter="url(#softShadow)">
                    {/* Laptop Base */}
                    <polygon points="90,118 175,80 90,42 5,80" fill="#cbd5e1" />
                    <polygon points="90,112 165,78 90,44 15,78" fill="#475569" />
                    {/* Laptop Screen */}
                    <polygon points="22,74 90,42 90,-8 22,24" fill="url(#navyGrad)" />
                    <polygon points="27,69 85,41 85,-1 27,27" fill="#ffffff" />
                    {/* Screen UI Header & Charts */}
                    <polygon points="27,27 85,-1 85,7 27,35" fill="url(#skyGrad)" />
                    <polygon points="34,58 42,54 42,40 34,44" fill="#0ea5e9" />
                    <polygon points="48,51 56,47 56,28 48,32" fill="#f59e0b" />
                    <polygon points="62,45 70,41 70,20 62,24" fill="#10b981" />
                    {/* Floating School Cap Badge */}
                    <g transform="translate(118, 8)">
                        <circle cx="22" cy="22" r="20" fill="url(#skyGrad)" />
                        <polygon points="22,12 35,19 22,26 9,19" fill="#ffffff" />
                        <path d="M15 23 L15 29 Q22 33 29 29 L29 23" fill="none" stroke="#ffffff" strokeWidth="2" />
                    </g>
                </g>

                {/* 2. CENTER NODE: Parent & Student Mobile App Smartphone */}
                <g transform="translate(274, 152)" filter="url(#softShadow)">
                    <rect x="0" y="0" width="92" height="146" rx="14" fill="url(#navyGrad)" />
                    <rect x="6" y="8" width="80" height="130" rx="10" fill="#ffffff" />
                    <rect x="30" y="12" width="32" height="4" rx="2" fill="#cbd5e1" />
                    {/* App Header */}
                    <rect x="12" y="22" width="68" height="26" rx="6" fill="url(#skyGrad)" />
                    <rect x="18" y="28" width="36" height="5" rx="2.5" fill="#ffffff" />
                    <rect x="18" y="37" width="24" height="4" rx="2" fill="#bae6fd" />
                    {/* Attendance / Biometric Check */}
                    <circle cx="46" cy="76" r="18" fill="#ecfdf5" stroke="#10b981" strokeWidth="2.5" />
                    <path d="M38 76 L44 82 L55 70" fill="none" stroke="#10b981" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
                    {/* App Cards */}
                    <rect x="12" y="102" width="68" height="12" rx="4" fill="#f1f5f9" />
                    <rect x="12" y="118" width="48" height="10" rx="4" fill="#fff7ed" />
                </g>

                {/* 3. LEFT NODE: Isolated Database & Security Shield */}
                <g transform="translate(48, 175)" filter="url(#softShadow)">
                    {/* DB Cylinder Stack */}
                    <ellipse cx="62" cy="82" rx="44" ry="16" fill="#0f172a" />
                    <rect x="18" y="62" width="88" height="20" fill="#1e293b" />
                    <ellipse cx="62" cy="62" rx="44" ry="16" fill="#334155" />
                    <rect x="18" y="42" width="88" height="20" fill="#1e293b" />
                    <ellipse cx="62" cy="42" rx="44" ry="16" fill="#475569" />
                    {/* Glowing Sky-Blue Security Shield */}
                    <path d="M62 -6 L96 8 L96 34 C96 54 62 68 62 68 C62 68 28 54 28 34 L28 8 Z" fill="url(#skyGrad)" stroke="#ffffff" strokeWidth="3" />
                    {/* Padlock Icon inside Shield */}
                    <rect x="52" y="26" width="20" height="16" rx="3" fill="#ffffff" />
                    <path d="M56 26 L56 20 A6 6 0 0 1 68 20 L68 26" fill="none" stroke="#ffffff" strokeWidth="2.5" />
                </g>

                {/* 4. RIGHT NODE: Fee Counter & Receipt Terminal */}
                <g transform="translate(462, 165)" filter="url(#softShadow)">
                    <polygon points="62,102 124,74 62,46 0,74" fill="#e2e8f0" />
                    <polygon points="62,96 116,71 62,46 8,71" fill="#334155" />
                    {/* Receipt Paper */}
                    <rect x="34" y="4" width="56" height="58" rx="5" fill="#ffffff" stroke="#bae6fd" strokeWidth="2" />
                    <rect x="42" y="14" width="38" height="5" rx="2.5" fill="#0ea5e9" />
                    <rect x="42" y="24" width="32" height="4" rx="2" fill="#cbd5e1" />
                    <rect x="42" y="33" width="26" height="4" rx="2" fill="#cbd5e1" />
                    <rect x="42" y="44" width="36" height="8" rx="3" fill="#dcfce7" />
                    {/* Floating Rupee Coin */}
                    <circle cx="106" cy="30" r="17" fill="url(#amberGrad)" />
                    <text x="106" y="36" textAnchor="middle" fill="#ffffff" fontSize="17" fontWeight="800">₹</text>
                </g>

                {/* 5. BOTTOM NODE: Google Map GPS Tracker & Yellow School Bus */}
                <g transform="translate(230, 315)" filter="url(#softShadow)">
                    {/* Isometric Map Tile */}
                    <polygon points="120,115 235,64 120,13 5,64" fill="#e0f2fe" stroke="#bae6fd" strokeWidth="2" />
                    <path d="M45 62 Q120 42 185 68" fill="none" stroke="#0ea5e9" strokeWidth="4" strokeDasharray="7 5" />

                    {/* Yellow 3D School Bus */}
                    <g transform="translate(46, 22)">
                        <rect x="0" y="14" width="76" height="34" rx="7" fill="url(#amberGrad)" />
                        <rect x="52" y="18" width="18" height="14" rx="3" fill="#e0f2fe" />
                        <rect x="30" y="18" width="16" height="12" rx="2" fill="#e0f2fe" />
                        <rect x="10" y="18" width="16" height="12" rx="2" fill="#e0f2fe" />
                        <rect x="0" y="34" width="76" height="4" fill="#0f172a" />
                        <circle cx="18" cy="48" r="7" fill="#1e293b" />
                        <circle cx="18" cy="48" r="3" fill="#94a3b8" />
                        <circle cx="58" cy="48" r="7" fill="#1e293b" />
                        <circle cx="58" cy="48" r="3" fill="#94a3b8" />
                    </g>

                    {/* Google Map GPS Location Pin */}
                    <g transform="translate(152, -4)">
                        <ellipse cx="18" cy="54" rx="12" ry="5" fill="rgba(15, 23, 42, 0.18)" />
                        <path d="M18 0 C8 0 0 8 0 18 C0 31 18 50 18 50 C18 50 36 31 36 18 C36 8 28 0 18 0 Z" fill="#ef4444" />
                        <circle cx="18" cy="18" r="7" fill="#ffffff" />
                    </g>
                </g>
            </svg>
        </div>
    );
}

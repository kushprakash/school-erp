import React from 'react';

export default function Cta3DGraphic() {
    return (
        <div className="position-relative mx-auto" style={{ maxWidth: '420px', background: 'transparent' }}>
            <svg viewBox="0 0 320 200" className="w-100 h-auto d-block" style={{ background: 'transparent' }}>
                <defs>
                    <linearGradient id="ctaSky2" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#38bdf8" />
                        <stop offset="100%" stopColor="#0284c7" />
                    </linearGradient>
                    <linearGradient id="ctaOrange2" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stopColor="#fb923c" />
                        <stop offset="100%" stopColor="#f59e0b" />
                    </linearGradient>
                    <filter id="ctaDrop" x="-15%" y="-15%" width="130%" height="130%">
                        <feDropShadow dx="0" dy="10" stdDeviation="8" floodColor="#0f172a" floodOpacity="0.12" />
                    </filter>
                </defs>
                <g filter="url(#ctaDrop)">
                    <polygon points="160,180 285,124 160,68 35,124" fill="#bae6fd" opacity="0.55" />
                    <polygon points="160,166 266,118 160,70 54,118" fill="#0f2133" />
                    <rect x="85" y="28" width="150" height="92" rx="14" fill="url(#ctaSky2)" />
                    <rect x="98" y="44" width="70" height="9" rx="4.5" fill="#ffffff" opacity="0.95" />
                    <rect x="98" y="61" width="124" height="7" rx="3.5" fill="#e0f2fe" opacity="0.9" />
                    <rect x="98" y="75" width="96" height="7" rx="3.5" fill="#e0f2fe" opacity="0.75" />
                    <rect x="98" y="92" width="58" height="16" rx="8" fill="url(#ctaOrange2)" />
                    <circle cx="242" cy="42" r="22" fill="url(#ctaOrange2)" />
                    <path d="M233 42 L239 48 L252 35" stroke="#fff" strokeWidth="3.5" fill="none" strokeLinecap="round" strokeLinejoin="round" />
                </g>
            </svg>
        </div>
    );
}

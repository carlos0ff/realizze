<template>
    <svg viewBox="0 0 600 400" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="wallet-face" x2=".8" y2="1">
                <stop stop-color="#abc3ff" />
                <stop offset="1" stop-color="#7691ff" />
            </linearGradient>
            <linearGradient id="wallet-card" x2="1" y2=".6">
                <stop stop-color="#ccdaff" />
                <stop offset="1" stop-color="#7691ff" />
            </linearGradient>
        </defs>
        <ellipse cx="300" cy="207" rx="218" ry="151" fill="#193bbd" transform="rotate(-16 300 207)" />
        <ellipse cx="302" cy="210" rx="280" ry="105" transform="rotate(-21 302 210)" stroke="#97b5ff" stroke-dasharray="4 8" opacity=".55" />
        <ellipse cx="301" cy="355" rx="192" ry="14" fill="#101a41" />

        <rect x="156" y="149" width="293" height="189" rx="32" fill="#101a41" stroke="#7691ff" stroke-width="6" />
        <g transform="rotate(-14 288 166)">
            <rect x="181" y="83" width="215" height="137" rx="16" fill="#294fff" />
            <rect x="181" y="78" width="215" height="137" rx="16" fill="url(#wallet-card)" />
            <rect x="202" y="101" width="35" height="26" rx="6" fill="#e6edff" />
            <path d="M213 101v26m13-26v26m-24-13h11m13 0h11" stroke="#7691ff" stroke-width="2" />
            <circle cx="346" cy="108" r="12" fill="#101a41" />
            <circle cx="360" cy="108" r="12" fill="#2549ed" />
            <path d="M204 156h20m15 0h20m15 0h20m15 0h20" stroke="#193bbd" stroke-width="5" stroke-linecap="round" />
        </g>
        <g transform="rotate(12 380 175)">
            <path d="M325 202V68l10 7 10-7 10 7 10-7 10 7 10-7 10 7 10-7 10 7 10-7v134" fill="#ffffff" />
            <path d="M344 99h62m-62 15h39m-39 17h29m20 0h13m-62 13h29m20 0h13" stroke="#97b5ff" stroke-width="5" stroke-linecap="round" />
            <path d="M341 158h68" stroke="#193bbd" stroke-width="2" stroke-dasharray="4 4" />
        </g>
        <rect x="153" y="188" width="299" height="162" rx="28" fill="#294fff" />
        <rect x="153" y="179" width="299" height="163" rx="28" fill="url(#wallet-face)" />
        <rect x="165" y="191" width="275" height="139" rx="19" stroke="#e6edff" stroke-opacity=".7" stroke-width="2" stroke-dasharray="5 5" />
        <text x="191" y="271" fill="#101a41" font-size="30" font-weight="800" letter-spacing="-1.5">Realizze</text>
        <rect x="358" y="230" width="108" height="68" rx="18" fill="#294fff" />
        <rect x="358" y="224" width="108" height="68" rx="18" fill="#152554" />
        <circle cx="393" cy="258" r="14" fill="#7691ff" />
        <circle cx="393" cy="258" r="8" stroke="#ccdaff" stroke-width="2" />

        <g class="trend">
            <rect x="54" y="112" width="122" height="94" rx="20" fill="#080f2b" opacity=".35" />
            <rect x="54" y="106" width="122" height="94" rx="20" fill="white" />
            <path d="M79 178v-13m24 13v-25m24 25v-20m24 20v-36" stroke="#97b5ff" stroke-width="12" stroke-linecap="round" />
            <path d="m76 149 27-18 22 10 27-20m-13 0h13v13" stroke="#2549ed" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
        </g>
        <g class="coin">
            <circle cx="486" cy="151" r="45" fill="#294fff" />
            <circle cx="482" cy="145" r="45" fill="url(#wallet-card)" />
            <circle cx="482" cy="145" r="36" stroke="#e6edff" stroke-width="3" />
            <path d="M482 121v48m12-37h-17a7 7 0 0 0 0 14h10a7 7 0 0 1 0 14h-17" stroke="#193bbd" stroke-width="5" stroke-linecap="round" />
        </g>
        <path fill="#7691ff" d="M166 48q1 19 18 20-17 2-18 20-2-18-18-20 16-1 18-20M514 250q1 16 16 17-15 1-16 17-2-16-16-17 14-1 16-17" />
        <path fill="#abc3ff" d="M99 267q2 22 21 23-19 2-21 23-2-21-21-23 19-1 21-23M540 199q1 10 10 11-9 1-10 11-1-10-10-11 9-1 10-11" />
    </svg>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .trend { animation: float 5s ease-in-out infinite; }
    .coin { animation: float 4s ease-in-out -2s infinite; }
}
@keyframes float {
    50% { transform: translateY(-10px); }
}
</style>

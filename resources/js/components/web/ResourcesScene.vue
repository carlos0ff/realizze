<template>
    <svg viewBox="0 0 600 400" fill="none" aria-hidden="true">
        <!-- Parque e horizonte -->
        <circle cx="327" cy="302" r="234" fill="#06604d" />
        <path fill="#096f58" d="M70 329V195h70v-61h43v71h41V97h56v84h53v-45h28v42h46v-71l49 30v73h46v-38h48v157Z" />
        <path class="cloud" fill="#aafde1" opacity=".23" d="M60 123a13 13 0 0 1 20-10 21 21 0 0 1 41 1 10 10 0 0 1 15 9ZM398 64a10 10 0 0 1 15-8 17 17 0 0 1 33 0 11 11 0 0 1 18 8Z" />
        <circle cx="503" cy="92" r="27" fill="#ffcc49" />
        <path d="M35 331h539" stroke="#269676" stroke-width="4" stroke-linecap="round" />
        <ellipse cx="108" cy="222" rx="63" ry="79" fill="#219272" />
        <path d="M108 330V201m0 51-35-35m35 72 36-40M482 331V180" stroke="#064839" stroke-width="8" stroke-linecap="round" />
        <circle class="light" cx="482" cy="170" r="36" fill="#facc15" opacity=".2" />
        <circle cx="482" cy="170" r="14" fill="#ffe18a" />
        <path fill="#003b34" d="M453 330q-55-68 15-18 12-94 30-19 59-82 46 0 65-32 18 37Z" />
        <!-- Banco -->
        <path stroke="#51b99b" stroke-width="12" d="M165 396v-93m240 93v-93" />
        <rect x="144" y="218" width="283" height="64" rx="14" fill="#54c4a0" />
        <rect x="137" y="294" width="298" height="14" rx="7" fill="#88e2bd" />
        <!-- Pessoa consultando o celular -->
        <g fill="#002f29">
            <circle cx="310" cy="150" r="34" />
            <circle cx="340" cy="124" r="23" />
            <path d="M326 143q51 10 39 65l-49-19Z" />
        </g>
        <path fill="#ca7955" d="m299 170 23-15 7 45-32 5Z" />
        <path fill="#f19d70" d="M284 138q-16 42 12 45 14 1 22-22 14-13 0-14l-5 5-14-16Z" />
        <path stroke="#14322c" stroke-linecap="round" stroke-width="3" d="m287 151 1 1m12 2 1 1m-12 11q4 4 8 0" />
        <path stroke="#e79164" stroke-linecap="round" stroke-width="20" d="M278 207q-44 56-79-4m144 7 32 74 18 1" />
        <path fill="#ffca24" d="M264 186q17-7 33-3 17 20 28 0 25 0 44 44l-29 12-1 33-75-9 9-37-27-18Z" />
        <path fill="#00352f" d="M337 259q25 39-30 35h-80l-30 91-32-8 19-116q4-18 35-13Z" />
        <path fill="#015546" d="M336 257q14 46-67 37l-55-10 69 67-26 23-79-68q-40-46 12-52l78 5Z" />
        <path fill="#001e20" d="M197 384v16h-65q2-15 34-23Zm84-36 11 12-45 40q-11-9 9-29Z" />
        <g transform="rotate(-21 195 195)">
            <rect x="179" y="153" width="36" height="61" rx="6" fill="#002f29" />
            <rect x="182" y="157" width="30" height="52" rx="4" fill="#e5fff2" />
            <path fill="#00a075" d="M185 163h24v15h-24z" />
            <path d="M186 185h17m-17 6h11" stroke="#76b7a0" stroke-width="3" />
            <circle cx="211" cy="202" r="7" fill="#f19d70" />
        </g>
        <!-- Cachorro -->
        <path d="M392 286q20 88 69 62" stroke="#002f29" stroke-width="3" />
        <path class="tail" d="M527 355q27 0 27-22" stroke="#ffbf16" stroke-width="10" stroke-linecap="round" />
        <path fill="#ffbf16" d="M458 343h62q21 0 16 21l-6 36h-12l-1-25h-39l-5 25h-12l-6-33Z" />
        <path fill="#ffcc44" d="M430 325h12q14-29 33-8l6 26q-45 20-51-18Z" />
        <path fill="#953c1c" d="M461 314q28-12 27 21-18 12-27-21Z" />
        <circle cx="431" cy="327" r="5" fill="#002f29" />
        <circle cx="451" cy="324" r="3" fill="#002f29" />
        <path stroke="#002f29" stroke-width="5" d="m454 350 28-6" />
        <!-- Aviso de lançamento -->
        <g class="notice">
            <rect x="142" y="64" width="115" height="48" rx="14" fill="white" />
            <circle cx="166" cy="88" r="14" fill="#d2f5e2" />
            <path d="m159 88 5 5 9-10" stroke="#008060" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M191 84h47m-47 10h28" stroke="#66b398" stroke-width="5" stroke-linecap="round" />
        </g>
    </svg>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .notice { animation: float 3.6s ease-in-out infinite alternate; }
    .cloud { animation: drift 12s ease-in-out infinite alternate; }
    .tail { transform-origin: 527px 355px; animation: wag .55s ease-in-out infinite alternate; }
    .light { animation: glow 2s ease-in-out infinite alternate; }
}
@keyframes float { to { transform: translateY(-10px); } }
@keyframes drift { to { transform: translateX(24px); } }
@keyframes wag { to { transform: rotate(26deg); } }
@keyframes glow { to { opacity: .4; } }
</style>

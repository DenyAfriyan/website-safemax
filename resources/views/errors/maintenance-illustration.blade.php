<svg class="scene" viewBox="0 0 540 250" fill="none" aria-hidden="true">
    <path fill="#edf8fd" d="M54 226C-47 91 125-47 248 23S528 7 515 161Q511 215 472 226Z"/>
    <path stroke="#aed5e8" stroke-width="3" d="M9 228h522"/>
    <rect x="97" y="35" width="346" height="181" rx="12" fill="#fff" stroke="#075da5" stroke-width="4"/>
    <path fill="#075da5" d="M97 64V47q0-12 12-12h322q12 0 12 12v17Z"/>
    <circle cx="115" cy="49" r="4" fill="#ffb62e"/>
    <circle cx="130" cy="49" r="4" fill="#70d4f6"/>
    <circle cx="145" cy="49" r="4" fill="white"/>
    <path stroke="#daedf6" stroke-width="9" d="M128 98h122m-122 20h85m-85 62h114"/>
    <rect x="108" y="130" width="146" height="34" rx="5" fill="#319fc9"/>
    <path stroke="white" stroke-width="4" d="m123 146 6 6 11-12m13 3h82m-82 9h59"/>
    <g transform="translate(345 139)" fill="#075da5">
        <circle r="47"/>
        @foreach(range(0, 315, 45) as $angle)
            <rect transform="rotate({{ $angle }})" x="-11" y="-57" width="22" height="22" rx="3"/>
        @endforeach
        <circle r="28" fill="white"/>
        <circle r="16" fill="#bfe5f6"/>
    </g>
    <path stroke="#123b60" stroke-width="5" stroke-linecap="round" d="M234 228l25-99m15 99 25-99m-44 17h39m-44 20h39m-44 20h39m-44 20h39"/>
    <g id="technician">
        <path stroke="#123b60" stroke-width="14" d="M67 162l-8 32-17 28m35-60 6 33 1 28"/>
        <path stroke="#102b44" stroke-width="9" d="M35 224h23m19 0h21"/>
        <path fill="#ffbc84" d="M61 91h26v17q0 7-12 7v9H62Z"/>
        <path fill="#123b60" d="M56 89h22l-8 13-1 8H58Z"/>
        <path fill="#ffb323" d="M52 94q0-21 18-21t18 17h7v5H52ZM58 115h21l9 39H48Z"/>
        <path fill="#075da5" d="M59 115h7l6 22h13l4 36H47l2-31 13-6Z"/>
        <path stroke="#ffbc84" stroke-width="10" stroke-linecap="round" d="m98 138 15-15"/>
        <path stroke="#ffb323" stroke-width="15" stroke-linecap="round" d="m74 125 20 17 10-10"/>
    </g>
    <use href="#technician" transform="translate(540 0) scale(-1 1)"/>
    <g id="cone">
        <path fill="#ec5039" d="M137 224l11-42h8l11 42Z"/>
        <path stroke="white" stroke-width="6" d="M145 195h14m-18 15h22"/>
        <path stroke="#c91d25" stroke-width="7" d="M132 225h40"/>
    </g>
    <use href="#cone" x="242"/>
</svg>

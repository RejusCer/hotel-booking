@props(['type'])
@php
    $id = 'suite-'.$type->id;
    [$wall, $trim, $cover] = match ($type->id % 3) {
        1 => ['#e1ac79', '#9d4c38', '#b85739'],
        2 => ['#86aba0', '#1d5051', '#245c58'],
        default => ['#c59580', '#723e3e', '#914c47'],
    };
@endphp
<svg viewBox="0 0 540 310" class="block w-full" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $id }}-light">
            <stop stop-color="#fff5c9" stop-opacity=".85"/><stop offset="1" stop-color="#fff5c9" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="{{ $id }}-window"><path d="M25 218V95a67 67 0 0 1 134 0v123Z"/></clipPath>
    </defs>
    <g transform="{{ $type->id % 2 ? '' : 'translate(540 0) scale(-1 1)' }}">
        <path fill="{{ $wall }}" d="M0 0h540v310H0z"/>
        <path fill="#ffe0ad" opacity=".3" d="M0 0h182v252H0z"/>
        <path fill="#85503a" d="M0 246h540v64H0z"/>
        <path fill="#683d2c" d="M0 235h540v11H0z"/>
        <path fill="url(#{{ $id }}-light)" d="M20 217 160 75l380 160v75H112z"/>
        <g clip-path="url(#{{ $id }}-window)">
            <path fill="#ffda99" d="M0 0h175v230H0z"/>
            <circle cx="105" cy="93" r="26" fill="#fff3c7"/>
            <path fill="#84a39a" d="m0 103 85 34 85-54v137H0z"/>
            <path fill="#396a63" d="m0 127 120 31 50-16v80H0z"/>
            <path fill="#89b8ac" d="M0 168h210v54H0z"/>
            <path fill="#ffe4af" d="M41 181h88l-42 6 55 5H34z"/>
            <path d="M26 112h134m-68-90v200" fill="none" stroke="#fff1d2" stroke-width="6"/>
        </g>
        <path d="M25 218V95a67 67 0 0 1 134 0v123Z" fill="none" stroke="#fff1d2" stroke-width="9"/>
        <path fill="{{ $trim }}" d="M0 0h56q-4 96-33 142l21 112H0zm177 0h-47q2 74 28 142l-20 112h43z"/>
        <path d="M0 141h27m128 0h25" stroke="#edba67" stroke-width="7"/>
        <path fill="#d69862" d="m85 273 382-15 73 52H31z"/>
        <g transform="translate(289 29)">
            <path fill="#734132" stroke="#f8d199" stroke-width="4" d="M0 0h114v82H0z"/>
            <path fill="#f3c58f" d="M8 8h98v66H8z"/>
            <circle cx="64" cy="34" r="16" fill="#fff1c2"/>
            <path fill="#46736a" d="m8 38 41 22 57-28v42H8z"/>
            <path fill="#234941" d="m8 69 36-16 62 13v8H8z"/>
        </g>
        <path d="M213 0v125m285-125v125" stroke="#633723" stroke-width="3"/>
        @foreach([213,498] as $x)
            <circle cx="{{ $x }}" cy="132" r="19" fill="#fff2b6"/>
            <path transform="translate({{ $x }} 130)" d="M-25 0a25 25 0 0 1 50 0z" fill="#b27836"/>
            <path transform="translate({{ $x }} 207)" d="M-30 0h60v58H-30z" fill="#643826"/>
            <path transform="translate({{ $x }} 209)" d="M-30 0h60v20H-30z" fill="#b2754a"/>
            <circle cx="{{ $x }}" cy="218" r="3" fill="#f8d199"/>
        @endforeach
        <path fill="{{ $trim }}" d="M235 225v-62q0-30 32-30h173q32 0 32 30v62z"/>
        <path d="M241 218v-53q0-26 26-26h173q26 0 26 26v53" stroke="#edbb82" stroke-width="2" fill="none"/>
        <path fill="#ffebce" d="M246 203l6-40q51-10 97 1l5 39zm108 0 4-40q49-10 97 1l5 39z"/>
        <path fill="#e1a961" d="m300 205-8-28 41-4 5 31zm70 0 5-33 40 6-5 27z"/>
        <path fill="#54352b" d="M205 261h295v34H205z"/>
        <path fill="#f8dbb1" d="M200 243l38-43h229l38 43v43H200z"/>
        <path fill="#fff3db" d="M200 243l38-43h229l38 43z"/>
        <path fill="{{ $cover }}" d="M200 243l21-24h263l21 24v43H200z"/>
        <path fill="#fff" opacity=".16" d="M200 243l21-24h263l21 24z"/>
        <path stroke="#fecf87" stroke-width="3" d="M200 271h305m-305 7h305"/>
        <path fill="#284c3f" d="M67 239q-70-53-50-76 25 1 50 76-26-103-3-109 21 3 3 109 26-89 56-75 3 26-56 75 55-52 72-26-6 14-72 26"/>
        <path fill="#b75c3c" d="M38 231h58l-9 58H47z"/>
        <path stroke="#ffcb8b" stroke-width="6" d="M38 239h58"/>
    </g>
</svg>

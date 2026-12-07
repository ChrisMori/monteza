<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monteza Corp - High-Fidelity Emblem Loader</title>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    background-color: #25292e;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  .loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
  }

  .emblem-loader {
    width: 220px;
    height: 220px;
    overflow: visible;
  }

  /* Progress Ring Trace */
  .progress-arc {
    stroke-dasharray: 280 820;
    stroke-dashoffset: 1100;
    transform-origin: 200px 200px;
    animation: traceRing 2.8s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
  }

  /* Sun & Rays Breathing */
  .sun-group {
    transform-origin: 200px 155px;
    animation: sunRisePulse 3.2s ease-in-out infinite alternate;
  }

  .sun-rays-group {
    transform-origin: 200px 155px;
    animation: rayShimmer 3.2s ease-in-out infinite alternate;
  }

  /* Gentle Asynchronous Wind Sway */
  .sugarcane-group {
    transform-origin: 100px 350px;
    animation: windSwayLeft 3.6s ease-in-out infinite alternate;
  }

  .rice-group {
    transform-origin: 155px 355px;
    animation: windSwayCenter 2.9s ease-in-out -0.7s infinite alternate;
  }

  .banana-group {
    transform-origin: 295px 355px;
    animation: windSwayRight 4s ease-in-out -1.1s infinite alternate;
  }

  .banana-fruit {
    transform-origin: 332px 175px;
    animation: fruitSway 2.8s ease-in-out infinite alternate;
  }

  /* Field Rows Shimmer */
  .field-row-1 { animation: rowPulse 2.6s ease-in-out infinite 0.0s; }
  .field-row-2 { animation: rowPulse 2.6s ease-in-out infinite 0.35s; }
  .field-row-3 { animation: rowPulse 2.6s ease-in-out infinite 0.7s; }

  .loading-caption {
    color: #9da5ae;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.22em;
    text-transform: uppercase;
  }

  @keyframes traceRing {
    0% {
      stroke-dashoffset: 1100;
      transform: rotate(0deg);
    }
    50% {
      stroke-dashoffset: 560;
      transform: rotate(180deg);
    }
    100% {
      stroke-dashoffset: 1100;
      transform: rotate(360deg);
    }
  }

  @keyframes sunRisePulse {
    0% { transform: translateY(3px) scale(0.98); }
    100% { transform: translateY(-2px) scale(1.02); }
  }

  @keyframes rayShimmer {
    0% { opacity: 0.82; transform: scale(0.97); }
    100% { opacity: 1; transform: scale(1.03); }
  }

  @keyframes windSwayLeft {
    0% { transform: rotate(-1.6deg); }
    100% { transform: rotate(1.8deg); }
  }

  @keyframes windSwayCenter {
    0% { transform: rotate(-1.2deg); }
    100% { transform: rotate(2.1deg); }
  }

  @keyframes windSwayRight {
    0% { transform: rotate(1.4deg); }
    100% { transform: rotate(-1.5deg); }
  }

  @keyframes fruitSway {
    0% { transform: rotate(-2.5deg); }
    100% { transform: rotate(2.8deg); }
  }

  @keyframes rowPulse {
    0%, 100% { opacity: 0.75; }
    50% { opacity: 1; }
  }
</style>
</head>
<body>

  <div class="loader-container">
    <svg class="emblem-loader" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Loading">
      <defs>
        <!-- Circular Clip matching the Emblem Border -->
        <clipPath id="crestClip">
          <circle cx="200" cy="200" r="175" />
        </clipPath>

        <!-- Ring Gradient (Olive Green top -> Warm Gold bottom) -->
        <linearGradient id="crestBorderGrad" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#769340" />
          <stop offset="50%" stop-color="#8b8e45" />
          <stop offset="100%" stop-color="#a88f48" />
        </linearGradient>

        <!-- Sun Gradient -->
        <linearGradient id="sunDiscGrad" x1="0%" y1="0%" x2="0%" y2="100%">
          <stop offset="0%" stop-color="#f9d45c" />
          <stop offset="100%" stop-color="#e39d3b" />
        </linearGradient>

        <!-- Leaf Gradients -->
        <linearGradient id="caneGreen" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#7eb041" />
          <stop offset="100%" stop-color="#4e7a34" />
        </linearGradient>

        <linearGradient id="bananaBright" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#7cb23b" />
          <stop offset="100%" stop-color="#4a7c32" />
        </linearGradient>

        <linearGradient id="bananaDark" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#538538" />
          <stop offset="100%" stop-color="#355e28" />
        </linearGradient>
      </defs>

      <!-- Emblem Background Fill -->
      <circle cx="200" cy="200" r="175" fill="#25292e" />

      <!-- Clipped Artwork -->
      <g clip-path="url(#crestClip)">

        <!-- 1. SUN & RADIATING TRIANGLES -->
        <g class="sun-rays-group" fill="url(#sunDiscGrad)">
          <!-- Radiating sharp triangles -->
          <polygon points="103,76 146,112 138,119" />
          <polygon points="131,52 162,99 152,104" />
          <polygon points="164,37 180,91 169,94" />
          <polygon points="200,32 204,88 192,88" />
          <polygon points="234,38 223,93 212,90" />
          <polygon points="265,53 240,101 230,95" />
          <polygon points="291,77 254,113 246,105" />
          <polygon points="309,105 262,126 257,117" />
          <polygon points="85,107 136,126 132,135" />
        </g>

        <g class="sun-group">
          <!-- Sun Dome (partially overlapped by rice & horizon) -->
          <path d="M 156 148 A 44 44 0 1 1 236 168 Q 204 134 156 148 Z" fill="url(#sunDiscGrad)" />
        </g>

        <!-- 2. SWEEPING AGRICULTURAL FIELD ROWS -->
        <g>
          <!-- Row 1 (Upper Green) -->
          <path class="field-row-1" d="M 136 335 Q 175 255 268 225 L 270 230 Q 182 268 148 358 Z" fill="#6b8d3c" />
          <!-- Row 2 (Golden Ochre) -->
          <path class="field-row-2" d="M 152 365 Q 192 278 272 242 L 274 247 Q 202 290 172 375 Z" fill="#9c8947" />
          <!-- Row 3 (Lower Olive) -->
          <path class="field-row-3" d="M 178 378 Q 212 302 278 262 L 280 267 Q 222 314 202 382 Z" fill="#638439" />
        </g>

        <!-- 3. SUGARCANE CLUSTER (Left) -->
        <g class="sugarcane-group">
          <!-- Back Darker Stalk -->
          <g fill="#456b35" stroke="#25292e" stroke-width="2.5">
            <rect x="112" y="218" width="9" height="22" rx="1.5" />
            <rect x="112" y="242" width="9" height="24" rx="1.5" />
            <rect x="112" y="268" width="9" height="26" rx="1.5" />
            <rect x="112" y="296" width="9" height="28" rx="1.5" />
            <rect x="112" y="326" width="9" height="28" rx="1.5" />
          </g>

          <!-- Main Left Stalk -->
          <g fill="#8f9c4e" stroke="#25292e" stroke-width="2.5">
            <rect x="65" y="185" width="10" height="24" rx="1.5" />
            <rect x="65" y="211" width="10" height="26" rx="1.5" />
            <rect x="65" y="239" width="10" height="28" rx="1.5" />
            <rect x="65" y="269" width="10" height="28" rx="1.5" />
            <rect x="65" y="299" width="10" height="28" rx="1.5" />
            <rect x="65" y="329" width="10" height="28" rx="1.5" />
          </g>

          <!-- Main Tall Center-Left Stalk -->
          <g fill="#a3ac59" stroke="#25292e" stroke-width="2.5">
            <rect x="86" y="162" width="11" height="25" rx="1.5" />
            <rect x="86" y="189" width="11" height="28" rx="1.5" />
            <rect x="86" y="219" width="11" height="30" rx="1.5" />
            <rect x="86" y="251" width="11" height="30" rx="1.5" />
            <rect x="86" y="283" width="11" height="30" rx="1.5" />
            <rect x="86" y="315" width="11" height="30" rx="1.5" />
            <rect x="86" y="347" width="11" height="26" rx="1.5" />
          </g>

          <!-- Sharp Arching Sugarcane Leaves -->
          <g fill="url(#caneGreen)" stroke="#25292e" stroke-width="1.8" stroke-linejoin="round">
            <!-- Left drooping leaf -->
            <path d="M 68 205 Q 42 182 32 232 Q 46 202 68 214 Z" />
            <path d="M 68 188 Q 45 142 26 155 Q 48 160 69 195 Z" />
            <!-- Tall crown leaves -->
            <path d="M 88 168 Q 56 105 22 118 Q 58 122 87 176 Z" />
            <path d="M 90 164 Q 72 92 48 76 Q 76 104 92 170 Z" />
            <path d="M 93 162 Q 92 85 76 58 Q 98 92 95 166 Z" />
            <path d="M 95 162 Q 112 88 126 62 Q 106 98 96 168 Z" />
            <path d="M 96 166 Q 128 106 154 96 Q 124 120 97 174 Z" />
            <path d="M 97 174 Q 134 134 148 168 Q 126 148 97 182 Z" />
            <!-- Lower stalk leaves -->
            <path d="M 114 222 Q 96 178 86 165 Q 102 188 115 226 Z" />
            <path d="M 118 222 Q 136 182 152 176 Q 134 195 119 228 Z" />
          </g>
        </g>

        <!-- 4. GOLDEN RICE GRAIN (Center) -->
        <g class="rice-group">
          <!-- Long Sweeping Base Leaves -->
          <path d="M 142 330 Q 126 245 118 195 Q 134 242 146 325 Z" fill="#63963d" stroke="#25292e" stroke-width="1.5" />
          <path d="M 146 332 Q 148 242 162 182 Q 154 244 150 330 Z" fill="#7cb23b" stroke="#25292e" stroke-width="1.5" />
          <path d="M 148 334 Q 174 268 205 245 Q 176 278 150 338 Z" fill="#e5b842" stroke="#25292e" stroke-width="1.5" />

          <!-- Rice Stalks -->
          <path d="M 145 332 Q 144 215 165 155" fill="none" stroke="#6c9a3e" stroke-width="4" stroke-linecap="round" />
          <path d="M 148 332 Q 155 235 182 178" fill="none" stroke="#85b243" stroke-width="3.5" stroke-linecap="round" />

          <!-- Drooping Panicles (Golden Grains) -->
          <g fill="#e8c547" stroke="#25292e" stroke-width="1.3">
            <!-- Top Arching Panicle -->
            <path d="M 164 156 Q 198 122 232 168" fill="none" stroke="#c89d3c" stroke-width="2.5" />
            <ellipse cx="176" cy="144" rx="6" ry="2.8" transform="rotate(-32 176 144)" />
            <ellipse cx="189" cy="138" rx="6" ry="2.8" transform="rotate(-12 189 138)" />
            <ellipse cx="203" cy="139" rx="6" ry="2.8" transform="rotate(14 203 139)" />
            <ellipse cx="215" cy="146" rx="6" ry="2.8" transform="rotate(34 215 146)" />
            <ellipse cx="225" cy="157" rx="6" ry="2.8" transform="rotate(52 225 157)" />
            <ellipse cx="231" cy="170" rx="5.5" ry="2.6" transform="rotate(68 231 170)" />
            <!-- Inner row of grains -->
            <ellipse cx="184" cy="149" rx="5.5" ry="2.5" transform="rotate(-18 184 149)" />
            <ellipse cx="198" cy="148" rx="5.5" ry="2.5" transform="rotate(10 198 148)" />
            <ellipse cx="210" cy="154" rx="5.5" ry="2.5" transform="rotate(32 210 154)" />
            <ellipse cx="220" cy="164" rx="5.5" ry="2.5" transform="rotate(50 220 164)" />

            <!-- Middle Arching Panicle -->
            <path d="M 162 175 Q 196 146 226 192" fill="none" stroke="#c89d3c" stroke-width="2.2" />
            <ellipse cx="176" cy="163" rx="5.5" ry="2.6" transform="rotate(-25 176 163)" />
            <ellipse cx="190" cy="159" rx="5.5" ry="2.6" transform="rotate(5 190 159)" />
            <ellipse cx="204" cy="164" rx="5.5" ry="2.6" transform="rotate(28 204 164)" />
            <ellipse cx="215" cy="174" rx="5.5" ry="2.6" transform="rotate(48 215 174)" />
            <ellipse cx="223" cy="187" rx="5.5" ry="2.6" transform="rotate(64 223 187)" />

            <!-- Lower Drooping Panicle -->
            <path d="M 158 198 Q 186 178 204 224" fill="none" stroke="#c89d3c" stroke-width="2" />
            <ellipse cx="172" cy="190" rx="5" ry="2.4" transform="rotate(-12 172 190)" />
            <ellipse cx="185" cy="192" rx="5" ry="2.4" transform="rotate(22 185 192)" />
            <ellipse cx="195" cy="203" rx="5" ry="2.4" transform="rotate(48 195 203)" />
            <ellipse cx="201" cy="217" rx="5" ry="2.4" transform="rotate(68 201 217)" />
          </g>
        </g>

        <!-- 5. BANANA TREES & FRUIT BUNCH (Right) -->
        <g class="banana-group">
          <!-- Secondary Left Trunk -->
          <polygon points="274,365 280,192 286,192 293,365" fill="#7c9646" stroke="#25292e" stroke-width="2" />
          <polygon points="283,192 286,192 293,365 285,365" fill="#516b31" />

          <!-- Primary Right Trunk (Two-Tone Split) -->
          <polygon points="298,365 304,172 315,172 323,365" fill="#9a8d4c" stroke="#25292e" stroke-width="2" />
          <polygon points="310,172 315,172 323,365 312,365" fill="#5b6d33" />

          <!-- Lower Trunk Sheath Overlays -->
          <polygon points="272,365 278,285 286,365" fill="#8fa252" stroke="#25292e" stroke-width="1.8" />
          <polygon points="296,365 303,265 312,365" fill="#a2934e" stroke="#25292e" stroke-width="1.8" />

          <!-- Hanging Banana Bunch & Blossom -->
          <g class="banana-fruit">
            <!-- Curved Stem -->
            <path d="M 314 175 Q 332 182 332 248" fill="none" stroke="#4f6d2c" stroke-width="4" stroke-linecap="round" />

            <!-- Top Hand of Bananas -->
            <g fill="#9bc53d" stroke="#25292e" stroke-width="1.5">
              <rect x="316" y="192" width="6" height="19" rx="3" transform="rotate(14 319 201)" />
              <rect x="323" y="191" width="6" height="20" rx="3" transform="rotate(5 326 201)" />
              <rect x="330" y="191" width="6" height="20" rx="3" transform="rotate(-4 333 201)" />
              <rect x="337" y="192" width="6" height="19" rx="3" transform="rotate(-14 340 201)" />
            </g>

            <!-- Bottom Hand of Bananas -->
            <g fill="#8cb832" stroke="#25292e" stroke-width="1.5">
              <rect x="319" y="214" width="5.5" height="17" rx="2.8" transform="rotate(12 322 222)" />
              <rect x="326" y="213" width="5.5" height="18" rx="2.8" transform="rotate(2 329 222)" />
              <rect x="333" y="214" width="5.5" height="17" rx="2.8" transform="rotate(-10 336 222)" />
            </g>

            <!-- Purple/Magenta Banana Blossom -->
            <path d="M 332 234 C 324 244 326 258 332 266 C 338 258 340 244 332 234 Z" fill="#9c356c" stroke="#25292e" stroke-width="1.6" />
            <path d="M 332 234 C 336 244 336 256 332 266 C 338 258 340 244 332 234 Z" fill="#782350" />
          </g>

          <!-- Secondary Tree Leaves -->
          <g fill="url(#bananaDark)" stroke="#25292e" stroke-width="1.6" stroke-linejoin="round">
            <path d="M 282 192 C 254 176 232 184 222 204 C 246 206 268 202 282 195 Z" />
            <path d="M 284 192 C 296 168 312 166 322 176 C 308 184 295 190 284 194 Z" />
          </g>

          <!-- Primary Canopy Broad Leaves (with Notch Cuts) -->
          <g stroke="#25292e" stroke-width="1.8" stroke-linejoin="round">
            <!-- Back-Left Upper Leaf -->
            <path d="M 306 172 C 282 126 254 102 238 106 C 242 126 266 154 306 174 Z" fill="url(#bananaDark)" />
            <!-- Mid-Left Broad Leaf with Notch -->
            <path d="M 305 174 C 272 138 242 134 228 146 L 244 152 L 232 158 C 252 168 280 172 305 176 Z" fill="url(#bananaBright)" />
            <!-- Lower-Left Drooping Leaf -->
            <path d="M 304 176 C 270 162 242 172 234 192 C 258 194 284 188 304 179 Z" fill="url(#bananaBright)" />

            <!-- Top-Right Tall Leaf with Notch -->
            <path d="M 312 172 C 324 122 346 92 364 94 L 354 112 L 366 116 C 352 142 332 160 313 174 Z" fill="url(#bananaBright)" />
            <!-- Mid-Right Broad Leaf -->
            <path d="M 314 174 C 344 140 374 134 388 148 C 368 164 342 172 314 176 Z" fill="url(#bananaDark)" />
            <!-- Lower-Right Leaf -->
            <path d="M 315 177 C 346 166 372 174 384 192 C 362 194 338 188 315 180 Z" fill="url(#bananaBright)" />
          </g>
        </g>

      </g>

      <!-- Outer Crest Ring -->
      <circle cx="200" cy="200" r="175" fill="none" stroke="url(#crestBorderGrad)" stroke-width="5.5" />

      <!-- Glowing Progress Arc Overlay -->
      <circle class="progress-arc" cx="200" cy="200" r="175" fill="none" stroke="#c5e063" stroke-width="6" stroke-linecap="round" />
    </svg>

    <div class="loading-caption">Loading</div>
  </div>

</body>
</html>
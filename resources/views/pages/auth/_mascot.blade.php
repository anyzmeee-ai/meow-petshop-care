<svg viewBox="0 0 260 154" style="width: 100%; height: 100%; overflow: visible;" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Maskot Kucing MEOW Pet Shop">
    <defs>
        <!-- Clip entire head neatly above the resting ledge line -->
        <clipPath id="cat-above-ledge">
            <rect x="0" y="0" width="260" height="144" />
        </clipPath>

        <!-- Clip asymmetric black fur patches cleanly inside head dome -->
        <clipPath id="cat-head-clip">
            <path d="M 50 152 C 47 120, 54 84, 75 65 C 96 47, 164 47, 185 65 C 206 84, 213 120, 210 152 Z" />
        </clipPath>

        <!-- Keep left pupil neatly inside white sclera circle during mouse tracking -->
        <clipPath id="cat-left-eye-clip">
            <circle cx="95" cy="107" r="14.5" />
        </clipPath>
    </defs>

    <!-- Cat Head, Ears, Whiskers & Face (Clipped Flush on Ledge) -->
    <g clip-path="url(#cat-above-ledge)">
        <g class="anim-mascot-head">
            <!-- Left Ear (Black Outer + Crisp White Inner Triangle) -->
            <g class="anim-mascot-ear-left">
                <path d="M 56 94 C 53 65, 55 34, 65 25 C 72 20, 93 34, 108 53 Z"
                      fill="#0a0a0a"
                      stroke="#0a0a0a"
                      stroke-width="5.2"
                      stroke-linejoin="round" />
                <path d="M 66 71 C 63 55, 65 41, 70 36 C 76 35, 88 44, 95 54 Z"
                      fill="#ffffff" />
            </g>

            <!-- Right Ear (Black Outer + Crisp White Inner Triangle) -->
            <g class="anim-mascot-ear-right">
                <path d="M 204 94 C 207 65, 205 34, 195 25 C 188 20, 167 34, 152 53 Z"
                      fill="#0a0a0a"
                      stroke="#0a0a0a"
                      stroke-width="5.2"
                      stroke-linejoin="round" />
                <path d="M 194 71 C 197 55, 195 41, 190 36 C 184 35, 172 44, 165 54 Z"
                      fill="#ffffff" />
            </g>

            <!-- Whiskers Left & Right -->
            <g stroke="#0a0a0a" stroke-width="3.1" stroke-linecap="round" fill="none">
                <!-- Left Cheek Whiskers -->
                <path d="M 53 108 Q 40 106, 27 107" />
                <path d="M 52 118 Q 40 119, 29 123" />
                <!-- Right Cheek Whiskers -->
                <path d="M 207 108 Q 220 105, 232 106" />
                <path d="M 208 115 Q 220 115, 232 117" />
                <path d="M 207 122 Q 219 124, 230 128" />
            </g>

            <!-- Pure White Cat Head Base -->
            <path d="M 50 152 C 47 120, 54 84, 75 65 C 96 47, 164 47, 185 65 C 206 84, 213 120, 210 152 Z"
                  fill="#ffffff" />

            <!-- Asymmetric Black Fur Patches (Clipped Inside Head) -->
            <g clip-path="url(#cat-head-clip)">
                <!-- Large Left Patch (Wraps Smoothly Around Left Eye Down Behind Left Paw) -->
                <path d="M 40 42 L 125 42 C 127 68, 123 99, 112 119 C 101 134, 83 137, 65 139 L 40 154 Z"
                      fill="#0a0a0a" />

                <!-- Smaller Curved Right Forehead/Temple Patch -->
                <path d="M 141 42 C 145 72, 169 89, 216 90 L 216 42 Z"
                      fill="#0a0a0a" />
            </g>

            <!-- Bold Black Head Perimeter Stroke -->
            <path d="M 50 152 C 47 120, 54 84, 75 65 C 96 47, 164 47, 185 65 C 206 84, 213 120, 210 152"
                  fill="none"
                  stroke="#0a0a0a"
                  stroke-width="5.5"
                  stroke-linejoin="round"
                  stroke-linecap="round" />

            <!-- Eyes (Natural Blink + Desktop Mouse Tracking) -->
            <g class="anim-mascot-eye">
                <!-- Left Eye (White Ring + Trackable Dark Pupil + Catchlight on Black Fur) -->
                <circle cx="95" cy="107" r="14.5" fill="#ffffff" />
                <g clip-path="url(#cat-left-eye-clip)">
                    <g id="mascot-pupil-left">
                        <circle cx="99" cy="108.5" r="10" fill="#0a0a0a" />
                        <g id="mascot-glint-left">
                            <circle cx="101.8" cy="104.5" r="2.9" fill="#ffffff" />
                        </g>
                    </g>
                </g>

                <!-- Right Eye (Trackable Glossy Dark Eye + Catchlight on White Fur) -->
                <g id="mascot-pupil-right">
                    <circle cx="165" cy="107" r="10.5" fill="#0a0a0a" />
                    <g id="mascot-glint-right">
                        <circle cx="161.8" cy="103.2" r="3.1" fill="#ffffff" />
                    </g>
                </g>
            </g>

            <!-- Cute Rounded Triangle Black Nose -->
            <path d="M 122 119 C 122 117, 138 117, 138 119 C 138 123.5, 132 127.5, 130 127.5 C 128 127.5, 122 123.5, 122 119 Z"
                  fill="#0a0a0a" />

            <!-- Cat ':3' Smiling Mouth -->
            <g stroke="#0a0a0a" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" fill="none">
                <path d="M 130 126 L 130 131.5 C 130 139.5, 114 140.5, 112 132.5" />
                <path d="M 130 131.5 C 130 139.5, 146 140.5, 148 132.5" />
            </g>
        </g>
    </g>

    <!-- Horizontal Ledge Bar -->
    <line x1="16" y1="144" x2="244" y2="144" stroke="#0a0a0a" stroke-width="5.5" stroke-linecap="round" />

    <!-- Left Resting Paw (Lifts to Cover Left Eye on Password Unhide) -->
    <g id="mascot-paw-left" class="mascot-paw">
        <path d="M 33 143 C 33 127, 43 121, 55 121 C 67 121, 76 127, 76 143 Q 55 146, 33 143 Z"
              fill="#ffffff"
              stroke="#0a0a0a"
              stroke-width="4.8"
              stroke-linejoin="round" />
        <line x1="47" y1="143" x2="47" y2="136.5" stroke="#0a0a0a" stroke-width="3.3" stroke-linecap="round" />
        <line x1="62" y1="143" x2="62" y2="136.5" stroke="#0a0a0a" stroke-width="3.3" stroke-linecap="round" />
    </g>

    <!-- Right Resting Paw (Lifts to Cover Right Eye on Password Unhide) -->
    <g id="mascot-paw-right" class="mascot-paw">
        <path d="M 184 143 C 184 127, 193 121, 205 121 C 217 121, 227 127, 227 143 Q 205 146, 184 143 Z"
              fill="#ffffff"
              stroke="#0a0a0a"
              stroke-width="4.8"
              stroke-linejoin="round" />
        <line x1="198" y1="143" x2="198" y2="136.5" stroke="#0a0a0a" stroke-width="3.3" stroke-linecap="round" />
        <line x1="213" y1="143" x2="213" y2="136.5" stroke="#0a0a0a" stroke-width="3.3" stroke-linecap="round" />
    </g>
</svg>

<script>
(function () {
    function initMascotEyeTracking() {
        const wrapper = document.getElementById('mascot-wrapper');
        const leftPupil = document.getElementById('mascot-pupil-left');
        const rightPupil = document.getElementById('mascot-pupil-right');
        const leftGlint = document.getElementById('mascot-glint-left');
        const rightGlint = document.getElementById('mascot-glint-right');

        if (!wrapper || !leftPupil || !rightPupil) return;

        const desktopPointerQuery = window.matchMedia('(min-width: 1024px) and (hover: hover) and (pointer: fine)');
        const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

        const current = { lx: 0, ly: 0, rx: 0, ry: 0, gx: 0, gy: 0 };
        const target = { lx: 0, ly: 0, rx: 0, ry: 0, gx: 0, gy: 0 };
        let rafId = null;

        function isTrackingEnabled() {
            return desktopPointerQuery.matches && !reducedMotionQuery.matches;
        }

        function applyTransforms() {
            leftPupil.setAttribute('transform', `translate(${current.lx.toFixed(2)}, ${current.ly.toFixed(2)})`);
            rightPupil.setAttribute('transform', `translate(${current.rx.toFixed(2)}, ${current.ry.toFixed(2)})`);
            if (leftGlint) {
                leftGlint.setAttribute('transform', `translate(${current.gx.toFixed(2)}, ${current.gy.toFixed(2)})`);
            }
            if (rightGlint) {
                rightGlint.setAttribute('transform', `translate(${current.gx.toFixed(2)}, ${current.gy.toFixed(2)})`);
            }
        }

        function tick() {
            const ease = 0.16;
            let moving = false;

            ['lx', 'ly', 'rx', 'ry', 'gx', 'gy'].forEach((key) => {
                const diff = target[key] - current[key];
                if (Math.abs(diff) > 0.02) {
                    current[key] += diff * ease;
                    moving = true;
                } else {
                    current[key] = target[key];
                }
            });

            applyTransforms();

            if (moving) {
                rafId = window.requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        }

        function scheduleTick() {
            if (rafId === null) {
                rafId = window.requestAnimationFrame(tick);
            }
        }

        function resetEyes() {
            target.lx = 0;
            target.ly = 0;
            target.rx = 0;
            target.ry = 0;
            target.gx = 0;
            target.gy = 0;
            scheduleTick();
        }

        window.addEventListener('mousemove', function (e) {
            if (!isTrackingEnabled() || wrapper.classList.contains('covering-eyes')) {
                resetEyes();
                return;
            }

            const rect = wrapper.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            // Eye-line center in viewport coordinates (SVG eye line is at y=107 of 154)
            const eyeCenterX = rect.left + rect.width * 0.5;
            const eyeCenterY = rect.top + rect.height * (107 / 154);

            const vx = e.clientX - eyeCenterX;
            const vy = e.clientY - eyeCenterY;
            const dist = Math.hypot(vx, vy);
            const strength = Math.min(1, dist / 220);

            const ux = dist > 0.001 ? (vx / dist) * strength : 0;
            const uy = dist > 0.001 ? (vy / dist) * strength : 0;

            // Left pupil rests at (99, 108.5) inside white socket centered at (95, 107)
            target.lx = (ux * 4.4) - 4;
            target.ly = (uy * 4.4) - 1.5;

            // Right eye glides smoothly on the white fur
            target.rx = ux * 5.2;
            target.ry = uy * 4.2;

            // Subtle catchlight parallax for lively glossy look
            target.gx = ux * 0.6;
            target.gy = uy * 0.5;

            scheduleTick();
        }, { passive: true });

        document.documentElement.addEventListener('mouseleave', resetEyes);
        window.addEventListener('blur', resetEyes);

        desktopPointerQuery.addEventListener('change', function () {
            if (!isTrackingEnabled()) resetEyes();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMascotEyeTracking);
    } else {
        initMascotEyeTracking();
    }
})();
</script>

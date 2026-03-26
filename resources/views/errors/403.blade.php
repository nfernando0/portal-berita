<!DOCTYPE html>
<html>

<head>
    <title>Akses Ditolak</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 50px;
        }

        h1 {
            color: red;
        }
    </style>
</head>

<body>
    <?xml version="1.0" encoding="UTF-8"?>
    <svg xmlns="http://www.w3.org/2000/svg" width="800" height="480" viewBox="0 0 800 480" role="img"
        aria-labelledby="title desc">
        <title id="title">Error 403 - Forbidden</title>
        <desc id="desc">A shield with a padlock and large text "403 Forbidden" indicating access is forbidden.
        </desc>

        <defs>
            <!-- Color variables for easy customization -->
            <style type="text/css">
                <![CDATA[
                :root {
                    --bg: #ffffff;
                    --muted: #f4f6f8;
                    --accent: #ff6b6b;
                    /* main accent (red-ish) */
                    --dark: #2b2f36;
                    --sub: #6b7280;
                }

                .bg {
                    fill: var(--bg);
                }

                .card {
                    fill: var(--muted);
                }

                .shield-fill {
                    fill: #ffffff;
                    stroke: var(--accent);
                    stroke-width: 10;
                    stroke-linejoin: round;
                }

                .shield-shadow {
                    fill: var(--muted);
                    opacity: 0.85;
                }

                .lock-body {
                    fill: var(--accent);
                }

                .lock-shackle {
                    fill: none;
                    stroke: var(--dark);
                    stroke-width: 12;
                    stroke-linecap: round;
                    stroke-linejoin: round;
                }

                .num {
                    fill: var(--dark);
                    font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    font-weight: 700;
                }

                .label {
                    fill: var(--sub);
                    font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    font-weight: 600;
                }

                .small {
                    fill: var(--sub);
                    font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    font-size: 16px;
                }
                ]]>
            </style>
        </defs>

        <!-- Background -->
        <rect class="bg" x="0" y="0" width="800" height="480" />

        <!-- Card / container -->
        <rect class="card" x="40" y="40" rx="20" ry="20" width="720" height="400" />

        <!-- Left illustration: shield + lock -->
        <g transform="translate(120,120) scale(1.15)">
            <!-- shield shadow behind -->
            <path class="shield-shadow"
                d="M220 30c0 0-72 14-110 72-38 58-38 154 0 212 38 58 110 86 110 86s72-28 110-86c38-58 38-154 0-212C292 44 220 30 220 30z" />

            <!-- main shield outline -->
            <path class="shield-fill"
                d="M220 20c0 0-72 14-110 72-38 58-38 154 0 212 38 58 110 86 110 86s72-28 110-86c38-58 38-154 0-212C292 34 220 20 220 20z" />

            <!-- lock body -->
            <rect class="lock-body" x="155" y="150" width="130" height="110" rx="12" ry="12" />

            <!-- keyhole (circle + rectangle) -->
            <circle cx="220" cy="205" r="12" fill="#ffffff" />
            <rect x="216" y="217" width="8" height="18" rx="2" ry="2" fill="#ffffff" />

            <!-- shackle -->
            <path class="lock-shackle" d="M185 150c0-40 20-64 35-64s35 24 35 64" />

            <!-- small decorative cross (for forbidden feel) -->
            <g transform="translate(70,10) rotate(-18)">
                <rect x="0" y="0" width="12" height="90" rx="6" ry="6" fill="var(--accent)"
                    opacity="0.12" />
                <rect x="-36" y="36" width="90" height="12" rx="6" ry="6" fill="var(--accent)"
                    opacity="0.12" />
            </g>
        </g>

        <!-- Right text: big 403 and "Forbidden" -->
        <g transform="translate(420,120)">
            <text class="num" x="0" y="90" font-size="120">403</text>
            <text class="label" x="0" y="150" font-size="32">Forbidden</text>
            <text class="small" x="0" y="190">You don't have permission to access this resource.</text>

            <!-- optional hint / button-like visual -->
            <g transform="translate(0,230)">
                <rect x="0" y="0" rx="8" ry="8" width="210" height="44" fill="transparent"
                    stroke="var(--accent)" stroke-width="2" />
                <text x="18" y="30" class="small" fill="var(--accent)" font-weight="700">Contact administrator</text>
            </g>
        </g>

        <!-- footer small hint -->
        <text x="50" y="460" class="small">Error code · 403</text>
    </svg>


    <a href="{{ url('/') }}">Kembali ke Home</a>
</body>

</html>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>ACAP Registration | Students' Alumni Cell, IIT Kharagpur</title>
    <link rel="shortcut icon" href="img/favicon_io/Logo2.2.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/sac-home.css?v=5">
    <style>
        .acap-uc-main {
            min-height: calc(100svh - var(--header-height));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
            background-color: var(--page-bg);
        }

        .acap-uc-card {
            width: 100%;
            max-width: 560px;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: clamp(2rem, 5vw, 3rem);
            text-align: center;
            box-shadow: var(--card-shadow);
        }

        .acap-uc-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background-color: var(--surface-raised);
            border: 1px solid var(--border);
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        @keyframes acapGearSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .acap-uc-gear {
            animation: acapGearSpin 9s linear infinite;
        }

        .acap-uc-eyebrow {
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.8125rem;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.65rem;
        }

        .acap-uc-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(1.45rem, 3vw, 1.9rem);
            line-height: 1.25;
            color: var(--text);
            margin-bottom: 0.85rem;
        }

        .acap-uc-copy {
            font-family: var(--font-body);
            font-size: 0.9375rem;
            line-height: 1.75;
            color: var(--text-muted);
            margin: 0 auto 1.75rem;
            max-width: 440px;
        }

        .acap-uc-progress {
            position: relative;
            width: 100%;
            max-width: 320px;
            height: 4px;
            margin: 0 auto 2rem;
            background-color: var(--border);
            border-radius: 999px;
            overflow: hidden;
        }

        @keyframes acapProgressSlide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(300%); }
        }

        .acap-uc-progress-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 35%;
            height: 100%;
            background-color: var(--accent);
            border-radius: 999px;
            animation: acapProgressSlide 2.2s ease-in-out infinite;
        }

        .acap-uc-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.85rem;
            flex-wrap: wrap;
        }

        .acap-uc-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.7rem 1.35rem;
            border: 1px solid var(--control-border);
            border-radius: 3px;
            color: var(--text);
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
        }

        .acap-uc-secondary:hover {
            background-color: var(--surface-raised);
            text-decoration: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .acap-uc-gear,
            .acap-uc-progress-bar {
                animation: none;
            }
            .acap-uc-progress-bar {
                width: 60%;
                transform: none;
            }
        }
    </style>
</head>
<body class="sac-home">
    <?php include 'navbar.php'; ?>

    <main class="acap-uc-main">
        <section class="acap-uc-card" aria-labelledby="acap-uc-heading">
            <div class="acap-uc-icon-wrap" aria-hidden="true">
                <svg class="acap-uc-gear" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </div>

            <p class="acap-uc-eyebrow">Alumni Career Assistance Programme</p>
            <h1 class="acap-uc-title" id="acap-uc-heading">Page Under Construction</h1>
            <p class="acap-uc-copy">
                The ACAP Registration portal is currently being prepared and will open soon. Please check back shortly for official registration updates from Students' Alumni Cell, IIT Kharagpur.
            </p>

            <div class="acap-uc-progress" role="progressbar" aria-label="Registration portal under construction">
                <span class="acap-uc-progress-bar"></span>
            </div>

            <div class="acap-uc-actions">
                <a class="sac-solid-link" href="index.php">Back to Home</a>
                <a class="acap-uc-secondary" href="acap.php">About ACAP</a>
            </div>
        </section>
    </main>
</body>
</html>

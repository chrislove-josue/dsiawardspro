<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DSIAwards 2026</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #e8f7f7;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
        }

        img {
            border: 0;
            display: block;
            max-width: 100%;
            height: auto;
        }

        .wrapper {
            width: 100%;
            background: linear-gradient(180deg, #e8f7f7 0%, #f8fbfb 100%);
            padding: 12px;
        }

        .container {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
            border-radius: 24px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #cfe8e8;
        }

        .header {
            background: linear-gradient(135deg, #0f766e 0%, #22d3ee 100%);
            padding: 24px;
            text-align: center;
            border-bottom: 4px solid #d4af37;
        }

        .logo-wrap {
            display: inline-block;
            border-radius: 28px;
            background: rgba(255,255,255,0.18);
            padding: 10px;
            margin-bottom: 10px;
        }

        .eyebrow {
            margin: 0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            color: #c8f5ff;
            font-weight: 700;
        }

        .title {
            margin: 10px auto 0;
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            max-width: 520px;
        }

        .subtitle {
            margin: 10px auto 0;
            font-size: 15px;
            color: rgba(255,255,255,0.85);
            line-height: 1.7;
            max-width: 520px;
        }

        .content {
            padding: 16px;
        }

        .content h1 {
            margin: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #111827;
        }

        .text {
            margin: 10px 0;
            font-size: 16px;
            color: #475569;
        }

        .card {
            background: #f0fdfa;
            border-left: 4px solid #22d3ee;
            border-radius: 16px;
            padding: 16px;
            margin: 16px 0;
        }

        .card strong {
            color: #0f766e;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #e1bf01;
            color: #090000;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            box-shadow: 0 12px 30px rgba(45, 212, 191, 0.18);
        }

        .button:hover {
            filter: brightness(1.02);
        }

        .footer {
            background: #00383a;
            color: #cbd5e1;
            padding: 20px 16px;
            text-align: center;
            font-size: 13px;
            line-height: 1.8;
        }

        .footer a {
            color: #7dd3fc;
            text-decoration: none;
            font-weight: 600;
        }

        .footer .gold-text {
            color: #facc15;
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
        }

        @media only screen and (max-width: 540px) {
            .wrapper { padding: 8px 0; }
            .header { padding: 20px 14px; }
            .content { padding: 14px 16px 20px; }
            .title { font-size: 22px; }
            .button { width: 100%; padding: 12px 16px; text-align: center; }
            .card { padding: 14px; }
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
            <tr>
                <td align="center">
                    <table class="container" cellpadding="0" cellspacing="0" role="presentation">
                        <tr>
                            <td class="header">
                                <div class="logo-wrap">
                                    <img src="{{ rtrim(config('app.frontend_url'), '/') }}/images/Profil.png" alt="DSIAwards 2026" width="140" style="display:block; margin:0 auto;">
                                </div>
                                <p class="eyebrow">DSI Awards 2026</p>
                                <h1 class="title">Votre invitation à l’excellence numérique</h1>
                                <p class="subtitle">Des talents, des innovations et des projets qui transforment l'Afrique digitale se réunissent pour célébrer la meilleure promotion.</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="content">
                                @yield('content')
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 0 16px 20px;">
                                <a href="{{ config('app.frontend_url') }}" class="button">Découvrir DSIAwards</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="footer">
                                <span class="gold-text">DSI Awards 2026</span>
                                <div>Propulsé par l'innovation technologique et l'excellence digitale.</div>
                                <div style="margin: 10px 0;">
                                    Contact : <a href="mailto:dsiawards@dsiawards.bj">dsiawards@dsiawards.bj</a><br>
                                    Site : <a href="{{ config('app.frontend_url') }}">{{ config('app.frontend_url') }}</a>
                                </div>
                                <div style="font-size: 11px; opacity: 0.8; border-top: 1px solid rgba(255,255,255,0.14); padding-top: 10px;">
                                    &copy; {{ date('Y') }} DSIAwards. Tous droits réservés.
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>

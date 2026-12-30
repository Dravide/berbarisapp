<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation (Swagger) — {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        body {
            margin: 0;
            background: #f8f9fa;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            color: #191c1d;
        }
        .api-topbar {
            background: #111827;
            color: #fff;
            border-bottom: 3px solid #a3e635;
            padding: 14px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .api-topbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .api-topbar-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #0062ff;
            color: #a3e635;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 15px;
            display: grid;
            place-items: center;
        }
        .api-topbar h1 {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.01em;
        }
        .api-topbar p {
            margin: 2px 0 0;
            font-size: 12px;
            color: #94a3b8;
        }
        .api-topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .api-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: #e2e8f0;
            border: 1px solid #334155;
            background: #1e293b;
        }
        .api-pill:hover {
            border-color: #a3e635;
            color: #a3e635;
        }
        .api-pill.primary {
            background: #a3e635;
            border-color: #a3e635;
            color: #111827;
            font-weight: 700;
        }
        .swagger-ui .topbar { display: none; }
        .swagger-ui .info { margin: 24px 0; }
        .swagger-ui .info .title { font-family: 'Plus Jakarta Sans', sans-serif; color: #111827; }
    </style>
</head>
<body>
    <header class="api-topbar">
        <div class="api-topbar-brand">
            <span class="api-topbar-logo">B</span>
            <div>
                <h1>{{ $appName }} — REST API v1 (Swagger)</h1>
                <p>Panduan interaktif OpenAPI 3.0.3 &middot; Publik, Coming Soon &amp; Waitlist, Vote, Tiket, Scoreboard, dan Portal Pasukan</p>
            </div>
        </div>
        <div class="api-topbar-actions">
            <a href="{{ $specUrl }}" target="_blank" rel="noopener" class="api-pill">Unduh OpenAPI JSON</a>
            <a href="{{ url('/') }}" class="api-pill primary">Beranda {{ $appName }}</a>
        </div>
    </header>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function () {
            window.ui = SwaggerUIBundle({
                url: @json($specUrl),
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                displayRequestDuration: true,
                filter: true,
                docExpansion: 'list',
                defaultModelsExpandDepth: 1,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                layout: 'BaseLayout'
            });
        };
    </script>
</body>
</html>

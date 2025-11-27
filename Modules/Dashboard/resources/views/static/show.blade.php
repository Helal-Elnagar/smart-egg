<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px 12px;
            background: #fafafa;
            font-family: 'Tajawal', Arial, sans-serif;
            direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};
        }

        .page-container {
            max-width: 800px;
            width: 100%;
        }

        .static-page-title {
            text-align: center;
            color: #333;
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 24px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e5e5;
        }

        .static-page-card {
            background: #fff;
            border-radius: 12px;
            padding: 28px 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            border: 1px solid #eee;
        }

        .static-page-content {
            font-size: 1.1rem;
            color: #222;
            line-height: 1.9;
            text-align: justify;
            word-break: break-word;
        }

        @media (max-width: 480px) {
            .static-page-card {
                padding: 20px 16px;
            }
            .static-page-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <div class="page-container">

        <div class="static-page-title">{{ $title }}</div>

        <div class="static-page-card">
            <div class="static-page-content">{!! $content !!}</div>
        </div>

    </div>

</body>
</html>

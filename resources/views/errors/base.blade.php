<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('errorTitle', 'Error') | Online Document Request System</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <style>
        .error-shell { min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 24px; }
        .error-code {
            font-size: 88px;
            font-weight: 800;
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, var(--magenta) 0%, var(--magenta-dark) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1;
        }
        .error-shell h1 { font-size: 22px; color: var(--magenta-darker); margin: 14px 0 8px; }
        .error-shell p { color: var(--text-muted); font-size: 14px; max-width: 420px; margin: 0 auto 26px; }
    </style>
</head>
<body>
    <div class="error-shell">
        <div>
            <div class="error-code">@yield('errorCode', 'Error')</div>
            <h1>@yield('errorHeading', 'Something went wrong')</h1>
            <p>@yield('errorMessage', 'An unexpected error occurred. Please try again or return to the homepage.')</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Back to Homepage</a>
        </div>
    </div>
</body>
</html>

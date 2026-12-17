<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('maintenance.title', [], 'en') }} | Safemax Indonesia</title>
    <style>
        * { box-sizing: border-box }
        body {
            margin: 0; min-height: 100vh; min-height: 100svh; display: grid; grid-template-columns: minmax(0, 1fr); place-items: center;
            padding: clamp(16px, 4vw, 48px); background: linear-gradient(130deg, #064880, #075da5 55%, #319fc9);
            font-family: 'Instrument Sans', system-ui, sans-serif; text-align: center;
        }
        main {
            width: min(100%, 900px); padding: clamp(28px, 5vh, 56px) 20px;
            background: white; border-radius: 24px; box-shadow: 0 20px 56px #00284c45;
        }
        strong {
            display: flex; align-items: center; justify-content: center; gap: 4px;
            color: #c91d25; font: bold 16px 'Times New Roman', serif; letter-spacing: -.025em;
        }
        h1 {
            color: #075da5; margin: 24px auto 12px; max-width: 18ch; text-wrap: balance;
            font-size: clamp(28px, 5vw, 52px); line-height: 1.09; letter-spacing: -.04em;
        }
        p { color: #454f5a; margin: auto; max-width: 46ch; line-height: 1.55; text-wrap: balance }
        .scene { display: block; width: min(100%, 540px, 75vh); margin: 24px auto 0 }
    </style>
</head>
<body>
    <main>
        <strong>
            <img src="data:image/webp;base64,{{ base64_encode(file_get_contents(public_path('images/safemax/emblem.webp'))) }}" width="40" height="40" alt="">
            SAFEMAX INDONESIA
        </strong>
        <h1>{{ __('maintenance.title', [], 'en') }}</h1>
        <p>{{ __('maintenance.message', [], 'en') }}</p>
        @include('errors.maintenance-illustration')
    </main>
</body>
</html>

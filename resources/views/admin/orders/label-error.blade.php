<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 40px; background: #faf9f6; color: #1c2420; }
        main { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #e3e8e3; border-radius: 12px; padding: 32px; }
        h1 { font-size: 20px; margin: 0 0 12px; }
        p { line-height: 1.6; margin: 8px 0; }
        dl { background: #f2f7f2; border-radius: 8px; padding: 16px; margin: 20px 0; }
        dt { font-size: 12px; color: #5b6660; }
        dd { margin: 2px 0 12px; font-family: ui-monospace, monospace; }
        a, button { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border-radius: 8px; font-size: 14px; text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #1c2420; cursor: pointer; }
    </style>
</head>
<body>
<main>
    <h1>{{ $heading }}</h1>
    <p>{{ $message }}</p>
    <dl>
        <dt>Nomor pesanan</dt>
        <dd>{{ $orderNumber }}</dd>
        @isset($orderNo)
            <dt>Nomor Komerce</dt>
            <dd>{{ $orderNo }}</dd>
        @endisset
    </dl>
    <p>
        <a href="javascript:window.history.back()">Kembali ke pesanan</a>
        <button type="button" onclick="window.location.reload()">Coba lagi</button>
    </p>
</main>
</body>
</html>

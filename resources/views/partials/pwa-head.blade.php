{{-- PWA: installable web app (Add to Home Screen) --}}
<link rel="manifest" href="{{ route('pwa.manifest') }}">
<meta name="theme-color" content="#3D8B4D">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Scrap Daddy">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="apple-touch-icon" href="{{ url('/pwa-icon/180.png') }}?v={{ !empty($site['logo']) ? md5($site['logo']) : 0 }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ url('/pwa-icon/192.png') }}?v={{ !empty($site['logo']) ? md5($site['logo']) : 0 }}">

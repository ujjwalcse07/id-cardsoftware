<?php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$logoFullUrl = $hostUrl . '/assets/img/logo.jpg';
$pageDesc = $metaDescription ?? 'Apna ID Software — Smart School & College ID Card Management, Live Camera Photo Capture, 40+ Templates, QR Verification & Instant PDF/Excel Export.';
$pageTitle = $metaTitle ?? 'Apna ID Software — Smart School & College ID Card Solution';
?>
<link rel="icon" type="image/jpeg" href="assets/img/logo.jpg">
<link rel="apple-touch-icon" href="assets/img/logo.jpg">
<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:image" content="<?= htmlspecialchars($logoFullUrl) ?>">
<meta property="og:url" content="<?= htmlspecialchars($hostUrl . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($logoFullUrl) ?>">

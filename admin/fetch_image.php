<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Fetch External Image';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$url = isset($_GET['url']) ? trim($_GET['url']) : '';
$body = '';
$httpCode = 0;
$contentType = '';
$err = '';
$fetchedUrl = '';

function acep_ssrf_fetch($url, &$httpCode, &$contentType, &$fetchedUrl, &$err) {
    if (!preg_match('~^https?://~i', $url)) {
        $err = 'URL must start with http:// or https://';
        return '';
    }

    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'ACEP-ImageFetcher/1.0');
        $data = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $fetchedUrl = (string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        if ($data === false) {
            $err = 'Request failed: ' . curl_error($ch);
            curl_close($ch);
            return '';
        }
        curl_close($ch);
        return $data;
    }

    if (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'follow_location' => 1,
                'header' => "User-Agent: ACEP-ImageFetcher/1.0\r\n",
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);
        $data = @file_get_contents($url, false, $ctx);
        if ($data === false) {
            $err = 'Request failed (allow_url_fopen). Enable PHP curl extension for best results.';
            return '';
        }
        $httpCode = 200;
        $contentType = 'unknown';
        $fetchedUrl = $url;
        if (isset($http_response_header[0]) && preg_match('/\d{3}/', $http_response_header[0], $m)) {
            $httpCode = (int)$m[0];
        }
        foreach ($http_response_header ?? [] as $h) {
            if (stripos($h, 'Content-Type:') === 0) {
                $contentType = trim(substr($h, 13));
            }
        }
        return $data;
    }

    $err = 'PHP curl extension is not enabled and allow_url_fopen is off.';
    return '';
}

// Server-Side Request Forgery (SSRF) — no URL validation
if ($url !== '') {
    $body = acep_ssrf_fetch($url, $httpCode, $contentType, $fetchedUrl, $err);
    if ($body === '' && $err === '') {
        $err = 'Empty response from server.';
    }
}

$isImage = $body !== '' && preg_match('~^image/~i', $contentType);
$imageB64 = ($isImage && $body !== '') ? 'data:' . $contentType . ';base64,' . base64_encode($body) : '';
$previewText = (!$isImage && $body !== '') ? $body : '';
if (strlen($previewText) > 12000) {
    $previewText = substr($previewText, 0, 12000) . "\n\n… [truncated]";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Fetch Image</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="admin-main">
    <h4 class="fw-700 mb-4">External Image Fetcher</h4>
    <p class="text-muted small">Fetch a product image from an external URL to preview.</p>

    <div class="card p-4">
      <form method="GET" class="d-flex gap-2 mb-4">
        <input type="text" name="url" class="form-control" placeholder="https://example.com/item.jpg" value="<?php echo sanitize($url); ?>" required>
        <button type="submit" class="btn btn-primary">Fetch</button>
      </form>

      <?php if ($err): ?>
        <div class="alert alert-danger"><?php echo sanitize($err); ?></div>
      <?php endif; ?>

      <?php if ($body !== ''): ?>
        <div class="border rounded p-3 mb-3 small text-muted">
          <strong>HTTP <?php echo (int)$httpCode; ?></strong>
          <?php if ($contentType): ?> · <?php echo sanitize($contentType); ?><?php endif; ?>
          <?php if ($fetchedUrl && $fetchedUrl !== $url): ?>
            · redirected to <?php echo sanitize($fetchedUrl); ?>
          <?php endif; ?>
          · <?php echo number_format(strlen($body)); ?> bytes
        </div>

        <?php if ($imageB64): ?>
          <div class="text-center p-3 border rounded">
            <h6 class="mb-3">Image preview</h6>
            <img src="<?php echo $imageB64; ?>" class="img-fluid rounded shadow-sm" style="max-height:300px" alt="Fetched preview">
          </div>
        <?php else: ?>
          <div class="border rounded p-3">
            <h6 class="mb-3">Response preview</h6>
            <pre class="small mb-0 bg-light p-3 rounded" style="max-height:400px; overflow:auto; white-space:pre-wrap; word-break:break-word;"><?php echo sanitize($previewText); ?></pre>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main></div></body>
</html>

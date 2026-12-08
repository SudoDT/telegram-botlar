<?php
header("Content-Type: application/json; charset=UTF-8");

$query = isset($_GET['query']) ? trim($_GET['query']) : null;
$lang  = isset($_GET['lang']) ? strtolower($_GET['lang']) : 'en';

$allowed_langs = ['en', 'uz', 'ru'];

if (!$query) {
    echo json_encode([
        "status" => "error",
        "message" => "Iltimos, 'query' parametrini yuboring. Masalan: ?query=Programming"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!in_array($lang, $allowed_langs)) {
    echo json_encode([
        "status" => "error",
        "message" => "Faqat quyidagi tillar qo‘llab-quvvatlanadi: en, uz, ru"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$api_url = "https://$lang.wikipedia.org/api/rest_v1/page/summary/" . urlencode($query);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "WikipediaInfoBot/1.0 (+https://yourdomain.com)");

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200 || !$response) {
    echo json_encode([
        "status" => "error",
        "message" => "Ma'lumot topilmadi yoki Wikipedia javob bermadi."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);

if (isset($data['type']) && $data['type'] === 'https://mediawiki.org/wiki/HyperSwitch/errors/not_found') {
    echo json_encode([
        "status" => "error",
        "message" => "Bu so‘rov bo‘yicha maqola topilmadi."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    "status" => "success",
    "title" => $data['title'] ?? '',
    "description" => $data['description'] ?? '',
    "extract" => $data['extract'] ?? '',
    "page_url" => $data['content_urls']['desktop']['page'] ?? '',
    "thumbnail" => $data['thumbnail']['source'] ?? null,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
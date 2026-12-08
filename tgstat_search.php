<?php
                // Forma yuborilishini boshqarish
$query = isset($_POST['query']) ? htmlspecialchars($_POST['query']) : 'Test';
$response_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($query)) {
    // cURL ni ishga tushirish
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://uz.tgstat.com/ru/channels/global-search');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['query' => $query]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest'
    ]);

    // cURL so'rovini bajarish
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Javobni qayta ishlash
    if ($http_code === 200 && $response) {
        $response_data = json_decode($response, true);
    } else {
        $response_data = ['status' => 'error', 'html' => ''];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telegram kanallarini qidirish</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-center mb-6">Telegram kanallarini qidirish</h1>

        <!-- Qidiruv Formasi -->
        <form method="POST" action="" class="mb-6">
            <div class="flex justify-center">
                <input type="text" name="query" value="<?php echo $query; ?>" placeholder="Qidiruv so'rovini kiriting" class="border rounded-l-lg p-2 w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-500 text-white rounded-r-lg p-2 hover:bg-blue-600">Qidirish</button>
            </div>
        </form>

        <!-- Natijalar Bo'limi -->
        <div id="results" class="space-y-4">
            <?php if (!empty($response_data) && $response_data['status'] === 'ok'): ?>
                <?php
                // DOMDocument yordamida HTML javobini tahlil qilish
                $doc = new DOMDocument();
                @$doc->loadHTML('<?xml encoding="UTF-8">' . $response_data['html']); 
                $items = $doc->getElementsByTagName('div');
                $results = [];

                foreach ($items as $item) {
                    if ($item->getAttribute('class') === 'dropdown-item notify-item px-2 py-0') {
                        $img = $item->getElementsByTagName('img')->item(0);
                        $imgSrc = $img ? $img->getAttribute('src') : 'https://via.placeholder.com/50';
                        $h5 = $item->getElementsByTagName('h5')->item(0);
                        $title = $h5 ? trim($h5->nodeValue) : 'Nomi yo\'q';
                        $small = $item->getElementsByTagName('small')->item(0);
                        $subscribers = $small ? trim($small->nodeValue) : 'Obunachilar yo\'q';
                        $links = $item->getElementsByTagName('a');
                        $channelLink = $links->item(1) ? $links->item(1)->getAttribute('href') : '#';
                        $statsLink = $links->item(0) ? $links->item(0)->getAttribute('href') : '#';

                        $results[] = [
                            'imgSrc' => $imgSrc,
                            'title' => $title,
                            'subscribers' => $subscribers,
                            'channelLink' => $channelLink,
                            'statsLink' => $statsLink
                        ];
                    }
                }

                // Natijalarni ko'rsatish
                foreach ($results as $result):
                ?>
                    <div class="bg-white rounded-lg shadow-md p-4 flex items-center space-x-4">
                        <a href="<?php echo htmlspecialchars($result['channelLink']); ?>" target="_blank">
                            <img src="<?php echo htmlspecialchars($result['imgSrc']); ?>" class="w-12 h-12 rounded-full object-cover" alt="Kanal Avatari" onerror="this.src='https://via.placeholder.com/50';">
                        </a>
                        <div class="flex-1 truncate">
                            <a href="<?php echo htmlspecialchars($result['channelLink']); ?>" target="_blank" class="text-lg font-medium text-gray-800 hover:text-blue-600 truncate">
                                <?php echo htmlspecialchars($result['title']); ?>
                            </a>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($result['subscribers']); ?></p>
                        </div>
                        <a href="<?php echo htmlspecialchars($result['statsLink']); ?>" target="_blank" class="text-green-500 hover:text-green-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2M9 19"></path>
                            </svg>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php elseif (!empty($response_data) && $response_data['status'] === 'error'): ?>
                <p class="text-red-500 text-center">API dan ma'lumotlarni olishda xatolik yuz berdi.</p>
            <?php else: ?>
                <p class="text-gray-500 text-center">Telegram kanallarini qidirish uchun so'rov kiriting.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
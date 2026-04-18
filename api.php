<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // للسماح بالطلبات المحلية

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url'])) {
    $videoUrl = $_POST['url'];

    // رابط مباشر بديل وأكثر استقراراً
    $apiUrl = "https://www.tikwm.com/api/?url=" . urlencode($videoUrl);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // ضروري جداً للوكالهوست
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/110.0.0.0 Safari/537.36");
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200) {
        $data = json_decode($response, true);
        if (isset($data['data']['play'])) {
            echo json_encode([
                'success' => true,
                'link' => "https://www.tikwm.com" . $data['data']['play'] 
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Video data not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Connection Error: ' . $httpCode]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No URL provided']);
}

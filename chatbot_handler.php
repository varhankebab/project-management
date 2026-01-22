<?php
include "db.php";
// load app config (provider, keys, model)
include "config.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);


$userMessage = $_POST['message'] ?? '';

if (!$userMessage) {
    echo "<div class=\"bot-error\">Pesan tidak boleh kosong</div>";
    return;
}

// AMBIL DATA TASK DARI DATABASE

$tasks = mysqli_query($conn, "SELECT title, status, deadline FROM tasks");

if (!$tasks) {
    echo "<div class=\"bot-error\">Error database: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
    return;
}

$taskList = "";
$taskCount = mysqli_num_rows($tasks);

if ($taskCount > 0) {
    while ($t = mysqli_fetch_assoc($tasks)) {
        $title = htmlspecialchars($t['title']);
        $status = htmlspecialchars($t['status']);
        $deadline = htmlspecialchars($t['deadline']);
        $taskList .= "- {$title} | Status: {$status} | Deadline: {$deadline}\n";
    }
} else {
    $taskList = "Tidak ada task saat ini.";
}

// BUAT PROMPT UNTUK GEMINI
$prompt = "Kamu adalah chatbot project management yang membantu user mengelola task mereka.\n\nBerikut data task yang ada saat ini:\n$taskList\n\nInstruksi:\n1. Jawab pertanyaan user dengan ramah dan informatif dalam bahasa Indonesia\n2. Jika user bertanya tentang task tertentu, berikan informasi lengkap\n3. Jika user minta ringkasan, berikan overview semua task\n4. Jika user bertanya hal di luar task management, tetap sopan dan arahkan kembali ke topik task\n5. Gunakan emoji yang sesuai untuk membuat respon lebih menarik\n\nPertanyaan user: $userMessage";

// Support multiple AI providers: groq, huggingface, or gemini
$provider = $ai_provider ?? 'groq';

if ($provider === 'groq') {
    // Use Groq API (OpenAI-compatible format)
    if (empty($groq_api_key)) {
        echo "<div class=\"bot-error\">Groq API key belum dikonfigurasi. Set `GROQ_API_KEY` di file `.env`.</div>";
        return;
    }

    $groqUrl = "https://api.groq.com/openai/v1/chat/completions";

    $groqPayload = [
        'model' => $groq_model,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Kamu adalah chatbot project management yang membantu user mengelola task mereka. Jawab dengan ramah dan informatif dalam bahasa Indonesia. Gunakan emoji yang sesuai.'
            ],
            [
                'role' => 'user',
                'content' => "Berikut data task yang ada saat ini:\n$taskList\n\nPertanyaan user: $userMessage"
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 1024
    ];

    $ch = curl_init($groqUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $groq_api_key
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($groqPayload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        echo "<div class=\"bot-error\">CURL Error (Groq): " . htmlspecialchars($err) . "</div>";
        return;
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode !== 200) {
        $errorMessage = $result['error']['message'] ?? json_encode($result);
        echo "<div class=\"bot-error\">Groq API Error (HTTP {$httpCode}): " . htmlspecialchars($errorMessage) . "</div>";
        return;
    }

    // OpenAI format response
    $botReply = $result['choices'][0]['message']['content'] ?? '';
    
    if (empty($botReply)) {
        echo "<div class=\"bot-error\">Tidak ada respon dari Groq API.</div>";
        return;
    }

    echo "<div class=\"bot-reply\">" . nl2br(htmlspecialchars($botReply)) . "</div>";

} elseif ($provider === 'huggingface') {
    // Use Hugging Face Inference API
    if (empty($hf_api_key)) {
        echo "<div class=\"bot-error\">Hugging Face API key belum dikonfigurasi. Set `HF_API_KEY` di file `.env`.</div>";
        return;
    }

    $hfModel = $hf_model ?: 'gpt2';
    $hfUrl = "https://api-inference.huggingface.co/models/{$hfModel}";

    $hfPayload = [
        'inputs' => $prompt,
        'parameters' => [
            'max_new_tokens' => 256,
            'temperature' => 0.7
        ]
    ];

    $ch = curl_init($hfUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $hf_api_key
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($hfPayload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        echo "<div class=\"bot-error\">CURL Error (HF): " . htmlspecialchars($err) . "</div>";
        return;
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode !== 200) {
        $msg = is_array($result) ? json_encode($result) : ($result ?? 'Unknown');
        echo "<div class=\"bot-error\">Hugging Face API Error (HTTP {$httpCode}): " . htmlspecialchars($msg) . "</div>";
        return;
    }

    // Typical HF output
    $botReply = '';
    if (isset($result[0]['generated_text'])) {
        $botReply = $result[0]['generated_text'];
    } elseif (isset($result[0]['generated_text'])) {
        $botReply = $result[0]['generated_text'];
    } elseif (is_string($result)) {
        $botReply = $result;
    } elseif (isset($result[0]['text'])) {
        $botReply = $result[0]['text'];
    } else {
        // Fallback: stringify result
        $botReply = json_encode($result);
    }

    echo "<div class=\"bot-reply\">" . nl2br(htmlspecialchars($botReply)) . "</div>";

} else {
    // Fallback to Gemini (existing behaviour)
    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024,
        ]
    ];

    $apiUrl = "https://generativelanguage.googleapis.com/v1/models/{$model}:generateContent?key={$apiKey}";

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        echo "<div class=\"bot-error\">CURL Error: " . htmlspecialchars($error) . "</div>";
        return;
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode !== 200) {
        $errorMessage = $result['error']['message'] ?? 'Unknown error';
        echo "<div class=\"bot-error\">API Error (HTTP {$httpCode}): " . htmlspecialchars($errorMessage) . "</div>";
        return;
    }

    $botReply = '';
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        $botReply = $result['candidates'][0]['content']['parts'][0]['text'];
    } elseif (isset($result['candidates'][0]['output'])) {
        $botReply = is_string($result['candidates'][0]['output']) ? $result['candidates'][0]['output'] : json_encode($result['candidates'][0]['output']);
    } elseif (isset($result['output'][0]['content'][0]['text'])) {
        $botReply = $result['output'][0]['content'][0]['text'];
    } else {
        echo "<div class=\"bot-error\">Format response tidak sesuai. Lihat console untuk detail.</div>";
        echo "<pre style='display:none;'>" . htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT)) . "</pre>";
        return;
    }

    echo "<div class=\"bot-reply\">" . nl2br(htmlspecialchars($botReply)) . "</div>";

}
?>

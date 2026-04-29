<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1_source = $_POST['q1_source'] ?? '';
    $q1_source_etc = $_POST['q1_source_etc'] ?? '';
    
    $q2_interests = isset($_POST['q2_interests']) ? implode(', ', $_POST['q2_interests']) : '';
    
    $q3_impression = $_POST['q3_impression'] ?? '';
    $q4_ease_of_use = $_POST['q4_ease_of_use'] ?? '';
    $q5_content = $_POST['q5_content'] ?? '';
    
    $q6_requests = isset($_POST['q6_requests']) ? implode(', ', $_POST['q6_requests']) : '';
    $q6_requests_etc = $_POST['q6_requests_etc'] ?? '';
    
    $q7_recommend = $_POST['q7_recommend'] ?? null;

    try {
        $sql = "INSERT INTO survey_responses (q1_source, q1_source_etc, q2_interests, q3_impression, q4_ease_of_use, q5_content, q6_requests, q6_requests_etc, q7_recommend) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$q1_source, $q1_source_etc, $q2_interests, $q3_impression, $q4_ease_of_use, $q5_content, $q6_requests, $q6_requests_etc, $q7_recommend]);
        
        $success = true;
    } catch (Exception $e) {
        $success = false;
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료 | POLL</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&family=Noto+Sans+KR:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', 'Noto Sans KR', sans-serif;
            background: #0f172a;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
        }
        .message {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            padding: 50px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 500px;
        }
        h1 { color: #6366f1; margin-bottom: 20px; }
        p { color: #94a3b8; font-size: 1.1rem; margin-bottom: 30px; }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(to right, #6366f1, #a855f7);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn:hover { transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="message">
        <?php if ($success): ?>
            <h1>제출해 주셔서 감사합니다!</h1>
            <p>여러분의 소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
            <a href="index.php" class="btn">돌아가기</a>
            <a href="results.php" class="btn" style="background: rgba(255,255,255,0.1); margin-left:10px;">결과 보기</a>
        <?php else: ?>
            <h1 style="color: #ef4444;">오류가 발생했습니다</h1>
            <p><?php echo $error; ?></p>
            <a href="index.php" class="btn">다시 시도하기</a>
        <?php endif; ?>
    </div>
</body>
</html>

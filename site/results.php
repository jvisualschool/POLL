<?php
require_once 'db_config.php';

try {
    // 1. Total Responses
    $total = $pdo->query("SELECT COUNT(*) FROM survey_responses")->fetchColumn();

    // 2. Average Recommendation Score (Q7)
    $avg_recommend = $pdo->query("SELECT AVG(q7_recommend) FROM survey_responses")->fetchColumn();

    // 3. Source Distribution (Q1)
    $q1_data = $pdo->query("SELECT q1_source as label, COUNT(*) as count FROM survey_responses GROUP BY q1_source ORDER BY count DESC")->fetchAll();

    // 4. Impression Distribution (Q3)
    $q3_data = $pdo->query("SELECT q3_impression as label, COUNT(*) as count FROM survey_responses GROUP BY q3_impression ORDER BY count DESC")->fetchAll();

    // 5. Ease of Use (Q4)
    $q4_data = $pdo->query("SELECT q4_ease_of_use as label, COUNT(*) as count FROM survey_responses GROUP BY q4_ease_of_use ORDER BY count DESC")->fetchAll();

    // 6. Interests (Q2 - Multiple Choice)
    $q2_raw = $pdo->query("SELECT q2_interests FROM survey_responses")->fetchAll(PDO::FETCH_COLUMN);
    $q2_counts = [];
    foreach ($q2_raw as $row) {
        if (empty($row)) continue;
        $items = explode(', ', $row);
        foreach ($items as $item) {
            $q2_counts[$item] = ($q2_counts[$item] ?? 0) + 1;
        }
    }
    arsort($q2_counts);

    // 7. Requests (Q6 - Multiple Choice)
    $q6_raw = $pdo->query("SELECT q6_requests FROM survey_responses")->fetchAll(PDO::FETCH_COLUMN);
    $q6_counts = [];
    foreach ($q6_raw as $row) {
        if (empty($row)) continue;
        $items = explode(', ', $row);
        foreach ($items as $item) {
            $q6_counts[$item] = ($q6_counts[$item] ?? 0) + 1;
        }
    }
    arsort($q6_counts);

    // 8. NPS Score Distribution (Q7)
    $q7_raw = $pdo->query("SELECT q7_recommend, COUNT(*) as count FROM survey_responses GROUP BY q7_recommend ORDER BY q7_recommend ASC")->fetchAll();
    $q7_dist = array_fill(0, 11, 0);
    foreach($q7_raw as $row) {
        $q7_dist[(int)$row['q7_recommend']] = (int)$row['count'];
    }

    // 9. Recent Comments
    $comments = $pdo->query("SELECT q5_content, submitted_at FROM survey_responses WHERE q5_content != '' ORDER BY submitted_at DESC LIMIT 10")->fetchAll();

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>상세 설문 분석 대시보드 | POLL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root[data-theme="dark"] {
            --primary: #3b82f6;
            --secondary: #64748b;
            --accent: #10b981;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.05);
            --chart-grid: rgba(255, 255, 255, 0.05);
        }

        :root[data-theme="light"] {
            --primary: #2563eb;
            --secondary: #475569;
            --accent: #059669;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --glass-border: rgba(0, 0, 0, 0.1);
            --chart-grid: rgba(0, 0, 0, 0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', 'Noto Sans KR', sans-serif;
            background: var(--bg);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
            color: var(--text);
            padding: 40px;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .refresh-btn {
            padding: 10px 20px;
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            color: var(--text);
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .refresh-btn:hover { 
            background: var(--primary); 
            color: white;
            border-color: transparent;
        }

        /* Top Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
        }

        .stat-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 1024px) {
            .charts-grid { grid-template-columns: 1fr; }
        }

        .chart-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 24px;
            min-height: 400px;
        }

        .chart-card h3 {
            font-size: 1.2rem;
            margin-bottom: 25px;
            color: var(--text);
            display: flex;
            align-items: center;
        }

        .chart-card h3::before {
            content: '';
            width: 4px;
            height: 18px;
            background: var(--primary);
            margin-right: 12px;
            border-radius: 2px;
        }

        canvas { width: 100% !important; height: auto !important; }
        .chart-container { position: relative; height: 300px; width: 100%; }

        /* Comments Section */
        .comments-section {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 40px;
            border-radius: 24px;
        }

        .comment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .comment-item {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 16px;
            border-left: 4px solid var(--secondary);
        }

        .comment-text { font-size: 0.95rem; line-height: 1.5; margin-bottom: 10px; }
        .comment-meta { font-size: 0.8rem; color: var(--text-muted); }

        .back-link:hover { color: white; }

        /* Theme Toggle Button */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            color: var(--text);
            padding: 12px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .theme-toggle:hover { transform: rotate(15deg) scale(1.1); }
        .theme-toggle svg { width: 24px; height: 24px; }
    </style>
</head>
<body>
    <button class="theme-toggle" id="themeToggle" title="테마 변경">
        <svg id="sunIcon" style="display:none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
        <svg id="moonIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
    </button>
    <div class="dashboard-container">
        <header>
            <h1>설문 결과 대시보드</h1>
            <div>
                <a href="index.php" class="refresh-btn">설문 페이지</a>
                <a href="javascript:location.reload();" class="refresh-btn">데이터 새로고침</a>
            </div>
        </header>

        <!-- Top Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value" style="color: var(--primary);"><?php echo $total; ?></div>
                <div class="stat-label">누적 응답수</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--accent);"><?php echo round($avg_recommend, 1); ?></div>
                <div class="stat-label">평균 추천 점수</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #10b981;"><?php echo count($comments); ?></div>
                <div class="stat-label">작성된 피드백</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: #f59e0b;"><?php echo round(($avg_recommend/10)*100); ?>%</div>
                <div class="stat-label">만족도 지수</div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="charts-grid">
            <!-- Q1: Source -->
            <div class="chart-card">
                <h3>방문 경로 분석</h3>
                <div class="chart-container">
                    <canvas id="chartQ1"></canvas>
                </div>
            </div>

            <!-- Q3: Impression -->
            <div class="chart-card">
                <h3>사이트 첫인상 평가</h3>
                <div class="chart-container">
                    <canvas id="chartQ3"></canvas>
                </div>
            </div>

            <!-- Q4: Ease of Use -->
            <div class="chart-card">
                <h3>정보 접근 용이성</h3>
                <div class="chart-container">
                    <canvas id="chartQ4"></canvas>
                </div>
            </div>

            <!-- Q7: Recommend Score Dist -->
            <div class="chart-card">
                <h3>추천 점수 분포 (0-10)</h3>
                <div class="chart-container">
                    <canvas id="chartQ7"></canvas>
                </div>
            </div>

            <!-- Q2: Interests -->
            <div class="chart-card">
                <h3>주요 관심사 (중복)</h3>
                <div class="chart-container">
                    <canvas id="chartQ2"></canvas>
                </div>
            </div>

            <!-- Q6: Requests -->
            <div class="chart-card">
                <h3>추가 희망 기능 (중복)</h3>
                <div class="chart-container">
                    <canvas id="chartQ6"></canvas>
                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="comments-section">
            <h3>최근 남겨주신 의견</h3>
            <div class="comment-grid">
                <?php if(empty($comments)): ?>
                    <p style="color: var(--text-muted);">아직 등록된 의견이 없습니다.</p>
                <?php else: ?>
                    <?php foreach($comments as $c): ?>
                    <div class="comment-item">
                        <div class="comment-text"><?php echo nl2br(htmlspecialchars($c['q5_content'])); ?></div>
                        <div class="comment-meta"><?php echo date('Y-m-d H:i', strtotime($c['submitted_at'])); ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <a href="index.php" class="back-link">← 설문 참여하기</a>
    </div>

    <script>
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Bars usually don't need legends if there's only one dataset
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.05)' }, 
                    ticks: { color: '#94a3b8', stepSize: 1 } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { color: '#94a3b8' } 
                }
            }
        };

        // Common chart colors (Trustworthy Palette)
        const trustColors = [
            '#3b82f6', // Blue
            '#60a5fa', // Light Blue
            '#1e40af', // Dark Blue
            '#94a3b8', // Slate
            '#475569', // Dark Slate
            '#10b981'  // Emerald (Subtle Accent)
        ];

        // 10. NEWS: Theme Switching Logic
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const html = document.documentElement;
        const charts = [];

        function updateCharts(theme) {
            const textColor = theme === 'light' ? '#0f172a' : '#94a3b8';
            const gridColor = theme === 'light' ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)';

            charts.forEach(chart => {
                if (chart.options.scales) {
                    if (chart.options.scales.x) {
                        chart.options.scales.x.ticks.color = textColor;
                        chart.options.scales.x.grid.color = gridColor;
                    }
                    if (chart.options.scales.y) {
                        chart.options.scales.y.ticks.color = textColor;
                        chart.options.scales.y.grid.color = gridColor;
                    }
                }
                if (chart.options.plugins.legend) {
                    chart.options.plugins.legend.labels.color = textColor;
                }
                chart.update();
            });
        }

        function setTheme(theme) {
            html.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            if (theme === 'light') {
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'block';
            } else {
                sunIcon.style.display = 'block';
                moonIcon.style.display = 'none';
            }
            updateCharts(theme);
        }

        const savedTheme = localStorage.getItem('theme') || 'dark';

        // Q1: Source Distribution (Bar)
        charts.push(new Chart(document.getElementById('chartQ1'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($q1_data, 'label')); ?>,
                datasets: [{
                    label: '응답 수',
                    data: <?php echo json_encode(array_column($q1_data, 'count')); ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        }));

        // Q3: Impression (Bar)
        charts.push(new Chart(document.getElementById('chartQ3'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($q3_data, 'label')); ?>,
                datasets: [{
                    label: '응답 수',
                    data: <?php echo json_encode(array_column($q3_data, 'count')); ?>,
                    backgroundColor: '#60a5fa',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        }));

        // Q4: Ease of Use (Horizontal Bar)
        charts.push(new Chart(document.getElementById('chartQ4'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($q4_data, 'label')); ?>,
                datasets: [{
                    label: '응답 수',
                    data: <?php echo json_encode(array_column($q4_data, 'count')); ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]
            },
            options: { 
                ...commonOptions, 
                indexAxis: 'y',
                scales: {
                    x: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: '#94a3b8', stepSize: 1 }
                    },
                    y: { 
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                }
            }
        }));

        // Q7: NPS Dist (Line)
        charts.push(new Chart(document.getElementById('chartQ7'), {
            type: 'line',
            data: {
                labels: Array.from({length: 11}, (_, i) => i),
                datasets: [{
                    label: '점수별 응답 수',
                    data: <?php echo json_encode($q7_dist); ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.2,
                    pointBackgroundColor: '#3b82f6',
                    pointRadius: 4
                }]
            },
            options: commonOptions
        }));

        // Q2: Interests (Bar)
        charts.push(new Chart(document.getElementById('chartQ2'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($q2_counts)); ?>,
                datasets: [{
                    label: '선택 수',
                    data: <?php echo json_encode(array_values($q2_counts)); ?>,
                    backgroundColor: '#64748b',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        }));

        // Q6: Requests (Bar)
        charts.push(new Chart(document.getElementById('chartQ6'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($q6_counts)); ?>,
                datasets: [{
                    label: '선택 수',
                    data: <?php echo json_encode(array_values($q6_counts)); ?>,
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }]
            },
            options: commonOptions
        }));

        // Initial Theme set after charts are pushed
        setTheme(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    </script>
</body>
</html>

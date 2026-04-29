<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백 | POLL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root[data-theme="dark"] {
            --primary: #6366f1;
            --secondary: #a855f7;
            --accent: #ec4899;
            --bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text: #f8fafc;
            --text-muted: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
            --input-bg: rgba(0, 0, 0, 0.2);
        }

        :root[data-theme="light"] {
            --primary: #4f46e5;
            --secondary: #9333ea;
            --accent: #db2777;
            --bg: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.8);
            --text: #0f172a;
            --text-muted: #64748b;
            --glass-border: rgba(0, 0, 0, 0.05);
            --input-bg: rgba(255, 255, 255, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', 'Noto Sans KR', sans-serif;
            background: var(--bg);
            background-image: 
                radial-gradient(circle at 0% 0%, var(--primary), transparent 40%),
                radial-gradient(circle at 100% 100%, var(--accent), transparent 40%);
            background-attachment: fixed;
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            transition: background 0.3s, color 0.3s;
        }

        /* Simplified background for light mode */
        :root[data-theme="light"] body {
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(236, 72, 153, 0.05) 0%, transparent 50%);
        }

        .container {
            max-width: 800px;
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 60px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        header {
            text-align: center;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(to right, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        header p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .survey-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid var(--glass-border);
        }

        .survey-section:last-child {
            border-bottom: none;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        h2::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 24px;
            background: var(--primary);
            margin-right: 15px;
            border-radius: 4px;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .option-item {
            position: relative;
        }

        .option-item input[type="radio"],
        .option-item input[type="checkbox"] {
            display: none;
        }

        .option-label {
            display: block;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
        }

        .option-label:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            border-color: var(--primary);
        }

        .option-item input:checked + .option-label {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: transparent;
            color: white;
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }

        .etc-input {
            width: 100%;
            margin-top: 10px;
            background: var(--input-bg);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            padding: 10px 15px;
            color: var(--text);
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s;
        }

        .etc-input:focus {
            border-color: var(--primary);
        }

        textarea {
            width: 100%;
            min-height: 120px;
            background: var(--input-bg);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 15px;
            color: var(--text);
            font-family: inherit;
            resize: vertical;
            outline: none;
            transition: border-color 0.3s;
        }

        textarea:focus {
            border-color: var(--primary);
        }

        .nps-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
        }

        .nps-item {
            flex: 1;
        }

        .nps-label {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 45px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 600;
        }

        .nps-item input:checked + .nps-label {
            background: var(--accent);
            color: white;
            border-color: transparent;
            transform: scale(1.1);
        }

        .nps-caption {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        button[type="submit"] {
            width: 100%;
            padding: 18px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.5);
            margin-top: 20px;
        }

        button[type="submit"]:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px -5px rgba(99, 102, 241, 0.6);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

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
            .container { padding: 30px 20px; }
            h1 { font-size: 1.8rem; }
            .nps-container { flex-wrap: wrap; }
            .nps-item { flex: 0 0 18%; }
        }
    </style>
</head>
<body>
    <button class="theme-toggle" id="themeToggle" title="테마 변경">
        <svg id="sunIcon" style="display:none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
        <svg id="moonIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
    </button>
    <div class="container">
        <header>
            <h1>홈페이지 방문 피드백</h1>
            <p>여러분의 소중한 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST">
            <!-- 1. 방문 경로 -->
            <div class="survey-section">
                <h2>1. 어떤 경로로 이 사이트를 방문하셨나요?</h2>
                <div class="options-grid">
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_1" value="검색 엔진" required>
                        <label class="option-label" for="q1_1">검색 엔진</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_2" value="SNS">
                        <label class="option-label" for="q1_2">SNS</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_3" value="지인 추천">
                        <label class="option-label" for="q1_3">지인 추천</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_4" value="포트폴리오/작품 링크">
                        <label class="option-label" for="q1_4">포트폴리오/작품 링크</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_5" value="우연히 발견">
                        <label class="option-label" for="q1_5">우연히 발견</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q1_source" id="q1_etc" value="기타">
                        <label class="option-label" for="q1_etc">기타</label>
                    </div>
                </div>
                <input type="text" name="q1_source_etc" class="etc-input" placeholder="기타 내용을 입력해주세요..." id="q1_etc_input" style="display:none;">
            </div>

            <!-- 2. 방문 목적 -->
            <div class="survey-section">
                <h2>2. 어떤 정보를 찾으러 오셨나요? (중복 가능)</h2>
                <div class="options-grid">
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_1" value="바이브 코딩 학습 자료">
                        <label class="option-label" for="q2_1">바이브 코딩 학습 자료</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_2" value="디자인/일러스트 작품">
                        <label class="option-label" for="q2_2">디자인/일러스트 작품</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_3" value="강의/워크샵 정보">
                        <label class="option-label" for="q2_3">강의/워크샵 정보</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_4" value="교수/전문가 프로필">
                        <label class="option-label" for="q2_4">교수/전문가 프로필</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_5" value="프로젝트 협업 문의">
                        <label class="option-label" for="q2_5">프로젝트 협업 문의</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q2_interests[]" id="q2_6" value="그냥 둘러보기">
                        <label class="option-label" for="q2_6">그냥 둘러보기</label>
                    </div>
                </div>
            </div>

            <!-- 3. 첫인상 -->
            <div class="survey-section">
                <h2>3. 사이트의 첫인상은 어떠셨나요?</h2>
                <div class="options-grid">
                    <div class="option-item">
                        <input type="radio" name="q3_impression" id="q3_1" value="매우 인상적이고 독창적" required>
                        <label class="option-label" for="q3_1">매우 인상적이고 독창적</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q3_impression" id="q3_2" value="깔끔하고 전문적">
                        <label class="option-label" for="q3_2">깔끔하고 전문적</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q3_impression" id="q3_3" value="평범하지만 무난함">
                        <label class="option-label" for="q3_3">평범하지만 무난함</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q3_impression" id="q3_4" value="약간 혼란스러움">
                        <label class="option-label" for="q3_4">약간 혼란스러움</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q3_impression" id="q3_5" value="개선이 많이 필요함">
                        <label class="option-label" for="q3_5">개선이 많이 필요함</label>
                    </div>
                </div>
            </div>

            <!-- 4. 정보 접근성 -->
            <div class="survey-section">
                <h2>4. 원하는 정보를 찾기 쉬웠나요?</h2>
                <div class="options-grid">
                    <div class="option-item">
                        <input type="radio" name="q4_ease_of_use" id="q4_1" value="매우 쉬웠다" required>
                        <label class="option-label" for="q4_1">매우 쉬웠다</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q4_ease_of_use" id="q4_2" value="쉬웠다">
                        <label class="option-label" for="q4_2">쉬웠다</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q4_ease_of_use" id="q4_3" value="보통이다">
                        <label class="option-label" for="q4_3">보통이다</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q4_ease_of_use" id="q4_4" value="어려웠다">
                        <label class="option-label" for="q4_4">어려웠다</label>
                    </div>
                    <div class="option-item">
                        <input type="radio" name="q4_ease_of_use" id="q4_5" value="찾지 못했다">
                        <label class="option-label" for="q4_5">찾지 못했다</label>
                    </div>
                </div>
            </div>

            <!-- 5. 유용한 콘텐츠 -->
            <div class="survey-section">
                <h2>5. 가장 인상 깊었거나 유용했던 콘텐츠는?</h2>
                <textarea name="q5_content" placeholder="예: 바이브 코딩 튜토리얼, 프로젝트 갤러리 등 구체적으로 적어주세요."></textarea>
            </div>

            <!-- 6. 추가 기능 제안 -->
            <div class="survey-section">
                <h2>6. 추가되었으면 하는 기능이나 콘텐츠는?</h2>
                <div class="options-grid">
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_1" value="온라인 코딩 에디터">
                        <label class="option-label" for="q6_1">온라인 코딩 에디터</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_2" value="강의 일정/신청 시스템">
                        <label class="option-label" for="q6_2">강의 일정/신청 시스템</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_3" value="커뮤니티/댓글 기능">
                        <label class="option-label" for="q6_3">커뮤니티/댓글 기능</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_4" value="작품 다운로드/공유 기능">
                        <label class="option-label" for="q6_4">작품 다운로드/공유 기능</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_5" value="뉴스레터 구독">
                        <label class="option-label" for="q6_5">뉴스레터 구독</label>
                    </div>
                    <div class="option-item">
                        <input type="checkbox" name="q6_requests[]" id="q6_etc" value="기타">
                        <label class="option-label" for="q6_etc">기타</label>
                    </div>
                </div>
                <input type="text" name="q6_requests_etc" class="etc-input" placeholder="기타 내용을 입력해주세요..." id="q6_etc_input" style="display:none;">
            </div>

            <!-- 7. 추천 의향 -->
            <div class="survey-section">
                <h2>7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</h2>
                <div class="nps-container">
                    <?php for($i=0; $i<=10; $i++): ?>
                    <div class="nps-item">
                        <input type="radio" name="q7_recommend" id="nps_<?php echo $i; ?>" value="<?php echo $i; ?>" required>
                        <label class="nps-label" for="nps_<?php echo $i; ?>"><?php echo $i; ?></label>
                    </div>
                    <?php endfor; ?>
                </div>
                <div class="nps-caption">
                    <span>절대 아니다 (0)</span>
                    <span>보통 (5)</span>
                    <span>적극 추천 (10)</span>
                </div>
            </div>

            <button type="submit">피드백 제출하기</button>
        </form>
    </div>

    <script>
        // Handle 기타 (ETC) inputs
        document.getElementById('q1_etc').addEventListener('change', function() {
            document.getElementById('q1_etc_input').style.display = this.checked ? 'block' : 'none';
        });
        document.querySelectorAll('input[name="q1_source"]').forEach(input => {
            input.addEventListener('change', function() {
                if(this.id !== 'q1_etc') document.getElementById('q1_etc_input').style.display = 'none';
            });
        });

        document.getElementById('q6_etc').addEventListener('change', function() {
            document.getElementById('q6_etc_input').style.display = this.checked ? 'block' : 'none';
        });
        // Theme Switching Logic
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const html = document.documentElement;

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
        }

        const savedTheme = localStorage.getItem('theme') || 'dark';
        setTheme(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    </script>
</body>
</html>

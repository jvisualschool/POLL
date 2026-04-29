import random
from datetime import datetime, timedelta

sources = ["검색 엔진", "SNS", "지인 추천", "포트폴리오/작품 링크", "우연히 발견", "기타"]
interests = ["바이브 코딩 학습 자료", "디자인/일러스트 작품", "강의/워크샵 정보", "교수/전문가 프로필", "프로젝트 협업 문의", "그냥 둘러보기"]
impressions = ["매우 인상적이고 독창적", "깔끔하고 전문적", "평범하지만 무난함", "약간 혼란스러움", "개선이 많이 필요함"]
ease_of_use = ["매우 쉬웠다", "쉬웠다", "보통이다", "어려웠다", "찾지 못했다"]
requests = ["온라인 코딩 에디터", "강의 일정/신청 시스템", "커뮤니티/댓글 기능", "작품 다운로드/공유 기능", "뉴스레터 구독", "기타"]

comments = [
    "바이브 코딩 튜토리얼이 초보자도 이해하기 쉽게 되어 있어서 정말 좋았습니다.",
    "디자인 포트폴리오가 너무 감각적이네요. 영감을 많이 받고 갑니다.",
    "강의 정보가 한눈에 들어와서 신청하기 편리할 것 같아요.",
    "교수님의 프로필이 인상적입니다. 협업하고 싶은 마음이 드네요.",
    "사이트 속도가 빨라서 좋습니다. 깔끔한 UI가 돋보이네요.",
    "코딩 학습 자료가 더 많아졌으면 좋겠습니다.",
    "일러스트 작품들이 독창적이어서 기억에 남습니다.",
    "뉴스레터 기능이 생기면 꼭 구독하고 싶어요.",
    "전반적으로 정돈된 느낌이지만, 모바일 메뉴가 조금 더 직관적이었으면 합니다.",
    "우연히 들어왔는데 유용한 정보가 많네요. 즐겨찾기 해두겠습니다.",
    "작품 다운로드 기능이 있으면 교육용으로 활용하기 좋을 것 같아요.",
    "댓글 기능이 생기면 다른 사용자들과 소통할 수 있어 좋을 것 같습니다.",
    "디자인과 코딩이 조화롭게 잘 어우러진 사이트네요.",
    "강의 일정이 업데이트되면 알림을 받을 수 있는 기능이 필요합니다.",
    "바이브 코딩이라는 컨셉이 아주 신선합니다.",
    "프로젝트 갤러리의 구성이 직관적이라 구경하기 좋았습니다.",
    "조금 더 다양한 예제 코드가 추가되면 완벽할 것 같아요.",
    "실무적인 내용이 많아서 취준생들에게 큰 도움이 될 것 같습니다.",
    "다크 모드 디자인이 아주 세련되게 잘 뽑혔네요.",
    "검색 기능이 조금 더 강화되면 원하는 정보를 찾기 쉬울 것 같습니다."
]

sql_statements = []
base_time = datetime.now() - timedelta(days=7)

for i in range(50):
    source = random.choice(sources)
    source_etc = "친구 블로그" if source == "기타" else ""
    
    interest_count = random.randint(1, 3)
    selected_interests = ", ".join(random.sample(interests, interest_count))
    
    impression = random.choices(impressions, weights=[40, 40, 10, 5, 5])[0]
    ease = random.choices(ease_of_use, weights=[40, 40, 10, 5, 5])[0]
    
    comment = random.choice(comments) if random.random() > 0.3 else ""
    
    request_count = random.randint(1, 2)
    selected_requests = ", ".join(random.sample(requests, request_count))
    request_etc = "다크모드 토글" if "기타" in selected_requests else ""
    
    # Generate scores based on impression
    if impression in ["매우 인상적이고 독창적", "깔끔하고 전문적"]:
        score = random.randint(8, 10)
    elif impression == "평범하지만 무난함":
        score = random.randint(6, 8)
    else:
        score = random.randint(0, 5)
        
    submitted_at = (base_time + timedelta(hours=i*3, minutes=random.randint(0, 59))).strftime('%Y-%m-%d %H:%M:%S')
    
    stmt = f"INSERT INTO survey_responses (q1_source, q1_source_etc, q2_interests, q3_impression, q4_ease_of_use, q5_content, q6_requests, q6_requests_etc, q7_recommend, submitted_at) VALUES ('{source}', '{source_etc}', '{selected_interests}', '{impression}', '{ease}', '{comment}', '{selected_requests}', '{request_etc}', {score}, '{submitted_at}');"
    sql_statements.append(stmt)

with open("/Users/jinhojung/Desktop/POLL/site/sample_data.sql", "w", encoding="utf-8") as f:
    f.write("USE POLL;\n")
    f.write("DELETE FROM survey_responses;\n") # Clean start
    for stmt in sql_statements:
        f.write(stmt + "\n")

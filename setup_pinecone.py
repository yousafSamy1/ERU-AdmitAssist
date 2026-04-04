"""
╔══════════════════════════════════════════════════════════════╗
║   ERU Admission Chatbot — Pinecone Index Setup & Data Load   ║
╚══════════════════════════════════════════════════════════════╝

HOW TO RUN:
  pip install sentence-transformers pinecone
  python setup_pinecone.py
"""

from pinecone import Pinecone, ServerlessSpec
from sentence_transformers import SentenceTransformer
import time

# ── Config ──────────────────────────────────────────────────────
PINECONE_API_KEY = "pcsk_6PGZNZ_KcE8nhNcaJTQQM8sMCUnVNQy8yJbK81D2Nj1kLKqbNBqFxUV5TPP76GMQu4CUYB"
INDEX_NAME       = "admission-chatbot"
DIMENSION        = 384   # all-MiniLM-L6-v2 output dimension
METRIC           = "cosine"

# ── Faculty Knowledge Base ───────────────────────────────────────
# Comprehensive data about ERU Faculty of Commerce & Business Administration
DOCUMENTS = [

    # ── General Info ──
    """
    Egyptian Russian University (ERU) was established in 2006 as a joint Egyptian-Russian academic cooperation.
    ERU is located in Badr City, Cairo, on the Suez Road.
    Address: Badr City - Cairo - Suez Road, Postal Code 11829.
    Phone: (+2) 28609114 / (+2) 28609115
    Fax: (+2) 02-2860-9117
    Mobile: 01050630681 / 01050630682 / 01050630683
    Email: admission@eru.edu.eg
    Website: www.eru.edu.eg
    """,

    """
    The Faculty of Commerce and Business Administration at ERU offers high-quality education
    combining Egyptian academic standards with international business knowledge.
    The faculty aims to produce graduates capable of competing in local and global markets.
    The faculty is accredited by the National Authority for Quality Assurance and Accreditation of Education (NAQAAE).
    """,

    # ── Departments ──
    """
    The Faculty of Commerce and Business Administration has four main departments (شعب):
    1. Business Administration (إدارة الأعمال)
    2. Accounting (المحاسبة)
    3. Economics (الاقتصاد)
    4. Management Information Systems - MIS (نظم المعلومات الإدارية)
    Students choose their department/major after completing the first year.
    """,

    """
    قسم إدارة الأعمال (Business Administration):
    يدرس الطالب في هذا القسم: إدارة التسويق، إدارة الموارد البشرية، الإدارة المالية، السلوك التنظيمي،
    إدارة الإنتاج والعمليات، ريادة الأعمال، والإدارة الاستراتيجية.
    مدة الدراسة: 4 سنوات.
    اللغة: اللغة الإنجليزية بشكل أساسي مع بعض المواد باللغة العربية.
    """,

    """
    قسم المحاسبة (Accounting):
    يدرس الطالب في هذا القسم: المحاسبة المالية، محاسبة التكاليف، المراجعة والمحاسبة الحكومية،
    تحليل القوائم المالية، الضرائب، والمحاسبة الدولية (IFRS).
    مدة الدراسة: 4 سنوات.
    يؤهل الخريج للعمل في مجال المحاسبة والمراجعة والمالية.
    """,

    """
    قسم الاقتصاد (Economics):
    يدرس الطالب في هذا القسم: الاقتصاد الكلي، الاقتصاد الجزئي، الاقتصاد الدولي، الاقتصاد النقدي،
    الاقتصاد القياسي، اقتصاديات التنمية، والتحليل الاقتصادي.
    مدة الدراسة: 4 سنوات.
    يؤهل الخريج للعمل في البنوك والهيئات الحكومية ومراكز البحث الاقتصادي.
    """,

    """
    قسم نظم المعلومات الإدارية - MIS (Management Information Systems):
    يجمع هذا القسم بين الأعمال والتكنولوجيا. يدرس الطالب: قواعد البيانات، تحليل الأنظمة،
    إدارة المشاريع التقنية، التجارة الإلكترونية، أمن المعلومات، وذكاء الأعمال (Business Intelligence).
    مدة الدراسة: 4 سنوات.
    يؤهل الخريج للعمل في مجال تكنولوجيا المعلومات والأعمال الرقمية.
    """,

    # ── Admission Requirements ──
    """
    Admission Requirements for the Faculty of Commerce and Business Administration at ERU:
    - Egyptian secondary school certificate (Thanaweya Amma) or its equivalent.
    - Minimum grade: varies by year; generally around 60-65% or more.
    - Scientific section (علمي) and Literary section (أدبي) students are both accepted.
    - Students from Al-Azhar section are also accepted.
    - International students with equivalent certificates may apply.
    - Students must pass an English language placement test upon enrollment.
    """,

    """
    شروط القبول في كلية التجارة وإدارة الأعمال بالجامعة المصرية الروسية:
    - شهادة الثانوية العامة المصرية أو ما يعادلها.
    - مجموع لا يقل عن 60-65% (يتغير كل عام حسب التنسيق).
    - يُقبل طلاب الشعبة العلمية والأدبية والأزهرية.
    - يُشترط اجتياز اختبار تحديد مستوى اللغة الإنجليزية.
    - يحق للطلاب الوافدين (الدوليين) التقدم بشهادات معادلة.
    """,

    # ── GPA & Grading ──
    """
    GPA Grading System at ERU Faculty of Commerce:
    - A+  = 4.0 GPA = 95-100%  = Excellent with Honors (امتياز مع مرتبة الشرف)
    - A   = 4.0 GPA = 90-94%   = Excellent (امتياز)
    - B+  = 3.5 GPA = 85-89%   = Very Good (جيد جداً)
    - B   = 3.0 GPA = 80-84%   = Good (جيد)
    - C+  = 2.5 GPA = 75-79%   = Above Average (فوق المتوسط)
    - C   = 2.0 GPA = 70-74%   = Average (مقبول)
    - D   = 1.0 GPA = 60-69%   = Pass (مقبول)
    - F   = 0.0 GPA = Below 60 = Fail (راسب)
    Minimum GPA to pass a course: 1.0 (D grade).
    """,

    """
    نظام المعدل التراكمي (GPA) في كلية التجارة وإدارة الأعمال:
    - للاستمرار في الدراسة: يجب ألا يقل المعدل التراكمي عن 1.0
    - للحصول على درجة الشرف (Honor): معدل 3.5 فأكثر
    - الفصل الأكاديمي: إذا حصل الطالب على معدل أقل من 1.0 لمدة فصلين متتاليين
    - كل مادة لها عدد من الساعات المعتمدة (Credit Hours) تتراوح بين 2 و 4 ساعات معتمدة
    """,

    # ── Credit Hours ──
    """
    Credit Hour System at ERU - Faculty of Commerce:
    - Total credit hours required for graduation: approximately 132-140 credit hours.
    - Each semester: students typically take 15-18 credit hours.
    - Duration: 4 years (8 semesters).
    - Students must complete all required courses plus elective courses.
    - Summer semester is available for retaking failed courses or accelerating graduation.
    """,

    # ── Fees ──
    """
    Tuition Fees for Faculty of Commerce and Business Administration at ERU:
    - Fees are paid per semester.
    - Egyptian students: approximately 20,000-30,000 EGP per year (subject to annual revision).
    - International students: fees are higher, contact the admissions office for exact figures.
    - Payment can be made in installments as approved by the university.
    - There are scholarships and tuition waivers available for distinguished students.
    Contact admissions office: admission@eru.edu.eg or call 01050630681
    """,

    """
    الرسوم الدراسية في كلية التجارة وإدارة الأعمال في الجامعة المصرية الروسية:
    - الرسوم تُدفع بالفصل الدراسي.
    - الطلاب المصريون: تتراوح الرسوم بين 20,000-30,000 جنيه في السنة تقريباً (تتغير سنوياً).
    - الطلاب الوافدون: الرسوم أعلى، يُرجى الاستفسار من إدارة القبول.
    - يمكن السداد بالتقسيط وفقاً للسياسة المعتمدة.
    - تتوفر منح دراسية للطلاب المتميزين ذوي المعدلات العالية.
    - للاستفسار: admission@eru.edu.eg أو 01050630681
    """,

    # ── Courses ──
    """
    Core Courses in Year 1 (First Year) - Faculty of Commerce ERU:
    - Principles of Management (مبادئ الإدارة)
    - Principles of Accounting (مبادئ المحاسبة)
    - Principles of Economics - Microeconomics (أساسيات الاقتصاد الجزئي)
    - Principles of Economics - Macroeconomics (أساسيات الاقتصاد الكلي)
    - Business Mathematics (رياضيات الأعمال)
    - Business English (لغة إنجليزية تجارية)
    - Introduction to Computer Science (مقدمة في علوم الحاسب)
    - Business Law (القانون التجاري)
    All first-year students take the same courses before choosing their major.
    """,

    """
    Core Courses in Year 2 (Second Year) - Faculty of Commerce ERU:
    - Financial Accounting (محاسبة مالية)
    - Marketing Principles (مبادئ التسويق)
    - Statistics for Business (إحصاء الأعمال)
    - Organizational Behavior (السلوك التنظيمي)
    - Managerial Economics (اقتصاديات الإدارة)
    - Human Resource Management (إدارة الموارد البشرية)
    - Financial Management (الإدارة المالية)
    - Research Methods (مناهج البحث)
    After Year 2, students specialize in their chosen department.
    """,

    """
    Elective Courses available in the Faculty of Commerce at ERU:
    - International Business
    - E-Commerce and Digital Marketing
    - Entrepreneurship and Innovation
    - Project Management
    - Business Ethics and Corporate Governance
    - Total Quality Management (TQM)
    - Supply Chain Management
    - Investment Analysis and Portfolio Management
    """,

    # ── Career Opportunities ──
    """
    Career Opportunities for Faculty of Commerce Graduates at ERU:
    - Business Administration graduates: Management roles, Marketing, HR, Operations in companies and organizations.
    - Accounting graduates: Accountant, Auditor, Financial Analyst, Tax Consultant in firms and government.
    - Economics graduates: Economic Analyst, Banking sector, Research centers, Ministry of Finance.
    - MIS graduates: IT Manager, Business Analyst, Data Analyst, ERP Consultant, Digital Transformation roles.
    ERU has partnerships with companies like Vodafone, KPMG, EY, PwC, and other major firms for internships.
    """,

    """
    فرص العمل لخريجي كلية التجارة وإدارة الأعمال بالجامعة المصرية الروسية:
    - خريجو إدارة الأعمال: مديرون، مسوقون، موارد بشرية، عمليات في الشركات والمؤسسات.
    - خريجو المحاسبة: محاسبون، مراجعون، محللون ماليون، مستشارون ضريبيون.
    - خريجو الاقتصاد: محللون اقتصاديون، قطاع بنكي، مراكز بحثية، وزارة المالية.
    - خريجو نظم المعلومات الإدارية: مدير تقنية معلومات، محلل أعمال، محلل بيانات، استشاري ERP.
    الجامعة المصرية الروسية لديها شراكات مع كبرى الشركات لتوفير فرص التدريب والتوظيف.
    """,

    # ── How to Apply ──
    """
    How to Apply to ERU Faculty of Commerce and Business Administration:
    Step 1: Visit the ERU website at www.eru.edu.eg or go to the admissions office in Badr City.
    Step 2: Fill out the online application form or get a physical form from the admissions office.
    Step 3: Submit required documents:
       - Original secondary school certificate and certified copies.
       - National ID card copy (or passport for international students).
       - 6 personal photos (white background).
       - Medical fitness certificate.
    Step 4: Pay the application fee.
    Step 5: Attend the English placement test.
    Step 6: Receive your acceptance letter and complete enrollment.
    """,

    """
    خطوات التقديم للالتحاق بكلية التجارة وإدارة الأعمال في الجامعة المصرية الروسية:
    الخطوة 1: زيارة الموقع الإلكتروني www.eru.edu.eg أو الحضور لمكتب القبول في مدينة بدر.
    الخطوة 2: تعبئة استمارة القبول إلكترونياً أو الحصول عليها من مكتب القبول.
    الخطوة 3: تقديم المستندات المطلوبة:
       - شهادة الثانوية العامة الأصلية وصور معتمدة منها.
       - صورة من بطاقة الهوية الوطنية (أو جواز سفر للطلاب الوافدين).
       - 6 صور شخصية على خلفية بيضاء.
       - شهادة لياقة طبية.
    الخطوة 4: سداد رسوم التقديم.
    الخطوة 5: اجتياز اختبار تحديد مستوى اللغة الإنجليزية.
    الخطوة 6: استلام خطاب القبول وإتمام إجراءات التسجيل.
    """,

    # ── Faculty Info ──
    """
    Faculty members and academic staff at ERU Faculty of Commerce:
    - The faculty has Egyptian professors and visiting international professors.
    - Academic staff hold PhDs from Egyptian and international universities.
    - Office hours: Sunday to Thursday, 9 AM to 4 PM.
    - Students can contact professors via the university email system.
    - The faculty provides academic advising services to help students choose courses and majors.
    """,

    """
    Academic Calendar at ERU:
    - First Semester (Fall): September/October to January.
    - Second Semester (Spring): February to June.
    - Summer Semester: July to August (optional, for retakes or acceleration).
    - Final exams are held at the end of each semester.
    - Mid-term exams are held in the middle of each semester.
    - Graduation ceremonies are typically held in July.
    """,

    """
    Student Services at ERU - Faculty of Commerce:
    - Library: well-equipped library with books, journals, and online databases.
    - Computer Labs: modern computer labs available for all students.
    - Student Activities: student unions, clubs, and cultural events.
    - Sports Facilities: football fields, basketball courts, and gym.
    - Cafeteria and restaurants on campus.
    - Transportation: ERU provides bus services from various Cairo locations.
    - Student accommodation may be available (contact admissions for details).
    """,

    """
    اختيار التخصص (الشعبة) في كلية التجارة وإدارة الأعمال:
    - يتم اختيار التخصص بعد الانتهاء من السنة الأولى.
    - يعتمد اختيار التخصص على رغبة الطالب ومعدله الدراسي.
    - التخصصات المتاحة: إدارة الأعمال، المحاسبة، الاقتصاد، ونظم المعلومات الإدارية (MIS).
    - للطلاب الراغبين في مجال الأعمال والتسويق: إدارة الأعمال.
    - للطلاب الراغبين في المالية والأرقام: المحاسبة.
    - للطلاب الراغبين في التحليل والبنوك: الاقتصاد.
    - للطلاب الراغبين في الجمع بين التكنولوجيا والأعمال: نظم المعلومات الإدارية.
    """,

    """
    Graduation Requirements at ERU Faculty of Commerce:
    - Complete all required credit hours (approximately 132-140 credit hours).
    - Minimum cumulative GPA of 1.0 to graduate.
    - Complete and pass the graduation project (senior project) in Year 4.
    - Complete required internship hours (practical training).
    - No pending failed courses.
    - Clear all financial dues with the university.
    The graduation ceremony is held once per year, typically in July.
    """,

    """
    مشروع التخرج (Graduation Project) في كلية التجارة وإدارة الأعمال:
    - مشروع التخرج إلزامي لجميع طلاب السنة الرابعة.
    - يتم العمل في مجموعات صغيرة (3-5 طلاب عادةً).
    - يتناول المشروع مشكلة حقيقية في مجال التخصص.
    - يتم تقييمه من قِبل لجنة أكاديمية.
    - يُعد المشروع جزءاً من متطلبات التخرج ويُحتسب في المعدل التراكمي.
    """,

    """
    International Exchange Programs at ERU:
    - ERU has partnerships with Russian universities for student exchange programs.
    - Students may have opportunities to study a semester in Russia.
    - Exchange programs are subject to academic performance requirements (typically GPA 3.0+).
    - Contact the International Affairs Office for more details.
    - The Egyptian-Russian partnership was the foundation of ERU's establishment in 2006.
    """,
]


def main():
    print("=" * 60)
    print("  ERU Pinecone Index Setup")
    print("=" * 60)

    # 1. Connect to Pinecone
    print("\n[1/4] Connecting to Pinecone...")
    pc = Pinecone(api_key=PINECONE_API_KEY)
    print("      [OK] Connected!")

    # 2. Check if index exists and delete it if dimensions are wrong
    existing_indexes = [idx.name for idx in pc.list_indexes()]
    if INDEX_NAME in existing_indexes:
        index_info = pc.describe_index(INDEX_NAME)
        if index_info.dimension != DIMENSION:
            print(f"Index '{INDEX_NAME}' exists with dimension {index_info.dimension}, but we need {DIMENSION}.")
            print("Deleting and recreating index to match the new light model...")
            pc.delete_index(INDEX_NAME)
            time.sleep(10) # wait for deletion
            existing_indexes = [idx.name for idx in pc.list_indexes()]

    # 3. Create index if it's missing (or just deleted)
    if INDEX_NAME not in existing_indexes:
        print(f"\n[2/4] Initializing Pinecone index '{INDEX_NAME}'...")
        pc.create_index(
            name=INDEX_NAME,
            dimension=DIMENSION,
            metric=METRIC,
            spec=ServerlessSpec(cloud="aws", region="us-east-1"),
        )
        # Wait for index to be ready
        print("      Waiting for index to be ready...")
        while not pc.describe_index(INDEX_NAME).status["ready"]:
            time.sleep(2)
        print("      [OK] Index created and ready!")

    index = pc.Index(INDEX_NAME)

    # 3. Load embedding model
    print("\n[3/4] Loading all-MiniLM-L6-v2 embedding model...")
    model = SentenceTransformer("sentence-transformers/all-MiniLM-L6-v2")
    print("      [OK] Model loaded!")

    # 4. Embed and upsert documents
    print(f"\n[4/4] Embedding and uploading {len(DOCUMENTS)} documents to Pinecone...")
    vectors = []
    for i, doc in enumerate(DOCUMENTS):
        text = doc.strip()
        embedding = model.encode(text).tolist()
        vectors.append({
            "id": f"doc-{i}",
            "values": embedding,
            "metadata": {"text": text}
        })
        print(f"      [{i+1}/{len(DOCUMENTS)}] Embedded chunk [OK]")

    # Upsert in batches of 10
    batch_size = 10
    for i in range(0, len(vectors), batch_size):
        batch = vectors[i:i+batch_size]
        index.upsert(vectors=batch)
    
    print(f"\n{'='*60}")
    print(f"  ✅ Done! {len(DOCUMENTS)} documents uploaded to Pinecone.")
    print(f"  Index: {INDEX_NAME}")
    print(f"  You can now run: uvicorn backend_api:app --host 0.0.0.0 --port 8001")
    print(f"{'='*60}\n")


if __name__ == "__main__":
    main()

# 🎓 ERU Smart Admission System — AI-Powered Chatbot

<div align="center">

![ERU](https://img.shields.io/badge/Egyptian_Russian_University-003366?style=for-the-badge&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3776AB?style=for-the-badge&logo=python&logoColor=white)
![FastAPI](https://img.shields.io/badge/FastAPI-005571?style=for-the-badge&logo=fastapi)
![Pinecone](https://img.shields.io/badge/Pinecone-000000?style=for-the-badge&logoColor=white)
![Groq](https://img.shields.io/badge/Groq_LLM-F55036?style=for-the-badge&logoColor=white)

**A full-stack digital admission management system with an AI-powered academic advisor chatbot**  
for the Faculty of Commerce and Business Administration — Egyptian Russian University (ERU)

</div>

---

## 📋 Table of Contents

- [About the Project](#-about-the-project)
- [Core Features](#-core-features)
- [System Architecture](#-system-architecture)
- [Technology Stack](#-technology-stack)
- [AI Chatbot — How It Works](#-ai-chatbot--how-it-works)
- [Database Schema](#-database-schema)
- [Module Breakdown](#-module-breakdown)
- [API Endpoints](#-api-endpoints)
- [Security](#-security)
- [Getting Started](#-getting-started)
- [Running the Project](#-running-the-project)
- [Project Structure](#-project-structure)
- [Knowledge Base](#-knowledge-base)
- [Screenshots](#-screenshots)
- [License](#-license)

---

## 🧠 About the Project

The **ERU Smart Admission System** is a production-ready, full-stack web application that completely digitizes the student admission pipeline at ERU's Faculty of Commerce and Business Administration. It eliminates paper-based processes, centralizes applicant data, and delivers an intelligent AI advisor chatbot capable of answering hundreds of student queries simultaneously — in **Arabic and English** — 24 hours a day, 7 days a week.

### The Problem It Solves

| # | Old Problem | New Solution |
|---|-------------|-------------|
| 1 | Paper-based applications, hard to track | Fully digital online application with real-time status |
| 2 | Staff overwhelmed with repetitive inquiries | AI chatbot handles queries instantly, 24/7 |
| 3 | Students don't know their application status | Live status tracking dashboard |
| 4 | Documents lost or damaged | Secure cloud document upload and storage |
| 5 | No multilingual support | AI responds in Arabic or English automatically |
| 6 | No centralized admin control | Full admin dashboard with accept/reject/message workflow |

---

## ✨ Core Features

### For Students
- ✅ Register & login with secure authentication
- ✅ **AI Admission Advisor Chatbot** — ask anything about the faculty
- ✅ Submit a full digital admission application
- ✅ Upload all required documents (photo, ID, certificates, etc.)
- ✅ Track application status in real time
- ✅ Receive admin feedback and messages
- ✅ Manage personal profile and photo

### For Admins
- ✅ Secure admin login (separate from student accounts)
- ✅ Dashboard with admission statistics overview
- ✅ View, filter, and manage all student applications
- ✅ Accept / Reject applications with custom messages
- ✅ Request payment confirmation & issue final acceptance
- ✅ Manage all registered student accounts
- ✅ Handle pre-admission inquiry requests (public form)
- ✅ Profile management and password change

### AI Chatbot
- ✅ **RAG (Retrieval-Augmented Generation)** architecture
- ✅ Powered by **BGE-M3** embedding model (1024 dimensions)
- ✅ **Pinecone** vector database for semantic search
- ✅ **Groq LLM** for natural language response generation
- ✅ Bilingual: Arabic 🇪🇬 + English 🇬🇧 (auto-detected)
- ✅ Covers 28 knowledge topics about ERU Faculty of Commerce
- ✅ Real-time connection status indicator
- ✅ Faculty contact info dynamically loaded from API

---

## 🏗️ System Architecture

The system runs as **two independent services**:

```
+----------------------------------------------------------+
|                     CLIENT LAYER                         |
|     Student Browser <-----------> Admin Browser          |
+---------------------------+------------------------------+
                            | HTTPS
+---------------------------v------------------------------+
|          LARAVEL WEB APP — Port 8000                     |
|              (PHP / Laravel 10)                          |
|                                                          |
|  +----------------+  +-------------+  +--------------+  |
|  | Student Portal |  | Admin Panel |  | Auth & RBAC  |  |
|  +----------------+  +-------------+  +--------------+  |
|  +------------------------------------------------+      |
|  | Application Form | Status Tracker | Documents  |      |
|  +------------------------------------------------+      |
+---------------------------+------------------------------+
                            | HTTP API Calls (CORS)
+---------------------------v------------------------------+
|          FASTAPI AI BACKEND — Port 8001                  |
|              (Python / Uvicorn / Async)                  |
|                                                          |
|  +-----------+   +-------------+   +---------------+    |
|  | BGE-M3    |   |  Pinecone   |   |   Groq LLM    |    |
|  | Embedding |   | Vector DB   |   | GPT-class AI  |    |
|  | (1024-dim)|   | (Top-5 RAG) |   | Answer Gen.   |    |
|  +-----------+   +-------------+   +---------------+    |
+---------------------------+------------------------------+
                            |
+---------------------------v------------------------------+
|                     DATA LAYER                           |
|  SQLite / MySQL (Relational) + Pinecone (Vector DB)      |
+----------------------------------------------------------+
```

### Key Architectural Decisions

| Decision | Rationale |
|----------|-----------|
| Separate Python API (port 8001) | Keeps AI logic isolated; Python ecosystem best for ML |
| RAG over fine-tuning | No need to retrain — just update the knowledge base |
| Pinecone Serverless | Auto-scales, no infra management, cloud-native |
| BGE-M3 embeddings | State-of-the-art multilingual model (Arabic + English) |
| Groq for LLM | Fastest inference available — sub-second response times |
| Laravel for web | Mature framework with excellent auth, ORM, and file handling |

---

## 🛠️ Technology Stack

### Web Application

| Layer | Technology | Version |
|-------|-----------|---------|
| Framework | Laravel | 10.x |
| Language | PHP | 8.2+ |
| Frontend | Bootstrap 5 + Vanilla JS | 5.3 |
| Templating | Blade (Laravel) | — |
| Icons | Feather Icons | 4.x |
| Auth | Laravel Custom Auth | — |
| ORM | Eloquent | — |
| File Handling | Laravel Storage | — |
| HTTP Client | Fetch API (JS) | Native |

### AI Backend

| Layer | Technology | Details |
|-------|-----------|---------|
| Framework | FastAPI | Async REST API |
| Runtime | Uvicorn (ASGI) | Port 8001 |
| Embedding | BAAI/bge-m3 | 1024-dim vectors, multilingual |
| Vector DB | Pinecone | Serverless, AWS us-east-1, cosine metric |
| LLM | Groq API | openai/gpt-oss-120b model |
| Validation | Pydantic v2 | Request/response models |
| CORS | FastAPI Middleware | Allow all origins (*) |

### Database

| Type | Technology | Usage |
|------|-----------|-------|
| Relational | SQLite (dev) / MySQL (prod) | Users, applications, requests |
| Vector | Pinecone (cloud) | Embedded knowledge chunks |

### Python Dependencies

```
fastapi
uvicorn
sentence-transformers    # BGE-M3
pinecone                 # Vector database
groq                     # LLM API client
pydantic                 # Data validation
```

### PHP Dependencies (composer.json key packages)

```
laravel/framework
laravel/sanctum
```

---

## 🤖 AI Chatbot — How It Works

### RAG Pipeline (Step by Step)

```
[Student types a question]
           |
           v
+------------------------+
| STEP 1: EMBED QUERY    |
| BGE-M3 converts the    |
| question into a 1024-  |
| dimensional vector     |
+----------+-------------+
           |
           v
+------------------------+
| STEP 2: VECTOR SEARCH  |
| Pinecone finds top-5   |
| most semantically      |
| similar knowledge      |
| chunks (cosine sim.)   |
+----------+-------------+
           |
           v
+------------------------+
| STEP 3: BUILD PROMPT   |
| Retrieved chunks are   |
| assembled into a       |
| structured prompt with |
| the student's question |
+----------+-------------+
           |
           v
+------------------------+
| STEP 4: LLM GENERATE   |
| Groq (GPT-class model) |
| generates a grounded,  |
| accurate answer based  |
| ONLY on the context    |
+----------+-------------+
           |
           v
[Answer returned in same language as question]
```

### System Prompt Rules (AI Guardrails)

The AI is constrained by a strict system prompt:

1. **Scope**: Only answers questions about the faculty, departments, GPA, fees, admission, courses.
2. **Greeting**: Responds warmly to greetings and asks how it can help.
3. **Off-topic**: Politely declines unrelated questions with an explanation.
4. **Grounded**: Uses **only** retrieved context — never invents information.
5. **Fallback**: Says *"I could not find this information in the faculty guide"* if no context is found.
6. **Major advice**: Asks about student interests before recommending a major.
7. **Bilingual**: **Automatically detects Arabic or English** and replies in the same language.
8. **Clean output**: Never reveals source numbers, metadata, or internal system info.

---

## 🗄️ Database Schema

### `users` table

```sql
CREATE TABLE users (
    id                  BIGINT PRIMARY KEY AUTO_INCREMENT,
    name                VARCHAR(255) NOT NULL,
    email               VARCHAR(255) UNIQUE NOT NULL,
    password            VARCHAR(255) NOT NULL,      -- bcrypt hashed
    role                ENUM('admin', 'student') DEFAULT 'student',
    photo               VARCHAR(255) NULL,
    email_verified_at   TIMESTAMP NULL,
    remember_token      VARCHAR(100) NULL,
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP
);
```

### `applications` table

```sql
CREATE TABLE applications (
    id                              BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id                         BIGINT FOREIGN KEY (users.id) ON DELETE CASCADE,

    -- Status & Admin
    status                          ENUM('pending','accepted','rejected','payment_pending','final_accepted') DEFAULT 'pending',
    admin_message                   TEXT NULL,

    -- Personal Information
    first_name                      VARCHAR(255) NOT NULL,
    middle_name                     VARCHAR(255) NULL,
    last_name                       VARCHAR(255) NOT NULL,
    dob                             DATE NOT NULL,
    gender                          ENUM('Male', 'Female') NOT NULL,
    nationality                     VARCHAR(255) NOT NULL,
    country_of_residence            VARCHAR(255) NOT NULL,
    city                            VARCHAR(255) NOT NULL,
    address                         TEXT NOT NULL,
    phone_number                    VARCHAR(255) NOT NULL,
    email_address                   VARCHAR(255) NOT NULL,
    emergency_contact_name          VARCHAR(255) NOT NULL,
    emergency_contact_phone         VARCHAR(255) NOT NULL,

    -- Identification
    national_id_number              VARCHAR(255) NULL,
    passport_number                 VARCHAR(255) NULL,
    passport_expiry_date            DATE NULL,
    country_of_passport_issue       VARCHAR(255) NULL,

    -- Academic Information
    high_school_name                VARCHAR(255) NOT NULL,
    high_school_country             VARCHAR(255) NOT NULL,
    high_school_graduation_year     YEAR NOT NULL,
    high_school_certificate_type    VARCHAR(255) NOT NULL,
    high_school_score               VARCHAR(255) NOT NULL,
    major_applied_for               VARCHAR(255) NOT NULL,
    preferred_faculty               VARCHAR(255) NOT NULL,

    -- Required Documents (file paths)
    personal_photo                  VARCHAR(255) NULL,
    national_id_front               VARCHAR(255) NULL,
    national_id_back                VARCHAR(255) NULL,
    birth_certificate               VARCHAR(255) NULL,
    high_school_certificate         VARCHAR(255) NULL,
    high_school_transcript          VARCHAR(255) NULL,

    -- International Student Documents
    passport_copy                   VARCHAR(255) NULL,
    student_visa                    VARCHAR(255) NULL,
    translated_high_school_certificate VARCHAR(255) NULL,
    certificate_equivalency         VARCHAR(255) NULL,

    -- Optional Documents
    english_language_certificate    VARCHAR(255) NULL,
    personal_statement              VARCHAR(255) NULL,
    recommendation_letter           VARCHAR(255) NULL,
    cv_resume                       VARCHAR(255) NULL,
    certificates_of_achievement     VARCHAR(255) NULL,
    extracurricular_activities_certificates VARCHAR(255) NULL,
    sports_certificates             VARCHAR(255) NULL,

    -- Medical & Military
    medical_check_report            VARCHAR(255) NULL,
    vaccination_record              VARCHAR(255) NULL,
    any_medical_conditions          TEXT NULL,
    military_status_document        VARCHAR(255) NULL,

    -- Payment
    payment_receipt                 VARCHAR(255) NULL,

    created_at                      TIMESTAMP,
    updated_at                      TIMESTAMP
);
```

### `admission_requests` table

```sql
CREATE TABLE admission_requests (
    id                  BIGINT PRIMARY KEY AUTO_INCREMENT,
    full_name           VARCHAR(255) NOT NULL,
    email               VARCHAR(255) UNIQUE NOT NULL,
    phone               VARCHAR(255) NOT NULL,
    high_school_grade   VARCHAR(255) NOT NULL,
    major_interest      VARCHAR(255) NOT NULL,
    message             TEXT NULL,
    status              ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP
);
```

### Entity Relationship Diagram

```
+-----------+           +------------------+
|   users   |           |   applications   |
+-----------+           +------------------+
| id (PK)   |----1:N--->| id (PK)          |
| name      |           | user_id (FK)     |
| email     |           | status           |
| password  |           | admin_message    |
| role      |           | personal info    |
| photo     |           | academic info    |
+-----------+           | documents (20+)  |
                        | payment_receipt  |
                        +------------------+

+----------------------+
|  admission_requests  |   (Independent — public form)
+----------------------+
| id (PK)              |
| full_name            |
| email                |
| phone                |
| high_school_grade    |
| major_interest       |
| message              |
| status               |
+----------------------+
```

---

## 📦 Module Breakdown

### Module 1 — Auth System

```
/login          → Student & Admin login page
/register       → New student registration
/logout         → Session termination
Middleware:     → auth (checks login)
                → role:admin (admin-only routes)
                → role:student (student-only routes)
```

### Module 2 — Student Portal

```
/student/dashboard       → AI Chatbot + contact info
/student/profile         → View & update profile
/student/application     → Submit admission application
/student/application/create  → Application form (multi-section)
/student/application/{id}    → View submitted application + status
```

### Module 3 — Admin Panel

```
/admin/dashboard             → Stats overview
/admin/applications          → All applications list
/admin/applications/{id}     → Application detail + action buttons
/admin/applications/{id}/accept    → Accept application
/admin/applications/{id}/reject    → Reject with message
/admin/applications/{id}/payment   → Request payment
/admin/applications/{id}/final     → Final acceptance
/admin/users                 → All student accounts
/admin/admission-requests    → Public inquiry requests
/admin/profile               → Admin profile management
/admin/change-password       → Secure password update
```

### Module 4 — Public Landing Page

```
/              → Public landing page (no login required)
               → Faculty overview, departments, admission highlights
               → Pre-admission inquiry form
               → Link to login / register
```

### Module 5 — AI Backend (FastAPI)

```
POST /chat     → Accept question, return AI answer
GET  /health   → Server health status (used by frontend indicator)
GET  /contact  → Return faculty contact information (JSON)
```

---

## 🔌 API Endpoints

### POST `/chat`

**Request:**
```json
{
  "message": "What are the admission requirements?"
}
```

**Response:**
```json
{
  "reply": "To apply to the Faculty of Commerce and Business Administration at ERU, you need a secondary school certificate (Thanaweya Amma) with a minimum grade of approximately 60-65%. Both scientific and literary sections are accepted..."
}
```

### GET `/health`

**Response:**
```json
{
  "status": "ok"
}
```

### GET `/contact`

**Response:**
```json
{
  "phone": ["(+2) 28609114", "(+2) 28609115"],
  "fax": "(+2) 02-2860-9117",
  "mobile": ["01050630681", "01050630682", "01050630683"],
  "address": "Badr City - Cairo - Suez Road",
  "address_ar": "مدينة بدر - القاهرة - طريق السويس",
  "postal_code": "11829"
}
```

---

## 🔐 Security

| Layer | Method |
|-------|--------|
| Password storage | bcrypt hashing (Laravel Hash) |
| Route protection | Laravel Auth middleware per role |
| CSRF protection | Laravel CSRF tokens on all forms |
| SQL injection | Eloquent ORM parameterized queries |
| File validation | MIME type + file size enforcement |
| Session security | HTTPOnly cookies, server-side sessions |
| API CORS | FastAPI CORSMiddleware (configurable) |
| Privilege escalation | Server-side role checks — no client trust |

---

## 🚀 Getting Started

### Prerequisites

- **PHP** 8.2+
- **Composer**
- **Node.js** + npm
- **Python** 3.10+
- **pip**

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/eru-admission-system.git
cd eru-admission-system
```

### 2. Install Laravel Dependencies

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database

```bash
# Edit .env — set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate
```

### 4. Install Python Dependencies

```bash
pip install fastapi uvicorn sentence-transformers pinecone groq
```

### 5. Setup Pinecone (First Time Only)

```bash
# This creates the index and uploads all knowledge data
python setup_pinecone.py
```

> ⚠️ **Run this only once.** After the index is created and data is uploaded, you don't need to run it again.

---

## ▶️ Running the Project

### Option A — One Command (Recommended)

```bash
php artisan dev
```

This single command starts **both** servers automatically:
- Laravel web app → `http://localhost:8000`
- Python AI API → `http://localhost:8001`

### Option B — Manual (Two Terminals)

**Terminal 1 — Python AI Backend:**
```bash
uvicorn backend_api:app --host 0.0.0.0 --port 8001
```

**Terminal 2 — Laravel Web App:**
```bash
php artisan serve
```

### Port Summary

| Service | Port | URL |
|---------|------|-----|
| Laravel (Web App) | 8000 | http://localhost:8000 |
| FastAPI (AI Backend) | 8001 | http://localhost:8001 |
| Pinecone | Cloud | AWS us-east-1 (serverless) |

---

## 📁 Project Structure

```
eru-admission-system/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── Dev.php              # Custom `php artisan dev` command
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/               # Admin controllers
│   │   │   └── Student/             # Student controllers
│   │   └── Middleware/              # Role-based middleware
│   └── Models/
│       ├── User.php                 # User model (admin + student)
│       ├── Application.php          # Admission application model
│       └── AdmissionRequest.php     # Public inquiry model
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_admission_requests_table.php
│   │   └── ..._create_applications_table.php
│   └── database.sqlite              # SQLite database (dev)
│
├── resources/
│   └── views/
│       ├── admin/                   # Admin Blade views
│       │   ├── admin_dashboard.blade.php
│       │   ├── admin_login.blade.php
│       │   ├── admission/           # Admission request management
│       │   ├── applications/        # Application management
│       │   └── users/               # User management
│       ├── student/                 # Student Blade views
│       │   ├── dashboard.blade.php  # AI Chatbot page
│       │   ├── profile.blade.php
│       │   └── application/         # Application form & view
│       ├── layouts/                 # Shared layouts
│       └── welcome.blade.php        # Public landing page
│
├── routes/
│   └── web.php                      # All application routes
│
├── backend_api.py                   # FastAPI AI server (Groq + Pinecone + BGE-M3)
├── setup_pinecone.py                # One-time Pinecone index setup script
├── serve.bat                        # Windows batch launcher (both servers)
└── .env                             # Environment variables
```

---

## 📚 Knowledge Base

The AI chatbot is trained on **28 knowledge chunks** stored in Pinecone, covering:

| Topic | Languages |
|-------|-----------|
| ERU general info (location, contact, history) | Arabic + English |
| Faculty overview & accreditation | English |
| Business Administration department | Arabic + English |
| Accounting department | Arabic + English |
| Economics department | Arabic + English |
| MIS (Management Information Systems) department | Arabic + English |
| Admission requirements (Egyptian students) | Arabic + English |
| Admission requirements (International students) | English |
| GPA & grading system (A+ to F scale) | Arabic + English |
| Credit hour system | English |
| Tuition fees & scholarships | Arabic + English |
| Year 1 core courses | English |
| Year 2 core courses | English |
| Elective courses | English |
| Career opportunities per department | Arabic + English |
| How to apply (step-by-step) | Arabic + English |
| Major selection guidance | Arabic |
| Graduation project requirements | Arabic |
| Graduation requirements | English |
| Academic calendar | English |
| Student services & facilities | English |
| International exchange programs | English |

> To update the knowledge base, edit the `DOCUMENTS` list in `setup_pinecone.py` and re-run it.

---

## 🔧 Environment Variables

Key variables in `.env`:

```env
APP_NAME="ERU Admission System"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

# For MySQL (production):
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=eru_admission
# DB_USERNAME=root
# DB_PASSWORD=
```

Python API keys are stored directly in `backend_api.py`:

```python
PINECONE_API_KEY = "your-pinecone-api-key"
GROQ_API_KEY     = "your-groq-api-key"
INDEX_NAME       = "admission-chatbot"
MODEL_NAME       = "openai/gpt-oss-120b"
```

---

## 📌 Application Status Flow

```
[Student Submits Application]
           |
           v
        PENDING
           |
     +-----+-----+
     |             |
  ACCEPTED       REJECTED
     |               (with admin message)
     v
PAYMENT_PENDING
     |
     v
FINAL_ACCEPTED
  (Enrolled)
```

---

## 🏫 About ERU

**Egyptian Russian University (ERU)**
- Founded: 2006 (Egyptian-Russian joint initiative)
- Location: Badr City, Cairo, Suez Road — Postal Code 11829
- Phone: (+2) 28609114 / 28609115
- Fax: (+2) 02-2860-9117
- Mobile: 01050630681 / 01050630682 / 01050630683
- Email: admission@eru.edu.eg
- Website: www.eru.edu.eg

**Faculty of Commerce and Business Administration — Available Departments:**
- 📊 Business Administration
- 📒 Accounting
- 📈 Economics
- 💻 Management Information Systems (MIS)

---

## 📄 License

This project was developed as a graduation project for the Faculty of Commerce and Business Administration, Egyptian Russian University. All rights reserved © 2026.

---

<div align="center">

Made with ❤️ for ERU — Faculty of Commerce and Business Administration

</div>

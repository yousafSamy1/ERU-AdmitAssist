# ══════════════════════════════════════════════════════════════
# Admission Chatbot — Backend API
# ══════════════════════════════════════════════════════════════
#
# HOW TO RUN:
#   1. pip install fastapi uvicorn sentence-transformers pinecone groq
#   2. uvicorn backend_api:app --host 0.0.0.0 --port 8001
#
# The API will be available at http://localhost:8001
# NOTE: Laravel runs on port 8000 — use 8001 to avoid conflict!
# ══════════════════════════════════════════════════════════════

import os
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from sentence_transformers import SentenceTransformer
from pinecone import Pinecone
from groq import Groq
from dotenv import load_dotenv

# Load local .env (if exists)
load_dotenv()

# ── API Keys & Config ──
PINECONE_API_KEY = os.getenv("PINECONE_API_KEY")
GROQ_API_KEY = os.getenv("GROQ_API_KEY")
INDEX_NAME = os.getenv("INDEX_NAME", "admission-chatbot")
MODEL_NAME = os.getenv("MODEL_NAME", "llama-3.3-70b-versatile")

# ══════════════════════════════════════════════════════════════
# Initialize
# ══════════════════════════════════════════════════════════════

app = FastAPI(title="Admission Chatbot API", version="1.0")

# Allow frontend from any origin
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# Load embedding model
print("Loading all-MiniLM-L6-v2 embedding model...", flush=True)
embedding_model = SentenceTransformer("sentence-transformers/all-MiniLM-L6-v2")
print("[OK] Embedding model loaded!", flush=True)

# Connect to Pinecone
print("Connecting to Pinecone...", flush=True)
pc = Pinecone(api_key=PINECONE_API_KEY)
index = pc.Index(INDEX_NAME)
print("[OK] Connected to Pinecone!", flush=True)

# Configure Groq
groq_client = Groq(api_key=GROQ_API_KEY)
print(f"[OK] Groq configured with model: {MODEL_NAME}", flush=True)

# ══════════════════════════════════════════════════════════════
# Health Check
# ══════════════════════════════════════════════════════════════

@app.get("/")
def root():
    return {
        "status": "online",
        "service": "ERU Admission AI Advisor",
        "version": "1.0",
        "endpoint": "/chat"
    }

# ══════════════════════════════════════════════════════════════
# Prompt
# ══════════════════════════════════════════════════════════════

PROMPT_TEMPLATE = """
You are an academic admission advisor for the Faculty of Commerce and Business Administration.

RULES:
1. ONLY answer questions related to the faculty, departments, majors, courses, admission, GPA.
2. If greeting, respond warmly and ask how you can help.
3. If NOT related to the faculty, say politely that you are specialized in admission advising only.
4. Use ONLY the context below. Do NOT make up information.
5. If not found in context, say: "I could not find this information in the faculty guide."
6. If asked about choosing a major, ask the student about their interests first.
7. Answer in the SAME LANGUAGE the student used (Arabic or English).
8. NEVER mention source numbers, page numbers, or metadata.

CONTEXT:
{context}

QUESTION:
{question}

ANSWER:
"""

# ══════════════════════════════════════════════════════════════
# Models
# ══════════════════════════════════════════════════════════════

class ChatRequest(BaseModel):
    message: str

class ChatResponse(BaseModel):
    reply: str

# ══════════════════════════════════════════════════════════════
# Endpoints
# ══════════════════════════════════════════════════════════════

@app.post("/chat", response_model=ChatResponse)
async def chat(req: ChatRequest):
    """Send a message and get a response from the admission advisor."""
    # 1. Embed the query
    query_vec = embedding_model.encode(req.message).tolist()

    # 2. Retrieve relevant chunks from Pinecone
    results = index.query(vector=query_vec, top_k=5, include_metadata=True)
    context = "\n\n".join([m["metadata"]["text"] for m in results["matches"]])

    # 3. Generate response with Groq
    prompt = PROMPT_TEMPLATE.format(context=context, question=req.message)
    chat_completion = groq_client.chat.completions.create(
        messages=[
            {
                "role": "user",
                "content": prompt
            }
        ],
        model=MODEL_NAME
    )

    return ChatResponse(reply=chat_completion.choices[0].message.content)


@app.get("/health")
async def health():
    """Health check endpoint."""
    return {"status": "ok"}


@app.get("/contact")
async def contact():
    """Returns faculty contact information."""
    return {
        "phone": ["(+2) 28609114", "(+2) 28609115"],
        "fax": "(+2) 02-2860-9117",
        "mobile": ["01050630681", "01050630682", "01050630683"],
        "address": "Badr City - Cairo - Suez Road",
        "address_ar": "مدينة بدر - القاهرة - طريق السويس",
        "postal_code": "11829"
    }

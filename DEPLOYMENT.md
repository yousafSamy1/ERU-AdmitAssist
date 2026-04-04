# ERU Admission AI - Deployment Guide 🚀

Follow these steps to deploy your Smart Admission System to the web so anyone with a link can try it.

## 1. Prepare for Backend Deployment (Python API)
The easiest way is to use **Render.com**.

1.  **GitHub Upload:** Push your code (everything in this folder) to a new private GitHub repository.
2.  **Create Render Web Service:**
    -   Log in to [Render](https://render.com/).
    -   Click **New +** and select **Web Service**.
    -   Connect your GitHub repository.
3.  **Configure Service:**
    -   **Name:** `eru-admission-api`
    -   **Runtime:** `Python 3`
    -   **Build Command:** `pip install -r requirements.txt`
    -   **Start Command:** `uvicorn backend_api:app --host 0.0.0.0 --port $PORT`
4.  **Environment Variables:**
    Go to the **Environment** tab in Render and add the following:
    -   `PINECONE_API_KEY`: *(Your Pinecone Key)*
    -   `GROQ_API_KEY`: *(Your Groq Key)*
    -   `INDEX_NAME`: `admission-chatbot`

Wait for it to deploy. Once done, you will get a URL like `https://eru-admission-api.onrender.com`.

---

## 2. Prepare for Frontend Deployment (Laravel)
Once your Backend API is running on Render, you need to tell Laravel where it is.

1.  **Update Laravel .env:**
    On your Laravel server (or local `.env` before pushing to production), update the `AI_BACKEND_URL`:
    ```env
    AI_BACKEND_URL=https://eru-admission-api.onrender.com
    ```
2.  **Deploy Laravel:**
    Deploy your Laravel project to a PHP hosting provider (like Hostinger, Namecheap, or even Render/Railway).

---

## 3. Important Notes ⚠️
-   **Cold Starts:** Render's free tier sleeps if not used. If the chatbot takes a few seconds to respond after a long break, it's just "waking up".
-   **CORS:** The Python backend is currently configured to allow all origins (`allow_origins=["*"]`), which is fine for now.
-   **Security:** Never commit your `.env` file to GitHub! Use the platform's Environment Variables dashboard instead.

---

**Now, anyone with the link to your Laravel site can talk to the Smart Advisor! ✨**

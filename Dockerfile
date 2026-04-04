FROM python:3.11-slim

WORKDIR /app

# Install dependencies
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy the backend API
COPY backend_api.py .

# Expose port 7860 (Hugging Face default)
EXPOSE 7860

# Run the API
CMD ["uvicorn", "backend_api:app", "--host", "0.0.0.0", "--port", "7860"]

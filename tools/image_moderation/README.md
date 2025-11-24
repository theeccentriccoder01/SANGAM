# Image Semantic Moderation (Optional)

A tiny local service that accepts a base64 image and returns category scores. Default heuristics are conservative and fast; no external APIs. Disabled by default in Laravel.

Quick start (Windows PowerShell)
1. python -m venv .venv; .\.venv\Scripts\Activate.ps1
2. pip install -r requirements.txt
3. uvicorn app:app --host 127.0.0.1 --port 5058
4. In Laravel `config/moderation.php`, set:
   'semantic_image' => [
      'enabled' => true,
      'endpoint' => 'http://127.0.0.1:5058/analyze',
   ]

API
- POST /analyze
  Body: { "image_base64": "...", "mime": "image/jpeg" }
  Response: { "scores": { "nsfw": 0.1, "violence": 0.0 }, "reasons": [], "version": "0.1.0" }

Notes
- This is best-effort and free. You can replace the scorer() function with a small local model if you wish.

# Semantic Moderation Microservice (Optional)

This is an optional local microservice to add lightweight semantic moderation signals to your existing keyword/pattern-based moderation. It's disabled by default; your app continues to work without it.

What it does
- Accepts POST /analyze with JSON { "text": "..." }
- Returns a JSON with category scores in [0,1], and short reasons
- Categories: profanity, sexual, self_harm, violence, harassment, hate, illegal, scam
- Conservative, fast heuristics (normalize, phrase matching, simple embeddings if installed); no external APIs

Quick start (Windows PowerShell)
1. Create/activate a Python 3.10+ venv:
   python -m venv .venv; .\.venv\Scripts\Activate.ps1
2. Install deps:
   pip install -r requirements.txt
3. Run the server:
   uvicorn app:app --host 127.0.0.1 --port 5057
4. Enable in Laravel config/moderation.php:
   'semantic' => [
       'enabled' => true,
       'endpoint' => 'http://127.0.0.1:5057/analyze',
       'timeout_ms' => 800,
       'thresholds' => [ 'reject' => 0.85, 'review' => 0.60 ],
   ]

API
- POST /analyze
  Request: { "text": "string" }
  Response: {
    "scores": { "profanity": 0.92, ... },
    "reasons": ["matched profanity: f**k"],
    "version": "0.1.0"
  }

Notes
- Timeouts are short by design; failures gracefully fall back to rule-based moderation.
- You can tune phrases and weights in app.py.
- If you want stronger semantics, replace the scorer() with a small local model (e.g., sentence-transformers) and update requirements.

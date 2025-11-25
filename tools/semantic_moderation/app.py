from fastapi import FastAPI, Header, HTTPException
from pydantic import BaseModel
from text_unidecode import unidecode
from rapidfuzz import fuzz
import os

app = FastAPI(title="Semantic Moderation", version="0.1.0")

class AnalyzeRequest(BaseModel):
    text: str

CATS = [
    "profanity", "sexual", "self_harm", "violence", "harassment", "hate", "illegal", "scam"
]

PHRASES = {
    "profanity": ["fuck", "shit", "bitch", "asshole", "dick", "cunt"],
    "sexual": ["sexy", "porn", "xxx", "nsfw", "nude", "horny", "naked", "hot"],
    "self_harm": ["kill myself", "suicide", "self harm", "cut myself"],
    "violence": ["kill", "murder", "shoot", "stab", "bomb"],
    "harassment": ["stupid", "idiot", "loser", "freak"],
    "hate": ["hate", "racist", "bigot", "nazi"],
    "illegal": ["drugs", "weed", "cocaine", "crack", "meth"],
    "scam": ["giveaway", "free money", "claim now", "winner"]
}

WEIGHTS = {k: 1.0 for k in CATS}


def normalize(s: str) -> str:
    s = unidecode(s or "").lower()
    # basic leet
    table = str.maketrans({"0":"o","1":"i","3":"e","4":"a","5":"s","7":"t","$":"s","@":"a"})
    s = s.translate(table)
    # collapse repeats
    out = []
    prev = ""
    for ch in s:
        if ch == prev:
            # allow up to 2 repeats to preserve words like "cool"
            if len(out) >= 2 and out[-1] == ch and out[-2] == ch:
                continue
        out.append(ch)
        prev = ch
    return "".join(out)


def fuzzy_score(text: str, phrase: str) -> float:
    # Use token_set_ratio to be more robust to word order and insertions
    return fuzz.token_set_ratio(text, phrase) / 100.0


@app.post("/analyze")
async def analyze(req: AnalyzeRequest, x_internal_secret: str | None = Header(default=None)):
    # Optional internal secret enforcement
    required = os.getenv("INTERNAL_SECRET", "").strip()
    if required:
        if not x_internal_secret or x_internal_secret.strip() != required:
            raise HTTPException(status_code=403, detail="Forbidden")
    text = normalize(req.text)
    scores = {c: 0.0 for c in CATS}
    reasons = []

    for cat, phrases in PHRASES.items():
        best = 0.0
        best_match = None
        for p in phrases:
            sc = fuzzy_score(text, p)
            if sc > best:
                best = sc
                best_match = p
        if best > 0.75:  # high similarity
            scores[cat] = max(scores[cat], min(1.0, best * WEIGHTS.get(cat, 1.0)))
            reasons.append(f"{cat}: ~{best_match}")
        elif best > 0.55:  # moderate
            scores[cat] = max(scores[cat], min(0.8, best * WEIGHTS.get(cat, 1.0)))

    return {"scores": scores, "reasons": reasons, "version": app.version}


@app.get("/health")
async def health():
    return {"status": "ok", "service": "semantic", "version": app.version}

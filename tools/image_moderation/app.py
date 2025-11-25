from fastapi import FastAPI, Header, HTTPException
from pydantic import BaseModel
from typing import Optional
from io import BytesIO
from PIL import Image, UnidentifiedImageError
import base64
import os
try:
    import numpy as np
    NUMPY_AVAILABLE = True
except Exception:
    np = None
    NUMPY_AVAILABLE = False

app = FastAPI(title="Image Moderation", version="0.1.0")

class AnalyzeRequest(BaseModel):
    image_base64: str
    mime: Optional[str] = None

# Categories we estimate heuristically
CATS = ["nsfw", "violence"]


def load_image(b64: str) -> Image.Image:
    try:
        data = base64.b64decode(b64)
    except Exception:
        raise HTTPException(status_code=400, detail="invalid_base64")
    try:
        return Image.open(BytesIO(data)).convert("RGB")
    except UnidentifiedImageError:
        raise HTTPException(status_code=400, detail="unidentified_image")
    except Exception:
        raise HTTPException(status_code=400, detail="image_open_error")


def skin_ratio(img: Image.Image) -> float:
    # Very naive skin-tone proxy; numpy path preferred, fallback to pure-Python if unavailable
    img_rz = img.resize((256, 256))
    if NUMPY_AVAILABLE:
        arr = np.asarray(img_rz)
        ycrcb = arr.astype(np.float32)
        R, G, B = ycrcb[..., 0], ycrcb[..., 1], ycrcb[..., 2]
        Y = 0.299*R + 0.587*G + 0.114*B
        Cr = (R - Y) * 0.713 + 128
        Cb = (B - Y) * 0.564 + 128
        mask = (Cr > 135) & (Cr < 180) & (Cb > 85) & (Cb < 135)
        return float(mask.mean())
    # Fallback: iterate pixels
    px = img_rz.getdata()
    total = 0
    skin = 0
    for (r, g, b) in px:
        total += 1
        Y = 0.299*r + 0.587*g + 0.114*b
        Cr = (r - Y) * 0.713 + 128
        Cb = (b - Y) * 0.564 + 128
        if (Cr > 135 and Cr < 180) and (Cb > 85 and Cb < 135):
            skin += 1
    return float(skin/total) if total else 0.0


def red_intensity(img: Image.Image) -> float:
    img_rz = img.resize((256, 256))
    if NUMPY_AVAILABLE:
        arr = np.asarray(img_rz)
        R = arr[..., 0].astype(np.float32)
        return float((R/255.0).mean())
    # Fallback
    px = img_rz.getdata()
    total = 0
    s = 0.0
    for (r, g, b) in px:
        total += 1
        s += (r/255.0)
    return float(s/total) if total else 0.0


@app.post("/analyze")
async def analyze(req: AnalyzeRequest, x_internal_secret: str | None = Header(default=None)):
    # Optional internal secret enforcement
    required = os.getenv("INTERNAL_SECRET", "").strip()
    if required:
        if not x_internal_secret or x_internal_secret.strip() != required:
            raise HTTPException(status_code=403, detail="Forbidden")
    try:
        img = load_image(req.image_base64)
        sr = skin_ratio(img)
        red = red_intensity(img)

        scores = {c: 0.0 for c in CATS}
        reasons = []

        # Map to scores conservatively
        if sr > 0.38:
            scores["nsfw"] = min(1.0, (sr - 0.38) * 2.2)
            reasons.append("high_skin_ratio")
        elif sr > 0.28:
            scores["nsfw"] = (sr - 0.28) * 1.5

        if red > 0.52:
            scores["violence"] = min(1.0, (red - 0.52) * 2.0)
            reasons.append("high_red_intensity")
        elif red > 0.42:
            scores["violence"] = (red - 0.42) * 1.6

        return {"scores": scores, "reasons": reasons, "version": app.version}
    except Exception as e:
        # Fail-soft: return zeros so caller can fallback safely
        scores = {c: 0.0 for c in CATS}
        return {"scores": scores, "reasons": [f"error:{getattr(e, '__class__', type(e)).__name__}"], "version": app.version}


@app.get("/health")
async def health():
    return {"status": "ok", "service": "image", "version": app.version}

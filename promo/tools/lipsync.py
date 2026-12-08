import cv2, numpy as np, json, sys, os, math
from PIL import Image, ImageDraw
D = os.path.dirname(os.path.abspath(__file__))
FPS = 30; N = 125 * FPS
CROP = (100, 40, 720, 1010)  # x0,y0,x1,y1 inside src frames (760x1060)
OUT = (640, 1001)

# ---------------- eyes / anchor ----------------
def eyes(im):
    b, g, r = [im[..., i].astype(int) for i in range(3)]
    reg = np.zeros(b.shape, bool); reg[180:360, 180:600] = True
    dark = reg & ((r + g + b) < 110) & (abs(r - g) < 25)
    white = (r > 215) & (g > 215) & (b > 215)
    n, lab, st, cen = cv2.connectedComponentsWithStats(dark.astype(np.uint8), 8)
    wd = cv2.dilate(white.astype(np.uint8), np.ones((9, 9), np.uint8))
    c = []
    for i in range(1, n):
        x, y, w, h, a = st[i]
        if 25 <= a <= 500 and w < 32 and h < 32:
            ring = wd[max(0, y - 3):y + h + 3, max(0, x - 3):x + w + 3].mean()
            if ring > 0.25: c.append((a, cen[i][0], cen[i][1]))
    if len(c) < 2: return None
    c.sort(reverse=True); c = c[:3]
    best = None
    for i in range(len(c)):
        for j in range(i + 1, len(c)):
            (a1, x1, y1), (a2, x2, y2) = c[i], c[j]
            dx = abs(x1 - x2)
            if 45 < dx < 110 and abs(y1 - y2) < 18:
                if best is None or a1 + a2 > best[0]: best = (a1 + a2, (x1, y1), (x2, y2))
    if not best: return None
    p, q = sorted([best[1], best[2]])
    return p, q

def track():
    from multiprocessing import Pool
    with Pool(4) as pool:
        res = pool.map(_eye_job, range(1, 3151), chunksize=40)
    arr = np.array([[np.nan] * 4 if r is None else [r[0][0], r[0][1], r[1][0], r[1][1]] for r in res])
    # fill gaps (blinks) by interpolation, then light smoothing
    for k in range(4):
        v = arr[:, k]; ok = ~np.isnan(v); idx = np.arange(len(v))
        v[~ok] = np.interp(idx[~ok], idx[ok], v[ok])
        arr[:, k] = v
    # reject outliers vs median of neighbours
    from scipy.ndimage import median_filter
    arr = median_filter(arr, size=(3, 1), mode='nearest')
    np.save(os.path.join(D, 'eyes.npy'), arr)
    print('missing', int(sum(r is None for r in res)), 'of', len(res))

def _eye_job(i):
    return eyes(cv2.imread(os.path.join(D, f'src/{i:05d}.png')))

# ---------------- audio -> visemes ----------------
def visemes(path):
    import subprocess
    raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', path, '-ac', '1', '-ar', '48000', '-f', 'f32le', '-'], capture_output=True).stdout
    x = np.frombuffer(raw, np.float32); sr = 48000; W = 2048
    win = np.hanning(W); fr = np.fft.rfftfreq(W, 1 / sr)
    def band(m, a, b): return m[(fr >= a) & (fr < b)].sum() + 1e-12
    feats = []
    for k in range(N):
        c = int((k / FPS + 0.045) * sr)  # mouth leads audio by ~45 ms
        seg = x[max(0, c - W // 2): c + W // 2]
        if len(seg) < W: seg = np.pad(seg, (0, W - len(seg)))
        sp = np.abs(np.fft.rfft(seg * win)); p = sp ** 2
        e = band(p, 80, 4000); hf = band(p, 4000, 11000) / (band(p, 80, 11000))
        lg = np.log(sp + 1e-9); cep = np.fft.irfft(lg); cep[30:-30] = 0; env = np.fft.rfft(cep).real[:len(fr)]
        def pk(a, b):
            m = (fr >= a) & (fr < b); return fr[m][np.argmax(env[m])]
        feats.append((e, hf, pk(250, 950), pk(1000, 2700)))
    f = np.array(feats); db = 10 * np.log10(f[:, 0] / f[:, 0].max())
    loud = np.clip((db + 40) / 26, 0, 1)
    F1 = np.clip((f[:, 2] - 300) / 450, 0, 1)
    o = loud * (0.5 + 0.5 * F1)
    s = np.clip((f[:, 3] - 1450) / 650, -1, 1)
    teeth = ((f[:, 1] > 0.35) & (db > -40)).astype(float)
    o = np.where(teeth > 0, np.minimum(np.maximum(o, 0.16), 0.3), o)
    # attack/release smoothing
    so = np.zeros(N); ss = np.zeros(N); st = np.zeros(N); a = b = c = 0
    for k in range(N):
        a += (o[k] - a) * (0.65 if o[k] > a else 0.42); so[k] = a
        b += (s[k] - b) * 0.35; ss[k] = b
        c += (teeth[k] - c) * 0.5; st[k] = c
    so[so < 0.09] = 0
    return so, ss, st

# ---------------- mouth drawing ----------------
SK = 4
def bez(p0, p1, p2, p3, n=24):
    t = np.linspace(0, 1, n)[:, None]
    return ((1 - t) ** 3) * p0 + 3 * ((1 - t) ** 2) * t * p1 + 3 * (1 - t) * t * t * p2 + t ** 3 * p3

def mouth(d, o, s, te, ang):
    P = int(d * 1.4) * SK; cx = cy = P / 2
    u = d * SK
    w = u * (0.5 + 0.2 * o + 0.14 * max(s, 0) - 0.18 * max(-s, 0) * (0.4 + o))
    h = u * (0.035 + 0.4 * o * (1 + 0.3 * max(-s, 0)))
    lift = u * 0.035 * (1 - 0.6 * max(-s, 0))
    img = Image.new('RGBA', (P, P), (0, 0, 0, 0)); dr = ImageDraw.Draw(img)
    line = (74, 35, 22, 255); lw = max(2, int(u * 0.036))
    if o < 0.12:
        pts = bez(np.array([cx - w / 2, cy - lift]), np.array([cx - w / 4, cy + u * .05]), np.array([cx + w / 4, cy + u * .05]), np.array([cx + w / 2, cy - lift]))
        dr.line([tuple(p) for p in pts], fill=line, width=lw, joint='curve')
        for p in (pts[0], pts[-1]): dr.ellipse([p[0] - lw / 2, p[1] - lw / 2, p[0] + lw / 2, p[1] + lw / 2], fill=line)
    else:
        rnd = max(-s, 0); kx = 0.5 - 0.18 * rnd
        L = np.array([cx - w / 2, cy - lift]); R = np.array([cx + w / 2, cy - lift])
        top = bez(L, np.array([cx - w * kx * .55, cy - h * (.22 + .3 * rnd)]), np.array([cx + w * kx * .55, cy - h * (.22 + .3 * rnd)]), R)
        bot = bez(R, np.array([cx + w * kx * .75, cy + h * 1.05]), np.array([cx - w * kx * .75, cy + h * 1.05]), L)
        poly = [tuple(p) for p in np.vstack([top, bot])]
        mask = Image.new('L', (P, P), 0); ImageDraw.Draw(mask).polygon(poly, fill=255)
        inner = Image.new('RGBA', (P, P), (92, 24, 26, 255)); di = ImageDraw.Draw(inner)
        di.ellipse([cx - w * .3, cy + h * .45, cx + w * .3, cy + h * 1.15], fill=(224, 112, 112, 255))
        if te > 0.3 or (o > 0.25 and rnd < 0.6):
            th = min(h * 0.32, u * 0.09) if te < .3 else h * 0.55
            di.rectangle([0, 0, P, cy - h * .08 + th], fill=(250, 250, 246, 255))
        img.paste(inner, (0, 0), mask)
        dr.line(poly + [poly[0]], fill=line, width=lw, joint='curve')
    img = img.rotate(-ang, resample=Image.BICUBIC, center=(cx, cy))
    return img.resize((P // SK, P // SK), Image.LANCZOS)

# ---------------- per-frame compose ----------------
def compose(k, E, V, out):
    si = min(3150, int(k * 25 / FPS) + 1)
    im = cv2.imread(os.path.join(D, f'src/{si:05d}.png'))
    compose_img(im, E[si - 1] * 2, V[0][k], V[1][k], V[2][k]).save(out, compress_level=1)

def compose_img(im, E2, o, s, te):
    im = cv2.resize(im, None, fx=2, fy=2, interpolation=cv2.INTER_LANCZOS4).astype(np.float32)
    b, g, r = im[..., 0], im[..., 1], im[..., 2]
    gd = g - np.maximum(r, b)
    a = 1 - np.clip((gd - 18) / 60, 0, 1)
    # crisp, vector-like matte
    a = cv2.GaussianBlur(a, (5, 5), 1.2)
    a = np.clip((a - 0.55) * 3.2 + 0.5, 0, 1)
    a = cv2.GaussianBlur(cv2.erode(a, np.ones((5, 5), np.uint8)), (3, 3), 0.8)
    # replace the compression fringe with colour from inside the shape
    inner = cv2.erode((a > 0.99).astype(np.uint8), np.ones((15, 15), np.uint8)).astype(np.float32)
    num = cv2.GaussianBlur(im * inner[..., None], (0, 0), 5); den = cv2.GaussianBlur(inner, (0, 0), 5)[..., None]
    fill = num / np.maximum(den, 1e-4)
    band = ((a > 0) & (inner < 1) & (den[..., 0] > 0.02)).astype(np.float32)[..., None]
    im = im * (1 - band) + fill * band
    im = cv2.bilateralFilter(im, 7, 28, 4)
    bl = cv2.GaussianBlur(im, (0, 0), 1.6); im = np.clip(im + (im - bl) * 0.6, 0, 255)
    x1, y1, x2, y2 = E2; mx, my = (x1 + x2) / 2, (y1 + y2) / 2; d = math.hypot(x2 - x1, y2 - y1)
    ang = math.degrees(math.atan2(y2 - y1, x2 - x1))
    ax, ay = mx - math.sin(math.radians(ang)) * d * 0.86, my + math.cos(math.radians(ang)) * d * 0.86
    # erase original mouth: non-skin, non-green pixels near the anchor
    X0, X1, Y0, Y1 = int(ax - d * .62), int(ax + d * .62), int(ay - d * .26), int(ay + d * .4)
    pr = im[Y0:Y1, X0:X1]; pa = a[Y0:Y1, X0:X1]
    ring = np.concatenate([pr[0], pr[:, 0], pr[:, -1]]); ra = np.concatenate([pa[0], pa[:, 0], pa[:, -1]])
    skin = np.median(ring[ra > .9], axis=0) if (ra > .9).sum() > 5 else np.array([180, 210, 245.])
    diff = np.abs(pr - skin).sum(2)
    m = ((diff > 38) & (pa > .5)).astype(np.uint8)
    yy, xx = np.mgrid[Y0:Y1, X0:X1]; ell = (((xx - ax) / (d * .6)) ** 2 + ((yy - ay) / (d * .36)) ** 2) < 1
    m = cv2.dilate(m * ell.astype(np.uint8), np.ones((5, 5), np.uint8)).astype(np.float32)
    m = cv2.GaussianBlur(m, (5, 5), 1.2)[..., None]
    im[Y0:Y1, X0:X1] = pr * (1 - m) + skin * m
    rgba = np.dstack([im[..., 2], im[..., 1], im[..., 0], a * 255]).clip(0, 255).astype(np.uint8)
    base = Image.fromarray(rgba, 'RGBA')
    mo = mouth(d, o, s, te, ang)
    base.alpha_composite(mo, (int(round(ax - mo.width / 2)), int(round(ay - mo.height / 2))))
    return base.crop(tuple(c * 2 for c in CROP)).resize(OUT, Image.LANCZOS).transpose(Image.FLIP_LEFT_RIGHT)

def render(ks, outdir):
    E = np.load(os.path.join(D, 'eyes.npy')); V = np.load(os.path.join(D, 'vis.npy'))
    os.makedirs(outdir, exist_ok=True)
    for k in ks: compose(k, E, V, os.path.join(outdir, f'p{k:05d}.png'))

def _rjob(a): render(range(a[0], a[1]), a[2])

if __name__ == '__main__':
    cmd = sys.argv[1]
    if cmd == 'track': track()
    elif cmd == 'vis':
        V = np.array(visemes(sys.argv[2])); np.save(os.path.join(D, 'vis.npy'), V); print(V.shape, V.mean(1))
    elif cmd == 'test': render([int(x) for x in sys.argv[3:]], sys.argv[2])
    elif cmd == 'all':
        from multiprocessing import Pool
        out = sys.argv[2]; ch = [(i, min(N, i + 100), out) for i in range(0, N, 100)]
        with Pool(4) as p: p.map(_rjob, ch)

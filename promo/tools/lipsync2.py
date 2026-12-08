"""Presenter v2: gestures timed to on-screen text, mouth aligned to the transcript letters."""
import cv2, numpy as np, json, os, sys, math, subprocess
from PIL import Image
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import lipsync as L
D = os.path.dirname(os.path.abspath(__file__))
FPS = 30; N = 125 * FPS; SRC_FPS = 25; NSRC = 6056

# ---------------------------------------------------------------- eyes for all source frames
def track_all():
    from multiprocessing import Pool
    with Pool(4) as p:
        res = p.map(_ej, range(1, NSRC + 1), chunksize=50)
    arr = np.array([[np.nan] * 4 if r is None else [r[0][0], r[0][1], r[1][0], r[1][1]] for r in res])
    idx = np.arange(len(arr))
    for k in range(4):
        v = arr[:, k]; ok = ~np.isnan(v); v[~ok] = np.interp(idx[~ok], idx[ok], v[ok])
    from scipy.ndimage import median_filter
    np.save(os.path.join(D, 'eyes_all.npy'), median_filter(arr, size=(3, 1), mode='nearest'))
    print('missing', sum(r is None for r in res))

def _ej(i): return L.eyes(cv2.imread(os.path.join(D, f'all/{i:05d}.png')))

# ---------------------------------------------------------------- gesture schedule
EVENTS = [2.48, 7.43, 9.2, 14.06, 16.1, 20.3, 22.11, 25.3, 29.3, 31.9, 33.6, 35.1, 37.59, 41.5, 45.66, 48.6, 51.86, 55.2,
          58.83, 61.54, 63.65, 66.2, 68.94, 70.86, 73.2, 75.72, 77.5, 80.0, 82.75, 84.61, 87.6, 90.88, 93.1, 96.0,
          99.21, 101.35, 103.9, 106.54, 108.36, 111.0, 114.1, 116.14, 118.2]
END = 119.8; LEAD = 0.55

def schedule():
    C = json.load(open(os.path.join(D, 'clips.json')))
    F = np.load(os.path.join(D, 'feat.npy')); xmin, xmax = F[:, 0], F[:, 1]
    Nn = (xmin > 270) & (xmax < 560)
    for c in C['g']:
        a0, b0 = c['a'], c['b']
        while a0 > 0 and c['a'] - a0 < 8 and Nn[a0 - 1]: a0 -= 1
        while b0 < NSRC - 1 and b0 - c['b'] < 8 and Nn[b0 + 1]: b0 += 1
        c['a'], c['b'] = a0, b0; c['len'] = (b0 - a0 + 1) / SRC_FPS
    G = sorted(C['g'], key=lambda c: -c['T']); R = C['r']
    long_g = [c for c in G if c['len'] > 2.0]; short_g = [c for c in G if c['len'] <= 2.0]
    segs = []  # (t0, t1, kind, src_a, src_b, pingpong)
    cur = 0.0; gi = si = ri = 0
    ev = [e for e in EVENTS if e < END]
    PRI = {2.48, 7.43, 14.06, 20.3, 25.3, 29.3, 31.9, 33.6, 35.1, 37.59, 45.66, 51.86, 58.83, 61.54, 68.94, 75.72, 82.75, 90.88, 99.21, 106.54, 114.1}
    for n, e in enumerate(ev):
        s = e - LEAD
        if s < cur + 0.05:
            if e in PRI and segs and segs[-1][2] == 'g' and s > segs[-1][0] + 1.2:
                a0, b0, _, c0 = segs.pop(); cur = a0
                segs.append((a0, s, 'g', c0)); cur = s   # compress previous gesture
            else: continue
        nxtp = min([x - LEAD for x in ev[n + 1:] if x in PRI] + [END])
        nxt = min([x - LEAD for x in ev[n + 1:]] + [END])
        if e not in PRI and nxtp - s < 2.2: continue
        gap = nxtp - s if e in PRI else nxt - s
        gap = min(gap, nxt - s) if (nxt - s) >= 1.8 else gap
        if gap >= 2.4: c = long_g[gi % len(long_g)]; gi += 1; sp = max(1.0, c['len'] / gap) if gap < c['len'] else 1.0
        elif gap >= 1.7: c = long_g[gi % len(long_g)]; gi += 1; sp = c['len'] / gap
        elif gap >= 1.1: c = short_g[si % len(short_g)]; si += 1; sp = max(1.0, c['len'] / gap)
        else: continue
        if s > cur: segs.append((cur, s, 'rest', R[ri % len(R)])); ri += 3
        dur = c['len'] / sp
        segs.append((s, s + dur, 'g', c)); cur = s + dur
    segs.append((cur, 125.0, 'rest', R[ri % len(R)]))
    # map output frames -> source frame index (0-based)
    out = []
    for k in range(N):
        t = k / FPS
        for (a, b, kind, c) in segs:
            if a <= t < b or (b >= 125 and t >= a): break
        u = t - a
        if kind == 'g':
            sp = (c['len']) / (b - a)
            fi = c['a'] + min(c['b'] - c['a'], int(round(u * sp * SRC_FPS)))
        else:
            ln = c['b'] - c['a']; q = int(round(u * SRC_FPS * 0.9)); per = 2 * ln if ln > 0 else 1
            q %= per; fi = c['a'] + (q if q <= ln else per - q)
        out.append((fi, a))
    # cross-fades of 4 frames at each segment join
    starts = sorted(set(a for (a, *_ ) in segs))
    plan = []
    for k in range(N):
        fi, a = out[k]
        kj = int(round(a * FPS))
        w = (k - kj + 1) / 5 if 0 < k - kj + 1 < 5 and kj > 0 else 1
        prev = out[kj - 1][0] if (w < 1 and kj > 0) else None
        plan.append((fi, prev, w))
    json.dump(dict(plan=plan, segs=[(a, b, kind) for a, b, kind, c in segs]), open(os.path.join(D, 'plan.json'), 'w'))
    print(len(segs), 'segments;', sum(1 for s in segs if s[2] == 'g'), 'gestures')
    return plan

# ---------------------------------------------------------------- text-aligned visemes
CLOSED = set('بمپ'); LAB = set('ف'); SIB = set('سشصزثذجضظ'); DENT = set('تطدنلر'); BACK = set('كقغخحعهءأإؤئ')
def units(text):
    U = []  # (open, spread, teeth, weight)
    letters = [c for c in text if 'ء' <= c <= 'ي' or c == ' ']
    for i, c in enumerate(letters):
        nx = letters[i + 1] if i + 1 < len(letters) else ' '
        if c == ' ': continue
        if c in 'اآى': U.append((0.9, 0.15, 0, 1.4)); continue
        if c == 'ة': U.append((0.5, 0.1, 0, 0.8)); continue
        if c == 'و':
            U.append((0.42, -1, 0, 1.3) if (i > 0 and letters[i - 1] != ' ') else (0.22, -1, 0, 0.8)); continue
        if c == 'ي':
            U.append((0.32, 0.9, 1, 1.2) if (i > 0 and letters[i - 1] != ' ') else (0.25, 0.7, 1, 0.8)); continue
        if c in CLOSED: U.append((0.0, 0.0, 0, 0.7))
        elif c in LAB: U.append((0.08, 0.1, 1, 0.7))
        elif c in SIB: U.append((0.17, 0.45, 1, 0.8))
        elif c in DENT: U.append((0.3, 0.25, 0, 0.6))
        else: U.append((0.42, 0.0, 0, 0.6))
        if nx not in 'اآىويةا ' and nx != ' ':
            U.append((0.58, 0.05, 0, 0.6))  # implicit short vowel
    return U

def visemes_text():
    raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', '/home/user/masjidtv-home/promo/audio.mp3', '-ac', '1', '-ar', '48000', '-f', 'f32le', '-'], capture_output=True).stdout
    x = np.frombuffer(raw, np.float32); sr = 48000; W = 1600
    loud = np.zeros(N)
    for k in range(N):
        c = int((k / FPS + 0.04) * sr); seg = x[max(0, c - W): c + W]
        loud[k] = np.sqrt((seg ** 2).mean() + 1e-12) if len(seg) else 0
    db = 20 * np.log10(loud / loud.max() + 1e-9); lo = np.clip((db + 40) / 26, 0, 1)
    segs = json.load(open('/home/user/masjidtv-home/promo/transcript.json'))
    o = np.zeros(N); s = np.zeros(N); te = np.zeros(N); closed = np.zeros(N, bool)
    for sg in segs:
        k0, k1 = max(0, int((sg['s'] - 0.04) * FPS)), min(N, int((sg['e'] + 0.02) * FPS))
        U = units(sg['t']); n = k1 - k0; m = len(U)
        if n < 2 or m == 0: continue
        uo = np.array([u[0] for u in U]); w = np.array([u[3] for u in U]); cw = np.concatenate([[0], np.cumsum(w)]) / w.sum()
        a = lo[k0:k1]
        # energy-weighted time warp: louder frames carry more of the utterance
        cum = np.cumsum(0.25 + a); cum = (cum - cum[0]) / max(cum[-1] - cum[0], 1e-6)
        path = [min(m - 1, int(np.searchsorted(cw, c, side='right') - 1)) for c in cum]
        for i in range(n):
            u = U[path[i]]; kk = k0 + i
            if u[0] == 0: closed[kk] = True; o[kk] = 0
            else: o[kk] = u[0] * (0.45 + 0.55 * a[i])
            s[kk] = u[1]; te[kk] = u[2]
    so = np.zeros(N); ss = np.zeros(N); st = np.zeros(N); A = B = Cc = 0
    for k in range(N):
        A += (o[k] - A) * (0.8 if o[k] > A else 0.6)
        if closed[k]: A *= 0.15
        so[k] = A
        B += (s[k] - B) * 0.5; ss[k] = B
        Cc += (te[k] - Cc) * 0.6; st[k] = Cc
    so[so < 0.08] = 0
    V = np.array([so, ss, st]); np.save(os.path.join(D, 'vis2.npy'), V); print('vis', V.mean(1).round(3))

# ---------------------------------------------------------------- render
def compose_rgba(fi, k, E, V):
    """keyed, mouth-replaced RGBA for 0-based source frame fi (output frame k)."""
    im = cv2.imread(os.path.join(D, f'all/{fi + 1:05d}.png'))
    return L.compose_img(im, E[fi] * 2, V[0][k], V[1][k], V[2][k])

def render(ks, outdir):
    E = np.load(os.path.join(D, 'eyes_all.npy')); V = np.load(os.path.join(D, 'vis2.npy'))
    P = json.load(open(os.path.join(D, 'plan.json')))['plan']
    os.makedirs(outdir, exist_ok=True)
    for k in ks:
        fi, prev, w = P[k]
        img = compose_rgba(fi, k, E, V)
        if prev is not None and w < 1:
            im2 = compose_rgba(prev, k, E, V)
            a = np.asarray(img, np.float32); b = np.asarray(im2, np.float32)
            aa, ba = a[..., 3:] / 255 * w, b[..., 3:] / 255 * (1 - w); al = aa + ba
            rgb = (a[..., :3] * aa + b[..., :3] * ba) / np.maximum(al, 1e-4)
            img = Image.fromarray(np.dstack([rgb, al * 255]).clip(0, 255).astype(np.uint8), 'RGBA')
        img.save(os.path.join(outdir, f'p{k:05d}.png'), compress_level=1)

def _rj(a): render(range(a[0], a[1]), a[2])

if __name__ == '__main__':
    c = sys.argv[1]
    if c == 'track': track_all()
    elif c == 'plan': schedule()
    elif c == 'vis': visemes_text()
    elif c == 'test': render([int(x) for x in sys.argv[3:]], sys.argv[2])
    elif c == 'all':
        from multiprocessing import Pool
        out = sys.argv[2]
        with Pool(4) as p: p.map(_rj, [(i, min(N, i + 100), out) for i in range(0, N, 100)])

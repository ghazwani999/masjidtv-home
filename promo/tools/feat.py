import cv2,numpy as np,sys
from multiprocessing import Pool
sys.path.insert(0,'.')
from lipsync import eyes
def job(i):
    im=cv2.imread(f'all/{i:05d}.png');b,g,r=[im[...,c].astype(int) for c in range(3)]
    fg=(g-np.maximum(r,b))<40
    band=fg[420:760]
    cols=np.nonzero(band.any(0))[0]
    hair=(abs(r-0x4b)<30)&(abs(g-0x2c)<30)&(abs(b-0x1a)<30);hair[300:]=0
    hy,hx=np.nonzero(hair)
    e=eyes(im)
    ex=(e[0][0]+e[1][0])/2 if e else np.nan
    ed=(e[1][0]-e[0][0]) if e else np.nan
    # head skin bbox (face) for facing estimate
    sk=fg[150:430]&~hair[150:430]
    sc=np.nonzero(sk.any(0))[0]
    return [cols.min(),cols.max(),hx.mean(),ex,ed,sc.min(),sc.max()]
if __name__=='__main__':
    with Pool(4) as p: F=np.array(p.map(job,range(1,6057),chunksize=50),float)
    np.save('feat.npy',F)
    for q in (5,25,50,75,95): print(q,np.nanpercentile(F,q,axis=0).round(0))

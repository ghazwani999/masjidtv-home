import numpy as np
F=np.load('feat.npy');xmin,xmax,hx,ex,ed,smin,smax=F.T
d=hx-ex; d=np.where(np.isnan(d),np.nan,d)
n=len(F)
P=(xmin<200)&(xmax<600); A=xmax>600; Nn=(xmin>270)&(xmax<560)
T=d<39
# gesture clips
clips=[];i=0
while i<n:
    if P[i]:
        j=i
        while j<n and not Nn[j] and not A[j]: j+=1
        a=i
        while a>0 and not Nn[a-1] and not A[a-1]: a-=1
        a=max(0,a-1); b=min(n-1,j)
        if not A[a:b+1].any():
            pk=a+int(np.argmin(xmin[a:b+1]))
            first=a+int(np.argmax(P[a:b+1]))
            clips.append(dict(a=a,b=b,peak=first,len=(b-a+1)/25,T=float(np.nanmean(T[a:b+1]))))
        i=j+1
    else: i+=1
rest=[];i=0
while i<n:
    if Nn[i]:
        j=i
        while j<n and Nn[j]: j+=1
        if j-i>=8: rest.append(dict(a=i,b=j-1,len=(j-i)/25,T=float(np.nanmean(T[i:j]))))
        i=j
    else:i+=1
print(len(clips),'gesture clips');print(np.round([c['len'] for c in clips],2));print(np.round([(c['peak']-c['a'])/25 for c in clips],2));print(np.round([c['T'] for c in clips],2))
print(len(rest),'rest runs',np.round([r['len'] for r in rest],2)[:40]);print(np.round([r['T'] for r in rest],2)[:40])
import json;json.dump(dict(g=clips,r=rest),open('clips.json','w'))

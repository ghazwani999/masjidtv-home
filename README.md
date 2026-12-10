# MasjidTV: الموقع الرئيسي

موقع تعريفي ثابت (HTML/CSS/JS بلا أي أدوات بناء) لخدمة شاشات المساجد الذكية، مبني على الهوية البصرية لعرض «شرائح خدمات MasjidTV».

- `index.html`: الصفحة (عربية، RTL)
- `assets/styles.css`: رموز التصميم والمكوّنات
- `assets/app.js`: ساعة وعدّاد حيّان للشاشة، تدوير الإعلانات، لوحة تحكم تجريبية، قائمة الجوال
- `docs/visual-identity-analysis.md`: التحليل الكامل للهوية البصرية

## التشغيل محليًا

```bash
python3 -m http.server 8000
```

ثم افتح `http://localhost:8000`. يمكن النشر مباشرة على GitHub Pages أو Netlify أو Cloudflare Pages.

> مواقيت الصلاة في الشاشة التجريبية ثابتة (عيّنة للدمام في ديسمبر) ويمكن تعديلها من `SCHEDULE` في `assets/app.js`.

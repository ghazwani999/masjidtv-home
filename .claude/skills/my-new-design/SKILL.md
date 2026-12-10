---
name: my-new-design
description: "Apply the «My new design» visual style: a playful Arabic party-game look (Soft Neo-Brutalism) with a deep plum background, candy accents (yellow, coral, mint), an orange primary action, cream surfaces, thick ink outlines, hard offset shadows, full-pill buttons, bubbly Arabic display type and RTL layout. Use when the user asks for «My new design», the «وناسة» style, or a fun Arabic game/landing page in this look. استخدمه عند طلب تصميم بأسلوب My new design."
---

# My new design: أسلوب ألعاب الحفلات العربية

أسلوب بصري **مرح، دافئ، جريء**: مسرح بنفسجي ليلي تتوهج فوقه ألوان حلوى مشبعة، وحروف عربية منتفخة، وأزرار تبدو ملموسة.

**النمط:** بروتالية جديدة ناعمة (Soft Neo-Brutalism) مع طابع كرتوني للألعاب: حدود داكنة سميكة، وظلال صلبة بلا تمويه، واستدارة كاملة.

**المصدر:** واجهة «حروف مع وناسة».

---

## 1. خطوات التطبيق

عند بناء أي واجهة بهذا الأسلوب:

1. ضع `dir="rtl"` و`lang="ar"` على `<html>`.
2. حمّل الخطوط (القسم 3) وانسخ المتغيرات (القسم 2) كما هي.
3. ابنِ الصفحة كعمود مركزي واحد (القسم 6).
4. استخدم المكونات الجاهزة (القسم 5)، ولا تخترع أنماطاً جديدة للأزرار أو البطاقات.
5. راجع قائمة «افعل / لا تفعل» (القسم 8) قبل التسليم.

---

## 2. المتغيرات (Design Tokens)

```css
:root {
  /* الألوان */
  --bg:        #6B0068; /* الخلفية: بنفسجي ماجنتا عميق */
  --bg-deep:   #580058; /* الشريط العلوي والأشرطة الغائرة */
  --ink:       #2A0A2E; /* الحدود والظلال والنص فوق الأسطح الفاتحة؛ ليس أسود صافياً */
  --cream:     #F2E6CC; /* الزر الثانوي، البطاقات، الشعار */
  --on-bg:     #F7ECF3; /* النص العادي فوق الخلفية */
  --action:    #F7901E; /* الزر الرئيسي فقط */
  --sun:       #FFD23F; /* لون العنوان 1 */
  --coral:     #FF6B6B; /* لون العنوان 2 */
  --mint:      #4ECDC4; /* الكلمة البطلة في العنوان */

  /* الخطوط */
  --font-display: "Marhey", "Lalezar", system-ui, sans-serif;
  --font-heading: "Lalezar", "Marhey", system-ui, sans-serif;
  --font-body:    "IBM Plex Sans Arabic", "Noto Sans Arabic", system-ui, sans-serif;

  /* المسافات */
  --space-1: 4px;
  --space-2: 8px;
  --space-4: 16px;  /* بين الزرين */
  --space-6: 24px;  /* العنوان ← الوصف */
  --space-8: 32px;  /* الوصف ← الأزرار، حشو البطاقة */
  --space-12: 48px; /* بين الأقسام */

  /* الزوايا */
  --radius-md: 16px;
  --radius-lg: 28px;
  --radius-pill: 999px;

  /* الحدود والظلال */
  --border-thick: 3px;
  --shadow-hard:    6px 6px 0 #2A0A2E;
  --shadow-hard-lg: 10px 10px 0 #2A0A2E;
  --shadow-title:   0 8px 24px rgba(30, 0, 30, 0.45); /* للعنوان فقط */
}
```

### قواعد الألوان
- **الخلفية** دائماً `--bg`، و`--bg-deep` للشريط العلوي فقط.
- **`--ink`** لكل الحدود والظلال، وللنص فوق البرتقالي والكريمي والأصفر والفيروزي. لا يُستخدم الأسود `#000` أبداً.
- **`--action`** للزر الرئيسي وحده، ومرة واحدة في كل شاشة.
- **`--cream`** بدل الأبيض الصافي في كل مكان.
- **ثلاثي العنوان** (`--sun`، `--coral`، `--mint`) للعناوين الكبرى والتمييز فوق `--bg` فقط، ولا يُستخدم للنص الطويل أو فوق الكريمي.

---

## 3. الخطوط

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marhey:wght@700&family=Lalezar&family=IBM+Plex+Sans+Arabic:wght@400;500&display=swap">
```

| الدور | العائلة | الاستخدام |
|---|---|---|
| `--font-display` | Marhey (منتفخ ودائري) | العنوان الرئيسي/الشعار الكبير فقط |
| `--font-heading` | Lalezar (عرض ثقيل بطابع خطّي) | الأزرار، عناوين الأقسام، شعار الشريط |
| `--font-body` | IBM Plex Sans Arabic | الوصف والفقرات |

### سلّم الأحجام
| النمط | الخط | الحجم / ارتفاع السطر | الوزن |
|---|---|---|---|
| hero | display | 120px / 0.95 | 700 |
| hero-sub | display | 80px / 1 | 700 |
| section-title | heading | 32px / 40px | 400 |
| logo | heading | 28px / 32px | 400 |
| button-lg | heading | 24px / 32px | 400 |
| button-md | heading | 18px / 24px | 400 |
| subtitle | body | 18px / 28px | 500 |
| body | body | 16px / 26px | 400 |

على الجوال يُصغَّر العنوان بـ `clamp()`، مثلاً `font-size: clamp(64px, 14vw, 120px)`.

> لا تُضف خط عرض رابعاً، فالانسجام قائم على هذا الثلاثي.

---

## 4. العنوان الرئيسي (Hero Lockup)

- سطران مكدسان: كلمة أو كلمتان أصغر فوق (`hero-sub`)، والكلمة البطلة أكبر تحت (`hero`).
- كل كلمة بلون من الثلاثي: الأولى `--sun`، والثانية `--coral`، والبطلة `--mint`.
- ميلان خفيف (من -4° إلى -6°) لكلمة واحدة صغيرة فقط.
- **المدّ الصوتي** مسموح ومحبب («وناااسة»)، فتكرار الألف يصنع إيقاعاً عمودياً.
- ظل ناعم `--shadow-title`، وهو الظل الناعم **الوحيد** في النظام.

```html
<h1 class="hero">
  <span class="hero-top">
    <span style="color:var(--sun)">حروف</span>
    <span class="tilt" style="color:var(--coral)">مع</span>
  </span>
  <span class="hero-main" style="color:var(--mint)">وناااسة</span>
</h1>
```

```css
.hero { margin:0; font-family:var(--font-display); font-weight:700; text-align:center;
        text-shadow:var(--shadow-title); display:flex; flex-direction:column; align-items:center; }
.hero-top  { font-size:clamp(48px, 10vw, 80px); line-height:1; }
.hero-main { font-size:clamp(64px, 14vw, 120px); line-height:.95; }
.tilt { display:inline-block; transform:rotate(-5deg); }
```

---

## 5. المكونات

### الأزرار
- الشكل حبة دواء `--radius-pill`، وحد `--border-thick` بلون `--ink`، والنص `--ink` بخط `--font-heading`.
- **الرئيسي:** خلفية `--action`، وظل `--shadow-hard-lg`، وارتفاع ~56px، وعرض ~420px (حد أقصى 100%).
- **الثانوي:** خلفية `--cream`، وظل `--shadow-hard`، وارتفاع ~44px، أصغر وأهدأ.
- **عند الضغط:** يُزاح الزر بمقدار الظل ويختفي الظل، فيشعر المستخدم بضغطة حقيقية.
- صيغة النص فعل مباشر: «استضافة لعبة جديدة»، «انضم كلاعب».

```css
.btn { font-family:var(--font-heading); color:var(--ink); cursor:pointer;
       border:var(--border-thick) solid var(--ink); border-radius:var(--radius-pill);
       box-shadow:var(--shadow-hard); transition:transform .08s, box-shadow .08s; }
.btn:active { transform:translate(6px, 6px); box-shadow:none; }
.btn:focus-visible { outline:3px solid var(--sun); outline-offset:4px; }

.btn-primary { background:var(--action); box-shadow:var(--shadow-hard-lg);
               font-size:24px; height:56px; width:min(420px, 100%); }
.btn-primary:active { transform:translate(10px, 10px); }

.btn-secondary { background:var(--cream); font-size:18px; height:44px; padding:0 var(--space-8); }
```

### البطاقة
```css
.card { background:var(--cream); color:var(--ink);
        border:var(--border-thick) solid var(--ink); border-radius:var(--radius-lg);
        box-shadow:var(--shadow-hard-lg); padding:var(--space-8);
        width:min(1000px, calc(100% - 2 * var(--space-6))); }
.card h2 { font-family:var(--font-heading); font-weight:400; font-size:32px;
           line-height:40px; text-align:center; margin:0 0 var(--space-6); }
.card p  { font-family:var(--font-body); font-size:16px; line-height:26px; }
```

### الشريط العلوي
```css
.topbar { background:var(--bg-deep); border-bottom:var(--border-thick) solid var(--ink);
          padding:var(--space-2) var(--space-6); display:flex; align-items:center; }
.topbar .logo { font-family:var(--font-heading); font-size:28px; line-height:32px; color:var(--cream); }
```
في اتجاه RTL يظهر الشعار تلقائياً على اليمين.

### النص الفرعي
```css
.subtitle { font-family:var(--font-body); font-size:18px; line-height:28px;
            font-weight:500; color:var(--on-bg); text-align:center; margin:0; }
```

---

## 6. التخطيط

- عمود مركزي واحد، ومحاذاة وسطية، واتجاه **RTL**.
- الإيقاع العمودي:

```
الشريط العلوي
  ↓ space-8
العنوان (Hero)
  ↓ space-6
النص الفرعي
  ↓ space-8
الزر الرئيسي
  ↓ space-4
الزر الثانوي
  ↓ space-12
البطاقة (أعرض من عمود الأزرار)
```

- مساحات جانبية واسعة، ونقطة تركيز واحدة في كل شاشة.
- يكفي أن تظهر حافة البطاقة الأولى أسفل الشاشة الأولى لتدعو المستخدم إلى التمرير.

```css
body { margin:0; background:var(--bg); color:var(--on-bg); font-family:var(--font-body); }
main { display:flex; flex-direction:column; align-items:center; text-align:center;
       padding:var(--space-8) var(--space-6) var(--space-12); }
.hero     { margin-bottom:var(--space-6); }
.subtitle { margin-bottom:var(--space-8); }
.actions  { display:flex; flex-direction:column; align-items:center; gap:var(--space-4);
            margin-bottom:var(--space-12); width:100%; }
```

---

## 7. نبرة الكتابة

- فصحى مبسطة في الأزرار والتعليمات، بصيغة فعل مباشر.
- لمسة عامية خليجية في اسم العلامة والعناوين المرحة («وناسة»، «يلّا»).
- الوصف قصير: ثلاث صفات بحد أقصى («لعبة الحروف الاستراتيجية الجماعية»).
- أدوار واضحة في النص (مضيف / لاعب).

---

## 8. افعل / لا تفعل

**افعل**
- ظل صلب بنفس الاتجاه (أسفل-يمين) لكل الأزرار والبطاقات.
- لون `--ink` لكل الحدود والظلال.
- استدارة في كل شيء: الحروف، والأزرار، والبطاقات.
- تباين نص لا يقل عن 4.5:1، فالنص فوق الأسطح الفاتحة دائماً `--ink`.

**لا تفعل**
- تدرجات لونية، أو أسود صافٍ، أو أبيض صافٍ.
- أكثر من زر برتقالي في الشاشة الواحدة.
- ظلال ناعمة/مموّهة على الأزرار أو البطاقات (الظل الناعم للعنوان فقط).
- ثلاثي العنوان للنص الطويل أو فوق الكريمي.
- خط عرض رابع، أو أيقونات إيموجي بدل العناصر.

---

## 9. قالب صفحة كامل

```html
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>وناسة</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marhey:wght@700&family=Lalezar&family=IBM+Plex+Sans+Arabic:wght@400;500&display=swap">
<style>
  /* الصق :root من القسم 2 وأنماط الأقسام 4–6 هنا */
</style>
</head>
<body>
  <header class="topbar"><span class="logo">وناسة</span></header>
  <main>
    <h1 class="hero">
      <span class="hero-top"><span style="color:var(--sun)">حروف</span> <span class="tilt" style="color:var(--coral)">مع</span></span>
      <span class="hero-main" style="color:var(--mint)">وناااسة</span>
    </h1>
    <p class="subtitle">لعبة الحروف الاستراتيجية الجماعية</p>
    <div class="actions">
      <button class="btn btn-primary">استضافة لعبة جديدة</button>
      <button class="btn btn-secondary">انضم كلاعب</button>
    </div>
    <section class="card">
      <h2>طريقة اللعب</h2>
      <p>…</p>
    </section>
  </main>
</body>
</html>
```

---

## ملاحظات
- القيم مأخوذة من لقطة شاشة، فهي تقريبية.
- أسماء الخطوط ترجيح بالشبه؛ استبدلها بالخطوط الأصلية إن عُرفت.
- النسخة المرئية من هذا النظام: https://claude.ai/artifact/XFRYNnWrMGrhjTmz2uLYca

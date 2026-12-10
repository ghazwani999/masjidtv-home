(() => {
  'use strict';

  /* ---------- sample prayer schedule (Dammam, December) ---------- */
  // [name, adhan "HH:MM" 24h, iqama delay in minutes (null = no iqama)]
  const DATA = window.MTV_DATA || {};
  const SCHEDULE = (DATA.schedule && DATA.schedule.length) ? DATA.schedule : [
    ['الفجر', '05:12', 25],
    ['الشروق', '06:33', null],
    ['الظهر', '11:58', 20],
    ['العصر', '15:01', 20],
    ['المغرب', '17:23', 10],
    ['العشاء', '18:53', 20],
  ];
  const TICKER = (DATA.ticker && DATA.ticker.length) ? DATA.ticker : [
    'درس في التفسير بعد صلاة العشاء',
    'حلقة تحفيظ القرآن للأطفال بعد العصر',
    'نرجو إغلاق الهواتف أثناء الصلاة',
  ];

  const pad = (n) => String(n).padStart(2, '0');
  const toMin = (hm) => { const [h, m] = hm.split(':').map(Number); return h * 60 + m; };
  const fmt12 = (h, m) => `${((h + 11) % 12) + 1}:${pad(m)}`;
  const arDigits = (s) => String(s).replace(/\d/g, (d) => '٠١٢٣٤٥٦٧٨٩'[d]);
  const dateFmt = new Intl.DateTimeFormat('ar-SA-u-ca-gregory-nu-arab', { weekday: 'long', day: 'numeric', month: 'long' });

  const prayers = SCHEDULE.map(([name, t, iq]) => ({ name, at: toMin(String(t || '')), iq: iq === '' || iq == null ? null : Number(iq) }));

  // Fill prayer tiles with 12h times
  document.querySelectorAll('[data-prayers]').forEach((ol) => {
    ol.querySelectorAll('li').forEach((li, i) => {
      const p = prayers[i];
      if (!p || !Number.isFinite(p.at)) return;
      li.querySelector('span').textContent = fmt12(Math.floor(p.at / 60), p.at % 60);
    });
  });

  function state(now) {
    const secs = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
    // 1) inside an iqama window?
    for (let i = 0; i < prayers.length; i++) {
      const p = prayers[i];
      if (p.iq == null || !Number.isFinite(p.at)) continue;
      const start = p.at * 60, end = (p.at + p.iq) * 60;
      if (secs >= start && secs < end) {
        return { idx: i, label: `الوقت المتبقي لإقامة صلاة ${p.name}`, left: end - secs };
      }
    }
    // 2) otherwise count down to the next adhan (or sunrise)
    for (let i = 0; i < prayers.length; i++) {
      const start = prayers[i].at * 60;
      if (Number.isFinite(start) && secs < start) {
        const p = prayers[i];
        const label = p.iq == null ? 'الوقت المتبقي للشروق' : `الوقت المتبقي لأذان ${p.name}`;
        return { idx: i, label, left: start - secs };
      }
    }
    const first = prayers.findIndex((p) => Number.isFinite(p.at));
    if (first < 0) return null;
    return { idx: first, label: `الوقت المتبقي لأذان ${prayers[first].name}`, left: 86400 - secs + prayers[first].at * 60 };
  }

  function fmtLeft(s) {
    const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), sec = s % 60;
    return h > 0 ? `${pad(h)}:${pad(m)}` : `${pad(m)}:${pad(sec)}`;
  }

  function tick() {
    const now = new Date();
    const st = state(now);
    if (!st) return;
    const clock = fmt12(now.getHours(), now.getMinutes());
    const date = dateFmt.format(now).replace('،', '');
    document.querySelectorAll('[data-clock]').forEach((el) => (el.textContent = clock));
    document.querySelectorAll('[data-date]').forEach((el) => (el.textContent = date));
    document.querySelectorAll('[data-label]').forEach((el) => (el.textContent = st.label));
    document.querySelectorAll('[data-count]').forEach((el) => (el.textContent = fmtLeft(st.left)));
    document.querySelectorAll('[data-prayers]').forEach((ol) => {
      ol.querySelectorAll('li').forEach((li, i) => li.classList.toggle('is-next', i === st.idx));
    });
  }
  tick();
  setInterval(tick, 1000);

  /* ---------- ticker rotation ---------- */
  const tickerEl = document.querySelector('[data-ticker]');
  if (tickerEl) {
    let t = 0;
    setInterval(() => {
      tickerEl.style.opacity = 0;
      setTimeout(() => { t = (t + 1) % TICKER.length; tickerEl.textContent = TICKER[t]; tickerEl.style.opacity = 1; }, 400);
    }, 4500);
  }

  /* ---------- phone control demo ---------- */
  let iqama = 15;
  const iqEl = document.getElementById('iqamaMin');
  const toast = document.getElementById('toast');
  if (iqEl && toast) document.querySelectorAll('[data-step]').forEach((b) =>
    b.addEventListener('click', () => {
      iqama = Math.min(45, Math.max(5, iqama + Number(b.dataset.step)));
      iqEl.textContent = arDigits(iqama);
      toast.classList.remove('show');
    })
  );
  document.getElementById('pushBtn')?.addEventListener('click', () => {
    toast.classList.remove('show');
    void toast.offsetWidth;
    toast.classList.add('show');
  });

  /* ---------- mobile menu ---------- */
  const menuBtn = document.getElementById('menuBtn');
  const nav = document.getElementById('nav');
  if (menuBtn && nav) menuBtn.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    menuBtn.setAttribute('aria-expanded', String(open));
  });
  if (nav) nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => {
    nav.classList.remove('open');
    menuBtn.setAttribute('aria-expanded', 'false');
  }));

  /* ---------- reveal on scroll ---------- */
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const targets = document.querySelectorAll('.section-head, .card, .copy, .visual, .steps li');
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    targets.forEach((el) => { el.classList.add('reveal'); io.observe(el); });
  }
})();

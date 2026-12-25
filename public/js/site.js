const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Buttons: the fill starts where the pointer enters */
for (const type of ['pointerover', 'pointerout']) document.addEventListener(type, e => {
  const b = e.target.closest?.('.btn');
  if (!b || b.contains(e.relatedTarget)) return;
  const r = b.getBoundingClientRect();
  b.style.setProperty('--x', `${e.clientX - r.left}px`);
  b.style.setProperty('--y', `${e.clientY - r.top}px`);
});

/* Top bar: a marker slides to the link under the pointer and rests on the current page */
{
  const top = $('.top'), menu = $('.menu'), burger = $('.burger');
  const to = a => {
    $$('a', menu).forEach(x => x.classList.toggle('lit', x === a));
    menu.style.setProperty('--nx', `${a ? a.offsetLeft : 0}px`);
    menu.style.setProperty('--nw', `${a ? a.offsetWidth : 0}px`);
  };
  if (menu) {
    const home = () => to($('[aria-current]', menu));
    $$('a', menu).forEach(a => { a.addEventListener('pointerenter', () => to(a)); a.addEventListener('focus', () => to(a)); });
    menu.addEventListener('pointerleave', home);
    menu.addEventListener('focusout', home);
    addEventListener('resize', home);
    document.fonts.ready.then(home);
  }
  burger?.addEventListener('click', () => burger.setAttribute('aria-expanded', top.classList.toggle('open')));
  document.addEventListener('click', e => $$('.who[open]').forEach(d => d.contains(e.target) || d.removeAttribute('open')));
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    $$('.who[open]').forEach(d => d.removeAttribute('open'));
    if (top?.classList.contains('open')) { top.classList.remove('open'); burger.setAttribute('aria-expanded', false); burger.focus(); }
  });
}

/* Notices close by hand, and good news also closes by itself */
$$('.toast').forEach(t => {
  $('button', t).addEventListener('click', () => t.remove());
  if (!t.classList.contains('bad') && !t.dataset.stay) setTimeout(() => t.remove(), 7000);
});

/* Pop-ups: data-open="id" opens one, data-confirm on a form asks first */
document.addEventListener('click', e => {
  const open = e.target.closest('[data-open]');
  if (open) document.getElementById(open.dataset.open)?.showModal();
  if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
  if (e.target.matches('dialog')) {
    const r = e.target.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
  }
});
document.addEventListener('submit', e => {
  const f = e.target, btn = e.submitter, text = btn?.dataset.confirm || f.dataset.confirm;
  if (!text || f.sure) return;
  e.preventDefault();
  const d = document.createElement('dialog');
  d.innerHTML = '<h2>Are you sure?</h2><p></p><div class="row"><button type="button" class="btn act"></button><button type="button" class="btn line" data-close>Keep it</button></div>';
  $('p', d).textContent = text;
  $('.btn', d).textContent = btn?.textContent.trim() || 'Continue';
  $('.btn', d).onclick = () => { f.sure = true; f.requestSubmit(btn); };
  d.addEventListener('close', () => d.remove());
  document.body.append(d);
  d.showModal();
});

/* Tabs inside a page */
$$('[role=tablist]').forEach(list => {
  const tabs = $$('[role=tab]', list);
  const pick = t => tabs.forEach(x => {
    x.setAttribute('aria-selected', x === t);
    x.tabIndex = x === t ? 0 : -1;
    document.getElementById(x.getAttribute('aria-controls')).hidden = x !== t;
  });
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => pick(t));
    t.addEventListener('keydown', e => {
      const n = { ArrowRight: i + 1, ArrowLeft: i - 1 }[e.key];
      if (n === undefined) return;
      const next = tabs[(n + tabs.length) % tabs.length];
      pick(next); next.focus();
    });
  });
});

/* Tables turn into cards on a phone, so each cell needs its column name */
$$('table').forEach(t => {
  const names = $$('thead th', t).map(th => th.textContent);
  $$('tbody tr', t).forEach(tr => [...tr.cells].forEach((c, i) => { if (names[i]) c.dataset.l = names[i]; }));
});

/* Photos chosen in a form are shown before they are sent */
$$('input[type=file][data-show]').forEach(input => input.addEventListener('change', () => {
  const box = document.getElementById(input.dataset.show);
  box.replaceChildren(...[...input.files].map(f => { const i = new Image(); i.src = URL.createObjectURL(f); i.alt = f.name; return i; }));
}));

/* Conversations open at the newest message; Enter sends, Shift+Enter starts a new line */
{
  const talk = $('.talk');
  if (talk) talk.scrollTop = talk.scrollHeight;
  $('.chat form textarea')?.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); if (e.target.value.trim()) e.target.form.requestSubmit(); }
  });
}

/* ---------- HomeRent ---------- */
const root = document.body.dataset.root;

/* Lit windows show their home. A mouse previews on hover; on a touch screen the first tap previews and the second opens. */
{
  const peek = $('.peek'), lamps = $$('.lamp');
  const show = l => {
    lamps.forEach(x => x.classList.toggle('on', x === l));
    peek.href = l.getAttribute('href');
    $('img', peek).src = l.dataset.pic;
    $('b', peek).textContent = l.dataset.title;
    $('span span', peek).textContent = l.dataset.area;
    $('strong', peek).textContent = `${l.dataset.rent} a month`;
  };
  let touch = false;
  lamps.forEach(l => {
    l.addEventListener('pointerdown', e => { touch = e.pointerType === 'touch'; });
    l.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') show(l); });
    l.addEventListener('focus', () => { if (!touch) show(l); });
    l.addEventListener('click', e => { if (touch && !l.classList.contains('on')) { e.preventDefault(); show(l); } });
  });
}

/* Hearts */
document.addEventListener('click', async e => {
  const b = e.target.closest('[data-save]');
  if (!b) return;
  const body = new URLSearchParams({ property_id: b.dataset.save, csrf: $('meta[name=csrf]').content });
  const answer = await fetch(`${root}toggle_favorite.php`, { method: 'POST', body }).then(r => r.json()).catch(() => null);
  if (answer?.status === 'success') {
    $$(`[data-save="${b.dataset.save}"]`).forEach(x => x.setAttribute('aria-pressed', answer.action === 'added'));
    b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop');
  } else if (answer?.message === 'You must be logged in.') location.href = `${root}login.php?next=property_details.php?id=${b.dataset.save}`;
});

/* Search results change as the filters do. Without this script the button does the same. */
{
  const form = $('#filters');
  let wait, latest = 0;
  const load = async (url, push = true) => {
    const mine = ++latest, box = $('#results');
    box.classList.add('busy');
    try {
      const page = new DOMParser().parseFromString(await (await fetch(url)).text(), 'text/html');
      if (mine !== latest) return;
      box.innerHTML = $('#results', page).innerHTML;
      $('.head h1').textContent = $('.head h1', page).textContent;
      document.title = page.title;
      if (push) history.replaceState(null, '', url);
    } catch { location.href = url; }
    box.classList.remove('busy');
  };
  const go = () => {
    const q = new URLSearchParams([...new FormData(form)].filter(([k, v]) => v && !(k === 'sort' && v === 'new')));
    load(`listings.php${q.size ? `?${q}` : ''}`);
  };
  form?.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(go, 350); });
  form?.addEventListener('submit', e => { e.preventDefault(); clearTimeout(wait); go(); });
}

/* Photos open full size; arrow keys and swipes turn them */
{
  const viewer = $('#viewer'), shots = $$('[data-photo] img').map(i => i.src.replace(/w=\d+$/, 'w=1800'));
  let at = 0, from = 0;
  const put = n => { at = (n + shots.length) % shots.length; $('img', viewer).src = shots[at]; $('img', viewer).alt = `Photo ${at + 1} of ${shots.length}`; };
  $$('[data-photo]').forEach(b => b.addEventListener('click', () => { put(+b.dataset.photo); viewer.showModal(); }));
  $$('[data-turn]').forEach(b => { b.hidden = shots.length < 2; b.addEventListener('click', () => put(at + +b.dataset.turn)); });
  viewer?.addEventListener('keydown', e => { const d = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (d) put(at + d); });
  viewer?.addEventListener('pointerdown', e => { from = e.clientX; });
  viewer?.addEventListener('pointerup', e => { if (e.pointerType === 'touch' && Math.abs(e.clientX - from) > 50) put(at + (e.clientX < from ? 1 : -1)); });
}

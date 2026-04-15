"use strict";

/* ── NAVIGATION ── */
const PROG  = { reg:0, 'cli-login':0, sel:40, form:72, suc:100, login:0, admin:0 };
const CRUMB = { reg:'Étape 1', 'cli-login':'Connexion', sel:'Étape 2', form:'Étape 3', suc:'Terminé', login:'', admin:'' };

function go(id) {
  if (id === 'admin' && !SES.ok) { go('login'); return; }
  document.querySelectorAll('.page').forEach(p => p.classList.remove('on'));
  const t = document.getElementById('pg-' + id);
  t.querySelectorAll('.au').forEach(el => { el.style.animation = 'none'; el.offsetHeight; el.style.animation = ''; });
  t.classList.add('on');
  document.getElementById('pf').style.width = (PROG[id] || 0) + '%';
  document.getElementById('nav-crumb').textContent = CRUMB[id] || '';
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (id === 'sel')   renderCards();
  if (id === 'admin') renderAdmin();
}

/* ── TOAST ── */
function toast(m, tp) {
  if (!A.ft.toast && tp !== 'er') return;
  const el = document.getElementById('toast');
  el.textContent = m;
  el.style.background = tp === 'er' ? 'var(--rd)' : tp === 'ok' ? 'var(--gr)' : 'var(--n)';
  el.classList.add('on');
  clearTimeout(A.toastT);
  A.toastT = setTimeout(() => el.classList.remove('on'), 3200);
}

/* ── MODALES ── */
function openMo(id)  { document.getElementById(id).classList.add('on');    document.body.style.overflow = 'hidden'; }
function closeMo(id) { document.getElementById(id).classList.remove('on'); document.body.style.overflow = ''; }
document.querySelectorAll('.mo').forEach(o => o.addEventListener('click', e => { if (e.target === o) closeMo(o.id); }));

/* ── VALIDATION ── */
const VR = { nm: v => v.trim().length >= 2, ml: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), tl: v => v.replace(/\D/g,'').length >= 8, dt: v => !!v, pd: v => v.length >= 8 };

function vld(inp, fid, r) {
  if (!A.ft.vld) return true;
  const el = document.getElementById(fid), v = inp.value, ok = VR[r] ? VR[r](v) : true;
  el.classList.remove('ok', 'er');
  const er = el.querySelector('.fe');
  if (!v && r !== 'dt') { if (er) er.style.height = '0'; return false; }
  if (ok) { el.classList.add('ok'); if (er) er.style.height = '0'; return true; }
  el.classList.add('er'); if (er) er.style.height = er.scrollHeight + 'px'; return false;
}

function vldAll() {
  return [['fn','f-fn','nm'],['ln','f-ln','nm'],['em','f-em','ml'],['ph','f-ph','tl'],['db','f-db','dt'],['pw','f-pw','pd']]
    .map(([i,f,r]) => vld(document.getElementById(i), f, r)).every(Boolean);
}

function pwStr(v) {
  const bs = [1,2,3,4].map(i => document.getElementById('pb'+i)), h = document.getElementById('ph2');
  bs.forEach(b => b.style.background = '');
  if (!v) { h.textContent = ''; return; }
  let s = 0;
  if (v.length >= 8)  s++;
  if (v.length >= 12) s++;
  if (/[A-Z]/.test(v) && /\d/.test(v)) s++;
  if (/[^A-Za-z0-9]/.test(v)) s++;
  const c = [null,{c:'#C0392B',t:'Faible'},{c:'#B8934A',t:'Correct'},{c:'#1B7A50',t:'Fort'},{c:'#1B5E42',t:'Très fort ✓'}];
  for (let i = 0; i < s; i++) bs[i].style.background = c[s].c;
  h.style.color = c[s].c; h.textContent = c[s].t;
}

/* ── INSCRIPTION ── */
function doReg() {
  if (!vldAll()) { toast('Veuillez corriger les champs.', 'er'); return; }
  A.user = {
    fn: xss(document.getElementById('fn').value.trim()),
    ln: xss(document.getElementById('ln').value.trim()),
    em: xss(document.getElementById('em').value.trim()),
    ph: xss(document.getElementById('ph').value.trim())
  };
  go('sel'); toast('Bienvenue ' + A.user.fn + ' !', 'ok');
}

/* ── CONNEXION CLIENT ── */
function cliLogin() {
  const em  = document.getElementById('cl-em').value.trim();
  const pw  = document.getElementById('cl-pw').value;
  const err = document.getElementById('cl-err');
  err.classList.remove('on');
  if (!em || !pw) { err.textContent = 'Remplissez tous les champs.';  err.classList.add('on'); return; }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { err.textContent = 'E-mail invalide.'; err.classList.add('on'); return; }
  if (pw.length < 6) { err.textContent = 'Mot de passe trop court.'; err.classList.add('on'); return; }
  const fn = em.split('@')[0].replace(/[^a-zA-Z]/g,' ').trim().split(' ')[0];
  A.user = { fn: xss(fn.charAt(0).toUpperCase() + fn.slice(1)), ln: '', em: xss(em), ph: '' };
  document.getElementById('cl-em').value = ''; document.getElementById('cl-pw').value = '';
  go('sel'); toast('Bienvenue ' + A.user.fn + ' !', 'ok');
}

/* ── CARDS SERVICES ── */
function renderCards() {
  document.getElementById('uname').textContent = A.user.fn || 'vous';
  const g = document.getElementById('cards-grid');
  const active = A.services.filter(s => s.on);
  if (!active.length) { g.innerHTML = '<p style="color:var(--sl);text-align:center;padding:40px;grid-column:1/-1">Aucun service disponible.</p>'; return; }
  g.innerHTML = active.map((s, i) => `
    <div class="card" onclick="openForm('${s.id}')" style="animation-delay:${.05 + i * .08}s">
      <div class="ci" style="background:${s.bg}">${s.icon}</div>
      <div class="cn">${xss(s.name)}</div>
      <div class="cd">${xss(s.desc)}</div>
      <div class="ca">→</div>
    </div>`).join('');
}

/* ── FORMULAIRE ── */
function openForm(id) {
  const s = A.services.find(x => x.id === id); if (!s) return;
  A.svc = id;
  document.getElementById('fpt').textContent = s.name;
  const b = document.getElementById('fbdg');
  b.textContent = s.icon + ' ' + s.name;
  b.className = 'bdg ' + ({visa:'bv', immo:'bi', info:'bc', autre:'ba'}[id] || 'bu');
  document.getElementById('fubdg').textContent = '👤 ' + (A.user.fn || 'Visiteur');
  document.getElementById('fbody').innerHTML = buildForm(id) +
    `<div class="sr"><button class="btn btn-n" style="padding:16px 48px;width:auto" onclick="submitForm()">Envoyer la demande →</button></div>`;
  go('form');
}

function buildForm(id) {
  return (A.ff[id] || []).map(f => {
    const req = f.r ? '<span style="font-size:9px;background:var(--or);color:#fff;padding:2px 7px;border-radius:100px;margin-left:5px">Requis</span>' : '';
    if (f.t === 'section')    return `<div class="ssl">${xss(f.l)}</div>`;
    if (f.t === 'select')     return `<div class="f"><label>${xss(f.l)}${req}</label><select>${(f.o||'').split('\n').filter(Boolean).map(o=>`<option>${xss(o.trim())}</option>`).join('')}</select><div class="fu"></div></div>`;
    if (f.t === 'textarea')   return `<div class="f"><label>${xss(f.l)}${req}</label><textarea placeholder="${xss(f.p||'')}"></textarea></div>`;
    if (f.t === 'checkgroup') return `<div class="f"><label>${xss(f.l)}</label><div class="chks">${(f.k||'').split('\n').filter(Boolean).map(c=>`<label class="cl"><input type="checkbox"> ${xss(c.trim())}</label>`).join('')}</div></div>`;
    return `<div class="f"><label>${xss(f.l)}${req}</label><input type="${f.t}" placeholder="${xss(f.p||'')}"><div class="fu"></div></div>`;
  }).join('');
}

function submitForm() {
  const s   = A.services.find(x => x.id === A.svc);
  const ref = A.ft.ref ? 'NB-' + new Date().getFullYear() + '-' + String(A.ref++).padStart(4,'0') : '—';
  A.reqs.push({ id:ref, name:((A.user.fn||'')+' '+(A.user.ln||'')).trim()||'—', em:A.user.em||'—', svc:A.svc, lbl:s?s.name:A.svc, date:new Date().toLocaleDateString('fr-FR'), dateObj:new Date(), st:'wait', isNew:true });
  document.getElementById('srf').textContent = 'Référence : ' + ref;
  fireNotif(ref, s ? s.name : A.svc);
  go('suc'); toast('Demande enregistrée avec succès !', 'ok');
}

/* ── AUTH ADMIN ── */
async function login() {
  const err = document.getElementById('lerr'), at = document.getElementById('lattempts');
  err.classList.remove('on');
  if (SES.lock && Date.now() < SES.lock) { const r = Math.ceil((SES.lock - Date.now()) / 1000); at.textContent = `Verrouillé ${r}s.`; return; }
  const u = document.getElementById('au').value.trim(), p = document.getElementById('ap').value;
  if (!u || !p) { err.textContent = 'Remplissez tous les champs.'; err.classList.add('on'); return; }
  const [uh, ph] = await Promise.all([hs(u), hs(p)]);
  if (uh === CREDS.u && ph === CREDS.p) {
    SES.ok = true; SES.try = 0; SES.lock = null; at.textContent = '';
    document.getElementById('au').value = ''; document.getElementById('ap').value = '';
    go('admin'); toast('Connexion réussie.', 'ok');
  } else {
    SES.try++;
    if (SES.try >= SES.max) { SES.lock = Date.now() + 60000; SES.try = 0; err.textContent = 'Accès verrouillé 60 secondes.'; }
    else { err.textContent = 'Identifiants incorrects.'; at.textContent = (SES.max - SES.try) + ' tentative(s) restante(s).'; }
    err.classList.add('on'); document.getElementById('ap').value = '';
  }
}

function logout() { SES.ok = false; go('reg'); toast('Déconnexion.', 'ok'); }

/* ── NOTIFICATIONS ── */
function fireNotif(ref, svcName) {
  if (!SES.ok) return;
  const msg = `Nouvelle demande ${ref} — ${svcName}`;
  const ts  = new Date().toLocaleTimeString('fr-FR', { hour:'2-digit', minute:'2-digit' });
  A.notifLog.unshift({ msg, ts, ref });
  A.unread++;
  updateBadge();
  if (A.ncfg.banner && A.ft.notifBanner) showNotifBanner(msg, ref);
  if (A.ncfg.sound  && A.ft.notifSound)  playBeep();
  if (A.ncfg.browser && Notification.permission === 'granted')
    new Notification('NB WEB — Nouvelle demande', { body: msg });
  renderNotifLog();
}

function showNotifBanner(msg, ref) {
  const container = document.getElementById('notif-banners');
  if (!container) return;
  const div = document.createElement('div');
  div.className = 'notif-bar';
  div.innerHTML = `🔔 ${xss(msg)} <button class="nb-close" onclick="this.parentElement.remove()">✕</button>`;
  div.onclick = e => { if (e.target.classList.contains('nb-close')) return; pnl('req', document.querySelector('.si2[onclick*=req]')); div.remove(); };
  container.prepend(div);
  setTimeout(() => div.remove && div.remove(), 8000);
}

function updateBadge() {
  const b = document.getElementById('req-badge'); if (!b) return;
  const count = A.reqs.filter(r => r.isNew).length;
  b.textContent = count;
  b.classList.toggle('show', count > 0 && A.ncfg.badge);
}

function playBeep() {
  try {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const o = ctx.createOscillator(), g = ctx.createGain();
    o.connect(g); g.connect(ctx.destination);
    o.frequency.value = 880; g.gain.setValueAtTime(0.3, ctx.currentTime);
    g.gain.exponentialRampToValueAtTime(.001, ctx.currentTime + .3);
    o.start(); o.stop(ctx.currentTime + .3);
  } catch (e) {}
}

function reqNotifPerm() {
  if (!('Notification' in window)) { toast('Notifications non supportées.', 'er'); return; }
  Notification.requestPermission().then(p => {
    if (p === 'granted') { A.ncfg.browser = true; document.getElementById('nt3').checked = true; toast('Notifications autorisées !', 'ok'); }
    else toast('Permission refusée.', 'er');
  });
}

function saveNotifCfg() {
  A.ncfg.banner = document.getElementById('nt1').checked;
  A.ncfg.badge  = document.getElementById('nt2').checked;
  A.ncfg.sound  = document.getElementById('nt3').checked;
  updateBadge(); toast('Paramètres enregistrés.', 'ok');
}

function clearNotifLog() { A.notifLog = []; A.unread = 0; updateBadge(); renderNotifLog(); }

function renderNotifLog() {
  const el = document.getElementById('notif-log'); if (!el) return;
  if (!A.notifLog.length) { el.textContent = 'Aucune notification pour le moment.'; return; }
  el.innerHTML = A.notifLog.slice(0,10).map(n =>
    `<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--bd);font-size:13px">
      <span>${xss(n.msg)}</span>
      <span style="color:var(--sl);font-size:11px;white-space:nowrap;margin-left:12px">${n.ts}</span>
    </div>`).join('');
}

/* ── INIT ── */
go('reg');

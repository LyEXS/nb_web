"use strict";

/* ── PANELS HTML ── */
const PANELS_HTML = `
<div class="ap on" id="pn-dash">
  <div class="ph2"><div class="pt">Vue d'ensemble</div><div class="ps2" id="adate"></div></div>
  <div id="notif-banners"></div>
  <div class="sr2" id="stats"></div>
  <div class="tc">
    <div class="tt"><div class="tth">Demandes récentes</div><button class="btn btn-o btn-sm" onclick="pnl('req',document.querySelector('[onclick*=req]'))">Voir tout →</button></div>
    <div id="drec"></div>
  </div>
</div>

<div class="ap" id="pn-req">
  <div class="ph2"><div class="pt">Gestion des demandes</div><div class="ps2">Consultez, gérez et modifiez les statuts</div></div>
  <div class="tc">
    <div class="tt">
      <div class="tth">Toutes les demandes</div>
      <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <div class="fg" id="rflt"></div>
        <button class="btn btn-sm btn-gr" onclick="exportCSV()" id="btn-export" style="display:none">⬇ Export CSV</button>
      </div>
    </div>
    <div id="rtbl"></div>
  </div>
</div>

<div class="ap" id="pn-builder">
  <div class="ph2"><div class="pt">Éditeur de formulaires</div><div class="ps2">Personnalisez les champs de chaque formulaire</div></div>
  <div class="btabs" id="btabs"></div>
  <div class="bw">
    <div class="bc2">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
        <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:var(--n)" id="bfname">Formulaire</div>
        <div style="display:flex;gap:7px">
          <button class="btn btn-o btn-sm" onclick="resetFields()">Reset</button>
          <button class="btn btn-n btn-sm" onclick="toast('Enregistré ✓','ok')">Enregistrer ✓</button>
        </div>
      </div>
      <div id="flist"></div>
      <div class="dz" id="dz">Glissez un champ ici ou cliquez dans la palette →</div>
    </div>
    <div class="bp">
      <div style="font-family:'Syne',sans-serif;font-size:13px;font-weight:800;color:var(--n);margin-bottom:14px">Palette de champs</div>
      <div class="pi" onclick="addF('text')"><span>Aa</span>Texte court</div>
      <div class="pi" onclick="addF('email')"><span>@</span>E-mail</div>
      <div class="pi" onclick="addF('tel')"><span>☏</span>Téléphone</div>
      <div class="pi" onclick="addF('number')"><span>#</span>Nombre</div>
      <div class="pi" onclick="addF('date')"><span>📅</span>Date</div>
      <div class="pi" onclick="addF('select')"><span>▾</span>Liste déroulante</div>
      <div class="pi" onclick="addF('textarea')"><span>≡</span>Zone de texte</div>
      <div class="pi" onclick="addF('checkgroup')"><span>☑</span>Groupe de cases</div>
      <div class="pi" onclick="addF('section')"><span>—</span>Séparateur</div>
    </div>
  </div>
</div>

<div class="ap" id="pn-svc">
  <div class="ph2"><div class="pt">Services</div><div class="ps2">Activez, désactivez ou créez des services</div></div>
  <div class="tc" style="padding:24px 28px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
      <div class="tth">Services actifs</div>
      <button class="btn btn-n btn-sm" onclick="openMo('mo-svc')">+ Ajouter</button>
    </div>
    <div class="stl" id="svclst"></div>
  </div>
</div>

<div class="ap" id="pn-ui">
  <div class="ph2"><div class="pt">Interface & Contenu</div><div class="ps2">Modifiez couleurs et textes en temps réel</div></div>
  <div class="sg2">
    <div class="sbx">
      <div class="sbxt">🎨 Couleurs</div>
      <div class="sr3"><div><div class="sl4">Navy (principal)</div></div><div class="cr"><input type="color" value="#111827" oninput="applyCol('--n',this.value,this)"><span class="cv" id="cv-n">#111827</span></div></div>
      <div class="sr3"><div><div class="sl4">Or (accents)</div></div><div class="cr"><input type="color" value="#B8934A" oninput="applyCol('--gd',this.value,this)"><span class="cv" id="cv-g">#B8934A</span></div></div>
      <div class="sr3"><div><div class="sl4">Fond de page</div></div><div class="cr"><input type="color" value="#F4F3F0" oninput="applyCol('--bg',this.value,this)"><span class="cv" id="cv-b">#F4F3F0</span></div></div>
      <div class="sr3"><div><div class="sl4">Vert (succès)</div></div><div class="cr"><input type="color" value="#1B5E42" oninput="applyCol('--gr',this.value,this)"><span class="cv" id="cv-r">#1B5E42</span></div></div>
    </div>
    <div class="sbx">
      <div class="sbxt">✏️ Textes</div>
      <div class="mf"><label>Titre héro</label><input id="et" value="Votre avenir, notre passion." oninput="A.ct&&(A.ct.ht=this.value)"></div>
      <div class="mf"><label>Description</label><textarea id="ed" rows="3" style="font-size:13px">Visa, immobilier, digital — NB WEB vous accompagne à chaque étape.</textarea></div>
      <div class="mf"><label>Slogan</label><input id="es" value="From Homes to Horizons"></div>
      <button class="btn btn-n btn-sm" style="margin-top:4px" onclick="saveUI()">Appliquer ✓</button>
    </div>
  </div>
</div>

<div class="ap" id="pn-cred">
  <div class="ph2"><div class="pt">Identifiants Admin</div><div class="ps2">Changez votre login et mot de passe</div></div>
  <div class="tc" style="padding:28px;max-width:440px">
    <div class="cf"><label>Identifiant actuel</label><input id="cu" autocomplete="off"></div>
    <div class="cf"><label>Mot de passe actuel</label><input id="cp" type="password"></div>
    <hr style="border:none;border-top:1px solid var(--bd);margin:18px 0">
    <div class="cf"><label>Nouvel identifiant</label><input id="nu" autocomplete="off" maxlength="50"></div>
    <div class="cf"><label>Nouveau mot de passe</label><input id="np" type="password" maxlength="100"></div>
    <div class="cf"><label>Confirmer</label><input id="nc" type="password" maxlength="100"></div>
    <div id="cmsg" style="font-size:12px;padding:9px 13px;border-radius:8px;display:none;margin-bottom:12px"></div>
    <button class="btn btn-n" onclick="chgCred()">Mettre à jour</button>
  </div>
</div>

<div class="ap" id="pn-feat">
  <div class="ph2"><div class="pt">Fonctionnalités</div><div class="ps2">Activez ou désactivez les modules</div></div>
  <div class="sg2">
    <div class="sbx">
      <div class="sbxt">🔧 Côté client</div>
      <div class="sr3"><div><div class="sl4">Validation temps réel</div><div class="ss2">Validation des champs en direct</div></div><label class="tgl"><input type="checkbox" id="ft1" checked onchange="saveFt()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Référence automatique</div><div class="ss2">Générer une référence unique</div></div><label class="tgl"><input type="checkbox" id="ft2" checked onchange="saveFt()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Fond animé</div><div class="ss2">Orbes de couleur en fond</div></div><label class="tgl"><input type="checkbox" id="ft3" checked onchange="saveFt()"><div class="tgs"></div></label></div>
    </div>
    <div class="sbx">
      <div class="sbxt">📊 Côté admin</div>
      <div class="sr3"><div><div class="sl4">Notifications visuelles</div><div class="ss2">Bannière nouvelles demandes</div></div><label class="tgl"><input type="checkbox" id="ft4" checked onchange="saveFt()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Son de notification</div><div class="ss2">Bip à chaque nouvelle demande</div></div><label class="tgl"><input type="checkbox" id="ft5" onchange="saveFt()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Export CSV</div><div class="ss2">Bouton d'export des demandes</div></div><label class="tgl"><input type="checkbox" id="ft6" onchange="saveFt()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Toasts</div><div class="ss2">Messages de confirmation</div></div><label class="tgl"><input type="checkbox" id="ft7" checked onchange="saveFt()"><div class="tgs"></div></label></div>
    </div>
  </div>
</div>

<div class="ap" id="pn-notif">
  <div class="ph2"><div class="pt">Notifications</div><div class="ps2">Paramètres d'alerte pour les nouvelles demandes</div></div>
  <div class="sg2">
    <div class="sbx">
      <div class="sbxt">🔔 Alertes visuelles & sonores</div>
      <div class="sr3"><div><div class="sl4">Bannière de notification</div></div><label class="tgl"><input type="checkbox" id="nt1" checked onchange="saveNotifCfg()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Badge sur le menu</div></div><label class="tgl"><input type="checkbox" id="nt2" checked onchange="saveNotifCfg()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Son d'alerte</div></div><label class="tgl"><input type="checkbox" id="nt3" onchange="saveNotifCfg()"><div class="tgs"></div></label></div>
      <div class="sr3"><div><div class="sl4">Notification navigateur</div></div><button class="btn btn-o btn-sm" onclick="reqNotifPerm()">Autoriser</button></div>
    </div>
    <div class="sbx">
      <div class="sbxt">📋 Historique des alertes</div>
      <div id="notif-log" style="font-size:13px;color:var(--sl)">Aucune notification pour le moment.</div>
      <button class="btn btn-o btn-sm" style="margin-top:16px" onclick="clearNotifLog()">Effacer l'historique</button>
    </div>
  </div>
  <div class="sbx" style="margin-top:0">
    <div class="sbxt">🧪 Test des notifications</div>
    <p style="font-size:13px;color:var(--sl);margin-bottom:16px">Simulez une nouvelle demande pour tester vos alertes.</p>
    <button class="btn btn-gd btn-sm" onclick="testNotif()">Envoyer une notification test</button>
  </div>
</div>`;

/* ── RENDER ADMIN ── */
function renderAdmin() {
  const main = document.getElementById('admin-main');
  if (!document.getElementById('pn-dash')) main.innerHTML = PANELS_HTML;
  document.getElementById('adate').textContent = new Date().toLocaleDateString('fr-FR', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
  updateBadge(); renderStats(); renderRecent(); renderReqs(); renderSvcs(); renderBtabs(); renderNotifLog();
  document.getElementById('btn-export').style.display = A.ft.export ? '' : 'none';
}

function pnl(id, btn) {
  if (!SES.ok) { go('login'); return; }
  if (!document.getElementById('pn-dash')) renderAdmin();
  document.querySelectorAll('.ap').forEach(p => p.classList.remove('on'));
  document.querySelectorAll('.si2').forEach(b => b.classList.remove('on'));
  document.getElementById('pn-' + id).classList.add('on');
  if (btn) btn.classList.add('on');
  if (id === 'req')     { renderReqs(); A.reqs.forEach(r => r.isNew = false); A.unread = 0; updateBadge(); }
  if (id === 'svc')     renderSvcs();
  if (id === 'builder') renderBtabs();
  if (id === 'notif')   renderNotifLog();
}

/* ── STATS ── */
function renderStats() {
  const tot = A.reqs.length, by = {};
  A.services.forEach(s => by[s.id] = 0);
  A.reqs.forEach(r => { if (r.svc in by) by[r.svc]++; });
  const cols = ['#111827','#1E3A5F','#1B5E42','#B8934A'];
  document.getElementById('stats').innerHTML = [
    { l:'Total', v:tot, d:'Toutes catégories', pct:100 },
    ...A.services.slice(0,3).map(s => ({ l:s.name, v:by[s.id]||0, d:'demandes', pct:tot ? Math.round((by[s.id]||0)/tot*100) : 0 }))
  ].map((s,i) => `<div class="sb2 au"><div class="sl3">${s.l}</div><div class="sv">${s.v}</div><div class="sm2">${s.d}</div><div class="spb"><div class="spbf" style="width:${s.pct}%;background:${cols[i]}"></div></div></div>`).join('');
}

/* ── TABLE ── */
function buildTable(rows, markNew = false) {
  if (!rows.length) return `<div class="es">📋 Aucune demande.</div>`;
  return `<table class="dt"><thead><tr><th>Référence</th><th>Client</th><th>Service</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead><tbody>${
    rows.map(r => {
      const s = SM[r.st] || SM.wait;
      const newBadge = r.isNew ? '<span style="background:var(--rd);color:#fff;font-size:9px;padding:1px 6px;border-radius:100px;margin-left:6px">NEW</span>' : '';
      return `<tr${r.isNew && markNew ? ' class="new-req"' : ''}>
        <td style="font-size:11.5px;color:var(--sl)">${xss(r.id)}</td>
        <td><div style="font-weight:500">${xss(r.name)}${newBadge}</div><div style="font-size:12px;color:var(--sl)">${xss(r.em)}</div></td>
        <td>${xss(r.lbl)}</td>
        <td style="color:var(--sl)">${xss(r.date)}</td>
        <td><span class="sp ${s.c}">${s.t}</span></td>
        <td style="display:flex;gap:5px;flex-wrap:wrap">
          <button class="ta" onclick="cycSt('${r.id}')">→ Statut</button>
          ${r.isNew ? `<button class="ta btn-gr" onclick="markRead('${r.id}')">✓ Lu</button>` : ''}
          <button class="ta del" onclick="delReq('${r.id}')">✕</button>
        </td></tr>`;
    }).join('')
  }</tbody></table>`;
}

function renderRecent() { document.getElementById('drec').innerHTML = buildTable([...A.reqs].reverse().slice(0,5), true); }

function renderReqs() {
  if (!document.getElementById('rflt').children.length) {
    const svcs = [{ id:'all', n:'Toutes' }, ...A.services.map(s => ({ id:s.id, n:s.name }))];
    document.getElementById('rflt').innerHTML = svcs.map(s => `<button class="fb ${s.id==='all'?'on':''}" onclick="setRflt('${s.id}',this)">${s.n}</button>`).join('');
  }
  const rows = A.rflt === 'all' ? A.reqs : A.reqs.filter(r => r.svc === A.rflt);
  document.getElementById('rtbl').innerHTML = buildTable([...rows].reverse(), true);
}

function setRflt(f, btn) {
  A.rflt = f;
  document.querySelectorAll('#rflt .fb').forEach(b => b.classList.remove('on'));
  btn.classList.add('on'); renderReqs();
}

function cycSt(id) {
  const r = A.reqs.find(x => x.id === id); if (!r) return;
  const c = ['wait','prog','done']; r.st = c[(c.indexOf(r.st) + 1) % c.length];
  renderAdmin(); toast('Statut → ' + SM[r.st].t, 'ok');
}

function markRead(id) {
  const r = A.reqs.find(x => x.id === id); if (!r) return;
  r.isNew = false; updateBadge(); renderAdmin();
}

function delReq(id) {
  if (!confirm('Supprimer cette demande ?')) return;
  const i = A.reqs.findIndex(x => x.id === id); if (i !== -1) A.reqs.splice(i, 1);
  updateBadge(); renderAdmin(); toast('Supprimée.', 'ok');
}

/* ── EXPORT CSV ── */
function exportCSV() {
  const headers = ['Référence','Client','E-mail','Service','Date','Statut'];
  const rows    = A.reqs.map(r => [r.id, r.name, r.em, r.lbl, r.date, SM[r.st]?.t || r.st]);
  const csv     = [headers, ...rows].map(r => r.map(v => `"${(v||'').replace(/"/g,'""')}"`).join(',')).join('\n');
  const a = document.createElement('a');
  a.href = 'data:text/csv;charset=utf-8,\uFEFF' + encodeURIComponent(csv);
  a.download = 'nbweb-demandes-' + new Date().toISOString().slice(0,10) + '.csv';
  a.click(); toast('Export CSV téléchargé.', 'ok');
}

/* ── FORM BUILDER ── */
let _ddi = null, _pdt = null;

function renderBtabs() {
  document.getElementById('btabs').innerHTML = A.services.filter(s => s.on)
    .map((s,i) => `<button class="bta ${i===0?'on':''}" onclick="switchBsvc('${s.id}',this)">${s.icon} ${s.name}</button>`).join('');
  const f = A.services.find(s => s.on);
  if (f) switchBsvc(f.id, document.querySelector('.bta'));
}

function switchBsvc(id, btn) {
  A.bsvc = id;
  document.querySelectorAll('.bta').forEach(b => b.classList.remove('on')); if (btn) btn.classList.add('on');
  const s = A.services.find(x => x.id === id);
  document.getElementById('bfname').textContent = 'Formulaire — ' + (s ? s.name : id);
  renderFlist();
  const dz = document.getElementById('dz');
  if (dz) {
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dov'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('dov'));
    dz.addEventListener('drop', e => { e.preventDefault(); dz.classList.remove('dov'); if (_pdt) { addF(_pdt); _pdt = null; } });
  }
}

function renderFlist() {
  const fl = A.ff[A.bsvc] || [];
  if (!fl.length) { document.getElementById('flist').innerHTML = '<p style="color:var(--sl);font-size:13px;text-align:center;padding:18px 0">Aucun champ. Ajoutez-en depuis la palette →</p>'; return; }
  document.getElementById('flist').innerHTML = fl.map((f,i) => `
    <div class="fi" draggable="true" ondragstart="dds(${i})" ondragover="event.preventDefault()" ondrop="ddp(${i})">
      <div class="fdg">⠿</div>
      <div style="flex:1"><div class="fib">${xss(f.l)} ${f.r?'<span style="font-size:9px;background:var(--or);color:#fff;padding:1px 6px;border-radius:100px">Requis</span>':''}</div><div class="fit">${TL[f.t]||f.t}</div></div>
      <div class="fiact">
        <button class="fib2" onclick="editF(${i})">✏</button>
        <button class="fib2" onclick="mvF(${i},-1)" ${i===0?'disabled':''}>↑</button>
        <button class="fib2" onclick="mvF(${i},1)" ${i===fl.length-1?'disabled':''}>↓</button>
        <button class="fib2 del" onclick="rmF(${i})">✕</button>
      </div>
    </div>`).join('');
}

function dds(i) { _ddi = i; }
function ddp(ti) {
  if (_ddi === null || _ddi === ti) return;
  const fl = A.ff[A.bsvc], [m] = fl.splice(_ddi, 1); fl.splice(ti, 0, m);
  _ddi = null; renderFlist();
}

function addF(t) {
  _pdt = t;
  document.getElementById('mft2').value = t; document.getElementById('mfi').value = -1;
  document.getElementById('mfl').value = ''; document.getElementById('mfph').value = ''; document.getElementById('mfr').value = '0';
  document.getElementById('mfo').style.display = t === 'select'     ? '' : 'none';
  document.getElementById('mfc').style.display = t === 'checkgroup' ? '' : 'none';
  document.getElementById('mfp').style.display = ['text','email','tel','number','textarea'].includes(t) ? '' : 'none';
  document.getElementById('mft').textContent = 'Ajouter : ' + (TL[t] || t);
  openMo('mo-field');
}

function editF(i) {
  const f = A.ff[A.bsvc][i]; if (!f) return;
  document.getElementById('mft2').value = f.t; document.getElementById('mfi').value = i;
  document.getElementById('mfl').value = f.l || ''; document.getElementById('mfph').value = f.p || ''; document.getElementById('mfr').value = f.r ? '1' : '0';
  if (f.o) document.getElementById('mfop').value = f.o;
  if (f.k) document.getElementById('mfck').value = f.k;
  document.getElementById('mfo').style.display = f.t === 'select'     ? '' : 'none';
  document.getElementById('mfc').style.display = f.t === 'checkgroup' ? '' : 'none';
  document.getElementById('mfp').style.display = ['text','email','tel','number','textarea'].includes(f.t) ? '' : 'none';
  document.getElementById('mft').textContent = 'Modifier le champ';
  openMo('mo-field');
}

function confirmF() {
  const t = document.getElementById('mft2').value, l = document.getElementById('mfl').value.trim();
  if (!l) { toast('Libellé requis.', 'er'); return; }
  const f = { t, l, p:document.getElementById('mfph').value.trim(), r:document.getElementById('mfr').value==='1', o:document.getElementById('mfop').value.trim(), k:document.getElementById('mfck').value.trim() };
  const i = parseInt(document.getElementById('mfi').value);
  if (!A.ff[A.bsvc]) A.ff[A.bsvc] = [];
  if (i >= 0) A.ff[A.bsvc][i] = f; else A.ff[A.bsvc].push(f);
  closeMo('mo-field'); renderFlist(); toast(i >= 0 ? 'Champ modifié.' : 'Champ ajouté.', 'ok');
}

function rmF(i) { if (!confirm('Supprimer ?')) return; A.ff[A.bsvc].splice(i, 1); renderFlist(); toast('Supprimé.', 'ok'); }
function mvF(i, d) { const fl = A.ff[A.bsvc], t = i + d; if (t < 0 || t >= fl.length) return; [fl[i],fl[t]] = [fl[t],fl[i]]; renderFlist(); }
function resetFields() { if (!confirm('Réinitialiser ?')) return; toast('Réinitialisé.', 'ok'); }

/* ── SERVICES ── */
function renderSvcs() {
  document.getElementById('svclst').innerHTML = A.services.map((s,i) =>
    `<div class="sti"><div class="sn2"><span>${s.icon}</span>${xss(s.name)}</div><div style="display:flex;gap:7px;align-items:center"><label class="tgl"><input type="checkbox" ${s.on?'checked':''} onchange="A.services[${i}].on=this.checked;toast(this.checked?'Activé':'Désactivé','ok')"><div class="tgs"></div></label><button class="ta del" onclick="delSvc(${i})">✕</button></div></div>`
  ).join('');
}

function delSvc(i) { if (!confirm('Supprimer ce service ?')) return; A.services.splice(i, 1); renderSvcs(); renderBtabs(); toast('Supprimé.', 'ok'); }

function addSvc() {
  const n = document.getElementById('sn').value.trim(); if (!n) { toast('Nom requis.', 'er'); return; }
  const id = 'c_' + Date.now();
  A.services.push({ id, name:n, desc:document.getElementById('sd').value.trim(), icon:document.getElementById('si2').value.trim()||'◈', bg:document.getElementById('sc').value, on:true });
  A.ff[id] = []; closeMo('mo-svc'); renderSvcs(); renderBtabs(); toast('Service ajouté !', 'ok');
}

/* ── INTERFACE ── */
function applyCol(v, val, el) {
  document.documentElement.style.setProperty(v, val);
  const m = {'--n':'cv-n','--gd':'cv-g','--bg':'cv-b','--gr':'cv-r'}[v];
  if (m) document.getElementById(m).textContent = val;
}

function saveUI() {
  const h = document.querySelector('.ht'); if (h) h.innerHTML = xss(document.getElementById('et').value).replace(',','<br>');
  const d = document.querySelector('.hp'); if (d) d.textContent = document.getElementById('ed').value;
  const lt = document.querySelector('.lt'); if (lt) lt.textContent = document.getElementById('es').value;
  toast('Interface mise à jour !', 'ok');
}

/* ── IDENTIFIANTS ── */
async function chgCred() {
  const [uh, ph] = await Promise.all([hs(document.getElementById('cu').value.trim()), hs(document.getElementById('cp').value)]);
  if (uh !== CREDS.u || ph !== CREDS.p) { showCM('Identifiants actuels incorrects.', 'er'); return; }
  const nu = document.getElementById('nu').value.trim(), np = document.getElementById('np').value, nc = document.getElementById('nc').value;
  if (nu.length < 4)  { showCM('Identifiant trop court (min. 4 car.).', 'er'); return; }
  if (np.length < 10) { showCM('Mot de passe trop court (min. 10 car.).', 'er'); return; }
  if (np !== nc)       { showCM('Les mots de passe ne correspondent pas.', 'er'); return; }
  const [nuh, nph] = await Promise.all([hs(nu), hs(np)]);
  CREDS.u = nuh; CREDS.p = nph;
  ['cu','cp','nu','np','nc'].forEach(id => document.getElementById(id).value = '');
  showCM('Identifiants mis à jour !', 'ok'); toast('Identifiants modifiés.', 'ok');
}

function showCM(t, tp) {
  const e = document.getElementById('cmsg');
  e.textContent = t; e.style.display = 'block';
  e.style.background = tp === 'ok' ? 'var(--grp)' : 'var(--rdp)';
  e.style.color = tp === 'ok' ? 'var(--gr)' : 'var(--rd)';
}

/* ── FONCTIONNALITÉS ── */
function saveFt() {
  A.ft.vld          = document.getElementById('ft1').checked;
  A.ft.ref          = document.getElementById('ft2').checked;
  A.ft.mesh         = document.getElementById('ft3').checked;
  A.ft.notifBanner  = document.getElementById('ft4').checked;
  A.ft.notifSound   = document.getElementById('ft5').checked;
  A.ft.export       = document.getElementById('ft6').checked;
  A.ft.toast        = document.getElementById('ft7').checked;
  document.querySelector('.mesh').style.display = A.ft.mesh ? '' : 'none';
  document.getElementById('btn-export').style.display = A.ft.export ? '' : 'none';
  toast('Paramètres enregistrés.', 'ok');
}

/* ── NOTIFICATION TEST ── */
function testNotif() {
  A.reqs.push({ id:'TEST-'+Date.now(), name:'Client Test', em:'test@nbweb.dz', svc:'visa', lbl:'Visa & Voyage', date:new Date().toLocaleDateString('fr-FR'), dateObj:new Date(), st:'wait', isNew:true });
  fireNotif('NB-TEST', 'Visa & Voyage');
  toast('Notification test envoyée.', 'ok');
  renderAdmin();
}

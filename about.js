/* About PYM - documentation section for the MQAP-PYM website.
   mqap.html calls PYMAbout.show(parts) when the address is #about, #about/<category> or #about/<category>/<topic>. */
(function () {
  'use strict';
  var API = 'api_bulk.php?action=';
  var KEY_STORE = 'pymAboutKey';
  var CATS = [
    { key: 'tasks', title: 'Tasks of PYM', icon: 'i-star', desc: 'Discover what PYM does in the parish, what members do inside the church during Mass, and the role each member plays.' },
    { key: 'part-of-mass', title: 'Part of Mass', icon: 'i-church', desc: 'Understand the different parts of the Holy Mass, their purposes, procedures, and the responsibilities of those participating in the celebration.' },
    { key: 'serve', title: 'Serve', icon: 'i-users', desc: 'Learn about the different serving ministries, their duties, responsibilities, proper procedures, and expectations.' },
    { key: 'memorize', title: 'Things to Memorize', icon: 'i-book', desc: 'Review important Catholic prayers, Mass responses, and information that every PYM member should know and memorize.' }
  ];
  var S = { data: null, loading: false, error: false, admin: false, preview: false, cat: null, slug: null, q: '', open: false };

  var $ = function (id) { return document.getElementById(id); };
  function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
  function ic(name, extra) {
    var s = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    s.setAttribute('class', 'ic' + (extra ? ' ' + extra : ''));
    var u = document.createElementNS('http://www.w3.org/2000/svg', 'use');
    u.setAttribute('href', '#' + name); s.appendChild(u); return s;
  }
  function btn(cls, iconName, label, fn, title) {
    var b = el('button', 'ab-btn ' + (cls || '')); b.type = 'button';
    if (iconName) b.appendChild(ic(iconName));
    if (label) b.appendChild(document.createTextNode(label));
    if (title) { b.title = title; b.setAttribute('aria-label', title); }
    if (fn) b.addEventListener('click', fn);
    return b;
  }
  function toast(msg) {
    var t = $('toast'); if (!t || !$('toastTxt')) return alert(msg);
    $('toastTxt').textContent = msg; t.classList.add('show');
    clearTimeout(toast._t); toast._t = setTimeout(function () { t.classList.remove('show'); }, 2600);
  }
  function getKey() { try { return sessionStorage.getItem(KEY_STORE) || ''; } catch (e) { return ''; } }
  function setKey(k) { try { if (k) sessionStorage.setItem(KEY_STORE, k); else sessionStorage.removeItem(KEY_STORE); } catch (e) {} }
  function catOf(k) { for (var i = 0; i < CATS.length; i++) if (CATS[i].key === k) return CATS[i]; return null; }

  /* extra icons (the page already has church, users, book, search, chevrons, arrows, close, warn) */
  (function sprite() {
    if ($('abSprite')) return;
    var d = document.createElement('div');
    d.innerHTML = '<svg id="abSprite" width="0" height="0" style="position:absolute" aria-hidden="true"><defs>' +
      '<symbol id="a-print" viewBox="0 0 24 24"><path d="M7 9V3.5h10V9M7 17H4.5v-6.5A1.500 1.500 0 0 1 6 9h12a1.500 1.500 0 0 1 1.500 1.500V17H17M7 14h10v6.500H7z"/></symbol>' +
      '<symbol id="a-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>' +
      '<symbol id="a-edit" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13.500 6.500l4 4"/></symbol>' +
      '<symbol id="a-trash" viewBox="0 0 24 24"><path d="M4.500 7h15M9.500 7V4.500h5V7M6.500 7l1 13h9l1-13M10 11v6M14 11v6"/></symbol>' +
      '<symbol id="a-image" viewBox="0 0 24 24"><rect x="3.500" y="5" width="17" height="14" rx="2.500"/><circle cx="9" cy="10" r="1.600"/><path d="m4 17 5-5 4 4 2.500-2.500L20 17"/></symbol>' +
      '<symbol id="a-lock" viewBox="0 0 24 24"><rect x="5" y="10.500" width="14" height="9.500" rx="2.500"/><path d="M8 10.500V8a4 4 0 0 1 8 0v2.500"/></symbol>' +
      '<symbol id="a-up" viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></symbol>' +
      '<symbol id="a-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>' +
      '<symbol id="a-eye" viewBox="0 0 24 24"><path d="M2.500 12S6 5.500 12 5.500 21.500 12 21.500 12 18 18.500 12 18.500 2.500 12 2.500 12z"/><circle cx="12" cy="12" r="2.800"/></symbol>' +
      '<symbol id="a-upload" viewBox="0 0 24 24"><path d="M12 16V4.500M7 9l5-5 5 5M4.500 15v4.500h15V15"/></symbol>' +
      '</defs></svg>';
    document.body.appendChild(d.firstChild);
  })();

  /* ---------------------------------------------------------------- data */
  function headers(extra) {
    var h = extra || {}; var k = getKey(); if (k) h['X-About-Token'] = k; return h;
  }
  function call(action, body, isForm) {
    var opt = { method: body ? 'POST' : 'GET', headers: headers(), cache: 'no-store' };
    if (body) { if (isForm) opt.body = body; else { opt.body = JSON.stringify(body); opt.headers['Content-Type'] = 'application/json'; } }
    return fetch(API + action, opt).then(function (r) {
      return r.json().catch(function () { return { success: false, message: 'Unexpected answer from the server.' }; }).then(function (j) {
        if (!j.success) { var e = new Error(j.message || 'Something went wrong.'); e.status = r.status; throw e; }
        return j.data;
      });
    });
  }
  function load(force) {
    if (S.data && !force) return Promise.resolve();
    S.loading = true; S.error = false;
    return call(getKey() ? 'about_list&a=1' : 'about_list').then(function (d) {
      S.data = d.topics; S.admin = !!d.admin; S.loading = false;
      if (!d.admin && getKey()) setKey('');
    }).catch(function () { S.loading = false; S.error = true; });
  }
  function topics() {
    var t = S.data || [];
    return (S.admin && !S.preview) ? t : t.filter(function (x) { return x.is_published; });
  }
  function inCat(k) { return topics().filter(function (t) { return t.category === k; }); }
  function groupsOf(list) {
    var order = [], map = {};
    list.forEach(function (t) { if (!map[t.grp]) { map[t.grp] = []; order.push(t.grp); } map[t.grp].push(t); });
    return order.map(function (g) { return { name: g, items: map[g] }; });
  }
  function findTopic(cat, slug) { var l = inCat(cat); for (var i = 0; i < l.length; i++) if (l[i].slug === slug) return l[i]; return null; }
  function href(t) { return '#about/' + t.category + '/' + t.slug; }
  function imgUrl(im) { return API + 'about_image&id=' + im.id + '&v=' + im.ver; }

  /* ---------------------------------------------------------------- content renderer */
  function inline(node, text) {
    String(text).split(/(\*\*[^*]+\*\*|\[[^\]]+\]\(#about[a-z0-9\-\/]*\))/).forEach(function (p) {
      if (!p) return;
      var l = p.match(/^\[([^\]]+)\]\((#about[a-z0-9\-\/]*)\)$/);
      if (l) { var a = el('a', 'ab-inl', l[1]); a.href = l[2]; node.appendChild(a); }
      else if (/^\*\*[^*]+\*\*$/.test(p)) node.appendChild(el('strong', '', p.slice(2, -2))); else node.appendChild(document.createTextNode(p));
    });
  }
  var SPK = /^((?:Priest or Deacon|Priest|Deacon|All|Reader|Minister|Communicant|Commentator|V\.|R\.)(?: \([^)]*\))?:)\s*(.*)$/;
  var SEC_ICON = [
    [/purpose|meaning|why|who we are|spirit|called/i, 'i-star'], [/happens|procedure|how|roles?|glance|introductory|liturgy of|communion rite|concluding/i, 'i-clock'],
    [/priest/i, 'i-cross'], [/server|minister|responsib|congregation|team|others|coordinator|leaders|expect/i, 'i-users'],
    [/remember|learn|memorize|know/i, 'i-info'], [/reminder|careful|mistake/i, 'i-warn'], [/before|prepare|arrive/i, 'i-clock'],
    [/after|finish|tidy|thanks|give thanks/i, 'i-check'], [/prayer|complete|response/i, 'i-book'], [/during|church|reverent|conduct|behav/i, 'i-church']
  ];
  function secIcon(t) { for (var i = 0; i < SEC_ICON.length; i++) if (SEC_ICON[i][0].test(t)) return SEC_ICON[i][1]; return 'i-book'; }
  function renderContent(src, toc) {
    var root = el('div', 'ab-body'), host = root, cur = null, type = '', n = 0;
    String(src || '').replace(/\r/g, '').split('\n').forEach(function (raw) {
      var line = raw.replace(/\s+$/, ''), m;
      if (!line.trim()) { cur = null; type = ''; return; }
      if ((m = line.match(/^##\s+(.*)$/))) {
        cur = null; type = ''; n++;
        var sc = el('section', 'ab-sec'); sc.id = 'ab-s' + n;
        var hd = el('div', 'ab-sec-h'), bub = el('span', 'ab-bub'); bub.appendChild(ic(secIcon(m[1]))); hd.appendChild(bub);
        var h2 = el('h2'); inline(h2, m[1]); hd.appendChild(h2); sc.appendChild(hd);
        host = el('div', 'ab-sec-b'); sc.appendChild(host); root.appendChild(sc);
        if (toc) toc.push({ id: sc.id, text: m[1].replace(/\*\*/g, '') });
        return;
      }
      if ((m = line.match(/^###\s+(.*)$/))) { cur = null; type = ''; var h3 = el('h3'); inline(h3, m[1]); host.appendChild(h3); return; }
      if ((m = line.match(/^-\s+(.*)$/))) { if (type !== 'ul') { cur = el('ul'); host.appendChild(cur); type = 'ul'; } var li = el('li'); inline(li, m[1]); cur.appendChild(li); return; }
      if ((m = line.match(/^\d+\.\s+(.*)$/))) { if (type !== 'ol') { cur = el('ol'); host.appendChild(cur); type = 'ol'; } var l2 = el('li'); inline(l2, m[1]); cur.appendChild(l2); return; }
      if ((m = line.match(/^>\s?(.*)$/))) {
        if (type !== 'q') { cur = el('div', 'ab-prayer'); host.appendChild(cur); type = 'q'; }
        var p = el('p'), s = m[1].match(SPK);
        if (s) { p.appendChild(el('b', 'sp', s[1])); p.appendChild(document.createTextNode(' ')); inline(p, s[2]); } else inline(p, m[1]);
        cur.appendChild(p); return;
      }
      cur = null; type = '';
      if ((m = line.match(/^!!\s*(.*)$/))) { var nt = el('div', 'ab-note'); inline(nt, m[1]); host.appendChild(nt); return; }
      if ((m = line.match(/^\?\?\s*(.*)$/))) { var q = el('div', 'ab-tbc'); inline(q, 'To be confirmed by the PYM administrators: ' + m[1]); host.appendChild(q); return; }
      if ((m = line.match(/^~\s*(.*)$/))) { root.appendChild(el('p', 'ab-src', m[1])); return; }
      var pp = el('p'); inline(pp, line); host.appendChild(pp);
    });
    return root;
  }

  /* ---------------------------------------------------------------- lightbox */
  function lightbox(items, start) {
    var i = start, ov = el('div', 'ab-lb'); ov.setAttribute('role', 'dialog'); ov.setAttribute('aria-modal', 'true');
    var im = el('img'), cap = el('p');
    var x = el('button', 'x'); x.type = 'button'; x.setAttribute('aria-label', 'Close'); x.appendChild(ic('i-close'));
    var pv = el('button', 'pv'); pv.type = 'button'; pv.setAttribute('aria-label', 'Previous photo'); pv.appendChild(ic('i-chevron-left'));
    var nx = el('button', 'nx'); nx.type = 'button'; nx.setAttribute('aria-label', 'Next photo'); nx.appendChild(ic('i-chevron'));
    ov.appendChild(im); ov.appendChild(cap); ov.appendChild(x);
    if (items.length > 1) { ov.appendChild(pv); ov.appendChild(nx); }
    function show() { im.src = items[i].src; im.alt = items[i].caption || ''; cap.textContent = items[i].caption || ''; }
    function close() { document.removeEventListener('keydown', key); ov.remove(); }
    function go(n) { i = (i + n + items.length) % items.length; show(); }
    function key(e) { if (e.key === 'Escape') close(); else if (e.key === 'ArrowLeft') go(-1); else if (e.key === 'ArrowRight') go(1); }
    x.addEventListener('click', close); pv.addEventListener('click', function () { go(-1); }); nx.addEventListener('click', function () { go(1); });
    ov.addEventListener('click', function (e) { if (e.target === ov) close(); });
    document.addEventListener('keydown', key); document.body.appendChild(ov); show(); x.focus();
  }

  /* images in admin mode are fetched with the key so draft photos can be shown */
  function authImg(img, im) {
    fetch(imgUrl(im), { headers: headers() }).then(function (r) { if (!r.ok) throw 0; return r.blob(); })
      .then(function (b) { img.src = URL.createObjectURL(b); }).catch(function () {});
  }

  /* ---------------------------------------------------------------- views */
  var root = function () { return $('abRoot'); };

  function setHero(title, compact) {
    $('abTitle').textContent = title;
    $('viewAbout').classList.toggle('ab-compact', !!compact);
    var back = $('abBack');
    if (compact) { back.setAttribute('href', '#about'); back.lastChild.textContent = ' About PYM'; }
    else { back.setAttribute('href', '#top'); back.lastChild.textContent = ' Back to Home'; }
  }

  function adminBar() {
    if (!S.admin) return null;
    var bar = el('div', 'ab-admin'); bar.appendChild(el('b', '', S.preview ? 'Previewing as a member' : 'Administrator mode'));
    if (!S.preview) bar.appendChild(btn('pri', 'a-plus', 'New topic', function () { editor(null); }));
    bar.appendChild(btn('', 'a-eye', S.preview ? 'Back to editing' : 'View as member', function () { S.preview = !S.preview; render(); }));
    bar.appendChild(btn('', 'a-lock', 'Sign out', function () { setKey(''); S.admin = false; S.preview = false; load(true).then(render); }));
    return bar;
  }

  function count(k) { return inCat(k).filter(function (t) { return t.is_published; }).length; }

  function renderHome() {
    var r = root(); r.textContent = '';
    var bar = adminBar(); if (bar) r.appendChild(bar);
    var panel = el('div', 'ab-panel'), res = el('div', 'ab-results');
    function upd() { panel.classList.toggle('searching', !!S.q.trim()); renderResults(res); }
    var hs = $('abHeroSearch'); hs.textContent = '';
    var sb = searchBox('Search topics, prayers and roles', function (v) { S.q = v; upd(); }); hs.appendChild(sb);
    var quick = el('div', 'ab-quick'); quick.appendChild(el('span', '', 'Try:'));
    ['Altar Servers', 'Our Father', 'Gospel', 'Consecration'].forEach(function (w) {
      var b = el('button', '', w); b.type = 'button';
      b.addEventListener('click', function () { S.q = w; sb.querySelector('input').value = w; upd(); }); quick.appendChild(b);
    });
    hs.appendChild(quick);
    panel.appendChild(res);

    var grid = el('div', 'ab-cats');
    CATS.forEach(function (c, i) {
      var a = el('a', 'ab-cat-card'); a.href = '#about/' + c.key;
      var top = el('div', 'ab-cat-top'), tile = el('span', 'tile'); tile.appendChild(ic(c.icon)); top.appendChild(tile);
      top.appendChild(el('span', 'ab-num', '0' + (i + 1))); a.appendChild(top);
      a.appendChild(el('h2', '', c.title)); a.appendChild(el('p', '', c.desc));
      var n = count(c.key), ft = el('div', 'ab-cat-ft');
      ft.appendChild(el('span', 'ab-count', n + (n === 1 ? ' topic' : ' topics')));
      var v = el('span', 'ab-view', 'View Documentation '); v.appendChild(ic('i-arrow-right')); ft.appendChild(v); a.appendChild(ft);
      grid.appendChild(a);
    });
    panel.appendChild(grid);

    var gs = groupsOf(inCat('part-of-mass'));
    if (gs.length) {
      var gl = el('section', 'ab-glance');
      gl.appendChild(el('h2', '', 'The Mass at a glance'));
      gl.appendChild(el('p', '', 'The Holy Mass follows five main parts. Tap one to start learning.'));
      var ol = el('ol');
      gs.forEach(function (g, i) {
        var li = el('li'), a = el('a'); a.href = href(g.items[0]);
        a.appendChild(el('span', 'n', String(i + 1))); a.appendChild(el('b', '', g.name));
        a.appendChild(el('small', '', g.items.length + ' topics')); li.appendChild(a); ol.appendChild(li);
      });
      gl.appendChild(ol); panel.appendChild(gl);
    }
    r.appendChild(panel); upd();
  }

  function searchBox(ph, onInput) {
    var lab = el('label', 'search'); lab.appendChild(el('span', 'sr', 'Search documentation')); lab.appendChild(ic('i-search'));
    var inp = el('input'); inp.type = 'search'; inp.placeholder = ph; inp.autocomplete = 'off'; inp.value = S.q;
    inp.addEventListener('input', function () { onInput(inp.value); }); lab.appendChild(inp); return lab;
  }

  function matches(q) {
    var words = q.toLowerCase().split(/\s+/).filter(Boolean); if (!words.length) return [];
    var out = [];
    topics().forEach(function (t) {
      var title = t.title.toLowerCase(), hay = (t.title + ' ' + t.grp + ' ' + t.summary + ' ' + t.content).toLowerCase(), score = 0, ok = true;
      words.forEach(function (w) { if (hay.indexOf(w) < 0) ok = false; else score += title.indexOf(w) >= 0 ? 5 : 1; });
      if (ok) out.push({ t: t, s: score });
    });
    out.sort(function (a, b) { return b.s - a.s; });
    return out.map(function (x) { return x.t; });
  }

  function topicRow(t) {
    var a = el('a'); a.href = href(t);
    var d = el('div'); var b = el('b', '', t.title);
    if (!t.is_published) b.appendChild(el('em', 'ab-draft', 'Draft'));
    d.appendChild(b);
    d.appendChild(el('span', '', catOf(t.category).title + ' · ' + t.grp + (t.summary ? ' — ' + t.summary : '')));
    a.appendChild(d); a.appendChild(ic('i-chevron')); return a;
  }

  function renderResults(box) {
    box.textContent = '';
    if (!S.q.trim()) return;
    var m = matches(S.q);
    box.appendChild(el('h3', '', m.length + (m.length === 1 ? ' result' : ' results')));
    if (!m.length) { box.appendChild(el('p', 'ab-empty', 'No documentation matches your search. Try a different word.')); return; }
    var rows = el('div', 'ab-rows'); m.slice(0, 40).forEach(function (t) { rows.appendChild(topicRow(t)); }); box.appendChild(rows);
  }

  /* ----- document viewer ----- */
  function renderDoc() {
    var r = root(); r.textContent = '';
    var bar = adminBar(); if (bar) r.appendChild(bar);
    var wrap = el('div', 'ab-doc');
    var side = el('aside', 'ab-side' + (S.open ? '' : ' closed')); side.id = 'abSide';
    var tg = btn('ab-side-toggle', 'i-menu', 'Topics and search', function () { S.open = !S.open; side.classList.toggle('closed', !S.open); });
    side.appendChild(tg);
    var inner = el('div', 'ab-side-in'); side.appendChild(inner);
    var seg = el('nav', 'ab-seg'); seg.setAttribute('aria-label', 'Categories');
    CATS.forEach(function (c) {
      var a = el('a'); a.href = '#about/' + c.key; a.appendChild(el('span', '', c.title)); a.appendChild(el('em', '', String(inCat(c.key).length)));
      if (c.key === S.cat) a.setAttribute('aria-current', 'true'); seg.appendChild(a);
    });
    inner.appendChild(seg);
    var list = el('div'); inner.appendChild(list);
    inner.insertBefore(searchBox('Search topics', function (v) { S.q = v; renderSide(list); }), list);
    wrap.appendChild(side);
    var art = el('article', 'ab-article'); wrap.appendChild(art);
    r.appendChild(wrap);
    renderSide(list);
    var t = S.slug ? findTopic(S.cat, S.slug) : null;
    if (S.slug && !t) {
      art.appendChild(el('h2', 'ab-title', 'Topic not found'));
      art.appendChild(el('p', 'ab-lead', 'This topic is not available. It may have been moved or is not published yet.'));
      var back = el('a', 'ab-btn pri', 'Back to ' + catOf(S.cat).title); back.href = '#about/' + S.cat; art.appendChild(back);
    } else if (t) renderTopic(art, t); else renderOverview(art);
  }

  function renderSide(list) {
    list.textContent = '';
    if (S.q.trim()) {
      var m = matches(S.q); list.appendChild(el('div', 'ab-gh', m.length + ' result' + (m.length === 1 ? '' : 's')));
      var ul = el('ul', 'ab-list');
      m.slice(0, 40).forEach(function (t) {
        var li = el('li'), a = el('a'); a.href = href(t); a.appendChild(document.createTextNode(t.title)); a.appendChild(el('small', '', catOf(t.category).title + ' · ' + t.grp));
        if (t.category === S.cat && t.slug === S.slug) a.setAttribute('aria-current', 'true'); li.appendChild(a); ul.appendChild(li);
      });
      list.appendChild(ul); if (!m.length) list.appendChild(el('p', 'ab-empty', 'Nothing found.')); return;
    }
    var groups = groupsOf(inCat(S.cat)), adm = S.admin && !S.preview;
    if (!groups.length) list.appendChild(el('p', 'ab-empty', 'No topics have been published here yet.'));
    groups.forEach(function (g, gi) {
      var h = el('div', 'ab-gh'); h.appendChild(el('span', '', g.name));
      if (adm) {
        h.appendChild(btn('sm sq', 'a-up', '', function () { moveGroup(gi, -1); }, 'Move group up'));
        h.appendChild(btn('sm sq', 'a-down', '', function () { moveGroup(gi, 1); }, 'Move group down'));
        h.lastChild.previousSibling.disabled = gi === 0; h.lastChild.disabled = gi === groups.length - 1;
      }
      list.appendChild(h);
      var ul = el('ul', 'ab-list');
      g.items.forEach(function (t, ti) {
        var li = el('li'), a = el('a'); a.href = href(t); a.appendChild(document.createTextNode(t.title));
        if (!t.is_published) a.appendChild(el('em', 'ab-draft', 'Draft'));
        if (t.slug === S.slug) { a.setAttribute('aria-current', 'true'); }
        li.appendChild(a);
        if (adm) {
          var u = btn('sm sq', 'a-up', '', function () { moveTopic(g, ti, -1); }, 'Move topic up'), d = btn('sm sq', 'a-down', '', function () { moveTopic(g, ti, 1); }, 'Move topic down');
          u.disabled = ti === 0; d.disabled = ti === g.items.length - 1; li.appendChild(u); li.appendChild(d);
        }
        ul.appendChild(li);
      });
      list.appendChild(ul);
    });
  }

  function saveOrder(groups) {
    var ids = []; groups.forEach(function (g) { g.items.forEach(function (t) { ids.push(t.id); }); });
    call('about_reorder', { ids: ids }).then(function () { return load(true); }).then(render).catch(function (e) { toast(e.message); });
  }
  function moveTopic(g, i, dir) {
    var groups = groupsOf(topics().filter(function (t) { return t.category === S.cat; }));
    var gg = groups.filter(function (x) { return x.name === g.name; })[0], j = i + dir;
    if (!gg || j < 0 || j >= gg.items.length) return;
    var tmp = gg.items[i]; gg.items[i] = gg.items[j]; gg.items[j] = tmp; saveOrder(groups);
  }
  function moveGroup(i, dir) {
    var groups = groupsOf(inCat(S.cat)), j = i + dir;
    if (j < 0 || j >= groups.length) return;
    var tmp = groups[i]; groups[i] = groups[j]; groups[j] = tmp; saveOrder(groups);
  }

  function crumbs(parts) {
    var n = el('nav', 'ab-crumb'); n.setAttribute('aria-label', 'Breadcrumb');
    parts.forEach(function (p, i) {
      if (i) n.appendChild(ic('i-chevron'));
      if (p[1]) { var a = el('a', '', p[0]); a.href = p[1]; n.appendChild(a); } else n.appendChild(el('span', '', p[0]));
    });
    return n;
  }

  function renderOverview(art) {
    var c = catOf(S.cat);
    art.appendChild(crumbs([['About PYM', '#about'], [c.title]]));
    art.appendChild(el('span', 'ab-kicker', c.title));
    art.appendChild(el('h2', 'ab-title', c.title));
    art.appendChild(el('p', 'ab-lead', c.desc));
    if (S.admin && !S.preview) { var tl = el('div', 'ab-tools'); tl.appendChild(btn('pri', 'a-plus', 'Add topic here', function () { editor(null, S.cat); })); art.appendChild(tl); }
    var gr = el('div', 'ab-groups');
    var gs = groupsOf(inCat(S.cat));
    if (!gs.length) gr.appendChild(el('p', 'ab-empty', 'No topics have been published here yet.'));
    gs.forEach(function (g) {
      gr.appendChild(el('h3', '', g.name));
      var rows = el('div', 'ab-rows'); g.items.forEach(function (t) { rows.appendChild(topicRow(t)); }); gr.appendChild(rows);
    });
    art.appendChild(gr);
  }

  function renderTopic(art, t) {
    var c = catOf(t.category), adm = S.admin && !S.preview;
    art.appendChild(crumbs([['About PYM', '#about'], [c.title, '#about/' + c.key], [t.grp], [t.title]]));
    var k = el('span', 'ab-kicker', c.title + ' · ' + t.grp); art.appendChild(k);
    if (!t.is_published) art.appendChild(el('em', 'ab-draft', 'Draft - visible to administrators only'));
    art.appendChild(el('h2', 'ab-title', t.title));
    if (t.summary) art.appendChild(el('p', 'ab-lead', t.summary));
    var tl = el('div', 'ab-tools');
    tl.appendChild(btn('', 'a-print', 'Print', function () { window.print(); }));
    if (adm) {
      tl.appendChild(btn('pri', 'a-edit', 'Edit', function () { editor(t); }));
      tl.appendChild(btn('', 'a-eye', t.is_published ? 'Unpublish' : 'Publish', function () {
        call('about_publish', { id: t.id, published: !t.is_published }).then(function () { return load(true); }).then(render).catch(function (e) { toast(e.message); });
      }));
      tl.appendChild(btn('danger', 'a-trash', 'Delete', function () {
        if (!confirm('Delete "' + t.title + '" and all of its photos? This cannot be undone.')) return;
        call('about_delete', { id: t.id }).then(function () { return load(true); }).then(function () { location.hash = '#about/' + t.category; }).catch(function (e) { toast(e.message); });
      }));
    }
    art.appendChild(tl);

    var toc = [], bodyEl = renderContent(t.content, toc);
    var words = String(t.content || '').split(/\s+/).length, mins = Math.max(1, Math.round(words / 190));
    var meta = el('div', 'ab-meta'); meta.appendChild(el('span', '', mins + ' min read')); meta.appendChild(el('span', '', toc.length + ' sections'));
    art.insertBefore(meta, tl);
    if (toc.length > 2) {
      var tc = el('nav', 'ab-toc'); tc.setAttribute('aria-label', 'On this page'); tc.appendChild(el('b', '', 'On this page'));
      toc.forEach(function (x) { var a = el('a', '', x.text); a.href = '#'; a.addEventListener('click', function (e) { e.preventDefault(); var n = $(x.id); if (n) n.scrollIntoView({ behavior: 'smooth', block: 'start' }); }); tc.appendChild(a); });
      art.appendChild(tc);
    }

    var imgs = t.images || [];
    if (imgs.length) {
      var g = el('div', 'ab-gallery' + (imgs.length === 1 ? ' one' : '')), lb = [];
      imgs.forEach(function (im, i) {
        var fig = el('figure', 'ab-fig'), b = el('button'); b.type = 'button'; b.setAttribute('aria-label', 'Enlarge photo' + (im.caption ? ': ' + im.caption : ''));
        var img = el('img'); img.alt = im.caption || t.title; img.loading = 'lazy'; img.decoding = 'async';
        var item = { src: imgUrl(im), caption: im.caption }; lb.push(item);
        if (adm || !t.is_published) { authImg(img, im); img.addEventListener('load', function () { item.src = img.src; }); } else img.src = item.src;
        b.appendChild(img); b.addEventListener('click', function () { lightbox(lb, i); }); fig.appendChild(b);
        if (im.caption) fig.appendChild(el('figcaption', '', im.caption)); g.appendChild(fig);
      });
      art.appendChild(g);
    } else if (adm) {
      var np = el('div', 'ab-nophoto'); np.appendChild(ic('a-image'));
      np.appendChild(el('span', '', 'No photograph yet.' + (t.photo_hint ? ' Suggested: ' + t.photo_hint : '')));
      np.appendChild(btn('sm', 'a-upload', 'Add photos', function () { editor(t); })); art.appendChild(np);
    }

    art.appendChild(bodyEl);

    var list = inCat(t.category), i = list.indexOf(t), pn = el('div', 'ab-pn');
    if (i > 0) { var p = el('a', 'prev'); p.href = href(list[i - 1]); p.appendChild(el('small', '', '← Previous topic')); p.appendChild(el('b', '', list[i - 1].title)); pn.appendChild(p); } else pn.appendChild(el('span'));
    if (i < list.length - 1) { var n = el('a', 'next'); n.href = href(list[i + 1]); n.appendChild(el('small', '', 'Next topic →')); n.appendChild(el('b', '', list[i + 1].title)); pn.appendChild(n); }
    art.appendChild(pn);
    document.title = t.title + ' · About PYM · MQAP PYM';
  }

  /* ---------------------------------------------------------------- admin: sign in */
  function modal(cls) {
    var ov = el('div', 'ab-modal'), d = el('div', 'ab-dialog ' + (cls || '')); d.setAttribute('role', 'dialog'); d.setAttribute('aria-modal', 'true'); ov.appendChild(d);
    function esc(e) { if (e.key === 'Escape') ov.close(); }
    ov.close = function () { document.removeEventListener('keydown', esc); URL.revokeObjectURL && 0; ov.remove(); };
    document.addEventListener('keydown', esc); document.body.appendChild(ov); return { ov: ov, d: d };
  }
  function field(label, node, help) {
    var f = el('div', 'ab-f'); var l = el('label', '', label); f.appendChild(l); f.appendChild(node);
    if (help) f.appendChild(el('small', '', help)); return f;
  }
  function signIn() {
    var m = modal('sm'), d = m.d;
    d.appendChild(el('h2', '', 'Administrator sign in'));
    var inp = el('input'); inp.type = 'password'; inp.autocomplete = 'current-password';
    d.appendChild(field('Administrator key', inp));
    var err = el('div', 'ab-err'); d.appendChild(err);
    var acts = el('div', 'ab-acts');
    acts.appendChild(btn('', '', 'Cancel', function () { m.ov.close(); }));
    var go = btn('pri', 'a-lock', 'Sign in', function () {
      err.textContent = ''; setKey(inp.value.trim());
      call('about_admin_check', {}).then(function () { m.ov.close(); return load(true); }).then(function () { toast('Administrator mode is on'); render(); })
        .catch(function (e) { setKey(''); err.textContent = e.message; });
    });
    acts.appendChild(go); d.appendChild(acts);
    inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') go.click(); }); setTimeout(function () { inp.focus(); }, 30);
  }

  /* ---------------------------------------------------------------- admin: topic editor */
  var HELP = 'Formatting: ## Heading, ### Subheading, - bullet, 1. numbered step, > prayer or response line (e.g. "> Priest: The Lord be with you."), !! important reminder, ?? needs administrator confirmation, ~ source line, **bold**.';

  function editor(t, defCat) {
    var m = modal(), d = m.d, isNew = !t, cur = t;
    d.appendChild(el('h2', '', isNew ? 'New topic' : 'Edit topic'));
    var cat = el('select'); CATS.forEach(function (c) { var o = el('option', '', c.title); o.value = c.key; cat.appendChild(o); });
    cat.value = t ? t.category : (defCat || S.cat || CATS[0].key);
    var grp = el('input'); grp.value = t ? t.grp : ''; grp.setAttribute('list', 'abGroups'); grp.maxLength = 120;
    var dl = el('datalist'); dl.id = 'abGroups';
    function fillGroups() { dl.textContent = ''; groupsOf((S.data || []).filter(function (x) { return x.category === cat.value; })).forEach(function (g) { var o = el('option'); o.value = g.name; dl.appendChild(o); }); }
    cat.addEventListener('change', fillGroups); fillGroups();
    var title = el('input'); title.value = t ? t.title : ''; title.maxLength = 180;
    var sum = el('input'); sum.value = t ? t.summary : ''; sum.maxLength = 600;
    var body = el('textarea'); body.value = t ? t.content : ''; body.maxLength = 60000;
    var hint = el('input'); hint.value = t ? (t.photo_hint || '') : ''; hint.maxLength = 400;
    var pub = el('input'); pub.type = 'checkbox'; pub.checked = t ? !!t.is_published : false;
    var two = el('div', 'ab-2'); two.appendChild(field('Category', cat)); two.appendChild(field('Topic group', grp, 'Pick an existing group or type a new one (for example "Other Serving Roles").')); d.appendChild(two); d.appendChild(dl);
    d.appendChild(field('Title', title)); d.appendChild(field('Introduction (short summary)', sum));
    d.appendChild(field('Full explanation', body, HELP));
    d.appendChild(field('Suggested photo (shown to administrators only)', hint));
    var ck = el('label', 'ab-chk'); ck.appendChild(pub); ck.appendChild(document.createTextNode('Published (visible to all members)')); d.appendChild(ck);
    var err = el('div', 'ab-err'); d.appendChild(err);
    var imgsBox = el('div', 'ab-imgs'); d.appendChild(imgsBox);

    function payload() { return { id: cur ? cur.id : 0, category: cat.value, grp: grp.value, title: title.value, summary: sum.value, content: body.value, photo_hint: hint.value, is_published: pub.checked }; }
    function save(after) {
      err.textContent = '';
      return call('about_save', payload()).then(function (row) { cur = row; return load(true).then(function () { return row; }); })
        .then(function (row) { if (after) after(row); return row; }).catch(function (e) { err.textContent = e.message; });
    }
    var acts = el('div', 'ab-acts');
    acts.appendChild(btn('', '', 'Close', function () { m.ov.close(); render(); }));
    acts.appendChild(btn('', 'a-eye', 'Save and preview', function () { save(function (row) { m.ov.close(); location.hash = '#about/' + row.category + '/' + row.slug; render(); }); }));
    acts.appendChild(btn('pri', 'a-edit', 'Save', function () { save(function () { toast('Saved'); drawImgs(); }); }));
    d.appendChild(acts);

    function drawImgs() {
      imgsBox.textContent = '';
      imgsBox.appendChild(el('h3', '', 'Photographs'));
      if (!cur) { imgsBox.appendChild(el('p', 'ab-empty', 'Save the topic first, then you can add photos.')); return; }
      var row = (S.data.filter(function (x) { return x.id === cur.id; })[0]) || { images: [] }, list = row.images || [];
      if (cur.photo_hint || hint.value) imgsBox.appendChild(el('p', 'ab-empty', 'Suggested photo: ' + (hint.value || cur.photo_hint)));
      list.forEach(function (im, i) {
        var box = el('div', 'ab-img'), th = el('img'); th.alt = ''; authImg(th, im); box.appendChild(th);
        var cap = el('input'); cap.type = 'text'; cap.value = im.caption || ''; cap.placeholder = 'Caption: what the photo shows'; cap.maxLength = 300;
        cap.addEventListener('change', function () { call('about_image_update', { id: im.id, caption: cap.value }).then(function () { im.caption = cap.value; toast('Caption saved'); }).catch(function (e) { toast(e.message); }); });
        box.appendChild(cap);
        var r = el('div', 'row');
        var up = btn('sm sq', 'a-up', '', function () { moveImg(list, i, -1); }, 'Move photo up'), dn = btn('sm sq', 'a-down', '', function () { moveImg(list, i, 1); }, 'Move photo down');
        up.disabled = i === 0; dn.disabled = i === list.length - 1; r.appendChild(up); r.appendChild(dn);
        var rf = el('input'); rf.type = 'file'; rf.accept = 'image/jpeg,image/png,image/webp'; rf.hidden = true;
        rf.addEventListener('change', function () { if (rf.files[0]) upload(rf.files[0], im.id); });
        r.appendChild(btn('sm', 'a-upload', 'Replace', function () { rf.click(); })); r.appendChild(rf);
        r.appendChild(btn('sm danger', 'a-trash', 'Remove', function () {
          if (!confirm('Remove this photo?')) return;
          call('about_image_delete', { id: im.id }).then(function () { return load(true); }).then(drawImgs).catch(function (e) { toast(e.message); });
        }));
        box.appendChild(r); imgsBox.appendChild(box);
      });
      var add = el('input'); add.type = 'file'; add.accept = 'image/jpeg,image/png,image/webp'; add.multiple = true; add.hidden = true;
      add.addEventListener('change', function () { var fs = Array.prototype.slice.call(add.files); (function next() { var f = fs.shift(); if (f) upload(f, 0).then(next); })(); });
      imgsBox.appendChild(btn('pri', 'a-image', 'Add photos', function () { add.click(); })); imgsBox.appendChild(add);
      imgsBox.appendChild(el('p', 'ab-empty', 'JPG, PNG or WebP. Large photos are reduced automatically (limit 3 MB each, up to 12 per topic). Use real parish or authentic liturgical photographs only.'));
    }
    function moveImg(list, i, dir) {
      var j = i + dir; if (j < 0 || j >= list.length) return;
      var ids = list.map(function (x) { return x.id; }); var tmp = ids[i]; ids[i] = ids[j]; ids[j] = tmp;
      call('about_image_reorder', { topic_id: cur.id, ids: ids }).then(function () { return load(true); }).then(drawImgs).catch(function (e) { toast(e.message); });
    }
    function upload(file, replaceId) {
      return shrink(file).then(function (blob) {
        var fd = new FormData(); fd.append('topic_id', cur.id); if (replaceId) fd.append('id', replaceId);
        fd.append('file', blob, (file.name || 'photo').replace(/\.[^.]+$/, '') + (blob.type === 'image/png' ? '.png' : blob.type === 'image/webp' ? '.webp' : '.jpg'));
        toast('Uploading…'); return call('about_image_upload', fd, true);
      }).then(function () { return load(true); }).then(function () { toast('Photo saved'); drawImgs(); }).catch(function (e) { toast(e.message); });
    }
    drawImgs();
  }

  /* reduce big photos in the browser before upload */
  function shrink(file) {
    return new Promise(function (resolve) {
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) return resolve(file);
      var url = URL.createObjectURL(file), im = new Image();
      im.onload = function () {
        URL.revokeObjectURL(url);
        var w = im.naturalWidth, h = im.naturalHeight, max = 2000;
        if (file.size <= 2200000 && w <= max && h <= max) return resolve(file);
        var s = Math.min(1, max / Math.max(w, h)), c = document.createElement('canvas');
        c.width = Math.round(w * s); c.height = Math.round(h * s);
        c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
        c.toBlob(function (b) { resolve(b || file); }, 'image/jpeg', 0.86);
      };
      im.onerror = function () { URL.revokeObjectURL(url); resolve(file); };
      im.src = url;
    });
  }

  /* ---------------------------------------------------------------- render + entry point */
  function render() {
    var r = root(); if (!r) return;
    if (S.loading && !S.data) { r.textContent = ''; r.appendChild(el('div', 'ab-panel', 'Loading documentation…')); return; }
    if (S.error || !S.data) {
      r.textContent = ''; var p = el('div', 'ab-panel'); p.appendChild(el('p', 'ab-empty', 'The documentation could not be loaded right now.'));
      p.appendChild(btn('pri', '', 'Try again', function () { S.error = false; load(true).then(render); render(); })); r.appendChild(p); return;
    }
    if (S.cat && !catOf(S.cat)) { S.cat = null; S.slug = null; }
    if (!S.cat) { setHero('About PYM', false); document.title = 'About PYM · MQAP PYM'; renderHome(); }
    else { $('abHeroSearch').textContent = ''; setHero(catOf(S.cat).title, true); document.title = catOf(S.cat).title + ' · About PYM · MQAP PYM'; renderDoc(); }
  }

  function show(parts) {
    var cat = parts[0] || null, slug = parts[1] || null;
    if (cat !== S.cat) { S.q = ''; S.open = false; }
    S.cat = cat; S.slug = slug;
    if (!S.data) { S.loading = true; render(); }
    load().then(render);
  }

  document.addEventListener('DOMContentLoaded', function () {
    var b = $('abAdminBtn');
    if (b) b.addEventListener('click', function () { if (S.admin) { toast('Already signed in as administrator'); } else signIn(); });
  });

  window.PYMAbout = { show: show };
})();

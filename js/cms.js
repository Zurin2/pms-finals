/* Portfolio CMS (pms-finals) — profile, items (projects/skills/about), sections. */
(() => {
  const S = { me: null, csrf: '', profile: null, sections: [], items: [], tab: 'profile' };
  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s ?? '').replaceAll('&', '&amp;').replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;').replaceAll('"', '&quot;').replaceAll("'", '&#39;');

  async function api(path, opts = {}) {
    const res = await fetch('../api/' + path, {
      ...opts,
      headers: {
        'Content-Type': 'application/json',
        ...(opts.headers || {}),
        ...(opts.method === 'POST' ? { 'X-CSRF': S.csrf } : {}),
      },
    });
    if (res.status === 401) { location.href = 'login.html'; throw new Error('401'); }
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.ok === false) throw new Error(data.error || 'Request failed');
    return data;
  }

  function toast(msg, bad = false) {
    let zone = $('cms-toast-zone');
    if (!zone) {
      zone = document.createElement('div');
      zone.id = 'cms-toast-zone';
      zone.className = 'cms-toast-zone';
      document.body.appendChild(zone);
    }
    const t = document.createElement('div');
    t.className = 'cms-toast' + (bad ? ' bad' : '');
    t.textContent = msg;
    zone.appendChild(t);
    setTimeout(() => t.remove(), 3200);
  }

  /* ---------- modal panel ---------- */
  function openPanel(title, bodyHTML) {
    const ov = $('cms-overlay');
    ov.hidden = false;
    ov.innerHTML = `
      <div class="panel" role="dialog" aria-modal="true" aria-label="${esc(title)}">
        <header class="panel-head">
          <h2>${esc(title)}</h2>
          <button class="link-ghost" type="button" data-x aria-label="Close">✕</button>
        </header>
        <div class="panel-body">${bodyHTML}</div>
      </div>`;
    const close = () => { ov.hidden = true; ov.innerHTML = ''; };
    ov.querySelector('[data-x]').addEventListener('click', close);
    ov.addEventListener('click', (e) => { if (e.target === ov) close(); }, { once: true });
    document.addEventListener('keydown', function escClose(e) {
      if (e.key === 'Escape') { close(); document.removeEventListener('keydown', escClose); }
    });
    return { ov, close };
  }

  const sectionName = (id) => (S.sections.find((s) => Number(s.id) === Number(id)) || {}).slug || '—';

  /* ---------- profile ---------- */
  function renderProfile() {
    const p = S.profile || {};
    $('cms-content').innerHTML = `
      <div class="card">
        <div class="card-head"><h2>Profile details</h2><span class="grow"></span>
          <span class="hint">Shown at the top of your public portfolio</span></div>
        <div class="card-body">
          <form id="p-form" class="form-grid">
            <div class="col"><label>Full name *</label><input name="full_name" required maxlength="150" value="${esc(p.full_name)}"></div>
            <div class="col"><label>Headline / tagline</label><input name="title_tagline" maxlength="255" value="${esc(p.title_tagline)}"></div>
            <div class="col span2"><label>Bio</label><textarea name="bio" rows="4">${esc(p.bio)}</textarea></div>
            <div class="col"><label>Avatar path</label><input name="avatar_path" maxlength="255" value="${esc(p.avatar_path)}"></div>
            <div class="col"><label>Email</label><input name="email" type="email" maxlength="150" value="${esc(p.email)}"></div>
            <div class="col"><label>GitHub URL</label><input name="github_url" maxlength="255" value="${esc(p.github_url)}"></div>
            <div class="col"><label>LinkedIn URL</label><input name="linkedin_url" maxlength="255" value="${esc(p.linkedin_url)}"></div>
            <div class="col"><label>Location</label><input name="location" maxlength="100" value="${esc(p.location)}"></div>
            <div class="col actions"><button class="btn primary" type="submit">Save profile</button></div>
          </form>
        </div>
      </div>`;
    $('p-form').addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const fd = new FormData(ev.target);
      const body = { action: 'save_profile' };
      fd.forEach((v, k) => { body[k] = v; });
      try {
        const r = await api('cms_content.php', { method: 'POST', body: JSON.stringify(body) });
        S.profile = r.profile;
        toast('Profile saved.');
      } catch (e) { toast(e.message, true); }
    });
  }

  /* ---------- items ---------- */
  function renderItems(filter = '') {
    const rows = S.items.filter((i) => !filter || String(i.section_id) === filter);
    $('cms-content').innerHTML = `
      <div class="card">
        <div class="card-head"><h2>Projects &amp; content items</h2><span class="grow"></span>
          <select id="i-filter" class="cms-filter">
            <option value="">All sections</option>
            ${S.sections.map((s) => `<option value="${s.id}" ${String(s.id) === filter ? 'selected' : ''}>${esc(s.title)}</option>`).join('')}
          </select>
          <button class="btn primary" type="button" id="i-new">+ New item</button>
        </div>
        <div class="card-body flush">
          <div class="tablewrap"><table class="grid">
            <thead><tr><th>Section</th><th>Title</th><th>Subtitle</th><th>Status</th><th class="num">Order</th><th></th></tr></thead>
            <tbody>
              ${rows.map((i) => `<tr>
                <td><span class="pill">${esc(sectionName(i.section_id))}</span></td>
                <td><strong>${esc(i.title)}</strong></td>
                <td>${esc(i.subtitle || '—')}</td>
                <td>${i.status === 'published' ? '<span class="badge ok">Published</span>' : '<span class="badge">Draft</span>'}</td>
                <td class="num">${Number(i.sort_order) || 0}</td>
                <td class="row-actions">
                  <button class="btn" data-edit="${i.id}" type="button">Edit</button>
                  <button class="btn danger" data-del="${i.id}" type="button">Delete</button>
                </td></tr>`).join('') || '<tr class="empty-row"><td colspan="6">No items in this section.</td></tr>'}
            </tbody>
          </table></div>
        </div>
      </div>`;
    $('i-filter').addEventListener('change', (e) => renderItems(e.target.value));
    $('i-new').addEventListener('click', () => itemPanel(null, filter));
    document.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => {
      itemPanel(S.items.find((i) => String(i.id) === b.dataset.edit), filter);
    }));
    document.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', async () => {
      if (!confirm('Delete this item? This also removes its extra details.')) return;
      try {
        await api('cms_content.php', { method: 'POST', body: JSON.stringify({ action: 'delete_item', id: Number(b.dataset.del) }) });
        S.items = S.items.filter((i) => String(i.id) !== b.dataset.del);
        renderItems(filter); toast('Item deleted.');
      } catch (e) { toast(e.message, true); }
    }));
  }

  function itemPanel(item, filter) {
    const isNew = !item;
    const meta = (item && item.meta) || {};
    const metaRows = Object.entries(meta).map(([k, v]) => metaRow(k, v)).join('');
    const { close } = openPanel(isNew ? 'New item' : 'Edit item', `
      <form id="i-form" class="form-grid">
        <div class="col"><label>Section *</label>
          <select name="section_id" required>
            ${S.sections.map((s) => `<option value="${s.id}" ${item && String(item.section_id) === String(s.id) ? 'selected' : (!item && String(s.id) === filter ? 'selected' : '')}>${esc(s.title)} (${esc(s.slug)})</option>`).join('')}
          </select></div>
        <div class="col"><label>Status</label>
          <select name="status"><option value="published" ${!item || item.status === 'published' ? 'selected' : ''}>Published</option>
          <option value="draft" ${item && item.status === 'draft' ? 'selected' : ''}>Draft</option></select></div>
        <div class="col"><label>Title *</label><input name="title" required maxlength="255" value="${esc(item ? item.title : '')}"></div>
        <div class="col"><label>Subtitle</label><input name="subtitle" maxlength="255" value="${esc(item ? item.subtitle : '')}"></div>
        <div class="col span2"><label>Description / content</label><textarea name="content" rows="4">${esc(item ? item.content : '')}</textarea></div>
        <div class="col"><label>Image path</label><input name="image_path" maxlength="255" value="${esc(item ? item.image_path : '')}" placeholder="assets/uploads/..."></div>
        <div class="col"><label>Upload image</label><input type="file" id="i-file" accept="image/*"></div>
        <div class="col"><label>Sort order</label><input name="sort_order" type="number" value="${item ? Number(item.sort_order) || 0 : 0}"></div>
        <div class="col span2"><label>Extra details (key → value)</label>
          <div id="i-meta">${metaRows}</div>
          <button class="btn" type="button" id="i-addmeta" style="margin-top:6px">+ Add detail</button>
          <p class="hint">Used by the public page, e.g. <code>tech_stack</code>, <code>github_link</code>, <code>live_link</code>.</p>
        </div>
        <div class="col span2 actions">
          <button class="btn primary" type="submit">Save item</button>
          <button class="btn" type="button" data-cancel>Cancel</button>
        </div>
      </form>`);
    const form = $('i-form');
    const addMetaRow = (k = '', v = '') => { $('i-meta').insertAdjacentHTML('beforeend', metaRow(k, v)); };
    $('i-addmeta').addEventListener('click', () => addMetaRow());
    form.querySelector('[data-cancel]').addEventListener('click', close);
    if (isNew) ['tech_stack', 'github_link', 'live_link'].forEach((k) => addMetaRow(k, ''));
    $('i-file').addEventListener('change', async (ev) => {
      const f = ev.target.files[0];
      if (!f) return;
      const fd = new FormData();
      fd.append('file', f);
      try {
        const r = await fetch('../api/cms_upload.php', { method: 'POST', headers: { 'X-CSRF': S.csrf }, body: fd });
        const d = await r.json();
        if (!r.ok || !d.ok) throw new Error(d.error || 'Upload failed');
        form.image_path.value = d.path;
        toast('Image uploaded.');
      } catch (e) { toast(e.message, true); }
    });
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const fd = new FormData(form);
      const body = { action: 'save_item', meta: {} };
      if (item) body.id = Number(item.id);
      ['section_id', 'title', 'subtitle', 'content', 'image_path', 'status', 'sort_order'].forEach((k) => { body[k] = fd.get(k) || ''; });
      form.querySelectorAll('.meta-row').forEach((row) => {
        const k = row.querySelector('.meta-k').value.trim().toLowerCase().replace(/[^a-z0-9_]/g, '_');
        const v = row.querySelector('.meta-v').value.trim();
        if (k && v) body.meta[k] = v;
      });
      try {
        const r = await api('cms_content.php', { method: 'POST', body: JSON.stringify(body) });
        await reload();
        close();
        renderItems(filter);
        toast('Item saved.');
      } catch (e) { toast(e.message, true); }
    });
  }

  const metaRow = (k, v) => `
    <div class="meta-row" style="display:flex;gap:6px;margin-bottom:6px">
      <input class="meta-k" placeholder="key" value="${esc(k)}" style="flex:0 0 38%">
      <input class="meta-v" placeholder="value" value="${esc(v)}" style="flex:1">
    </div>`;

  /* ---------- sections ---------- */
  function renderSections() {
    $('cms-content').innerHTML = `
      <div class="card">
        <div class="card-head"><h2>Sections</h2><span class="grow"></span>
          <button class="btn primary" type="button" id="s-new">+ New section</button></div>
        <div class="card-body flush"><div class="tablewrap"><table class="grid">
          <thead><tr><th>Slug</th><th>Title</th><th>Status</th><th class="num">Order</th><th></th></tr></thead>
          <tbody>
          ${S.sections.map((s) => `<tr>
            <td><code>${esc(s.slug)}</code></td>
            <td>${esc(s.title)}</td>
            <td>${s.status === 'published' ? '<span class="badge ok">Published</span>' : '<span class="badge">Draft</span>'}</td>
            <td class="num">${Number(s.sort_order) || 0}</td>
            <td class="row-actions">
              <button class="btn" data-sedit="${s.id}" type="button">Edit</button>
              <button class="btn danger" data-sdel="${s.id}" type="button">Delete</button>
            </td></tr>`).join('')}
          </tbody></table></div></div>
      </div>`;
    $('s-new').addEventListener('click', () => sectionPanel(null));
    document.querySelectorAll('[data-sedit]').forEach((b) => b.addEventListener('click', () =>
      sectionPanel(S.sections.find((s) => String(s.id) === b.dataset.sedit))));
    document.querySelectorAll('[data-sdel]').forEach((b) => b.addEventListener('click', async () => {
      if (!confirm('Delete this section? Its items are deleted too.')) return;
      try {
        await api('cms_content.php', { method: 'POST', body: JSON.stringify({ action: 'delete_section', id: Number(b.dataset.sdel) }) });
        await reload(); renderSections(); toast('Section deleted.');
      } catch (e) { toast(e.message, true); }
    }));
  }

  function sectionPanel(sec) {
    const { close } = openPanel(sec ? 'Edit section' : 'New section', `
      <form id="s-form" class="form-grid">
        <div class="col"><label>Slug *</label><input name="slug" required maxlength="50" value="${esc(sec ? sec.slug : '')}" placeholder="about"></div>
        <div class="col"><label>Title *</label><input name="title" required maxlength="100" value="${esc(sec ? sec.title : '')}"></div>
        <div class="col"><label>Status</label>
          <select name="status"><option value="published" ${!sec || sec.status === 'published' ? 'selected' : ''}>Published</option>
          <option value="draft" ${sec && sec.status === 'draft' ? 'selected' : ''}>Draft</option></select></div>
        <div class="col"><label>Sort order</label><input name="sort_order" type="number" value="${sec ? Number(sec.sort_order) || 0 : 0}"></div>
        <div class="col span2 actions"><button class="btn primary" type="submit">Save section</button>
          <button class="btn" type="button" data-cancel>Cancel</button></div>
      </form>`);
    const form = $('s-form');
    form.querySelector('[data-cancel]').addEventListener('click', close);
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const fd = new FormData(form);
      const body = { action: 'save_section' };
      if (sec) body.id = Number(sec.id);
      ['slug', 'title', 'status', 'sort_order'].forEach((k) => { body[k] = fd.get(k) || ''; });
      try {
        await api('cms_content.php', { method: 'POST', body: JSON.stringify(body) });
        await reload(); close(); renderSections(); toast('Section saved.');
      } catch (e) { toast(e.message, true); }
    });
  }

  /* ---------- shell ---------- */
  async function reload() {
    const d = await api('cms_content.php');
    S.profile = d.profile;
    S.sections = d.sections;
    S.items = d.items;
  }

  function render() {
    document.querySelectorAll('.cms-tab').forEach((b) => b.classList.toggle('is-active', b.dataset.tab === S.tab));
    if (S.tab === 'profile') renderProfile();
    if (S.tab === 'items') renderItems();
    if (S.tab === 'sections') renderSections();
  }

  (async () => {
    try {
      const me = await api('cms_auth.php?action=me');
      S.me = me.user;
      S.csrf = me.csrf;
      $('cms-who').textContent = 'Signed in as ' + me.user.username;
      await reload();
      document.querySelectorAll('.cms-tab').forEach((b) => b.addEventListener('click', () => {
        S.tab = b.dataset.tab; render();
      }));
      $('cms-logout').addEventListener('click', async () => {
        try { await fetch('../api/cms_auth.php?action=logout'); } catch {}
        location.href = 'login.html';
      });
      render();
    } catch { /* api() already redirected on 401 */ }
  })();
})();

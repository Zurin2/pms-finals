/* PMS — About the Team: group roster + portfolio links.
   INTEGRATION: to enable a member's portfolio, drop their CMS into
   portfolios/<slug>/ (entry file index.html or index.php) and set
   live: true for that member below. Nothing else needs editing. */
(async () => {
  UI.shell('about', 'About the Team', 'Final project group & portfolio links');
  await UI.guard();

  const MEMBERS = [
    { name: 'Mathew Payopelin',      slug: 'mathew-payopelin',      live: false },
    { name: 'Jose Miguel Esperat',   slug: 'jose-miguel-esperat',   live: true },
    { name: 'Kimberly Natividad',    slug: 'kimberly-natividad',    live: true, url: 'https://portfolio-kim-natividad.vercel.app' },
    { name: 'Ric Fermo',             slug: 'ric-fermo',             live: false },
    { name: 'Andie Adrian Entong',   slug: 'andie-adrian-entong',   live: true, url: 'https://andie-entong-portfolio.vercel.app' },
    { name: 'Danley Chiong',         slug: 'danley-chiong',         live: false },
    { name: 'Israel Ocampo',         slug: 'israel-ocampo',         live: false },
  ];

  const initials = (name) => name.split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
  const hrefOf = (m) => m.url || ('portfolios/' + m.slug + '/');

  const cards = MEMBERS.map((m, i) => `
    <article class="member">
      <div class="member-top">
        <span class="avatar" aria-hidden="true">${initials(m.name)}</span>
        <span class="ordinal">${String(i + 1).padStart(2, '0')}</span>
      </div>
      <h3>${UI.esc(m.name)}</h3>
      <div class="member-foot">
        ${m.live
          ? `<a class="btn small" href="${UI.esc(hrefOf(m))}" target="_blank" rel="noopener">View portfolio →</a>`
          : `<span class="soon">Portfolio coming soon</span>`}
      </div>
    </article>`).join('');

  document.getElementById('content').innerHTML = `
    <div class="card">
      <div class="card-body team-intro">
        <h2>PMS Trading — Inventory &amp; Delivery Monitoring System</h2>
        <p>This system is our final project: a working inventory, delivery, and
        collection monitor for a school-and-office supplies trading business.
        It runs on the same screen you are looking at now, and each member's
        personal portfolio is linked below.</p>
        <p class="hint">Seven members · one integrated system. Portfolio links
        activate as each member's CMS is added to <code>portfolios/</code>.</p>
      </div>
    </div>
    <div class="team-grid">${cards}</div>
  `;
})();

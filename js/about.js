/* PMS — About the Team: group roster + portfolio links.
   To enable a member's portfolio, set live: true and add their URL. */
(async () => {
  UI.shell('about', 'About the Team', 'Final project group & portfolio links');
  await UI.guard();

  const MEMBERS = [
    { name: 'Mathew Payopelin',      live: true, url: 'https://payo-dev.vercel.app/' },
    { name: 'Jose Miguel Esperat',   live: true, url: 'https://jose-miguel-esperat.freedev.app/public/' },
    { name: 'Kimberly Natividad',    live: true, url: 'https://portfolio-kim-natividad.vercel.app' },
    { name: 'Ric Fermo',             live: false },
    { name: 'Andie Adrian Entong',   live: true, url: 'https://andie-entong-portfolio.vercel.app' },
    { name: 'Danley Chiong',         live: false },
    { name: 'Israel Ocampo',         live: false },
  ];

  const initials = (name) => name.split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();

  const cards = MEMBERS.map((m, i) => `
    <article class="member">
      <div class="member-top">
        <span class="avatar" aria-hidden="true">${initials(m.name)}</span>
        <span class="ordinal">${String(i + 1).padStart(2, '0')}</span>
      </div>
      <h3>${UI.esc(m.name)}</h3>
      <div class="member-foot">
        ${m.live
          ? `<a class="btn small" href="${UI.esc(m.url)}" target="_blank" rel="noopener">View portfolio →</a>`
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
        activate as each member's live site is ready.</p>
      </div>
    </div>
    <div class="team-grid">${cards}</div>
  `;
})();

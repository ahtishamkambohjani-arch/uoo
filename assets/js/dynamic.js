/**
 * University of Okara - Dynamic Content Loader
 * Fetches content from admin database and renders it on frontend
 */

const API = 'api.php?type=';
const UPLOAD = 'assets/uploads/';

// Track visitor
fetch(API + 'track').catch(() => {});

// Load settings and apply dynamic content
async function loadSettings() {
  try {
    const res  = await fetch(API + 'settings');
    const data = await res.json();

    // Site name
    if (data.site_name) {
      document.querySelectorAll('.brand-text strong').forEach(el => el.textContent = data.site_name);
      document.title = document.title.replace('University of Okara', data.site_name);
    }
    // Tagline
    if (data.site_tagline) {
      document.querySelectorAll('.brand-text span').forEach(el => el.textContent = data.site_tagline);
    }
    // Logo
    if (data.site_logo) {
      document.querySelectorAll('.brand img, .footer-brand img, .drawer-head img').forEach(el => el.src = data.site_logo);
    }
    // Favicon
    if (data.site_favicon) {
      const fav = document.querySelector('link[rel="icon"]');
      if (fav) fav.href = data.site_favicon;
    }
    // Primary color
    if (data.primary_color) {
      document.documentElement.style.setProperty('--clr-navy', data.primary_color);
    }
    // Secondary color
    if (data.secondary_color) {
      document.documentElement.style.setProperty('--clr-gold', data.secondary_color);
    }
    // Footer copyright
    if (data.footer_copyright) {
      const fc = document.querySelector('.site-footer .container:last-child span:first-child');
      if (fc) fc.innerHTML = data.footer_copyright;
    }
    // Footer description
    if (data.footer_description) {
      const fd = document.querySelector('.site-footer .container:first-child > div:first-child > p');
      if (fd) fd.textContent = data.footer_description;
    }
    // Contact info in topbar
    if (data.phone) {
      document.querySelectorAll('a[href^="tel:"]').forEach(el => {
        el.href = 'tel:' + data.phone.replace(/[^0-9+]/g,'');
        const svg = el.querySelector('svg');
        el.textContent = data.phone;
        if (svg) el.prepend(svg);
      });
    }
    if (data.email) {
      document.querySelectorAll('a[href^="mailto:"]').forEach(el => {
        el.href = 'mailto:' + data.email;
        const svg = el.querySelector('svg');
        el.textContent = data.email;
        if (svg) el.prepend(svg);
      });
    }
    // Social links
    const socials = {
      facebook_url: 0, twitter_url: 1, youtube_url: 2, instagram_url: 3, linkedin_url: 4
    };
    const topbarSocial = document.querySelectorAll('.topbar-right a');
    const footerSocial = document.querySelectorAll('.footer-social a');
    Object.entries(socials).forEach(([key, idx]) => {
      if (data[key]) {
        if (topbarSocial[idx]) topbarSocial[idx].href = data[key];
        if (footerSocial[idx])  footerSocial[idx].href  = data[key];
      }
    });
    // Stats
    const statEls = document.querySelectorAll('.stat-num, [data-stat]');
    statEls.forEach(el => {
      const key = el.dataset.stat;
      if (key && data[key]) el.textContent = data[key];
    });
    // VC message
    if (data.vc_message) {
      const vcQ = document.querySelector('.vc-text blockquote');
      if (vcQ) vcQ.innerHTML = '\u201c' + data.vc_message + '\u201d';
    }
    if (data.vc_name) {
      const vcSig = document.querySelector('.vc-sig');
      if (vcSig) vcSig.textContent = '\u2014 ' + data.vc_name;
    }
    if (data.vc_photo) {
      const vcImg = document.querySelector('.vc-photo img');
      if (vcImg) vcImg.src = data.vc_photo;
    }
    // About text
    if (data.about_text) {
      const aboutEl = document.querySelector('[data-about]');
      if (aboutEl) aboutEl.textContent = data.about_text;
    }
    // Maintenance mode
    if (data.maintenance_mode === '1') {
      document.body.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:#0B2547;color:#fff;text-align:center;font-family:Inter,sans-serif"><div><h1 style="font-size:2rem;margin-bottom:16px">Under Maintenance</h1><p style="color:rgba(255,255,255,.7)">We are updating our website. Please check back soon.</p></div></div>';
    }
  } catch(e) { console.warn('Settings load failed', e); }
}

// Load announcements ticker
async function loadAnnouncements() {
  const container = document.getElementById('announcementsTicker') || document.getElementById('announcementsList');
  if (!container) return;
  try {
    const res  = await fetch(API + 'announcements');
    const data = await res.json();
    if (!data.length) return;
    if (container.id === 'announcementsTicker') {
      container.innerHTML = data.map(a =>
        `<span class="ticker-item">${a.is_pinned ? '\uD83D\uDCCC ' : ''}${a.title}${a.pdf_file ? ' <a href="'+a.pdf_file+'" target="_blank" style="color:var(--clr-gold)">PDF</a>' : ''}</span>`
      ).join('<span class="ticker-sep">&bull;</span>');
    } else {
      container.innerHTML = data.map(a =>
        `<div class="announcement-item ${a.is_pinned?'pinned':''}">
          <strong>${a.title}</strong>
          ${a.content ? '<p>'+a.content+'</p>' : ''}
          ${a.pdf_file ? '<a href="'+a.pdf_file+'" target="_blank" class="btn-link">Download PDF</a>' : ''}
        </div>`
      ).join('');
    }
  } catch(e) {}
}

// Load news
async function loadNews() {
  const container = document.getElementById('newsList') || document.getElementById('newsGrid');
  if (!container) return;
  try {
    const res  = await fetch(API + 'news');
    const data = await res.json();
    if (!data.length) { container.innerHTML = '<p style="color:#666">No news available.</p>'; return; }
    container.innerHTML = data.map(n =>
      `<div class="news-card">
        ${n.thumbnail ? '<img src="'+n.thumbnail+'" alt="'+n.title+'" loading="lazy">' : ''}
        <div class="news-body">
          ${n.category ? '<span class="news-cat">'+n.category+'</span>' : ''}
          <h3>${n.title}</h3>
          <p>${n.content ? n.content.replace(/<[^>]+>/g,'').substring(0,120)+'...' : ''}</p>
          <small>${n.author ? 'By '+n.author+' &middot; ' : ''}${new Date(n.published_at||n.created_at).toLocaleDateString('en-PK',{day:'numeric',month:'short',year:'numeric'})}</small>
        </div>
      </div>`
    ).join('');
  } catch(e) {}
}

// Load events
async function loadEvents() {
  const container = document.getElementById('eventsList');
  if (!container) return;
  try {
    const res  = await fetch(API + 'events');
    const data = await res.json();
    if (!data.length) { container.innerHTML = '<p style="color:#666">No upcoming events.</p>'; return; }
    container.innerHTML = data.map(e =>
      `<div class="event-card">
        ${e.banner ? '<img src="'+e.banner+'" alt="'+e.title+'" loading="lazy">' : ''}
        <div class="event-body">
          <h3>${e.title}</h3>
          ${e.venue ? '<p>\uD83D\uDCCD '+e.venue+'</p>' : ''}
          ${e.event_date ? '<p>\uD83D\uDCC5 '+new Date(e.event_date).toLocaleDateString('en-PK',{day:'numeric',month:'long',year:'numeric'})+(e.event_time?' at '+e.event_time:'')+'</p>' : ''}
          ${e.registration_link ? '<a href="'+e.registration_link+'" target="_blank" class="btn">Register</a>' : ''}
        </div>
      </div>`
    ).join('');
  } catch(e) {}
}

// Load notices
async function loadNotices() {
  const container = document.getElementById('noticesList');
  if (!container) return;
  try {
    const res  = await fetch(API + 'notices');
    const data = await res.json();
    if (!data.length) { container.innerHTML = '<p style="color:#666">No notices.</p>'; return; }
    container.innerHTML = data.map(n =>
      `<div class="notice-item ${n.is_pinned?'pinned':''}">
        <strong>${n.is_pinned?'\uD83D\uDCCC ':''} ${n.title}</strong>
        ${n.content ? '<p>'+n.content+'</p>' : ''}
        ${n.attachment ? '<a href="'+n.attachment+'" target="_blank">Download Attachment</a>' : ''}
        <small>${new Date(n.created_at).toLocaleDateString('en-PK',{day:'numeric',month:'short',year:'numeric'})}</small>
      </div>`
    ).join('');
  } catch(e) {}
}

// Load gallery
async function loadGallery() {
  const container = document.getElementById('galleryGrid');
  if (!container) return;
  try {
    const res  = await fetch(API + 'gallery');
    const data = await res.json();
    if (!data.length) return;
    container.innerHTML = data.map(g =>
      `<div class="gallery-item" data-album="${g.album}">
        <img src="${g.image}" alt="${g.title||'Gallery'}" loading="lazy" onclick="openLightbox('${g.image}','${g.title||''}')">
        ${g.title ? '<p>'+g.title+'</p>' : ''}
      </div>`
    ).join('');
  } catch(e) {}
}

// Lightbox
function openLightbox(src, title) {
  const lb = document.createElement('div');
  lb.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;display:flex;align-items:center;justify-content:center;flex-direction:column;cursor:pointer';
  lb.innerHTML = `<img src="${src}" style="max-width:90vw;max-height:85vh;border-radius:8px;object-fit:contain">${title?'<p style="color:#fff;margin-top:12px;font-size:14px">'+title+'</p>':''}<button style="position:absolute;top:20px;right:24px;background:none;border:none;color:#fff;font-size:28px;cursor:pointer">&times;</button>`;
  lb.addEventListener('click', () => lb.remove());
  document.body.appendChild(lb);
}

// Hidden Admin Login - 10 clicks on footer copyright
(function() {
  let clicks = 0, timer;
  document.addEventListener('click', function(e) {
    const target = e.target.closest('.site-footer');
    if (!target) return;
    const text = e.target.textContent || '';
    if (!text.includes('University of Okara') && !text.includes('rights reserved') && !text.includes('2026') && !text.includes('2025')) return;
    clicks++;
    clearTimeout(timer);
    timer = setTimeout(() => clicks = 0, 3000);
    if (clicks >= 10) {
      clicks = 0;
      showAdminLogin();
    }
  });

  function showAdminLogin() {
    if (document.getElementById('adminLoginModal')) return;
    const modal = document.createElement('div');
    modal.id = 'adminLoginModal';
    modal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:99999;display:flex;align-items:center;justify-content:center';
    modal.innerHTML = `
      <div style="background:#fff;border-radius:16px;padding:36px;width:100%;max-width:380px;box-shadow:0 20px 60px rgba(0,0,0,.4)">
        <div style="text-align:center;margin-bottom:24px">
          <img src="assets/images/logo-crest.png" width="56" height="54" alt="UO">
          <h2 style="font-size:18px;font-weight:800;margin-top:10px;color:#0B2547">Admin Access</h2>
          <p style="font-size:12px;color:#94A3B8">University of Okara Control Panel</p>
        </div>
        <div id="adminLoginError" style="background:#FED7D7;color:#9B2C2C;padding:10px 14px;border-radius:7px;font-size:13px;margin-bottom:14px;display:none"></div>
        <div style="margin-bottom:14px">
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">Username</label>
          <input type="text" id="adminUser" style="width:100%;padding:10px 14px;border:1.5px solid #E2E8F0;border-radius:7px;font-size:14px;box-sizing:border-box" placeholder="Enter username">
        </div>
        <div style="margin-bottom:20px">
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">Password</label>
          <input type="password" id="adminPass" style="width:100%;padding:10px 14px;border:1.5px solid #E2E8F0;border-radius:7px;font-size:14px;box-sizing:border-box" placeholder="Enter password">
        </div>
        <button id="adminLoginBtn" style="width:100%;padding:12px;background:#0B2547;color:#fff;border:none;border-radius:7px;font-size:14px;font-weight:700;cursor:pointer">Login</button>
        <button onclick="document.getElementById('adminLoginModal').remove()" style="width:100%;padding:10px;background:none;border:none;color:#94A3B8;font-size:13px;cursor:pointer;margin-top:8px">Cancel</button>
      </div>`;
    document.body.appendChild(modal);
    document.getElementById('adminUser').focus();

    function doLogin() {
      const u = document.getElementById('adminUser').value.trim();
      const p = document.getElementById('adminPass').value;
      const err = document.getElementById('adminLoginError');
      const btn = document.getElementById('adminLoginBtn');
      if (!u || !p) { err.textContent='Please enter username and password.'; err.style.display='block'; return; }
      btn.textContent = 'Logging in...';
      btn.disabled = true;
      const fd = new FormData();
      fd.append('username', u); fd.append('password', p); fd.append('ajax', '1');
      fetch('admin/login.php', { method:'POST', body: fd })
        .then(r => r.text())
        .then(html => {
          if (html.includes('Invalid') || html.includes('error')) {
            err.textContent = 'Invalid Username or Password';
            err.style.display = 'block';
            btn.textContent = 'Login'; btn.disabled = false;
          } else {
            window.location.href = 'admin/index.php';
          }
        })
        .catch(() => { window.location.href = 'admin/login.php'; });
    }

    document.getElementById('adminLoginBtn').addEventListener('click', doLogin);
    document.getElementById('adminPass').addEventListener('keydown', e => { if (e.key==='Enter') doLogin(); });
    modal.addEventListener('click', e => { if (e.target===modal) modal.remove(); });
  }
})();

// Init all loaders
document.addEventListener('DOMContentLoaded', () => {
  loadSettings();
  loadAnnouncements();
  loadNews();
  loadEvents();
  loadNotices();
  loadGallery();
});

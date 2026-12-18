// Inject nav + footer into every page
const ROOT = document.querySelector('meta[name=root]')?.content ?? '../';

const NAV_HTML = (active) => `
<!-- ═══ GLOBAL MOBILE OVERFLOW + TOUCH FIX ═══ -->
<style>
html,body{overflow-x:hidden;max-width:100vw}
*{box-sizing:border-box}
/* ── Eliminate 300ms tap delay on ALL interactive elements ── */
a,button,input,select,textarea,label,[onclick],[role="button"],[tabindex]{
  touch-action:manipulation;
  -webkit-tap-highlight-color:transparent;
}
/* Prevent text-size adjust on orientation change */
html{-webkit-text-size-adjust:100%;text-size-adjust:100%}
/* ── Topbar ── */
.idelta-topbar{
  background:linear-gradient(90deg,#2A0F63,#3B1287);
  color:white;font-size:0.72rem;padding:0.35rem 0;
  width:100%;overflow:hidden;
}
.idelta-topbar-inner{
  max-width:1280px;margin:0 auto;padding:0 1rem;
  display:flex;align-items:center;justify-content:space-between;gap:0.5rem;
  flex-wrap:nowrap;
}
.idelta-topbar-left{
  display:flex;align-items:center;gap:0.75rem;
  flex:1;min-width:0;overflow:hidden;
}
.idelta-topbar-left a,
.idelta-topbar-left span{
  display:inline-flex;align-items:center;gap:0.3rem;
  color:white;text-decoration:none;opacity:.85;white-space:nowrap;
  flex-shrink:0;
}
/* Hide phone on tiny screens, keep Navi Mumbai + badge clean */
.tb-phone{display:inline-flex}
.tb-loc{display:inline-flex}
.tb-verified{display:inline-flex;align-items:center;gap:0.3rem}
@media(max-width:480px){
  .tb-phone{display:none}
  .tb-loc{display:none}
}
.idelta-topbar-right{display:flex;align-items:center;gap:0.6rem;flex-shrink:0}
.idelta-topbar-right a{color:white;opacity:.7;transition:opacity .2s;line-height:0}
.idelta-topbar-right a:hover{opacity:1}
/* ── Keyframes ── */
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
/* ── Nav links ── */
.idelta-nav-link{
  display:inline-block;padding:0.28rem 0.5rem;border-radius:9999px;
  font-size:0.78rem;font-weight:600;text-decoration:none;white-space:nowrap;
  color:#5F5B7A;transition:background .15s,color .15s;
}
.idelta-nav-link:hover{background:#F6F2FF;color:#6425D9}
.idelta-nav-link.nav-active{background:#EDE5FF;color:#6425D9}
.idelta-login-btn{
  display:inline-flex;align-items:center;
  padding:0.4rem 0.9rem;border-radius:12px;
  border:2px solid #6425D9;color:#6425D9;
  font-weight:700;font-size:0.82rem;
  text-decoration:none;transition:background .18s;white-space:nowrap;
}
.idelta-login-btn:hover{background:#F6F2FF}
.idelta-reg-btn{
  display:inline-flex;align-items:center;
  padding:0.4rem 1rem;border-radius:12px;
  background:linear-gradient(135deg,#7F46EA,#6425D9);
  color:#fff;font-weight:700;font-size:0.82rem;
  text-decoration:none;
  box-shadow:0 4px 12px rgba(100,37,217,.3);
  transition:transform .18s,box-shadow .18s;
  white-space:nowrap;
}
.idelta-reg-btn:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(100,37,217,.4)}
/* ── Mobile menu ── */
#mob-menu a{display:block;padding:.6rem .75rem;border-radius:.75rem;font-weight:600;font-size:.9rem;text-decoration:none;color:#1B1836;transition:background .15s}
#mob-menu a:hover,#mob-menu a:active{background:#F6F2FF;color:#6425D9}
/* ── Footer ── */
.footer-link{color:#9CA3AF;text-decoration:none;transition:color .2s,padding-left .2s;display:inline-block}
.footer-link:hover{color:#A97BFF;padding-left:4px}
.footer-link2{color:#4B5563;text-decoration:none;transition:color .2s}
.footer-link2:hover{color:white}
</style>

<!-- ═══ TOP INFO BAR ═══ -->
<div class="idelta-topbar">
  <div class="idelta-topbar-inner">
    <div class="idelta-topbar-left">
      <a href="tel:+919987817555" class="tb-phone">
        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        +91 99878 17555
      </a>
      <span class="tb-loc" style="opacity:.85">
        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Navi Mumbai
      </span>
      <span class="tb-verified" style="color:#EDE5FF;font-weight:600">
        Tutor onboarding is underway in Navi Mumbai
      </span>
    </div>
  </div>
</div>

<!-- ═══ STICKY HEADER ═══ -->
<header id="main-header" style="position:sticky;top:0;z-index:50;background:rgba(255,255,255,0.97);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid #E6E1F2;transition:box-shadow .3s;width:100%">
  <div style="max-width:1280px;margin:0 auto;padding:0 1rem;display:flex;align-items:center;height:60px;gap:0.5rem">

    <!-- Logo -->
    <a href="${ROOT}index.html" style="display:flex;align-items:center;gap:0.6rem;text-decoration:none;flex-shrink:0">
      <div style="width:36px;height:36px;background:linear-gradient(135deg,#7F46EA,#5018B5);border-radius:11px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(100,37,217,.35);transition:transform .2s;flex-shrink:0" onmouseover="this.style.transform='scale(1.08) rotate(-3deg)'" onmouseout="this.style.transform=''">
        <svg style="width:20px;height:20px" fill="white" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zm5.99 7.176A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
      </div>
      <div>
        <div style="font-weight:800;font-size:1.1rem;color:#1B1836;line-height:1;letter-spacing:-0.02em">iDelta</div>
        <div style="font-size:8px;color:#7F46EA;font-weight:700;letter-spacing:0.08em;text-transform:uppercase">Learn • Solve • Grow</div>
      </div>
    </a>

    <!-- Desktop nav -->
    <nav style="display:none;align-items:center;gap:0;margin-left:0.25rem;flex:1;min-width:0;overflow:hidden" id="desk-nav">
      ${[
        [ROOT+'index.html','Home'],
        [ROOT+'pages/tutors.html','Find Tutors'],
        [ROOT+'pages/live-doubts.html','Doubt Help'],
        [ROOT+'pages/subjects.html','Subjects'],
        [ROOT+'pages/home-tuition.html','Home Tuition'],
        [ROOT+'pages/pricing.html','Pricing'],
        [ROOT+'pages/become-tutor.html','Become a Tutor'],
        [ROOT+'pages/about.html','About Us'],
        [ROOT+'pages/blog.html','Blog'],
        [ROOT+'pages/contact.html','Contact']
      ].map(([href,label])=>`<a href="${href}" class="idelta-nav-link${active===label?' nav-active':''}">${label}</a>`).join('')}
    </nav>

    <!-- Right buttons -->
    <div style="margin-left:auto;display:flex;align-items:center;gap:0.4rem;flex-shrink:0">
      <a href="${ROOT}pages/login.html" class="idelta-login-btn" id="nav-login-btn">Login</a>
      <a href="${ROOT}pages/register.html" class="idelta-reg-btn">Register</a>
      <!-- Hamburger -->
      <button id="mob-menu-btn" onclick="document.getElementById('mob-menu').classList.toggle('hidden')" style="display:flex;align-items:center;justify-content:center;width:38px;height:38px;border:1.5px solid #E6E1F2;border-radius:10px;background:transparent;cursor:pointer;flex-shrink:0" aria-label="Menu">
        <svg width="20" height="20" fill="none" stroke="#1B1836" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>

  <!-- Mobile dropdown menu -->
  <div id="mob-menu" class="hidden" style="border-top:1px solid #E6E1F2;background:white;padding:.5rem 1rem .75rem;width:100%">
    <a href="${ROOT}index.html">Home</a>
    <a href="${ROOT}pages/tutors.html">Find Tutors</a>
    <a href="${ROOT}pages/live-doubts.html">Doubt Help</a>
    <a href="${ROOT}pages/subjects.html">Subjects</a>
    <a href="${ROOT}pages/home-tuition.html">Home Tuition</a>
    <a href="${ROOT}pages/pricing.html">Pricing</a>
    <a href="${ROOT}pages/become-tutor.html">Become a Tutor</a>
    <a href="${ROOT}pages/about.html">About Us</a>
    <a href="${ROOT}pages/blog.html">Blog</a>
    <a href="${ROOT}pages/contact.html">Contact</a>
    <div style="display:flex;gap:.5rem;padding-top:.5rem;margin-top:.25rem;border-top:1px solid #E6E1F2">
      <a href="${ROOT}pages/login.html" style="flex:1;text-align:center;padding:.6rem;border-radius:.75rem;border:2px solid #6425D9;color:#6425D9;font-weight:700;font-size:.875rem;text-decoration:none">Login</a>
      <a href="${ROOT}pages/register.html" style="flex:1;text-align:center;padding:.6rem;border-radius:.75rem;background:#6425D9;color:white;font-weight:700;font-size:.875rem;text-decoration:none">Register</a>
    </div>
  </div>
</header>

<script>
// Show desktop nav + hide hamburger on large screens
(function(){
  function applyNavLayout(){
    var deskNav = document.getElementById('desk-nav');
    var mobBtn  = document.getElementById('mob-menu-btn');
    var loginBtn= document.getElementById('nav-login-btn');
    if(!deskNav) return;
    if(window.innerWidth >= 1024){
      deskNav.style.display='flex';
      if(mobBtn)   mobBtn.style.display='none';
      if(loginBtn) loginBtn.style.display='inline-flex';
    } else {
      deskNav.style.display='none';
      if(mobBtn)   mobBtn.style.display='flex';
      // hide login on very small screens to save space
      if(loginBtn) loginBtn.style.display = window.innerWidth < 480 ? 'none' : 'inline-flex';
    }
  }
  applyNavLayout();
  window.addEventListener('resize', applyNavLayout);
})();
</script>`;

const FOOTER_HTML = `
<footer style="background:#0F0A24;color:white;width:100%;overflow:hidden">
  <div style="max-width:1280px;margin:0 auto;padding:3.5rem 1rem 0">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
      <div>
        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1.25rem">
          <div style="width:36px;height:36px;background:linear-gradient(135deg,#7F46EA,#5018B5);border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <svg style="width:20px;height:20px" fill="white" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zm5.99 7.176A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
          </div>
          <div>
            <div style="font-weight:800;font-size:1.1rem;line-height:1">iDelta</div>
            <div style="font-size:9px;color:#A97BFF;font-weight:700;letter-spacing:.08em;text-transform:uppercase">Learn • Solve • Grow</div>
          </div>
        </div>
        <p style="color:#9CA3AF;font-size:.875rem;line-height:1.7;margin-bottom:1.25rem">iDelta is preparing home tuition and doubt-help requests for students in Navi Mumbai.</p>
      </div>
      <div>
        <h3 style="font-weight:700;font-size:.7rem;text-transform:uppercase;letter-spacing:.12em;color:#D1D5DB;margin-bottom:1.25rem">Quick Links</h3>
        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:.6rem;font-size:.875rem">
          ${['Find Tutors:tutors.html','Doubt Help:live-doubts.html','Home Tuition:home-tuition.html','Pricing:pricing.html','Become a Tutor:become-tutor.html','About Us:about.html','Blog:blog.html','Contact:contact.html'].map(x=>{const[l,h]=x.split(':');return `
          <li style="display:flex;align-items:flex-start;gap:.6rem"><svg style="width:15px;height:15px;margin-top:2px;flex-shrink:0" fill="none" stroke="#A97BFF" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><span>ideltatutorial@gmail.com</span></li>
        </ul>
      </div>
    </div>
  </div>
  <div style="border-top:1px solid rgba(255,255,255,.07);margin-top:1rem">
    <div style="max-width:1280px;margin:0 auto;padding:.8rem 1rem;display:flex;flex-direction:column;align-items:center;gap:.5rem;font-size:.8rem;color:#4B5563;text-align:center">
      <p style="margin:0">© 2026 iDelta. All rights reserved. Made with ❤️ in Navi Mumbai.</p>
      <div style="display:flex;gap:1.25rem;flex-wrap:wrap;justify-content:center">
        <a href="#" class="footer-link2">Privacy Policy</a>
        <a href="#" class="footer-link2">Terms of Service</a>
        <a href="#" class="footer-link2">Refund Policy</a>
      </div>
    </div>
  </div>
</footer>`;

document.addEventListener('DOMContentLoaded', () => {
  const page = document.querySelector('meta[name=page]')?.content ?? '';
  document.getElementById('site-nav').innerHTML = NAV_HTML(page);
  document.getElementById('site-footer').innerHTML = FOOTER_HTML;
  // scroll shadow on header
  window.addEventListener('scroll', () => {
    const h = document.getElementById('main-header');
    if (h) h.style.boxShadow = window.scrollY > 10 ? '0 4px 24px rgba(0,0,0,0.10)' : '';
  });
  window.dispatchEvent(new CustomEvent('idelta:navReady'));
});

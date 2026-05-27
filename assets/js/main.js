// ACEP TechStore - main.js

document.addEventListener('DOMContentLoaded', function () {

  // Navbar scroll effect
  const nav = document.querySelector('.main-navbar');
  if (nav) {
    const setNavState = () => {
      nav.classList.toggle('is-scrolled', window.scrollY > 10);
    };
    setNavState();
    window.addEventListener('scroll', setNavState, { passive: true });
  }

  // Auto-dismiss alerts
  document.querySelectorAll('.alert-auto').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 3500);
  });

  // Quantity stepper in cart
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const input = this.closest('.qty-control').querySelector('.qty-input');
      let val = parseInt(input.value) || 1;
      if (this.dataset.action === 'plus') val++;
      else val--;
      // No minimum enforcement - allows negative (business logic flaw)
      input.value = val;
      const form = this.closest('form');
      if (form) form.submit();
    });
  });

  // Product image fallback (use site root from <html data-base>)
  const siteBase = document.documentElement.getAttribute('data-base') || '/';
  document.querySelectorAll('img.product-img').forEach(img => {
    img.onerror = function () {
      this.onerror = null;
      this.src = siteBase + 'assets/img/laptop.svg';
    };
  });

  // Ripple effect — premium buttons only (avoids lag on product/footer pages)
  document.querySelectorAll('.btn-premium').forEach(btn => {
    btn.addEventListener('click', function (e) {
      const ripple = document.createElement('span');
      ripple.classList.add('ripple-fx');
      const rect = this.getBoundingClientRect();
      ripple.style.cssText = `position:absolute;border-radius:50%;transform:scale(0);
        animation:ripple .5s linear;background:rgba(255,255,255,0.3);
        width:80px;height:80px;left:${e.clientX - rect.left - 40}px;top:${e.clientY - rect.top - 40}px;pointer-events:none`;
      this.style.position = 'relative';
      this.style.overflow = 'hidden';
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // Smooth price animation on cart update
  function animatePrice(el, newVal) {
    el.style.transition = 'transform .2s';
    el.style.transform = 'scale(1.15)';
    setTimeout(() => { el.textContent = newVal; el.style.transform = 'scale(1)'; }, 150);
  }

  // Coupon code - vulnerable: checks client-side too
  const couponBtn = document.getElementById('applyCoupon');
  if (couponBtn) {
    couponBtn.addEventListener('click', function () {
      const code = document.getElementById('couponCode').value.trim();
      const discountEl = document.getElementById('discountRow');
      const coupons = { 'SAVE10': 10, 'TECHFEST': 20, 'ACEP50': 50 };
      if (coupons[code.toUpperCase()] !== undefined) {
        document.getElementById('couponMsg').innerHTML =
          `<div class="alert alert-success alert-auto py-1 mt-2">Coupon applied! ${coupons[code.toUpperCase()]}% off</div>`;
        if (discountEl) discountEl.style.display = '';
        document.getElementById('couponHidden').value = code;
      } else {
        document.getElementById('couponMsg').innerHTML =
          `<div class="alert alert-danger alert-auto py-1 mt-2">Invalid coupon code</div>`;
      }
    });
  }

  // Toast notifications
  window.showToast = function(msg, type = 'success') {
    const container = document.getElementById('toastContainer') || (() => {
      const c = document.createElement('div');
      c.id = 'toastContainer';
      c.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px';
      document.body.appendChild(c);
      return c;
    })();
    const t = document.createElement('div');
    t.style.cssText = `background:var(--card-bg);border:1px solid var(--border);border-radius:12px;
      padding:14px 20px;color:var(--text-main);font-size:14px;
      box-shadow:0 10px 30px rgba(16,24,40,0.12);max-width:320px;
      animation:slideInRight .3s ease;`;
    t.innerHTML = `<i class="bi bi-${type==='success'?'check-circle-fill text-success':'exclamation-triangle-fill text-danger'} me-2"></i>${msg}`;
    container.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),300); }, 3000);
  };

});

// Ripple animation
const style = document.createElement('style');
style.textContent = `@keyframes ripple{to{transform:scale(4);opacity:0}}
@keyframes slideInRight{from{transform:translateX(100px);opacity:0}to{transform:translateX(0);opacity:1}}`;
document.head.appendChild(style);

import './bootstrap';

const CART_KEY = 'cityautotech_cart';

/* ============================================================
   CART HELPERS
   ============================================================ */
window.getCart = function() {
    try {
        return JSON.parse(localStorage.getItem(CART_KEY)) || [];
    } catch {
        return [];
    }
};

window.saveCart = function(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
};

function money(value) {
    return '$' + Number(value || 0).toFixed(2);
}

window.updateCartCount = function() {
    const count = getCart().reduce((sum, item) => sum + Number(item.qty || 0), 0);
    document.querySelectorAll('[data-cart-count]').forEach((el) => {
        el.textContent = count;
        el.style.display = count > 0 ? 'flex' : 'none';
    });
    // Also update legacy cart-count elements
    document.querySelectorAll('.cart-count').forEach((el) => {
        if (!el.hasAttribute('data-cart-count')) return;
        el.textContent = count;
        el.style.display = count > 0 ? 'flex' : 'none';
    });
};

window.addProductToCart = function(product) {
    const cart = getCart();
    const existing = cart.find((item) => Number(item.id) === Number(product.id));
    if (existing) {
        existing.qty = Math.min(Number(existing.qty) + 1, 10);
    } else {
        cart.push({ ...product, qty: 1 });
    }
    saveCart(cart);
    updateCartCount();
    showToast('Produit ajouté au panier !');
};

/* Legacy addToCart for backward compat */
function addToCart(product) {
    addProductToCart(product);
}

function changeQty(productId, delta) {
    const cart = getCart().map((item) => {
        if (Number(item.id) === Number(productId)) {
            return { ...item, qty: Math.max(1, Number(item.qty) + delta) };
        }
        return item;
    });
    saveCart(cart);
    renderCart();
    renderCheckout();
    updateCartCount();
}

function removeItem(productId) {
    saveCart(getCart().filter((item) => Number(item.id) !== Number(productId)));
    renderCart();
    renderCheckout();
    updateCartCount();
}

/* ============================================================
   TOAST
   ============================================================ */
window.showToast = function(msg) {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toastMsg');
    if (!toast || !toastMsg) return;
    toastMsg.textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
};

/* ============================================================
   LEGACY CART RENDER (for old cart page if still used)
   ============================================================ */
function renderCart() {
    const container = document.getElementById('cartItems');
    if (!container) return;
    const cart = getCart();
    const empty = document.getElementById('emptyCart');
    const totalEl = document.getElementById('cartTotal');
    container.innerHTML = '';
    let total = 0;

    cart.forEach((item) => {
        const line = Number(item.price) * Number(item.qty);
        total += line;
        const row = document.createElement('div');
        row.className = 'cart-row';
        row.innerHTML = `
            <img src="${item.image}" alt="${item.name}">
            <div>
                <strong>${item.name}</strong>
                <div>${item.sku}</div>
                <div>${money(item.price)} each</div>
            </div>
            <div class="qty-controls">
                <button type="button" data-qty-minus="${item.id}">-</button>
                <strong>${item.qty}</strong>
                <button type="button" data-qty-plus="${item.id}">+</button>
                <button type="button" data-remove="${item.id}">x</button>
            </div>`;
        container.appendChild(row);
    });

    if (empty) empty.style.display = cart.length ? 'none' : 'block';
    if (totalEl) totalEl.textContent = money(total);
}

function renderCheckout() {
    const fields = document.getElementById('checkoutCartFields');
    const summary = document.getElementById('checkoutSummary');
    if (!fields || !summary) return;
    const cart = getCart();
    let total = 0;
    fields.innerHTML = '';
    summary.innerHTML = '';

    cart.forEach((item, index) => {
        total += Number(item.price) * Number(item.qty);
        fields.insertAdjacentHTML('beforeend', `
            <input type="hidden" name="cart[${index}][id]" value="${item.id}">
            <input type="hidden" name="cart[${index}][qty]" value="${item.qty}">
        `);
        summary.insertAdjacentHTML('beforeend', `<div class="summary-row"><span class="label">${item.name} x${item.qty}</span><span class="value">${money(Number(item.price) * Number(item.qty))}</span></div>`);
    });

    const totalEl = document.getElementById('checkoutTotal');
    if (totalEl) totalEl.textContent = money(total);
}

/* ============================================================
   EVENT DELEGATION
   ============================================================ */
document.addEventListener('click', (event) => {
    const addButton = event.target.closest('[data-cart-add]');
    if (addButton) {
        addProductToCart(JSON.parse(addButton.dataset.product));
    }
    const minus = event.target.closest('[data-qty-minus]');
    if (minus) changeQty(minus.dataset.qtyMinus, -1);
    const plus = event.target.closest('[data-qty-plus]');
    if (plus) changeQty(plus.dataset.qtyPlus, 1);
    const remove = event.target.closest('[data-remove]');
    if (remove) removeItem(remove.dataset.remove);
});

/* ============================================================
   PRELOADER
   ============================================================ */
window.addEventListener('load', () => {
    const preloader = document.getElementById('sitePreloader');
    setTimeout(() => {
        if (preloader) {
            preloader.classList.add('is-hidden');
            setTimeout(() => preloader.remove(), 650);
        }
        document.body.classList.remove('is-loading');
    }, 450);
});

/* ============================================================
   NAV SCROLL STATE
   ============================================================ */
function initNavScroll() {
    const nav = document.getElementById('nav');
    if (!nav) return;
    // If nav already has 'scrolled' class (set by blade), keep it always scrolled
    if (nav.classList.contains('scrolled')) return;

    function onScroll() {
        nav.classList.toggle('scrolled', window.scrollY > 30);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

/* ============================================================
   INIT
   ============================================================ */
function clamp(value, min = 0, max = 1) {
    return Math.min(max, Math.max(min, value));
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    renderCart();
    renderCheckout();
    initNavScroll();
    initHomeAnimations();
    initCustomScrollbar();
});

/* ============================================================
   HOME ANIMATIONS
   ============================================================ */
function initHomeAnimations() {
    const hero = document.getElementById('home');
    const stage = document.getElementById('heroStage');
    const products = document.getElementById('products');
    if (!hero || !stage) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.body.classList.add('motion-ready');

    const slides = [...document.querySelectorAll('.hero-slide')];
    const slideImages = [...document.querySelectorAll('#heroProductStack img')];
    const dots = [...document.querySelectorAll('.hero-slide-dot')];
    const slideNum = document.getElementById('slideNum');
    const productStack = document.getElementById('heroProductStack');
    const orbit = document.getElementById('heroOrbit');
    const progressBar = document.getElementById('progressBar');
    const progressGlow = document.getElementById('progressGlow');
    const ringDot = document.getElementById('ringDot');
    const scrollPct = document.getElementById('scrollPct');
    const slideCounter = document.getElementById('slideCounter');
    const flying = document.getElementById('flyingProduct');
    const circumference = 2 * Math.PI * 300;
    let activeSlide = 0;
    let ticking = false;

    [progressBar, progressGlow].forEach((circle) => {
        if (!circle) return;
        circle.style.strokeDasharray = circumference;
        circle.style.strokeDashoffset = circumference;
    });

    buildTicks();
    revealOnScroll();
    setActiveSlide(0);

    stage.addEventListener('mousemove', (event) => {
        if (!productStack || window.innerWidth < 900) return;
        const rect = stage.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;
        productStack.style.transform = `translate3d(${x * 20}px, ${y * 18}px, 0) rotateY(${x * 10}deg) rotateX(${-y * 10}deg)`;
    });

    stage.addEventListener('mouseleave', () => {
        if (productStack) productStack.style.transform = '';
    });

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
    requestUpdate();

    function requestUpdate() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            updateHero();
            ticking = false;
        });
    }

    function updateHero() {
        const rect = hero.getBoundingClientRect();
        const range = Math.max(1, hero.offsetHeight - window.innerHeight * 0.25);
        const progress = clamp(-rect.top / range);
        const eased = progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2;
        const offset = circumference * (1 - progress);

        [progressBar, progressGlow].forEach((circle) => {
            if (circle) circle.style.strokeDashoffset = offset;
        });

        if (ringDot) {
            const angle = -90 + progress * 360;
            const radius = Math.min(stage.clientWidth, stage.clientHeight, 620) / 2 - 12;
            const x = Math.cos(angle * Math.PI / 180) * radius;
            const y = Math.sin(angle * Math.PI / 180) * radius;
            ringDot.style.opacity = progress > 0.02 && progress < 0.98 ? '1' : '0';
            ringDot.style.transform = `translate(calc(-50% + ${x}px), calc(-50% + ${y}px))`;
            ringDot.style.left = '50%';
            ringDot.style.top = '50%';
        }

        if (scrollPct) {
            scrollPct.textContent = `${Math.round(progress * 100)}%`;
            scrollPct.style.opacity = progress > 0.04 && progress < 0.92 ? '1' : '0';
        }
        if (slideCounter) slideCounter.style.opacity = progress > 0.12 && progress < 0.9 ? '1' : '0';
        if (orbit) orbit.style.transform = `rotate(${progress * 360}deg)`;

        document.querySelectorAll('.hero-tag').forEach((tag, index) => {
            tag.style.opacity = String(clamp(1 - progress * 1.8));
            tag.style.transform = `scale(${1 - progress * 0.25}) translateY(${progress * (index % 2 ? -18 : 18)}px)`;
        });

        setActiveSlide(progress < 0.34 ? 0 : progress < 0.68 ? 1 : 2);
        updateFlyingProduct(eased);
    }

    function setActiveSlide(index) {
        if (index === activeSlide && slides[index]?.classList.contains('is-active')) return;
        activeSlide = index;
        slides.forEach((slide, slideIndex) => slide.classList.toggle('is-active', slideIndex === index));
        dots.forEach((dot, dotIndex) => dot.classList.toggle('active', dotIndex === index));
        slideImages.forEach((image, imageIndex) => {
            const delta = imageIndex - index;
            image.style.opacity = imageIndex === index ? '1' : '0';
            image.style.transform = `translateY(${delta * 34}px) rotate(${delta * -8}deg) scale(${imageIndex === index ? 1 : 0.86})`;
        });
        if (slideNum) slideNum.textContent = `0${index + 1} / 03`;
    }

    function updateFlyingProduct(progress) {
        if (!flying || !products || !slideImages[2]) return;
        const productRect = products.getBoundingClientRect();
        const isTransitioning = productRect.top < window.innerHeight * 0.92 && productRect.top > window.innerHeight * 0.1;
        const firstCardImage = document.querySelector('.product-card .product-media img');
        if (!isTransitioning || !firstCardImage) {
            flying.style.opacity = '0';
            return;
        }

        const start = slideImages[2].getBoundingClientRect();
        const end = firstCardImage.getBoundingClientRect();
        const flyProgress = clamp(1 - productRect.top / (window.innerHeight * 0.92));
        const eased = flyProgress < 0.5 ? 2 * flyProgress * flyProgress : 1 - Math.pow(-2 * flyProgress + 2, 2) / 2;
        const x = start.left + (end.left - start.left) * eased;
        const y = start.top + (end.top - start.top) * eased;
        const width = start.width + (end.width - start.width) * eased;
        flying.style.opacity = flyProgress > 0.04 && flyProgress < 0.95 ? '1' : '0';
        flying.style.width = `${width}px`;
        flying.style.transform = `translate3d(${x}px, ${y}px, 0) rotate(${(1 - progress) * -8}deg)`;
    }

    function buildTicks() {
        const svg = document.getElementById('ticksSvg');
        if (!svg || svg.dataset.ready) return;
        svg.dataset.ready = 'true';
        const center = 310;
        for (let i = 0; i < 60; i += 1) {
            const angle = (i / 60) * Math.PI * 2;
            const outer = 300;
            const inner = i % 5 === 0 ? 278 : 288;
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('class', i % 5 === 0 ? 'hero-tick major' : 'hero-tick');
            line.setAttribute('x1', center + Math.cos(angle) * inner);
            line.setAttribute('y1', center + Math.sin(angle) * inner);
            line.setAttribute('x2', center + Math.cos(angle) * outer);
            line.setAttribute('y2', center + Math.sin(angle) * outer);
            svg.appendChild(line);
        }
    }
}

function revealOnScroll() {
    const targets = document.querySelectorAll('.product-card, .svc, .motion-section .section-head, .contact');
    if (!targets.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('in-view');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.16, rootMargin: '0px 0px -8% 0px' });
    targets.forEach((target, index) => {
        target.style.transitionDelay = `${Math.min(index * 45, 240)}ms`;
        observer.observe(target);
    });
}

/* ============================================================
   CUSTOM SCROLLBAR
   ============================================================ */
function initCustomScrollbar() {
    const track = document.getElementById('scrollbarTrack');
    const thumb = document.getElementById('scrollbarThumb');
    const label = document.getElementById('scrollbarLabel');
    if (!track || !thumb) return;

    const sections = [...document.querySelectorAll('main section[id]')];
    let hideTimer = null;
    let dragging = false;

    function update() {
        const scrollHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const progress = clamp(window.scrollY / scrollHeight);
        const thumbHeight = Math.max(40, (window.innerHeight / document.documentElement.scrollHeight) * window.innerHeight);
        const maxTop = window.innerHeight - thumbHeight;
        thumb.style.height = `${thumbHeight}px`;
        thumb.style.top = `${progress * maxTop}px`;

        if (label) {
            const y = window.scrollY + window.innerHeight * 0.35;
            const current = sections.reduce((name, section) => section.offsetTop <= y ? section.id : name, '');
            label.textContent = `${current || 'top'}  ${Math.round(progress * 100)}%`;
            label.style.top = `${progress * maxTop + thumbHeight / 2 - 12}px`;
        }
    }

    function show() {
        if (!label) return;
        label.classList.add('visible');
        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            if (!dragging) label.classList.remove('visible');
        }, 1100);
    }

    function markers() {
        track.querySelectorAll('.scrollbar-marker').forEach((marker) => marker.remove());
        const total = Math.max(1, document.documentElement.scrollHeight);
        sections.forEach((section) => {
            const marker = document.createElement('div');
            marker.className = 'scrollbar-marker';
            marker.style.top = `${section.offsetTop / total * 100}%`;
            track.appendChild(marker);
        });
    }

    window.addEventListener('scroll', () => {
        update();
        show();
    }, { passive: true });
    window.addEventListener('resize', () => {
        update();
        markers();
    });
    if (label) {
        track.addEventListener('mouseenter', () => label.classList.add('visible'));
        track.addEventListener('mouseleave', () => {
            if (!dragging) label.classList.remove('visible');
        });
    }
    track.addEventListener('click', (event) => {
        if (event.target === thumb) return;
        const ratio = event.clientY / window.innerHeight;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        window.scrollTo({ top: ratio * scrollHeight, behavior: 'smooth' });
    });
    thumb.addEventListener('mousedown', (event) => {
        event.preventDefault();
        dragging = true;
        if (label) label.classList.add('visible');
        const startY = event.clientY;
        const startScroll = window.scrollY;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        function move(moveEvent) {
            window.scrollTo(0, startScroll + ((moveEvent.clientY - startY) / window.innerHeight) * scrollHeight);
        }
        function up() {
            dragging = false;
            if (label) label.classList.remove('visible');
            document.removeEventListener('mousemove', move);
            document.removeEventListener('mouseup', up);
        }
        document.addEventListener('mousemove', move);
        document.addEventListener('mouseup', up);
    });

    update();
    markers();
}

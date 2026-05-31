<?php
// favorites.php — صفحة المفضلة
$pageTitle  = 'المفضلة';
$activePage = 'favorites';
$rootPath   = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
            gap: 14px;
        }

        .product-card { width: 100%; flex: unset; }

        .btn-remove-fav {
            position: absolute;
            top: 9px;
            left: 9px;
            background: rgba(255,255,255,0.92);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: var(--danger);
            cursor: pointer;
            transition: var(--transition);
            z-index: 10;
            box-shadow: var(--shadow-sm);
        }

        .btn-remove-fav:hover {
            background: #fee2e2;
            transform: scale(1.1);
        }

        .product-card.removing {
            transform: scale(0.85);
            opacity: 0;
            transition: transform .3s ease, opacity .3s ease;
        }
    </style>
</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container-main">
    <div class="page-hero">
        <div class="page-hero-icon"><svg class="icon" aria-hidden="true"><use href="#icon-heart"></use></svg></div>
        <div>
            <h1 class="page-hero" style="padding:0;background:none;box-shadow:none;margin:0;display:block;font-size:20px;font-weight:900;">قائمة المفضلة</h1>
            <p>منتجاتك المحفوظة في مكان واحد</p>
        </div>
    </div>
    <div class="favorites-grid" id="favoritesContainer">
        <div class="empty-state" style="grid-column:1/-1;">
            <svg class="icon icon-spin" aria-hidden="true"><use href="#icon-spinner"></use></svg>
            <p>جاري تحميل المفضلة...</p>
        </div>
    </div>
</div>

<!-- نافذة المنتج -->
<div class="modal-overlay" id="productModalOverlay" onclick="closeProductModal()"></div>
<div class="product-modal" id="productModal">
    <button class="modal-close" onclick="closeProductModal()"><svg class="icon" aria-hidden="true"><use href="#icon-xmark"></use></svg></button>
    <div class="modal-img-box">
        <img id="modalProductImage" src="" alt="صورة المنتج" loading="lazy">
    </div>
    <div class="modal-body">
        <h2 class="modal-title" id="modalProductName">اسم المنتج</h2>
        <div class="modal-min-order"><svg class="icon" aria-hidden="true"><use href="#icon-circle-info"></use></svg> أقل كمية: <span id="modalMinOrder">1</span></div>
        <p class="modal-desc" id="modalProductDesc">...</p>
        <div class="modal-price-row">
            <span class="modal-price-label">السعر الإجمالي:</span>
            <span class="modal-price-value"><span id="modalTotalPrice">0</span> د.ع</span>
        </div>
        <div class="modal-actions">
            <div class="qty-selector">
                <button class="qty-btn" onclick="changeModalQty(1)"><svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg></button>
                <span class="qty-display" id="modalQtyDisplay">1</span>
                <button class="qty-btn" id="modalMinusBtn" onclick="changeModalQty(-1)"><svg class="icon" aria-hidden="true"><use href="#icon-minus"></use></svg></button>
            </div>
            <button class="modal-add-btn" onclick="addToCartFromModal()">
                <svg class="icon" aria-hidden="true"><use href="#icon-cart-plus"></use></svg> أضف إلى السلة
            </button>
        </div>
    </div>
</div>

<script type="module">
import { initializeApp }  from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
import { getFirestore, collection, getDocs }
    from "https://www.gstatic.com/firebasejs/10.8.1/firebase-firestore.js";
import { firebaseConfig, WHATSAPP_NUMBER } from "./assets/js/firebase-config.js";
import { getFavs, saveFavs, renderCart, updateCartBadge, escHtml, addToCart }
    from "./assets/js/cart.js";

window.WHATSAPP_NUMBER    = WHATSAPP_NUMBER;
window.globalProductsList = [];
let currentModalProduct   = null;
let currentModalQty       = 1;

window.toggleNotifications = () =>
    document.getElementById('notifDropdown')?.classList.toggle('active');

const app = initializeApp(firebaseConfig);
const db  = getFirestore(app);

/* ── تحميل المفضلة ── */
async function loadFavorites() {
    const favs      = getFavs();
    const container = document.getElementById('favoritesContainer');

    if (!favs.length) { showEmpty(); return; }

    try {
        const snap = await getDocs(collection(db, "products"));
        let html   = '';

        snap.forEach(doc => {
            const p = { id: doc.id, ...doc.data() };
            window.globalProductsList.push(p);

            if (!favs.includes(p.id)) return;

            const minOrder  = parseInt(p.minOrder) || 1;
            const available = p.isAvailable !== false;
            const opacity   = available ? '1' : '0.55';
            const cursor    = available ? 'cursor:pointer' : 'cursor:default';
            const stockBadge= available ? '' : `<span style="color:var(--danger);font-size:11px;font-weight:800;display:block;">نفذ المخزون</span>`;
            const hasDisc   = p.discountPrice && p.discountPrice < p.price;
            const priceHtml = hasDisc
                ? `<span class="product-price">${p.discountPrice.toLocaleString()} د.ع <span style="text-decoration:line-through;color:var(--text-muted);font-size:11px;font-weight:600;">${p.price.toLocaleString()}</span></span>`
                : `<span class="product-price">${p.price.toLocaleString()} د.ع</span>`;

            html += `
            <div class="product-card" id="fav-${p.id}" style="opacity:${opacity};${cursor}"
                 ${available ? `onclick="openProductModal('${p.id}')"` : ''}>
                <button class="btn-remove-fav"
                        onclick="event.stopPropagation(); removeFromFavorites('${p.id}')"
                        title="إزالة من المفضلة">
                    <svg class="icon" aria-hidden="true"><use href="#icon-heart-crack"></use></svg>
                </button>
                <img src="${escHtml(p.imageUrl||'')}" alt="${escHtml(p.name)}" class="product-img" loading="lazy">
                <div class="product-info">
                    <h3>${escHtml(p.name)}</h3>
                    ${stockBadge}
                    <p class="product-desc">${escHtml(p.desc||'')}</p>
                    ${minOrder > 1 ? `<div class="min-order-badge"><svg class="icon" aria-hidden="true"><use href="#icon-box-open"></use></svg> أقل كمية: ${minOrder}</div>` : ''}
                    <div class="price-row">
                        ${priceHtml}
                        <button class="btn-add-cart"
                            ${!available ? 'disabled' : `onclick="event.stopPropagation();openProductModal('${p.id}')"`}
                            aria-label="أضف للسلة">
                            <svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg>
                        </button>
                    </div>
                </div>
            </div>`;
        });

        container.innerHTML = html || '';
        if (!html) showEmpty();
        updateCartBadge();
    } catch(err) {
        console.error(err);
        container.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">
            <svg class="icon" aria-hidden="true"><use href="#icon-triangle-exclamation"></use></svg>
            <p>حدث خطأ أثناء جلب البيانات</p>
        </div>`;
    }
}

function showEmpty() {
    document.getElementById('favoritesContainer').innerHTML = `
    <div class="empty-state" style="grid-column:1/-1;">
        <svg class="icon" aria-hidden="true"><use href="#icon-heart"></use></svg>
        <h3>قائمة المفضلة فارغة</h3>
        <p>لم تقم بإضافة أي منتج إلى المفضلة حتى الآن.</p>
        <a href="./" class="btn-primary"><svg class="icon" aria-hidden="true"><use href="#icon-store"></use></svg> تصفح المنتجات</a>
    </div>`;
}

window.removeFromFavorites = (id) => {
    let favs = getFavs().filter(f => f !== id);
    saveFavs(favs);
    const card = document.getElementById(`fav-${id}`);
    if (card) {
        card.classList.add('removing');
        setTimeout(() => {
            card.remove();
            if (!favs.length) showEmpty();
        }, 300);
    }
};

/* ── Modal ── */
window.openProductModal = (id) => {
    const prod = window.globalProductsList.find(p => p.id === id);
    if (!prod) return;
    const minOrder = parseInt(prod.minOrder) || 1;
    const effPrice = (prod.discountPrice && prod.discountPrice < prod.price) ? prod.discountPrice : prod.price;
    currentModalProduct = { ...prod, minOrder, effPrice };
    currentModalQty     = minOrder;
    document.getElementById('modalProductImage').src        = prod.imageUrl || '';
    document.getElementById('modalProductName').textContent = prod.name;
    document.getElementById('modalProductDesc').textContent = prod.desc || '';
    document.getElementById('modalMinOrder').textContent    = minOrder;
    updateModalDisplay();
    document.getElementById('productModalOverlay').classList.add('active');
    document.getElementById('productModal').classList.add('active');
};

window.closeProductModal = () => {
    document.getElementById('productModal').classList.remove('active');
    document.getElementById('productModalOverlay').classList.remove('active');
    currentModalProduct = null;
};

window.changeModalQty = (a) => {
    if (!currentModalProduct) return;
    const n = currentModalQty + a;
    if (n < currentModalProduct.minOrder) return;
    currentModalQty = n;
    updateModalDisplay();
};

function updateModalDisplay() {
    document.getElementById('modalQtyDisplay').textContent = currentModalQty;
    document.getElementById('modalTotalPrice').textContent =
        (currentModalQty * currentModalProduct.effPrice).toLocaleString();
    document.getElementById('modalMinusBtn').disabled = (currentModalQty <= currentModalProduct.minOrder);
}

window.addToCartFromModal = () => {
    if (!currentModalProduct) return;
    addToCart({
        id: currentModalProduct.id, name: currentModalProduct.name,
        price: currentModalProduct.effPrice, imageUrl: currentModalProduct.imageUrl,
        qty: currentModalQty, minOrder: currentModalProduct.minOrder
    });
    closeProductModal();
    document.getElementById('cartSidebar')?.classList.add('active');
    document.getElementById('cartOverlay')?.classList.add('active');
};

loadFavorites();
</script>

<!-- ─── Footer ─── -->
<footer style="background:var(--card-bg);border-top:1px solid #edf2f7;text-align:center;padding:18px 20px;margin-top:30px;font-size:13px;color:var(--text-muted);font-weight:600;">
    جميع الحقوق محفوظة لـ <strong style="color:var(--primary);">سحر الطبيعة</strong> © 2026
</footer>
</body>
</html>

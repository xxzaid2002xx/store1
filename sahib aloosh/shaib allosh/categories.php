<?php
// categories.php — صفحة الأقسام
$pageTitle  = 'الأقسام';
$activePage = 'categories';
$rootPath   = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .page-header {
            max-width: 800px;
            margin: 28px auto 20px;
            padding: 0 20px;
            text-align: center;
        }

        .category-list {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px 30px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .category-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--card-bg);
            padding: 14px 16px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            border-color: var(--primary);
            transform: translateX(-4px);
            box-shadow: var(--shadow-md);
        }

        .cat-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cat-icon {
            width: 48px;
            height: 48px;
            background: var(--bg-color);
            color: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .category-card:hover .cat-icon {
            background: var(--primary);
            color: #fff;
        }

        .cat-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-main);
        }

        .cat-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .cat-arrow {
            width: 32px;
            height: 32px;
            background: var(--bg-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 13px;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .category-card:hover .cat-arrow {
            background: var(--accent);
            color: #fff;
        }
    </style>
</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title">تصفح أقسام المتجر</h1>
    <p class="page-subtitle">اختار القسم اللي تريده وشوف كل منتجاتنا المتوفرة بيه.</p>
</div>

<div class="category-list" id="categoriesListContainer">
    <div class="empty-state">
        <svg class="icon icon-spin" aria-hidden="true"><use href="#icon-spinner"></use></svg>
        <p>جاري تحميل الأقسام...</p>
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
            <span class="modal-price-label">سعر المفرد:</span>
            <span class="modal-price-value"><span id="modalProductPrice">0</span> د.ع</span>
        </div>
        <div class="modal-actions">
            <div class="qty-selector">
                <button class="qty-btn" onclick="changeModalQty(1)"><svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg></button>
                <input type="number" class="qty-display" id="modalQtyInput" value="1" min="1"
                       inputmode="numeric"
                       style="width:54px;border:none;background:transparent;text-align:center;font-family:inherit;outline:none;-moz-appearance:textfield;">
                <span class="qty-display" id="modalQtyDisplay" style="display:none;">1</span>
                <button class="qty-btn" id="modalMinusBtn" onclick="changeModalQty(-1)"><svg class="icon" aria-hidden="true"><use href="#icon-minus"></use></svg></button>
            </div>
            <button class="modal-add-btn" onclick="confirmAddToCart()">
                <svg class="icon" aria-hidden="true"><use href="#icon-cart-plus"></use></svg>
                إضافة للسلة — <span id="modalTotalPrice">0</span> د.ع
            </button>
        </div>
    </div>
</div>

<script type="module">
import { initializeApp }  from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
import { getFirestore, collection, onSnapshot, query, orderBy }
    from "https://www.gstatic.com/firebasejs/10.8.1/firebase-firestore.js";
import { firebaseConfig, WHATSAPP_NUMBER } from "./assets/js/firebase-config.js";
import { getCart, saveCart, addToCart, renderCart, updateCartBadge, escHtml, requireWebLogin }
    from "./assets/js/cart.js";

window.WHATSAPP_NUMBER     = WHATSAPP_NUMBER;
window.globalProductsList  = [];
let currentModalProduct    = null;
let currentModalQty        = 1;

const app = initializeApp(firebaseConfig);
const db  = getFirestore(app);

window.toggleNotifications = () =>
    document.getElementById('notifDropdown')?.classList.toggle('active');

/* ── أيقونات الأقسام ── */
const catIcons = [
    'leaf', 'fire', 'mortar-pestle', 'star',
    'heart', 'box-open', 'location-dot', 'leaf'
];

/* ── جلب الأقسام ── */
const container = document.getElementById('categoriesListContainer');
onSnapshot(query(collection(db, "categories"), orderBy("createdAt", "asc")), snap => {
    container.innerHTML = '';

    // قسم "الكل"
    container.innerHTML += buildCatCard('products.php?category=%D8%A7%D9%84%D9%83%D9%84', 'كل المنتجات', 'تصفح جميع المنتجات المتوفرة', 'layer-group');

    snap.forEach(doc => {
        const data = doc.data();
        const name = data.name;
        container.innerHTML += buildCatCard(
            `products.php?category=${encodeURIComponent(name)}`,
            name,
            'عرض منتجات هذا القسم',
            'box-open',
            data.imageUrl || ''
        );
    });

    if (snap.empty) {
        container.innerHTML += `
            <div class="empty-state">
                <svg class="icon" aria-hidden="true"><use href="#icon-box-open"></use></svg>
                <h3>لا توجد أقسام بعد</h3>
                <p>سيتم إضافة الأقسام قريباً</p>
            </div>`;
    }
});

function buildCatCard(href, title, subtitle, icon, imageUrl) {
    // imageUrl: صورة القسم المرفوعة (أولوية) — وإلا أيقونة SVG افتراضية
    let iconHtml;
    if (imageUrl) {
        iconHtml = `<img src="${escHtml(imageUrl)}" alt="${escHtml(title)}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">`;
    } else if (icon && /\p{Emoji}/u.test(icon)) {
        iconHtml = `<span style="font-size:22px;line-height:1;">${icon}</span>`;
    } else {
        iconHtml = `<svg class="icon icon-lg" aria-hidden="true"><use href="#icon-${icon}"></use></svg>`;
    }
    return `
    <a href="${href}" class="category-card">
        <div class="cat-info">
            <div class="cat-icon">${iconHtml}</div>
            <div>
                <div class="cat-title">${escHtml(title)}</div>
                <div class="cat-sub">${escHtml(subtitle)}</div>
            </div>
        </div>
        <div class="cat-arrow"><svg class="icon" aria-hidden="true"><use href="#icon-chevron-left"></use></svg></div>
    </a>`;
}

/* ── Modal ── */
window.openProductModal = (id) => {
    const prod = window.globalProductsList.find(p => p.id === id);
    if (!prod) return;
    const minOrder = parseInt(prod.minOrder) || 1;
    currentModalProduct = { ...prod, minOrder };
    currentModalQty     = minOrder;
    document.getElementById('modalProductImage').src        = prod.imageUrl || '';
    document.getElementById('modalProductName').textContent = prod.name;
    document.getElementById('modalProductDesc').textContent = prod.desc || '';
    document.getElementById('modalProductPrice').textContent= prod.price.toLocaleString();
    document.getElementById('modalMinOrder').textContent    = minOrder;
    updateModalDisplay();
    document.getElementById('productModalOverlay').classList.add('active');
    document.getElementById('productModal').classList.add('active');
};

window.closeProductModal = () => {
    document.getElementById('productModal').classList.remove('active');
    document.getElementById('productModalOverlay').classList.remove('active');
};

window.changeModalQty = (a) => {
    if (!currentModalProduct) return;
    const n = currentModalQty + a;
    if (n < currentModalProduct.minOrder) return;
    currentModalQty = n;
    updateModalDisplay();
};

function updateModalDisplay() {
    const inp = document.getElementById('modalQtyInput');
    if (inp && document.activeElement !== inp) inp.value = currentModalQty; // لا نُربك الكتابة
    // الإجمالي = سعر القطعة × الكمية
    document.getElementById('modalTotalPrice').textContent  =
        (currentModalQty * currentModalProduct.price).toLocaleString();
    document.getElementById('modalMinusBtn').disabled = (currentModalQty <= currentModalProduct.minOrder);
}
// تفعيل كتابة الكمية يدوياً بالكيبورد في نافذة المنتج
(function bindModalQty(){
    const inp = document.getElementById('modalQtyInput');
    if (!inp) return;
    inp.addEventListener('input', e => {
        if (!currentModalProduct) return;
        const n = parseInt(e.target.value);
        if (n && n > 0) { currentModalQty = n; updateModalDisplay(); }
    });
    inp.addEventListener('blur', () => {
        if (!currentModalProduct) return;
        if (!currentModalQty || currentModalQty < currentModalProduct.minOrder)
            currentModalQty = currentModalProduct.minOrder;
        updateModalDisplay();
    });
})();

window.confirmAddToCart = () => {
    if (!currentModalProduct) return;
    if (!requireWebLogin()) return; // يتطلّب تسجيل الدخول
    addToCart({
        id: currentModalProduct.id, name: currentModalProduct.name,
        price: currentModalProduct.price, imageUrl: currentModalProduct.imageUrl,
        qty: currentModalQty, minOrder: currentModalProduct.minOrder
    });
    closeProductModal();
    document.getElementById('cartSidebar')?.classList.add('active');
    document.getElementById('cartOverlay')?.classList.add('active');
};
</script>

<!-- ─── Footer ─── -->
<footer style="background:var(--card-bg);border-top:1px solid #edf2f7;text-align:center;padding:18px 20px;margin-top:30px;font-size:13px;color:var(--text-muted);font-weight:600;">
    جميع الحقوق محفوظة لـ <strong style="color:var(--primary);">سحر الطبيعة</strong> © 2026
</footer>
</body>
</html>

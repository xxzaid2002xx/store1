<?php
$category   = $_GET['category'] ?? 'الكل';
$pageTitle  = htmlspecialchars($category) . ' — صاحب علوش';
$activePage = 'categories';
$rootPath   = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .page-toolbar {
            max-width: 1200px; margin: 0 auto;
            padding: 16px 20px 0;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
        }
        .back-btn {
            width:40px;height:40px;border-radius:50%;
            background:var(--card-bg);border:1px solid var(--border-color,#DDE4DF);
            display:flex;align-items:center;justify-content:center;
            color:var(--primary);font-size:17px;cursor:pointer;transition:.2s;flex-shrink:0;
        }
        .back-btn:hover{background:var(--primary);color:#fff;border-color:var(--primary);}
        .search-bar {
            flex:1;min-width:200px;position:relative;
        }
        .search-bar input {
            width:100%;padding:10px 40px 10px 14px;
            border:1.5px solid var(--border-color,#DDE4DF);border-radius:30px;
            font-family:inherit;font-size:14px;outline:none;
            background:#fff;transition:.2s;
        }
        .search-bar input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(26,61,43,.08);}
        .search-bar svg{position:absolute;right:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);}
        .results-info{font-size:13px;color:var(--text-muted);font-weight:600;padding:0 20px;margin:10px auto 0;max-width:1200px;}

        .products-grid {
            max-width:1200px;margin:14px auto 0;padding:0 20px;
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(185px,1fr));
            gap:16px;
        }
        @media(max-width:480px){
            .products-grid{grid-template-columns:repeat(2,1fr);gap:12px;padding:0 14px;}
        }

        /* بطاقة المنتج */
        .pc{
            background:#fff;border-radius:14px;overflow:hidden;
            border:1px solid var(--border-color,#DDE4DF);
            box-shadow:0 2px 8px rgba(14,42,28,.06);
            transition:.22s;cursor:pointer;display:flex;flex-direction:column;
        }
        .pc:hover{transform:translateY(-3px);box-shadow:0 6px 18px rgba(14,42,28,.12);}
        .pc-img-wrap{position:relative;aspect-ratio:1/1;overflow:hidden;background:#f8faf8;}
        .pc-img{width:100%;height:100%;object-fit:contain;padding:8px;transition:.3s;}
        .pc:hover .pc-img{transform:scale(1.04);}
        .pc-badge{position:absolute;top:8px;right:8px;background:rgba(255,255,255,.95);
            color:var(--primary);padding:3px 9px;border-radius:20px;font-size:10px;font-weight:800;
            border:1px solid rgba(26,61,43,.15);}
        .pc-disc{position:absolute;top:8px;left:8px;background:var(--danger);
            color:#fff;padding:3px 8px;border-radius:20px;font-size:10px;font-weight:900;}
        .out-overlay{position:absolute;bottom:8px;left:50%;transform:translateX(-50%);
            background:rgba(220,38,38,.88);color:#fff;padding:3px 12px;
            border-radius:20px;font-size:10px;font-weight:800;white-space:nowrap;}
        .pc-fav{position:absolute;top:8px;left:8px;width:28px;height:28px;border-radius:50%;
            background:rgba(255,255,255,.88);display:flex;align-items:center;justify-content:center;
            font-size:13px;color:var(--text-muted);border:none;cursor:pointer;
            box-shadow:0 1px 4px rgba(0,0,0,.1);transition:.2s;z-index:2;}
        .pc-fav:hover,.pc-fav.active{color:var(--danger);}
        .pc-body{padding:10px 11px 12px;flex:1;display:flex;flex-direction:column;}
        .pc-name{font-size:13px;font-weight:800;color:var(--text-main);
            display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
            min-height:36px;margin-bottom:4px;}
        .pc-min{font-size:10px;color:#9A6E3A;background:rgba(201,168,75,.12);
            padding:2px 8px;border-radius:5px;display:inline-block;margin-bottom:6px;}
        .pc-row{display:flex;justify-content:space-between;align-items:center;margin-top:auto;}
        .pc-price{font-weight:900;color:var(--accent);font-size:13px;}
        .pc-old{text-decoration:line-through;color:var(--text-muted);font-size:10px;display:block;}
        .pc-add{background:var(--primary);color:#fff;border:none;
            width:30px;height:30px;border-radius:8px;cursor:pointer;
            display:flex;align-items:center;justify-content:center;transition:.2s;}
        .pc-add:hover{background:var(--primary-dark);}
        .pc-add:disabled{background:#cbd5e1;cursor:not-allowed;}

        /* Skeleton loader */
        .skeleton{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);
            background-size:200% 100%;animation:shimmer 1.4s infinite;border-radius:10px;}
        @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
        .sk-card{background:#fff;border-radius:14px;overflow:hidden;
            border:1px solid #eee;box-shadow:0 2px 8px rgba(0,0,0,.05);}
        .sk-img{height:170px;}
        .sk-body{padding:12px;}
        .sk-line{height:12px;margin-bottom:8px;}
        .sk-line.short{width:60%;}

        /* زر تحميل المزيد */
        .load-more-wrap{text-align:center;padding:28px 20px 10px;}
        .load-more-btn{
            background:linear-gradient(135deg,#1A3D2B,#2D6045);
            color:#fff;border:none;padding:13px 36px;border-radius:30px;
            font-family:inherit;font-size:14px;font-weight:800;cursor:pointer;
            transition:.22s;box-shadow:0 4px 14px rgba(26,61,43,.25);
            display:inline-flex;align-items:center;gap:8px;
        }
        .load-more-btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(26,61,43,.32);}
        .load-more-btn:disabled{opacity:.6;cursor:not-allowed;transform:none;}
        .load-more-btn .spin{animation:spin .7s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg)}}
        .end-msg{color:var(--text-muted);font-size:13px;font-weight:600;padding:20px;}
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-toolbar">
    <button class="back-btn" onclick="history.back()" aria-label="رجوع">
        <svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg>
    </button>
    <h1 class="page-title" style="margin:0;font-size:18px;" id="catTitle">
        <?= htmlspecialchars($category) ?>
    </h1>
    <div class="search-bar">
        <svg class="icon" style="width:16px;height:16px;" aria-hidden="true"><use href="#icon-magnifying-glass"></use></svg>
        <input type="search" id="searchInput" placeholder="ابحث في المنتجات..." oninput="handleSearch(this.value)" autocomplete="off">
    </div>
</div>

<div class="results-info" id="resultsInfo"></div>
<div class="products-grid" id="productsGrid"></div>
<div class="load-more-wrap" id="loadMoreWrap" style="display:none;">
    <button class="load-more-btn" id="loadMoreBtn" onclick="loadMore()">
        <svg class="icon" style="width:16px;height:16px;" aria-hidden="true"><use href="#icon-arrow-down"></use></svg>
        تحميل المزيد
    </button>
</div>

<!-- نافذة المنتج -->
<div class="modal-overlay" id="productModalOverlay" onclick="closeProductModal()"></div>
<div class="product-modal" id="productModal">
    <button class="modal-close" onclick="closeProductModal()">
        <svg class="icon" aria-hidden="true"><use href="#icon-xmark"></use></svg>
    </button>
    <div class="modal-img-box"><img id="modalProductImage" src="" alt="" loading="lazy"></div>
    <div class="modal-body">
        <h2 class="modal-title" id="modalProductName"></h2>
        <div class="modal-min-order">
            <svg class="icon" aria-hidden="true"><use href="#icon-circle-info"></use></svg>
            أقل كمية: <span id="modalMinOrder">1</span>
        </div>
        <p class="modal-desc" id="modalProductDesc"></p>
        <div class="modal-price-row">
            <span class="modal-price-label">السعر:</span>
            <span class="modal-price-value"><span id="modalProductPrice">0</span> د.ع</span>
        </div>
        <div class="modal-actions">
            <div class="qty-selector">
                <button class="qty-btn" onclick="mQty(1)">
                    <svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg>
                </button>
                <input type="number" class="qty-display" id="mQtyInput" value="1" min="1" inputmode="numeric"
                       style="width:54px;border:none;background:transparent;text-align:center;font-family:inherit;outline:none;">
                <button class="qty-btn" id="mMinusBtn" onclick="mQty(-1)">
                    <svg class="icon" aria-hidden="true"><use href="#icon-minus"></use></svg>
                </button>
            </div>
            <button class="modal-add-btn" onclick="mAdd()">
                <svg class="icon" aria-hidden="true"><use href="#icon-cart-plus"></use></svg>
                إضافة للسلة
            </button>
        </div>
    </div>
</div>

<footer style="background:var(--card-bg);border-top:1px solid #edf2f7;text-align:center;padding:18px;margin-top:30px;font-size:13px;color:var(--text-muted);font-weight:600;">
    جميع الحقوق محفوظة لـ <strong style="color:var(--primary)">سحر الطبيعة</strong> © <?= date('Y') ?>
</footer>

<script type="module">
import { initializeApp }  from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
import { getFirestore, collection, query, where, orderBy, limit, startAfter, getDocs }
    from "https://www.gstatic.com/firebasejs/10.8.1/firebase-firestore.js";
import { firebaseConfig, WHATSAPP_NUMBER } from "./assets/js/firebase-config.js";
import { getFavs, saveFavs, addToCart, updateCartBadge, requireWebLogin, escHtml }
    from "./assets/js/cart.js";

window.WHATSAPP_NUMBER = WHATSAPP_NUMBER;
window.toggleNotifications = () =>
    document.getElementById('notifDropdown')?.classList.toggle('active');

const PAGE_SIZE  = 24;
const CACHE_KEY  = 'sah_prod_cache';
const category   = new URLSearchParams(location.search).get('category') || 'الكل';

const app = initializeApp(firebaseConfig);
const db  = getFirestore(app);

// Fallback إذا لم تُحمّل requireWebLogin من cart.js
if (!window.requireWebLogin) {
    window.requireWebLogin = () => {
        const c = localStorage.getItem('sahib_alosh_customer');
        if (c) return true;
        alert('يرجى تسجيل الدخول أولاً');
        window.location.href = 'account/auth';
        return false;
    };
}

// ─── State ───────────────────────────────────────────────
let loadedProducts = [];   // كل المنتجات المحمّلة حتى الآن
let lastDoc        = null; // cursor للصفحة التالية
let isLoading      = false;
let noMore         = false;
let searchQuery    = '';
let CMP = null, CQty = 1; // Modal

// ─── Cache في sessionStorage لتجنّب القراءة المكررة ───────
const cacheKey = `${CACHE_KEY}_${category}`;
function getCache() {
    try {
        const c = sessionStorage.getItem(cacheKey);
        return c ? JSON.parse(c) : null;
    } catch { return null; }
}
function setCache(data, noMoreFlag) {
    try {
        sessionStorage.setItem(cacheKey, JSON.stringify({ data, noMore: noMoreFlag, ts: Date.now() }));
    } catch {}
}

// ─── بناء Query مع Filter ────────────────────────────────
function buildQuery(startAfterDoc = null) {
    const col = collection(db, "products");
    const constraints = [];
    if (category !== 'الكل') {
        constraints.push(where("category", "==", category));
    }
    constraints.push(orderBy("createdAt", "desc"));
    constraints.push(limit(PAGE_SIZE));
    if (startAfterDoc) constraints.push(startAfter(startAfterDoc));
    return query(col, ...constraints);
}

// ─── Skeleton أثناء التحميل ──────────────────────────────
function showSkeletons(count = 8) {
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = Array.from({length: count}, () => `
        <div class="sk-card">
            <div class="sk-img skeleton"></div>
            <div class="sk-body">
                <div class="sk-line skeleton"></div>
                <div class="sk-line short skeleton"></div>
            </div>
        </div>`).join('');
}

// ─── بناء HTML بطاقة منتج ────────────────────────────────
function cardHTML(p) {
    const favs    = getFavs();
    const avail   = p.isAvailable !== false;
    const isFav   = favs.includes(p.id) ? 'active' : '';
    const hasD    = p.discountPrice && p.discountPrice < p.price;
    const dPct    = hasD ? Math.round((1 - p.discountPrice/p.price)*100) : 0;
    const min     = parseInt(p.minOrder)||1;

    const leftIcon = hasD
        ? `<span class="pc-disc">-${dPct}%</span>`
        : `<button class="pc-fav ${isFav}" onclick="toggleFav(this,'${p.id}');event.stopPropagation();" aria-label="مفضلة">
               <svg class="icon" aria-hidden="true"><use href="#icon-heart"></use></svg>
           </button>`;

    const priceHtml = hasD
        ? `<div><span class="pc-price">${p.discountPrice.toLocaleString()} د.ع</span>
               <span class="pc-old">${p.price.toLocaleString()} د.ع</span></div>`
        : `<span class="pc-price">${p.price.toLocaleString()} د.ع</span>`;

    const addBtn = avail
        ? `<button class="pc-add" onclick="event.stopPropagation();openM('${p.id}')" aria-label="أضف">
               <svg class="icon" aria-hidden="true" style="width:14px;height:14px;"><use href="#icon-plus"></use></svg>
           </button>`
        : `<button class="pc-add" disabled aria-label="نفذ" style="background:#e2e8f0;font-size:11px;width:auto;padding:0 8px;">نفذ</button>`;

    return `
    <div class="pc" style="${avail?'':'opacity:.58;'}"
         onclick="${avail?`openM('${p.id}')`:`''`}">
        <div class="pc-img-wrap">
            <img class="pc-img" src="${escHtml(p.imageUrl||'')}" alt="${escHtml(p.name)}" loading="lazy">
            <span class="pc-badge">${escHtml(p.category||'')}</span>
            ${leftIcon}
            ${!avail?'<div class="out-overlay">نفذ المخزون</div>':''}
        </div>
        <div class="pc-body">
            <div class="pc-name">${escHtml(p.name)}</div>
            <span class="pc-min">أقل: ${min} ${escHtml(p.unit||'قطعة')}</span>
            <div class="pc-row">${priceHtml}${addBtn}</div>
        </div>
    </div>`;
}

// ─── رسم المنتجات على الشاشة ─────────────────────────────
function renderProducts(prods, append = false) {
    const grid = document.getElementById('productsGrid');
    const html = prods.map(cardHTML).join('');
    if (append) {
        grid.insertAdjacentHTML('beforeend', html);
    } else {
        grid.innerHTML = html || emptyHTML();
    }
    updateInfo();
}

function emptyHTML() {
    return `<div class="empty-state" style="grid-column:1/-1;">
        <svg class="icon" aria-hidden="true"><use href="#icon-box-open"></use></svg>
        <h3>لا توجد منتجات</h3>
        <p>لا توجد منتجات في هذا القسم حالياً</p>
    </div>`;
}

function updateInfo() {
    const info = document.getElementById('resultsInfo');
    const vis  = searchQuery ? visible() : loadedProducts;
    if (!vis.length) { info.textContent = ''; return; }
    const suffix = noMore || searchQuery
        ? `${vis.length} منتج`
        : `${loadedProducts.length} منتج (اسحب لأسفل لتحميل المزيد)`;
    info.textContent = `يُعرض: ${suffix}`;
}

function visible() {
    if (!searchQuery) return loadedProducts;
    const q = normAr(searchQuery);
    return loadedProducts.filter(p => smartMatch(p.name + ' ' + (p.category||''), q));
}

// ─── تحميل الدفعة الأولى ─────────────────────────────────
async function firstLoad() {
    // جرّب الكاش أولاً (إذا عمره أقل من 5 دقائق)
    const cached = getCache();
    if (cached && Date.now() - cached.ts < 5 * 60 * 1000) {
        loadedProducts = cached.data;
        noMore         = cached.noMore;
        lastDoc        = null; // لا يوجد cursor للكاش
        renderProducts(loadedProducts);
        toggleLoadMore();
        return;
    }

    showSkeletons();
    await loadBatch(false);
}

// ─── تحميل دفعة من Firebase ──────────────────────────────
async function loadBatch(append = true) {
    if (isLoading || noMore) return;
    isLoading = true;

    const btn = document.getElementById('loadMoreBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `<svg class="icon spin" style="width:16px;height:16px;"><use href="#icon-spinner"></use></svg> جاري التحميل...`;
    }

    try {
        const snap = await getDocs(buildQuery(append ? lastDoc : null));

        if (snap.empty || snap.docs.length < PAGE_SIZE) {
            noMore = true;
        }

        const batch = [];
        snap.docs.forEach(doc => {
            const p = { id: doc.id, ...doc.data() };
            batch.push(p);
        });

        if (snap.docs.length > 0) {
            lastDoc = snap.docs[snap.docs.length - 1];
        }

        if (append) {
            loadedProducts = [...loadedProducts, ...batch];
            renderProducts(batch, true);
        } else {
            loadedProducts = batch;
            renderProducts(loadedProducts, false);
        }

        setCache(loadedProducts, noMore);
    } catch(err) {
        console.error('loadBatch error:', err);
        if (!append) {
            document.getElementById('productsGrid').innerHTML = `
                <div class="empty-state" style="grid-column:1/-1;">
                    <svg class="icon" aria-hidden="true"><use href="#icon-triangle-exclamation"></use></svg>
                    <p>تعذّر التحميل، تحقّق من الاتصال</p>
                    <button onclick="firstLoad()" class="btn-primary">إعادة المحاولة</button>
                </div>`;
        }
    } finally {
        isLoading = false;
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<svg class="icon" style="width:16px;height:16px;" aria-hidden="true"><use href="#icon-arrow-down"></use></svg> تحميل المزيد`;
        }
        toggleLoadMore();
        updateCartBadge();
    }
}

function toggleLoadMore() {
    const wrap = document.getElementById('loadMoreWrap');
    if (!wrap) return;
    if (!searchQuery && !noMore && loadedProducts.length >= PAGE_SIZE) {
        wrap.style.display = 'block';
    } else {
        wrap.style.display = 'none';
    }
}

window.loadMore = () => loadBatch(true);

// ─── بحث ذكي على المنتجات المحمّلة ──────────────────────
function normAr(s) {
    return (s||'').toLowerCase().trim()
        .replace(/[ً-ْـ]/g,'')
        .replace(/[إأآا]/g,'ا').replace(/ى/g,'ي').replace(/ة/g,'ه')
        .replace(/\s+/g,' ');
}
function smartMatch(name, q) {
    return normAr(name).includes(q);
}

let searchTimer;
window.handleSearch = (val) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        searchQuery = val.trim();
        const results = visible();
        renderProducts(results, false);
        toggleLoadMore();
    }, 220);
};

// ─── Modal ────────────────────────────────────────────────
window.openM = (id) => {
    const p = loadedProducts.find(x => x.id === id);
    if (!p) return;
    const min   = parseInt(p.minOrder)||1;
    const price = p.discountPrice && p.discountPrice < p.price ? p.discountPrice : p.price;
    CMP = {...p, minOrder:min, effPrice:price}; CQty = min;
    document.getElementById('modalProductImage').src        = p.imageUrl||'';
    document.getElementById('modalProductName').textContent = p.name;
    document.getElementById('modalProductDesc').textContent = p.desc||'لا يوجد وصف إضافي.';
    document.getElementById('modalProductPrice').textContent= price.toLocaleString();
    document.getElementById('modalMinOrder').textContent    = min;
    const inp = document.getElementById('mQtyInput');
    if (inp) inp.value = min;
    updM();
    document.getElementById('productModalOverlay').classList.add('active');
    document.getElementById('productModal').classList.add('active');
};
window.closeProductModal = () => {
    document.getElementById('productModal').classList.remove('active');
    document.getElementById('productModalOverlay').classList.remove('active');
};
window.mQty = (a) => {
    if (!CMP) return;
    const n = CQty + a; if (n < CMP.minOrder) return;
    CQty = n;
    const inp = document.getElementById('mQtyInput');
    if (inp && document.activeElement !== inp) inp.value = CQty;
    updM();
};
function updM() {
    if (!CMP) return;
    document.getElementById('mMinusBtn').disabled = CQty <= CMP.minOrder;
}
// كتابة الكمية يدوياً
const qInp = document.getElementById('mQtyInput');
if (qInp) {
    qInp.addEventListener('input', e => { const n=parseInt(e.target.value); if(n&&n>0) CQty=n; });
    qInp.addEventListener('blur', () => { if(!CMP||CQty<CMP.minOrder){CQty=CMP?.minOrder||1;qInp.value=CQty;} });
}
window.mAdd = () => {
    if (!CMP) return;
    if (!requireWebLogin()) return;
    addToCart({id:CMP.id,name:CMP.name,price:CMP.effPrice,
        imageUrl:CMP.imageUrl,qty:CQty,minOrder:CMP.minOrder,unit:CMP.unit||'قطعة'});
    closeProductModal();
    document.getElementById('cartSidebar')?.classList.add('active');
    document.getElementById('cartOverlay')?.classList.add('active');
};
// مفضلة
window.toggleFav = (btn, id) => {
    const favs = getFavs(), i = favs.indexOf(id);
    if (i===-1){favs.push(id);btn.classList.add('active');}
    else{favs.splice(i,1);btn.classList.remove('active');}
    saveFavs(favs);
};

// ─── تشغيل ───────────────────────────────────────────────
firstLoad();
</script>
</body>
</html>

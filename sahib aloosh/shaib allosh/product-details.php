<?php
$pageTitle  = 'تفاصيل المنتج';
$activePage = '';
$rootPath   = '';
// Ultramsg config (يمكن تغييرها من الإعدادات)
$ULTRAMSG_INSTANCE = 'instance123'; // غيّر هذا
$ULTRAMSG_TOKEN    = 'your_token';  // غيّر هذا
$WHATSAPP_STORE    = '9647735066659';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .details-wrap { max-width: 1100px; margin: 24px auto; padding: 0 20px 40px; }
        .back-nav { margin-bottom: 18px; }
        .back-nav button {
            background: var(--card-bg); border: 1px solid #e2e8f0;
            padding: 8px 16px; border-radius: 10px; font-size: 13px;
            font-weight: 700; color: var(--text-muted); cursor: pointer;
            display: inline-flex; align-items: center; gap: 7px;
            transition: var(--transition);
        }
        .back-nav button:hover { color: var(--primary); border-color: var(--primary); }

        .product-layout {
            display: flex; flex-wrap: wrap; gap: 28px;
            background: var(--card-bg); padding: 24px;
            border-radius: 20px; box-shadow: var(--shadow-sm);
        }
        .img-side { flex: 1; min-width: 280px; }
        .main-img-box {
            border-radius: 16px; overflow: hidden;
            background: var(--bg-color); padding: 16px;
        }
        .main-img-box img {
            width: 100%; max-height: 380px;
            object-fit: contain; display: block; margin: 0 auto;
        }

        /* أزرار المشاركة */
        .share-actions {
            display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap;
        }
        .share-btn {
            flex: 1; min-width: 120px; padding: 10px 12px;
            border-radius: 10px; font-size: 13px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 7px; transition: var(--transition);
            border: 1.5px solid; text-decoration: none;
        }
        .share-wa  { background:#25D366; color:#fff; border-color:#25D366; }
        .share-wa:hover { background:#1da851; }
        .share-copy { background:#f1f5f9; color:var(--text-main); border-color:#e2e8f0; }
        .share-copy:hover { background:#e2e8f0; }
        .share-more { background:#f1f5f9; color:var(--text-main); border-color:#e2e8f0; }
        .share-more:hover { background:#e2e8f0; }

        /* جانب المعلومات */
        .info-side { flex: 1.5; min-width: 280px; }
        .product-title { font-size: 22px; font-weight: 900; color: var(--text-main); margin-bottom: 10px; line-height: 1.4; }
        .product-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-category { background: rgba(44,95,45,0.1); color: var(--primary); }
        .badge-instock  { background: rgba(56,161,105,0.12); color:#276749; }
        .badge-outstock { background: rgba(229,62,62,0.1); color:var(--danger); }
        .badge-minorder { background: rgba(221,107,32,0.1); color:#C05621; }
        .badge-discount { background: rgba(229,62,62,0.1); color:var(--danger); font-size:13px; }

        .desc-box { background: var(--bg-color); border-radius: 12px; padding: 14px 16px; margin-bottom: 18px; }
        .desc-box p { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

        .price-box { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .price-label { font-size: 14px; color: var(--text-muted); font-weight: 700; }
        .price-value { font-size: 26px; font-weight: 900; color: var(--accent); }
        .price-old   { text-decoration: line-through; color: var(--text-muted); font-size: 16px; }

        .qty-row { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
        .qty-label { font-size: 14px; font-weight: 700; color: var(--text-main); }
        .qty-ctrl {
            display: flex; align-items: center; gap: 8px;
            border: 2px solid #edf2f7; border-radius: 11px;
            padding: 4px 8px; background: #fff;
        }
        .qty-ctrl button {
            width: 32px; height: 32px; background: var(--bg-color);
            border: none; border-radius: 8px; font-size: 18px;
            font-weight: bold; color: var(--primary); cursor: pointer;
            transition: var(--transition); display: flex; align-items: center; justify-content: center;
        }
        .qty-ctrl button:hover { background: var(--primary); color: #fff; }
        .qty-ctrl button:disabled { opacity:.4; cursor:not-allowed; }
        .qty-ctrl button:disabled:hover { background: var(--bg-color); color: var(--primary); }
        .qty-display { font-size: 17px; font-weight: 900; width: 44px; text-align: center; }

        .total-row {
            display: flex; align-items: center; justify-content: space-between;
            background: var(--bg-color); padding: 11px 16px;
            border-radius: 11px; margin-bottom: 18px;
        }
        .total-label { font-size: 14px; color: var(--text-muted); font-weight: 700; }
        .total-value { font-size: 17px; font-weight: 900; color: var(--accent); }

        .add-to-cart-btn {
            width: 100%; background: var(--primary); color: #fff;
            border: none; padding: 14px; border-radius: 13px;
            font-size: 16px; font-weight: 800; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 9px;
            transition: var(--transition); margin-bottom: 12px;
        }
        .add-to-cart-btn:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .add-to-cart-btn:disabled { background: #a0aec0; cursor: not-allowed; transform: none; }

        /* زر أبلغني */
        .notify-btn {
            width: 100%; background: #fff8f0;
            border: 1.5px solid var(--accent); color: #C05621;
            padding: 12px; border-radius: 12px; font-size: 14px;
            font-weight: 800; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: var(--transition);
        }
        .notify-btn:hover { background: var(--accent); color: #fff; }
        .notify-btn.registered { background: rgba(44,95,45,0.1); border-color: var(--primary); color: var(--primary); }

        /* نافذة أبلغني */
        .notify-modal {
            position: fixed; inset:0;
            background: rgba(0,0,0,0.5);
            z-index: 3000; display:none;
            align-items: center; justify-content: center;
            backdrop-filter: blur(3px);
        }
        .notify-modal.active { display:flex; }
        .notify-card {
            background: var(--card-bg);
            border-radius: 18px; padding: 28px 24px;
            width: 92%; max-width: 400px;
            box-shadow: var(--shadow-lg);
            animation: popIn .3s ease;
        }
        @keyframes popIn { from{transform:scale(.9);opacity:0} to{transform:scale(1);opacity:1} }
        .notify-card h3 { font-size:18px; font-weight:900; margin-bottom:6px; }
        .notify-card p  { font-size:13px; color:var(--text-muted); margin-bottom:18px; }
        .notify-input {
            width:100%; padding:12px 14px;
            border:1.5px solid #e2e8f0; border-radius:11px;
            font-size:14px; font-family:inherit; outline:none;
            transition: var(--transition); margin-bottom:12px;
        }
        .notify-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(44,95,45,.09); }
        .notify-submit {
            width:100%; background:var(--whatsapp);
            color:#fff; border:none; padding:13px;
            border-radius:11px; font-size:15px; font-weight:700;
            cursor:pointer; display:flex; align-items:center;
            justify-content:center; gap:9px; transition:var(--transition);
        }
        .notify-submit:hover { background:#1da851; }
        .notify-cancel {
            width:100%; background:#f1f5f9; color:var(--text-muted);
            border:none; padding:11px; border-radius:11px;
            font-size:14px; font-weight:700; cursor:pointer;
            margin-top:8px; transition:var(--transition);
        }
        .notify-cancel:hover { background:#e2e8f0; }

        /* Toast */
        .toast-local {
            position:fixed; bottom:calc(var(--bottom-nav-h,68px)+20px);
            left:50%; transform:translateX(-50%) translateY(20px);
            background:#1e293b; color:#fff; padding:11px 22px;
            border-radius:30px; font-size:14px; font-weight:700;
            opacity:0; transition: all .3s; z-index:9999; white-space:nowrap;
        }
        .toast-local.show { opacity:1; transform:translateX(-50%) translateY(0); }
        .toast-local.success { background:var(--primary); }
        .toast-local.error   { background:var(--danger); }

        @media(max-width:600px) {
            .product-layout { padding:16px; gap:18px; }
            .product-title  { font-size:18px; }
            .price-value    { font-size:22px; }
        }
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="details-wrap">
    <div class="back-nav">
        <button onclick="history.back()">
            <svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg>
            رجوع
        </button>
    </div>

    <div id="loadingState" style="text-align:center;padding:60px 20px;">
        <svg class="icon icon-spin" style="width:36px;height:36px;color:var(--primary);" aria-hidden="true">
            <use href="#icon-spinner"></use>
        </svg>
        <p style="margin-top:12px;color:var(--text-muted);">جاري تحميل تفاصيل المنتج...</p>
    </div>

    <div id="productContent" style="display:none;">
        <div class="product-layout">
            <!-- الصورة -->
            <div class="img-side">
                <div class="main-img-box">
                    <img id="prodImg" src="" alt="صورة المنتج" loading="eager">
                </div>
                <!-- أزرار المشاركة -->
                <div class="share-actions">
                    <button class="share-btn share-wa" id="shareWaBtn">
                        <svg class="icon" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
                        واتساب
                    </button>
                    <button class="share-btn share-copy" id="shareCopyBtn">
                        🔗 نسخ الرابط
                    </button>
                    <button class="share-btn share-more" id="shareDownloadBtn">
                        <svg class="icon" aria-hidden="true"><use href="#icon-download"></use></svg>
                        تحميل الصورة
                    </button>
                    <button class="share-btn share-more" id="shareMoreBtn">
                        <svg class="icon" aria-hidden="true"><use href="#icon-share-nodes"></use></svg>
                        مشاركة
                    </button>
                </div>
            </div>

            <!-- التفاصيل -->
            <div class="info-side">
                <h1 class="product-title" id="prodName">—</h1>
                <div class="product-badges" id="prodBadges"></div>
                <div class="desc-box">
                    <p id="prodDesc">لا يوجد وصف إضافي.</p>
                </div>
                <div class="price-box">
                    <span class="price-label">السعر:</span>
                    <span class="price-value" id="prodPriceDisplay">0 د.ع</span>
                </div>

                <div class="qty-row">
                    <span class="qty-label">الكمية:</span>
                    <div class="qty-ctrl">
                        <button onclick="changeQty(1)">
                            <svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg>
                        </button>
                        <input type="number" class="qty-display" id="qtyInput" value="1" min="1"
                               inputmode="numeric"
                               style="width:54px;border:none;background:transparent;text-align:center;font-family:inherit;outline:none;-moz-appearance:textfield;">
                        <span class="qty-display" id="qtyDisplay" style="display:none;">1</span>
                        <button onclick="changeQty(-1)" id="minusBtn">
                            <svg class="icon" aria-hidden="true"><use href="#icon-minus"></use></svg>
                        </button>
                    </div>
                </div>

                <div class="total-row">
                    <span class="total-label">الإجمالي:</span>
                    <span class="total-value"><span id="totalPriceDisplay">0</span> د.ع</span>
                </div>

                <button class="add-to-cart-btn" id="addCartBtn" onclick="confirmAddToCart()">
                    <svg class="icon" aria-hidden="true"><use href="#icon-cart-plus"></use></svg>
                    أضف إلى السلة
                </button>

                <!-- زر الطلب المباشر عبر واتساب (مثل التطبيق) -->
                <a id="orderWaBtn" href="#"
                   style="display:flex;align-items:center;justify-content:center;gap:8px;
                          background:#25D366;color:#fff;text-decoration:none;
                          padding:14px;border-radius:13px;font-size:15px;font-weight:800;
                          margin-bottom:12px;">
                    <svg viewBox="0 0 175 176" width="18" height="18"><path fill="#fff" d="M87.6 0C39.3 0 0 39.3 0 87.6c0 15.4 4 29.8 11 42.4L0 175.6l47.2-12.4C59.4 170.3 73.2 174 87.6 174c48.3 0 87.6-39.3 87.6-87.6S135.9 0 87.6 0zm40.2 104.5c-2.2-1.1-13-6.4-15-7.1-2-.7-3.5-1.1-4.9 1.1s-5.7 7.1-6.9 8.6-2.5 1.6-4.7.5c-12.9-6.4-21.4-11.5-30-26.1-2.3-3.9.2-3.6 6.4-12 .7-1.4.4-2.7-.2-3.7-.5-1.1-4.9-11.8-6.7-16.2-1.8-4.3-3.6-3.7-4.9-3.8h-4.2c-1.4 0-3.7.5-5.7 2.7-1.9 2.1-7.4 7.2-7.4 17.6s7.6 20.4 8.6 21.8c1.1 1.4 14.9 22.8 36.1 32 13.4 5.8 18.7 6.3 25.4 5.3 4.1-.6 12.7-5.2 14.5-10.2 1.8-5 1.8-9.3 1.2-10.2-.5-1-1.9-1.5-4.1-2.6z"/></svg>
                    طلب عبر واتساب
                </a>

                <!-- زر أبلغني عند التوفر (يظهر للمنتجات المنفذة فقط) -->
                <button class="notify-btn" id="notifyBtn" style="display:none;" onclick="notifyMeDirect()">
                    🔔 أبلغني عند توفر هذا المنتج
                </button>
            </div>
        </div>
    </div>
</div>

<!-- نافذة أبلغني -->
<div class="notify-modal" id="notifyModal">
    <div class="notify-card">
        <h3>🔔 أبلغني عند التوفر</h3>
        <p>أدخل رقم هاتفك وسنرسل لك رسالة واتساب فور توفر المنتج في المخزن.</p>
        <input type="tel" class="notify-input" id="notifyPhone"
               placeholder="07XXXXXXXXX" maxlength="11" dir="ltr">
        <input type="text" class="notify-input" id="notifyName"
               placeholder="اسمك (اختياري)">
        <button class="notify-submit" id="notifySubmitBtn" onclick="submitNotifyRequest()">
            <svg class="icon" aria-hidden="true"><use href="#icon-whatsapp"></use></svg>
            تسجيل الطلب
        </button>
        <button class="notify-cancel" onclick="closeNotifyModal()">إلغاء</button>
    </div>
</div>

<!-- Toast -->
<div class="toast-local" id="toastMsg"></div>

<!-- footer -->
<footer class="site-footer" style="background:var(--card-bg);border-top:1px solid #edf2f7;text-align:center;padding:18px;margin-top:30px;font-size:13px;color:var(--text-muted);font-weight:600;">
    جميع الحقوق محفوظة لـ <strong>سحر الطبيعة</strong> © <?= date('Y') ?>
</footer>

<script type="module">
import { initializeApp }  from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
import { getFirestore, doc, getDoc, addDoc, collection, serverTimestamp,
    query, where, getDocs, updateDoc }
    from "https://www.gstatic.com/firebasejs/10.8.1/firebase-firestore.js";
import { firebaseConfig, WHATSAPP_NUMBER } from "./assets/js/firebase-config.js";
import { getCart, saveCart, renderCart, updateCartBadge, escHtml, requireWebLogin } from "./assets/js/cart.js";

window.WHATSAPP_NUMBER = WHATSAPP_NUMBER;
window.toggleNotifications = () => document.getElementById('notifDropdown')?.classList.toggle('active');

const ULTRAMSG_INSTANCE = "<?= $ULTRAMSG_INSTANCE ?>";
const ULTRAMSG_TOKEN    = "<?= $ULTRAMSG_TOKEN ?>";
const STORE_WA          = "<?= $WHATSAPP_STORE ?>";

const app = initializeApp(firebaseConfig);
const db  = getFirestore(app);

const productId = new URLSearchParams(window.location.search).get('id');
if (!productId) window.location.href = './';

let currentProduct = null;
let currentQty     = 1;

/* ─── Toast ─── */
function showToast(msg, type='success') {
    const t = document.getElementById('toastMsg');
    t.textContent = msg; t.className = `toast-local show ${type}`;
    setTimeout(() => t.classList.remove('show'), 3200);
}

/* ─── جلب المنتج ─── */
try {
    const snap = await getDoc(doc(db, "products", productId));
    if (!snap.exists()) { window.location.href = './'; throw new Error('not-found'); }
    currentProduct = { id: snap.id, ...snap.data() };
    currentQty = parseInt(currentProduct.minOrder)||1;
    renderProduct();
    document.getElementById('loadingState').style.display  = 'none';
    document.getElementById('productContent').style.display = 'block';
    document.title = currentProduct.name + ' | عطاريات صاحب علوش';
} catch(err) {
    console.error(err);
    document.getElementById('loadingState').innerHTML = `
        <div style="color:var(--danger);font-size:16px;">❌ حدث خطأ أثناء التحميل</div>`;
}

function renderProduct() {
    const p = currentProduct;
    const min = parseInt(p.minOrder)||1;
    const available = p.isAvailable !== false;

    document.getElementById('prodImg').src = p.imageUrl||'';
    document.getElementById('prodName').textContent = p.name;
    document.getElementById('prodDesc').textContent = p.desc||'لا يوجد وصف إضافي.';

    // السعر مع الخصم
    const priceEl = document.getElementById('prodPriceDisplay');
    if (p.discountPrice && p.discountPrice < p.price) {
        priceEl.innerHTML = `${p.discountPrice.toLocaleString()} د.ع <span class="price-old">${p.price.toLocaleString()} د.ع</span>`;
    } else {
        priceEl.textContent = p.price.toLocaleString() + ' د.ع';
    }

    // الـ badges
    const badges = document.getElementById('prodBadges');
    badges.innerHTML = `
        <span class="badge badge-category">${escHtml(p.category||'')}</span>
        <span class="badge ${available?'badge-instock':'badge-outstock'}">
            ${available ? '✅ متوفر' : '❌ نفذ المخزون'}
        </span>
        ${p.discountPrice ? `<span class="badge badge-discount">خصم ${Math.round((1-p.discountPrice/p.price)*100)}%</span>` : ''}
        <span class="badge badge-minorder">📦 أقل طلب: ${min} ${escHtml(p.unit||'قطعة')}</span>`;

    updateQtyDisplay();
    bindQtyInput();

    if (!available) {
        document.getElementById('addCartBtn').disabled = true;
        document.getElementById('addCartBtn').textContent = 'نفذ المخزون';
        document.getElementById('notifyBtn').style.display = 'flex';
    }

    // ─── رابط الصفحة (رابط الويب الصحيح يُستخدم في المشاركة) ───
    const pageUrl = `https://sahiballoush.shop/product-details.php?id=${currentProduct.id}`;
    const price   = (p.discountPrice || p.price).toLocaleString();
    const unit    = p.unit || 'قطعة';
    const shareText = `🌿 ${p.name}\nمن متجر صاحب علوش للأعشاب والكوزمتك\n💰 السعر: ${price} د.ع / ${unit}${p.desc ? '\n\n'+p.desc : ''}\n\n🔗 ${pageUrl}\nللطلب عبر واتساب: ${STORE_WA}`;

    // زر الطلب المباشر عبر واتساب (مثل التطبيق تماماً)
    const waOrderMsg = `🛒 طلب منتج من متجر صاحب علوش\n━━━━━━━━━━━━━\n🌿 ${p.name}\n💰 السعر: ${price} د.ع / ${unit}\n📦 أقل طلب: ${parseInt(p.minOrder)||1} ${unit}\n\n🔗 ${pageUrl}`;
    document.getElementById('orderWaBtn').href = `https://wa.me/${STORE_WA}?text=${encodeURIComponent(waOrderMsg)}`;
    document.getElementById('orderWaBtn').target = '_blank';

    // ─── أزرار المشاركة ───
    document.getElementById('shareWaBtn').onclick = () => {
        window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(shareText)}`, '_blank');
    };
    document.getElementById('shareCopyBtn').onclick = async () => {
        try {
            await navigator.clipboard.writeText(pageUrl);
            showToast('✅ تم نسخ الرابط!');
        } catch { showToast('❌ فشل النسخ', 'error'); }
    };
    document.getElementById('shareMoreBtn').onclick = () => {
        if (navigator.share) {
            navigator.share({ title: p.name, text: `اكتشف ${p.name} في متجر صاحب علوش!`, url: pageUrl });
        } else {
            window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(shareText)}`, '_blank');
        }
    };
    // تحميل صورة المنتج مباشرة
    document.getElementById('shareDownloadBtn').onclick = async () => {
        if (!p.imageUrl) { showToast('لا توجد صورة', 'error'); return; }
        try {
            const res  = await fetch(p.imageUrl);
            const blob = await res.blob();
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = (p.name || 'product').replace(/[^\w؀-ۿ]+/g, '_') + '.jpg';
            document.body.appendChild(a); a.click(); a.remove();
            URL.revokeObjectURL(a.href);
            showToast('✅ تم تحميل الصورة');
        } catch {
            // fallback: فتح الصورة في تبويب جديد ليحفظها المستخدم يدوياً
            window.open(p.imageUrl, '_blank');
        }
    };

    updateCartBadge();
    renderCart();
}

/* ─── الكمية ─── */
function updateQtyDisplay() {
    if (!currentProduct) return;
    const price = currentProduct.discountPrice || currentProduct.price;
    const inp = document.getElementById('qtyInput');
    if (inp && document.activeElement !== inp) inp.value = currentQty; // لا نُربك الكتابة
    // الإجمالي = سعر القطعة × الكمية
    document.getElementById('totalPriceDisplay').textContent = (currentQty * price).toLocaleString();
    const mb = document.getElementById('minusBtn');
    if (mb) mb.disabled = currentQty <= (parseInt(currentProduct.minOrder)||1);
}
// تفعيل كتابة الكمية يدوياً بالكيبورد
function bindQtyInput() {
    const inp = document.getElementById('qtyInput');
    if (!inp) return;
    inp.addEventListener('input', e => {
        const n = parseInt(e.target.value);
        if (n && n > 0) { currentQty = n; updateQtyDisplay(); }
    });
    inp.addEventListener('blur', () => {
        const min = parseInt(currentProduct.minOrder) || 1;
        if (!currentQty || currentQty < min) currentQty = min;
        updateQtyDisplay();
    });
}
window.changeQty = a => {
    if (!currentProduct?.isAvailable) return;
    const n = currentQty + a;
    if (n < (parseInt(currentProduct.minOrder)||1)) return;
    currentQty = n;
    updateQtyDisplay();
};

/* ─── إضافة للسلة ─── */
window.confirmAddToCart = () => {
    if (!currentProduct || currentProduct.isAvailable===false) return;
    if (!requireWebLogin()) return; // يتطلّب تسجيل الدخول
    const cart  = getCart();
    const found = cart.findIndex(i => i.id===currentProduct.id);
    const price = currentProduct.discountPrice||currentProduct.price;
    if (found>-1) cart[found].qty += currentQty;
    else cart.push({ id:currentProduct.id, name:currentProduct.name,
        price, imageUrl:currentProduct.imageUrl, qty:currentQty, minOrder:parseInt(currentProduct.minOrder)||1 });
    saveCart(cart); renderCart(); updateCartBadge();
    document.getElementById('cartSidebar')?.classList.add('active');
    document.getElementById('cartOverlay')?.classList.add('active');
};

/* ─── أبلغني عند التوفر — مطابق للتطبيق (يتطلّب تسجيل دخول + stock_requests) ─── */
window.notifyMeDirect = async () => {
    const customer = (()=>{try{return JSON.parse(localStorage.getItem('sahib_alosh_customer'))||null;}catch{return null;}})();
    if (!customer || !customer.phone) {
        if (confirm('يجب تسجيل الدخول لتفعيل التنبيه.\nهل تريد الانتقال لصفحة تسجيل الدخول؟'))
            window.location.href = 'account/auth';
        return;
    }
    const btn = document.getElementById('notifyBtn');
    btn.disabled = true; btn.textContent = '⏳ جاري التسجيل...';
    try {
        // طلب واحد لكل (منتج + زبون): نُعيد تفعيل السابق أو ننشئ جديداً (مثل التطبيق)
        const q = query(collection(db, "stock_requests"),
            where("productId", "==", currentProduct.id),
            where("customerPhone", "==", customer.phone));
        const snap = await getDocs(q);
        if (snap.empty) {
            await addDoc(collection(db, "stock_requests"), {
                productId:     currentProduct.id,
                productName:   currentProduct.name,
                customerPhone: customer.phone,
                customerName:  customer.name || '',
                status:        'pending',
                createdAt:     serverTimestamp()
            });
        } else {
            await updateDoc(snap.docs[0].ref, { status: 'pending', productName: currentProduct.name });
        }
        btn.textContent = '✅ تم تسجيل طلبك';
        btn.classList.add('registered');
        showToast('✅ تم تسجيل طلبك! سنخبرك عند التوفر.');
    } catch (err) {
        console.error(err);
        showToast('❌ حدث خطأ، حاول مجدداً', 'error');
        btn.disabled = false; btn.textContent = '🔔 أبلغني عند توفر هذا المنتج';
    }
};

/* ─── (نافذة الإدخال القديمة لم تعد مستخدمة) ─── */
window.openNotifyModal  = () => document.getElementById('notifyModal').classList.add('active');
window.closeNotifyModal = () => document.getElementById('notifyModal').classList.remove('active');

window.submitNotifyRequest = async () => {
    const phone = document.getElementById('notifyPhone').value.trim();
    const name  = document.getElementById('notifyName').value.trim()||'عزيزي العميل';
    const btn   = document.getElementById('notifySubmitBtn');

    if (phone.length < 10) { showToast('❌ أدخل رقم هاتف صحيح', 'error'); return; }

    btn.disabled = true; btn.textContent = '⏳ جاري التسجيل...';

    try {
        // 1. حفظ الطلب في Firebase
        await addDoc(collection(db, "notifyRequests"), {
            productId:    currentProduct.id,
            productName:  currentProduct.name,
            customerPhone: phone,
            customerName:  name,
            createdAt:    serverTimestamp()
        });

        // 2. إرسال رسالة واتساب تأكيد عبر Ultramsg
        const msg = `مرحباً ${name} 👋\n\nتم تسجيل طلبك بنجاح! ✅\nسيتم إرسال إشعار لك فور توفر منتج:\n🌿 ${currentProduct.name}\n\nشكراً لثقتك بمتجر صاحب علوش 🌱`;
        
        let cleanPhone = phone.startsWith('0') ? '964'+phone.slice(1) : phone;
        if (!cleanPhone.startsWith('964')) cleanPhone = '964'+cleanPhone;

        // Ultramsg API
        if (ULTRAMSG_INSTANCE !== 'instance123') {
            await fetch(`https://api.ultramsg.com/${ULTRAMSG_INSTANCE}/messages/chat`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    token: ULTRAMSG_TOKEN,
                    to:    cleanPhone,
                    body:  msg
                })
            });
        }

        closeNotifyModal();
        document.getElementById('notifyBtn').textContent = '✅ تم تسجيل طلبك';
        document.getElementById('notifyBtn').classList.add('registered');
        showToast('✅ تم تسجيل طلبك! سنخبرك عند التوفر.');
    } catch(err) {
        console.error(err);
        showToast('❌ حدث خطأ، حاول مجدداً', 'error');
    }
    btn.disabled=false;
    btn.innerHTML = '<svg class="icon" aria-hidden="true"><use href="#icon-whatsapp"></use></svg> تسجيل الطلب';
};
</script>
</body>
</html>

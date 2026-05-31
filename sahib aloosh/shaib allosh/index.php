<?php
$pageTitle  = 'الرئيسية';
$activePage = 'home';
$rootPath   = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<?php include 'includes/head.php'; ?>
<style>
/* ─── البانر - مثل الصورة تماماً ─── */
.banner-wrap {
    max-width: 1200px;
    margin: 16px auto 0;
    padding: 0 16px;
}
.banner-inner {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    background: linear-gradient(135deg,#1a3d1b,#2C5F2D);
    box-shadow: 0 6px 24px rgba(0,0,0,.15);
}
.s-track {
    display: flex;
    transition: transform .5s cubic-bezier(.4,0,.2,1);
}
.s-slide {
    min-width: 100%;
    flex-shrink: 0;
}
.s-slide img {
    width: 100%;
    height: auto;
    max-height: 420px;
    display: block;
    object-fit: cover;
    object-position: center;
}
@media(max-width:768px){
    .s-slide img {
        max-height: 220px;
    }
}
.s-ph {
    width: 100%;
    min-height: 200px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 10px; padding: 36px 24px; text-align: center;
    color: #fff;
}
.s-ph h2 { font-size: clamp(16px,3vw,32px); font-weight:900; margin:0; }
.s-ph p  { font-size: clamp(12px,1.5vw,16px); opacity:.85; margin:0; }
.s-dots {
    position: absolute; bottom:10px; left:50%;
    transform: translateX(-50%);
    display: flex; gap:6px; z-index:5;
}
.s-dot {
    width:7px; height:7px; border-radius:50%;
    background:rgba(255,255,255,.5);
    cursor:pointer; transition:.3s; border:none; padding:0;
}
.s-dot.on { background:#fff; width:20px; border-radius:4px; }
.s-nav {
    position:absolute; top:50%; transform:translateY(-50%);
    background:rgba(0,0,0,.25); backdrop-filter:blur(4px);
    border:none; color:#fff;
    width:36px; height:36px; border-radius:50%;
    font-size:20px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    z-index:5; transition:.22s;
}
.s-nav:hover{background:rgba(0,0,0,.5);}
.s-nav.prev{right:10px;} .s-nav.next{left:10px;}

/* ─── أقسام ─── */
.home-section {
    max-width:1200px; margin:28px auto 0; padding:0 16px;
}
.sec-head {
    display:flex; align-items:center;
    justify-content:space-between;
    margin-bottom:18px; padding-bottom:12px;
    border-bottom:2.5px solid #edf2f7;
}
.sec-head-title {
    display:flex; align-items:center;
    gap:10px; font-size:18px; font-weight:900;
    color:var(--text-main);
}
.sec-emoji { font-size:22px; }
.sec-link {
    color:var(--primary); font-size:13px; font-weight:700;
    text-decoration:none; display:flex; align-items:center; gap:4px;
    white-space:nowrap;
}
.sec-link:hover{text-decoration:underline;}

/* ─── Scroll أفقي للأقسام الثلاثة ─── */
.p-grid {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding-bottom: 10px;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.p-grid::-webkit-scrollbar { display: none; }

/* ─── كارد مربع ─── */
.pc {
    background:var(--card-bg);
    border-radius:14px; overflow:hidden;
    box-shadow:var(--shadow-sm);
    border:1px solid rgba(0,0,0,.04);
    transition:var(--transition);
    position:relative; display:flex;
    flex-direction:column; cursor:pointer;
    /* عرض ثابت للـ scroll الأفقي */
    width: 200px;
    flex: 0 0 200px;
    scroll-snap-align: start;
}
@media(max-width:480px){
    .pc { width: 165px; flex: 0 0 165px; }
}
.pc:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);}
.pc-img {
    width:100%; aspect-ratio:1/1;
    object-fit:contain; background:#fafafa;
    padding:10px; border-bottom:1px solid #f0f0f0;
}
.p-badge {
    position:absolute; top:8px; right:8px;
    background:rgba(255,255,255,.95); color:var(--primary);
    padding:2px 9px; border-radius:20px;
    font-size:10px; font-weight:800; z-index:2;
}
.d-badge {
    position:absolute; top:8px; left:8px;
    background:var(--danger); color:#fff;
    padding:2px 8px; border-radius:20px;
    font-size:10px; font-weight:900; z-index:3;
}
.fav-btn {
    position:absolute; top:8px; left:8px;
    background:rgba(255,255,255,.88);
    width:28px; height:28px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:13px; color:var(--text-muted);
    border:none; cursor:pointer; z-index:2;
    box-shadow:0 1px 4px rgba(0,0,0,.1); transition:var(--transition);
}
.fav-btn:hover,.fav-btn.active{color:var(--danger);}
.out-label {
    position:absolute; bottom:88px; left:0; right:0;
    text-align:center; font-size:10px; font-weight:800;
    color:var(--danger); pointer-events:none;
}
.pc-info { padding:10px 11px 12px; display:flex; flex-direction:column; flex:1; }
.pc-name {
    font-size:12px; font-weight:800; margin-bottom:4px;
    color:var(--text-main); line-height:1.4;
    display:-webkit-box; -webkit-line-clamp:2;
    -webkit-box-orient:vertical; overflow:hidden; min-height:34px;
}
.pc-desc {
    font-size:10px; color:var(--text-muted); flex:1;
    display:-webkit-box; -webkit-line-clamp:2;
    -webkit-box-orient:vertical; overflow:hidden;
    margin-bottom:6px;
}
.pc-min {
    font-size:10px; font-weight:700; color:#C05621;
    background:rgba(221,107,32,.08);
    padding:3px 7px; border-radius:5px;
    margin-bottom:8px; display:inline-flex;
    align-items:center; gap:3px; width:max-content;
}
.pc-row {
    display:flex; justify-content:space-between;
    align-items:center; margin-top:auto;
}
.pc-price { font-weight:900; color:var(--accent); font-size:13px; }
.pc-old {
    text-decoration:line-through; color:var(--text-muted);
    font-size:10px; display:block;
}
.pc-add {
    background:var(--primary); color:#fff;
    border:none; width:30px; height:30px;
    border-radius:8px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0; transition:var(--transition);
}
.pc-add:hover{background:var(--primary-dark);}
.pc-add:disabled{background:#cbd5e1;cursor:not-allowed;}
.pc-notify {
    background:var(--accent); color:#fff;
    border:none; width:30px; height:30px;
    border-radius:8px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0; font-size:14px; transition:var(--transition);
}
.pc-notify:hover{opacity:.85;}

/* ─── شبكة "وصل حديثاً" (منتجان بالصف على الموبايل، أكبر وأوضح) ─── */
.p-grid-wrap {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}
@media(min-width:768px){
    .p-grid-wrap { grid-template-columns: repeat(4, 1fr); }
}
/* داخل الشبكة تأخذ البطاقة عرض الخلية كاملاً بدل العرض الثابت */
.p-grid-wrap .pc { width:auto; flex:none; }
.p-grid-wrap .pc-name { font-size:13px; min-height:36px; }
.p-grid-wrap .pc-price { font-size:14px; }

/* ─── كارد أفقي (وصل حديثاً) ─── */
.p-vert { display:flex; flex-direction:column; gap:10px; }
.ph {
    background:var(--card-bg); border-radius:13px;
    display:flex; gap:12px; padding:11px;
    box-shadow:var(--shadow-sm);
    border:1px solid rgba(0,0,0,.04);
    transition:var(--transition); cursor:pointer;
    align-items:center; position:relative;
}
.ph:hover{box-shadow:var(--shadow-md);transform:translateX(-2px);}
.ph img {
    width:74px; height:74px; object-fit:contain;
    border-radius:10px; background:#f9f9f9;
    padding:4px; flex-shrink:0;
    border:1px solid #edf2f7;
}
.ph-info{flex:1;min-width:0;}
.ph-cat{font-size:10px;color:var(--text-muted);margin-bottom:2px;}
.ph-name{
    font-size:13px;font-weight:800;color:var(--text-main);margin-bottom:3px;
    display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.ph-price{font-size:13px;font-weight:900;color:var(--accent);}
.ph-min{font-size:10px;color:var(--text-muted);margin-top:1px;}
.ph-fav{
    position:absolute;top:8px;left:8px;
    background:rgba(255,255,255,.88);
    width:26px;height:26px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:12px;color:var(--text-muted);
    border:none;cursor:pointer;z-index:2;
    transition:var(--transition);
}
.ph-fav:hover,.ph-fav.active{color:var(--danger);}

/* ─── footer ─── */
.site-footer{
    background:var(--card-bg);border-top:1px solid #edf2f7;
    text-align:center;padding:22px 20px;margin-top:44px;
    font-size:13px;color:var(--text-muted);font-weight:600;
}
@keyframes popIn{from{transform:scale(.9);opacity:0}to{transform:scale(1);opacity:1}}
</style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- ═══ BANNER 1920×1080 ═══ -->
<div class="banner-wrap">
    <div class="banner-inner" id="bannerInner">
        <div class="s-track" id="sTrack">
            <div class="s-slide">
                <div class="s-ph">
                    <h2>🌿 عطاريات صاحب علوش</h2>
                    <p>أعشاب طبيعية وبهارات أصيلة بأفضل الأسعار</p>
                </div>
            </div>
        </div>
        <button class="s-nav prev" id="sPrev">‹</button>
        <button class="s-nav next" id="sNext">›</button>
        <div class="s-dots" id="sDots"></div>
    </div>
</div>

<!-- ═══ شريط الواتساب الأخضر (مطابق للتطبيق) ═══ -->
<div style="max-width:1200px;margin:14px auto 0;padding:0 16px;">
    <a href="https://wa.me/<?= $whatsappNum ?>?text=<?= rawurlencode('مرحباً، لدي استفسار بخصوص متجر صاحب علوش') ?>"
       target="_blank" rel="noopener"
       style="display:flex;align-items:center;gap:12px;text-decoration:none;
              background:linear-gradient(to left,#128C7E,#25D366);
              border-radius:16px;padding:12px 16px;
              box-shadow:0 4px 14px rgba(37,211,102,.3);">
        <div style="width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,.2);
                    display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg viewBox="0 0 175 176" width="24" height="24"><path fill="#fff" d="M87.6 0C39.3 0 0 39.3 0 87.6c0 15.4 4 29.8 11 42.4L0 175.6l47.2-12.4C59.4 170.3 73.2 174 87.6 174c48.3 0 87.6-39.3 87.6-87.6S135.9 0 87.6 0zm40.2 104.5c-2.2-1.1-13-6.4-15-7.1-2-.7-3.5-1.1-4.9 1.1s-5.7 7.1-6.9 8.6-2.5 1.6-4.7.5c-12.9-6.4-21.4-11.5-30-26.1-2.3-3.9.2-3.6 6.4-12 .7-1.4.4-2.7-.2-3.7-.5-1.1-4.9-11.8-6.7-16.2-1.8-4.3-3.6-3.7-4.9-3.8h-4.2c-1.4 0-3.7.5-5.7 2.7-1.9 2.1-7.4 7.2-7.4 17.6s7.6 20.4 8.6 21.8c1.1 1.4 14.9 22.8 36.1 32 13.4 5.8 18.7 6.3 25.4 5.3 4.1-.6 12.7-5.2 14.5-10.2 1.8-5 1.8-9.3 1.2-10.2-.5-1-1.9-1.5-4.1-2.6z"/></svg>
        </div>
        <div style="flex:1;min-width:0;color:#fff;">
            <div style="font-size:15px;font-weight:900;">تواصل معنا عبر واتساب</div>
            <div style="font-size:11px;opacity:.95;">للطلب والاستفسار وخدمة العملاء</div>
        </div>
        <div style="background:#fff;border-radius:20px;padding:7px 14px;display:flex;align-items:center;gap:5px;flex-shrink:0;">
            <svg class="icon" aria-hidden="true" style="width:13px;height:13px;color:#128C7E;"><use href="#icon-phone"></use></svg>
            <span style="font-size:12px;font-weight:800;color:#128C7E;">مراسلة</span>
        </div>
    </a>
</div>

<!-- ═══ الأقسام ═══ -->
<div id="homeContent"></div>

<div class="modal-overlay" id="productModalOverlay" onclick="closeProductModal()"></div>
<div class="product-modal" id="productModal">
    <button class="modal-close" onclick="closeProductModal()">
        <svg class="icon" aria-hidden="true"><use href="#icon-xmark"></use></svg>
    </button>
    <div class="modal-img-box">
        <img id="mImg" src="" alt="" loading="lazy">
    </div>
    <div class="modal-body">
        <h2 class="modal-title" id="mName"></h2>
        <div class="modal-min-order">
            <svg class="icon" aria-hidden="true"><use href="#icon-circle-info"></use></svg>
            أقل كمية: <span id="mMin">1</span>
        </div>
        <p class="modal-desc" id="mDesc"></p>
        <div class="modal-price-row">
            <span class="modal-price-label">السعر:</span>
            <span class="modal-price-value"><span id="mPrice">0</span> د.ع</span>
        </div>
        <div class="modal-actions">
            <div class="qty-selector">
                <button class="qty-btn" onclick="mQty(1)">
                    <svg class="icon" aria-hidden="true"><use href="#icon-plus"></use></svg>
                </button>
                <input type="number" class="qty-display" id="mQtyInput" value="1" min="1"
                       inputmode="numeric"
                       style="width:54px;border:none;background:transparent;text-align:center;font-family:inherit;outline:none;-moz-appearance:textfield;">
                <span class="qty-display" id="mQtyDisplay" style="display:none;">1</span>
                <button class="qty-btn" id="mMinusBtn" onclick="mQty(-1)">
                    <svg class="icon" aria-hidden="true"><use href="#icon-minus"></use></svg>
                </button>
            </div>
            <button class="modal-add-btn" onclick="mAdd()">
                <svg class="icon" aria-hidden="true"><use href="#icon-cart-plus"></use></svg>
                إضافة للسلة — <span id="mTotal">0</span> د.ع
            </button>
        </div>
    </div>
</div>

<footer class="site-footer">
    جميع الحقوق محفوظة لـ <strong style="color:var(--primary)">سحر الطبيعة</strong> © <?= date('Y') ?>
</footer>

<script type="module">
/* ════════════════════════════════════
   Firebase - كل شيء هنا في نفس الملف
════════════════════════════════════ */
import { initializeApp }  from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
import {
    getFirestore, collection, onSnapshot,
    query, orderBy, limit, addDoc, serverTimestamp,
    where, getDocs, updateDoc
} from "https://www.gstatic.com/firebasejs/10.8.1/firebase-firestore.js";

import { firebaseConfig, WHATSAPP_NUMBER } from "./assets/js/firebase-config.js";
import { getCart, getFavs, saveFavs, addToCart, renderCart, updateCartBadge, escHtml, requireWebLogin }
    from "./assets/js/cart.js";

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

window.WHATSAPP_NUMBER = WHATSAPP_NUMBER;
const app = initializeApp(firebaseConfig);
const db  = getFirestore(app);

window.globalProductsList = [];
let CMP = null, CQty = 1; // current modal product

/* ════ SLIDER ════ */
let slides=[], cur=0, tmr=null;
function initSlider(items){
    slides=items;
    const tr=document.getElementById('sTrack'), dt=document.getElementById('sDots');
    tr.innerHTML=slides.map(s=>`<div class="s-slide">${
        s.imageUrl
          ? `<img src="${escHtml(s.imageUrl)}" alt="بانر" loading="eager">`
          : `<div class="s-ph"><h2>🌿 عطاريات صاحب علوش</h2><p>${escHtml(s.title||'')}</p></div>`
    }</div>`).join('');
    dt.innerHTML=slides.map((_,i)=>
        `<button class="s-dot${i===0?' on':''}" onclick="gSlide(${i})"></button>`
    ).join('');
    startA();
}
window.gSlide=n=>{
    cur=(n+slides.length)%slides.length;
    document.getElementById('sTrack').style.transform=`translateX(${cur*100}%)`;
    document.querySelectorAll('.s-dot').forEach((d,i)=>d.classList.toggle('on',i===cur));
};
function startA(){ clearInterval(tmr); tmr=setInterval(()=>window.gSlide(cur+1),4500); }
document.getElementById('sPrev').onclick=()=>{window.gSlide(cur-1);startA();};
document.getElementById('sNext').onclick=()=>{window.gSlide(cur+1);startA();};
onSnapshot(query(collection(db,"offers"),orderBy("createdAt","desc")),snap=>{
    const items=[]; snap.forEach(d=>items.push(d.data()));
    if(items.length) initSlider(items);
});

/* ════ بناء كارد مربع ════ */
function card(p, badgeTxt){
    const favs=getFavs(), avail=p.isAvailable!==false;
    const isFav=favs.includes(p.id)?'active':'';
    const min=parseInt(p.minOrder)||1;
    const hasD=p.discountPrice&&p.discountPrice<p.price;
    const dPct=hasD?Math.round((1-p.discountPrice/p.price)*100):0;

    // الجانب الأيسر من الصورة: خصم أو مفضلة
    const leftIcon = hasD
        ? `<span class="d-badge">-${dPct}%</span>`
        : `<button class="fav-btn ${isFav}"
               onclick="favToggle(this,'${p.id}');event.stopPropagation();" aria-label="مفضلة">
               <svg class="icon" aria-hidden="true"><use href="#icon-heart"></use></svg>
           </button>`;

    const priceHtml = hasD
        ? `<div><span class="pc-price">${p.discountPrice.toLocaleString()} د.ع</span>
           <span class="pc-old">${p.price.toLocaleString()} د.ع</span></div>`
        : `<span class="pc-price">${p.price.toLocaleString()} د.ع</span>`;

    const actBtn = avail
        ? `<button class="pc-add"
               onclick="event.stopPropagation();openM('${p.id}')" aria-label="أضف">
               <svg class="icon" aria-hidden="true" style="width:14px;height:14px;"><use href="#icon-plus"></use></svg>
           </button>`
        : `<button class="pc-notify"
               onclick="event.stopPropagation();notifyMe('${p.id}')" title="أبلغني عند التوفر">
               🔔
           </button>`;

    return `
    <div class="pc" style="${avail?'':'opacity:.58;'}"
         onclick="${avail?`openM('${p.id}')`:`notifyMe('${p.id}')`}">
        ${badgeTxt?`<span class="p-badge">${escHtml(badgeTxt)}</span>`:''}
        ${leftIcon}
        ${!avail?`<div class="out-label">نفذ المخزون</div>`:''}
        <img class="pc-img" src="${escHtml(p.imageUrl||'')}" alt="${escHtml(p.name)}" loading="lazy">
        <div class="pc-info">
            <div class="pc-name">${escHtml(p.name)}</div>
            <div class="pc-desc">${escHtml(p.desc||'')}</div>
            <div class="pc-min">
                <svg class="icon" style="width:9px;height:9px;" aria-hidden="true"><use href="#icon-box-open"></use></svg>
                أقل: ${min} ${escHtml(p.unit||'قطعة')}
            </div>
            <div class="pc-row">${priceHtml}${actBtn}</div>
        </div>
    </div>`;
}

/* ════ بناء كارد أفقي (وصل حديثاً) ════ */
function cardH(p){
    const favs=getFavs(), avail=p.isAvailable!==false;
    const isFav=favs.includes(p.id)?'active':'';
    const min=parseInt(p.minOrder)||1;
    const hasD=p.discountPrice&&p.discountPrice<p.price;
    const prStr=hasD
        ? `${p.discountPrice.toLocaleString()} <span class="pc-old" style="display:inline;">${p.price.toLocaleString()}</span>`
        : p.price.toLocaleString();
    const actBtn=avail
        ? `<button class="pc-add"
               onclick="event.stopPropagation();openM('${p.id}')" style="width:32px;height:32px;">
               <svg class="icon" aria-hidden="true" style="width:14px;height:14px;"><use href="#icon-plus"></use></svg>
           </button>`
        : `<button class="pc-notify"
               onclick="event.stopPropagation();notifyMe('${p.id}')">🔔</button>`;
    return `
    <div class="ph" style="${avail?'':'opacity:.58;'}"
         onclick="${avail?`openM('${p.id}')`:`notifyMe('${p.id}')`}">
        <button class="ph-fav ${isFav}"
                onclick="favToggle(this,'${p.id}');event.stopPropagation();">
            <svg class="icon" aria-hidden="true"><use href="#icon-heart"></use></svg>
        </button>
        <img src="${escHtml(p.imageUrl||'')}" alt="${escHtml(p.name)}" loading="lazy">
        <div class="ph-info">
            <div class="ph-cat">${escHtml(p.category||'')}</div>
            <div class="ph-name">${escHtml(p.name)}</div>
            <div class="ph-price">${prStr} د.ع</div>
            <div class="ph-min">أقل: ${min} ${escHtml(p.unit||'قطعة')}${!avail?' — نفذ المخزون 🔔':''}</div>
        </div>
        ${actBtn}
    </div>`;
}

/* ════ بناء قسم بـ GRID ════ */
function mkSec(id, emoji, title, products, badge){
    if(!products.length) return '';
    return `
    <section class="home-section" id="s-${id}">
        <div class="sec-head">
            <div class="sec-head-title">
                <span class="sec-emoji">${emoji}</span> ${title}
            </div>
            <a href="categories" class="sec-link">
                عرض الكل
                <svg class="icon" style="width:11px;height:11px;" aria-hidden="true"><use href="#icon-arrow-left"></use></svg>
            </a>
        </div>
        <div class="p-grid">${products.map(p=>card(p,badge)).join('')}</div>
    </section>`;
}

/* ════ بناء قسم "وصل حديثاً" بشبكة (منتجان بالصف، أكبر وأوضح) ════ */
function mkSecV(id, emoji, title, products){
    if(!products.length) return '';
    return `
    <section class="home-section" id="s-${id}">
        <div class="sec-head">
            <div class="sec-head-title">
                <span class="sec-emoji">${emoji}</span> ${title}
            </div>
            <a href="categories" class="sec-link">
                عرض الكل
                <svg class="icon" style="width:11px;height:11px;" aria-hidden="true"><use href="#icon-arrow-left"></use></svg>
            </a>
        </div>
        <div class="p-grid-wrap">${products.map(p=>card(p)).join('')}</div>
    </section>`;
}

/* ════ جلب المنتجات — بدون حدود خاصة ════ */
async function loadHomeSections(){
    try {
        console.log('جاري تحميل المنتجات...');
        const allSnap = await getDocs(query(collection(db,"products"),
            orderBy("createdAt","desc"), limit(100)));

        console.log('عدد المنتجات:', allSnap.docs.length);

        const all = [];
        allSnap.forEach(d => {
            const prod = {id: d.id, ...d.data()};
            all.push(prod);
        });

        window.globalProductsList = all;

        // تقسيم المنتجات لأقسام
        const top     = all.filter(p=>(p.salesCount||0) > 0).sort((a,b)=>(b.salesCount||0)-(a.salesCount||0)).slice(0,12);
        const offers  = all.filter(p=>p.discountPrice && p.discountPrice < p.price).slice(0,12);
        const updated = all.filter(p=>p.priceUpdated===true).slice(0,12);
        const fresh   = all.slice(0,15);

        console.log('الأقسام:', {top: top.length, offers: offers.length, updated: updated.length, fresh: fresh.length});

        let html='';
        if(top.length>0) html += mkSec('top','🔥','الأكثر مبيعاً',top,'مبيع');
        if(offers.length>0) html += mkSec('offers','🏷️','العروض والخصومات',offers,'خصم');
        if(updated.length>0) html += mkSec('prices','💲','تحديثات الأسعار',updated,'محدّث');
        if(fresh.length>0) html += mkSecV('new','✨','وصل حديثاً',fresh);

        // إذا لم توجد منتجات متخصصة، اعرض كل المنتجات
        if(!html && all.length > 0) {
            console.log('عرض كل المنتجات:', all.length);
            html = mkSec('all','🛍️','كل المنتجات',all.slice(0,24),'منتج');
        }

        const content = document.getElementById('homeContent');
        if(content) {
            content.innerHTML = html || `
                <div style="text-align:center;padding:40px 20px;color:#999;">
                    <i class="fa-solid fa-box" style="font-size:48px;margin-bottom:16px;"></i>
                    <p style="font-size:14px;">لا توجد منتجات حالياً</p>
                </div>`;
        }
        updateCartBadge(); renderCart();
    } catch (err) {
        console.error('❌ خطأ في تحميل المنتجات:', err.message, err);
        const content = document.getElementById('homeContent');
        if(content) {
            content.innerHTML = `
                <div style="text-align:center;padding:40px 20px;color:#d32f2f;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size:48px;margin-bottom:16px;"></i>
                    <p><strong>خطأ:</strong> ${err.message}</p>
                    <p style="font-size:12px;margin-top:8px;">تحقق من console للمزيد من التفاصيل</p>
                </div>`;
        }
    }
}

// استدعاء الدالة بعد تحضير DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', loadHomeSections);
} else {
    loadHomeSections();
}

/* ════ بحث ذكي (يتحمّل الأخطاء الإملائية ونقص الحروف) ════ */
function normAr(s){
    return (s||'').toLowerCase().trim()
        .replace(/[ً-ْـ]/g,'')          // تشكيل + تطويل
        .replace(/[إأآا]/g,'ا').replace(/ى/g,'ي').replace(/ئ/g,'ي')
        .replace(/ؤ/g,'و').replace(/ة/g,'ه')
        .replace(/\s+/g,' ');
}
function lev(a,b){
    if(a===b) return 0;
    if(!a.length) return b.length;
    if(!b.length) return a.length;
    let prev=Array.from({length:b.length+1},(_,i)=>i), curr=new Array(b.length+1);
    for(let i=0;i<a.length;i++){
        curr[0]=i+1;
        for(let j=0;j<b.length;j++){
            const cost=a[i]===b[j]?0:1;
            curr[j+1]=Math.min(curr[j]+1, prev[j+1]+1, prev[j]+cost);
        }
        prev=curr.slice();
    }
    return prev[b.length];
}
function tokenMatch(h,q){
    if(h.includes(q)||q.includes(h)) return true;
    if(q.length<3) return false;
    return lev(h,q) <= (q.length<=5?1:2);
}
function smartMatch(name, q){
    const hay=normAr(name);
    if(hay.includes(q)) return true;
    const ht=hay.split(' ').filter(Boolean), qt=q.split(' ').filter(Boolean);
    return qt.every(x=>ht.some(h=>tokenMatch(h,x)));
}
function doSearch(t){
    const q=normAr(t);
    if(!q){
        document.querySelectorAll('.home-section').forEach(s=>s.style.display='');
        document.querySelectorAll('.pc,.ph').forEach(c=>c.style.display='');
        return;
    }
    document.querySelectorAll('.pc,.ph').forEach(c=>{
        const n=(c.querySelector('.pc-name,.ph-name'))?.textContent||'';
        c.style.display=smartMatch(n,q)?'':'none';
    });
    document.querySelectorAll('.home-section').forEach(s=>{
        const v=[...s.querySelectorAll('.pc,.ph')].some(c=>c.style.display!=='none');
        s.style.display=v?'':'none';
    });
}
document.getElementById('searchInputDesktop')?.addEventListener('input',e=>doSearch(e.target.value));
document.getElementById('searchInputMobile')?.addEventListener('input',e=>doSearch(e.target.value));

/* ════ إشعارات ════ */
if("Notification" in window) Notification.requestPermission();
window.toggleNotifications=()=>document.getElementById('notifDropdown')?.classList.toggle('active');
document.addEventListener('click',e=>{
    const b=document.getElementById('notifBtn'),d=document.getElementById('notifDropdown');
    if(d&&b&&!b.contains(e.target)&&!d.contains(e.target)) d.classList.remove('active');
});
let initLoad=true;
let __notifDocs=[];
const NREAD_KEY='sahib_alosh_read_notifs';
const getReadNotifs=()=>{try{return JSON.parse(localStorage.getItem(NREAD_KEY))||[];}catch{return[];}};
// الضغط على الإشعار يخفيه (يُعلَّم كمقروء)
window.dismissNotif=(id)=>{
    const r=getReadNotifs();
    if(!r.includes(id)){ r.push(id); localStorage.setItem(NREAD_KEY,JSON.stringify(r)); }
    renderNotifs();
};
function renderNotifs(){
    const bg=document.getElementById('notifBadge'),li=document.getElementById('notifList');
    const read=getReadNotifs();
    const visible=__notifDocs.filter(d=>!read.includes(d.id));
    if(bg){bg.textContent=visible.length;bg.style.display=visible.length?'flex':'none';}
    if(li){
        li.innerHTML=visible.length
            ?visible.map(d=>`<div class="notif-item" style="cursor:pointer;" onclick="dismissNotif('${d.id}')" title="اضغط للإخفاء">${escHtml(d.text)}</div>`).join('')
            :'<div class="notif-empty">لا توجد إشعارات</div>';
    }
}
onSnapshot(query(collection(db,"notifications"),orderBy("createdAt","desc")),snap=>{
    __notifDocs=snap.docs.map(d=>({id:d.id,text:(d.data().text||'')}));
    renderNotifs();
    snap.docChanges().forEach(ch=>{
        if(ch.type==="added"&&!initLoad&&Notification.permission==="granted"){
            const n=new Notification("صاحب علوش 🌿",{
                body: ch.doc.data().text,
                dir:  "rtl",
                icon: "assets/logo.png",
                badge:"assets/logo.png",
                tag:  ch.doc.id
            });
            // الضغط على الإشعار يخفيه ويركّز نافذة الموقع
            n.onclick=()=>{ window.focus(); n.close(); dismissNotif(ch.doc.id); };
            setTimeout(()=>n.close(), 8000); // يختفي تلقائياً بعد 8 ثوانٍ
        }
    });
    initLoad=false;
});

/* ════ مفضلة ════ */
window.favToggle=(btn,id)=>{
    const favs=getFavs(),i=favs.indexOf(id);
    if(i===-1){favs.push(id);btn.classList.add('active');}
    else{favs.splice(i,1);btn.classList.remove('active');}
    saveFavs(favs);
};

/* ════ أبلغني — يذهب مباشرة لـ stock_requests ════ */
window.notifyMe=async(productId)=>{
    const customer=(()=>{try{return JSON.parse(localStorage.getItem('sahib_alosh_customer'))||null;}catch{return null;}})();
    if(!customer?.phone){
        if(confirm('يجب تسجيل الدخول لتفعيل الإشعار.\nهل تريد الانتقال لصفحة تسجيل الدخول؟'))
            window.location.href='account/auth';
        return;
    }
    const prod=window.globalProductsList.find(p=>p.id===productId);
    if(!prod) return;
    try{
        // طلب واحد لكل (منتج + زبون): نُعيد تفعيل السابق أو ننشئ جديداً (مثل التطبيق)
        const q=query(collection(db,"stock_requests"),
            where("productId","==",productId),
            where("customerPhone","==",customer.phone));
        const snap=await getDocs(q);
        if(snap.empty){
            await addDoc(collection(db,"stock_requests"),{
                productId,
                productName:   prod.name||'',
                customerPhone: customer.phone,
                customerName:  customer.name||'',
                status:        'pending',
                createdAt:     serverTimestamp()
            });
        } else {
            await updateDoc(snap.docs[0].ref,{status:'pending',productName:prod.name||''});
        }
        const m=document.createElement('div');
        m.style.cssText=`position:fixed;bottom:90px;left:50%;transform:translateX(-50%);
            background:var(--primary);color:#fff;padding:12px 24px;border-radius:30px;
            font-size:14px;font-weight:700;z-index:9999;white-space:nowrap;
            animation:popIn .3s ease;box-shadow:0 4px 16px rgba(44,95,45,.35);`;
        m.textContent='✅ سيتم إشعارك فور توفر هذا المنتج!';
        document.body.appendChild(m);
        setTimeout(()=>m.remove(),3500);
    }catch(err){console.error(err);alert('❌ حدث خطأ: '+err.message);}
};

/* ════ إتمام الطلب → Firebase orders ════ */
window.checkoutToAdmin=async()=>{
    const cart=getCart();
    if(!cart.length){alert('السلة فارغة!');return;}

    // لا يُسمح بإنشاء طلب إلا لزبون مسجّل دخوله ولديه معلوماته
    const customer=(()=>{try{return JSON.parse(localStorage.getItem('sahib_alosh_customer'))||null;}catch{return null;}})();
    if(!customer || !customer.phone){
        if(confirm('يجب تسجيل الدخول أولاً لإتمام الطلب.\nهل تريد الانتقال لصفحة تسجيل الدخول؟'))
            window.location.href='account/auth';
        return;
    }
    if(!customer.name || !customer.address){
        if(confirm('يرجى إكمال معلوماتك (الاسم والعنوان) قبل إتمام الطلب.\nهل تريد الانتقال لحسابك؟'))
            window.location.href='account/account';
        return;
    }

    // قراءة الملاحظات من حقل السلة
    const notes = (document.getElementById('cartNotesInput')?.value || '').trim();

    const btn=document.getElementById('checkoutBtn');
    if(btn){btn.disabled=true;btn.textContent='⏳ جاري الإرسال...';}
    try{
        // الإجمالي = جمع (سعر القطعة × الكمية)
        const total=cart.reduce((s,i)=>s+i.price*i.qty,0);
        await addDoc(collection(db,"orders"),{
            customerName:    customer.name||'زبون',
            customerPhone:   customer.phone||'',
            customerAddress: customer.address||'',
            notes:           notes,
            items: cart.map(i=>({
                productId: i.id,
                name:  i.name,
                price: i.price,
                qty:   i.qty,
                unit:  i.unit||'قطعة',
                total: i.price*i.qty
            })),
            totalPrice: total,
            status:    'قيد الانتظار',
            createdAt:  serverTimestamp()
        });
        // إرسال نسخة من الطلب إلى واتساب المتجر تلقائياً
        try {
            let m = '🛒 طلب جديد من متجر صاحب علوش\n━━━━━━━━━━━━━\n';
            m += `الاسم: ${customer.name||'زبون'}\n`;
            m += `الهاتف: ${customer.phone||'—'}\n`;
            if (customer.address) m += `العنوان: ${customer.address}\n`;
            m += '━━━━━━━━━━━━━\n';
            cart.forEach(i=>{ m += `• ${i.name} × ${i.qty} ${i.unit||'قطعة'} = ${(i.price*i.qty).toLocaleString()} د.ع\n`; });
            m += '━━━━━━━━━━━━━\n';
            m += `الإجمالي: ${total.toLocaleString()} د.ع`;
            if(notes) m += `\n━━━━━━━━━━━━━\n📝 ملاحظات: ${notes}`;
            window.open(`https://wa.me/${window.WHATSAPP_NUMBER}?text=${encodeURIComponent(m)}`, '_blank');
        } catch(e){ console.error('wa order error', e); }

        // مسح السلة مباشرة
        localStorage.setItem('sahib_alosh_cart', '[]');
        renderCart(); updateCartBadge(); window.toggleCart();
        // رسالة نجاح
        const d=document.createElement('div');
        d.style.cssText=`position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);
            background:#fff;border-radius:20px;padding:36px 28px;text-align:center;
            z-index:9999;box-shadow:0 20px 60px rgba(0,0,0,.22);max-width:340px;width:92%;
            animation:popIn .35s ease;`;
        d.innerHTML=`<div style="font-size:54px;margin-bottom:14px;">✅</div>
            <h3 style="font-size:20px;font-weight:900;color:#2C5F2D;margin-bottom:8px;">تم إرسال طلبك!</h3>
            <p style="font-size:14px;color:#718096;margin-bottom:6px;">طلبك وصل للوحة التحكم وسيتم التواصل معك قريباً.</p>
            <p style="font-size:16px;font-weight:900;color:#D4A373;">المجموع: ${total.toLocaleString()} د.ع</p>
            <button onclick="this.parentElement.remove()" style="margin-top:20px;background:#2C5F2D;color:#fff;border:none;padding:11px 30px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;">موافق</button>`;
        document.body.appendChild(d);
        setTimeout(()=>d?.remove(),8000);
    }catch(err){
        console.error('Order error:',err);
        alert('❌ خطأ في الإرسال:\n'+err.message);
    }
    if(btn){btn.disabled=false;btn.innerHTML='<svg class="icon" aria-hidden="true" style="width:15px;height:15px;"><use href="#icon-check"></use></svg> تأكيد الطلب وإرساله';}
};

/* ════ Modal المنتج ════ */
window.openM=id=>{
    const p=window.globalProductsList.find(x=>x.id===id); if(!p) return;
    const min=parseInt(p.minOrder)||1;
    CMP={...p,minOrder:min}; CQty=min;
    document.getElementById('mImg').src=p.imageUrl||'';
    document.getElementById('mName').textContent=p.name;
    document.getElementById('mDesc').textContent=p.desc||'لا يوجد وصف إضافي.';
    document.getElementById('mPrice').textContent=(p.discountPrice||p.price).toLocaleString();
    document.getElementById('mMin').textContent=min;
    updM();
    document.getElementById('productModalOverlay').classList.add('active');
    document.getElementById('productModal').classList.add('active');
};
window.closeProductModal=()=>{
    document.getElementById('productModal').classList.remove('active');
    document.getElementById('productModalOverlay').classList.remove('active');
};
window.mQty=a=>{
    if(!CMP) return;
    const n=CQty+a; if(n<CMP.minOrder) return;
    CQty=n; updM();
};
function updM(){
    if(!CMP) return;
    const inp=document.getElementById('mQtyInput');
    if(inp && document.activeElement!==inp) inp.value=CQty; // لا نُربك الكتابة
    const mt=document.getElementById('mTotal');
    if(mt){ const price=CMP.discountPrice||CMP.price; mt.textContent=(CQty*price).toLocaleString(); }
    const mb=document.getElementById('mMinusBtn');
    if(mb) mb.disabled=CQty<=CMP.minOrder;
}
// تفعيل كتابة الكمية يدوياً بالكيبورد في نافذة المنتج
(function bindMQty(){
    const inp=document.getElementById('mQtyInput');
    if(!inp) return;
    inp.addEventListener('input',e=>{
        if(!CMP) return;
        const n=parseInt(e.target.value);
        if(n&&n>0){ CQty=n; updM(); }
    });
    inp.addEventListener('blur',()=>{
        if(!CMP) return;
        if(!CQty||CQty<CMP.minOrder) CQty=CMP.minOrder;
        updM();
    });
})();

window.openProductModal = window.openM; // alias للصفحات الأخرى
window.mAdd=()=>{
    if(!CMP) return;
    if(!requireWebLogin()) return; // يتطلّب تسجيل الدخول
    addToCart({id:CMP.id,name:CMP.name,price:CMP.discountPrice||CMP.price,
        imageUrl:CMP.imageUrl,qty:CQty,minOrder:CMP.minOrder});
    window.closeProductModal();
    document.getElementById('cartSidebar')?.classList.add('active');
    document.getElementById('cartOverlay')?.classList.add('active');
};







</script>
</body>
</html>

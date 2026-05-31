<?php
$pageTitle  = 'سياسة الخصوصية';
$activePage = '';
$rootPath   = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include 'includes/head.php'; ?>
    <style>
        .privacy-hero {
            background: linear-gradient(135deg, #0E2A1C 0%, #1A3D2B 50%, #2D6045 100%);
            padding: 48px 24px 56px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .privacy-hero::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C9A84B' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .privacy-hero .logo-wrap {
            width: 80px; height: 80px;
            background: rgba(201,168,75,.15);
            border: 2px solid rgba(201,168,75,.4);
            border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            position: relative; z-index: 1;
        }
        .privacy-hero img { width: 60px; height: 60px; object-fit: contain; border-radius: 14px; }
        .privacy-hero h1 {
            font-size: clamp(22px,4vw,32px); font-weight: 900;
            margin: 0 0 8px; position: relative; z-index: 1;
        }
        .privacy-hero p {
            font-size: 14px; opacity: .75;
            position: relative; z-index: 1; margin: 0;
        }
        .gold-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(201,168,75,.2); border: 1px solid rgba(201,168,75,.5);
            color: #C9A84B; padding: 6px 16px; border-radius: 30px;
            font-size: 13px; font-weight: 700; margin-top: 14px;
            position: relative; z-index: 1;
        }

        .privacy-wrap {
            max-width: 760px; margin: 0 auto;
            padding: 32px 20px 60px;
        }

        .section-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
            border: 1px solid var(--border-color, #DDE4DF);
            box-shadow: var(--shadow-sm);
            border-right: 4px solid var(--primary);
        }
        .section-card h2 {
            display: flex; align-items: center; gap: 10px;
            font-size: 16px; font-weight: 800;
            color: var(--primary); margin: 0 0 14px;
        }
        .section-card h2 .ico {
            width: 36px; height: 36px; border-radius: 9px;
            background: var(--primary-light, #ECF3EE);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .section-card ul {
            list-style: none; padding: 0; margin: 0;
        }
        .section-card ul li {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 6px 0; font-size: 14px; color: var(--text-muted);
            line-height: 1.7; border-bottom: 1px solid #f1f5f2;
        }
        .section-card ul li:last-child { border: none; }
        .section-card ul li::before {
            content: '🌿'; font-size: 12px; margin-top: 3px; flex-shrink: 0;
        }
        .section-card p {
            font-size: 14px; color: var(--text-muted);
            line-height: 1.8; margin: 0;
        }
        .highlight-box {
            background: linear-gradient(135deg, rgba(26,61,43,.06), rgba(201,168,75,.06));
            border: 1px solid rgba(201,168,75,.25);
            border-radius: 12px; padding: 16px 18px;
            margin-top: 12px;
        }
        .contact-card {
            background: linear-gradient(135deg, #1A3D2B, #0E2A1C);
            border-radius: 18px; padding: 28px 24px;
            text-align: center; color: #fff; margin-top: 24px;
        }
        .contact-card h3 { font-size: 18px; font-weight: 800; margin: 0 0 8px; }
        .contact-card p { font-size: 14px; opacity: .8; margin: 0 0 18px; }
        .wa-btn {
            display: inline-flex; align-items: center; gap: 8px;
            background: #25D366; color: #fff; padding: 13px 28px;
            border-radius: 12px; font-size: 15px; font-weight: 800;
            text-decoration: none; transition: .2s;
        }
        .wa-btn:hover { background: #1da851; transform: translateY(-2px); }
        .footer-note {
            text-align: center; font-size: 12px;
            color: var(--text-muted); margin-top: 32px; padding-top: 20px;
            border-top: 1px solid var(--border-color, #DDE4DF);
        }
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<!-- Hero -->
<div class="privacy-hero">
    <div class="logo-wrap">
        <img src="assets/logo.png" alt="صاحب علوش"
             onerror="this.style.display='none';this.parentElement.innerHTML='🌿'">
    </div>
    <h1>سياسة الخصوصية</h1>
    <p>متجر صاحب علوش للأعشاب والكوزمتك</p>
    <div class="gold-badge">
        <span>🔒</span> آخر تحديث: مايو 2026
    </div>
</div>

<div class="privacy-wrap">

    <!-- مقدمة -->
    <div class="section-card">
        <h2><span class="ico">📋</span> مقدمة</h2>
        <p>نحن في متجر <strong>صاحب علوش</strong> نحترم خصوصيتك ونلتزم بحماية بياناتك الشخصية. توضّح هذه السياسة كيفية جمع بياناتك واستخدامها وحمايتها عند استخدامك لتطبيقنا أو موقعنا.</p>
        <div class="highlight-box">
            <strong>باستخدامك للتطبيق أو الموقع فأنت توافق على شروط هذه السياسة.</strong>
        </div>
    </div>

    <!-- ما نجمعه -->
    <div class="section-card">
        <h2><span class="ico">📊</span> البيانات التي نجمعها</h2>
        <ul>
            <li>الاسم الكامل ورقم الهاتف عند إنشاء الحساب</li>
            <li>عنوان التوصيل (المحافظة والمنطقة ونقطة الدالة)</li>
            <li>سجل الطلبات والمشتريات داخل المتجر</li>
            <li>المنتجات التي طلبت التنبيه عند توفرها</li>
            <li>بيانات السلة والمفضلة (مخزّنة على جهازك فقط)</li>
        </ul>
    </div>

    <!-- كيف نستخدمها -->
    <div class="section-card">
        <h2><span class="ico">⚙️</span> كيف نستخدم بياناتك</h2>
        <ul>
            <li>معالجة طلباتك وتنسيق التوصيل إلى عنوانك</li>
            <li>إرسال إشعارات عند توفر المنتجات التي انتظرتها</li>
            <li>إعلامك بالمنتجات الجديدة والعروض</li>
            <li>التواصل معك عبر واتساب بخصوص طلباتك</li>
            <li>تحسين تجربة التسوق لديك</li>
        </ul>
    </div>

    <!-- المشاركة مع الأطراف الثالثة -->
    <div class="section-card">
        <h2><span class="ico">🤝</span> مشاركة البيانات</h2>
        <p>لا نبيع بياناتك الشخصية ولا نشاركها مع أي طرف ثالث لأغراض تجارية. نستخدم الخدمات التالية حصراً لتشغيل المتجر:</p>
        <ul>
            <li><strong>Firebase (Google):</strong> لتخزين البيانات وإرسال إشعارات التطبيق</li>
            <li><strong>WhatsApp:</strong> للتواصل المباشر بخصوص الطلبات</li>
        </ul>
    </div>

    <!-- الإشعارات -->
    <div class="section-card">
        <h2><span class="ico">🔔</span> الإشعارات</h2>
        <ul>
            <li>إشعارات عند توفر المنتجات التي اشتركت في تنبيهها</li>
            <li>إشعارات بوصول منتجات جديدة وعروض حصرية</li>
            <li>يمكنك إيقاف الإشعارات في أي وقت من إعدادات جهازك</li>
        </ul>
    </div>

    <!-- الأمان -->
    <div class="section-card">
        <h2><span class="ico">🔒</span> أمان البيانات</h2>
        <ul>
            <li>بياناتك مشفّرة ومخزّنة على خوادم Google Cloud الآمنة</li>
            <li>نستخدم HTTPS في جميع الاتصالات</li>
            <li>لا نجمع بيانات بطاقات الائتمان (لا يوجد دفع إلكتروني حالياً)</li>
            <li>صلاحية الوصول للبيانات مقيّدة بفريق المتجر فقط</li>
        </ul>
    </div>

    <!-- حقوقك -->
    <div class="section-card">
        <h2><span class="ico">⚖️</span> حقوقك</h2>
        <ul>
            <li>تعديل معلوماتك الشخصية من صفحة الحساب في أي وقت</li>
            <li>طلب حذف حسابك وبياناتك بالتواصل معنا</li>
            <li>إيقاف تلقّي الإشعارات من إعدادات جهازك</li>
            <li>إلغاء اشتراكات تنبيه التوفر من صفحة «طلباتي» بالتطبيق</li>
        </ul>
    </div>

    <!-- الاحتفاظ بالبيانات -->
    <div class="section-card">
        <h2><span class="ico">🗂️</span> الاحتفاظ بالبيانات</h2>
        <p>نحتفظ ببيانات حسابك طالما كان الحساب نشطاً. عند طلب الحذف نمسح بياناتك خلال <strong>30 يوماً</strong>. سجلات الطلبات تُحفظ لأغراض المحاسبة لمدة سنة واحدة.</p>
    </div>

    <!-- التغييرات -->
    <div class="section-card">
        <h2><span class="ico">📝</span> تحديثات السياسة</h2>
        <p>إذا أجرينا تغييرات جوهرية على هذه السياسة، سنُعلمك عبر إشعار داخل التطبيق. استمرارك في استخدام التطبيق بعد نشر التحديث يُعدّ موافقةً منك.</p>
    </div>

    <!-- تواصل معنا -->
    <div class="contact-card">
        <h3>تواصل معنا 💬</h3>
        <p>لأي استفسار عن سياسة الخصوصية أو لطلب حذف بياناتك</p>
        <a href="https://wa.me/<?= $whatsappNum ?>" target="_blank" class="wa-btn">
            <svg viewBox="0 0 175 176" width="18" height="18"><path fill="#fff" d="M87.6 0C39.3 0 0 39.3 0 87.6c0 15.4 4 29.8 11 42.4L0 175.6l47.2-12.4C59.4 170.3 73.2 174 87.6 174c48.3 0 87.6-39.3 87.6-87.6S135.9 0 87.6 0zm40.2 104.5c-2.2-1.1-13-6.4-15-7.1-2-.7-3.5-1.1-4.9 1.1s-5.7 7.1-6.9 8.6-2.5 1.6-4.7.5c-12.9-6.4-21.4-11.5-30-26.1-2.3-3.9.2-3.6 6.4-12 .7-1.4.4-2.7-.2-3.7-.5-1.1-4.9-11.8-6.7-16.2-1.8-4.3-3.6-3.7-4.9-3.8h-4.2c-1.4 0-3.7.5-5.7 2.7-1.9 2.1-7.4 7.2-7.4 17.6s7.6 20.4 8.6 21.8c1.1 1.4 14.9 22.8 36.1 32 13.4 5.8 18.7 6.3 25.4 5.3 4.1-.6 12.7-5.2 14.5-10.2 1.8-5 1.8-9.3 1.2-10.2-.5-1-1.9-1.5-4.1-2.6z"/></svg>
            تواصل عبر واتساب
        </a>
    </div>

    <div class="footer-note">
        جميع الحقوق محفوظة لـ <strong style="color:var(--primary)">سحر الطبيعة</strong> © <?= date('Y') ?>
    </div>
</div>

<script>
window.toggleNotifications = () =>
    document.getElementById('notifDropdown')?.classList.toggle('active');
</script>
</body>
</html>

<?php 
session_start(); 
require_once 'config.php'; 
require_once 'lang.php';

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] == 'en' ? 'en' : 'ar';
}
$lang = $_SESSION['lang'] ?? 'ar';
$t = get_lang_strings($lang);
$dir = ($lang == 'en') ? 'ltr' : 'rtl';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($cv['name'][$lang]) ?> — Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Tajawal:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $lang == 'en' ? 'eng-mode' : '' ?>">

<!-- شريط التنقل العلوي -->
<nav class="top-nav">
    <!-- اليمين: الأيقونة والاسم الكامل -->
    <div class="nav-brand">
        <div class="brand-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
        <!-- عرض الاسم الكامل هنا -->
        <span class="brand-text"><?= $lang == 'ar' ? 'م. ' : 'ENG. ' ?><?= htmlspecialchars($cv['name'][$lang]) ?></span>
    </div>
    
    <!-- الوسط: تبديل اللغة -->
    <div class="lang-switch">
        <a href="?lang=ar" class="<?= $lang == 'ar' ? 'active' : '' ?>">عربي</a>
        <a href="?lang=en" class="<?= $lang == 'en' ? 'active' : '' ?>">English</a>
    </div>

    <!-- اليسار: القائمة والوضع الليلي -->
    <div class="nav-actions">
        <button onclick="toggleTheme()" class="btn-icon" id="themeBtn">🌙</button>
        <button class="btn-icon menu-btn">☰</button>
    </div>
</nav>

<div class="container">

    <!-- القسم 01: البطاقة الشخصية -->
    <div class="section-header">
        <span class="section-num">01</span>
        <h2>PROFILE // <?= $t['profile'] ?></h2>
        <div class="line"></div>
    </div>

    <div class="hero-card">
        
        <!-- الجزء العلوي: الشارة والاسم والمسماك -->
        <div class="hero-title-section">
            <div class="university-badge">
                <span class="badge-icon">🎓</span>
                <span><?= $lang == 'ar' ? 'طالب تقنية معلومات • جامعة ذمار' : 'IT Student • Dhamar University' ?></span>
            </div>
            
            <h1 class="main-name"><?= htmlspecialchars($cv['name'][$lang]) ?></h1>
            <div class="name-underline"></div>
            
            <p class="main-role"><?= htmlspecialchars($cv['title'][$lang]) ?></p>
        </div>

        <!-- تفاصيل الهيرو (الصورة والنبذة) -->
        <div class="hero-details">
            <div class="avatar-box">
                <?php if (!empty($cv['image'])): ?>
                    <img src="<?= htmlspecialchars($cv['image']) ?>" alt="Profile Picture" class="avatar-inner">
                <?php else: ?>
                    <div class="avatar-inner"><?= mb_substr($cv['name'][$lang], 0, 1) ?></div>
                <?php endif; ?>
                <div class="avatar-corner top-right"></div>
                <div class="avatar-corner bottom-left"></div>
            </div>

            <div class="hero-info">
                <p class="bio"><?= htmlspecialchars($cv['bio'][$lang]) ?></p>
                
                <div class="badges">
                    <span class="badge">📍 <?= htmlspecialchars($cv['location'][$lang]) ?></span>
                    <span class="badge">🎓 <?= $t['university'] ?></span>
                </div>
            </div>
        </div>

        <!-- مجالات الخبرة -->
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <h3 style="font-size: 18px; margin-bottom: 15px; color: var(--primary);"><?= $lang == 'ar' ? 'مجالات الخبرة' : 'Areas of Expertise' ?></h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                <?php foreach ($cv['expertise'] as $exp): ?>
                <div style="background: var(--bg-main); border: 1px solid var(--border); padding: 15px; border-radius: 8px;">
                    <h4 style="color: var(--text-main); margin-bottom: 5px;"><?= htmlspecialchars($exp['title'][$lang]) ?></h4>
                    <p style="font-size: 13px; color: var(--text-muted);"><?= htmlspecialchars($exp['desc'][$lang]) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- أزرار التواصل -->
        <div class="contact-grid">
            <div style="display: flex; gap: 10px;">
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= htmlspecialchars($cv['email']) ?>&su=Contact%20from%20CV" target="_blank" class="contact-item" style="flex-grow: 1;">
                    <span class="icon">✉️</span> <?= htmlspecialchars($cv['email']) ?>
                </a>
                <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($cv['email']) ?>'); alert('<?= $lang == 'ar' ? 'تم نسخ الإيميل بنجاح!' : 'Email copied successfully!' ?>');" class="btn" style="padding: 0 15px; border-color: var(--primary); color: var(--primary);" title="نسخ الإيميل">📋</button>
            </div>
            
            <?php $wa_number = '967' . ltrim($cv['phones'][0], '0'); ?>
            <a href="https://wa.me/<?= $wa_number ?>" target="_blank" class="contact-item" dir="ltr">
                <span class="icon">💬</span> <?= htmlspecialchars($cv['phones'][0]) ?> (WhatsApp)
            </a>
            
            <?php if (isset($cv['phones'][1])): ?>
            <a href="tel:<?= htmlspecialchars($cv['phones'][1]) ?>" class="contact-item" dir="ltr">
                <span class="icon">📞</span> <?= htmlspecialchars($cv['phones'][1]) ?>
            </a>
            <?php endif; ?>
        </div>

        <!-- أزرار السوشيال ميديا -->
        <div style="display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap;">
            <?php if (!empty($cv['social']['facebook'])): ?>
            <a href="<?= htmlspecialchars($cv['social']['facebook']) ?>" target="_blank" class="btn" style="border-color: #1877F2; color: #1877F2; flex-grow: 1; justify-content: center;">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="margin-left: 5px;"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg> Facebook
            </a>
            <?php endif; ?>
            <?php if (!empty($cv['social']['instagram'])): ?>
            <a href="<?= htmlspecialchars($cv['social']['instagram']) ?>" target="_blank" class="btn" style="border-color: #E1306C; color: #E1306C; flex-grow: 1; justify-content: center;">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="margin-left: 5px;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg> Instagram
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- 02: المهارات -->
    <div class="section-header">
        <span class="section-num">02</span>
        <h2>TOOLKIT // <?= $t['toolkit'] ?></h2>
        <div class="line"></div>
    </div>

    <div class="skills-grid">
        <div class="skill-card">
            <div class="skill-icon">&lt;/&gt;</div>
            <h3><?= $t['tech_skills'] ?></h3>
            <?php 
            $skill_percents = [
                'PHP' => 90, 'MySQL' => 85, 'HTML5' => 95, 'CSS3' => 90, 'JavaScript' => 75,
                'Python' => 70, 'C#' => 65, 'Network Engineering' => 80, 'MikroTik RouterOS' => 75, 
                'Linux (Ubuntu)' => 80, 'Git & GitHub' => 85, 'XAMPP' => 90, 'Computer Maintenance' => 95
            ];
            foreach ($cv['skills']['tech'] as $skill): 
                $percent = $skill_percents[$skill] ?? 70;
            ?>
                <div class="lang-row" style="margin-bottom: 10px;">
                    <div class="lang-info" style="margin-bottom: 2px;">
                        <span style="font-family: 'Fira Code', monospace; font-size: 13px;"><?= htmlspecialchars($skill) ?></span>
                    </div>
                    <div class="progress-track"><div class="progress-fill" style="width: <?= $percent ?>%"></div></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="skill-card">
            <div class="skill-icon">💡</div>
            <h3><?= $t['soft_skills'] ?></h3>
            <div class="tags">
                <?php foreach ($cv['skills']['soft'][$lang] as $skill): ?>
                    <span class="tag"><?= htmlspecialchars($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="skill-card">
            <div class="skill-icon">🌐</div>
            <h3><?= $t['languages'] ?></h3>
            <?php foreach ($cv['languages'] as $lang_item): ?>
                <div class="lang-row">
                    <div class="lang-info">
                        <span><?= htmlspecialchars($lang_item['name'][$lang]) ?></span>
                        <span class="lang-level"><?= htmlspecialchars($lang_item['level'][$lang]) ?></span>
                    </div>
                    <div class="progress-track"><div class="progress-fill" style="width: <?= (int)$lang_item['percent'] ?>%"></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 03: الشهادات -->
    <div class="section-header">
        <span class="section-num">03</span>
        <h2>CERTIFICATIONS // <?= $lang == 'ar' ? 'الشهادات' : 'Certifications' ?></h2>
        <div class="line"></div>
    </div>

    <div class="education-list">
        <?php foreach ($cv['certifications'] as $cert): ?>
        <div class="edu-card">
            <div class="edu-top">
                <span class="badge tech-badge"><?= htmlspecialchars($cert['year'][$lang]) ?></span>
                <h3><?= htmlspecialchars($cert['name'][$lang]) ?></h3>
            </div>
            <h4 class="school"><?= htmlspecialchars($cert['issuer'][$lang]) ?></h4>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- 04: التعليم -->
    <div class="section-header">
        <span class="section-num">04</span>
        <h2>ACADEMIC // <?= $t['academic'] ?></h2>
        <div class="line"></div>
    </div>

    <div class="education-list">
        <?php foreach ($cv['education'] as $edu): ?>
        <div class="edu-card">
            <div class="edu-top">
                <span class="badge tech-badge"><?= $t[$edu['period']] ?></span>
                <h3><?= htmlspecialchars($edu['degree'][$lang]) ?></h3>
            </div>
            <h4 class="school"><?= htmlspecialchars($edu['school'][$lang]) ?></h4>
            <p class="desc"><?= htmlspecialchars($edu['desc'][$lang]) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- 05: المشاريع -->
    <?php if (!empty($cv['projects'])): ?>
    <div class="section-header">
        <span class="section-num">05</span>
        <h2>PROJECTS // <?= $t['projects'] ?></h2>
        <div class="line"></div>
    </div>

    <div class="education-list">
        <?php foreach ($cv['projects'] as $pr): ?>
        <div class="edu-card project-card">
            <h3><?= htmlspecialchars($pr['name'][$lang]) ?></h3>
            <p class="desc"><?= htmlspecialchars($pr['desc'][$lang]) ?></p>
            <?php if (!empty($pr['link']) && $pr['link'] != '#'): ?>
                <a href="<?= htmlspecialchars($pr['link']) ?>" target="_blank" class="btn-link"><?= $t['visit'] ?></a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <footer>
        <p>© <?= date('Y') ?> <?= htmlspecialchars($cv['name'][$lang]) ?> — <?= $t['rights'] ?></p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="btn-top">↑</button>
    </footer>
</div>

<script>
    function toggleTheme() {
        document.body.classList.toggle('light-mode');
        document.getElementById('themeBtn').innerText = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
    }
</script>
</body>
</html>
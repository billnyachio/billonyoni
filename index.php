<?php
/* ═══════════════════════════════════════════════════
   Bill Onyoni — Software Engineer Portfolio
   ═══════════════════════════════════════════════════ */

$name     = "Bill Onyoni";
$title    = "Full Stack Engineer & Data Scientist";
$location = "Nairobi, Kenya";
$email    = "billonyoni@gmail.com";
$phone    = "+254 717728990 ";
$year     = date('Y');

/* ── PROFILE PHOTO ─────────────────────────────────────────────
   Drop your photo into assets/img/ and update this filename.
   Supported: jpg, jpeg, png, webp
   ─────────────────────────────────────────────────────────── */
$photo_file = 'assets/img/billonyoni.jpeg';
$has_photo  = file_exists(__DIR__ . '/' . $photo_file);

/* ── SKILLS ───────────────────────────────────────────────── */
$skills = [
  "Frontend"     => ["React","Vue.js","HTML5","CSS3","Tailwind CSS","Bootstrap","JavaScript","TypeScript"],
  "Backend"      => ["PHP","Laravel","Node.js","Express.js","Python","REST APIs","GraphQL"],
  "Database/SQL" => ["MySQL","PostgreSQL","SQLite","MongoDB","Redis","MS SQL Server"],
  "Data Science" => ["Python","Pandas","NumPy","Scikit-learn","TensorFlow","Matplotlib","Jupyter","R"],
  "DevOps/Cloud" => ["Docker","Git","GitHub Actions","AWS","Linux","Nginx","CI/CD"],
];

/* ── PROJECTS ─────────────────────────────────────────────── */
$projects = [
  [
    "title"   => "Shieldsafetymastresltd— Security company web",
    "desc"    => "Microservices payment gateway supporting M-Pesa, bank transfers & crypto. 50K+ daily transactions, 99.9% uptime with real-time monitoring dashboards.",
    "tech"    => ["Python","FastAPI","PostgreSQL","Docker","AWS"],
    "category"=> "Backend",
    "icon"    => "💳",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
  [
    "title"   => "DataPulse — Analytics Platform",
    "desc"    => "Interactive data analytics dashboard with ML-powered insights, predictive modelling, and automated report generation for business KPIs.",
    "tech"    => ["Python","Pandas","Scikit-learn","React","PostgreSQL"],
    "category"=> "Data Science",
    "icon"    => "📊",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
  [
    "title"   => "Celicacomputers — E-Commerce Platform",
    "desc"    => "Full-featured e-commerce solution with real-time inventory, M-Pesa & Stripe payments, recommendation engine and admin analytics.",
    "tech"    => ["PHP","Laravel","Vue.js","MySQL","Redis"],
    "category"=> "Full Stack",
    "icon"    => "🛒",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
  [
    "title"   => "SentimentAI — NLP Review Analyser",
    "desc"    => "NLP pipeline that scrapes, processes and classifies product reviews using BERT fine-tuning. Accuracy 94%. Deployed as a REST API.",
    "tech"    => ["Python","TensorFlow","BERT","Flask","PostgreSQL"],
    "category"=> "Data Science",
    "icon"    => "🤖",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
  [
    "title"   => "DevTrack — Agile PM Tool",
    "desc"    => "Agile project management app with Kanban boards, sprint planning, real-time team chat and GitHub integration for developer teams.",
    "tech"    => ["React","Node.js","MongoDB","Socket.io","Docker"],
    "category"=> "Full Stack",
    "icon"    => "📋",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
  [
    "title"   => "HealthPulse — Telemedicine App",
    "desc"    => "Mobile-first telemedicine platform: video consults, AI-assisted triage, e-prescriptions and integrated EHR management.",
    "tech"    => ["Flutter","Firebase","PHP","MySQL","Python"],
    "category"=> "Full Stack",
    "icon"    => "🏥",
    "github"  => "https://github.com/billnyachio",
    "live"    => "#",
  ],
];

/* ── SOCIAL LINKS ─────────────────────────────────────────── */
$socials = [
  ["label"=>"LinkedIn",  "handle"=>"/in/billonyoni",        "url"=>"https://linkedin.com/in/billonyoni",     "icon"=>"fab fa-linkedin-in",  "cls"=>"linkedin"],
  ["label"=>"GitHub",    "handle"=>"@billnyachio",            "url"=>"https://github.com/billnyachio",          "icon"=>"fab fa-github",       "cls"=>"github"],
  ["label"=>"WhatsApp",  "handle"=>"+254 717 728 990",       "url"=>"https://wa.me/254717728990",             "icon"=>"fab fa-whatsapp",     "cls"=>"whatsapp"],
  ["label"=>"Email",     "handle"=>$email,                   "url"=>"mailto:$email",                          "icon"=>"fas fa-envelope",     "cls"=>"email-link"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="<?= $name ?> — <?= $title ?> based in <?= $location ?>"/>
  <title><?= $name ?> | <?= $title ?></title>
  <!-- Favicon links – relative paths (no leading slash) -->
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon-16x16.png">
  <!-- Manifest removed to avoid 404; if you have a valid manifest, uncomment and adjust path -->
  <!-- <link rel="manifest" href="assets/img/site.webmanifest"> -->

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Clash+Display:wght@500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={corePlugins:{preflight:false},prefix:'tw-'}</script>

  <style>
    /* (All CSS remains unchanged) */
    /* ══ Root Variables ══════════════════════════════════════ */
    :root{
      --bg0:#020810;
      --bg1:#060e1a;
      --bg2:#091526;
      --bg3:#0d1c32;
      --card:#0a1828;
      --cyan:#00e5ff;
      --green:#00ff88;
      --purple:#8b5cf6;
      --amber:#fbbf24;
      --text:#ddeeff;
      --muted:#5a7da0;
      --border:rgba(0,229,255,.18);
      --glow-c:rgba(0,229,255,.12);
      --font-d:'Clash Display',sans-serif;
      --font-m:'Space Mono',monospace;
      --font-b:'Outfit',sans-serif;
    }

    /* ══ Base ════════════════════════════════════════════════ */
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{background:var(--bg0);color:var(--text);font-family:var(--font-b);overflow-x:hidden;cursor:none}
    ::-webkit-scrollbar{width:3px}
    ::-webkit-scrollbar-track{background:var(--bg0)}
    ::-webkit-scrollbar-thumb{background:var(--cyan);border-radius:2px}
    ::selection{background:rgba(0,229,255,.2);color:#fff}

    /* ══ Cursor ══════════════════════════════════════════════ */
    #cur-d,#cur-r{position:fixed;border-radius:50%;pointer-events:none;z-index:9999}
    #cur-d{width:5px;height:5px;background:var(--cyan);transform:translate(-50%,-50%);transition:transform .1s}
    #cur-r{width:24px;height:24px;border:1px solid rgba(0,229,255,.55);transform:translate(-50%,-50%);
           transition:width .3s,height .3s,border-color .3s}

    /* ══ Noise layer ═════════════════════════════════════════ */
    body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;
      background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.035'/%3E%3C/svg%3E");
      opacity:.5}

    /* ══ Grid background ═════════════════════════════════════ */
    .grid-bg{position:absolute;inset:0;pointer-events:none;
      background-image:linear-gradient(rgba(0,229,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(0,229,255,.035) 1px,transparent 1px);
      background-size:55px 55px}

    /* ══ Navbar ══════════════════════════════════════════════ */
    #nav{position:fixed;top:0;left:0;right:0;z-index:500;padding:1.4rem 2rem;
         display:flex;align-items:center;justify-content:space-between;transition:.4s}
    #nav.s{background:rgba(2,8,16,.9);backdrop-filter:blur(18px);padding:1rem 2rem;
           border-bottom:1px solid var(--border)}
    .n-logo{font-family:var(--font-m);font-size:1rem;color:var(--cyan);text-decoration:none;letter-spacing:2px}
    .n-logo em{color:var(--text);font-style:normal}
    .n-ul{display:flex;gap:2.2rem;list-style:none}
    .n-ul a{font-family:var(--font-m);font-size:.7rem;color:var(--muted);text-decoration:none;
            letter-spacing:1.5px;text-transform:uppercase;transition:.2s;position:relative}
    .n-ul a::after{content:'';position:absolute;bottom:-3px;left:0;width:0;height:1px;
                   background:var(--cyan);transition:width .3s}
    .n-ul a:hover{color:var(--cyan)}
    .n-ul a:hover::after{width:100%}
    .n-hire{border:1px solid var(--cyan)!important;color:var(--cyan)!important;padding:.35rem 1.1rem;
            border-radius:3px;transition:.2s!important}
    .n-hire:hover{background:var(--cyan)!important;color:var(--bg0)!important}
    .n-hire::after{display:none!important}
    .burger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none}
    .burger span{display:block;width:22px;height:2px;background:var(--cyan);transition:.3s}
    .mob-nav{display:none;position:absolute;top:100%;left:0;right:0;background:rgba(2,8,16,.97);
             flex-direction:column;padding:1.5rem 2rem;gap:1.5rem;border-bottom:1px solid var(--border)}
    .mob-nav.open{display:flex}

    /* ══ Hero ════════════════════════════════════════════════ */
    #hero{min-height:100vh;display:flex;align-items:center;padding:7rem 0 5rem;position:relative;overflow:hidden}
    .hero-glow{position:absolute;width:700px;height:700px;border-radius:50%;
               background:radial-gradient(circle,rgba(0,229,255,.055) 0%,transparent 70%);
               top:50%;left:30%;transform:translate(-50%,-50%);pointer-events:none}
    .hero-glow2{position:absolute;width:400px;height:400px;border-radius:50%;
                background:radial-gradient(circle,rgba(139,92,246,.06) 0%,transparent 70%);
                top:30%;right:5%;pointer-events:none}

    .tag-line{font-family:var(--font-m);font-size:.68rem;color:var(--cyan);letter-spacing:3px;
              text-transform:uppercase;display:flex;align-items:center;gap:.6rem;margin-bottom:1rem}
    .tag-line::before{content:'';width:28px;height:1px;background:var(--cyan)}

    .hero-name{font-family:var(--font-d);font-size:clamp(3.2rem,8.5vw,7.5rem);font-weight:700;
               line-height:.9;letter-spacing:-2px;color:var(--text)}
    .hero-name .outline{color:transparent;-webkit-text-stroke:1.5px var(--cyan)}

    .hero-role{font-family:var(--font-d);font-size:clamp(1rem,2.5vw,1.6rem);font-weight:500;
               color:var(--muted);margin:1.1rem 0 1.6rem;min-height:2.2rem}
    .hero-role .cursor-blink{display:inline-block;width:2px;height:1.1em;background:var(--cyan);
                              margin-left:3px;animation:blink 1s step-end infinite;vertical-align:text-bottom}
    @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}

    .hero-desc{font-size:1rem;color:var(--muted);line-height:1.85;max-width:500px}
    .hero-desc strong{color:var(--cyan)}

    .hero-btns{display:flex;gap:1rem;flex-wrap:wrap;margin-top:2.5rem}
    .btn-c{display:inline-flex;align-items:center;gap:.5rem;font-family:var(--font-m);
           font-size:.72rem;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;
           text-decoration:none;padding:.85rem 2rem;transition:.25s;border:none;cursor:pointer}
    .btn-fill{background:var(--cyan);color:var(--bg0)}
    .btn-fill:hover{transform:translateY(-2px);box-shadow:0 12px 35px rgba(0,229,255,.3);color:var(--bg0)}
    .btn-ghost{background:transparent;color:var(--text);border:1px solid rgba(255,255,255,.18)!important}
    .btn-ghost:hover{border-color:var(--cyan)!important;color:var(--cyan)}

    .stats{display:flex;gap:2.5rem;margin-top:2.8rem;flex-wrap:wrap}
    .s-num{font-family:var(--font-d);font-size:2.1rem;font-weight:700;color:var(--cyan);line-height:1}
    .s-lbl{font-family:var(--font-m);font-size:.6rem;color:var(--muted);letter-spacing:2px;text-transform:uppercase;margin-top:.2rem}

    /* ── Avatar ────────────────────────── */
    .av-wrap{position:relative;display:inline-flex;align-items:center;justify-content:center}
    .av-orbit{position:absolute;border-radius:50%;border:1px solid rgba(0,229,255,.22)}
    .av-orbit-1{inset:-14px;animation:orbit 14s linear infinite}
    .av-orbit-2{inset:-28px;border-style:dashed;border-color:rgba(0,229,255,.1);animation:orbit 22s linear infinite reverse}
    .av-orbit-3{inset:-46px;border-color:rgba(139,92,246,.1);animation:orbit 32s linear infinite}
    @keyframes orbit{to{transform:rotate(360deg)}}
    .av-img{width:270px;height:270px;border-radius:50%;object-fit:cover;
            border:3px solid var(--cyan);display:block;
            box-shadow:0 0 50px rgba(0,229,255,.18),0 0 100px rgba(0,229,255,.07)}
    .av-placeholder{width:270px;height:270px;border-radius:50%;
                    background:linear-gradient(135deg,var(--bg3) 0%,#0a2244 100%);
                    border:3px solid var(--cyan);display:flex;align-items:center;justify-content:center;
                    font-size:5.5rem;box-shadow:0 0 50px rgba(0,229,255,.18)}
    .av-badge{position:absolute;bottom:12px;right:-8px;background:var(--green);color:var(--bg0);
              font-family:var(--font-m);font-size:.58rem;padding:.28rem .75rem;border-radius:20px;
              letter-spacing:1px;display:flex;align-items:center;gap:.35rem;font-weight:700}
    .av-badge::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--bg0);animation:pulse 2s infinite}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.25}}

    /* ══ Section commons ═════════════════════════════════════ */
    section{position:relative;z-index:1}
    .sec-pad{padding:6rem 0}
    .sec-num{font-family:var(--font-m);font-size:.68rem;color:var(--cyan);letter-spacing:3px;
             text-transform:uppercase;display:block;margin-bottom:.4rem}
    .sec-title{font-family:var(--font-d);font-size:clamp(2rem,4vw,3rem);font-weight:700;letter-spacing:-1px}
    .sec-bar{width:44px;height:2px;background:linear-gradient(90deg,var(--cyan),var(--purple));margin-top:.9rem}

    /* ══ About ═══════════════════════════════════════════════ */
    #about{background:var(--bg1)}
    .glass-card{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:2rem}
    .about-text{font-size:1rem;color:var(--muted);line-height:1.9}
    .about-text strong,.about-text b{color:var(--cyan);font-weight:500}
    .about-meta{display:flex;flex-wrap:wrap;gap:1rem;margin-top:1.4rem}
    .meta-item{font-family:var(--font-m);font-size:.68rem;color:var(--muted);display:flex;align-items:center;gap:.4rem}
    .meta-item i{color:var(--cyan)}
    .sk-cat-lbl{font-family:var(--font-m);font-size:.66rem;color:var(--cyan);letter-spacing:2px;
                text-transform:uppercase;margin-bottom:.6rem;margin-top:1.2rem}
    .sk-tags{display:flex;flex-wrap:wrap;gap:.45rem}
    .sk-tag{background:rgba(0,229,255,.06);border:1px solid rgba(0,229,255,.18);color:var(--text);
            font-family:var(--font-m);font-size:.66rem;padding:.25rem .75rem;border-radius:3px;
            letter-spacing:.5px;transition:.2s;cursor:default}
    .sk-tag:hover{background:rgba(0,229,255,.13);border-color:var(--cyan)}
    .sk-tag.ds{background:rgba(139,92,246,.07);border-color:rgba(139,92,246,.2);color:#c4b5fd}
    .sk-tag.ds:hover{background:rgba(139,92,246,.15);border-color:var(--purple)}
    .sk-tag.db{background:rgba(251,191,36,.06);border-color:rgba(251,191,36,.2);color:#fde68a}
    .sk-tag.db:hover{background:rgba(251,191,36,.12);border-color:var(--amber)}

    /* ══ Projects ════════════════════════════════════════════ */
    #projects{background:var(--bg0)}
    .filter-bar{display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:2.5rem}
    .f-btn{font-family:var(--font-m);font-size:.65rem;letter-spacing:1.5px;text-transform:uppercase;
           padding:.38rem 1rem;border-radius:3px;border:1px solid rgba(255,255,255,.12);
           background:transparent;color:var(--muted);cursor:pointer;transition:.2s}
    .f-btn.active,.f-btn:hover{border-color:var(--cyan);color:var(--cyan);background:rgba(0,229,255,.07)}
    .p-card{background:var(--card);border:1px solid rgba(0,229,255,.08);border-radius:10px;
            padding:1.8rem;transition:.3s;height:100%;position:relative;overflow:hidden;display:flex;flex-direction:column}
    .p-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;
                    background:linear-gradient(90deg,var(--cyan),var(--purple));
                    transform:scaleX(0);transform-origin:left;transition:transform .4s}
    .p-card:hover{transform:translateY(-7px);border-color:rgba(0,229,255,.3);box-shadow:0 24px 60px rgba(0,0,0,.45)}
    .p-card:hover::before{transform:scaleX(1)}
    .p-cat{font-family:var(--font-m);font-size:.58rem;letter-spacing:2px;text-transform:uppercase;
           padding:.2rem .6rem;border-radius:20px;display:inline-block;margin-bottom:.8rem}
    .cat-backend{background:rgba(0,229,255,.1);color:var(--cyan)}
    .cat-fullstack{background:rgba(0,255,136,.1);color:var(--green)}
    .cat-datascience{background:rgba(139,92,246,.12);color:#c4b5fd}
    .p-icon{font-size:2rem;margin-bottom:.8rem;display:block}
    .p-title{font-family:var(--font-d);font-size:1.1rem;font-weight:600;color:var(--text);margin-bottom:.6rem}
    .p-desc{font-size:.85rem;color:var(--muted);line-height:1.7;flex:1;margin-bottom:1.2rem}
    .p-techs{display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:1.3rem}
    .t-pill{background:rgba(139,92,246,.1);border:1px solid rgba(139,92,246,.22);
            color:#c4b5fd;font-family:var(--font-m);font-size:.6rem;padding:.18rem .55rem;border-radius:2px}
    .p-links{display:flex;gap:.8rem;margin-top:auto}
    .p-link{font-family:var(--font-m);font-size:.66rem;color:var(--muted);text-decoration:none;
            display:flex;align-items:center;gap:.35rem;letter-spacing:1px;text-transform:uppercase;transition:.2s}
    .p-link:hover{color:var(--cyan)}

    /* ══ Social Links ════════════════════════════════════════ */
    #links{background:var(--bg1)}
    .soc-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;max-width:860px;margin:0 auto}
    .soc-card{background:var(--card);border:1px solid rgba(255,255,255,.07);border-radius:10px;
              padding:1.6rem;text-decoration:none;color:var(--text);display:flex;align-items:center;gap:1rem;
              transition:.25s}
    .soc-card:hover{transform:translateY(-5px);color:var(--text)}
    .soc-card.linkedin:hover{border-color:#0a66c2;box-shadow:0 14px 40px rgba(10,102,194,.2)}
    .soc-card.github:hover   {border-color:#e8f4fd;box-shadow:0 14px 40px rgba(255,255,255,.08)}
    .soc-card.whatsapp:hover {border-color:#25d366;box-shadow:0 14px 40px rgba(37,211,102,.2)}
    .soc-card.email-link:hover{border-color:var(--cyan);box-shadow:0 14px 40px rgba(0,229,255,.18)}
    .soc-ico{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0}
    .soc-card.linkedin  .soc-ico{background:rgba(10,102,194,.14);color:#0a66c2}
    .soc-card.github    .soc-ico{background:rgba(255,255,255,.07);color:#e8f4fd}
    .soc-card.whatsapp  .soc-ico{background:rgba(37,211,102,.1);color:#25d366}
    .soc-card.email-link .soc-ico{background:rgba(0,229,255,.08);color:var(--cyan)}
    .soc-name{font-family:var(--font-d);font-weight:600;font-size:1rem}
    .soc-handle{font-family:var(--font-m);font-size:.65rem;color:var(--muted);letter-spacing:.5px;margin-top:.15rem}

    /* ══ Contact ═════════════════════════════════════════════ */
    #contact{background:var(--bg2)}
    .c-info-item{display:flex;align-items:center;gap:1rem;padding:.9rem 0;border-bottom:1px solid rgba(255,255,255,.05)}
    .c-info-item:last-child{border:none}
    .c-ico{width:42px;height:42px;border-radius:8px;background:rgba(0,229,255,.07);border:1px solid var(--border);
           display:flex;align-items:center;justify-content:center;color:var(--cyan);font-size:.95rem;flex-shrink:0}
    .c-lbl{font-family:var(--font-m);font-size:.62rem;color:var(--muted);letter-spacing:1.5px;text-transform:uppercase}
    .c-val{font-size:.92rem;color:var(--text)}
    .c-val a{color:var(--text);text-decoration:none;transition:.2s}
    .c-val a:hover{color:var(--cyan)}
    .f-label{font-family:var(--font-m);font-size:.65rem;color:var(--muted);letter-spacing:1.5px;
             text-transform:uppercase;display:block;margin-bottom:.45rem}
    .f-inp{width:100%;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.1);
           color:var(--text);font-family:var(--font-b);font-size:.9rem;padding:.78rem 1rem;
           border-radius:5px;outline:none;transition:.2s;margin-bottom:1rem}
    .f-inp:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(0,229,255,.07)}
    .f-inp::placeholder{color:rgba(90,125,160,.45)}
    textarea.f-inp{resize:vertical;min-height:115px;margin-bottom:1.2rem}
    #form-msg{display:none;margin-top:.9rem;font-family:var(--font-m);font-size:.76rem;padding:.6rem 1rem;border-radius:5px}
    #form-msg.ok{background:rgba(0,255,136,.08);border:1px solid rgba(0,255,136,.25);color:var(--green)}
    #form-msg.err{background:rgba(255,80,80,.08);border:1px solid rgba(255,80,80,.25);color:#ff6b6b}

    /* ══ Footer ══════════════════════════════════════════════ */
    footer{background:var(--bg1);border-top:1px solid rgba(0,229,255,.1);padding:3rem 0 2rem}
    .f-logo{font-family:var(--font-m);font-size:1rem;color:var(--cyan);letter-spacing:2px}
    .f-logo em{color:var(--text);font-style:normal}
    .f-desc{font-size:.83rem;color:var(--muted);margin:.4rem 0 1.4rem;line-height:1.7}
    .f-soc{display:flex;gap:.75rem}
    .f-soc a{width:34px;height:34px;border-radius:6px;border:1px solid rgba(255,255,255,.1);
             display:flex;align-items:center;justify-content:center;color:var(--muted);
             font-size:.82rem;text-decoration:none;transition:.2s}
    .f-soc a:hover{border-color:var(--cyan);color:var(--cyan)}
    .f-nav-lbl{font-family:var(--font-m);font-size:.65rem;color:var(--cyan);letter-spacing:2px;
               text-transform:uppercase;margin-bottom:.9rem}
    .f-nav{list-style:none;display:flex;flex-direction:column;gap:.6rem}
    .f-nav a{font-family:var(--font-m);font-size:.65rem;color:var(--muted);text-decoration:none;letter-spacing:1px;text-transform:uppercase;transition:.2s}
    .f-nav a:hover{color:var(--cyan)}
    .f-bottom{border-top:1px solid rgba(255,255,255,.05);padding-top:1.4rem;margin-top:1.5rem;
              display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.8rem}
    .f-copy{font-family:var(--font-m);font-size:.65rem;color:var(--muted);letter-spacing:1px}
    .f-copy span{color:var(--cyan)}

    /* ══ Reveal ══════════════════════════════════════════════ */
    .reveal{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease}
    .reveal.vis{opacity:1;transform:none}

    /* ══ Responsive ══════════════════════════════════════════ */
    @media(max-width:768px){
      .n-ul{display:none}
      .burger{display:flex}
      .hero-name{font-size:clamp(2.8rem,12vw,5rem)}
      .av-img,.av-placeholder{width:210px;height:210px}
      .stats{gap:1.5rem}
      .soc-grid{grid-template-columns:1fr}
      .f-bottom{flex-direction:column;align-items:flex-start}
    }
  </style>
</head>
<body>

<!-- Cursor -->
<div id="cur-d"></div>
<div id="cur-r"></div>

<!-- ═══════════════ NAVBAR ═══════════════════════════════════ -->
<nav id="nav">
  <a href="#hero" class="n-logo">bill<em>.dev</em></a>
  <ul class="n-ul">
    <li><a href="#about">About</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#links">Links</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="mailto:<?= $email ?>" class="n-hire">Hire Me</a></li>
  </ul>
  <button class="burger" id="burger" onclick="toggleMob()">
    <span></span><span></span><span></span>
  </button>
</nav>
<ul class="mob-nav" id="mobNav">
  <li><a href="#about" onclick="closeMob()">About</a></li>
  <li><a href="#projects" onclick="closeMob()">Projects</a></li>
  <li><a href="#links" onclick="closeMob()">Links</a></li>
  <li><a href="#contact" onclick="closeMob()">Contact</a></li>
  <li><a href="mailto:<?= $email ?>" class="n-hire" style="font-family:var(--font-m);font-size:.68rem;letter-spacing:1.5px;text-decoration:none;color:var(--cyan);padding:.4rem 1rem;border:1px solid var(--cyan);border-radius:3px;width:fit-content">Hire Me</a></li>
</ul>

<!-- ═══════════════ HERO ══════════════════════════════════════ -->
<section id="hero">
  <div class="grid-bg"></div>
  <div class="hero-glow"></div>
  <div class="hero-glow2"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="row align-items-center gy-5">

      <!-- Copy -->
      <div class="col-lg-7 order-2 order-lg-1">
        <p class="tag-line">Available for Work · <?= $location ?></p>
        <h1 class="hero-name">
          Bill<br><span class="outline">Onyoni</span>
        </h1>
        <p class="hero-role" id="typed-role"><span class="cursor-blink"></span></p>
        <p class="hero-desc">
          I architect and build <strong>robust digital products</strong> — from pixel-perfect frontends and
          scalable APIs to data pipelines and machine learning systems.
          Engineering impact across the full stack.
        </p>
        <div class="hero-btns">
          <a href="#projects" class="btn-c btn-fill"><i class="fa fa-code"></i> View Projects</a>
          <a href="#contact"  class="btn-c btn-ghost"><i class="fa fa-paper-plane"></i> Get In Touch</a>
        </div>
        <div class="stats">
          <div><div class="s-num" id="st1">0</div><div class="s-lbl">Years Exp.</div></div>
          <div><div class="s-num" id="st2">0</div><div class="s-lbl">Projects</div></div>
          <div><div class="s-num" id="st3">0</div><div class="s-lbl">Happy Clients</div></div>
          <div><div class="s-num" id="st4">0</div><div class="s-lbl">Technologies</div></div>
        </div>
      </div>

      <!-- Avatar -->
      <div class="col-lg-5 order-1 order-lg-2 d-flex justify-content-center">
        <div class="av-wrap">
          <div class="av-orbit av-orbit-1"></div>
          <div class="av-orbit av-orbit-2"></div>
          <div class="av-orbit av-orbit-3"></div>
          <?php if ($has_photo): ?>
            <img src="<?= htmlspecialchars($photo_file) ?>" alt="<?= $name ?>" class="av-img">
          <?php else: ?>
            <!--
              ╔═══════════════════════════════════════════════╗
              ║  ADD YOUR PHOTO:                              ║
              ║  1. Place your image in  assets/img/          ║
              ║  2. Name it  profile.jpg  (or .png/.webp)     ║
              ║  3. Reload — the photo will appear here       ║
              ╚═══════════════════════════════════════════════╝
            -->
            <div class="av-placeholder">👨‍💻</div>
          <?php endif; ?>
          <div class="av-badge">● Open to Work</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════ ABOUT ═════════════════════════════════════ -->
<section id="about" class="sec-pad">
  <div class="container">
    <div class="row mb-5 reveal">
      <div class="col-12">
        <span class="sec-num">// 01</span>
        <h2 class="sec-title">About Me</h2>
        <div class="sec-bar"></div>
      </div>
    </div>
    <div class="row gy-4">
      <div class="col-lg-6 reveal">
        <div class="glass-card h-100">
          <p class="about-text" style="margin-bottom:1rem">
            I'm <b>Bill Onyoni</b> — a passionate <b>Full Stack Software Engineer</b> and
            <b>Data Scientist</b> with <b>1+ years</b> of experience designing and shipping
            high-performance digital products.
          </p>
          <p class="about-text" style="margin-bottom:1rem">
            I operate across the entire stack: building elegant, responsive frontends with
            <b>React</b> and <b>Vue</b>; crafting robust backends in <b>PHP/Laravel</b>,
            <b>Node.js</b> and <b>Python</b>; and turning raw data into actionable intelligence
            with <b>SQL, Pandas, Scikit-learn</b> and machine learning pipelines.
          </p>
          <p class="about-text">
            I'm committed to clean code, scalable architecture, and real-world impact —
            especially across <b>East Africa's</b> fast-growing tech ecosystem.
          </p>
          <div class="about-meta">
            <span class="meta-item"><i class="fa fa-map-marker-alt"></i><?= $location ?></span>
            <span class="meta-item"><i class="fa fa-graduation-cap"></i>BSc. Computer Science</span>
            <span class="meta-item"><i class="fa fa-language"></i>English · Swahili</span>
            <span class="meta-item"><i class="fa fa-circle" style="color:var(--green);font-size:.45rem"></i>Open to remote / on-site</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="glass-card h-100">
          <div style="font-family:var(--font-m);font-size:.66rem;color:var(--cyan);letter-spacing:2px;text-transform:uppercase;margin-bottom:.5rem">Tech Stack</div>
          <?php
          $tag_classes = ['Frontend'=>'','Backend'=>'','Database/SQL'=>'db','Data Science'=>'ds','DevOps/Cloud'=>''];
          foreach($skills as $cat => $items):
            $cls = $tag_classes[$cat] ?? '';
          ?>
          <div class="sk-cat-lbl"><?= $cat ?></div>
          <div class="sk-tags" style="margin-bottom:.4rem">
            <?php foreach($items as $s): ?>
            <span class="sk-tag <?= $cls ?>"><?= $s ?></span>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ PROJECTS ══════════════════════════════════ -->
<section id="projects" class="sec-pad">
  <div class="container">
    <div class="row mb-4 reveal">
      <div class="col-12">
        <span class="sec-num">// 02</span>
        <h2 class="sec-title">Featured Projects</h2>
        <div class="sec-bar"></div>
      </div>
    </div>
    <div class="filter-bar reveal">
      <button class="f-btn active" data-filter="all">All</button>
      <button class="f-btn" data-filter="Full Stack">Full Stack</button>
      <button class="f-btn" data-filter="Backend">Backend</button>
      <button class="f-btn" data-filter="Data Science">Data Science</button>
    </div>
    <div class="row gy-4" id="proj-grid">
      <?php foreach($projects as $i => $p):
        $cat_slug = str_replace(' ','',strtolower($p['category']));
        $cat_cls  = 'cat-' . $cat_slug;
      ?>
      <div class="col-md-6 col-xl-4 reveal p-item" data-cat="<?= htmlspecialchars($p['category']) ?>" style="transition-delay:<?= $i*70 ?>ms">
        <div class="p-card">
          <span class="p-cat <?= $cat_cls ?>"><?= $p['category'] ?></span>
          <span class="p-icon"><?= $p['icon'] ?></span>
          <h3 class="p-title"><?= $p['title'] ?></h3>
          <p class="p-desc"><?= $p['desc'] ?></p>
          <div class="p-techs">
            <?php foreach($p['tech'] as $t): ?>
            <span class="t-pill"><?= $t ?></span>
            <?php endforeach; ?>
          </div>
          <div class="p-links">
            <a href="<?= $p['github'] ?>" target="_blank" class="p-link"><i class="fab fa-github"></i> Code</a>
            <a href="<?= $p['live'] ?>"   target="_blank" class="p-link"><i class="fa fa-external-link-alt"></i> Live</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5 reveal">
      <a href="https://github.com/billnyachio" target="_blank" class="btn-c btn-ghost" style="border:1px solid rgba(255,255,255,.18)">
        <i class="fab fa-github"></i> View All on GitHub
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════ SOCIAL LINKS ══════════════════════════════ -->
<section id="links" class="sec-pad">
  <div class="container">
    <div class="row mb-5 reveal">
      <div class="col-12 text-center">
        <span class="sec-num" style="justify-content:center;display:flex">// 03</span>
        <h2 class="sec-title text-center">Find Me Online</h2>
        <div class="sec-bar mx-auto"></div>
      </div>
    </div>
    <div class="soc-grid reveal">
      <?php foreach($socials as $s): ?>
      <a href="<?= $s['url'] ?>" target="_blank" class="soc-card <?= $s['cls'] ?>">
        <div class="soc-ico"><i class="<?= $s['icon'] ?>"></i></div>
        <div>
          <div class="soc-name"><?= $s['label'] ?></div>
          <div class="soc-handle"><?= $s['handle'] ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════ CONTACT ═══════════════════════════════════ -->
<section id="contact" class="sec-pad">
  <div class="container">
    <div class="row mb-5 reveal">
      <div class="col-12">
        <span class="sec-num">// 04</span>
        <h2 class="sec-title">Get In Touch</h2>
        <div class="sec-bar"></div>
      </div>
    </div>
    <div class="row gy-4">

      <!-- Info panel -->
      <div class="col-lg-4 reveal">
        <div class="glass-card h-100">
          <p style="color:var(--muted);font-size:.92rem;line-height:1.8;margin-bottom:1.4rem">
            Have a project, collab idea, or just want to say hello? My inbox is always open.
          </p>
          <div class="c-info-item">
            <div class="c-ico"><i class="fa fa-envelope"></i></div>
            <div><div class="c-lbl">Email</div><div class="c-val"><a href="mailto:<?= $email ?>"><?= $email ?></a></div></div>
          </div>
          <div class="c-info-item">
            <div class="c-ico"><i class="fab fa-whatsapp"></i></div>
            <div><div class="c-lbl">WhatsApp</div><div class="c-val"><a href="https://wa.me/254717728990"><?= $phone ?></a></div></div>
          </div>
          <div class="c-info-item">
            <div class="c-ico"><i class="fa fa-map-marker-alt"></i></div>
            <div><div class="c-lbl">Location</div><div class="c-val"><?= $location ?></div></div>
          </div>
          <div class="c-info-item">
            <div class="c-ico"><i class="fa fa-clock"></i></div>
            <div><div class="c-lbl">Response Time</div><div class="c-val">Within 24 hours</div></div>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="col-lg-8 reveal">
        <div class="glass-card">
          <form id="cf" novalidate>
            <div class="row">
              <div class="col-md-6">
                <label class="f-label">Your Name *</label>
                <input type="text" name="name" class="f-inp" placeholder="John Doe" required>
              </div>
              <div class="col-md-6">
                <label class="f-label">Email Address *</label>
                <input type="email" name="email" class="f-inp" placeholder="john@example.com" required>
              </div>
              <div class="col-12">
                <label class="f-label">Subject *</label>
                <input type="text" name="subject" class="f-inp" placeholder="Project Collaboration" required>
              </div>
              <div class="col-12">
                <label class="f-label">Message *</label>
                <textarea name="message" class="f-inp" placeholder="Tell me about your project or idea..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-c btn-fill" id="cf-btn" style="border:none;cursor:pointer">
                  <i class="fa fa-paper-plane" id="cf-ico"></i>
                  <span id="cf-txt">Send Message</span>
                </button>
                <div id="form-msg"></div>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════ FOOTER ════════════════════════════════════ -->
<footer>
  <div class="container">
    <div class="row gy-4">
      <div class="col-md-5">
        <div class="f-logo">bill<em>.dev</em></div>
        <p class="f-desc">Full Stack Engineer & Data Scientist building scalable digital products from Nairobi, Kenya.</p>
        <div class="f-soc">
          <?php foreach($socials as $s): ?>
          <a href="<?= $s['url'] ?>" target="_blank"><i class="<?= $s['icon'] ?>"></i></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-3 offset-md-1">
        <div class="f-nav-lbl">Navigation</div>
        <ul class="f-nav">
          <li><a href="#about">About</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#links">Links</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <div class="f-nav-lbl">Connect</div>
        <ul class="f-nav">
          <li><a href="https://github.com/billnyachio" target="_blank">GitHub</a></li>
          <li><a href="https://linkedin.com/in/billonyoni" target="_blank">LinkedIn</a></li>
          <li><a href="https://wa.me/254717728990" target="_blank">WhatsApp</a></li>
          <li><a href="#">Download CV</a></li>
        </ul>
      </div>
    </div>
    <div class="f-bottom">
      <p class="f-copy">© <?= $year ?> <span>Bill Onyoni</span>. Built with PHP · Bootstrap · Tailwind · JS</p>
      <p class="f-copy">Crafted with <span>♥</span> in Nairobi, Kenya</p>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ─── Cursor ──────────────────────────────────────── */
const cd=document.getElementById('cur-d'),cr=document.getElementById('cur-r');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY});
(function tick(){cd.style.cssText=`left:${mx}px;top:${my}px`;rx+=(mx-rx)*.1;ry+=(my-ry)*.1;cr.style.cssText=`left:${rx}px;top:${ry}px`;requestAnimationFrame(tick)})();
document.querySelectorAll('a,button,.p-card,.soc-card').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cr.style.width='46px';cr.style.height='46px';cr.style.borderColor='rgba(0,229,255,.9)'});
  el.addEventListener('mouseleave',()=>{cr.style.width='24px';cr.style.height='24px';cr.style.borderColor='rgba(0,229,255,.55)'});
});

/* ─── Navbar scroll ──────────────────────────────── */
window.addEventListener('scroll',()=>document.getElementById('nav').classList.toggle('s',scrollY>50));

/* ─── Mobile nav ─────────────────────────────────── */
function toggleMob(){document.getElementById('mobNav').classList.toggle('open')}
function closeMob(){document.getElementById('mobNav').classList.remove('open')}

/* ─── Scroll reveal ──────────────────────────────── */
new IntersectionObserver(entries=>entries.forEach(e=>e.isIntersecting&&e.target.classList.add('vis')),{threshold:.1})
  .observe && document.querySelectorAll('.reveal').forEach(el=>new IntersectionObserver(([e])=>e.isIntersecting&&e.target.classList.add('vis'),{threshold:.1}).observe(el));

/* ─── Typing effect ──────────────────────────────── */
const roles=["Full Stack Software Engineer","PHP & Laravel Developer","React & Vue.js Specialist","Data Scientist & ML Engineer","SQL & Database Architect"];
let ri=0,ci=0,del=false;
const roleEl=document.getElementById('typed-role');
function type(){
  const cur=roles[ri];
  const txt=del?cur.slice(0,ci-1):cur.slice(0,ci+1);
  roleEl.innerHTML=txt+'<span class="cursor-blink"></span>';
  del?ci--:ci++;
  if(!del&&ci===cur.length){setTimeout(()=>del=true,2200);setTimeout(type,2200);return}
  if(del&&ci===0){del=false;ri=(ri+1)%roles.length}
  setTimeout(type,del?45:85);
}
setTimeout(type,900);

/* ─── Counter animation ──────────────────────────── */
function countUp(el,target,suffix=''){
  let n=0;const step=Math.ceil(target/60);
  const t=setInterval(()=>{n=Math.min(n+step,target);el.textContent=n+suffix;if(n>=target)clearInterval(t)},25);
}
const statsObs=new IntersectionObserver(entries=>{
  if(entries[0].isIntersecting){
    countUp(document.getElementById('st1'),5,'+');
    countUp(document.getElementById('st2'),30,'+');
    countUp(document.getElementById('st3'),15,'+');
    countUp(document.getElementById('st4'),20,'+');
    statsObs.disconnect();
  }
},{threshold:.3});
statsObs.observe(document.querySelector('.stats'));

/* ─── Project filter ─────────────────────────────── */
document.querySelectorAll('.f-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.f-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const f=btn.dataset.filter;
    document.querySelectorAll('.p-item').forEach(item=>{
      const match=f==='all'||item.dataset.cat===f;
      item.style.transition='opacity .3s,transform .3s';
      item.style.opacity=match?'1':'0';
      item.style.transform=match?'':'scale(.96)';
      item.style.pointerEvents=match?'':'none';
    });
  });
});

/* ─── Contact form AJAX ───────────────────────────── */
document.getElementById('cf').addEventListener('submit',async function(e){
  e.preventDefault();
  const btn=document.getElementById('cf-btn');
  const ico=document.getElementById('cf-ico');
  const txt=document.getElementById('cf-txt');
  const msg=document.getElementById('form-msg');

  // Client-side validation
  const fields=['name','email','subject','message'];
  let valid=true;
  fields.forEach(f=>{
    const el=this.querySelector(`[name="${f}"]`);
    if(!el.value.trim()){el.style.borderColor='rgba(255,80,80,.6)';valid=false}
    else el.style.borderColor='';
  });
  if(!valid){msg.className='err';msg.textContent='⚠ Please fill in all required fields.';msg.style.display='block';return}

  // Loading state
  btn.disabled=true;
  ico.className='fa fa-spinner fa-spin';
  txt.textContent='Sending...';
  msg.style.display='none';

  try{
    const res=await fetch('send_mail.php',{
      method:'POST',
      body:new FormData(this)
    });
    const data=await res.json();

    if(data.success){
      msg.className='ok';
      msg.textContent='✓ '+data.message;
      this.reset();
      // reset button
      ico.className='fa fa-check';
      txt.textContent='Sent!';
      btn.style.background='var(--green)';
      setTimeout(()=>{btn.disabled=false;ico.className='fa fa-paper-plane';txt.textContent='Send Message';btn.style.background='';},4000);
    }else{
      throw new Error(data.message||'Something went wrong.');
    }
  }catch(err){
    msg.className='err';
    msg.textContent='✗ '+err.message;
    btn.disabled=false;
    ico.className='fa fa-paper-plane';
    txt.textContent='Send Message';
  }
  msg.style.display='block';
});
</script>
</body>
</html>
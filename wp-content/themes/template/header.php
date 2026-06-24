<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>ATC – Association Togolaise des Consommateurs</title>
  <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400;1,600;1,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ===== PALETTE LOGO ATC : BLEU #011875 · ROUGE #B92F29 ===== */
    :root {
      /* — Bleu logo (primaire) — */
      --bleu:           #011875;
      --bleu-fonce:     #010f52;
      --bleu-moyen:     #0a2a9e;
      --bleu-clair:     rgba(1,24,117,0.07);

      /* — Rouge logo (accent) — */
      --rouge:          #B92F29;
      --rouge-fonce:    #8f1f1a;
      --rouge-lt:       rgba(185,47,41,0.08);

      /* — Drapeau togolais (bandes uniquement) — */
      --vert:           #006B3F;
      --vert-clair:     #009E60;
      --vert-fonce:     #004d2e;
      --jaune:          #FFCC00;
      --jaune-dore:     #E6A800;

      /* — Neutres — */
      --blanc:          #FFFFFF;
      --gris-clair:     #F8FAFC;
      --gris-moyen:     #E2E8F0;
      --gris-texte:     #4A5568;
      --texte-fonce:    #1A202C;
      --t: all 0.38s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; font-size: 16px; }

    body {
      font-family: 'Kumbh Sans', sans-serif;
      background: var(--blanc);
      color: var(--texte-fonce);
      line-height: 1.7;
      overflow-x: hidden;
    }

    h1, h2, h3 { font-family: 'Playfair Display', serif; line-height: 1.2; }
    .kumbh { font-family: 'Kumbh Sans', sans-serif; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 28px; }

    /* ─────────────────────────────────────────
       TOPBAR  — fond bleu logo
    ───────────────────────────────────────── */
    .topbar {
      background: var(--bleu);
      color: rgba(255,255,255,0.70);
      font-size: 0.82rem;
      font-weight: 500;
      padding: 12px 0;
      position: relative;
      overflow: hidden;
    }
    /* Dégradé d'ambiance subtil */
    .topbar::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg,
        rgba(10,42,158,.35) 0%,
        transparent 55%,
        rgba(185,47,41,.12) 100%);
      pointer-events: none;
    }
    /* Barre drapeau en bas */
    .topbar::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg,
        var(--vert)  0%,  var(--vert)  33%,
        var(--jaune) 33%, var(--jaune) 66%,
        var(--rouge) 66%, var(--rouge) 100%);
    }
    .topbar .inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      position: relative; z-index: 1;
    }
    .topbar .infos { display: flex; gap: 28px; flex-wrap: wrap; }
    .topbar .infos span {
      display: flex; align-items: center; gap: 8px;
      transition: var(--t);
    }
    .topbar .infos span:hover { color: var(--blanc); }
    .topbar .infos i { color: var(--jaune); font-size: 0.85rem; }
    .topbar .socials { display: flex; gap: 10px; }
    .topbar .socials a {
      width: 30px; height: 30px;
      border-radius: 50%;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.14);
      color: rgba(255,255,255,0.65);
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 0.8rem;
      transition: var(--t);
      text-decoration: none;
    }
    .topbar .socials a:hover {
      background: var(--rouge);
      border-color: var(--rouge);
      color: var(--blanc);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(185,47,41,.4);
    }

    /* Bouton Alerter — rouge logo */
    .btn-alerter {
      background: var(--rouge);
      color: var(--blanc) !important;
      padding: 6px 16px;
      border-radius: 40px;
      font-weight: 700;
      font-size: 0.75rem;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: var(--t);
      box-shadow: 0 3px 12px rgba(185,47,41,.35);
      position: relative;
      overflow: hidden;
    }
    .btn-alerter::before {
      content: '';
      position: absolute;
      top: 0; left: -100%; width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.2), transparent);
      transition: left .4s ease;
    }
    .btn-alerter:hover::before { left: 100%; }
    .btn-alerter:hover {
      background: var(--rouge-fonce);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(185,47,41,.45);
    }

    /* ─────────────────────────────────────────
       NAVBAR  — fond blanc, texte bleu logo
    ───────────────────────────────────────── */
    .navbar {
      background: rgba(255,255,255,0.98);
      backdrop-filter: blur(24px);
      position: sticky; top: 0; z-index: 9999;
      border-bottom: 2px solid var(--gris-moyen);
      transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .navbar.scrolled {
      box-shadow: 0 4px 30px rgba(1,24,117,0.14);
      border-bottom-color: rgba(1,24,117,0.12);
    }
    .navbar .inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 28px;
    }

    /* ── Logo centré (image) ── */
    .nav-center a {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      transition: var(--t);
    }
    .nav-center a:hover { transform: scale(1.03); }
    .logo-img {
      height: 52px;
      width: auto;
      display: block;
      /* Ombre légère pour que le logo ressorte sur fond blanc */
      filter: drop-shadow(0 2px 6px rgba(1,24,117,.18));
    }

    /* ── Liens nav — texte bleu logo ── */
    .nav-links {
      display: flex; align-items: center; gap: 4px;
      list-style: none;
    }
    .nav-links > li { position: relative; }
    .nav-links > li > a {
      font-family: 'Kumbh Sans', sans-serif;
      font-size: 0.82rem; font-weight: 700;
      color: var(--bleu);            /* Bleu logo */
      text-decoration: none;
      padding: 9px 14px;
      border-radius: 30px;
      display: flex; align-items: center; gap: 5px;
      transition: var(--t);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      white-space: nowrap;
    }
    .nav-links > li > a:hover,
    .nav-links > li > a.active {
      color: var(--rouge);           /* Rouge logo au survol */
      background: var(--rouge-lt);
    }
    .nav-links > li > a i.chevron {
      font-size: 0.6rem;
      opacity: .45;
      transition: transform 0.3s ease;
    }
    .nav-links > li:hover > a i.chevron { transform: rotate(180deg); }

    /* ── Dropdown — bordure supérieure bleu logo ── */
    .dropdown-panel {
      position: absolute; top: calc(100% + 8px); left: 0;
      background: var(--blanc);
      border: 1px solid var(--gris-moyen);
      border-top: 3px solid var(--bleu);   /* Accentuation bleu */
      border-radius: 0 0 18px 18px;
      min-width: 230px;
      padding: 10px;
      box-shadow: 0 20px 50px rgba(1,24,117,0.12);
      opacity: 0; visibility: hidden;
      transform: translateY(10px);
      transition: var(--t);
      z-index: 100;
      list-style: none;
    }
    .nav-links > li:hover .dropdown-panel {
      opacity: 1; visibility: visible; transform: translateY(0);
    }
    .dropdown-panel li a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 16px;
      border-radius: 12px;
      font-size: 0.8rem; font-weight: 600;
      color: var(--bleu);            /* Bleu logo */
      text-decoration: none;
      transition: var(--t);
      text-transform: uppercase;
      letter-spacing: 0.2px;
    }
    .dropdown-panel li a:hover {
      background: var(--gris-clair);
      color: var(--rouge);           /* Rouge logo au survol */
      padding-left: 22px;
    }

    /* ── Bouton Adhérer — bleu logo ── */
    .btn-nav-cta {
      font-family: 'Kumbh Sans', sans-serif !important;
      background: linear-gradient(135deg, var(--bleu) 0%, var(--bleu-fonce) 100%) !important;
      color: #fff !important;
      border-radius: 50px !important;
      padding: 10px 22px !important;
      margin-left: 6px;
      box-shadow: 0 5px 18px rgba(1,24,117,0.32) !important;
      font-weight: 700 !important;
      font-size: 0.82rem !important;
      text-transform: uppercase !important;
    }
    .btn-nav-cta:hover {
      transform: translateY(-2px) !important;
      box-shadow: 0 9px 24px rgba(1,24,117,0.42) !important;
      background: linear-gradient(135deg, var(--bleu-moyen) 0%, var(--bleu) 100%) !important;
      color: #fff !important;
    }

    /* ── Hamburger ── */
    .hamburger {
      display: none; background: none; border: none; cursor: pointer;
      color: var(--bleu); font-size: 1.4rem; padding: 6px;
      transition: var(--t); line-height: 1;
    }
    .hamburger:hover { color: var(--rouge); }

    /* ── Menu mobile ── */
    .mobile-nav {
      display: none; flex-direction: column;
      background: var(--blanc);
      border-top: 1px solid var(--gris-moyen);
      padding: 10px 20px 20px;
    }
    .mobile-nav.open { display: flex; }
    .mobile-nav a {
      padding: 14px 4px;
      border-bottom: 1px solid var(--gris-moyen);
      font-weight: 700; color: var(--bleu); text-decoration: none;
      font-size: 0.88rem; transition: var(--t);
      text-transform: uppercase;
    }
    .mobile-nav a:hover { color: var(--rouge); padding-left: 10px; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
      .nav-links > li > a { padding: 8px 10px; font-size: .76rem; }
    }
    @media (max-width: 992px) {
      .nav-links { display: none !important; }
      .hamburger { display: block; }
    }
    @media (max-width: 600px) {
      .topbar .infos span:not(:first-child) { display: none; }
    }
  </style>
</head>
<body>

<!-- ═══════ TOPBAR ═══════ -->
<div class="topbar">
  <div class="container inner">
    <div class="infos">
      <span><i class="fas fa-envelope"></i> atctogo@yahoo.fr</span>
      <span><i class="fas fa-phone-alt"></i> +228 90 04 35 10</span>
      
    </div>
    <div style="display: flex; gap: 16px; align-items: center;">
      <a href="<?php echo esc_url(home_url('/alerter')); ?>" class="btn-alerter">
        <i class="fas fa-exclamation-triangle"></i> Nous alerter
      </a>
      <div class="socials">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter/X"><i class="fab fa-x-twitter"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
  </div>
</div>

<?php
$home_url        = home_url('/');
$historique_url  = home_url('/historique');
$mot_directeur_url = home_url('/mot-du-directeur');
$objectifs_url   = home_url('/objectifs');
$missions_url    = home_url('/mission');
$activites_url   = home_url('/activites');
$infos_url       = home_url('/infos-pratiques');
$contact_url     = home_url('/contact');
$adhesion_url    = home_url('/adhesion');
$alerter_url     = home_url('/alerter');
$photos_url      = home_url('/photos');
$videos_url      = home_url('/videos');

$current_slug    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$is_home         = ($current_slug === '');
$is_activites    = ($current_slug === 'activites');
$is_infos        = ($current_slug === 'infos-pratiques');
$is_contact      = ($current_slug === 'contact');
$is_adhesion     = ($current_slug === 'adhesion');
?>

<!-- ═══════ NAVBAR ═══════ -->
<nav class="navbar" id="mainNav">
  <div class="container inner">

    <!-- GAUCHE -->
    <div class="nav-left">
      <ul class="nav-links">
        <li>
          <a href="<?php echo esc_url($home_url); ?>"
             class="<?php echo $is_home ? 'active' : ''; ?>">Accueil</a>
        </li>
        <li class="dropdown">
          <a href="#">Qui sommes-nous <i class="fas fa-chevron-down chevron"></i></a>
          <ul class="dropdown-panel">
            <li><a href="<?php echo esc_url($historique_url); ?>">Historique</a></li>
            <li><a href="<?php echo esc_url($mot_directeur_url); ?>">Mot du Président</a></li>
            <li><a href="<?php echo esc_url($objectifs_url); ?>">Objectifs</a></li>
            <li><a href="<?php echo esc_url($missions_url); ?>">Mission</a></li>
          </ul>
        </li>
        <li>
          <a href="<?php echo esc_url($activites_url); ?>"
             class="<?php echo $is_activites ? 'active' : ''; ?>">Activités</a>
        </li>
      </ul>
    </div>

    <!-- CENTRE : Logo image -->
    <div class="nav-center">
      <a href="<?php echo esc_url($home_url); ?>" aria-label="ATC – Accueil">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo_atc.png'); ?>"
          alt="Logo ATC – Association Togolaise des Consommateurs"
          class="logo-img"
        >
      </a>
    </div>

    <!-- DROITE -->
    <div class="nav-right">
      <ul class="nav-links">
        <li>
          <a href="<?php echo esc_url($infos_url); ?>"
             class="<?php echo $is_infos ? 'active' : ''; ?>">Infos pratiques</a>
        </li>
        <li class="dropdown">
          <a href="#">Galerie <i class="fas fa-chevron-down chevron"></i></a>
          <ul class="dropdown-panel">
            <li><a href="<?php echo esc_url($photos_url); ?>">Photos</a></li>
            <li><a href="<?php echo esc_url($videos_url); ?>">Vidéos</a></li>
          </ul>
        </li>
        <li>
          <a href="<?php echo esc_url($contact_url); ?>"
             class="<?php echo $is_contact ? 'active' : ''; ?>">Contact</a>
        </li>
        <li>
          <a href="<?php echo esc_url($adhesion_url); ?>"
             class="btn-nav-cta <?php echo $is_adhesion ? 'active' : ''; ?>">
            <i class="fas fa-id-card"></i> Adhérer
          </a>
        </li>
      </ul>
    </div>

    <!-- Hamburger (mobile) -->
    <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
      <i class="fas fa-bars"></i>
    </button>

  </div>

  <!-- Navigation mobile -->
  <div class="mobile-nav" id="mobileNav" aria-label="Navigation mobile">
    <a href="<?php echo esc_url($home_url); ?>">Accueil</a>
    <a href="<?php echo esc_url($historique_url); ?>">Historique</a>
    <a href="<?php echo esc_url($mot_directeur_url); ?>">Mot du Directeur</a>
    <a href="<?php echo esc_url($objectifs_url); ?>">Objectifs</a>
    <a href="<?php echo esc_url($missions_url); ?>">Mission</a>
    <a href="<?php echo esc_url($activites_url); ?>">Activités</a>
    <a href="<?php echo esc_url($infos_url); ?>">Infos pratiques</a>
    <a href="<?php echo esc_url($photos_url); ?>">Photos</a>
    <a href="<?php echo esc_url($videos_url); ?>">Vidéos</a>
    <a href="<?php echo esc_url($contact_url); ?>">Contact</a>
    <a href="<?php echo esc_url($adhesion_url); ?>">Adhérer</a>
  </div>
</nav>

<!-- ═══════ JS ═══════ -->
<script>
(function () {
  'use strict';

  /* Hamburger */
  var hb  = document.getElementById('hamburger');
  var mob = document.getElementById('mobileNav');
  if (hb && mob) {
    hb.addEventListener('click', function () {
      var open = mob.classList.toggle('open');
      hb.setAttribute('aria-expanded', open ? 'true' : 'false');
      var ico = hb.querySelector('i');
      if (ico) ico.className = open ? 'fas fa-times' : 'fas fa-bars';
    });
    document.addEventListener('click', function (e) {
      if (!hb.contains(e.target) && !mob.contains(e.target)) {
        mob.classList.remove('open');
        hb.setAttribute('aria-expanded', 'false');
        var ico = hb.querySelector('i');
        if (ico) ico.className = 'fas fa-bars';
      }
    });
  }

  /* Ombre navbar au scroll */
  var nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', function () {
      nav.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }
})();
</script>


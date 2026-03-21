@extends('layouts.admin')
@section('content')
<style>
/* ═══════════════════════════════════════════════════
   ROOT TOKENS
═══════════════════════════════════════════════════ */
:root {
  --gold:       #b08d57;
  --gold-light: #c9a96e;
  --gold-dark:  #8a6a38;
  --cream:      #f8f4ef;
  --dark:       #1a1a1a;
  --charcoal:   #2c2c2c;
  --mid:        #6b6b6b;
  --serif:      'Cormorant Garamond', Georgia, serif;
  --sans:       'Jost', sans-serif;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

#sp-site {
  font-family: var(--sans);
  color: var(--dark);
  background: #fff;
  overflow-x: hidden;
}

/* ── HEADER ─────────────────────────────────────── */
.sp-header {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 48px;
  transition: background .4s, padding .4s, box-shadow .4s;
}

.sp-header.scrolled {
  background: rgba(26,26,26,.95);
  padding: 12px 48px;
  box-shadow: 0 2px 30px rgba(0,0,0,.3);
}

.sp-logo {
  font-family: var(--serif);
  font-size: 1.75rem;
  font-weight: 400;
  color: #fff;
  text-decoration: none;
  letter-spacing: .04em;
  transition: color .3s;
}
.sp-logo:hover { color: var(--gold-light); }

.sp-header-right { display: flex; align-items: center; gap: 20px; }

/* Language dropdown */
.sp-lang-wrap { position: relative; }

.sp-lang-btn {
  display: flex; align-items: center; gap: 6px;
  background: none; border: none; cursor: pointer;
  color: #fff; font-family: var(--sans); font-size: .85rem;
  padding: 6px 10px; border-radius: 4px;
  transition: color .3s;
}
.sp-lang-btn:hover { color: var(--gold-light); }

.sp-lang-dropdown {
  display: none;
  position: absolute; top: calc(100% + 8px); right: 0;
  background: #fff;
  border-radius: 6px;
  min-width: 140px;
  box-shadow: 0 12px 40px rgba(0,0,0,.15);
  overflow: hidden;
  z-index: 999;
  animation: fadeDown .2s ease;
}

@keyframes fadeDown {
  from { opacity:0; transform:translateY(-6px); }
  to   { opacity:1; transform:translateY(0); }
}

.sp-lang-dropdown.open { display: block; }

.sp-lang-item {
  display: block; padding: 12px 20px;
  font-family: var(--sans); font-size: .9rem; color: var(--dark);
  text-decoration: none; cursor: pointer;
  transition: background .2s, color .2s;
  border-left: 3px solid transparent;
}
.sp-lang-item:hover, .sp-lang-item.active {
  background: #faf7f2; color: var(--gold);
  border-left-color: var(--gold);
}

/* Avatar */
.sp-avatar {
  width: 38px; height: 38px; border-radius: 50%;
  background: #888; overflow: hidden; cursor: pointer;
  border: 2px solid rgba(255,255,255,.3);
  transition: border-color .3s;
}
.sp-avatar:hover { border-color: var(--gold-light); }
.sp-avatar img { width: 100%; height: 100%; object-fit: cover; }

/* Reservation btn */
.sp-btn-reservation {
  border: 1.5px solid rgba(255,255,255,.7);
  background: transparent;
  color: #fff;
  font-family: var(--sans); font-size: .8rem; font-weight: 500;
  letter-spacing: .12em; text-transform: uppercase;
  padding: 9px 22px; border-radius: 4px; cursor: pointer;
  text-decoration: none;
  position: relative; overflow: hidden;
  transition: color .35s, border-color .35s;
}
.sp-btn-reservation::before {
  content: ''; position: absolute; inset: 0;
  background: var(--gold);
  transform: translateX(-101%);
  transition: transform .35s cubic-bezier(.4,0,.2,1);
}
.sp-btn-reservation span { position: relative; z-index: 1; }
.sp-btn-reservation:hover { border-color: var(--gold); color: #fff; }
.sp-btn-reservation:hover::before { transform: translateX(0); }

/* Hamburger */
.sp-hamburger {
  background: none; border: none; cursor: pointer;
  display: flex; flex-direction: column; gap: 5px; padding: 4px;
}
.sp-hamburger span {
  display: block; width: 26px; height: 1.5px; background: #fff;
  transition: transform .35s, opacity .35s, width .35s;
  transform-origin: right center;
}
.sp-hamburger:hover span:nth-child(2) { width: 18px; }
.sp-hamburger:hover span:nth-child(3) { width: 14px; }

/* ── MOBILE OVERLAY MENU ─────────────────────────── */
.sp-mobile-menu {
  position: fixed; inset: 0; z-index: 2000;
  background: var(--dark);
  display: flex; flex-direction: column;
  padding: 30px 48px;
  transform: translateX(100%);
  transition: transform .5s cubic-bezier(.77,0,.175,1);
}
.sp-mobile-menu.open { transform: translateX(0); }

.sp-mobile-top {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 60px;
}

.sp-mobile-logo {
  font-family: var(--serif); font-size: 1.6rem;
  color: #fff; text-decoration: none; font-weight: 400;
}

.sp-mobile-close {
  background: none; border: none; color: #fff; cursor: pointer;
  font-size: 1.8rem; line-height: 1;
  transition: color .3s, transform .3s;
}
.sp-mobile-close:hover { color: var(--gold-light); transform: rotate(90deg); }

.sp-mobile-nav { flex: 1; overflow-y: auto; }

.sp-mobile-item {
  border-bottom: 1px solid rgba(255,255,255,.08);
}

.sp-mobile-link {
  display: flex; align-items: center; justify-content: space-between;
  padding: 22px 0;
  font-family: var(--sans); font-size: .85rem; font-weight: 500;
  letter-spacing: .18em; text-transform: uppercase;
  color: #fff; text-decoration: none; cursor: pointer;
  background: none; border: none; width: 100%;
  transition: color .3s;
}
.sp-mobile-link:hover { color: var(--gold-light); }
.sp-mobile-link .sp-plus {
  font-size: 1.2rem; font-weight: 300; color: rgba(255,255,255,.5);
  transition: transform .3s, color .3s;
}
.sp-mobile-link.open .sp-plus { transform: rotate(45deg); color: var(--gold-light); }

.sp-sub-menu {
  display: none;
  padding: 0 0 16px 20px;
}
.sp-sub-menu.open { display: block; }
.sp-sub-link {
  display: block; padding: 10px 0;
  font-family: var(--sans); font-size: .82rem;
  color: rgba(255,255,255,.55); text-decoration: none;
  letter-spacing: .06em;
  transition: color .3s;
}
.sp-sub-link:hover { color: var(--gold-light); }

/* ── HERO SLIDER ─────────────────────────────────── */
.sp-hero {
  position: relative; height: 100vh; min-height: 600px;
  overflow: hidden;
}

.sp-slide {
  position: absolute; inset: 0;
  opacity: 0; transition: opacity 1.2s ease;
}
.sp-slide.active { opacity: 1; }

.sp-slide-bg {
  width: 100%; height: 100%;
  object-fit: cover;
  transform: scale(1.06);
  transition: transform 7s ease;
}
.sp-slide.active .sp-slide-bg { transform: scale(1); }

.sp-slide-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to bottom, rgba(10,10,10,.35) 0%, rgba(10,10,10,.5) 60%, rgba(10,10,10,.7) 100%);
}

.sp-slide-content {
  position: absolute; inset: 0;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  text-align: center; padding: 0 24px;
  padding-bottom: 220px;
}

.sp-slide-eyebrow {
  font-family: var(--sans); font-size: .75rem;
  letter-spacing: .3em; text-transform: uppercase;
  color: rgba(255,255,255,.75);
  margin-bottom: 24px;
  display: flex; align-items: center; gap: 12px;
}
.sp-slide-eyebrow::before,
.sp-slide-eyebrow::after {
  content: '✦'; color: var(--gold-light);
}

.sp-slide-title {
  font-family: var(--serif); font-size: clamp(2.6rem, 6vw, 5rem);
  font-weight: 400; color: #fff; line-height: 1.1;
  max-width: 820px;
  opacity: 0; transform: translateY(30px);
  transition: opacity .9s .3s, transform .9s .3s;
}
.sp-slide.active .sp-slide-title { opacity: 1; transform: translateY(0); }

/* Slider nav arrows */
.sp-slide-arrow {
  position: absolute; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer;
  color: rgba(255,255,255,.7); font-size: 1.4rem;
  display: flex; align-items: center; gap: 8px;
  font-family: var(--sans); font-size: .8rem; letter-spacing: .2em;
  text-transform: uppercase; padding: 16px 28px;
  transition: color .3s;
  z-index: 10;
}
.sp-slide-arrow:hover { color: #fff; }
.sp-slide-arrow.prev { left: 28px; }
.sp-slide-arrow.next { right: 28px; }
.sp-slide-arrow .arr-icon { font-size: 1.3rem; }

/* ── BOOKING FORM ────────────────────────────────── */
.sp-booking-bar {
  position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
  width: min(1100px, 95vw);
  background: rgba(176,141,87,.92);
  backdrop-filter: blur(8px);
  border-radius: 4px 4px 0 0;
  padding: 0;
  z-index: 20;
}

.sp-booking-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  border-bottom: 1px solid rgba(255,255,255,.15);
}

.sp-booking-row {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
}

.sp-booking-field {
  position: relative;
  padding: 18px 24px;
  border-right: 1px solid rgba(255,255,255,.2);
  border-bottom: 1px solid rgba(255,255,255,.15);
  cursor: pointer;
  display: flex; align-items: center; justify-content: space-between;
  transition: background .25s;
}
.sp-booking-field:last-child { border-right: none; }
.sp-booking-field:hover { background: rgba(255,255,255,.1); }

.sp-field-label {
  font-family: var(--sans); font-size: .78rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: rgba(255,255,255,.8);
}

.sp-field-value {
  font-family: var(--sans); font-size: .88rem;
  color: #fff; font-weight: 500;
  display: flex; align-items: center; gap: 6px;
}
.sp-field-value i { font-size: .7rem; opacity: .7; }

.sp-booking-btn {
  grid-column: 1 / -1;
  background: var(--dark);
  color: #fff;
  border: none; cursor: pointer;
  padding: 18px;
  font-family: var(--sans); font-size: .8rem;
  font-weight: 500; letter-spacing: .18em; text-transform: uppercase;
  transition: background .3s, letter-spacing .3s;
  display: flex; align-items: center; justify-content: center; gap: 8px;
}
.sp-booking-btn:hover { background: #111; letter-spacing: .25em; }

/* ── WHY CHOOSE US ───────────────────────────────── */
.sp-why {
  padding: 120px 0;
  background: var(--cream);
  text-align: center;
  position: relative; overflow: hidden;
}

.sp-why::before {
  content: '';
  position: absolute; top: -1px; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold), transparent);
}

.sp-eyebrow {
  font-family: var(--sans); font-size: .72rem;
  letter-spacing: .3em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 28px;
}

.sp-why-text {
  font-family: var(--serif); font-size: clamp(1.6rem, 4vw, 3rem);
  font-weight: 400; line-height: 1.35;
  max-width: 860px; margin: 0 auto;
  color: var(--dark);
}

/* ── ROOMS ───────────────────────────────────────── */
.sp-rooms {
  padding: 100px 0 60px;
  background: #fff;
}

.sp-section-head {
  text-align: center; margin-bottom: 56px;
}

.sp-section-title {
  font-family: var(--serif); font-size: clamp(1.8rem, 3.5vw, 3.2rem);
  font-weight: 400; color: var(--dark); line-height: 1.15;
}

.sp-rooms-slider-wrap {
  position: relative;
  padding: 0 64px;
}

.sp-rooms-slider {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
  overflow: hidden;
}

.sp-room-card {
  cursor: pointer;
  text-decoration: none;
  display: block;
}

.sp-room-img-wrap {
  position: relative; overflow: hidden;
  aspect-ratio: 4/3;
  border-radius: 2px;
}

.sp-room-img-wrap img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .7s cubic-bezier(.4,0,.2,1);
}

.sp-room-card:hover .sp-room-img-wrap img { transform: scale(1.08); }

.sp-room-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,.6) 0%, transparent 50%);
  opacity: 0; transition: opacity .4s;
  display: flex; align-items: flex-end; justify-content: center;
  padding-bottom: 28px;
}
.sp-room-card:hover .sp-room-overlay { opacity: 1; }

.sp-room-cta {
  font-family: var(--sans); font-size: .75rem;
  letter-spacing: .2em; text-transform: uppercase;
  color: #fff; border: 1px solid rgba(255,255,255,.7);
  padding: 10px 24px; border-radius: 2px;
  transform: translateY(12px);
  transition: transform .4s .05s, background .3s, border-color .3s;
}
.sp-room-card:hover .sp-room-cta {
  transform: translateY(0);
  background: var(--gold); border-color: var(--gold);
}

.sp-room-info { padding: 20px 0 0; }
.sp-room-name {
  font-family: var(--serif); font-size: 1.55rem;
  font-weight: 400; color: var(--dark);
  transition: color .3s;
}
.sp-room-card:hover .sp-room-name { color: var(--gold); }

.sp-slider-arrow {
  position: absolute; top: 40%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer;
  color: var(--dark); font-size: 1.5rem;
  padding: 8px; transition: color .3s, transform .3s;
}
.sp-slider-arrow.prev { left: 8px; }
.sp-slider-arrow.next { right: 8px; }
.sp-slider-arrow:hover { color: var(--gold); transform: translateY(-50%) scale(1.15); }

/* ── VIDEO ───────────────────────────────────────── */
.sp-video-section {
  position: relative; height: 520px; overflow: hidden;
}

.sp-video-bg {
  width: 100%; height: 100%;
  object-fit: cover;
  filter: brightness(.55);
}

.sp-video-overlay {
  position: absolute; inset: 0;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  gap: 32px;
}

.sp-video-wordmark {
  font-family: var(--serif); font-size: clamp(3rem, 10vw, 8rem);
  font-weight: 300; color: rgba(255,255,255,.12);
  letter-spacing: .25em; text-transform: uppercase;
  user-select: none; pointer-events: none;
}

.sp-play-btn {
  position: absolute;
  width: 72px; height: 72px; border-radius: 50%;
  background: rgba(255,255,255,.15);
  border: 2px solid rgba(255,255,255,.7);
  color: #fff; font-size: 1.4rem;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; text-decoration: none;
  backdrop-filter: blur(4px);
  transition: background .35s, border-color .35s, transform .35s;
}
.sp-play-btn::before {
  content: '';
  position: absolute; inset: -12px; border-radius: 50%;
  border: 1px solid rgba(255,255,255,.25);
  animation: pulse 2.5s infinite;
}
@keyframes pulse {
  0%   { transform: scale(1); opacity: .7; }
  100% { transform: scale(1.5); opacity: 0; }
}
.sp-play-btn:hover {
  background: var(--gold); border-color: var(--gold);
  transform: scale(1.1);
}

/* ── FACILITIES ──────────────────────────────────── */
.sp-facilities {
  padding: 110px 0;
  background: #fff;
}

.sp-facility-card {
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.sp-facility-img {
  width: 100%; aspect-ratio: 4/3;
  object-fit: cover; display: block;
  transition: transform .7s cubic-bezier(.4,0,.2,1);
  filter: brightness(.95);
}
.sp-facility-card:hover .sp-facility-img {
  transform: scale(1.07);
  filter: brightness(1);
}

.sp-facility-body { padding: 24px 0 12px; }

.sp-facility-name {
  font-family: var(--serif); font-size: 1.55rem;
  font-weight: 400; color: var(--dark); margin-bottom: 12px;
  transition: color .3s;
}
.sp-facility-card:hover .sp-facility-name { color: var(--gold); }

.sp-facility-desc {
  font-family: var(--sans); font-size: .875rem;
  line-height: 1.7; color: var(--mid); margin-bottom: 20px;
}

.sp-learn-more {
  display: inline-flex; align-items: center; gap: 8px;
  font-family: var(--sans); font-size: .75rem;
  letter-spacing: .16em; text-transform: uppercase;
  color: var(--dark); text-decoration: none;
  border-bottom: 1px solid var(--dark);
  padding-bottom: 2px;
  transition: color .3s, border-color .3s, gap .3s;
}
.sp-facility-card:hover .sp-learn-more {
  color: var(--gold); border-color: var(--gold); gap: 14px;
}

/* ── TESTIMONIAL ─────────────────────────────────── */
.sp-testimonial {
  padding: 120px 0;
  background: var(--cream);
  text-align: center;
  position: relative;
}

.sp-testi-deco {
  position: absolute; top: 0; left: 50%; transform: translateX(-50%);
  width: 600px; height: 400px; border-radius: 50%;
  background: radial-gradient(ellipse, rgba(176,141,87,.08) 0%, transparent 70%);
  pointer-events: none;
}

.sp-testi-avatar {
  width: 82px; height: 82px; border-radius: 50%;
  overflow: hidden; margin: 0 auto 18px;
  border: 3px solid var(--gold-light);
  box-shadow: 0 0 0 6px rgba(176,141,87,.1);
}
.sp-testi-avatar img { width: 100%; height: 100%; object-fit: cover; }

.sp-testi-name {
  font-family: var(--serif); font-size: 1.15rem;
  font-weight: 400; color: var(--dark); margin-bottom: 4px;
}
.sp-testi-role {
  font-family: var(--sans); font-size: .78rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: var(--mid); margin-bottom: 48px;
}

.sp-testi-quote {
  font-family: var(--serif); font-size: clamp(1.4rem, 3.5vw, 2.4rem);
  font-weight: 400; line-height: 1.4;
  max-width: 820px; margin: 0 auto;
  color: var(--dark);
}

/* ── PREMIUM SERVICES ────────────────────────────── */
.sp-services {
  padding: 110px 0;
  background: #fff;
}

.sp-services-images {
  position: relative; height: 540px;
}

.sp-img-back {
  position: absolute; top: 0; left: 0;
  width: 80%; height: 85%;
  object-fit: cover; border-radius: 2px;
  box-shadow: 0 24px 80px rgba(0,0,0,.15);
  transition: transform .6s ease;
}
.sp-services:hover .sp-img-back { transform: translate(-4px, -4px); }

.sp-img-front {
  position: absolute; bottom: 0; right: 0;
  width: 64%; height: 65%;
  object-fit: cover; border-radius: 2px;
  box-shadow: 0 24px 80px rgba(0,0,0,.12);
  border: 10px solid #fff;
  transition: transform .6s ease;
}
.sp-services:hover .sp-img-front { transform: translate(4px, 4px); }

.sp-services-content { padding-left: 20px; }

.sp-services-eyebrow {
  font-family: var(--sans); font-size: .72rem;
  letter-spacing: .3em; text-transform: uppercase;
  color: var(--mid); margin-bottom: 20px;
}

.sp-services-title {
  font-family: var(--serif); font-size: clamp(2rem, 4vw, 3.4rem);
  font-weight: 400; line-height: 1.15;
  color: var(--dark); margin-bottom: 36px;
}

.sp-service-item {
  display: flex; align-items: center; gap: 14px;
  margin-bottom: 18px;
  padding: 12px 16px;
  border-radius: 4px;
  transition: background .3s, transform .3s;
  cursor: default;
}
.sp-service-item:hover {
  background: #faf7f2;
  transform: translateX(6px);
}

.sp-service-icon {
  width: 26px; height: 26px; border-radius: 50%;
  background: var(--gold); display: flex; align-items: center;
  justify-content: center; flex-shrink: 0;
  transition: transform .3s;
}
.sp-service-item:hover .sp-service-icon { transform: scale(1.15); }
.sp-service-icon i { color: #fff; font-size: .65rem; }

.sp-service-text {
  font-family: var(--sans); font-size: .9rem; color: var(--dark);
}

/* ── GALLERY ─────────────────────────────────────── */
.sp-gallery {
  padding: 100px 0 0;
  background: #fff;
}

.sp-gallery-grid {
  display: grid;
  grid-template-columns: 1.65fr 1fr 1fr;
  grid-template-rows: 260px 260px;
  gap: 4px;
  margin-top: 56px;
}

.sp-gallery-item {
  position: relative; overflow: hidden; cursor: pointer;
}
.sp-gallery-item:first-child { grid-row: span 2; }

.sp-gallery-item img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .7s cubic-bezier(.4,0,.2,1), filter .5s;
  filter: brightness(.92);
}
.sp-gallery-item:hover img {
  transform: scale(1.08);
  filter: brightness(1.05);
}

.sp-gallery-hover {
  position: absolute; inset: 0;
  background: rgba(176,141,87,.0);
  border: 0px solid rgba(255,255,255,.4);
  transition: background .4s, border-width .4s;
  display: flex; align-items: center; justify-content: center;
}
.sp-gallery-item:hover .sp-gallery-hover {
  background: rgba(176,141,87,.2);
  border-width: 4px;
}
.sp-gallery-zoom {
  color: #fff; font-size: 1.4rem;
  opacity: 0; transform: scale(.5);
  transition: opacity .35s, transform .35s;
}
.sp-gallery-item:hover .sp-gallery-zoom { opacity: 1; transform: scale(1); }

/* ── FOOTER ──────────────────────────────────────── */
.sp-footer {
  background: var(--dark);
  padding: 80px 0 0;
  margin-top: 80px;
}

.sp-footer-logo {
  font-family: var(--serif); font-size: 1.9rem;
  font-weight: 400; color: #fff; margin-bottom: 18px;
  display: block;
}

.sp-footer-desc {
  font-family: var(--sans); font-size: .875rem;
  line-height: 1.8; color: rgba(255,255,255,.5);
  max-width: 240px;
}

.sp-footer-col-title {
  font-family: var(--serif); font-size: 1.35rem;
  font-weight: 400; color: #fff; margin-bottom: 20px;
  display: flex; align-items: center; gap: 14px;
}
.sp-footer-col-title::after {
  content: ''; flex: 1; height: 1px;
  background: rgba(255,255,255,.15);
}

.sp-footer-contact {
  font-family: var(--sans); font-size: .875rem;
  color: rgba(255,255,255,.55); line-height: 2;
}

.sp-footer-link {
  display: block;
  font-family: var(--sans); font-size: .875rem;
  color: rgba(255,255,255,.55); text-decoration: none;
  padding: 5px 0;
  position: relative; padding-left: 0;
  transition: color .3s, padding-left .3s;
}
.sp-footer-link::before {
  content: '';
  position: absolute; left: 0; top: 50%;
  width: 0; height: 1px; background: var(--gold);
  transition: width .3s;
}
.sp-footer-link:hover { color: var(--gold-light); padding-left: 18px; }
.sp-footer-link:hover::before { width: 12px; }

/* Newsletter */
.sp-newsletter-wrap {
  display: flex; border: 1px solid rgba(255,255,255,.2);
  border-radius: 3px; overflow: hidden; margin-bottom: 20px;
}

.sp-newsletter-input {
  flex: 1; background: transparent; border: none;
  padding: 13px 16px; color: #fff; font-family: var(--sans);
  font-size: .82rem; outline: none;
}
.sp-newsletter-input::placeholder { color: rgba(255,255,255,.3); }

.sp-newsletter-btn {
  background: none; border: none; border-left: 1px solid rgba(255,255,255,.2);
  padding: 13px 16px; color: rgba(255,255,255,.6);
  font-family: var(--sans); font-size: .72rem;
  letter-spacing: .1em; cursor: pointer;
  display: flex; align-items: center; gap: 6px;
  white-space: nowrap;
  transition: color .3s, background .3s;
}
.sp-newsletter-btn:hover { color: var(--gold-light); background: rgba(255,255,255,.05); }

.sp-footer-sub-text {
  font-family: var(--sans); font-size: .8rem;
  line-height: 1.7; color: rgba(255,255,255,.35);
  margin-bottom: 28px;
}

/* Social icons */
.sp-socials { display: flex; gap: 10px; }

.sp-social-btn {
  width: 38px; height: 38px; border-radius: 50%;
  border: 1px solid rgba(255,255,255,.2);
  background: transparent;
  display: flex; align-items: center; justify-content: center;
  color: rgba(255,255,255,.55); font-size: .95rem;
  cursor: pointer; text-decoration: none;
  transition: border-color .3s, color .3s, background .3s, transform .3s;
}
.sp-social-btn:hover {
  border-color: var(--gold); color: var(--gold-light);
  background: rgba(176,141,87,.1); transform: translateY(-3px);
}

/* Footer bottom bar */
.sp-footer-bottom {
  margin-top: 60px;
  border-top: 1px solid rgba(255,255,255,.08);
  padding: 24px 0;
  display: flex; align-items: center; justify-content: space-between;
}

.sp-footer-copy, .sp-footer-policy {
  font-family: var(--sans); font-size: .8rem;
  color: rgba(255,255,255,.3);
}

.sp-footer-policy { text-decoration: none; transition: color .3s; }
.sp-footer-policy:hover { color: rgba(255,255,255,.6); }

/* Back to top */
.sp-back-top {
  width: 44px; height: 44px; border-radius: 50%;
  background: rgba(176,141,87,.25);
  border: 1.5px dashed rgba(176,141,87,.6);
  display: flex; align-items: center; justify-content: center;
  color: var(--gold-light); font-size: 1rem; cursor: pointer;
  text-decoration: none;
  transition: background .3s, transform .3s;
}
.sp-back-top:hover {
  background: var(--gold); color: #fff;
  transform: translateY(-4px);
}

/* ── UTILITIES ───────────────────────────────────── */
.container-xl { max-width: 1200px; margin: 0 auto; padding: 0 40px; }

.reveal {
  opacity: 0; transform: translateY(40px);
  transition: opacity .8s ease, transform .8s ease;
}
.reveal.visible { opacity: 1; transform: translateY(0); }
</style>


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- ════════════════════════════════════════════════
     SITE WRAPPER
════════════════════════════════════════════════ -->
<div id="sp-site">

<!-- ── HEADER ──────────────────────────────────────── -->
<header class="sp-header" id="spHeader">
  <a href="/" class="sp-logo">SeaPearl</a>

  <nav class="sp-header-right">

    <!-- Language -->
    <div class="sp-lang-wrap">
      <button class="sp-lang-btn" id="langBtn">
        <i class="bi bi-globe2"></i>
        <span id="currentLang">EN</span>
        <i class="bi bi-chevron-down" style="font-size:.65rem;transition:transform .3s;" id="langChevron"></i>
      </button>
      <div class="sp-lang-dropdown" id="langDropdown">
        <a class="sp-lang-item active" data-lang="en">English</a>
        <a class="sp-lang-item" data-lang="bn">Bangla</a>
        <a class="sp-lang-item" data-lang="ar">Arabic</a>
      </div>
    </div>

    <!-- Avatar -->
    <div class="sp-avatar">
      <img src="https://ui-avatars.com/api/?name=Admin&background=888&color=fff" alt="User">
    </div>

    <!-- Reservation -->
    <a href="#" class="sp-btn-reservation"><span>Reservation</span></a>

    <!-- Hamburger -->
    <button class="sp-hamburger" id="hamburgerBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </nav>
</header>

<!-- ── MOBILE MENU ─────────────────────────────────── -->
<div class="sp-mobile-menu" id="mobileMenu">
  <div class="sp-mobile-top">
    <a href="/" class="sp-mobile-logo">SeaPearl</a>
    <button class="sp-mobile-close" id="menuCloseBtn">&#x2715;</button>
  </div>
  <nav class="sp-mobile-nav">
    <div class="sp-mobile-item">
      <button class="sp-mobile-link" onclick="toggleSub(this)">
        <span>Home</span><span class="sp-plus">+</span>
      </button>
      <div class="sp-sub-menu">
        <a href="#" class="sp-sub-link">Default Hotel &amp; Resort</a>
        <a href="#" class="sp-sub-link">Home V2</a>
        <a href="#" class="sp-sub-link">Home V3</a>
      </div>
    </div>
    <div class="sp-mobile-item">
      <a class="sp-mobile-link" href="#"><span>About Us</span></a>
    </div>
    <div class="sp-mobile-item">
      <button class="sp-mobile-link" onclick="toggleSub(this)">
        <span>Rooms</span><span class="sp-plus">+</span>
      </button>
      <div class="sp-sub-menu">
        <a href="#" class="sp-sub-link">Rooms Grid View</a>
        <a href="#" class="sp-sub-link">Room List View</a>
        <a href="#" class="sp-sub-link">Room Details</a>
      </div>
    </div>
    <div class="sp-mobile-item">
      <button class="sp-mobile-link" onclick="toggleSub(this)">
        <span>Services</span><span class="sp-plus">+</span>
      </button>
      <div class="sp-sub-menu">
        <a href="#" class="sp-sub-link">Spa &amp; Wellness</a>
        <a href="#" class="sp-sub-link">Restaurant &amp; Bar</a>
        <a href="#" class="sp-sub-link">Infinity Pool</a>
      </div>
    </div>
    <div class="sp-mobile-item">
      <button class="sp-mobile-link" onclick="toggleSub(this)">
        <span>Pages</span><span class="sp-plus">+</span>
      </button>
      <div class="sp-sub-menu">
        <a href="#" class="sp-sub-link">FAQ</a>
        <a href="#" class="sp-sub-link">Our Team</a>
        <a href="#" class="sp-sub-link">Gallery</a>
      </div>
    </div>
    <div class="sp-mobile-item">
      <a class="sp-mobile-link" href="#"><span>Blogs</span></a>
    </div>
    <div class="sp-mobile-item">
      <a class="sp-mobile-link" href="#"><span>Contact</span></a>
    </div>
  </nav>
</div>

<!-- ── HERO ────────────────────────────────────────── -->
<section class="sp-hero" id="spHero">

  <!-- Slide 1 -->
  <div class="sp-slide active">
    <img class="sp-slide-bg" src="https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1800&q=80" alt="Resort">
    <div class="sp-slide-overlay"></div>
    <div class="sp-slide-content">
      <div class="sp-slide-eyebrow">A Seaside Oasis for Tranquility and Rejuvenation</div>
      <h1 class="sp-slide-title">Welcome to Our Luxurious Hotel &amp; Resort</h1>
    </div>
  </div>

  <!-- Slide 2 -->
  <div class="sp-slide">
    <img class="sp-slide-bg" src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1800&q=80" alt="Pool">
    <div class="sp-slide-overlay"></div>
    <div class="sp-slide-content">
      <div class="sp-slide-eyebrow">Where Every Detail Speaks Luxury</div>
      <h1 class="sp-slide-title">Experience the Finest in Coastal Hospitality</h1>
    </div>
  </div>

  <!-- Slide 3 -->
  <div class="sp-slide">
    <img class="sp-slide-bg" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1800&q=80" alt="Luxury">
    <div class="sp-slide-overlay"></div>
    <div class="sp-slide-content">
      <div class="sp-slide-eyebrow">Unwind in Pure Luxury</div>
      <h1 class="sp-slide-title">Discover Serenity by the Sea</h1>
    </div>
  </div>

  <!-- Arrows -->
  <button class="sp-slide-arrow prev" id="heroPrev">
    <span class="arr-icon">&#x2190;</span>
  </button>
  <button class="sp-slide-arrow next" id="heroNext">
    <span class="arr-icon">&#x2192;</span>
  </button>

  <!-- Booking Bar -->
  <div class="sp-booking-bar">
    <div class="sp-booking-grid">
      <div class="sp-booking-field">
        <span class="sp-field-label">Check in :</span>
        <span class="sp-field-value">04/03/2026 <i class="bi bi-chevron-down"></i></span>
      </div>
      <div class="sp-booking-field" style="border-right:none;">
        <span class="sp-field-label">Check out :</span>
        <span class="sp-field-value">05/03/2026 <i class="bi bi-chevron-down"></i></span>
      </div>
    </div>
    <div class="sp-booking-row">
      <div class="sp-booking-field">
        <span class="sp-field-label">Rooms :</span>
        <span class="sp-field-value">01 <i class="bi bi-chevron-down"></i></span>
      </div>
      <div class="sp-booking-field">
        <span class="sp-field-label">Adults :</span>
        <span class="sp-field-value">01 <i class="bi bi-chevron-down"></i></span>
      </div>
      <div class="sp-booking-field" style="border-right:none;">
        <span class="sp-field-label">Children :</span>
        <span class="sp-field-value">00 <i class="bi bi-chevron-down"></i></span>
      </div>
    </div>
    <button class="sp-booking-btn">Check Availability &nbsp;&#x2192;</button>
  </div>
</section>

<!-- ── WHY CHOOSE US ──────────────────────────────── -->
<section class="sp-why">
  <div class="container-xl reveal">
    <p class="sp-eyebrow">Why Choose Us</p>
    <p class="sp-why-text">Curated to match your preferences and desires, our selection includes luxury resorts, exclusive tours, and transfers for an unparalleled experience.</p>
  </div>
</section>

<!-- ── ROOMS & SUITES ──────────────────────────────── -->
<section class="sp-rooms">
  <div class="container-xl">
    <div class="sp-section-head reveal">
      <p class="sp-eyebrow">Rooms &amp; Suites</p>
      <h2 class="sp-section-title">Our Exquisite Rooms &amp; Suites Collection</h2>
    </div>

    <div class="sp-rooms-slider-wrap">
      <button class="sp-slider-arrow prev" id="roomPrev"><i class="bi bi-arrow-left"></i></button>
      <div class="sp-rooms-slider reveal" id="roomsSlider">

        <a href="#" class="sp-room-card">
          <div class="sp-room-img-wrap">
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80" alt="Luxury Villa">
            <div class="sp-room-overlay"><div class="sp-room-cta">View Room</div></div>
          </div>
          <div class="sp-room-info"><div class="sp-room-name">Luxury Villa</div></div>
        </a>

        <a href="#" class="sp-room-card">
          <div class="sp-room-img-wrap">
            <img src="https://images.unsplash.com/photo-1544984243-ec57ea16fe25?w=800&q=80" alt="Accessible">
            <div class="sp-room-overlay"><div class="sp-room-cta">View Room</div></div>
          </div>
          <div class="sp-room-info"><div class="sp-room-name">Accessible</div></div>
        </a>

        <a href="#" class="sp-room-card">
          <div class="sp-room-img-wrap">
            <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80" alt="Sunrise Villa">
            <div class="sp-room-overlay"><div class="sp-room-cta">View Room</div></div>
          </div>
          <div class="sp-room-info"><div class="sp-room-name">Sunrise Villa</div></div>
        </a>

      </div>
      <button class="sp-slider-arrow next" id="roomNext"><i class="bi bi-arrow-right"></i></button>
    </div>
  </div>
</section>

<!-- ── VIDEO SECTION ──────────────────────────────── -->
<section class="sp-video-section">
  <img class="sp-video-bg" src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800&q=80" alt="SeaPearl">
  <div class="sp-video-overlay">
    <div class="sp-video-wordmark">SEAPEARL</div>
    <a href="#" class="sp-play-btn"><i class="bi bi-play-fill"></i></a>
  </div>
</section>

<!-- ── FACILITIES ─────────────────────────────────── -->
<section class="sp-facilities">
  <div class="container-xl">
    <div class="sp-section-head reveal">
      <p class="sp-eyebrow">Our Facilities</p>
      <h2 class="sp-section-title">Explore Our Exclusive Resort Facilities</h2>
    </div>

    <div class="row g-4 reveal">

      <div class="col-md-4">
        <div class="sp-facility-card">
          <div style="overflow:hidden;">
            <img class="sp-facility-img" src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=700&q=80" alt="Restaurant">
          </div>
          <div class="sp-facility-body">
            <div class="sp-facility-name">Restaurant &amp; Bar</div>
            <p class="sp-facility-desc">Exceptional dining awaits at our resort. Immerse yourself in exquisite flavors with view to match. Pure indulgence, effortlessly delivered.</p>
            <a href="#" class="sp-learn-more">Learn More <i class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="sp-facility-card">
          <div style="overflow:hidden;">
            <img class="sp-facility-img" src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=700&q=80" alt="Spa">
          </div>
          <div class="sp-facility-body">
            <div class="sp-facility-name">Spa &amp; Wellness</div>
            <p class="sp-facility-desc">Discover serenity at our spa. Indulge in blissful treatments and unwind in a haven of relaxation. Your path to rejuvenation starts here.</p>
            <a href="#" class="sp-learn-more">Learn More <i class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="sp-facility-card">
          <div style="overflow:hidden;">
            <img class="sp-facility-img" src="https://images.unsplash.com/photo-1540202404-d0c7fe46a087?w=700&q=80" alt="Pool">
          </div>
          <div class="sp-facility-body">
            <div class="sp-facility-name">Infinity Pool</div>
            <p class="sp-facility-desc">Our Infinity Pool Escape. Surrender to breathtaking views and pure relaxation as you soak in the serenity of our infinity pool.</p>
            <a href="#" class="sp-learn-more">Learn More <i class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ── TESTIMONIAL ────────────────────────────────── -->
<section class="sp-testimonial">
  <div class="sp-testi-deco"></div>
  <div class="container-xl reveal">
    <div class="sp-testi-avatar">
      <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Andrew Bolar">
    </div>
    <div class="sp-testi-name">Andrew Bolar</div>
    <div class="sp-testi-role">Hotel Guest</div>
    <blockquote class="sp-testi-quote">
      "Exceptional resort! From the exquisite dining to the serene spa and the captivating infinity pool, every moment was pure bliss. Impeccable service and breathtaking views — a perfect escape!"
    </blockquote>
  </div>
</section>

<!-- ── PREMIUM SERVICES ───────────────────────────── -->
<section class="sp-services">
  <div class="container-xl">
    <div class="row align-items-center g-5 reveal">

      <div class="col-lg-6">
        <div class="sp-services-images">
          <img class="sp-img-back" src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=700&q=80" alt="Hotel Interior">
          <img class="sp-img-front" src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80" alt="Palm Trees">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="sp-services-content">
          <p class="sp-services-eyebrow">Premium Services</p>
          <h2 class="sp-services-title">Your Every Hotel Need, Met with Our Diverse Services.</h2>

          <div class="sp-service-item">
            <div class="sp-service-icon"><i class="bi bi-check-lg"></i></div>
            <span class="sp-service-text">Transportation Services</span>
          </div>
          <div class="sp-service-item">
            <div class="sp-service-icon"><i class="bi bi-check-lg"></i></div>
            <span class="sp-service-text">Pet-Friendly Accommodations</span>
          </div>
          <div class="sp-service-item">
            <div class="sp-service-icon"><i class="bi bi-check-lg"></i></div>
            <span class="sp-service-text">Private Beach Access</span>
          </div>
          <div class="sp-service-item">
            <div class="sp-service-icon"><i class="bi bi-check-lg"></i></div>
            <span class="sp-service-text">24/7 Room Service</span>
          </div>
          <div class="sp-service-item">
            <div class="sp-service-icon"><i class="bi bi-check-lg"></i></div>
            <span class="sp-service-text">Concierge &amp; Event Planning</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ── GALLERY ────────────────────────────────────── -->
<section class="sp-gallery">
  <div class="container-xl">
    <div class="sp-section-head reveal">
      <p class="sp-eyebrow">Exciting Gallery</p>
      <h2 class="sp-section-title">Explore Unforgettable Experiences</h2>
    </div>
  </div>

  <div class="sp-gallery-grid reveal">
    <div class="sp-gallery-item">
      <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?w=900&q=80" alt="Gallery 1">
      <div class="sp-gallery-hover"><i class="bi bi-zoom-in sp-gallery-zoom"></i></div>
    </div>
    <div class="sp-gallery-item">
      <img src="https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=600&q=80" alt="Gallery 2">
      <div class="sp-gallery-hover"><i class="bi bi-zoom-in sp-gallery-zoom"></i></div>
    </div>
    <div class="sp-gallery-item">
      <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=600&q=80" alt="Gallery 3">
      <div class="sp-gallery-hover"><i class="bi bi-zoom-in sp-gallery-zoom"></i></div>
    </div>
    <div class="sp-gallery-item">
      <img src="https://images.unsplash.com/photo-1563911302283-d2bc129e7570?w=600&q=80" alt="Gallery 4">
      <div class="sp-gallery-hover"><i class="bi bi-zoom-in sp-gallery-zoom"></i></div>
    </div>
    <div class="sp-gallery-item">
      <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=600&q=80" alt="Gallery 5">
      <div class="sp-gallery-hover"><i class="bi bi-zoom-in sp-gallery-zoom"></i></div>
    </div>
  </div>
</section>

<!-- ── FOOTER ─────────────────────────────────────── -->
<footer class="sp-footer">
  <div class="container-xl">
    <div class="row g-5">

      <div class="col-lg-3 col-md-6">
        <span class="sp-footer-logo">SeaPearl</span>
        <p class="sp-footer-desc">Welcome to SeaPearl, where coastal luxury meets unparalleled hospitality.</p>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="sp-footer-col-title">Contact Us</div>
        <div class="sp-footer-contact">
          452 15h Street, Office 741,<br>
          Ohio, De 47754, USA<br><br>
          Call : +00(244)14-50-774<br>
          Email : info@oceanpearl.com
        </div>
      </div>

      <div class="col-lg-2 col-md-6">
        <div class="sp-footer-col-title">Links</div>
        <a href="#" class="sp-footer-link">Home</a>
        <a href="#" class="sp-footer-link">About Us</a>
        <a href="#" class="sp-footer-link">Booking</a>
        <a href="#" class="sp-footer-link">SPA &amp; Wellness</a>
        <a href="#" class="sp-footer-link">Restaurant</a>
        <a href="#" class="sp-footer-link">News &amp; Media</a>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="sp-footer-col-title">Subscribe</div>
        <div class="sp-newsletter-wrap">
          <input type="email" class="sp-newsletter-input" placeholder="Enter Your Email">
          <button class="sp-newsletter-btn">Subscribe Now &nbsp;&#x2197;</button>
        </div>
        <p class="sp-footer-sub-text">
          Stay In the Loop &amp; unlock exclusive Experiences.<br>
          Subscribe for Exclusive Updates and Offers!
        </p>
        <div class="sp-socials">
          <a href="#" class="sp-social-btn"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="sp-social-btn"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="sp-social-btn"><i class="bi bi-youtube"></i></a>
          <a href="#" class="sp-social-btn"><i class="bi bi-facebook"></i></a>
        </div>
      </div>

    </div>

    <div class="sp-footer-bottom">
      <span class="sp-footer-copy">OceanPearl Copyright &copy; 2024 Laralink</span>
      <a href="#spHero" class="sp-back-top"><i class="bi bi-chevron-up"></i></a>
      <a href="#" class="sp-footer-policy">Privacy &amp; Cookie Policy</a>
    </div>
  </div>
</footer>

</div><!-- end #sp-site -->

<script>
(function () {
  'use strict';

  /* ── Header scroll ───── */
  const header = document.getElementById('spHeader');
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  /* ── Language dropdown ── */
  const langBtn      = document.getElementById('langBtn');
  const langDropdown = document.getElementById('langDropdown');
  const langChevron  = document.getElementById('langChevron');
  const currentLang  = document.getElementById('currentLang');

  langBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    const open = langDropdown.classList.toggle('open');
    langChevron.style.transform = open ? 'rotate(180deg)' : '';
  });

  document.querySelectorAll('.sp-lang-item').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.sp-lang-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      currentLang.textContent = item.getAttribute('data-lang').toUpperCase();
      langDropdown.classList.remove('open');
      langChevron.style.transform = '';
    });
  });

  document.addEventListener('click', () => {
    langDropdown.classList.remove('open');
    langChevron.style.transform = '';
  });

  /* ── Mobile menu ────── */
  const mobileMenu  = document.getElementById('mobileMenu');
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const menuCloseBtn = document.getElementById('menuCloseBtn');

  hamburgerBtn.addEventListener('click', () => {
    mobileMenu.classList.add('open');
    document.body.style.overflow = 'hidden';
  });

  menuCloseBtn.addEventListener('click', () => {
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
  });

  window.toggleSub = function (btn) {
    const sub  = btn.nextElementSibling;
    const open = sub.classList.toggle('open');
    btn.classList.toggle('open', open);
  };

  /* ── Hero slider ────── */
  const slides = document.querySelectorAll('.sp-slide');
  let current = 0, timer;

  function showSlide(idx) {
    slides[current].classList.remove('active');
    current = (idx + slides.length) % slides.length;
    slides[current].classList.add('active');
  }

  function autoPlay() {
    clearInterval(timer);
    timer = setInterval(() => showSlide(current + 1), 6000);
  }

  document.getElementById('heroPrev').addEventListener('click', () => { showSlide(current - 1); autoPlay(); });
  document.getElementById('heroNext').addEventListener('click', () => { showSlide(current + 1); autoPlay(); });
  autoPlay();

  /* ── Scroll reveal ───── */
  const revealEls = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  revealEls.forEach(el => observer.observe(el));

})();
</script>

@endsection


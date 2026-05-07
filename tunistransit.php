<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TunisTransit — Voyagez Connecté</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styletunistransit.css">
</head>
<body>



<!-- NAVIGATION -->
<nav>
  <div class="nav-logo" onclick="showPage('home')">TUNIS<span>TRANSIT</span></div>
  <ul class="nav-links">
    <li><button class="active" onclick="showPage('home')">Accueil</button></li>
    <li><button onclick="showPage('tickets')">🎫 Billets</button></li>
    <li><button onclick="showPage('tracking')">📍 Suivi</button></li>
    <li><button onclick="showPage('subs')">⭐ Abonnements</button></li>
    <li><button onclick="showPage('account')">👤 Mon Compte </button></li>
    <li><button class="nav-cta" onclick="showPage('login')">Connexion</button></li>
  </ul>
</nav>

<!-- ============================================
     PAGE: ACCUEIL
============================================ -->
<div id="page-home" class="page active">
  <!-- Hero -->
  <section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid">
      <div class="hero-content">
        
        <div class="hero-tag">🟢 Service disponible 24/7</div>
        <h1>
          <span>Voyagez</span>
          <span class="line-red">Intelligent</span>
          <span class="line-teal">en Tunisie</span>
        </h1>
        <p class="hero-desc">
          Achetez vos tickets de métro et de bus, suivez les trains en temps réel et gérez vos abonnements — tout en un seul endroit.
        </p>
        <div class="hero-actions">
          <button class="btn-primary" onclick="showPage('tickets')">Acheter un ticket</button>
          <button class="btn-secondary" onclick="showPage('tracking')">Voir le suivi en direct</button>
        </div>
      </div>

      <!-- Metro Map SVG Illustration -->
      <div class="hero-map">
        <img src="map.png" width="100%" height="100%" opacity="50%">
      </div>
    </div>
  </section>

  <!-- Stats Strip -->
  <div class="stats-strip">
    <div class="stats-inner">
      <div class="stat-item">
        <div class="stat-num">6</div>
        <div class="stat-label">Lignes de métro</div>
      </div>
      <div class="stat-item">
        <div class="stat-num teal">120+</div>
        <div class="stat-label">Stations connectées</div>
      </div>
      <div class="stat-item">
        <div class="stat-num orange">850k</div>
        <div class="stat-label">Voyageurs / jour</div>
      </div>
      <div class="stat-item">
        <div class="stat-num blue">98%</div>
        <div class="stat-label">Disponibilité du service</div>
      </div>
    </div>
  </div>

  <!-- Services Section -->
  <section class="services-section">
    
    <h2 class="section-title">Tous vos services<br>de transport</h2>

    <div class="services-grid">
      <div class="service-card" style="--card-accent:#E63946; --card-accent-bg:rgba(230,57,70,0.1)" onclick="showPage('tickets')">
        <div class="service-icon">🎫</div>
        <h3>Achat de Tickets</h3>
        <p>Achetez vos billets de métro et de bus en quelques secondes. Paiement sécurisé par carte bancaire, virement ou paiement mobile.</p>
        <div class="service-card-badge">Disponible maintenant</div>
      </div>

      <div class="service-card" style="--card-accent:#2EC4B6; --card-accent-bg:rgba(46,196,182,0.1)" onclick="showPage('tracking')">
        <div class="service-icon">📍</div>
        <h3>Suivi en Temps Réel</h3>
        <p>Suivez la position exacte de votre métro sur la carte. Recevez des alertes de retard et estimez votre temps d'attente à la seconde.</p>
        <div class="service-card-badge">Abonnement requis</div>
      </div>

      <div class="service-card" style="--card-accent:#F4A261; --card-accent-bg:rgba(244,162,97,0.1)" onclick="showPage('subs')">
        <div class="service-icon">⭐</div>
        <h3>Abonnements Mensuels</h3>
        <p>Voyagez illimité avec nos forfaits mensuel, trimestriel et annuel. Économisez jusqu'à 40% par rapport aux tickets à l'unité.</p>
        <div class="service-card-badge">À partir de 45 DT/mois</div>
      </div>

      <div class="service-card" style="--card-accent:#457B9D; --card-accent-bg:rgba(69,123,157,0.1)">
        <div class="service-icon">📱</div>
        <h3>Ticket Numérique</h3>
        <p>Vos billets toujours dans votre poche. Scannez votre QR code à l'entrée du métro. Aucune file d'attente, aucun papier.</p>
        <div class="service-card-badge">Sans contact</div>
      </div>

      <div class="service-card" style="--card-accent:#9B5DE5; --card-accent-bg:rgba(155,93,229,0.1)">
        <div class="service-icon">🔔</div>
        <h3>Alertes & Notifications</h3>
        <p>Soyez informé en premier des perturbations, grèves et travaux sur votre ligne. Personnalisez vos alertes par ligne et horaire.</p>
        <div class="service-card-badge">Gratuit</div>
      </div>

      <div class="service-card" style="--card-accent:#06D6A0; --card-accent-bg:rgba(6,214,160,0.1)">
        <div class="service-icon">🗺️</div>
        <h3>Planificateur de Trajet</h3>
        <p>Trouvez le meilleur itinéraire entre deux points à Tunis. Combinaisons métro + bus optimisées, calcul du coût en direct.</p>
        <div class="service-card-badge">Bêta</div>
      </div>
    </div>
  </section>

  <!-- Lines Section -->
  <div class="lines-section">
    <div class="lines-inner">
      
      <h2 class="section-title">Les Lignes de Tunis</h2>

      <div class="lines-grid">
        <div class="line-row" style="--line-color:#E63946">
          <div class="line-badge" style="background:#E63946">L1</div>
          <div>
            <div class="line-name">Tunis Ville → Bardo</div>
            <div class="line-stops">18 stations · 12.4 km</div>
          </div>
          <div class="line-bar"><div class="line-bar-fill" style="background:#E63946" data-width="85%"></div></div>
          <div class="line-freq">Toutes les <strong>7 min</strong></div>
        </div>
        <div class="line-row" style="--line-color:#2EC4B6">
          <div class="line-badge" style="background:#2EC4B6">L2</div>
          <div>
            <div class="line-name">Ben Arous → Ariana</div>
            <div class="line-stops">22 stations · 15.8 km</div>
          </div>
          <div class="line-bar"><div class="line-bar-fill" style="background:#2EC4B6" data-width="72%"></div></div>
          <div class="line-freq">Toutes les <strong>9 min</strong></div>
        </div>
        <div class="line-row" style="--line-color:#F4A261">
          <div class="line-badge" style="background:#F4A261; color:#0A0E1A">L3</div>
          <div>
            <div class="line-name">Ibn Khaldoun → Ettadhamen</div>
            <div class="line-stops">16 stations · 11.2 km</div>
          </div>
          <div class="line-bar"><div class="line-bar-fill" style="background:#F4A261" data-width="60%"></div></div>
          <div class="line-freq">Toutes les <strong>12 min</strong></div>
        </div>
        <div class="line-row" style="--line-color:#457B9D">
          <div class="line-badge" style="background:#457B9D">L4</div>
          <div>
            <div class="line-name">La Marsa → Tunis Marine</div>
            <div class="line-stops">24 stations · 18.6 km</div>
          </div>
          <div class="line-bar"><div class="line-bar-fill" style="background:#457B9D" data-width="90%"></div></div>
          <div class="line-freq">Toutes les <strong>6 min</strong></div>
        </div>
        <div class="line-row" style="--line-color:#9B5DE5">
          <div class="line-badge" style="background:#9B5DE5">L5</div>
          <div>
            <div class="line-name">Fouchana → Centre Ville</div>
            <div class="line-stops">19 stations · 13.7 km</div>
          </div>
          <div class="line-bar"><div class="line-bar-fill" style="background:#9B5DE5" data-width="55%"></div></div>
          <div class="line-freq">Toutes les <strong>15 min</strong></div>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="footer-inner">
      <div class="footer-grid">
        <div>
          <div class="footer-logo">TUNIS<span>TRANSIT</span></div>
          <p class="footer-desc">La plateforme officielle de transport en commun de Tunis. Simplifier vos déplacements quotidiens depuis 2024.</p>
          <div class="line-dots" style="margin-top:1.2rem">
            <div class="line-dot" style="background:#E63946"></div>
            <div class="line-dot" style="background:#2EC4B6"></div>
            <div class="line-dot" style="background:#F4A261"></div>
            <div class="line-dot" style="background:#457B9D"></div>
            <div class="line-dot" style="background:#9B5DE5"></div>
          </div>
        </div>
        <div class="footer-col">
          <h4>Services</h4>
          <ul>
            <li><a onclick="showPage('tickets')">Acheter un ticket</a></li>
            <li><a onclick="showPage('tracking')">Suivi en direct</a></li>
            <li><a onclick="showPage('subs')">Abonnements</a></li>
            <li><a>Planifier un trajet</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Réseau</h4>
          <ul>
            <li><a>Lignes de métro</a></li>
            <li><a>Lignes de bus</a></li>
            <li><a>Horaires</a></li>
            <li><a>Perturbations</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Aide</h4>
          <ul>
            <li><a>FAQ</a></li>
            <li><a>Contact</a></li>
            <li><a>Accessibilité</a></li>
            <li><a>À propos</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2025 TunisTransit. Tous droits réservés.</span>
        <span>Made with ❤️ pour Tunis</span>
      </div>
    </div>
  </footer>
</div>

<!-- ============================================
     PAGE: BILLETS
============================================ -->
<form action="tickets.php" method="post">
  <div id="page-tickets" class="page">
    <div class="tickets-hero">
      <div class="tickets-hero-inner">
        <div class="page-eyebrow">Billetterie</div>
        <h1 class="page-title">Achetez votre<br><span style="color:var(--metro3)">ticket</span></h1>
      </div>
    </div>

    <div class="tickets-grid">
      <div>
        <!-- Transport Type -->
        <div>
          <h3 style="font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:1.5px;margin-bottom:1rem;color:var(--text-dim);text-transform:uppercase">01 — Type de transport</h3>
          <div class="ticket-type-tabs">
            <button class="tab-btn active" onclick="setTab(this)">🚇 Métro</button>
            <button class="tab-btn" onclick="setTab(this)">🚌 Bus</button>
            <button class="tab-btn" onclick="setTab(this)">🚋 TGM (La Marsa)</button>
            <button class="tab-btn" onclick="setTab(this)">🚆 SNCFT</button>
          </div>
        </div>

        <!-- Ticket Cards -->
        <div style="margin-top:2rem">
          <h3 style="font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:1.5px;margin-bottom:1rem;color:var(--text-dim);text-transform:uppercase">02 — Tarif</h3>
          <div class="ticket-options">
            <div class="ticket-card selected" onclick="selectTicket(this)">
              <div class="ticket-price">
                <div class="dt">DT </div>
                <div class="price-unitaire">0.650</div>
              </div>
              <div class="ticket-name" id="ticket-name">Ticket Simple</div>
              <div class="ticket-desc">Trajet direct, une seule zone</div>
              <span class="ticket-validity">Valable 1h</span>
            </div>
            <div class="ticket-card" onclick="selectTicket(this)">
              <div class="ticket-price">
                <div class="dt">DT </div>
                <div class="price-unitaire">1.250</div>
              </div>
              <div class="ticket-name" id="ticket-name">Ticket 2 Zones</div>
              <div class="ticket-desc">Traversée de deux zones tarifaires</div>
              <span class="ticket-validity">Valable 2h</span>
            </div>
            <div class="ticket-card" onclick="selectTicket(this)">
              <div class="ticket-price">
                <div class="dt">DT </div>
                <div class="price-unitaire">5.000</div>
              </div>
              <div class="ticket-name" id="ticket-name">Carnet 10 tickets</div>
              <div class="ticket-desc">10 voyages à tarif réduit</div>
              <span class="ticket-validity">30 jours</span>
            </div>
            <div class="ticket-card" onclick="selectTicket(this)">
              <div class="ticket-price">
                <div class="dt">DT </div>
                <div class="price-unitaire">0.350</div>
              </div>
              <div class="ticket-name" id="ticket-name">Tarif Réduit</div>
              <div class="ticket-desc">Étudiant, retraité, handicapé</div>
              <span class="ticket-validity">Justificatif requis</span>
            </div>
          </div>
        </div>

        <!-- Trip Form -->
        <div class="trip-form">
          <h3 style="font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:1.5px;margin-bottom:1rem;color:var(--text-dim);text-transform:uppercase">03 — Trajet</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Station de départ</label>
              <select name="depart">
                <option>Tunis Ville</option>
                <option>Manouba</option>
                <option>Barcelone</option>
                <option>Monplaisir</option>
                <option>Bardo</option>
                <option>Ibn Khaldoun</option>
                <option>Ariana</option>
                <option>La Marsa</option>
              </select>
            </div>
            <div class="form-group">
              <label>Station d'arrivée</label>
              <select name="arrive">
                <option>Bardo</option>
                <option>Tunis Ville</option>
                <option>Manouba</option>
                <option>Barcelone</option>
                <option>Monplaisir</option>
                <option>Ariana</option>
                <option>La Marsa</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Date</label>
              <input type="date" value="2025-01-15" name="date_voyage">
            </div>
            <div class="form-group">
              <label>Heure de départ</label>
              <input type="time" value="08:30" name="heure_depart">
            </div>
          </div>
          <div class="form-group" style="margin-top:0.5rem">
            <label>Nombre de voyageurs</label>
            <div class="qty-control">
              <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
              <div class="qty-num" id="qty-display">1</div>
              <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Summary -->
      
    <div>
      <div class="order-summary">
        <div class="summary-title">Récapitulatif</div>

        <!-- Ticket Visual -->
        <div class="ticket-visual">
          <div class="ticket-holes">
            <div class="ticket-hole"></div>
            <div class="ticket-hole"></div>
          </div>
          <div class="ticket-v-name">TUNISTRANSIT</div>
          <div class="ticket-v-route"> Tunis Ville → Bardo · Métro Ligne 1</div>
          <div class="ticket-v-barcode" id="barcode-container"></div>
        </div>

        <div class="summary-row">
          <span class="summary-label">Type</span>
          <span class="summary-val" id="ticket">Ticket Simple</span>
           <input type="hidden" name="tickettype">
        </div>
        <div class="summary-row">
          <span class="summary-label">Trajet</span>
          <span class="summary-val">Zone 1</span>
        </div>
        <div class="summary-row">
          <span class="summary-label">Voyageurs</span>
          <span class="summary-val" id="summary-qty">1</span>
          <input type="hidden" name="quantite" id="">
        </div>
        <div class="summary-row">
          <span class="summary-label">Prix unitaire</span>
          <span class="summary-val" id="prix-unitaire">0.690 DT</span>
          <input type="hidden" name="prixunitaire">
        </div>
        <div class="summary-row total">
          <span>Total</span>
          <span id="total-price" > 0.690 DT</span>
          <input type="hidden" name="prixtotal">
        </div>

        <button type="submit" class="btn-primary" style="width:100%;margin-top:1.5rem;font-size:1rem" onclick="showToast('✅', 'Paiement réussi!', 'Votre ticket a été envoyé par email.');remplieform() ">
          Payer maintenant →
        </button>

        <div style="margin-top:1rem;text-align:center">
          <div style="display:flex;gap:0.75rem;justify-content:center;opacity:0.5;font-size:1.3rem">
            💳 📱 🏦
          </div>
          <p style="color:var(--text-dim);font-size:0.75rem;margin-top:0.5rem">Paiement sécurisé 256-bit SSL</p>
        </div>
      </div>
    </div>
      
    </div>
  </div>
</form>

<!-- ============================================
     PAGE: SUIVI
============================================ -->
<div id="page-tracking" class="page">
  <div class="tracking-layout">
    <!-- Sidebar -->
    <div class="tracking-sidebar">
      <div class="sub-lock-banner">
        <div class="lock-icon">🔒</div>
        <strong style="font-size:0.9rem">Fonctionnalité Premium</strong>
        <p>Abonnez-vous pour accéder au suivi en temps réel de tous les trains.</p>
        <button class="btn-primary" style="margin-top:0.75rem;padding:0.6rem 1.2rem;font-size:0.8rem" onclick="showPage('subs')">
          Voir les abonnements
        </button>
      </div>

      <div style="font-family:'JetBrains Mono',monospace;font-size:0.7rem;color:var(--text-dim);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:1rem">
        Trains en service · <span style="color:var(--metro2)">●</span> En direct
      </div>

      <div class="train-list">
        <div class="train-item active">
          <div class="train-item-header">
            <span class="train-id" style="color:#E63946">L1-042</span>
            <div class="train-status-dot"></div>
          </div>
          <div class="train-route">Tunis Ville → Bardo</div>
          <div class="train-next">Prochaine station: <strong>Barcelone</strong></div>
          <div class="train-eta">
            <span>Arrivée dans</span>
            <span class="eta-val">3 min</span>
          </div>
        </div>

        <div class="train-item">
          <div class="train-item-header">
            <span class="train-id" style="color:#2EC4B6">L2-017</span>
            <div class="train-status-dot"></div>
          </div>
          <div class="train-route">Ben Arous → Ariana</div>
          <div class="train-next">Prochaine station: <strong>Monplaisir</strong></div>
          <div class="train-eta">
            <span>Arrivée dans</span>
            <span class="eta-val">7 min</span>
          </div>
        </div>

        <div class="train-item">
          <div class="train-item-header">
            <span class="train-id" style="color:#F4A261">L3-008</span>
            <div class="train-status-dot delayed"></div>
          </div>
          <div class="train-route">Ibn Khaldoun → Ettadhamen</div>
          <div class="train-next">Prochaine station: <strong>Cité Ezzouhour</strong></div>
          <div class="train-eta">
            <span>Retard</span>
            <span class="eta-delayed">+12 min ⚠️</span>
          </div>
        </div>

        <div class="train-item">
          <div class="train-item-header">
            <span class="train-id" style="color:#457B9D">L4-031</span>
            <div class="train-status-dot"></div>
          </div>
          <div class="train-route">La Marsa → Tunis Marine</div>
          <div class="train-next">Prochaine station: <strong>Salammbô</strong></div>
          <div class="train-eta">
            <span>Arrivée dans</span>
            <span class="eta-val">2 min</span>
          </div>
        </div>

        <div class="train-item">
          <div class="train-item-header">
            <span class="train-id" style="color:#9B5DE5">L5-022</span>
            <div class="train-status-dot"></div>
          </div>
          <div class="train-route">Fouchana → Centre Ville</div>
          <div class="train-next">Prochaine station: <strong>Nouvelle Médina</strong></div>
          <div class="train-eta">
            <span>Arrivée dans</span>
            <span class="eta-val">5 min</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Map Area -->
    <div class="tracking-map-area">
      <div class="map-container">
        <img src="map2.png" alt="" height="650px" width="1000px">

        
        
      </div>
    </div>
  </div>
</div>

<!-- ============================================
     PAGE: ABONNEMENTS
============================================ -->
<div id="page-subs" class="page">
  <div class="subs-hero">
    <div class="subs-inner">
      <div class="page-eyebrow">Abonnements</div>
      <h1 class="page-title">Choisissez votre<br><span style="color:var(--metro2)">forfait</span></h1>
      <p style="color:var(--text-dim);margin-top:1rem;max-width:500px">Voyagez illimité et économisez. Nos abonnements incluent l'accès à toutes les lignes de métro et les fonctionnalités premium de l'application.</p>
    </div>
  </div>

  <div class="plans-grid">
    <div class="plan-card">
      <div class="plan-name">Découverte</div>
      <div class="plan-desc">Idéal pour les voyageurs occasionnels</div>
      <div class="plan-price-wrap">
        <div class="plan-price">45 <small style="font-size:1.5rem">DT</small></div>
        <div class="plan-period">par mois</div>
      </div>
      <ul class="plan-features">
        <li><span class="feat-icon">✓</span> 50 trajets/mois inclus</li>
        <li><span class="feat-icon">✓</span> Ticket numérique QR</li>
        <li><span class="feat-icon">✓</span> Historique des trajets</li>
        <li class="off"><span class="feat-icon">✗</span> Suivi en temps réel</li>
        <li class="off"><span class="feat-icon">✗</span> Alertes perturbations</li>
        <li class="off"><span class="feat-icon">✗</span> Multi-réseau (bus + métro)</li>
      </ul>
      <button class="btn-plan outline" onclick="showToast('📦', 'Forfait Découverte', 'Redirection vers le paiement...')">Choisir Découverte</button>
    </div>

    <div class="plan-card popular">
      <div class="popular-badge">★ Populaire</div>
      <div class="plan-name">Voyageur Pro</div>
      <div class="plan-desc">Pour les trajets quotidiens domicile-travail</div>
      <div class="plan-price-wrap">
        <div class="plan-price" style="color:var(--metro2)">75 <small style="font-size:1.5rem">DT</small></div>
        <div class="plan-period">par mois</div>
      </div>
      <ul class="plan-features">
        <li><span class="feat-icon">✓</span> Trajets <strong>illimités</strong></li>
        <li><span class="feat-icon">✓</span> Ticket numérique QR</li>
        <li><span class="feat-icon">✓</span> Historique complet</li>
        <li><span class="feat-icon">✓</span> Suivi en temps réel</li>
        <li><span class="feat-icon">✓</span> Alertes perturbations</li>
        <li class="off"><span class="feat-icon">✗</span> Multi-réseau (bus + métro)</li>
      </ul>
      <button class="btn-plan teal" onclick="showToast('⭐', 'Forfait Voyageur Pro', 'Redirection vers le paiement...')">Choisir Pro</button>
    </div>

    <div class="plan-card">
      <div class="plan-name">Réseau Total</div>
      <div class="plan-desc">Accès complet à tous les transports de Tunis</div>
      <div class="plan-price-wrap">
        <div class="plan-price" style="color:var(--metro3)">110 <small style="font-size:1.5rem">DT</small></div>
        <div class="plan-period">par mois</div>
      </div>
      <ul class="plan-features">
        <li><span class="feat-icon">✓</span> Trajets <strong>illimités</strong></li>
        <li><span class="feat-icon">✓</span> Ticket numérique QR</li>
        <li><span class="feat-icon">✓</span> Historique complet</li>
        <li><span class="feat-icon">✓</span> Suivi en temps réel</li>
        <li><span class="feat-icon">✓</span> Alertes perturbations</li>
        <li><span class="feat-icon">✓</span> Multi-réseau (bus + métro)</li>
      </ul>
      <button class="btn-plan" onclick="showToast('🌐', 'Forfait Réseau Total', 'Redirection vers le paiement...')">Choisir Total</button>
    </div>
  </div>

  <!-- Comparison Table -->
  <div class="compare-section">
    <div class="section-label">// COMPARAISON DÉTAILLÉE</div>
    <h2 class="section-title" style="margin-bottom:2rem">Toutes les fonctionnalités</h2>
    <table class="compare-table">
      <thead>
        <tr>
          <th>Fonctionnalité</th>
          <th>Découverte</th>
          <th>Voyageur Pro</th>
          <th>Réseau Total</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Métro (toutes lignes)</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Bus urbain</td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>TGM La Marsa</td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Trajets mensuels</td><td>50</td><td>Illimité</td><td>Illimité</td></tr>
        <tr><td>Suivi GPS en direct</td><td><span class="cross">—</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Alertes perturbations</td><td><span class="cross">—</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Ticket QR numérique</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Historique 12 mois</td><td><span class="cross">—</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
        <tr><td>Planificateur de trajet</td><td>Basique</td><td>Avancé</td><td>Avancé + IA</td></tr>
        <tr><td>Support prioritaire</td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="check">✓</span></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ============================================
     PAGE: MON COMPTE
============================================ -->
<div id="page-account" class="page">
  <div class="account-layout">
    <!-- Sidebar Nav -->
    <div class="account-nav">
      <div class="account-nav-user">
        <div class="avatar">
          <?php
          
          $premierlettreP = substr($_SESSION['prenom'], 0, 1);
          $premierlettreN = substr($_SESSION['nom'], 0, 1);

          
          echo strtoupper($premierlettreP . $premierlettreN);
          ?>
        </div>
        <div>
          
          <div class="user-name">
            <?php 
            
            if (isset($_SESSION['nom'])) {
                if ($_SESSION['genre']=="femme") {
                  echo "Mme " . $_SESSION['prenom'] . ' ' . $_SESSION['nom'];
                }
                else {
                  if ($_SESSION['genre']=="homme"){echo "Mr " . $_SESSION['prenom'] . ' ' . $_SESSION['nom'];}
                  else{echo  $_SESSION['prenom'] . ' ' . $_SESSION['nom'];}
                }

                
            } else {

                echo 'Veuillez vous connecter';
            }
            ?>
          </div>
          <div class="user-plan">Voyageur Pro</div>
        </div>
      </div>
      <div class="account-nav-links">
        <button class="acc-nav-btn active" onclick="setAccNav(this,'dash')"><span class="acc-nav-icon">📊</span> Tableau de bord</button>
        <button class="acc-nav-btn" onclick="setAccNav(this,'tickets')"><span class="acc-nav-icon">🎫</span> Mes Tickets</button>
        <button class="acc-nav-btn" onclick="setAccNav(this,'sub')"><span class="acc-nav-icon">⭐</span> Mon Abonnement</button>
        <button class="acc-nav-btn" onclick="setAccNav(this,'profile')"><span class="acc-nav-icon">👤</span> Profil</button>
        <button class="acc-nav-btn" onclick="setAccNav(this,'notifs')"><span class="acc-nav-icon">🔔</span> Notifications</button>
        <button class="acc-nav-btn" onclick="setAccNav(this,'payment')"><span class="acc-nav-icon">💳</span> Paiement</button>
        <div style="height:1px;background:var(--border);margin:0.75rem 0"></div>
        <button class="acc-nav-btn" style="color:var(--metro1)" onclick="showPage('login')"><span class="acc-nav-icon">🚪</span> Déconnexion</button>
      </div>
    </div>

    <!-- Main Content -->
    <div class="account-main">
      <!-- Dashboard Stats -->
      <div class="section-header" style="margin-bottom:1.5rem">
        <h2>Tableau de bord</h2>
        <span style="color:var(--text-dim);font-size:0.85rem">Janvier 2025</span>
      </div>

      <div class="dashboard-grid">
        <div class="dash-stat-card">
          <div class="dash-stat-label">Trajets ce mois</div>
          <div class="dash-stat-val" style="color:var(--metro2)">47</div>
          <div class="dash-stat-sub">+12% vs. mois dernier</div>
        </div>
        <div class="dash-stat-card">
          <div class="dash-stat-label">Économisé</div>
          <div class="dash-stat-val" style="color:var(--metro3)">18.4 DT</div>
          <div class="dash-stat-sub">vs. tickets unitaires</div>
        </div>
        <div class="dash-stat-card">
          <div class="dash-stat-label">Distance parcourue</div>
          <div class="dash-stat-val" style="color:var(--metro1)">312 km</div>
          <div class="dash-stat-sub">ce mois</div>
        </div>
      </div>

      <!-- Active Subscription -->
      <div class="sub-active-card">
        <div>
          <div style="font-family:'JetBrains Mono',monospace;font-size:0.7rem;color:var(--metro2);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:0.5rem">Abonnement actif</div>
          <div class="sub-active-name">Voyageur Pro</div>
          <div class="sub-active-expires">Expire le 31 janvier 2025</div>
          <div class="sub-progress-wrap">
            <div class="sub-progress-label">
              <span>Début: 1 Jan</span>
              <span>Fin: 31 Jan</span>
            </div>
            <div class="sub-progress"><div class="sub-progress-bar"></div></div>
          </div>
        </div>
        
      </div>

      <!-- Recent Tickets -->
      <div class="recent-tickets">
        <div class="section-header">
          <h2>Derniers trajets</h2>
          <a class="link-sm">Voir tout →</a>
        </div>

        <div class="ticket-row-item">
          <div class="ticket-row-line" style="background:rgba(230,57,70,0.15);color:#E63946">L1</div>
          <div class="ticket-row-info">
            <div class="ticket-row-route">Tunis Ville → Bardo</div>
            <div class="ticket-row-date">Aujourd'hui, 08:32 · 22 min</div>
          </div>
          <span class="ticket-row-status status-used">Utilisé</span>
          <div class="ticket-row-price">0.690 DT</div>
        </div>

        <div class="ticket-row-item">
          <div class="ticket-row-line" style="background:rgba(46,196,182,0.15);color:#2EC4B6">L2</div>
          <div class="ticket-row-info">
            <div class="ticket-row-route">Ariana → Ben Arous</div>
            <div class="ticket-row-date">Hier, 18:15 · 38 min</div>
          </div>
          <span class="ticket-row-status status-used">Utilisé</span>
          <div class="ticket-row-price">1.200 DT</div>
        </div>

        <div class="ticket-row-item">
          <div class="ticket-row-line" style="background:rgba(244,162,97,0.15);color:#F4A261">L3</div>
          <div class="ticket-row-info">
            <div class="ticket-row-route">Ibn Khaldoun → Ettadhamen</div>
            <div class="ticket-row-date">14 Jan, 09:05 · 28 min</div>
          </div>
          <span class="ticket-row-status status-valid">Valide</span>
          <div class="ticket-row-price">0.690 DT</div>
        </div>

        <div class="ticket-row-item">
          <div class="ticket-row-line" style="background:rgba(69,123,157,0.15);color:#457B9D">L4</div>
          <div class="ticket-row-info">
            <div class="ticket-row-route">La Marsa → Tunis Marine</div>
            <div class="ticket-row-date">12 Jan, 07:48 · 45 min</div>
          </div>
          <span class="ticket-row-status status-used">Utilisé</span>
          <div class="ticket-row-price">1.200 DT</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================
     PAGE: CONNEXION
============================================ -->
<div id="page-login" class="page">
  <form action="login.php" method="post">
    <div class="login-card">
      <div class="login-logo">TUNIS<span>TRANSIT</span></div>
      <div class="login-sub">Votre mobilité tunisienne, connectée</div>

      <div class="auth-tabs">
        <button class="auth-tab active" onclick="showPage('login')">Connexion</button>
        <button class="auth-tab"    onclick="showPage('inscription')">Inscription</button>
      </div>

      <div class="login-form" id="login-form">
        
        <div class="form-group">
          <label>Adresse e-mail</label>
          <input name="mail" type="email" placeholder="votre@email.com" required>
        </div>
        <div class="form-group">
          <label>Mot de passe</label>
          <input name="password" type="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;padding:1rem;font-size:0.95rem" ">
          Se connecter →
        </button>
        <p style="text-align:center;color:var(--text-dim);font-size:0.82rem;cursor:pointer">
          Mot de passe oublié ?
        </p>
      </div>

      <div class="login-divider">ou continuer avec</div>
      <div class="social-btns">
        <button class="social-btn">🔵 Facebook</button>
        <button class="social-btn">📧 Google</button>
      </div>

      <p style="text-align:center;margin-top:1.5rem;font-size:0.8rem;color:var(--text-dim)">
        En vous connectant, vous acceptez nos <a style="color:var(--metro2);cursor:pointer">Conditions d'utilisation</a>
      </p>
    </div>
  </form>
</div>
<!-- ============================================
     PAGE: INSCRIPTION
============================================ -->
<div id="page-inscription" class="page">
  <form action="inscription.php" method="post">
    <div class="inscri-card">
      <div class="login-logo">TUNIS<span>TRANSIT</span></div>
      <div class="login-sub">Votre mobilité tunisienne, connectée</div>

      <div class="auth-tabs">
        <button class="auth-tab" onclick="showPage('login')">Connexion</button>
        <button class="auth-tab active"   onclick="showPage('inscription')">Inscription</button>
      </div>

      <div class="login-form" id="login-form">
        <div class="nom-prenom-display">
          <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
          </div>
          <div class="form-group" >
            <label>Prenom</label>
            <input type="text" name="prenom" required>
          </div>
        </div>
        <div class="form-group">
              <label>Genre</label>
              <select name="genre">
                <option>Homme</option>
                <option>Femme</option>
                <option>Autre</option>
              </select>
        </div>
        <div class="form-group">
              <label>Date de naissance</label>
              <input type="date" name="datenaissance" value="2026-05-06" required>
        </div>
        <div class="form-group">
          <label>Telephone</label>
          <input type="tel" required name="telephone">
        </div>
        
        <div class="form-group">
          <label>Adresse e-mail</label>
          <input type="email" name="mail" required>
        </div>
        <div class="form-group">
          <label>Mot de passe</label>
          <input type="password" name="password" placeholder="*******" required>
        </div>
        <button class="btn-primary" type="submit" style="width:100%;padding:1rem;font-size:0.95rem" >
          S'INSCRIRE →
        </button>
        <p style="text-align:center;color:var(--text-dim);font-size:0.82rem;cursor:pointer">
          Mot de passe oublié ?
        </p>
      </div>

      <div class="login-divider">ou continuer avec</div>
      <div class="social-btns">
        <button class="social-btn">🔵 Facebook</button>
        <button class="social-btn">📧 Google</button>
      </div>

      <p style="text-align:center;margin-top:1.5rem;font-size:0.8rem;color:var(--text-dim)">
        En vous connectant, vous acceptez nos <a style="color:var(--metro2);cursor:pointer">Conditions d'utilisation</a>
      </p>
    </div>
  </form>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon" id="toast-icon">✅</span>
  <div class="toast-text">
    <strong id="toast-title">Titre</strong>
    <span id="toast-msg">Message</span>
  </div>
</div>

<script>
  

  // ==================== PAGE NAVIGATION ====================
  function showPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById('page-' + id).classList.add('active');
    document.querySelectorAll('.nav-links button').forEach(b => b.classList.remove('active'));
    window.scrollTo(0, 0);
    // Animate line bars if home page
    if (id === 'home') {
      setTimeout(() => {
        document.querySelectorAll('.line-bar-fill').forEach(bar => {
          bar.style.width = bar.dataset.width || '70%';
        });
      }, 300);
    }
  }

  // Animate bars on load
  setTimeout(() => {
    document.querySelectorAll('.line-bar-fill').forEach(bar => {
      bar.style.width = bar.dataset.width || '70%';
    });
  }, 800);

  // ==================== TABS ====================
  function setTab(el) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
  }
  function setAuthTab(el, type) {
    document.querySelectorAll('.auth-tab').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
  }
  function setAccNav(el) {
    document.querySelectorAll('.acc-nav-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
  }

  // ==================== TICKET SELECTION ====================
  function selectTicket(el) {
    document.querySelectorAll('.ticket-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    
    document.getElementById('ticket').textContent =  el.querySelector('.ticket-name').textContent;
    document.getElementById('prix-unitaire').textContent =  el.querySelector('.price-unitaire').textContent + ' DT';

    // Remplacez votre ligne par celle-ci :
    const prixBrut = document.getElementById('prix-unitaire').textContent; // ex: "1.250 DT"
    const prixNumerique = parseFloat(prixBrut); // Convertit "1.250" en nombre 1.250
    const total = prixNumerique * qty;

    document.getElementById('total-price').textContent = total.toFixed(3) + ' DT';
    
  }

  // ==================== QTY CONTROL ====================
  let qty = 1;
  function changeQty(delta) {
    qty = Math.max(1, Math.min(10, qty + delta));
    document.getElementById('qty-display').textContent = qty;
    document.getElementById('summary-qty').textContent = qty;
    
    
    const prixBrut = document.getElementById('prix-unitaire').textContent; 
    const prixNumerique = parseFloat(prixBrut); 
    const total = prixNumerique * qty;

    document.getElementById('total-price').textContent = total.toFixed(3) + ' DT';
  }

  // ==================== BARCODE GENERATION ====================
  const bc = document.getElementById('barcode-container');
  if (bc) {
    for (let i = 0; i < 55; i++) {
      const bar = document.createElement('div');
      bar.className = 'bc-bar';
      bar.style.height = (Math.random() * 25 + 15) + 'px';
      bar.style.width = Math.random() > 0.5 ? '3px' : '2px';
      bar.style.background = 'rgba(255,255,255,' + (Math.random() * 0.3 + 0.7) + ')';
      bc.appendChild(bar);
    }
  }

  // ==================== TOAST ====================
  function showToast(icon, title, msg) {
    document.getElementById('toast-icon').textContent = icon;
    document.getElementById('toast-title').textContent = title;
    document.getElementById('toast-msg').textContent = msg;
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4000);
  }

  function remplieform() {
    type=document.getElementById('ticket').textContent;
    quantite=document.getElementById('summary-qty').textContent;
    prix_unitaire=document.getElementById('prix-unitaire').textContent;
    prix_total=document.getElementById('total-price').textContent;
    
    document.querySelector('input[name="tickettype"]').value = type;
    document.querySelector('input[name="quantite"]').value = quantite;
    document.querySelector('input[name="prixunitaire"]').value = prix_unitaire;
    document.querySelector('input[name="prixtotal"]').value = prix_total;
}
    

  
</script>
</body>
</html>

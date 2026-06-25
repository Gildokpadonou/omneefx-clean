<?php require __DIR__ . '/../src/bootstrap.php';
$priceLabel = env('PRICE_LABEL', '499 $');
$priceStd   = env('PRICE_STD_LABEL', '799 $');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>omneeFX — Robot de trading automatisé MT5</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet">
</head>
<body>

<div class="aurora"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span></div>
<div class="grid-ov"></div>

<!-- NAV -->
<nav class="nav">
  <div class="wrap">
    <span class="logo"><span class="mark">FX</span> omnee<b>FX</b></span>
    <div class="nav-links">
      <a href="#performance">Performance</a>
      <a href="#fonctionnement">Fonctionnement</a>
      <a href="#tarifs">Tarif</a>
      <a href="#faq">FAQ</a>
    </div>
    <a href="checkout.php" class="btn btn-primary">Obtenir le bot <span class="arr"></span></a>
  </div>
</nav>

<!-- HERO -->
<header class="hero">
  <div class="wrap">
    <div class="reveal">
      <span class="eyebrow">Expert Advisor · MetaTrader 5</span>
      <h1>Un robot de trading automatisé que vous pouvez <span class="grad">vérifier avant de payer</span>.</h1>
      <p class="lede">Vous installez l'Expert Advisor sur votre propre compte MT5 et il gère les opérations automatiquement.</p>
      <div class="cta-row">
        <a href="checkout.php" class="btn btn-primary">Payer et télécharger le bot <span class="arr"></span></a>
        <a href="#performance" class="btn btn-ghost">Voir le signal</a>
      </div>
    <!--  <div class="trust-inline">
        <span class="ck"><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg></span>
        Téléchargement immédiat après paiement · MoMo &amp; carte via FedaPay
      </div>-->
       <!-- <p class="risk-mini">Le trading comporte un risque de perte en capital. Ne tradez que ce que vous pouvez vous permettre de perdre.</p>-->
    </div>

    <div class="reveal hero-visual" style="position:relative">
      <div class="badge-float">SIGNAL<br>LECTURE<br>SEULE</div>
      <div class="terminal">
        <div class="term-top">
          <span class="tl">Compte de référence</span>
          <span class="live"><span class="ldot"></span> LIVE · VÉRIFIÉ</span>
        </div>
        <div class="term-body">
          <svg class="chart" viewBox="0 0 320 178" preserveAspectRatio="none" aria-hidden="true">
            <defs>
              <linearGradient id="cg" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7C5CFF"/><stop offset="1" stop-color="#56E1FF"/></linearGradient>
              <linearGradient id="fg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7C5CFF" stop-opacity=".22"/><stop offset="1" stop-color="#7C5CFF" stop-opacity="0"/></linearGradient>
            </defs>
            <path d="M0,130 L26,116 L52,123 L78,96 L104,107 L130,78 L156,87 L182,60 L208,82 L234,51 L260,47 L286,67 L320,36 L320,178 L0,178 Z" fill="url(#fg)"/>
            <path class="cline" d="M0,130 L26,116 L52,123 L78,96 L104,107 L130,78 L156,87 L182,60 L208,82 L234,51 L260,47 L286,67 L320,36"/>
          </svg>
          <div class="mini-stats">
            <div class="mini"><div class="ml">Période</div><div class="mv">— —</div></div>
            <div class="mini"><div class="ml">Gain</div><div class="mv">— —</div></div>
            <div class="mini"><div class="ml">Drawdown</div><div class="mv">— —</div></div>
          </div>
          <p class="illus-cap">Aperçu illustratif — chiffres réels dans la section Performance</p>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- TICKER -->
<div class="ticker" style="border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:rgba(255,255,255,.02);overflow:hidden;position:relative;z-index:2">
  <div style="display:flex;gap:42px;white-space:nowrap;padding:14px 0;width:max-content;font-family:var(--mono);font-size:.8rem;letter-spacing:.06em;color:var(--muted)">
    <span>MetaTrader 5 ·</span><span>Exness ·</span><span> MoMo &amp; Carte ·</span><span>Signal en lecture seule ·</span><span>Téléchargement immédiat ·</span><span>Support Telegram ·</span>
    <span>MetaTrader 5 ·</span><span>Exness ·</span><span>MoMo &amp; Carte ·</span><span>Signal en lecture seule ·</span><span>Téléchargement immédiat ·</span><span>Support Telegram ·</span>
  </div>
</div>

<!-- FEATURES -->
<section>
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Pourquoi celui-ci</span><h2>Quatre choses qu'on assume noir sur blanc.</h2></div>
    <div class="feat reveal">
      <div class="fcard"><div class="ficon"><svg viewBox="0 0 24 24"><path d="M13 2L3 14h7l-1 8 11-14h-7z"/></svg></div><h3>Entièrement automatisé</h3><p>L'EA ouvre et ferme les positions selon sa stratégie, sans intervention manuelle.</p></div>
      <div class="fcard"><div class="ficon em"><svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 7-8"/><path d="M21 7v6"/><path d="M21 7h-6"/></svg></div><h3>Historique vérifiable</h3><p>Un signal MT5 public, drawdown compris. Vous jugez sur des chiffres réels, pas des promesses.</p></div>
      <div class="fcard"><div class="ficon"><svg viewBox="0 0 24 24"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/></svg></div><h3>Vous gardez le contrôle</h3><p>Votre compte, votre broker, vos fonds. Aucun transfert d'argent vers qui que ce soit.</p></div>
      <div class="fcard"><div class="ficon"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div><h3>Support Telegram</h3><p>Un groupe d'assistance pour l'installation et la configuration. Du support, pas des signaux.</p></div>
    </div>
  </div>
</section>

<!-- PERFORMANCE -->
<section id="performance">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Performance réelle</span><h2>Le relevé, pas la promesse.</h2><p>Les chiffres réels du compte sur lequel tourne le bot, drawdown inclus. Le lien renvoie au signal MT5, consultable à tout moment.</p></div>
    <div class="terminal statement reveal">
      <div class="term-top"><span class="tl">Compte de référence · Signal MT5</span><span class="live"><span class="ldot"></span> VÉRIFIÉ — lecture seule</span></div>
      <div class="st-grid">
        <div class="metric"><div class="ml">Période suivie</div><div class="mv todo">[à remplir]</div></div>
        <div class="metric"><div class="ml">Gain total</div><div class="mv todo">[à remplir]</div></div>
        <div class="metric"><div class="ml">Drawdown max</div><div class="mv todo">[à remplir]</div></div>
        <div class="metric"><div class="ml">Nombre de trades</div><div class="mv todo">[à remplir]</div></div>
      </div>
      <div class="st-foot"><p class="disc">Le drawdown est la pire baisse subie par le compte. On l'affiche exprès : un historique sans pertes n'existe pas.</p><a href="#" class="st-link">Ouvrir le signal MT5</a></div>
    </div>
    <p class="ph-note">À BRANCHER → lien réel du signal MT5 + les 4 chiffres. Ne rien afficher tant qu'on n'a pas les vraies données.</p>
  </div>
</section>

<!-- WHAT IT IS -->
<section>
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Le produit</span><h2>Ce que c'est, exactement.</h2></div>
    <div class="cols2 reveal">
      <div class="card"><span class="k">C'est</span><h3>Un Expert Advisor pour MetaTrader 5</h3><p>Un fichier <span class="mono">.ex5</span> que vous chargez sur votre propre compte MT5. Il trade automatiquement selon sa stratégie. Vous restez maître de votre compte et de votre risque.</p></div>
      <div class="card no"><span class="k">Ce n'est pas</span><h3>Un placement géré</h3><p>Vous ne nous confiez aucun fonds, on ne trade pas à votre place sur un compte mutualisé. Vous achetez le logiciel et vous l'exécutez chez vous.</p></div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section id="fonctionnement">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Le parcours</span><h2>De l'achat à la première exécution.</h2></div>
    <div class="steps reveal">
      <div class="step"><div class="n">01</div><h4>Paiement</h4><p>Mobile Money (MTN, Moov) ou carte bancaire via FedaPay. Sécurisé.</p></div>
      <div class="step"><div class="n">02</div><h4>Téléchargement</h4><p>Paiement confirmé → le bot devient téléchargeable via un lien sécurisé qui vous est attribué.</p></div>
      <div class="step"><div class="n">03</div><h4>Installation MT5</h4><p>Vous installez l'EA sur votre compte MetaTrader 5 en suivant le guide pas à pas.</p></div>
      <div class="step"><div class="n">04</div><h4>Support Telegram</h4><p>Vous recevez l'accès au groupe pour la configuration et l'assistance.</p></div>
    </div>
  </div>
</section>

<!-- REQUIREMENTS -->
<section>
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Avant d'acheter</span><h2>Ce qu'il vous faut pour l'utiliser.</h2></div>
    <div class="reqs reveal">
      <div class="req"><span class="rk">Plateforme</span><span class="rv">MetaTrader 5 (MT5)</span></div>
      <div class="req"><span class="rk">Broker</span><span class="rv">Exness — type de compte [à confirmer]</span></div>
      <div class="req"><span class="rk">Capital minimum conseillé</span><span class="rv">[à confirmer]</span></div>
      <div class="req"><span class="rk">VPS (recommandé)</span><span class="rv">fonctionnement 24/5</span></div>
    </div>
    <p class="ph-note" style="max-width:840px">À CONFIRMER → type de compte Exness exact + capital minimum réaliste recommandé.</p>
  </div>
</section>

<!-- PRICING -->
<section id="tarifs">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Tarif</span><h2>Une licence, un paiement.</h2></div>
    <div class="prices reveal">
      <div class="price">
        <span class="tag">Tarif standard</span>
        <div class="amt"><?= e($priceStd) ?></div>
        <p class="sub">Prix de référence.</p>
        <ul>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Expert Advisor MT5</li>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Guide d'installation</li>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Accès support Telegram</li>
        </ul>
        <a href="checkout.php" class="btn btn-ghost">Choisir ce tarif</a>
      </div>
      <div class="price feat">
        <span class="ribbon">Lancement</span>
        <span class="tag">Offre de lancement</span>
        <div class="amt"><?= e($priceLabel) ?> <s><?= e($priceStd) ?></s></div>
        <p class="sub">Tarif réduit pour le lancement.</p>
        <ul>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Tout le tarif standard</li>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Téléchargement immédiat</li>
          <li><svg viewBox="0 0 24 24"><path d="M5 12l5 5L20 6"/></svg>Support Telegram prioritaire</li>
        </ul>
        <a href="checkout.php" class="btn btn-primary">Payer et télécharger <span class="arr"></span></a>
        <p class="refund">Produit numérique : le téléchargement est définitif, aucun remboursement après accès au fichier. En achetant, vous reconnaissez avoir lu l'avertissement sur le risque.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section>
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Avis clients</span><h2>Ce que disent les utilisateurs.</h2></div>
    <div class="tgrid reveal">
      <div class="tcard"><p class="q">« [avis réel à insérer] »</p><div class="who"><div class="av">—</div><div><div class="nm">[Nom]</div><div class="ro">[Profil]</div></div></div></div>
      <div class="tcard"><p class="q">« [avis réel à insérer] »</p><div class="who"><div class="av">—</div><div><div class="nm">[Nom]</div><div class="ro">[Profil]</div></div></div></div>
      <div class="tcard"><p class="q">« [avis réel à insérer] »</p><div class="who"><div class="av">—</div><div><div class="nm">[Nom]</div><div class="ro">[Profil]</div></div></div></div>
    </div>
    <p class="ph-note" style="max-width:1000px">À REMPLIR avec de VRAIS avis d'acheteurs uniquement. Ne jamais inventer de témoignages.</p>
  </div>
</section>

<!-- FAQ -->
<section id="faq">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Questions</span><h2>Les réponses droit au but.</h2></div>
    <div class="faq reveal">
      <details><summary>Le bot garantit-il des gains&nbsp;?</summary><p>Non. Aucun robot ne peut garantir des gains. Le marché peut évoluer défavorablement et vous pouvez perdre une partie ou la totalité de votre capital. On vous propose un outil dont l'historique est public et vérifiable — à vous de juger.</p></details>
      <details><summary>Que se passe-t-il si je perds de l'argent&nbsp;?</summary><p>Le trading comporte un risque réel et les pertes en font partie, y compris sur le compte de référence (voir le drawdown). Ne tradez que ce que vous pouvez vous permettre de perdre.</p></details>
      <details><summary>Y a-t-il un remboursement&nbsp;?</summary><p>Non. Comme il s'agit d'un fichier téléchargeable, une fois l'accès donné, l'achat est définitif. C'est pourquoi tout est transparent avant l'achat.</p></details>
      <details><summary>Comment se passe l'accès au groupe Telegram&nbsp;?</summary><p>Après paiement, vous recevez un lien d'invitation personnel vers le groupe de support. Vous renseignez votre identifiant Telegram à la commande pour qu'on puisse vous reconnaître.</p></details>
      <details><summary>Sur quel compte le bot fonctionne-t-il&nbsp;?</summary><p>Sur votre propre compte MetaTrader 5 chez Exness. Le bot s'exécute chez vous : vous ne transférez jamais vos fonds.</p></details>
    </div>
  </div>
</section>

<!-- RISK -->
<section>
  <div class="wrap reveal">
    <div class="risk">
      <span class="eyebrow">Avertissement sur les risques</span>
      <h3>À lire avant tout achat.</h3>
      <p>Le trading sur le Forex et les produits dérivés présente un niveau de risque élevé et peut ne pas convenir à tous. L'effet de levier peut jouer en votre faveur comme en votre défaveur. Il existe une possibilité de perdre une partie ou la totalité de votre investissement initial ; n'investissez pas de l'argent dont vous pourriez avoir besoin. Les performances passées affichées ne garantissent pas les résultats futurs. Ce produit est un outil logiciel et ne constitue pas un conseil en investissement.</p>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section style="padding-top:0">
  <div class="band reveal">
    <div><h3>Prêt à installer le bot sur votre compte&nbsp;?</h3><p>Paiement Mobile Money ou carte · téléchargement immédiat · support Telegram.</p></div>
    <a href="checkout.php" class="btn btn-primary">Payer et télécharger <span class="arr"></span></a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="wrap">
    <div class="foot">
      <div>
        <span class="logo"><span class="mark">FX</span> omnee<b>FX</b></span>
        <div><span class="eyebrow" style="margin-top:18px">Informations &amp; achat</span></div>
        <a href="https://t.me/omneefxoff" class="tg">✈ Telegram : t.me/omneefxoff</a>
      </div>
      <div style="max-width:34ch;color:var(--muted);font-size:.9rem">Expert Advisor automatisé pour MetaTrader 5, exécuté par l'utilisateur sur son propre compte.</div>
    </div>
    <p class="legal">Ce site présente un outil de trading automatisé (Expert Advisor) destiné à être exécuté par l'utilisateur sur son propre compte. Il ne s'agit pas d'une offre de gestion de fonds, ni d'un conseil financier, ni d'une sollicitation d'investissement. Aucun rendement n'est garanti. Le trading comporte un risque de perte en capital. © <?= date('Y') ?> omneeFX.</p>
  </div>
</footer>

<script>
  (function(){
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var els = document.querySelectorAll('.reveal');
    if(reduce || !('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in')});return;}
    var io = new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target);}})},{threshold:.12});
    els.forEach(function(e){io.observe(e)});
  })();
</script>
</body>
</html>

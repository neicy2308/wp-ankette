<?php
/**
 * Template Name: Basketball Wetten Landing Page
 * 
 * Кастомный шаблон страницы для лендинга о баскетбольных ставках
 * Создан на основе исправленного test.html
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */

get_header(); ?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    :root {
        --primary-color: #FF6B35;
        --secondary-color: #1E3A8A;
        --accent-color: #F59E0B;
        --text-dark: #000000;
        --text-medium: #2D3748;
        --text-light: #4A5568;
        --bg-light: #F9FAFB;
        --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .basketball-wetten-page {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        line-height: 1.6;
        color: var(--text-dark);
        background: #ffffff;
        overflow-x: hidden;
    }
    
    .basketball-wetten-page header {
        background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
        position: relative;
        overflow: hidden;
        padding: 80px 0;
    }
    
    .basketball-wetten-page header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 20s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    .basketball-wetten-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .basketball-wetten-page h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 800;
        color: white;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .basketball-wetten-page .subtitle {
        font-size: 1.25rem;
        color: rgba(255, 255, 255, 1);
        position: relative;
        z-index: 1;
        max-width: 600px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .basketball-wetten-page nav {
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 100;
        transition: all 0.3s ease;
    }
    
    .basketball-wetten-page .nav-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
    }
    
    .basketball-wetten-page .nav-links {
        display: flex;
        gap: 30px;
        list-style: none;
    }
    
    .basketball-wetten-page .nav-links a {
        color: var(--text-dark);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
        position: relative;
    }
    
    .basketball-wetten-page .nav-links a::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-color);
        transition: width 0.3s ease;
    }
    
    .basketball-wetten-page .nav-links a:hover::after {
        width: 100%;
    }
    
    .basketball-wetten-page main {
        padding: 60px 0;
    }
    
    .basketball-wetten-page article {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .basketball-wetten-page h2 {
        font-size: 2.5rem;
        margin: 40px 0 20px;
        color: var(--secondary-color);
        position: relative;
        padding-left: 20px;
        font-weight: 700;
    }
    
    .basketball-wetten-page h2::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 80%;
        background: var(--primary-color);
        border-radius: 2px;
    }
    
    .basketball-wetten-page h3 {
        font-size: 1.5rem;
        margin: 30px 0 15px;
        color: var(--text-dark);
        font-weight: 600;
    }
    
    .basketball-wetten-page p {
        margin-bottom: 20px;
        line-height: 1.8;
        color: var(--text-medium);
        font-size: 1.05rem;
    }
    
    .basketball-wetten-page .image-container {
        width: 100%;
        border: 1px solid #cad1d3;
        border-radius: 15px;
        margin: 40px 0;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        background: #F7FAFC;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .basketball-wetten-page .actual-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 1;
    }
    
    .basketball-wetten-page .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin: 60px 0;
    }
    
    .basketball-wetten-page .feature-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
    }
    
    .basketball-wetten-page .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .basketball-wetten-page .feature-card:hover::before {
        transform: scaleX(1);
    }
    
    .basketball-wetten-page .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    
    .basketball-wetten-page .feature-card h3 {
        color: var(--text-dark);
    }
    
    .basketball-wetten-page .feature-card p {
        color: var(--text-medium);
    }
    
    .basketball-wetten-page .feature-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 28px;
    }
    
    .basketball-wetten-page .highlight {
        background: linear-gradient(135deg, rgba(255, 107, 53, 0.08), rgba(247, 147, 30, 0.08));
        border-left: 4px solid var(--primary-color);
        padding: 25px;
        margin: 30px 0;
        border-radius: 8px;
        position: relative;
    }
    
    .basketball-wetten-page .highlight::before {
        content: '💡';
        position: absolute;
        top: 25px;
        left: -12px;
        background: white;
        padding: 5px;
        border-radius: 50%;
    }
    
    .basketball-wetten-page .highlight strong {
        color: var(--text-dark);
        font-weight: 700;
    }
    
    .basketball-wetten-page .highlight p {
        margin: 0;
        color: var(--text-medium);
    }
    
    .basketball-wetten-page .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        margin: 60px 0;
    }
    
    .basketball-wetten-page .stat-card {
        text-align: center;
        padding: 30px 20px;
        background: var(--bg-light);
        border-radius: 15px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .basketball-wetten-page .stat-card:hover {
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transform: translateY(-5px);
    }
    
    .basketball-wetten-page .stat-number {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .basketball-wetten-page .stat-label {
        color: var(--text-medium);
        margin-top: 10px;
        font-size: 1.1rem;
        font-weight: 500;
    }
    
    .basketball-wetten-page .cta {
        background: linear-gradient(135deg, var(--secondary-color), #3B82F6);
        padding: 60px 40px;
        border-radius: 20px;
        text-align: center;
        color: white;
        margin: 60px 0;
        position: relative;
        overflow: hidden;
    }
    
    .basketball-wetten-page .cta::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .basketball-wetten-page .cta h2 {
        color: white;
        padding-left: 0;
        margin-bottom: 20px;
    }
    
    .basketball-wetten-page .cta h2::before {
        display: none;
    }
    
    .basketball-wetten-page .cta p {
        color: rgba(255, 255, 255, 0.95);
        font-size: 1.1rem;
    }
    
    .basketball-wetten-page .btn {
        display: inline-block;
        padding: 15px 40px;
        background: white;
        color: var(--secondary-color);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        margin-top: 20px;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }
    
    .basketball-wetten-page .btn:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .basketball-wetten-page footer {
        background: var(--text-dark);
        color: white;
        padding: 40px 0;
        text-align: center;
    }
    
    .basketball-wetten-page footer p {
        color: rgba(255, 255, 255, 0.9);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .basketball-wetten-page nav {
            margin-left: 0;
        }
        
        .basketball-wetten-page .stats {
            margin-left: 0;
            width: 100%;
        }
        
        .basketball-wetten-page .image-container:nth-child(2) {
            height: 250px;
            overflow: hidden;
            transform: rotate(0deg);
        }
        
        .basketball-wetten-page .nav-links {
            flex-direction: column;
            gap: 15px;
        }
        
        .basketball-wetten-page h1 {
            font-size: 2rem;
        }
        
        .basketball-wetten-page h2 {
            font-size: 1.8rem;
        }
        
        .basketball-wetten-page .features {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="basketball-wetten-page">
    <header>
        <div class="container">
            <h1>Basketball Wetten in Deutschland</h1>
            <p class="subtitle">Ihr umfassender Leitfaden für erfolgreiche Basketball-Wetten auf NBA, BBL und EuroLeague</p>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <div class="nav-content">
                <div class="nav-links">
                    <a href="#grundlagen">Grundlagen</a>
                    <a href="#wettarten">Wettarten</a>
                    <a href="#strategien">Strategien</a>
                    <a href="#tipps">Expertentipps</a>
                </div>
            </div>
        </div>
    </nav>
    
    <main>
        <div class="container">
            <article>
                <section id="grundlagen">
                    <h2>Basketball-Wetten: Die Grundlagen</h2>
                    <p>Basketball hat sich in Deutschland zu einer der beliebtesten Sportarten für Sportwetten entwickelt. Mit der wachsenden Popularität der NBA, der heimischen Basketball-Bundesliga (BBL) und der EuroLeague bieten sich zahlreiche spannende Wettmöglichkeiten für Fans und Wettbegeisterte.</p>
                    
                    <div class="image-container">
                        <img 
                            class="actual-image" 
                            src="<?php echo get_template_directory_uri(); ?>/basketball-wetten/images/basketball-wetten-grundlagen.jpg" 
                            alt="Basketballfeld mit Ball und schematischen Linien als Einführung in Basketball-Wetten"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    
                    <p>Die deutsche Basketball-Szene erlebt derzeit einen beispiellosen Aufschwung. Mit Stars wie Dennis Schröder, Franz und Moritz Wagner in der NBA sowie dem Erfolg der deutschen Nationalmannschaft bei internationalen Turnieren, wächst das Interesse an Basketball-Wetten kontinuierlich.</p>
                    
                    <div class="highlight">
                        <p><strong>Wussten Sie schon?</strong> Die Basketball-Bundesliga (BBL) ist eine der stärksten Ligen Europas und bietet hervorragende Wettmöglichkeiten mit attraktiven Quoten.</p>
                    </div>
                </section>
                
                <section id="wettarten">
                    <h2>Beliebte Wettarten im Basketball</h2>
                    
                    <div class="features">
                        <div class="feature-card">
                            <div class="feature-icon">🏀</div>
                            <h3>Siegwetten</h3>
                            <p>Die klassische Wette auf den Sieger eines Spiels. Besonders in der NBA sind die Quoten oft ausgeglichen und bieten gute Gewinnchancen.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">📊</div>
                            <h3>Handicap-Wetten</h3>
                            <p>Ausgleich von Leistungsunterschieden durch virtuelle Punkte. Ideal für Spiele mit klarem Favoriten.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">🎯</div>
                            <h3>Über/Unter-Wetten</h3>
                            <p>Wetten auf die Gesamtpunktzahl beider Teams. Eine der beliebtesten Wettarten im Basketball.</p>
                        </div>
                    </div>
                    
                    <h3>Spezialwetten und Live-Wetten</h3>
                    <p>Moderne Wettanbieter in Deutschland bieten eine Vielzahl von Spezialwetten an. Von Spieler-Performance-Wetten über Viertel-Wetten bis hin zu statistischen Wetten wie "Erster Korb" oder "Anzahl der Dreier" - die Möglichkeiten sind nahezu unbegrenzt.</p>
                    
                    <p>Live-Wetten erfreuen sich besonderer Beliebtheit, da Basketball ein schnelles, dynamisches Spiel mit häufigen Führungswechseln ist. Die Quoten ändern sich sekündlich und bieten aufmerksamen Wettenden lukrative Chancen.</p>
                </section>
                
                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-number">82</div>
                        <div class="stat-label">NBA Regular Season Spiele</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">34</div>
                        <div class="stat-label">BBL Spieltage</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Tägliche Wettoptionen</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Basketball weltweit</div>
                    </div>
                </div>
                
                <section id="strategien">
                    <h2>Erfolgreiche Wettstrategien</h2>
                    
                    <div class="image-container">
                        <img 
                            class="actual-image" 
                            src="<?php echo get_template_directory_uri(); ?>/basketball-wetten/images/basketball-wetten-strategien.jpg" 
                            alt="Analyse von Basketball-Daten und Wettstrategien mit Diagrammen und Taktikboard"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    
                    <h3>Bankroll Management</h3>
                    <p>Der Schlüssel zu langfristigem Erfolg bei Basketball-Wetten liegt im disziplinierten Bankroll Management. Setzen Sie niemals mehr als 1-3% Ihres Gesamtbudgets auf eine einzelne Wette und vermeiden Sie emotionale Entscheidungen.</p>
                    
                    <h3>Statistik-Analyse</h3>
                    <p>Basketball ist eine der statistikreichsten Sportarten. Nutzen Sie Daten zu Heim-/Auswärtsbilanz, Head-to-Head-Statistiken, Verletzungsberichte und Form-Kurven für fundierte Wettentscheidungen. Deutsche Wettende haben Zugang zu umfangreichen Statistik-Portalen und Analyse-Tools.</p>
                    
                    <div class="highlight">
                        <p><strong>Profi-Tipp:</strong> Achten Sie besonders auf Back-to-Back-Spiele in der NBA. Teams, die am Vortag gespielt haben, zeigen oft eine schwächere Leistung, was sich in den Quoten nicht immer widerspiegelt.</p>
                    </div>
                    
                    <h3>Spezialisierung auf Ligen</h3>
                    <p>Konzentrieren Sie sich anfangs auf eine oder zwei Ligen. Die BBL bietet für deutsche Wettende den Vorteil der besseren Informationslage und geringeren Zeitverschiebung. Die NBA hingegen bietet die höchste Liquidität und beste Quotenvielfalt.</p>
                </section>
                
                <section id="tipps">
                    <h2>Expertentipps für deutsche Wettende</h2>
                    
                    <h3>Timing ist alles</h3>
                    <p>Die besten Quoten finden Sie oft kurz nach Veröffentlichung der Wettmärkte. Professionelle Wettende nutzen diese frühen Quoten, bevor der Markt sich anpasst. Besonders bei BBL-Spielen können frühe Wetten Vorteile bringen.</p>
                    
                    <h3>Nutzen Sie Wettboni intelligent</h3>
                    <p>Deutsche Wettanbieter bieten regelmäßig Boni und Promotionen speziell für Basketball-Wetten an. Diese können Ihre Gewinnchancen erhöhen, sollten aber immer mit Bedacht und nach sorgfältiger Prüfung der Bonusbedingungen genutzt werden.</p>

                    <div class="image-container">
                        <img 
                            class="actual-image" 
                            src="<?php echo get_template_directory_uri(); ?>/basketball-wetten/images/basketball-wetten-expertentipps.jpg" 
                            alt="Berater erklärt einem Nutzer verständliche Expertentipps für Basketball-Wetten"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    
                    <h3>Die Bedeutung von Roster-Updates</h3>
                    <p>Im Basketball können einzelne Spielerausfälle spielentscheidend sein. Verfolgen Sie Injury Reports, besonders in der NBA, wo Star-Spieler oft kurzfristig pausieren. Deutsche Nationalmannschaftsspieler in der NBA verdienen besondere Aufmerksamkeit.</p>
                </section>
                
                <div class="cta">
                    <h2>Bereit für Ihre erste Basketball-Wette?</h2>
                    <p>Starten Sie noch heute mit fundierten Wetten auf NBA, BBL und EuroLeague. Nutzen Sie unser Wissen für Ihren Erfolg!</p>
                    <a href="#" class="btn">Jetzt starten</a>
                </div>
                
                <section>
                    <h2>Rechtliche Situation in Deutschland</h2>
                    <p>Seit Juli 2021 sind Sportwetten in Deutschland durch den neuen Glücksspielstaatsvertrag vollständig reguliert. Wetten Sie ausschließlich bei lizenzierten Anbietern mit deutscher Lizenz. Diese garantieren Sicherheit, Fairness und Spielerschutz nach deutschen Standards.</p>
                    
                    <p>Basketball-Wetten unterliegen denselben Regularien wie andere Sportwetten: monatliches Einzahlungslimit von 1.000 Euro (anbieterübergreifend), keine Live-Wetten auf Einzelereignisse innerhalb eines Spiels und Verbot von Casino-Produkten beim gleichen Anbieter.</p>
                </section>
                
                <section>
                    <h2>Fazit</h2>
                    <p>Basketball-Wetten bieten deutschen Sportfans eine spannende Möglichkeit, ihre Leidenschaft für den Sport mit der Chance auf Gewinne zu verbinden. Mit der richtigen Strategie, fundiertem Wissen und verantwortungsvollem Spielverhalten können Sie langfristig erfolgreich wetten.</p>
                    
                    <p>Die Kombination aus heimischer BBL, europäischer EuroLeague und der weltbesten Liga NBA bietet rund um die Uhr Wettmöglichkeiten. Nutzen Sie die Vielfalt, aber bewahren Sie stets Disziplin und wetten Sie nur mit Geld, dessen Verlust Sie verkraften können.</p>
                </section>
            </article>
        </div>
    </main>
    
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Basketball Wetten Guide. Alle Rechte vorbehalten. | Spielen Sie verantwortungsvoll. | 18+</p>
        </div>
    </footer>
</div>

<?php get_footer(); ?>


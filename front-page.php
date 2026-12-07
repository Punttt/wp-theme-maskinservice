<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maskin service</title>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body>
    <header>
        <div class="container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/maskin-service-logo.png' ) ); ?>" alt="Maskinservice – till startsidan">
            </a>
            <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Öppna meny">☰</button>
            <nav id="main-nav">
                <ul>
                    <li><a href="pages/tjanster.html">Tjänster</a></li>
                    <li><a href="pages/nyheter.html">Nyheter</a></li>
                    <li><a href="pages/om-oss.html">Om oss</a></li>
                    <li><a href="pages/kontakt.html">Kontakt</a></li>
                    <li><a href="pages/ai.html">AI</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section class="hero">
            <img src="<?php echo esc_url( get_theme_file_uri( 'assets/hero.avif' ) ); ?>" alt="Gul grävmaskin som gräver i jord">
            <div class="container">
                <span class="eyebrow">Maskinentreprenad i Sundsvall</span>
                <h1>Mark, maskin och transport.</h1>
                <p>Maskinservice hjälper privatpersoner och företag runt om centrala Sundsvall. Från markarbeten, trädfällning till transporter.</p>
                <a href="pages/kontakt.html" class="btn">Kontakta oss</a>
            </div>
        </section>
        <section class="section section--light">
            <div class="container">
                <span class="eyebrow">vad vi erbjuder</span>
                <h2>Våra tjänster</h2>
                <div class="grid">
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <h3>Mark & trädgård</h3>
                        <p>Markarbeten, schaktning, trädgårdsanläggning och alla typer av markprojekt.</p>
                    </article>
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <h3>Trädfällning</h3>
                        <p>Professionell trädfällning och röjning. Vi hanterar träd i alla storlekar på ett säkert och effektivt sätt.</p>
                    </article>
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <h3>transport</h3>
                        <p>Maskin- och materialtransporter med specialfordon. Vi hanterar tunga och skrymmande laster.</p>
                    </article>
                </div>
                <a href="pages/tjanster.html" class="btn">Till våra tjänster</a>
            </div>
        </section>

        <section class="cta">
            <div class="container-md">
                <h2>Behöver du hjälp?</h2>
                <p>Berätta vad du behöver hjälp med, så återkommer vi inom två arbetsdagar.</p>
                <a href="pages/kontakt.html" class="btn">Kontakta oss</a>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <span class="eyebrow">Våra senaste nyheter</span>
                <h2>Nyheter</h2>
                <div class="grid">
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <time datetime="2026-11-20">20 november 2026</time>
                        <h3>Ny grävmaskin på plats inför vårsäsongen</h3>
                        <p>Vi har utökat maskinparken med en 14-tons grävmaskin som gör större markarbeten både snabbare och skonsammare för tomten.</p>
                        <a href="pages/nyhet.html">Läs artikel</a>
                    </article>
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <time datetime="2026-11-20">20 november 2026</time>
                        <h3>Vi har startat vinterns snöröjning</h3>
                        <p>Under vintern håller vi uppfarter, parkeringar och gårdar fria från snö åt både privatpersoner och företag i Sundsvall.</p>
                        <a href="pages/nyhet.html">Läs artikel</a>
                    </article>
                    <article class="card">
                        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/Galleri.avif' ) ); ?>" alt="Grävmaskin som schaktar vid en byggarbetsplats">
                        <time datetime="2026-11-20">20 november 2026</time>
                        <h3>Boka vårens trädgårdsarbeten i tid</h3>
                        <p>Planerar du en ny uppfart, dränering eller stenläggning till våren? Hör av dig redan nu, så hittar vi en tid som passar.</p>
                        <a href="pages/nyhet.html">Läs artikel</a>
                    </article>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="container">
            <div class="grid">
                <div>
                    <img class="footer-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/maskin-service-logo.png' ) ); ?>" alt="Maskinservice – till startsidan">
                    <p>Maskinservice - maskinentreprenaden i Sundsvall som hjälper med trädgård och transport.</p>
                </div>
                <div>
                    <span class="eyebrow">Öppetider</span>
                    <p>Måndag-Fredag: 09:00 - 16:00</p>
                    <p>Lördag: Stängt</p>
                    <p>Söndag: Stängt</p>
                </div>
                <div>
                    <span class="eyebrow">
                        Adress
                    </span>
                    <p>Maskingatan 14</p>
                    <p>856 44 Sundsvall</p>
                    <p>maskinservice@wordpress.se</p>
                </div>
            </div>
        </div>
        <?php wp_footer(); ?>
    </footer>
</body>

</html>
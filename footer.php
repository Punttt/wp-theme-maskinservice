<?php
/**
 * Sidfot med logotyp, öppettider och adress.
 *
 * @package Maskinservice
 */
?>
<footer>
    <div class="container">
        <div class="grid">
            <!-- Logotyp och kort beskrivning -->
            <div>
                <img class="footer-logo" src="<?php echo esc_url(get_theme_file_uri('assets/maskin-service-logo-vit-text.png')); ?>" alt="Maskinservice – till startsidan">
                <p>Maskinservice - maskinentreprenaden i Sundsvall som hjälper med trädgård och transport.</p>
            </div>
            <!-- Öppettider -->
            <div>
                <span class="eyebrow">Öppetider</span>
                <p>Måndag-Fredag: 09:00 - 16:00</p>
                <p>Lördag: Stängt</p>
                <p>Söndag: Stängt</p>
            </div>
            <!-- Adress och kontakt -->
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
</footer>
<?php wp_footer(); ?>
</body>

</html>
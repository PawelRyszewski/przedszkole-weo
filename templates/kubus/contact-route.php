<?php
$mapSource = 'https://maps.google.com/maps?' . http_build_query([
    'q' => $contactCopy['routeDestination'],
    't' => 'k',
    'z' => 17,
    'hl' => 'pl',
    'output' => 'embed',
], '', '&', PHP_QUERY_RFC3986);
$externalMap = $contactCopy['directions'] ?: 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($contactCopy['routeDestination']);
?>
<section class="contact-route" id="dojazd" aria-labelledby="dojazd-title" data-contact-route>
    <div class="contact-route__header">
        <h2 id="dojazd-title">Zaplanuj dojazd</h2>
        <a class="family-button" href="<?= e($externalMap) ?>" data-contact-route-link>
            Otwórz w Mapach Google <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
        </a>
    </div>
    <form class="contact-route__form" method="get" action="https://www.google.com/maps/dir/">
        <input type="hidden" name="api" value="1">
        <input type="hidden" name="travelmode" value="driving">
        <div class="contact-route__field">
            <label for="contact-route-origin">Wyjazd z</label>
            <input id="contact-route-origin" name="origin" type="text" placeholder="Wpisz adres startowy" required>
        </div>
        <div class="contact-route__field">
            <label for="contact-route-destination">Przyjazd do</label>
            <input id="contact-route-destination" name="destination" type="text" value="<?= e($contactCopy['routeDestination']) ?>" required>
        </div>
        <button class="family-button family-button--primary contact-route__submit" type="submit">
            Zaplanuj trasę <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
        </button>
    </form>
    <p class="visually-hidden" role="status" data-contact-route-status></p>
    <div class="contact-route__map" tabindex="-1" role="group" aria-label="Podgląd trasy">
        <iframe src="<?= e($mapSource) ?>" title="Mapa dojazdu do przedszkola" loading="lazy"
            referrerpolicy="no-referrer" allowfullscreen></iframe>
    </div>
</section>

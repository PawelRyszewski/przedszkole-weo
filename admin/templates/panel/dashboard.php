<div class="pt-columns">
    <article class="pt-panel">
        <h2>Strona główna</h2>
        <p>Edytuj ważne informacje i zarządzaj widocznością bloków.</p>
        <a class="pt-button pt-primary" href="/admin/cms?section=settings">Edytuj stronę główną</a>
    </article>
    <article class="pt-panel">
        <h2>Jadłospis</h2>
        <p>Uzupełnij posiłki na kolejne dni i ustaw godziny.</p>
        <a class="pt-button pt-primary" href="/admin/cms?section=meals">Edytuj jadłospis</a>
    </article>
    <article class="pt-panel">
        <h2>Podstrony <span class="pt-count"><?= $this->stats['pages'] ?></span></h2>
        <p>Znajdź podstronę, album lub wpis z archiwum.</p>
        <a class="pt-button" href="/admin/cms?section=pages">Otwórz listę podstron</a>
    </article>
    <article class="pt-panel">
        <h2>Media <span class="pt-count"><?= $this->stats['photos'] ?></span></h2>
        <p>Przejrzyj zdjęcia i dodaj nowe pliki do biblioteki.</p>
        <a class="pt-button" href="/admin/cms?section=media">Otwórz bibliotekę</a>
    </article>
</div>

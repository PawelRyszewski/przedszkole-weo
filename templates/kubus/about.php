<article class="about" id="o-przedszkolu">
<h2><?= $contactText($settings['about_title'] ?? '') ?></h2>
<p><?= $contactText($settings['about_summary'] ?? '') ?></p>
<div class="recruitment" id="zapisy"><svg aria-hidden="true" class="icon" focusable="false" viewbox="0 0 24 24"><use href="#i-calendar"></use></svg><strong><?= $contactText($settings['recruitment'] ?? '') ?></strong></div>
<a class="under-link" href="/przedszkole">Dowiedz się więcej o nas <svg aria-hidden="true" class="icon" focusable="false" viewbox="0 0 24 24"><use href="#i-arrow"></use></svg></a>
</article>

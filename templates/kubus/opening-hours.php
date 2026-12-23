<?php
// Group time ranges without changing the text copied by visitors.
$hoursParts = preg_split('/(\b\d{1,2}[:.]\d{2}\h*\p{Pd}\h*\d{1,2}[:.]\d{2}\b)/u', $openingHours, -1, PREG_SPLIT_DELIM_CAPTURE);
?>
<p class="opening-hours">
    <span class="opening-hours__mark" aria-hidden="true">
        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 6.5V12l3.5 2"></path></svg>
    </span>
    <span>
        <strong>Godziny otwarcia</strong>
        <span class="opening-hours__value"><?php
            foreach ($hoursParts as $index => $part) {
                echo $index % 2 ? '<span class="opening-hours__range">' . e($part) . '</span>' : $contactText($part);
            }
        ?></span>
    </span>
</p>

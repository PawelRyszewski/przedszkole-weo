<?php
require_once __DIR__ . '/CmsContact.class.php';

/** Structured request, delivered through the same guarded transport as the contact form. */
class CmsIntake extends CmsContact
{
    public const KINDS = ['awaria'=>'Awaria lub pilna naprawa', 'remont'=>'Remont lub wykończenie', 'biuro'=>'Biuro lub lokal firmy'];
    public const URGENCIES = ['pilne'=>'Jak najszybciej', 'dni'=>'W ciągu kilku dni', 'termin'=>'Termin do uzgodnienia'];
    public array $answers = ['kind'=>'', 'topic'=>[], 'other'=>'', 'urgency'=>'', 'note'=>''];
    public array $topics;

    public function __construct(array $services, string $sender = '')
    {
        parent::__construct('intake', $sender);
        $this->successNotice = 'Dziękujemy za zgłoszenie. Wiadomość została wysłana. Skontaktujemy się z Tobą, aby ustalić szczegóły i możliwy termin.';
        $offices = array_values(array_filter($services, fn($service) => str_contains((string) $service['url'], 'biur')));
        $homes = array_values(array_filter($services, fn($service) => !str_contains((string) $service['url'], 'biur')));
        $this->topics = [
            'awaria'=>['Przeciek lub hydraulika', 'Okno lub drzwi', 'Glazura lub podłoga', 'Tynk, ściana lub mur'],
            'remont'=>array_column($homes ?: $services, 'title'),
            'biuro'=>array_values(array_unique(array_merge(['Remont biura'], array_column($offices, 'title')))),
        ];
    }

    public function submit(array $input, string $recipient, string $path): bool
    {
        foreach (['kind'=>20, 'other'=>120, 'urgency'=>20, 'note'=>800] as $key=>$limit) {
            $value = $input[$key] ?? '';
            if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $limit || preg_match($key === 'note' ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/', $value)) {
                $this->errors[$key] = 'Podaj poprawną wartość pola.';
            } else { $this->answers[$key] = trim($value); }
        }
        $kind = $this->answers['kind'];
        if (!isset(self::KINDS[$kind])) { $this->errors['kind'] = 'Wybierz rodzaj zgłoszenia.'; }
        $topics = $input['topic'] ?? [];
        $allowed = array_merge($this->topics[$kind] ?? [], ['Inne']);
        if (!is_array($topics) || !$topics || count($topics) > count($allowed)) {
            $this->errors['topic'] = 'Zaznacz, czego dotyczy zgłoszenie.';
        } else {
            foreach ($topics as $topic) {
                if (!is_string($topic) || !in_array($topic, $allowed, true)) { $this->errors['topic'] = 'Wybierz zakres z listy.'; }
                else { $this->answers['topic'][] = $topic; }
            }
            $this->answers['topic'] = array_values(array_unique($this->answers['topic']));
        }
        if (in_array('Inne', $this->answers['topic'], true) && $this->answers['other'] === '') { $this->errors['other'] = 'Opisz zakres w polu Inne.'; }
        if (!isset(self::URGENCIES[$this->answers['urgency']])) { $this->errors['urgency'] = 'Wybierz pilność zgłoszenia.'; }
        $phone = is_string($input['phone'] ?? null) ? trim($input['phone']) : '';
        $digits = preg_replace('/\D/', '', $phone);
        if (!preg_match('/\A\+?[\d\s()-]+\z/D', $phone) || strlen($digits) < 9 || strlen($digits) > 15) { $this->errors['phone'] = 'Podaj poprawny numer telefonu do kontaktu.'; }
        if (!is_string($input['place'] ?? null) || trim($input['place']) === '') { $this->errors['place'] = 'Podaj miejscowość.'; }
        $labels = array_map(fn($topic) => $topic === 'Inne' ? 'Inne: ' . $this->answers['other'] : $topic, $this->answers['topic']);
        // Ignore any client-supplied message: only validated answers compose the delivered body.
        $input['message'] = 'Rodzaj zgłoszenia: ' . (self::KINDS[$kind] ?? '') . "\nZakres: " . implode(', ', $labels)
            . "\nPilność: " . (self::URGENCIES[$this->answers['urgency']] ?? '') . "\nOpis: " . $this->answers['note'];
        // Refresh keeps bounded answers without flagging incomplete steps. Parent still verifies CSRF.
        if (($input['contact_action'] ?? '') === 'refresh') { $this->errors = []; }
        return parent::submit($input, $recipient, $path);
    }
}

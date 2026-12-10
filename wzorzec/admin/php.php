<?php
// Retired diagnostic endpoint; runtime information belongs in server logs.
http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo 'Nie znaleziono strony.';

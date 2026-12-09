<?php
namespace App\Services;

class HelperService {
    public function createADriverCode(): string
    {
        // Sukuriame unikalų kodą naudodami uniqid ir atsitiktinius skaičius
        $code = strtoupper(substr(uniqid('DRV', true), -6)); // Paima paskutinius 6 simbolius
        return $code;
    }
}

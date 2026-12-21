<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Lang;

class SecureString implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $attributeName = Lang::has("validation.attributes.{$attribute}")
            ? __('validation.attributes.' . $attribute)
            : $attribute;

        if (! is_string($value)) {
            $fail("Le champ {$attributeName} doit être une chaîne de caractères.");
            return;
        }

        $value = trim($value);

        // 1. Protection XSS (en complément de la liste blanche ci-dessous)
        if (preg_match('/<\s*\/?\s*(script|iframe|object|embed)|javascript\s*:|data\s*:text\/html|on\w+\s*=/i', $value)) {
            $fail("Le champ {$attributeName} contient du code ou des scripts non autorisés.");
            return;
        }

        // 2. Liste blanche Unicode :
        //    lettres (avec accents), marques, chiffres, espaces, sauts de ligne,
        //    ponctuation courante, apostrophes et guillemets typographiques
        $pattern = '/^[\p{L}\p{M}\p{N}\p{Zs}\r\n\t'
            . '\-._;:!,?@()\/%&+#°'
            . '\'"’‘“”«»'
            . ']+$/uD';

        $result = preg_match($pattern, $value);

        if ($result === 0) {
            $fail("Le champ {$attributeName} contient des caractères spéciaux non autorisés.");
        } elseif ($result === false) {
            // Erreur PCRE, typiquement un UTF-8 invalide
            $fail("Le champ {$attributeName} contient un encodage invalide.");
        }
    }
}

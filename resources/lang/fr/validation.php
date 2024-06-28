<?php

return [
    'accepted' => 'Le champ :attribute doit etre accepte.',
    'active_url' => "Le champ :attribute n'est pas une URL valide.",
    'after' => 'Le champ :attribute doit etre une date posterieure au :date.',
    'after_or_equal' => 'Le champ :attribute doit etre une date posterieure ou egale au :date.',
    'alpha' => 'Le champ :attribute doit seulement contenir des lettres.',
    'alpha_dash' => 'Le champ :attribute doit seulement contenir des lettres, des chiffres et des tirets.',
    'alpha_num' => 'Le champ :attribute doit seulement contenir des lettres et des chiffres.',
    'array' => 'Le champ :attribute doit etre un tableau.',
    'before' => 'Le champ :attribute doit etre une date anterieure au :date.',
    'before_or_equal' => 'Le champ :attribute doit etre une date anterieure ou egale au :date.',
    'between' => [
        'numeric' => 'La valeur de :attribute doit etre comprise entre :min et :max.',
        'file' => 'Le fichier :attribute doit avoir une taille entre :min et :max kilo-octets.',
        'string' => 'Le texte :attribute doit avoir entre :min et :max caracteres.',
        'array' => 'Le tableau :attribute doit avoir entre :min et :max elements.',
    ],
    'boolean' => 'Le champ :attribute doit etre vrai ou faux.',
    'confirmed' => 'Le champ de confirmation :attribute ne correspond pas.',
    'date' => "Le champ :attribute n'est pas une date valide.",
    'date_equals' => 'Le champ :attribute doit etre une date egale a :date.',
    'date_format' => 'Le champ :attribute ne correspond pas au format :format.',
    'different' => 'Les champs :attribute et :other doivent etre differents.',
    'digits' => 'Le champ :attribute doit avoir :digits chiffres.',
    'digits_between' => 'Le champ :attribute doit avoir entre :min et :max chiffres.',
    'dimensions' => 'La taille de l’image :attribute n’est pas conforme.',
    'distinct' => 'Le champ :attribute a une valeur en double.',
    'email' => 'Le champ :attribute doit etre une adresse email valide.',
    'ends_with' => 'Le champ :attribute doit se terminer par une des valeurs suivantes : :values',
    'exists' => 'Le champ :attribute selectionne est invalide.',
    'file' => 'Le champ :attribute doit etre un fichier.',
    'filled' => 'Le champ :attribute doit avoir une valeur.',
    'gt' => [
        'numeric' => 'La valeur de :attribute doit etre superieure a :value.',
        'file' => 'La taille du fichier de :attribute doit etre superieure a :value kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir plus de :value caracteres.',
        'array' => 'Le tableau :attribute doit avoir plus de :value elements.',
    ],
    'gte' => [
        'numeric' => 'La valeur de :attribute doit etre superieure ou egale a :value.',
        'file' => 'La taille du fichier de :attribute doit etre superieure ou egale a :value kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir au moins :value caracteres.',
        'array' => 'Le tableau :attribute doit avoir au moins :value elements.',
    ],
    'image' => 'Le champ :attribute doit etre une image.',
    'in' => 'Le champ :attribute est invalide.',
    'in_array' => 'Le champ :attribute n’existe pas dans :other.',
    'integer' => 'Le champ :attribute doit etre un entier.',
    'ip' => 'Le champ :attribute doit etre une adresse IP valide.',
    'ipv4' => 'Le champ :attribute doit etre une adresse IPv4 valide.',
    'ipv6' => 'Le champ :attribute doit etre une adresse IPv6 valide.',
    'json' => 'Le champ :attribute doit etre un document JSON valide.',
    'lt' => [
        'numeric' => 'La valeur de :attribute doit etre inferieure a :value.',
        'file' => 'La taille du fichier de :attribute doit etre inferieure a :value kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir moins de :value caracteres.',
        'array' => 'Le tableau :attribute doit avoir moins de :value elements.',
    ],
    'lte' => [
        'numeric' => 'La valeur de :attribute doit etre inferieure ou egale a :value.',
        'file' => 'La taille du fichier de :attribute doit etre inferieure ou egale a :value kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir au plus :value caracteres.',
        'array' => 'Le tableau :attribute doit avoir au plus :value elements.',
    ],
    'max' => [
        'numeric' => 'La valeur de :attribute ne peut etre superieure a :max.',
        'file' => 'La taille du fichier de :attribute ne peut pas depasser :max kilo-octets.',
        'string' => 'Le texte de :attribute ne peut contenir plus de :max caracteres.',
        'array' => 'Le tableau :attribute ne peut avoir plus de :max elements.',
    ],
    'mimes' => 'Le champ :attribute doit etre un fichier de type : :values.',
    'mimetypes' => 'Le champ :attribute doit etre un fichier de type : :values.',
    'min' => [
        'numeric' => 'La valeur de :attribute doit etre superieure ou egale a :min.',
        'file' => 'La taille du fichier de :attribute doit etre superieure a :min kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir au moins :min caracteres.',
        'array' => 'Le tableau :attribute doit avoir au moins :min elements.',
    ],
    'not_in' => 'Le champ :attribute selectionne n’est pas valide.',
    'not_regex' => 'Le format du champ :attribute n’est pas valide.',
    'numeric' => 'Le champ :attribute doit etre un nombre.',
    'password' => 'Le mot de passe est incorrect.',
    'present' => 'Le champ :attribute doit etre present.',
    'regex' => 'Le format du champ :attribute n’est pas valide.',
    'required' => 'Le champ :attribute est obligatoire.',
    'required_if' => 'Le champ :attribute est obligatoire quand :other est :value.',
    'required_unless' => 'Le champ :attribute est obligatoire sauf si :other est :values.',
    'required_with' => 'Le champ :attribute est obligatoire quand :values est present.',
    'required_with_all' => 'Le champ :attribute est obligatoire quand :values sont presents.',
    'required_without' => 'Le champ :attribute est obligatoire quand :values n’est pas present.',
    'required_without_all' => 'Le champ :attribute est obligatoire quand aucun de :values n’est present.',
    'same' => 'Les champs :attribute et :other doivent etre identiques.',
    'size' => [
        'numeric' => 'La valeur de :attribute doit etre :size.',
        'file' => 'La taille du fichier de :attribute doit etre de :size kilo-octets.',
        'string' => 'Le texte de :attribute doit contenir :size caracteres.',
        'array' => 'Le tableau :attribute doit contenir :size elements.',
    ],
    'starts_with' => 'Le champ :attribute doit commencer par une des valeurs suivantes : :values',
    'string' => 'Le champ :attribute doit etre une chaîne de caracteres.',
    'timezone' => 'Le champ :attribute doit etre un fuseau horaire valide.',
    'unique' => 'La valeur du champ :attribute est deja utilisee.',
    'uploaded' => 'Le fichier du champ :attribute n’a pu etre televerse.',
    'url' => 'Le format de l\'URL de :attribute n’est pas valide.',
    'uuid' => 'Le champ :attribute doit etre un UUID valide.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'nom' => [
            'required' => 'Le champ nom est obligatoire.',
        ],
        // Ajoutez plus de messages personnalises ici
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [],
];

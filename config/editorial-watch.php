<?php

return [
    'provider' => env('EDITORIAL_WATCH_PROVIDER', 'openai'),
    'model' => env('OPENAI_EDITORIAL_MODEL', 'gpt-6.2-astra'),
    'timeout' => (int) env('OPENAI_EDITORIAL_TIMEOUT', 90),
    'max_searches' => (int) env('OPENAI_EDITORIAL_MAX_SEARCHES', 4),
    'max_output_tokens' => (int) env('OPENAI_EDITORIAL_MAX_OUTPUT_TOKENS', 2000),
    'default_max_cost' => (float) env('OPENAI_EDITORIAL_MAX_COST', 1),
    'prompt_version' => 'editorial-watch-v1',
    'report_directory' => 'editorial-watch',
    // Reference price is versioned here so a historical report remains
    // reproducible. It is an estimate, not the provider invoice.
    'pricing' => [
        'reference_url' => 'https://developers.openai.com/api/docs/pricing',
        'consulted_on' => '2026-12-11',
        'input_per_million_usd' => 8.00,
        'cached_input_per_million_usd' => 0.40,
        'output_per_million_usd' => 40.00,
        'web_search_call_usd' => 0.01,
    ],
    'source_families' => [
        'video_news' => ['YouTube', 'Dailymotion', 'CNEWS', 'BFMTV', 'LCI', 'TF1 Info', 'franceinfo', 'France 24', 'Arte', 'Public Sénat'],
        'radio_podcast' => ['Europe 1', 'RMC', 'RTL', 'France Inter', 'France Culture', 'Radio France', 'Sud Radio', 'Beur FM'],
        'social' => ['X/Twitter', 'TikTok', 'Instagram', 'Facebook', 'Threads', 'LinkedIn'],
        'halal_certification' => ['AVS', 'Achahada', 'ARGML', 'Halal Réunion / CSHR', 'enseignes et marques officielles'],
        'primary_institutions' => ['Légifrance', 'Service-Public.fr', 'Assemblée nationale', 'Sénat', 'ministères', 'INSEE', 'RappelConso', 'préfectures', 'municipalités'],
    ],
    // A domain in this list is a useful signal, never proof by itself.
    'primary_domains' => ['legifrance.gouv.fr', 'service-public.fr', 'assemblee-nationale.fr', 'senat.fr', 'insee.fr', 'rappel.conso.gouv.fr', 'rappelconso.gouv.fr', 'gouv.fr'],
];

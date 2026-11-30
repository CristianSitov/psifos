<?php

// What exists comes from here; what is said about the project publicly lives in the CMS, keyed by slug.
return [
    'slug' => 'elections',
    'title' => 'Elections',
    'entry' => '/prezidentiale2025',
    'public' => true,
    'provider' => App\Projects\Elections\ElectionsServiceProvider::class,
];

<?php

return [
    'admin' => [
        'name'     => env('ADMIN_NAME', 'Clinic Admin'),
        'email'    => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Optional login for Google Play's app reviewers. Remove the variables
    // (and delete the user) once the app is approved.
    'reviewer' => [
        'name'     => env('REVIEWER_NAME', 'Play Store Reviewer'),
        'email'    => env('REVIEWER_EMAIL'),
        'password' => env('REVIEWER_PASSWORD'),
    ],
];

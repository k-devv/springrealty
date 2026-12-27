<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image storage
    |--------------------------------------------------------------------------
    |
    | Every uploaded image lives on one disk, under public/images. The database
    | stores a relative path beginning with "images/". External http(s) URLs are
    | tolerated only for legacy records; new uploads always use this contract.
    |
    */

    'disk' => 'images',

    'entities' => [
        'developments' => ['roles' => ['card', 'hero', 'image', 'gallery']],
        'properties' => ['roles' => ['cover', 'image', 'gallery']],
    ],

    'max_kb' => 5120,

    'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'],

    'random_length' => 8,

    'slug_max_length' => 60,
];

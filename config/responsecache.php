<?php


return [
    'enabled' => env('RESPONSE_CACHE_ENABLED', true),

    'cache_lifetime_in_seconds' => 7200, // ✅ Change as needed (10 mins)

    'add_cache_time_header' => true,    // ✅ Adds X-Response-Cache header

    'cache_store' => env('RESPONSE_CACHE_DRIVER', 'file'),

    'cache_tags' => [],

    'cache_profile' => \Spatie\ResponseCache\CacheProfiles\CacheAllSuccessfulGetRequests::class,

    'hasher' => \Spatie\ResponseCache\Hasher\DefaultHasher::class,

    'serializer' => \Spatie\ResponseCache\Serializers\DefaultSerializer::class,
];


<?php

use App\Services\SanaeiService;

it('exposes an explicit Sanaei service provider', function () {
    expect(is_a(new SanaeiService('https://example.test', 'user', 'pass'), SanaeiService::class))->toBeTrue();
});

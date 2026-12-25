<?php

use App\Support\Geo;

test('distanceKm calculates the distance between two points', function () {
    expect(Geo::distanceKm(33.5, 36.3, 33.5, 36.3))->toBe(0.0);

    expect(Geo::distanceKm(0, 0, 0, 1))->toEqualWithDelta(111.19, 0.01);

    $aToB = Geo::distanceKm(33.5138, 36.2765, 33.5300, 36.3000);
    $bToA = Geo::distanceKm(33.5300, 36.3000, 33.5138, 36.2765);
    expect($aToB)->toEqualWithDelta($bToA, 0.000001);
});

test('label formats the distance and approximate rounds the coordinates', function () {
    expect(Geo::label(0.8))->toBe('800 متر');
    expect(Geo::label(1.24))->toBe('1.2 كم');
    expect(Geo::label(3.0))->toBe('3 كم');
    expect(Geo::label(0.01))->toBe('50 متر');
    expect(Geo::label(null))->toBe('');

    expect(Geo::approximate(33.51234))->toBe(33.512);
    expect(Geo::approximate(null))->toBeNull();
});

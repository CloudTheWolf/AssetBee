<?php

use App\Support\SimplePdf;

test('it renders a single empty page when there are no lines', function () {
    $pdf = (new SimplePdf)->fromLines([]);

    expect($pdf)->toContain('/Count 1 >>');
});

test('it starts a new page after 46 wrapped lines', function () {
    $lines = array_map(fn (int $number): string => "Line {$number}", range(1, 46));

    expect((new SimplePdf)->fromLines($lines))->toContain('/Count 1 >>')
        ->and((new SimplePdf)->fromLines([...$lines, 'Line 47']))->toContain('/Count 2 >>');
});

test('it counts wrapped lines towards the page limit', function () {
    $lines = array_fill(0, 23, str_repeat('word ', 30));

    expect((new SimplePdf)->fromLines($lines))->toContain('/Count 1 >>')
        ->and((new SimplePdf)->fromLines([...$lines, 'Extra line']))->toContain('/Count 2 >>');
});

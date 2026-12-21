<?php

test('returns a successful response', function () {
    $response = $this->get(route('pre-dashboard'));

    $response->assertStatus(200);
});
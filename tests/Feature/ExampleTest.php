<?php

test('returns a successful response', function () {
    // The public home page is at /
    $response = $this->get('/');

    $response->assertStatus(200);
});
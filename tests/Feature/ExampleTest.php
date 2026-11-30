<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('names no framework or PHP version on the home page', function () {
    $this->get('/')->assertDontSee('Laravel v')->assertDontSee('PHP v');
});

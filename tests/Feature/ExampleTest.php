<?php

test('the home page redirects to the events list', function () {
    $response = $this->get('/');

    $response->assertRedirect('/events');
});

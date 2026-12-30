<?php

test('home redirects to the quantum library', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('quantum-topics.index'));
});

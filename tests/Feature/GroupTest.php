<?php

test('test of bij de groups page kan komen', function () {
    $response = $this->get('/');

    $response->assertStatus(302);
});


test('test of bij de groups create page kan komen', function () {
    $response = $this->get('/group/create');

    $response->assertStatus(302);
});

test('test of bij de groups edit page kan komen', function () {
    $response = $this->get('/group/{id}/edit');

    $response->assertStatus(302);
});
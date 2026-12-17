<?php

test('home redirects to dashboard', function () {
    $response = $this->get('/');
    $response->assertRedirect(route('dashboard'));
});

test('login page is accessible', function () {
    $response = $this->get('/connexion');
    $response->assertStatus(200);
});

test('guest cannot access dashboard', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect(route('login'));
});
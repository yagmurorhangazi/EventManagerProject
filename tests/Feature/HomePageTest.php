<?php

it('shows the home page in Turkish', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('lang="tr"', escape: false)
        ->assertSee(__('home.title'));
});

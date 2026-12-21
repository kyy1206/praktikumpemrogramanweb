<?php

test('halaman utama diarahkan ke daftar buku', function () {
    $this->get('/')->assertRedirect('/buku');
});

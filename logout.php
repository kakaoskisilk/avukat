<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::logout();
flash('success', 'Güvenli çıkış yapıldı.');
redirect('/login.php');

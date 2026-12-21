<?php
// Pintu masuk halaman yang dilindungi (dipakai oleh .htaccess di Apache/XAMPP;
// server bawaan PHP memanggilnya lewat router.php).
require_once __DIR__ . '/src/halaman.php';

sajikanHalamanDilindungi((string) ($_GET['h'] ?? ''));

<?php
session_start();

// 1. Hapus semua data session yang tersimpan
session_unset();

// 2. Hancurkan/matikan session sistem
session_destroy();

// 3. Tendang balik user ke halaman utama (landing page) atau halaman login
header("Location: ../landingpage/index.php");
exit;
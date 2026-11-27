<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
function footer_text(): string {
    return '© Copyright by 24552011362_Arifin Hidayat | MAHASISWA_KELAS: TIF RP 24E CNS';
}

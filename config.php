<?php
declare(strict_types=1);

// Dados do MySQL criados no cPanel. Não publique este arquivo.
const DB_HOST = 'localhost';
const DB_NAME = 'csm_calendario';
const DB_USER = 'usuario_do_banco';
const DB_PASS = 'senha_do_banco';
const SETUP_KEY = '';   // só para criar usuários; deixe '' depois

date_default_timezone_set('America/Fortaleza');
ini_set('display_errors', '0');

require __DIR__ . '/includes/app.php';

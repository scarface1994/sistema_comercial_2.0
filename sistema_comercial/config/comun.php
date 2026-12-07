<?php
declare(strict_types=1);
require_once __DIR__.'/database.php';
require_once __DIR__.'/../includes/auth.php';
exigir_login();
function obtener_productos_activos(PDO $pdo): array { return $pdo->query("SELECT id,nombre,precio,existencia,unidad_medida FROM productos WHERE estado=1 ORDER BY nombre")->fetchAll(); }
function numero_post(string $campo): ?float { $v=$_POST[$campo]??null; return (is_string($v)&&trim($v)!==''&&is_numeric($v))?(float)$v:null; }

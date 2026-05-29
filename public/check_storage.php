<?php
// Script de diagnóstico - BORRAR DESPUÉS DE USAR
echo '<pre>';

$publicStorage = __DIR__ . '/storage';
$elaborations  = __DIR__ . '/storage/elaborations';

echo "=== DIAGNÓSTICO DE STORAGE ===\n\n";

echo "1. ¿Existe public/storage/?\n";
echo is_dir($publicStorage) ? "   ✅ SÍ existe\n" : "   ❌ NO existe\n";

echo "\n2. ¿Es un enlace simbólico?\n";
echo is_link($publicStorage) ? "   ✅ SÍ es symlink\n" : "   ℹ️  NO es symlink (carpeta real)\n";

echo "\n3. ¿Existe public/storage/elaborations/?\n";
echo is_dir($elaborations) ? "   ✅ SÍ existe\n" : "   ❌ NO existe\n";

echo "\n4. ¿Tiene permisos de escritura?\n";
echo is_writable($publicStorage) ? "   ✅ SÍ tiene permisos\n" : "   ❌ NO tiene permisos de escritura\n";

echo "\n5. Archivos en elaborations:\n";
if (is_dir($elaborations)) {
    $files = scandir($elaborations);
    $files = array_diff($files, ['.', '..', '.gitkeep']);
    if (empty($files)) {
        echo "   (carpeta vacía)\n";
    } else {
        foreach ($files as $f) {
            echo "   - $f\n";
        }
    }
} else {
    echo "   (carpeta no existe)\n";
}

echo "\n6. APP_URL detectada:\n";
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
echo "   $protocol://$host\n";

echo "\n7. Ruta absoluta del proyecto:\n";
echo "   " . dirname(__DIR__) . "\n";

echo '</pre>';

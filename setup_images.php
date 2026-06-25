<?php
// Script para copiar imágenes a la carpeta pública

$source_dir = __DIR__ . '/resources/image';
$dest_dir = __DIR__ . '/public/images';

// Crear carpeta de destino si no existe
if (!is_dir($dest_dir)) {
    mkdir($dest_dir, 0755, true);
    echo "Carpeta creada: $dest_dir\n";
}

// Copiar todos los archivos de imagen
$files = scandir($source_dir);
foreach ($files as $file) {
    if ($file === '.' || $file === '..') {
        continue;
    }
    
    $source_file = $source_dir . '/' . $file;
    $dest_file = $dest_dir . '/' . $file;
    
    if (is_file($source_file)) {
        copy($source_file, $dest_file);
        echo "Copiado: $file\n";
    }
}

echo "\n✓ ¡Imágenes copiadas exitosamente a public/images/\n";
?>

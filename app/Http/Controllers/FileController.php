<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image'  => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'folder' => 'nullable|string'
        ]);

        try {
            $file = $request->file('image');

            // 1. Definir carpeta de destino
            $folderName = $request->input('folder', 'uploads');
            $slug = Str::slug($folderName);
            $folderName = str_replace('-', '_', $slug);
            $destinationPath = public_path($folderName);

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            // 2. Nomenclatura: nombre_archivo_time.ext
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanName = Str::slug($originalName);
            $extension = strtolower($file->getClientOriginalExtension());
            $fileName = $cleanName . '_' . time() . '.' . $extension;
            $fullPath = $destinationPath . '/' . $fileName;

            // 3. Redimensionar y Optimizar la imagen usando PHP Nativo (GD)
            $this->optimizarYGuardarImagen($file->getRealPath(), $fullPath, $extension, 1920, 85);

            $relativePath = $folderName . '/' . $fileName;

            return response()->json([
                'estadoflag'  => true,
                'mensaje'     => 'Imagen guardada y optimizada con éxito',
                'tipomensaje' => 'TMSGINF',
                'detalle'     => [
                    'ruta_relativa'  => $relativePath,
                    'url'            => asset($relativePath),
                    'nombre_archivo' => $fileName
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'estadoflag'  => false,
                'mensaje'     => 'Error al procesar la imagen: ' . $e->getMessage(),
                'tipomensaje' => 'TMSGERR',
                'detalle'     => null
            ], 500);
        }
    }

    /**
     * Función privada para comprimir y cambiar tamaño sin perder calidad visual.
     */
    private function optimizarYGuardarImagen($filePath, $destination, $extension, $maxAncho = 1920, $calidad = 85)
    {
        list($anchoOriginal, $altoOriginal) = getimagesize($filePath);

        // Calcular nuevas dimensiones manteniendo la proporción
        if ($anchoOriginal > $maxAncho) {
            $nuevoAncho = $maxAncho;
            $nuevoAlto = floor($altoOriginal * ($maxAncho / $anchoOriginal));
        } else {
            $nuevoAncho = $anchoOriginal;
            $nuevoAlto = $altoOriginal;
        }

        // Crear lienzo
        $lienzo = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

        // Cargar imagen según su tipo
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $origen = imagecreatefromjpeg($filePath);
                break;
            case 'png':
                $origen = imagecreatefrompng($filePath);
                // Preservar transparencia para PNG
                imagealphablending($lienzo, false);
                imagesavealpha($lienzo, true);
                break;
            case 'webp':
                $origen = imagecreatefromwebp($filePath);
                break;
            default:
                $origen = imagecreatefromstring(file_get_contents($filePath));
                break;
        }

        // Copiar y redimensionar con suavizado de calidad
        imagecopyresampled($lienzo, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $anchoOriginal, $altoOriginal);

        // Guardar la imagen comprimida
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($lienzo, $destination, $calidad);
                break;
            case 'png':
                // La calidad en PNG va de 0 a 9 (9 = máxima compresión)
                $calidadPng = (int) round((100 - $calidad) / 10);
                imagepng($lienzo, $destination, min(9, max(0, $calidadPng)));
                break;
            case 'webp':
                imagewebp($lienzo, $destination, $calidad);
                break;
        }

        // Liberar memoria
        imagedestroy($lienzo);
        imagedestroy($origen);
    }
}

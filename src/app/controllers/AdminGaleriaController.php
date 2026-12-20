<?php
require_once RAIZ . '/app/models/Galeria.php';

class AdminGaleriaController
{
    private const MB = 1048576;

    // Tipos permitidos: tipo real del archivo => [extensión, categoría, tamaño máximo]
    private const PERMITIDOS = [
        'image/jpeg' => ['jpg',  'foto',  5 * self::MB],
        'image/png'  => ['png',  'foto',  5 * self::MB],
        'image/webp' => ['webp', 'foto',  5 * self::MB],
        'video/mp4'  => ['mp4',  'video', 30 * self::MB],
    ];

    // Lista de trabajos publicados + formulario para subir
    public function index(): void
    {
        requerirAdmin();

        $aviso = $_SESSION['aviso'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['aviso'], $_SESSION['error']);

        vista('admin/galeria', [
            'trabajos' => Galeria::listar(),
            'aviso'    => $aviso,
            'error'    => $error,
        ]);
    }

    // Sube una foto o un video
    public function subir(): void
    {
        requerirAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir('admin_galeria');
        }

        $titulo  = trim($_POST['titulo'] ?? '');
        $archivo = $_FILES['archivo'] ?? null;

        if (mb_strlen($titulo) > 100) {
            $this->fallo('El título admite hasta 100 caracteres.');
        }
        if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            $this->fallo('Elige un archivo para subir.');
        }
        if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
            $this->fallo('El archivo es demasiado grande.');
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
            $this->fallo('No se pudo recibir el archivo. Inténtalo de nuevo.');
        }

        // Se detecta el tipo real mirando el contenido, no el nombre ni lo que declara el navegador
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($archivo['tmp_name']);

        if (!isset(self::PERMITIDOS[$mime])) {
            $this->fallo('Formato no permitido. Usa JPG, PNG, WebP o MP4.');
        }

        [$extension, $tipo, $maximo] = self::PERMITIDOS[$mime];

        if ($archivo['size'] > $maximo) {
            $this->fallo('El archivo supera el máximo de ' . ($maximo / self::MB) . ' MB para ese tipo.');
        }
        if ($tipo === 'foto' && @getimagesize($archivo['tmp_name']) === false) {
            $this->fallo('El archivo no es una imagen válida.');
        }

        // Nombre aleatorio: nunca se usa el nombre que trae el archivo
        $nombre  = bin2hex(random_bytes(16)) . '.' . $extension;
        $destino = $this->carpeta() . DIRECTORY_SEPARATOR . $nombre;

        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            $this->fallo('No se pudo guardar el archivo en el servidor.');
        }

        Galeria::crear($titulo, $tipo, $nombre);
        $_SESSION['aviso'] = $tipo === 'video' ? 'El video fue publicado.' : 'La foto fue publicada.';
        redirigir('admin_galeria');
    }

    // Quita un trabajo de la galería y borra su archivo
    public function eliminar(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $trabajo = Galeria::buscar((int) ($_POST['id'] ?? 0));

            if ($trabajo) {
                Galeria::eliminar((int) $trabajo['id']);

                $ruta = $this->carpeta() . DIRECTORY_SEPARATOR . basename($trabajo['archivo']);
                if (is_file($ruta)) {
                    unlink($ruta);
                }
                $_SESSION['aviso'] = 'El trabajo fue eliminado de la galería.';
            }
        }
        redirigir('admin_galeria');
    }

    private function carpeta(): string
    {
        return RAIZ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'galeria';
    }

    private function fallo(string $mensaje): void
    {
        $_SESSION['error'] = $mensaje;
        redirigir('admin_galeria');
    }
}
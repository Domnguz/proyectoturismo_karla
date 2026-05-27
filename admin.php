<?php
session_start();
require_once 'config.php';

// Credenciales de administrador (fijas para esta versión)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'turismo123');

$login_error = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');

    if ($usuario === ADMIN_USER && $clave === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    }

    $login_error = 'Usuario o contraseña incorrectos. Por favor intenta nuevamente.';
}

$logged_in = !empty($_SESSION['admin_logged_in']);
$stats = [
    'destinos'  => 0,
    'contactos' => 0,
];
$ultimos_contactos = [];
$ultimos_destinos  = [];

if ($logged_in) {
    $conn = conectar();

    // Si falta la columna de estado en contactos, la añadimos automáticamente.
    $estado_check = $conn->query("SHOW COLUMNS FROM contactos LIKE 'estado'");
    if ($estado_check && $estado_check->num_rows === 0) {
        $conn->query("ALTER TABLE contactos ADD COLUMN estado TINYINT(1) NOT NULL DEFAULT 1 AFTER mensaje");
    }

    // Helpers para subida de imágenes
    function safe_filename($name) {
        return preg_replace('/[^a-zA-Z0-9-_\.]/', '_', $name);
    }

    function handle_upload_image($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/gif' => '.gif'];
        if (!function_exists('finfo_open')) return false;
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!isset($allowed[$mime])) return false;
        if ($file['size'] > 3 * 1024 * 1024) return false; // 3 MB
        $ext = $allowed[$mime];
        try {
            $rand = bin2hex(random_bytes(6));
        } catch (Exception $e) {
            $rand = uniqid();
        }
        $base = time() . '_' . $rand;
        $filename = safe_filename($base) . $ext;
        $dest = 'uploads/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $dest;
        }
        return false;
    }

    // Manejo de acciones POST: add, edit, delete y mensajes
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'add_destino') {
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $ubicacion = trim($_POST['ubicacion'] ?? '');
            $precio = floatval($_POST['precio'] ?? 0);
            $duracion = trim($_POST['duracion'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $destacado = !empty($_POST['destacado']) ? 1 : 0;

            $imagen_path = '';
            if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $up = handle_upload_image($_FILES['imagen']);
                if ($up !== false) $imagen_path = $up;
            }
            if (!$imagen_path && !empty($_POST['imagen_url'])) $imagen_path = trim($_POST['imagen_url']);

            $stmt = $conn->prepare('INSERT INTO destinos (nombre, descripcion, ubicacion, precio, duracion, categoria, imagen, destacado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssdsssi', $nombre, $descripcion, $ubicacion, $precio, $duracion, $categoria, $imagen_path, $destacado);
            $stmt->execute();
            $stmt->close();

            header('Location: admin.php');
            exit;
        }

        if ($action === 'delete_destino' && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            $r = $conn->prepare('SELECT imagen FROM destinos WHERE id = ? LIMIT 1');
            $r->bind_param('i', $id);
            $r->execute();
            $res = $r->get_result();
            if ($row = $res->fetch_assoc()) {
                $img = $row['imagen'];
                if ($img && strpos($img, 'uploads/') === 0 && file_exists($img)) @unlink($img);
            }
            $r->close();

            $stmt = $conn->prepare('DELETE FROM destinos WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            header('Location: admin.php');
            exit;
        }

        if ($action === 'edit_destino' && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $ubicacion = trim($_POST['ubicacion'] ?? '');
            $precio = floatval($_POST['precio'] ?? 0);
            $duracion = trim($_POST['duracion'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $destacado = !empty($_POST['destacado']) ? 1 : 0;

            $old = $conn->prepare('SELECT imagen FROM destinos WHERE id = ? LIMIT 1');
            $old->bind_param('i', $id);
            $old->execute();
            $oldRes = $old->get_result();
            $oldImg = '';
            if ($rrow = $oldRes->fetch_assoc()) $oldImg = $rrow['imagen'];
            $old->close();

            $imagen_path = $oldImg;
            if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $up = handle_upload_image($_FILES['imagen']);
                if ($up !== false) {
                    if ($imagen_path && strpos($imagen_path, 'uploads/') === 0 && file_exists($imagen_path)) @unlink($imagen_path);
                    $imagen_path = $up;
                }
            }
            if (!$imagen_path && !empty($_POST['imagen_url'])) $imagen_path = trim($_POST['imagen_url']);

            $stmt = $conn->prepare('UPDATE destinos SET nombre=?, descripcion=?, ubicacion=?, precio=?, duracion=?, categoria=?, imagen=?, destacado=? WHERE id=?');
            $stmt->bind_param('sssdsssii', $nombre, $descripcion, $ubicacion, $precio, $duracion, $categoria, $imagen_path, $destacado, $id);
            $stmt->execute();
            $stmt->close();

            header('Location: admin.php');
            exit;
        }

        if ($action === 'delete_contacto' && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare('DELETE FROM contactos WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            header('Location: admin.php#admin-messages');
            exit;
        }

        if ($action === 'toggle_contacto' && !empty($_POST['id'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare('UPDATE contactos SET estado = 1 - estado WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            header('Location: admin.php#admin-messages');
            exit;
        }
    }

    // Consultas para estadísticas y últimos registros
    $result = $conn->query('SELECT COUNT(*) AS total FROM destinos');
    if ($result) {
        $row = $result->fetch_assoc();
        $stats['destinos'] = intval($row['total']);
        $result->free();
    }

    $result = $conn->query('SELECT COUNT(*) AS total FROM contactos');
    if ($result) {
        $row = $result->fetch_assoc();
        $stats['contactos'] = intval($row['total']);
        $result->free();
    }

    $result = $conn->query('SELECT id, nombre, email, telefono, mensaje, fecha, estado FROM contactos ORDER BY fecha DESC LIMIT 5');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $ultimos_contactos[] = $row;
        }
        $result->free();
    }

    $result = $conn->query('SELECT nombre, ubicacion, precio, categoria FROM destinos ORDER BY creado_en DESC LIMIT 5');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $ultimos_destinos[] = $row;
        }
        $result->free();
    }

    // Obtener todos los mensajes para administración
    $todos_contactos = [];
    $resContactoAll = $conn->query('SELECT id, nombre, email, telefono, mensaje, fecha, estado FROM contactos ORDER BY fecha DESC');
    if ($resContactoAll) {
        while ($r = $resContactoAll->fetch_assoc()) {
            $todos_contactos[] = $r;
        }
        $resContactoAll->free();
    }

    // Obtener todos los destinos para administración
    $todos_destinos = [];
    $resAll = $conn->query('SELECT * FROM destinos ORDER BY id DESC');
    if ($resAll) {
        while ($r = $resAll->fetch_assoc()) {
            $todos_destinos[] = $r;
        }
        $resAll->free();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador — PerúMágico</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="admin-logo">
            <a href="index.php">Perú<span>Mágico</span></a>
            <span>Panel de administrador</span>
        </div>
        <div class="admin-actions">
            <a href="index.php" class="btn-secondary">Ver sitio</a>
            <?php if ($logged_in): ?>
                <a href="admin.php?logout=1" class="btn-secondary">Cerrar sesión</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="admin-main">
        <?php if (!$logged_in): ?>
            <section class="admin-box admin-login">
                <h1>Ingreso de administrador</h1>
                <p>Accede al panel para revisar mensajes de contacto y destinos.</p>

                <?php if ($login_error): ?>
                    <div class="alerta alerta-err"><?= htmlspecialchars($login_error) ?></div>
                <?php endif; ?>

                <form method="POST" action="admin.php">
                    <div class="form-group">
                        <label for="usuario">Usuario</label>
                        <input type="text" id="usuario" name="usuario" placeholder="admin" required>
                    </div>
                    <div class="form-group">
                        <label for="clave">Contraseña</label>
                        <input type="password" id="clave" name="clave" placeholder="********" required>
                    </div>
                    <button type="submit" name="login" class="btn-submit">Ingresar</button>
                </form>
            </section>
        <?php else: ?>
            <section class="admin-box admin-overview">
                <div class="dashboard-header">
                    <div>
                        <h1>Dashboard de administrador</h1>
                        <p>Bienvenido al panel de control de PerúMágico. Aquí puedes ver el estado actual del sitio.</p>
                    </div>
                    <div class="dashboard-meta">
                        <span>Última actualización: <?= date('d/m/Y H:i') ?></span>
                    </div>
                </div>

                <div class="stats-grid">
                    <article class="stat-card">
                        <h2><?= $stats['destinos'] ?></h2>
                        <p>Destinos registrados</p>
                    </article>
                    <article class="stat-card">
                        <h2><?= $stats['contactos'] ?></h2>
                        <p>Mensajes recibidos</p>
                    </article>
                </div>

                <div class="tables-grid">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h3>Últimos mensajes</h3>
                            <span><?= count($ultimos_contactos) ?> registros</span>
                        </div>
                        <?php if ($ultimos_contactos): ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Teléfono</th>
                                        <th>Mensaje</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ultimos_contactos as $contacto): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($contacto['nombre']) ?></td>
                                            <td><?= htmlspecialchars($contacto['email']) ?></td>
                                            <td><?= htmlspecialchars($contacto['telefono'] ?: '-') ?></td>
                                            <td class="message-cell"><?= htmlspecialchars(mb_strlen($contacto['mensaje']) > 80 ? mb_substr($contacto['mensaje'], 0, 80) . '...' : $contacto['mensaje']) ?></td>
                                            <td><span class="status-pill <?= $contacto['estado'] ? 'active' : 'inactive' ?>"><?= $contacto['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                                            <td><?= date('d/m/Y H:i', strtotime($contacto['fecha'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="empty-state">No hay mensajes recientes.</p>
                        <?php endif; ?>
                    </div>

                    <div class="table-card">
                        <div class="table-card-header">
                            <h3>Últimos destinos</h3>
                            <span><?= count($ultimos_destinos) ?> registros</span>
                        </div>
                        <?php if ($ultimos_destinos): ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Destino</th>
                                        <th>Ubicación</th>
                                        <th>Precio</th>
                                        <th>Categoría</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ultimos_destinos as $destino): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($destino['nombre']) ?></td>
                                            <td><?= htmlspecialchars($destino['ubicacion']) ?></td>
                                            <td>S/ <?= number_format($destino['precio'], 2, ',', '.') ?></td>
                                            <td><?= htmlspecialchars($destino['categoria']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="empty-state">No hay destinos recientes.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>            <section id="admin-messages" class="admin-box admin-messages">
                <div class="manage-header">
                    <h3>Administrar mensajes</h3>
                    <p>Revisa los mensajes recibidos, mira el texto completo y marca cada mensaje como activo o inactivo.</p>
                </div>
                <div class="manage-list">
                    <?php if ($todos_contactos): ?>
                        <table class="destinos-admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Teléfono</th>
                                    <th>Mensaje</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($todos_contactos as $mensaje): ?>
                                    <tr>
                                        <td><?= intval($mensaje['id']) ?></td>
                                        <td><?= htmlspecialchars($mensaje['nombre']) ?></td>
                                        <td><?= htmlspecialchars($mensaje['email']) ?></td>
                                        <td><?= htmlspecialchars($mensaje['telefono'] ?: '-') ?></td>
                                        <td class="message-cell"><?= htmlspecialchars($mensaje['mensaje']) ?></td>
                                        <td><span class="status-pill <?= $mensaje['estado'] ? 'active' : 'inactive' ?>"><?= $mensaje['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                                        <td>
                                            <form method="POST" action="admin.php#admin-messages" style="display:inline">
                                                <input type="hidden" name="action" value="toggle_contacto">
                                                <input type="hidden" name="id" value="<?= intval($mensaje['id']) ?>">
                                                <button type="submit" class="btn-secondary"><?= $mensaje['estado'] ? 'Marcar inactivo' : 'Marcar activo' ?></button>
                                            </form>
                                            <form method="POST" action="admin.php#admin-messages" style="display:inline" onsubmit="return confirm('Eliminar mensaje?');">
                                                <input type="hidden" name="action" value="delete_contacto">
                                                <input type="hidden" name="id" value="<?= intval($mensaje['id']) ?>">
                                                <button class="btn-danger" type="submit">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="empty-state">No hay mensajes registrados.</p>
                    <?php endif; ?>
                </div>
            </section>            <section id="admin-manage" class="admin-box admin-manage">
                <div class="manage-header">
                    <h3>Administrar destinos</h3>
                    <p>Añade, edita o elimina destinos. Las imágenes pueden subirse o usar una URL externa.</p>
                </div>

                <?php
                $edit_id = intval($_GET['edit'] ?? 0);
                $edit_destino = null;
                if ($edit_id) {
                    foreach ($todos_destinos as $td) {
                        if (intval($td['id']) === $edit_id) { $edit_destino = $td; break; }
                    }
                }
                ?>

                <div class="manage-grid">
                    <div class="manage-form">
                        <form method="POST" action="admin.php" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="<?= $edit_destino ? 'edit_destino' : 'add_destino' ?>">
                            <?php if ($edit_destino): ?>
                                <input type="hidden" name="id" value="<?= intval($edit_destino['id']) ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input id="nombre" class="form-input" name="nombre" required value="<?= htmlspecialchars($edit_destino['nombre'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="descripcion">Descripción</label>
                                <textarea id="descripcion" class="form-input" name="descripcion" required><?= htmlspecialchars($edit_destino['descripcion'] ?? '') ?></textarea>
                            </div>
                            <div class="form-row-two">
                                <div class="form-group">
                                    <label for="ubicacion">Ubicación</label>
                                    <input id="ubicacion" class="form-input" name="ubicacion" required value="<?= htmlspecialchars($edit_destino['ubicacion'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label for="precio">Precio (S/)</label>
                                    <input id="precio" class="form-input" name="precio" type="number" step="0.01" required value="<?= htmlspecialchars($edit_destino['precio'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="form-row-two">
                                <div class="form-group">
                                    <label for="duracion">Duración</label>
                                    <input id="duracion" class="form-input" name="duracion" value="<?= htmlspecialchars($edit_destino['duracion'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label for="categoria">Categoría</label>
                                    <input id="categoria" class="form-input" name="categoria" value="<?= htmlspecialchars($edit_destino['categoria'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="imagen">Imagen (subir)</label>
                                <input id="imagen" class="form-input" type="file" name="imagen" accept="image/*">
                            </div>
                            <div class="form-group">
                                <label for="imagen_url">O usar URL de imagen</label>
                                <input id="imagen_url" class="form-input" name="imagen_url" value="<?= htmlspecialchars($edit_destino['imagen'] ?? '') ?>">
                            </div>
                            <?php if (!empty($edit_destino['imagen'])): ?>
                            <div class="form-group">
                                <label>Imagen actual</label>
                                <div class="current-image-preview">
                                    <img src="<?= htmlspecialchars($edit_destino['imagen']) ?>" alt="Imagen actual" />
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="form-group">
                                <label class="checkbox-inline"><input type="checkbox" name="destacado" <?= (!empty($edit_destino['destacado']) ? 'checked' : '') ?>> Destacado</label>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn-submit"><?= $edit_destino ? 'Guardar cambios' : 'Agregar destino' ?></button>
                                <?php if ($edit_destino): ?>
                                    <a class="btn-secondary" href="admin.php">Cancelar</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <div class="manage-list">
                        <h4>Destinos existentes (<?= count($todos_destinos) ?>)</h4>
                        <?php if ($todos_destinos): ?>
                            <table class="destinos-admin-table">
                                <thead>
                                    <tr><th>ID</th><th>Nombre</th><th>Ubicación</th><th>Precio</th><th>Acciones</th></tr>
                                </thead>
                                <tbody>
                                <?php foreach ($todos_destinos as $td): ?>
                                    <tr>
                                        <td><?= intval($td['id']) ?></td>
                                        <td><?= htmlspecialchars($td['nombre']) ?></td>
                                        <td><?= htmlspecialchars($td['ubicacion']) ?></td>
                                        <td>S/ <?= number_format($td['precio'], 2) ?></td>
                                        <td>
                                            <a class="btn-secondary" href="admin.php?edit=<?= intval($td['id']) ?>#admin-manage">Editar</a>
                                            <form method="POST" action="admin.php" style="display:inline" onsubmit="return confirm('Eliminar destino?');">
                                                <input type="hidden" name="action" value="delete_destino">
                                                <input type="hidden" name="id" value="<?= intval($td['id']) ?>">
                                                <button class="btn-danger" type="submit">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="empty-state">No hay destinos registrados.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>

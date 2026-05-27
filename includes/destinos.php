<?php
// Obtener todos los destinos desde la base de datos
$conn = conectar();
$sql = "SELECT * FROM destinos ORDER BY destacado DESC, id ASC";
$destinos = $conn->query($sql);
$conn->close();
?>

<!-- ===== DESTINOS ===== -->
<section id="destinos" class="section-destinos">
    <div class="destinos-header">
        <p class="section-label">✦ Nuestros Destinos</p>
        <h2 class="section-title">Lugares que te <em>dejarán sin aliento</em></h2>
        <p class="section-sub">Cada destino es una experiencia cuidadosamente diseñada para que vivas el Perú auténtico.</p>
    </div>

    <div class="cards-grid">
        <?php while ($d = $destinos->fetch_assoc()): ?>
        <div class="card">
                <div class="card-img">
                    <?php
                    $img = trim($d['imagen'] ?? '');
                    // Si no hay imagen o la imagen local no existe, usar placeholder
                    if (!$img) {
                        $img_src = 'https://via.placeholder.com/800x600?text=Sin+imagen';
                    } else {
                        if (strpos($img, 'http') === 0) {
                            $img_src = $img;
                        } elseif (strpos($img, 'uploads/') === 0) {
                            // verificar existencia en servidor
                            $local_path = __DIR__ . '/../' . $img;
                            if (file_exists($local_path)) {
                                $img_src = $img;
                            } else {
                                $img_src = 'https://via.placeholder.com/800x600?text=Sin+imagen';
                            }
                        } else {
                            $img_src = $img;
                        }
                    }
                    ?>
                    <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($d['nombre']) ?>" loading="lazy">
                <span class="card-badge"><?= htmlspecialchars($d['categoria']) ?></span>
                <?php if ($d['destacado']): ?>
                    <span class="card-badge destacado">⭐ Destacado</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h3><?= htmlspecialchars($d['nombre']) ?></h3>
                <p><?= htmlspecialchars($d['descripcion']) ?></p>
            </div>
            <div class="card-footer">
                <div class="card-meta">
                    <span class="precio">S/ <?= number_format($d['precio'], 2) ?></span>
                    <span class="info-dato">⏱ <?= htmlspecialchars($d['duracion']) ?></span>
                    <span class="info-dato">📍 <?= htmlspecialchars($d['ubicacion']) ?></span>
                </div>
                <a href="#contacto" class="btn-card">Reservar</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

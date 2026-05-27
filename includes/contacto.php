<?php
// ===== PROCESAR FORMULARIO DE CONTACTO =====
$alerta_ok  = '';
$alerta_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_contacto'])) {
    $nombre   = trim(htmlspecialchars($_POST['nombre']   ?? ''));
    $email    = trim(htmlspecialchars($_POST['email']    ?? ''));
    $telefono = trim(htmlspecialchars($_POST['telefono'] ?? ''));
    $mensaje  = trim(htmlspecialchars($_POST['mensaje']  ?? ''));

    if ($nombre && $email && $mensaje && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $conn = conectar();
        $stmt = $conn->prepare(
            "INSERT INTO contactos (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);

        if ($stmt->execute()) {
            $alerta_ok = "¡Gracias, <strong>$nombre</strong>! Tu mensaje fue enviado. Te contactaremos pronto.";
        } else {
            $alerta_err = "Hubo un error al enviar. Por favor intenta nuevamente.";
        }
        $stmt->close();
        $conn->close();
    } else {
        $alerta_err = "Por favor completa todos los campos correctamente.";
    }
}
?>

<!-- ===== CONTACTO ===== -->
<section id="contacto" class="section-contacto">
    <div class="contacto-inner">

        <!-- Info -->
        <div class="contacto-info">
            <p class="section-label">✦ Reservas & Consultas</p>
            <h2 class="section-title">Tu aventura empieza<br>con un <em>mensaje</em></h2>
            <p class="section-sub">Nuestro equipo responde en menos de 24 horas. Estamos listos para crear tu viaje ideal.</p>

            <div class="info-items">
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-text">
                        <strong>Oficina principal</strong>
                        <span>Lima, Perú — Miraflores</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-text">
                        <strong>Teléfono</strong>
                        <span>+51 999 888 777</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-text">
                        <strong>Correo electrónico</strong>
                        <span>hola@perumagico.pe</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="form-card">
            <h3>Envíanos un mensaje</h3>

            <?php if ($alerta_ok): ?>
                <div class="alerta alerta-ok">✅ <?= $alerta_ok ?></div>
            <?php endif; ?>
            <?php if ($alerta_err): ?>
                <div class="alerta alerta-err">⚠️ <?= $alerta_err ?></div>
            <?php endif; ?>

            <form method="POST" action="#contacto">
                <input type="hidden" name="form_contacto" value="1">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="+51 999 000 000">
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
                </div>
                <div class="form-group">
                    <label for="mensaje">¿A qué destino quieres viajar?</label>
                    <textarea id="mensaje" name="mensaje" placeholder="Cuéntanos tu sueño de viaje..." required></textarea>
                </div>
                <button type="submit" name="enviar_contacto" class="btn-submit">
                    Enviar mensaje →
                </button>
            </form>
        </div>

    </div>
</section>

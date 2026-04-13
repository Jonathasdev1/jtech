<?php
require_once __DIR__ . '/session.php';
start_secure_session();

$usuarioNav = $_SESSION['usuario'] ?? '';
$perfilNav = $_SESSION['perfil'] ?? 'usuario';
?>
<!-- DESTAQUE: barra de navegacao reutilizavel para padronizar as telas. -->
<div class="w3-bar" style="background: rgba(7,18,46,0.92); border-bottom: 1px solid rgba(255,255,255,0.15);">
    <a class="w3-bar-item w3-button" style="color:#fff;" href="index.php">Inicio</a>
    <a class="w3-bar-item w3-button" style="color:#fff;" href="visitante.php">Visitante</a>
    <a class="w3-bar-item w3-button" style="color:#fff;" href="frontend.php">Login</a>
    <a class="w3-bar-item w3-button" style="color:#fff;" href="cad_vis_user.php">Cadastrar-se</a>

    <?php if ($usuarioNav !== ''): ?>
        <?php if ($perfilNav === 'admin'): ?>
            <a class="w3-bar-item w3-button" style="color:#aef021;" href="painel_admin.php">Painel Admin</a>
        <?php endif; ?>
        <a class="w3-bar-item w3-button w3-right" style="color:#fff;" href="logout.php">Sair</a>
    <?php endif; ?>
</div>

<?php
require_once 'includes/session.php';

require_authenticated_user();

include 'cabecalho.php';
?>

<style>
	/* Centraliza a mensagem principal na tela. */
	.boas-vindas-area {
		min-height: 70vh;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 32px 20px;
	}

	/* Caixa visual da mensagem de boas-vindas. */
	.boas-vindas-box {
		width: 100%;
		max-width: 780px;
		padding: 40px 28px;
		border-radius: 24px;
		background: linear-gradient(135deg, #0f8c80, #10214e);
		box-shadow: 0 18px 36px rgba(0, 0, 0, 0.22);
		text-align: center;
		color: #ffffff;
	}

	/* Destaca o nome do usuario. */
	.boas-vindas-nome {
		margin: 0 0 16px;
		font-size: clamp(2.6rem, 8vw, 4.8rem);
		font-weight: 900;
		text-transform: uppercase;
		line-height: 1;
	}

	/* Texto principal da recepcao. */
	.boas-vindas-texto {
		margin: 0;
		font-size: clamp(1.2rem, 3vw, 2rem);
		font-weight: 700;
		line-height: 1.5;
	}

	.actions-wrap {
		margin-top: 24px;
	}

	.btn-admin {
		display: inline-block;
		padding: 12px 20px;
		border-radius: 12px;
		text-decoration: none;
		font-weight: 700;
		background: #aef021;
		color: #10214e;
	}

	.btn-admin:hover {
		background: #95d31b;
	}

	.btn-logout {
		display: inline-block;
		margin-left: 10px;
		padding: 12px 20px;
		border-radius: 12px;
		text-decoration: none;
		font-weight: 700;
		background: transparent;
		border: 1px solid #ffffff;
		color: #ffffff;
	}

	.btn-logout:hover {
		background: rgba(255, 255, 255, 0.14);
	}
</style>

<?php
// Recupera o nome salvo na sessao durante o login.
$usuario = $_SESSION['usuario'] ?? 'Visitante';
$perfil = $_SESSION['perfil'] ?? 'usuario';
?>

<div class="boas-vindas-area">
	<div class="boas-vindas-box">
		<!-- Exibe o nome do usuario conectado. -->
		<h1 class="boas-vindas-nome"><?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?></h1>

		<!-- Mostra a mensagem principal de boas-vindas. -->
		<p class="boas-vindas-texto">Seja muito bem-vindo(a), e um prazer te receber aqui.</p>

		<div class="actions-wrap">
			<?php if ($perfil === 'admin'): ?>
				<!-- DESTAQUE: acesso ao painel restrito para perfil admin. -->
				<a class="btn-admin" href="painel_admin.php">Abrir Painel Admin</a>
			<?php endif; ?>
			<a class="btn-logout" href="logout.php">Sair</a>
		</div>
	</div>
</div>

<?php
include 'footer.php';
?>
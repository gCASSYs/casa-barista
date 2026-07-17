<header class="topo" id="topoFixo">
        <div class="site">
            <!-- LOGO -->
            <h1>Casa do Barista</h1>

            <button class= "abrir-menu"></button>
            <nav class="menu">
                <button class= "fechar-menu"></button>
                <?php $pgAtual = basename($_SERVER['PHP_SELF']);?>
                <ul>
                    <li><a class="<?php if($pgAtual == 'index.php') echo 'menu-ativo'; ?>" href="index.php">Home</a></li>
                    <li><a class="<?php if($pgAtual == 'sobre.php') echo 'menu-ativo'; ?>" href="sobre.php">Sobre</a></li>
                    <li><a class="<?php if($pgAtual == 'cardapio.php') echo 'menu-ativo'; ?>" href="cardapio.php">Cardápio</a></li>
                    <li><a class="<?php if($pgAtual == 'eventos.php') echo 'menu-ativo'; ?>" href="eventos.php">Eventos</a></li>
                    <li><a class="<?php if($pgAtual == 'contato.php') echo 'menu-ativo'; ?>" href="contato.php">Contato</a></li>
                </ul>

                <a href="#" class="login">
                    <img src="assets/login.png" alt="Login Casa do Barista">
                </a>

                 <ul class="redeSocial">
                    <li><a href="https://www.facebook.com/senacsaomiguelpaulista/?locale=pt_BR" target="_blank"><img src="assets/facebook-24.png" alt="Logo Facebook - Casa do Barista"></a></li>
                    <li><a href="https://www.instagram.com/senacsaomiguelpaulista/" target="_blank"><img src="assets/instagram-24.png" alt="Logo Instagram - Casa do Barista"></a></li>
                    <li><a href="https://wa.me/5511999999999" target="_blank"><img src="assets/whatsapp-24.png" alt="Logo Whatsapp - Casa do Barista"></a></li>
                </ul>
            </nav>
            
            <!-- REDES SOCIAIS = ul>li*3>a>img TAB (foi o atalho utilizado para criar os codigos repetidos) -->
           

            <!-- Botão de Login -->
            
         </div>
    </header>
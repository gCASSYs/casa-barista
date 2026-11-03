<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$ok = 0;
$feedback = '';
if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionPath = __DIR__ . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0775, true);
    }
    session_save_path($sessionPath);
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
}
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

// ISSET: o meial ele é diferente de vazio? : email <> ou != '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

if (!hash_equals($_SESSION['contact_csrf'], (string) ($_POST['csrf_token'] ?? ''))) {
    $ok = 2;
    $feedback = 'Sua sessão expirou. Atualize a página e tente novamente.';
} else {


//Create an instance; passing `true` enables exceptions
require 'vendor/phpmailer/PHPMailer.php';
require 'vendor/phpmailer/SMTP.php';
require 'vendor/phpmailer/Exception.php';


$mail = new PHPMailer(true);

try {

    //pegar as informações do formulario
    $nome    = trim((string) ($_POST['nome'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $fone    = trim((string) ($_POST['fone'] ?? ''));
    $assunto = trim((string) ($_POST['assunto'] ?? ''));
    $mens    = trim((string) ($_POST['mens'] ?? ''));
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mens === '') {
        throw new RuntimeException('Dados inválidos.');
    }

    // BANCO DE DADOS(CONTR0LE)
    require_once('admin/ControleContato.php');

    //Toda vez que preciso chamar algum atributo ou elemento
    $contato = new ClassContato();

    $contato->nomeContato = $nome;
    $contato->emailContato = $email;
    $contato->foneContato = $fone;
    $contato->assuntoContato = $assunto;
    $contato->mensContato = $mens;

    $contato->Inserir();



    //Server settings

    // precisa tirar depois que testarmos e tiver tudo certo
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = getenv('SMTP_HOST');                    //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = getenv('SMTP_USERNAME');                //SMTP username
    $mail->Password   = getenv('SMTP_PASSWORD');                //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom(getenv('SMTP_FROM_ADDRESS'), getenv('SMTP_FROM_NAME') ?: 'Site Casa do Barista');  //quem dispara o email
    $mail->addAddress(getenv('CONTACT_RECIPIENT'));     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Site Casa do Barista';
    $safe = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $mail->Body = 'Nome: ' . $safe($nome) . '<br>E-mail: ' . $safe($email) . '<br>Telefone: ' . $safe($fone) . '<br>Assunto: ' . $safe($assunto) . '<br>Mensagem: ' . nl2br($safe($mens));
    $mail->AltBody = "Nome: $nome\nE-mail: $email\nTelefone: $fone\nAssunto: $assunto\nMensagem: $mens";

    $mail->send();
    
    $ok = 1;
    $feedback = 'Mensagem enviada com sucesso.';
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
} catch (Throwable $e) {
    error_log($e->getMessage());
    $ok = 2;
    $feedback = 'Não foi possível enviar a mensagem agora. Tente novamente mais tarde.';
}

}
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <!-- viewport (onde ele define por padrão a largura do site) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Descrição do site - SEO e compartilhamento -->
    <meta name="description"
        content="Mais do que servir café, é um ambiente que celebra o ofício artesanal, a cultura do café brasileiro e as histórias por trás de cada grão.
      Cada xícara é uma narrativa do produtor ao barista, do barista ao cliente. Aqui, o tempo desacelera, os  sentidos despertam e o café volta a ser o que sempre foi: um ritual de cuidado e partilha.">

    <!-- Palavras Chave -->
    <meta name="keywords" content="café, barista, café brasileiro, artesanal, grão">

    <!-- Autor do Site -->
    <meta name="author" content="Gabriele dos Santos Cassiano">

    <!-- Open Graph (Compartilhar nas Redes Sociais) -->
    <meta property="og:title" content="CASA DO BARISTA">
    <meta property="og:description"
        content="Mais do que servir café, é um ambiente que celebra o ofício artesanal, a cultura do café brasileiro e as histórias por trás de cada grão.
      Cada xícara é uma narrativa do produtor ao barista, do barista ao cliente. Aqui, o tempo desacelera, os  sentidos despertam e o café volta a ser o que sempre foi: um ritual de cuidado e partilha.">
    <meta property="og:image" content="https://">
    <meta property="og:type" content="website">

    <!-- Link dos icon para favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="assets/icon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="assets/icon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="assets/icon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="assets/icon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="assets/icon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="assets/icon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="assets/icon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="assets/icon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/icon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/icon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/icon//android-icon-144x144.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/icon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/icon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/icon/favicon-16x16.png">
    <link rel="manifest" href="assets/icon/manifest.json">
    <meta name="msapplication-TileColor" content="#8b5e3c">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#8b5e3c">

    <title>CASA DO BARISTA</title>
    <!-- o reset limpa os estilos do html então caso for colocar estilos, deixe ele em primeiro, pois se não ele limpa -->
    <link rel="stylesheet" href="css/reset.css">

    <!-- ANIMAÇÃO CARROCEL SLICK -->
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">

    <!-- ANIAMAÇÃO - ANIAMTE CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- aplica estilo no html então ele sempre vem por ultimo, caso for aplicar estilos no css, pois se não -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsivo.css">


</head>

<body id="pg-contato">
    
    <!-- INICIO TOPO -->
        <?php require_once("conteudo/topo.php"); ?>
    <!-- FINAL TOPO -->
    
    <!-- CORPO -->
    <main>
        
        <!-- INICIO BANNER -->
         <?php require_once("conteudo/banner.php"); ?>
        <!-- FINAL BANNER -->  
         
        <!-- CONTEÚDO - CONTATO -->
         <section class="contato">
            <h2 class="contato-titulo">Casa do Barista</h2>
            <h4>
                <?php
                    if($ok == 1){
                        echo $nome . ", sua mesnagem foi enviada com sucesso!";
                    
                    } elseif($ok == 2){
                        echo $nome . ", não foi possivel enviar sua mensagem";
                    }
                ?>
            </h4>
            <div class="site">
                
                <!-- texto -->
                <div class="contato-txt">
                    <p>A Casa do Barista nasceu da vontade de unir pessoas através de algo simples e profundo: o ato de compartilhar uma xícara de café.</p>  
                    <p>Acreditamos no poder das histórias que começam no campo, passam pelo barista e chegam até você em forma de aroma, sabor e sentimento.</p>    
                    <p>Valorizamos pequenos produtores, técnicas artesanais e processos manuais que resgatam o verdadeiro significado do café brasileiro: riqueza cultural, dedicação e tradição.</p>

                    <div>
                        <div>
                            <div>
                                <h3>Nosso Endereço</h3>
                                <h4>Av. Marechal Tito, 1500 <br> São Miguel Paulista</h4>
                            </div>
                            <div>
                                <h3>Nossos E-mails</h3>
                                <a href="mailto:contatoemail@email.com.br">contato@email.com.br</a>
                                <a href="mailto:atendimento@email.com.br">atendimento@email.com.br</a>
                            </div>
                        </div>
                        <div>
                            <div>
                                <h3>Nossos Telefones</h3>
                                <a href="tel:+55(11)999-888-888">(11)999-888-888</a>
                                <a href="tel:+55(11)999-888-888">(11)999-888-888</a>
                            </div>
                            <div>
                                <h3>Siga-nos</h3>
                                <ul class="redeSocial">
                                    <li>
                                        <a href="https://www.facebook.com/senacsaomiguelpaulista/?locale=pt_BR" target="_blank">
                                            <img src="assets/facebook-24.png" alt="Logo Facebook - Casa do Barista">
                                        </a>
                                    </li>
                                        
                                    <li>
                                        <a href="https://www.instagram.com/senacsaomiguelpaulista/" target="_blank">
                                            <img src="assets/instagram-24.png" alt="Logo Instagram - Casa do Barista">
                                        </a>
                                    </li>
                                        
                                    <li>
                                        <a href="https://www.linkedeen.com/senacsaomiguelpaulista/" target="_blank">
                                            <img src="assets/linkedin-24.png" alt="Logo Instagram - Casa do Barista">
                                        </a>
                                    </li>
                                        
                                    <li>
                                        <a href="https://wa.me/5511999999999" target="_blank">
                                            <img src="assets/whatsapp-24.png" alt="Logo Whatsapp - Casa do Barista">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- form -->
                <div class="contato-form">
                    <h2 class="form-titulo">Formulario de Contato</h2>
                    <?php if ($feedback): ?><p role="status" aria-live="polite" class="form-feedback <?= $ok === 1 ? 'success' : 'error' ?>"><?= htmlspecialchars($feedback, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
                    <form action="contato.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="contato-form-campo contato-form-campo-full">
                            <input type="text" name="nome" placeholder="Nome Completo" required>
                        </div>
                        <div class="contato-form-campo contato-form-campo-full">
                            <input type="email" name="email" placeholder="E-mail" required>
                        </div>

                        <div class="contato-form-linha">
                            <div class="contato-form-campo">
                                <input type="tel" name="fone" placeholder="Telefone">
                            </div>

                            <div class="contato-form-campo">
                                <select name="assunto">
                                    <option value="" disabled selected hidden>Assunto</option>
                                    <option value="Eventos">Eventos</option>
                                    <option value="Cafe">Café</option>
                                </select>
                            </div>
                        </div>

                        <div class="contato-form-campo contato-form-campo-full">
                            <textarea name="mens" cols="30" rows="10" placeholder="Mensagem" required></textarea>
                        </div>

                        <div class="contato-form-acoes">
                            <button type="submit">Enviar Mensagem</button>
                            <button type="reset">Limpar</button>
                        </div>

                    </form>
                </div>

            </div>
         </section>
        
        <!-- MAPA CONTATO -->
         <section class="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3659.0277219504574!2d-46.434433023790156!3d-23.495510959177935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce63dda7be6fb9%3A0xa74e7d5a53104311!2sSenac%20S%C3%A3o%20Miguel%20Paulista!5e0!3m2!1spt-BR!2sbr!4v1773078071380!5m2!1spt-BR!2sbr" width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
         </section>
    
    </main>

    <!-- INICIO RODAPE -->
        <?php require_once("conteudo/rodape.php"); ?>
    <!-- FINAL RODAPE -->


    <!-- JQUARY -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- É para a animação do carrocel do SLICK => Banner -->
    <script src="js/slick.min.js"></script>

    <!-- animação wow -->
    <script src="js/wow.min.js"></script>

    <!-- MEU SCRIPT (ANIMAÇÃO) -->
    <script src="js/script.js"></script>

</body>

</html>



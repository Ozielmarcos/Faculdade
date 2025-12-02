<?php 
$erros = [
    'name' => '',
    'email' => '',
    'message' => '' 
];

$nome = '';
$email = '';
$mensagem = '';

$temErro = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mensagem = $_POST['message'] ?? '';

    $nome_sanitizado = filter_var($nome, FILTER_SANITIZE_STRING);
    if (empty(trim($nome))) {
        $erros['name'] = "O nome é obrigatório.";
        $temErro = true;
    }

    $email_sanitizado = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (empty(trim($email))) {
        $erros['email'] = "O e-mail é obrigatório.";
        $temErro = true;
    } elseif (!filter_var($email_sanitizado, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = "Por favor, insira um endereço de e-mail válido.";
        $temErro = true;
    }

    $mensagem_sanitizada = filter_var($mensagem, FILTER_SANITIZE_STRING);
    if (empty(trim($mensagem))) {
        $erros['message'] = "A mensagem é obrigatória."; 
        $temErro = true;
    } 
    
    if (!$temErro) {
        header('Location: obrigado');
        exit;
    }
}
?>

<div class="container pt-5 pb-5">
    <h1 class="pt-5">Contato</h1>

    <div class="w-100 h-100">
        <form action="contato" method="post"> 
            
            <div class="pt-3 mb-4">
                <label class="form-label" for="name">Nome:</label>
                <input class="form-control" type="text" id="name" name="name" placeholder="Digite seu nome" value="<?= htmlspecialchars($nome) ?>">
                <?php if (!empty($erros['name'])): ?> 
                    <span class="text-danger small"><?= $erros['name'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="mb-3 mt-4">
                <label class="form-label" for="email">Email:</label>
                <input class="form-control" type="email" id="email" name="email" placeholder="Digite seu email" value="<?= htmlspecialchars($email) ?>">
                <?php if (!empty($erros['email'])): ?>
                    <span class="text-danger small"><?= $erros['email'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="pt-4 mb-4">
                <label class="form-label" for="message">Mensagem:</label>
                <textarea class="form-control" name="message" id="message" placeholder="Deixe sua mensagem" rows="5"><?= htmlspecialchars($mensagem) ?></textarea>
                <?php if (!empty($erros['message'])): ?>
                    <span class="text-danger small"><?= $erros['message'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="mb-5 pt-5 text-center">
                <input class="btn btn-success w-25" type="submit" value="Enviar">
            </div>
        </form>
    </div>
</div>
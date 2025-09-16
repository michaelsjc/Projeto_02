<?php
include_once("./db/conexao.php");

// Verificar se foi feito um POST no Servidor
// Variaveis de ambiente
// %_SERVER = variaveis de servidor
// $_POST = Variaveis de envio de formulario POST
// $_GET = Variaveis de envio de formulario GET
// $_SESSION = Variaveis de sessão
$erro = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Variavel = POST ?? Se o POST nao existir o valor será ""
    $nome = $_POST["nome"] ?? "";
    $email = $_POST["email"] ?? "";
    $login = $_POST["login"] ?? "";
    $nascimento = $_POST["nascimento"] ?? "";
    $senha = $_POST["senha"] ?? "";
    //   echo("$nome , $email . $login , $nascimento , $senha ");
    if (strlen($nome) < 6) {
        $erro .= "Informe o nome com pelo menos 6 Caracteres";
    }

    $sql = "INSERT INTO usuarios 
    (nome, email, login, nascimento, senha)
    VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssss",
    $nome, $email, $login, $nascimento, $senha);
    
    $stmt->execute();

}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Sistema
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <!-- Barra de Titulo -->
    <div class="container my-4">
        <div class="card shadow bg-body-tertiary">
            <h3
                class="p-3 fw-bold">Cadastro de Usuario</h3>
        </div>
        <!-- Formulario de Cadastro -->
        <div class="card shadow bg-body-tertiary my-3">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <!-- tag atributo = valor -->
                        <label class="form-label">Informe o seu nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" required minlength="6" maxlength="200">
                    </div>
                    <!-- email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback">
                            Informe um email valido
                        </div>
                    </div>
                    <!-- login -->
                    <div class="mb-3">
                        <label for="login" class="form-label">Login</label>
                        <input type="text" class="form-control" id="login" name="login" required>
                        <div class="invalid-feedback">
                            Informe um login
                        </div>
                    </div>
                    <!-- Data Nasc -->
                    <div class="mb-3">
                        <label for="nascimento" class="form-label">Data Nascimento</label>
                        <input type="date" class="form-control" id="nascimento" name="nascimento" required>
                        <div class="invalid-feedback">
                            Informe a data de nascimento
                        </div>
                    </div>
                    <!-- imput senha -->
                    <div class="mb-3">
                        <label for="senha" class="form-label"> Senha ></label>
                        <input type="password" id="senha" name="senha"
                            class="form-control" required minlength="6" maxlength="30">
                    </div>
                    <!-- Button -->
                    <div>
                        <button class="btn btn-success my-3" type="submit">
                            Gravar
                        </button>
                    </div>
                </form>
            </div>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>
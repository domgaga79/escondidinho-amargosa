<?php
require_once __DIR__ . '/inc/session.php';
require_once __DIR__ . '/inc/session.php';
include_once '../config/Database.php';
include_once '../class/Produto.php';
include_once '../class/Categoria.php';
include_once '../class/Admin.php';

$database = new Database();
$db = $database->getConexao();
$admin = new Admin($db);

// 2. Verifique se já está logado e use exit() para parar a renderização
if ($admin->loggedIn()) {
    header("Location: index.php");
    exit(); 
}

$loginMessage = '';

// 3. Lógica de processamento do formulário
if (isset($_POST["login"])) {
    if (!empty($_POST["email"]) && !empty($_POST["password"])) {
        $admin->email = $_POST["email"];
        $admin->password = $_POST["password"];
        if ($admin->login()) {
            header("Location: index.php");
            exit();
        } else {
            $loginMessage = 'Dados incorretos!';
        }
    } else {
        $loginMessage = 'Preencha todos os campos';
    }
}

include('../inc/header.php');
include('../inc/container.php');
?>



<style>
    .bg-dark {
        background-color: #2e0635 !important;
    }

    body {
        background-image: url(../../images/bg_acai.png);
        background-repeat: repeat-y;
        background-size: 100%;
        color: black;
    }

    input#nome {
        width: 500px;
    }
    
    .botoes {
        text-align: center;
    }
    
    a.btn.btn-warning.mb-3 {
        float: right;
    }
</style>
<link rel="stylesheet" type="text/css" href="../css/foods.css?v=<?php echo filemtime('../css/foods.css'); ?>">
<div class="h-100">
    <div class="container h-100">
        <div class="row justify-content-sm-center h-100">
            <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                <div class="text-center my-5 div-flex">
                    <a href="index.php"><img src="../images/brabo.png" class="logo_brabo" alt="logo_brabo" width="250px"></a>
                </div>
                <div class="card shadow-lg">
                    <?php if ($loginMessage != '') { ?>
                        <div id="login-alert" class="alert alert-danger col-sm-12"><?php echo $loginMessage; ?></div>
                    <?php } ?>

                    <form id="loginform" action="" class="needs-validation" role="form" method="POST">
                        <div class="mb-0 p-4">
                            <label for="email">E-mail:</label> 
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST["email"]) ? $_POST["email"] : ''; ?>" placeholder="insira seu e-mail" required>
                        </div>
                        <div class="mb-3 p-4">
                            <label for="password">Senha:</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="insira a senha" required>
                        </div>
                        <div class="form-group">
                            <div style="text-align: center; margin-bottom: 10px;">
                                <input type="submit" name="login" value="Login" class="btn btn-primary ms-auto">
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
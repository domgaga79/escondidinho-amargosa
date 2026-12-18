<?php
require_once __DIR__ . '/inc/session.php';

// ATIVE PARA DEPURAR (depois você pode remover)
//ini_set('display_errors', '1');
//ini_set('display_startup_errors', '1');
//error_reporting(E_ALL);

include_once '../config/Database.php';
include_once '../class/Produto.php';
include_once '../class/Categoria.php';
include_once '../class/Admin.php';

/**
 * Escape seguro para saída em HTML
 */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * CSRF token (simples e eficaz)
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_validate($token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

/**
 * Retorna uma LISTA de tabelas de adicionais para exibir/editar
 * - Regras por ID (mantém sua lógica)
 * - Para categoria "Burgers": mostra "adicionais_burger" e depois "adicionais_burger_pagos"
 */
function getAdicionaisTables($id_produto, $id_categoria, $categoria): array
{
    $id_produto = (int)$id_produto;
    $id_categoria = (int)$id_categoria;

    // Regras fixas por ID do produto
    if ($id_produto === 4) return array('adicionais_copo');
    if ($id_produto === 5) return array('adicionais_batido');
    if ($id_produto === 6) return array('adicionais_basicos');
    if ($id_produto === 7) return array('adicionais_pagos');
    if ($id_produto === 8) return array('adicionais_barca');

    // Regra por categoria: Burgers
    $nomeCat = $categoria->nomeCategoria($id_categoria);
    if (mb_strtoupper(trim($nomeCat), 'UTF-8') === 'BURGERS') {
        // Tabela correta: adicionais_burger (primeiro), depois adicionais_burger_pagos
        return array('adicionais_burger', 'adicionais_burger_pagos');
    }

    return array();
}

/**
 * Upload seguro de imagem:
 * - valida tamanho
 * - valida MIME real (finfo se existir)
 * - gera nome seguro com random_bytes
 * - remove imagem antiga (se existir)
 */
function uploadImage(array $file, string $dir, $oldFile = null): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // tamanho máximo (ex.: 2MB)
    $maxBytes = 2 * 1024 * 1024;
    if (!isset($file['size']) || $file['size'] <= 0 || $file['size'] > $maxBytes) {
        return null;
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    // valida mime real
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
    } else {
        // fallback (menos confiável, mas evita fatal)
        $mime = @mime_content_type($file['tmp_name']);
    }

    $allowed = array(
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    );

    if (empty($mime) || !isset($allowed[$mime])) {
        return null;
    }

    $ext = $allowed[$mime];
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;

    $dir = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR;

    if (!is_dir($dir) || !is_writable($dir)) {
        return null;
    }

    $dest = $dir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }

    // remove antigo
    if (!empty($oldFile)) {
        $oldPath = $dir . $oldFile;
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return $newName;
}

// Conexão
$database = new Database();
$db = $database->getConexao();

$categoria = new Categoria($db);
$admin = new Admin($db);

// Verifica login
if (!$admin->loggedIn()) {
    header("Location: login.php");
    exit;
}

// Pega o ID do produto
$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id_produto = $id_produto ? (int)$id_produto : 0;

if ($id_produto <= 0) {
    header("Location: index.php");
    exit;
}

// Busca os dados atuais do produto
$item = $admin->buscarProduto($id_produto);
if (!$item) {
    header("Location: index.php?msg=Produto%20não%20encontrado");
    exit;
}

// Tabelas de adicionais (agora pode ser mais de uma)
$tabelas = getAdicionaisTables(
    $id_produto,
    (int)($item['id_categoria'] ?? 0),
    $categoria
);

// Whitelist de tabelas permitidas (protege contra injeção em nome de tabela)
$allowedTables = array(
    'adicionais_copo',
    'adicionais_batido',
    'adicionais_basicos',
    'adicionais_pagos',
    'adicionais_barca',
    'adicionais_burger',
    'adicionais_burger_pagos'
);

// Filtra apenas tabelas válidas (sem arrow function)
$tabelas = array_values(array_filter($tabelas, function($t) use ($allowedTables) {
    return in_array($t, $allowedTables, true);
}));

// --- PROCESSAMENTO DO FORMULÁRIO ---
if (isset($_POST['btn_salvar'])) {

    // CSRF
    if (!csrf_validate($_POST['csrf'] ?? null)) {
        die("CSRF inválido.");
    }

    // Sanitização básica / coerção
    $nome   = trim($_POST['nome'] ?? '');
    $desc   = trim($_POST['desc'] ?? '');
    $preco  = (float) ($_POST['preco'] ?? 0);
    $cat    = (int) ($_POST['categoria'] ?? 0);
    $status = (int) ($_POST['status'] ?? 0);

    // Mantém imagem atual por padrão
    $nome_imagem = $item['images'] ?? '';

    // Upload (se você reativar o input no form)
    if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $uploaded = uploadImage($_FILES['image'], "../../images/", $nome_imagem ?: null);
        if ($uploaded) {
            $nome_imagem = $uploaded;
        }
    }

    // Atualiza dados do Produto na classe Admin
    $admin->item_name = $nome;
    $admin->item_idcategory = $cat;
    $admin->item_price = $preco;
    $admin->item_description = $desc;
    $admin->item_image = $nome_imagem;
    $admin->item_status = $status;

    // Transação: produto + adicionais
    $db->begin_transaction();

    try {
        if (!$admin->updateProduto($id_produto)) {
            throw new Exception("Falha ao atualizar produto");
        }

        // Atualiza os Adicionais (Status 1 para marcados, 0 para o resto)
        // Agora por tabela: $_POST['adicionais_burger'][] e $_POST['adicionais_burger_pagos'][]
        if (!empty($tabelas)) {
            foreach ($tabelas as $tabelaAtual) {

                // Reseta todos para 0 (mantendo sua lógica global)
                if (!$db->query("UPDATE {$tabelaAtual} SET status = 0")) {
                    throw new Exception("Falha ao resetar adicionais em {$tabelaAtual}");
                }

                // Campo do POST tem o mesmo nome da tabela
                $campo = $tabelaAtual;

                if (!empty($_POST[$campo]) && is_array($_POST[$campo])) {
                    $ids = array_values(array_unique(array_map('intval', $_POST[$campo])));

                    // sem arrow function
                    $ids = array_filter($ids, function($v) {
                        return $v > 0;
                    });

                    if (!empty($ids)) {
                        $in = implode(',', $ids); // ints apenas
                        if (!$db->query("UPDATE {$tabelaAtual} SET status = 1 WHERE id IN ({$in})")) {
                            throw new Exception("Falha ao marcar adicionais em {$tabelaAtual}");
                        }
                    }
                }
            }
        }

        $db->commit();
        header("Location: index.php?msg=Alterado%20com%20Sucesso!");
        exit;

    } catch (Throwable $e) {
        $db->rollback();
        // Log opcional:
        // error_log($e->getMessage());
        header("Location: index.php?msg=Erro%20ao%20salvar");
        exit;
    }
}

// Include dos headers (Somente após o processamento PHP)
include('../inc/header.php');
include('./inc/nav.php');
?>

<style>
    div#offcanvasDarkNavbar { background-color: #2e0635 !important; }
    
    body {
        background-image: url(../../images/bg_acai.png);
        background-repeat: repeat-y;
        background-size: 100%;
        color: white;
        background-color: #000;
    }
    .container-form {
        max-width: 750px;
        margin: 20px auto;
        background: rgba(0, 0, 0, 0.7);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid #444;
    }
    .form-control { background-color: #fff; color: #000; }
    .form-label { font-weight: bold; margin-top: 10px; display: block; }

    /* Estilo Adicionais */
    .grid-adicionais {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 12px;
        background: rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 10px;
        margin-top: 10px;
    }
    .item-check {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
    }
    .item-check input { width: 18px; height: 18px; cursor: pointer; }
    .img-preview {
        max-width: 100px;
        margin-top: 10px;
        border-radius: 5px;
        display: block;
    }
    .titulo-secao {
        text-align: center;
        border-bottom: 1px solid #555;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .text-muted {
        --bs-text-opacity: 1;
        color: silver !important;
    }
    .insert-post-ads1 { text-align: center; }

    /* Título das seções de adicionais */
    .titulo-adicionais {
        grid-column: 1 / -1;
        margin-top: 10px;
        font-weight: bold;
        border-bottom: 1px solid #444;
        padding-bottom: 6px;
    }
</style>

<div class="container">
    <div class="container-form">
        <h3 class="titulo-secao">Editar Produto</h3>

        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Nome do Produto</label>
                    <input type="text" class="form-control" name="nome" value="<?php echo e($item['name'] ?? ''); ?>" required>

                    <label class="form-label">Preço (R$)</label>
                    <input type="number" name="preco" class="form-control" step="0.01"
                           value="<?php echo e(number_format((float)($item['price'] ?? 0), 2, '.', '')); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Categoria</label>
                    <select name="categoria" class="form-control" required>
                        <?php
                        $res_cat = $categoria->categoriasList();
                        if ($res_cat) {
                            while ($c = $res_cat->fetch_assoc()) {
                                $sel = ((int)($item['id_categoria'] ?? 0) === (int)$c['id']) ? "selected" : "";
                                echo "<option value='".e($c['id'])."' {$sel}>".e($c['nome'])."</option>";
                            }
                        }
                        ?>
                    </select>

                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="1" <?php echo ((int)($item['status'] ?? 0) === 1) ? "selected" : ""; ?>>Ativo</option>
                        <option value="0" <?php echo ((int)($item['status'] ?? 0) === 0) ? "selected" : ""; ?>>Inativo</option>
                    </select>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <label class="form-label">Descrição curta</label>
                    <input type="text" class="form-control" name="desc" value="<?php echo e($item['description'] ?? ''); ?>">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <label class="form-label">Imagem do Produto</label>

                    <?php if (!empty($item['images'])): ?>
                        <img src="../../images/<?php echo e($item['images']); ?>" class="img-preview" alt="Imagem atual">
                    <?php else: ?>
                        <p class="text-muted"><small>Sem imagem cadastrada.</small></p>
                    <?php endif; ?>

                    <!-- Se quiser reativar upload no form, descomente:
                    <input type="file" class="form-control mt-2" name="image" accept="image/jpeg,image/png,image/webp">
                    <p class="text-muted mt-1"><small>Formatos: JPG, PNG, WEBP. Máx: 2MB.</small></p>
                    -->
                </div>
            </div>

            <hr class="mt-4">
            <h4 class="text-center">Adicionais Visíveis</h4>
            <p class="text-center text-muted"><small>Selecione os itens que o cliente poderá escolher para este produto</small></p>

            <div class="grid-adicionais">
                <?php
                if (!empty($tabelas)) {

                    foreach ($tabelas as $tabelaAtual) {

                        // Título amigável por tabela (SEM match, compatível)
                        if ($tabelaAtual === 'adicionais_burger') {
                            $titulo = 'Adicionais Burger';
                        } elseif ($tabelaAtual === 'adicionais_burger_pagos') {
                            $titulo = 'Adicionais Burger Pagos';
                        } else {
                            $titulo = 'Adicionais';
                        }

                        echo "<div class='titulo-adicionais'>" . e($titulo) . "</div>";

                        $res_adj = $db->query("SELECT * FROM {$tabelaAtual} ORDER BY nome ASC");

                        if ($res_adj && $res_adj->num_rows > 0) {
                            while ($adj = $res_adj->fetch_assoc()):
                                $checked  = ((int)($adj['status'] ?? 0) === 1) ? 'checked' : '';
                                $nomeAdj  = $adj['nome'] ?? '';
                                $valorAdj = (float)($adj['valor'] ?? 0);

                                // Negrito para BATATA+REFRI (case-insensitive)
                                $nomeRender = (mb_strtoupper(trim($nomeAdj), 'UTF-8') === 'BATATA+REFRI')
                                    ? '<strong>' . e($nomeAdj) . '</strong>'
                                    : e($nomeAdj);
                                ?>
                                <label class="item-check">
                                    <input type="checkbox"
                                           name="<?php echo e($tabelaAtual); ?>[]"
                                           value="<?php echo e($adj['id'] ?? 0); ?>"
                                           <?php echo $checked; ?>>
                                    <?php echo $nomeRender; ?><?php if ($valorAdj > 0) echo ' (R$ ' . e(number_format($valorAdj, 2, ',', '.')) . ')'; ?>
                                </label>
                                <?php
                            endwhile;
                        } else {
                            echo "<span class='text-center w-100'>Sem adicionais em " . e($tabelaAtual) . ".</span>";
                        }
                    }

                } else {
                    echo "<span class='text-center w-100'>Sem adicionais</span>";
                }
                ?>
            </div>

            <div class="text-center mt-5">
                <a href="index.php" class="btn btn-secondary btn me-2">Cancelar</a>
                <button type="submit" name="btn_salvar" class="btn btn-success btn">
                    <i class="bi bi-save"></i> Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>

<?php include('../inc/footer.php'); ?>

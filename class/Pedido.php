<?php
class Pedido {
    private $conn;
    private $table_name = "pedidosvendas";

    // Declare cada variável APENAS UMA VEZ aqui
    public $order_id;
    public $cliente_nome;
    public $cliente_endereco;
    public $cliente_contato;
    public $cliente_opc_pgt;
    public $order_extra;
    public $order_troco; // Verifique se esta linha aparece apenas uma vez
    public $cliente_observacao;
    public $item_id;
    public $item_name;
    public $item_price;
    public $quantity;
    public $order_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function insert() {
        // Limpeza de strings
        $nome = mysqli_real_escape_string($this->conn, $this->cliente_nome);
        $end  = mysqli_real_escape_string($this->conn, $this->cliente_endereco);
        $cont = mysqli_real_escape_string($this->conn, $this->cliente_contato);
        $obs  = mysqli_real_escape_string($this->conn, $this->cliente_observacao ?? '');
        $item_name = mysqli_real_escape_string($this->conn, $this->item_name);
        
        // Garantia de tipos numéricos (Importante: sem aspas na query depois)
        $order_id = (int)$this->order_id;
        $item_id  = (int)$this->item_id;
        $price    = (float)$this->item_price;
        $quantity = (int)$this->quantity;
        $pgto     = (int)$this->cliente_opc_pgt;
        $extra    = (float)($this->order_extra ?? 6.00);
        $troco    = (float)($this->order_troco ?? 0.00);

        $query = "INSERT INTO {$this->table_name} 
                (order_id, cliente_nome, cliente_endereco, cliente_contato, cliente_opc_pgt, order_extra, order_troco, observacao, item_id, name, price, quantity, order_date) 
                VALUES (
                    $order_id, 
                    '$nome', 
                    '$end', 
                    '$cont', 
                    $pgto, 
                    $extra, 
                    $troco, 
                    '$obs', 
                    $item_id, 
                    '$item_name', 
                    $price, 
                    $quantity, 
                    '{$this->order_date}'
                )";

        $result = $this->conn->query($query);

        if (!$result) {
            die("Erro fatal no MySQL: " . $this->conn->error . " <br>Query executada: " . $query);
        }

        return true;
    }
}
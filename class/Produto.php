<?php
class Produto {
	private $produtosTable = 'produtos';
	private $adicionaisTable = 'adicionais_basicos';
	private $adicionaisTableCopo = 'adicionais_copo';
	private $adicionaisTablePagos = 'adicionais_pagos';
	
	private $adicionaisTableBurger = 'adicionais_burger';
	private $adicionaisTableBurgerPagos = 'adicionais_burger_pagos';
	
	private $TableMonteCopo = 'monte_copo';
	private $TableMonteBatido = 'monte_batido';
	private $TableMonteBarca = 'monte_barca';
	private $TableMonteShake = 'monte_shake';
	private $TableMolhoBurger = 'molho_burger';
	
	private $TableTipos = 'tipos';
	private $TableTiposShake = 'tipos_shake';
	private $TableCobertura = 'tipos_cobertura';
	
	private $adicionaisTableBatido = 'adicionais_batido';
	private $adicionaisTableBarca = 'adicionais_barca';
	
	private $catTable = 'categorias';	
	private $con;
	
	public function __construct($db){
        $this->con = $db;
    }
	
	public function itemsList(){		
		$stmt = $this->con->prepare("SELECT id, name, id_categoria, price, description, images, status FROM ".$this->produtosTable. " where status=1 order by id_categoria asc, name asc");				
		$stmt->execute();			
		$result = $stmt->get_result();		
		return $result;	
	}
	
	public function itemsListCombo(){		
		$stmt = $this->con->prepare("SELECT id, name, id_categoria, price, description, images, status FROM ".$this->produtosTable. " where status=1 order by name asc");				
		$stmt->execute();			
		$result = $stmt->get_result();		
		return $result;	
	}
	
	public function itemsListAdicionais(){
		$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->adicionaisTable. " where status=1 order by nome asc");				
		$stmt->execute();			
		$result = $stmt->get_result();		
		return $result;	
	}
	
	public function itemsListAdicionaisCopo(){
		$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->adicionaisTableCopo. " where status=1 order by nome asc");				
		$stmt->execute();			
		$result = $stmt->get_result();		
		return $result;
	}
	
	public function itemsListAdicionaisPagos(){
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->adicionaisTablePagos. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListAdicionaisBurger(){
    	$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->adicionaisTableBurger. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListAdicionaisBurgerPagos(){
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->adicionaisTableBurgerPagos. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListMonteCopo(){ 
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->TableMonteCopo. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	
	
	public function itemsListMonteBatido(){ 
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->TableMonteBatido. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	
	public function itemsListMonteBarca(){ 
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->TableMonteBarca. " where status=1 order by nome desc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	
	public function itemsListMonteShake(){ 
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->TableMonteShake. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListMolhoBurger(){
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->TableMolhoBurger. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListTiposShake(){ 
    	$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->TableTiposShake. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListTipos(){
    	$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->TableTipos. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListTiposCobertura(){
    	$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->TableCobertura. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListAdicionaisBatido(){
    	$stmt = $this->con->prepare("SELECT id, nome, valor FROM ".$this->adicionaisTableBatido. " where status=1 order by nome asc");				
    	$stmt->execute();			
    	$result = $stmt->get_result();		
    	return $result;	
	}
	
	public function itemsListAdicionaisBarca(){
    	$stmt = $this->con->prepare("SELECT id, nome FROM ".$this->adicionaisTableBarca. " where status=1 order by nome asc");				
    	$stmt->execute();
    	$result = $stmt->get_result();		
    	return $result;	
	}
	

	public function itemsSearch($q){
        $q = trim((string)$q);

        if ($q === '') {
            return $this->itemsList();
        }

        $like = '%' . $q . '%';

        $sql = "
            SELECT DISTINCT
                p.id,
                p.name,
                p.id_categoria,
                p.price,
                p.description,
                p.images,
                p.status
            FROM {$this->produtosTable} p
            LEFT JOIN {$this->catTable} c
                ON c.id = p.id_categoria
            LEFT JOIN produto_opcoes po
                ON po.produto_id = p.id
                AND po.status = 1
            WHERE
                p.status = 1
                AND (
                    p.name LIKE ?
                    OR p.description LIKE ?
                    OR c.nome LIKE ?
                    OR po.nome LIKE ?
                    OR po.descricao LIKE ?
                    OR CAST(po.preco AS CHAR) LIKE ?
                )
            ORDER BY p.id_categoria ASC, p.name ASC
        ";

        $stmt = $this->con->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);

        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        return $stmt->get_result();
    }

	public function itemsCategorie($cat){
        $cat = (int)$cat;
        $stmt = $this->con->prepare("SELECT id, name, id_categoria, price, description, images, status FROM {$this->produtosTable} WHERE status=1 AND id_categoria=? ORDER BY id_categoria ASC, name ASC");
        if (!$stmt) { return false; }
        $stmt->bind_param("i", $cat);
        $stmt->execute();
        return $stmt->get_result();
    }

	public function nomeCategoria($id){
		$stmt = $this->con->prepare("SELECT c.nome FROM ".$this->produtosTable. " as p inner join ".$this->catTable." as c on 
		p.id_categoria = c.id where p.id=".$id);				
		$stmt->execute();		
		$result = $stmt->get_result();
		$teste = $result->fetch_assoc();
		return $teste;
	}

    public function opcoesProduto($produtoId)
    {
        $produtoId = (int)$produtoId;
    
        $stmt = $this->con->prepare("
            SELECT id, produto_id, nome, descricao, preco, ordem, status
            FROM produto_opcoes
            WHERE produto_id = ? AND status = 1
            ORDER BY ordem ASC, id ASC
        ");
    
        if (!$stmt) {
            return false;
        }
    
        $stmt->bind_param("i", $produtoId);
        $stmt->execute();
    
        return $stmt->get_result();
    }
}
?>
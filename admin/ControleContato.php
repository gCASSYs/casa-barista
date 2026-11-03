<?php 
class ClassContato{
    
    //Atributos
    public $nomeContato;
    public $emailContato;
    public $foneContato;
    public $assuntoContato;
    public $mensContato; 

    // METODO: INSERIR
    public function Inserir(){

        require_once('Conexao.php');
        $conexao = Conexao::LigarConexao();
        $sql = "INSERT INTO tbl_contato
            (nome_contato, email_contato, telefone_contato, assunto_contato, mensagem_contato, status_contato)
            VALUES (:nome, :email, :telefone, :assunto, :mensagem, 'NOVO')";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            'nome' => $this->nomeContato,
            'email' => $this->emailContato,
            'telefone' => $this->foneContato,
            'assunto' => $this->assuntoContato,
            'mensagem' => $this->mensContato,
        ]);
    }
}

?>

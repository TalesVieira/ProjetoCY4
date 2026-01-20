<?php
switch ($_REQUEST["acao"]) {
    case 'cadastrar':
        $nome  = $_POST["nome"];
        $email = $_POST["email"];
        $senha = md5($_POST["senha"]);
        $data_nascimento = $_POST["data_nascimento"];

        // Query correta
        $sql = "INSERT INTO usuarios (nome, email, senha, data_nascimento) 
                VALUES ('{$nome}', '{$email}', '{$senha}', '{$data_nascimento}')";

        $res = $conn->query($sql);

        if($res==true){
            print "<script>alert('Usuário cadastrado com sucesso!'); </script>";
            print "<script>location.href='?page=listar';</script>";
        }else{
            print "<script>alert('Infelizmente não foi possível cadastrar o usuário'); </script>";
            print "<script>location.href='?page=listar';</script>";
        }

    break;

    case 'editar':
        $nome  = $_POST["nome"];
        $email = $_POST["email"];
        $senha = md5($_POST["senha"]);
        $data_nascimento = $_POST["data_nascimento"];


        $sql = "UPDATE usuarios SET 
            nome='{$nome}', 
            email='{$email}', 
            senha='{$senha}', 
            data_nascimento='{$data_nascimento}' 
        WHERE id=".$_REQUEST["id"];


        $res = $conn->query($sql);

        if($res==true){
            print "<script>alert('Usuário editado com sucesso!'); </script>";
            print "<script>location.href='?page=listar';</script>";
        }else{
            print "<script>alert('Infelizmente não foi possível editar o usuário'); </script>";
            print "<script>location.href='?page=listar';</script>";
        }
    break;

    case 'excluir':
    $sql = "DELETE FROM usuarios WHERE id=".$_REQUEST["id"];
    $res = $conn->query($sql); // ✔ executa a query

    if($res==true){
        print "<script>alert('Usuário excluído com sucesso!'); </script>";
        print "<script>location.href='?page=listar';</script>";
    }else{
        print "<script>alert('Infelizmente não foi possível excluir o usuário'); </script>";
        print "<script>location.href='?page=listar';</script>";
    }
break;
        
        
        
        break;
}
?>
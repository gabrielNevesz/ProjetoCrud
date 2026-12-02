<?php
    echo "<link rel='stylesheet' type='text/css' href='listar.css'/>";
    include 'conexao.php';
    $vnome=$_POST['txtpesq'];
	$listar=$cmd->query("select * from tbprojeto where nome_p like '%$vnome%'");
	$total_registros=$listar->rowCount();
    if ($total_registros > 0)
    {
        echo "<h1>Resultado da Pesquisa</h1>";
        echo "<hr/>";
        echo "<table>";
        echo "<tr>
                <th colspan=6>
                    Dados Cadastrados
                </th>
              </tr>";
        echo "<tr>
                <th>Código</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Senha</th>
                <th>Sexo</th>
                <th>Nascimento</th>
              </tr>";
				
        while($linha=$listar->fetch(PDO::FETCH_ASSOC))
        {
            $vcodi=$linha['codi_p'];
            $vnome=$linha['nome_p'];
            $vemai=$linha['emai_p'];
            $vsenh=$linha['senh_p'];
			$vsexo=$linha['sexo_p'];
            $vdtna=$linha['dtna_p'];
            echo "<tr>
                    <td>$vcodi</td>
                    <td>$vnome</td>
                    <td>$vemai</td>
                    <td>$vsenh</td>
                    <td>$vsexo</td>
   		            <td>$vdtna</td>          
                  </tr>";
		}
	    echo "</table>";
        echo "<br/><br/>";
        echo "<a class='botao_menu' href='index.html'>Menu</a>";/*ou window.history.back()*/
	}
    else
    {
        echo "<script language=javascript>
                window.alert('Não existem registros para exibir!!!');
                location.href='index.html'; 
              </script>";
    }
?>
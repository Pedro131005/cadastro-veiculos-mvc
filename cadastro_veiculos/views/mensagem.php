<?php
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'success_create') {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Veículo cadastrado com sucesso!</div>';
    } elseif ($_GET['msg'] == 'success_update') {
        echo '<div class="alert alert-info alert-dismissible fade show" role="alert">Veículo atualizado com sucesso!</div>';
    } elseif ($_GET['msg'] == 'success_delete') {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">Veículo removido com sucesso!</div>';
    } elseif ($_GET['msg'] == 'error') {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">Ocorreu um erro ao processar a operação.</div>';
    }
}
?>
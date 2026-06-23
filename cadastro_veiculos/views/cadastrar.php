<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Veículo</title>
    <link rel="stylesheet" href="public/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow-sm" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Novo Veículo</h4>
        </div>
        <div class="card-body">
            <form action="index.php?action=cadastrar" method="POST">
                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" name="marca" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Modelo</label>
                    <input type="text" name="modelo" class="form-control" required autocomplete="off">
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Ano</label>
                        <input type="number" name="ano" class="form-control" required autocomplete="off">
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Placa</label>
                        <input type="text" name="placa" class="form-control" required autocomplete="off">
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?action=listar" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
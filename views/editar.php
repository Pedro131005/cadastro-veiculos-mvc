<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Veículo</title>
    <link rel="stylesheet" href="public/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow-sm" style="max-width: 600px;">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Editar Veículo</h4>
        </div>
        <div class="card-body">
            <form action="index.php?action=editar" method="POST">
                <input type="hidden" name="id" value="<?= $this->veiculo->id ?>">
                
                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" name="marca" class="form-control" value="<?= htmlspecialchars($this->veiculo->marca) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Modelo</label>
                    <input type="text" name="modelo" class="form-control" value="<?= htmlspecialchars($this->veiculo->modelo) ?>" required>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Ano</label>
                        <input type="number" name="ano" class="form-control" value="<?= $this->veiculo->ano ?>" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Placa</label>
                        <input type="text" name="placa" class="form-control" value="<?= htmlspecialchars($this->veiculo->placa) ?>" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?action=listar" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
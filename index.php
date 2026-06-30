<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPLOADS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h2 class="mb-0">CARGA DE ARCHIVOS</h2>
                    </div>
                    <div class="card-body">
                        <form action="carga.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">
                                    Seleccione un archivo
                                </label>
                                <input type="file" name="archivo" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success">Subir</button>
                        </form>
                    </div>
                    <div class="card-footer">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
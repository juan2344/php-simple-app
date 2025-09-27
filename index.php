<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>App PHP - Jenkins CI/CD</title>
</head>
<body>
  <h1>Hola desde Jenkins + Docker Hub</h1>
  <p>Versión del build: <?php echo getenv('BUILD_VERSION') ?: 'local'; ?></p>
  <p>Fecha: <?php echo date('Y-m-d H:i:s'); ?></p>
</body>
</html>

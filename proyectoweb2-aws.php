<?php
// Configuración de conexión (Ajusta con tus datos)
$host = "bdd-proyectoaws2.cluster-cgoguhpqrvlu.us-east-1.rds.amazonaws.com"; 
$user = "admin";
$pass = "qwe1234";
$db   = "proyectoweb";

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consultar los datos de la tabla accesos
$sql = "SELECT asistente, tipo_entrada, puerta, estado_entrada, hora_acceso FROM accesos ORDER BY hora_acceso DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Acceso - La Velada</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px;
        }
        h1 { color: #d4af37; text-transform: uppercase; letter-spacing: 2px; }
        .container {
            width: 80%;
            background: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th { background-color: #d4af37; color: #000; }
        tr:hover { background-color: #2a2a2a; }
        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8em;
            font-weight: bold;
            background-color: #28a745;
            color: white;
        }
        .footer { margin-top: 30px; font-size: 0.8em; color: #666; }
    </style>
</head>
<body>

    <h1>Monitor de Accesos - La Velada</h1>
    
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Asistente</th>
                    <th>Tipo de Entrada</th>
                    <th>Puerta</th>
                    <th>Estado</th>
                    <th>Hora de Acceso</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row["asistente"]) . "</td>
                                <td>" . htmlspecialchars($row["tipo_entrada"]) . "</td>
                                <td>" . htmlspecialchars($row["puerta"]) . "</td>
                                <td><span class='badge'>" . $row["estado_entrada"] . "</span></td>
                                <td>" . $row["hora_acceso"] . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No hay accesos registrados todavía</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Infraestructura Altamente Disponible en AWS - Rafael Patón & Cristian Sujar
    </div>

</body>
</html>
<?php $conn->close(); ?>

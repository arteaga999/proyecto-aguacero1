<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$host = "localhost";
$dbname = "gota_cero";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Error MySQL: " . $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents("php://input"), true) ?? [];

function getColumns(PDO $pdo, string $table): array {
    static $cache = [];
    if (!isset($cache[$table])) {
        $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}`");
        $cache[$table] = array_column($stmt->fetchAll(), 'Field');
    }
    return $cache[$table];
}

function findColumn(PDO $pdo, string $table, array $candidates): ?string {
    $cols = getColumns($pdo, $table);
    foreach ($candidates as $c) {
        if (in_array($c, $cols, true)) {
            return $c;
        }
    }
    return null;
}

function insertDynamic(PDO $pdo, string $table, array $data): void {
    $cols = getColumns($pdo, $table);
    $fields = [];
    $placeholders = [];
    $values = [];

    foreach ($data as $col => $val) {
        if (in_array($col, $cols, true)) {
            $fields[] = "`{$col}`";
            $placeholders[] = "?";
            $values[] = $val;
        }
    }

    if (!empty($fields)) {
        $sql = "INSERT INTO `{$table}` (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
    }
}

function logBitacora(PDO $pdo, string $usuario, string $accion): void {
    insertDynamic($pdo, 'bitacora', [
        'usuario' => $usuario ?: 'Sistema',
        'accion' => $accion
    ]);
}

try {
    switch ($action) {

        case 'ping':
            echo json_encode(["ok" => true, "mensaje" => "Conectado a MySQL"]);
            break;

        case 'estado':
            $cisternas = $pdo->query("SELECT * FROM cisternas ORDER BY 1 ASC")->fetchAll();
            $consumos = $pdo->query("SELECT * FROM consumos ORDER BY 1 ASC")->fetchAll();
            $fugas = $pdo->query("SELECT * FROM fugas ORDER BY 1 DESC")->fetchAll();
            $meta = $pdo->query("SELECT * FROM metas ORDER BY 1 DESC LIMIT 1")->fetch();
            $bitacora = $pdo->query("SELECT * FROM bitacora ORDER BY 1 DESC LIMIT 30")->fetchAll();

            echo json_encode([
                "ok" => true,
                "cisternas" => $cisternas,
                "consumos" => $consumos,
                "fugas" => $fugas,
                "meta" => $meta ?: ["consumo_objetivo" => 18000, "porcentaje_reduccion" => 15],
                "bitacora" => $bitacora
            ]);
            break;

        case 'registrar_consumo':
            $fecha = $input['fecha'] ?? date('Y-m-d');
            $idCisterna = intval($input['id_cisterna'] ?? 0);
            $inicial = intval($input['lectura_inicial'] ?? 0);
            $final = intval($input['lectura_final'] ?? 0);
            $obs = $input['observaciones'] ?? '';
            $usuario = $input['usuario'] ?? 'Mantenimiento';

            if ($final > $inicial) {
                http_response_code(400);
                echo json_encode(["ok" => false, "error" => "La lectura final no puede ser mayor a la inicial"]);
                exit;
            }

            $litros = $inicial - $final;
            insertDynamic($pdo, 'consumos', [
                'fecha' => $fecha,
                'id_cisterna' => $idCisterna ?: null,
                'cisterna_id' => $idCisterna ?: null,
                'lectura_inicial' => $inicial,
                'lectura_final' => $final,
                'litros' => $litros,
                'observaciones' => $obs
            ]);

            $cisPk = findColumn($pdo, 'cisternas', ['id_cisterna', 'id', 'cisterna_id']);
            if ($idCisterna > 0 && $cisPk && findColumn($pdo, 'cisternas', ['nivel_actual'])) {
                $pdo->prepare("UPDATE cisternas SET nivel_actual = GREATEST(0, nivel_actual - ?) WHERE `{$cisPk}` = ?")
                    ->execute([$litros, $idCisterna]);
            }

            logBitacora($pdo, $usuario, "Registró consumo de {$litros} L ({$fecha})");
            echo json_encode(["ok" => true, "litros" => $litros]);
            break;

        case 'nivel_cisterna':
            $idCisterna = intval($input['id_cisterna'] ?? 0);
            $porcentaje = intval($input['porcentaje'] ?? -1);
            $usuario = $input['usuario'] ?? 'Mantenimiento';

            if ($idCisterna <= 0 || $porcentaje < 0 || $porcentaje > 100) {
                http_response_code(400);
                echo json_encode(["ok" => false, "error" => "Porcentaje inválido"]);
                exit;
            }

            $cisPk = findColumn($pdo, 'cisternas', ['id_cisterna', 'id', 'cisterna_id']) ?? '1';
            $stmt = $pdo->prepare("SELECT * FROM cisternas WHERE `{$cisPk}` = ? LIMIT 1");
            $stmt->execute([$idCisterna]);
            $cis = $stmt->fetch() ?: [];

            $nombre = $cis['nombre'] ?? 'Cisterna';
            $capacidad = intval($cis['capacidad'] ?? 10000);
            $nuevoNivel = (int) round(($porcentaje / 100) * $capacidad);

            if (findColumn($pdo, 'cisternas', ['nivel_actual'])) {
                $pdo->prepare("UPDATE cisternas SET nivel_actual = ? WHERE `{$cisPk}` = ?")
                    ->execute([$nuevoNivel, $idCisterna]);
            }

            insertDynamic($pdo, 'lecturas', [
                'id_cisterna' => $idCisterna,
                'cisterna_id' => $idCisterna,
                'nivel' => $nuevoNivel
            ]);

            logBitacora($pdo, $usuario, "Actualizó {$nombre} al {$porcentaje}%");
            echo json_encode(["ok" => true]);
            break;

        case 'reportar_fuga':
            $ubicacion = trim($input['ubicacion'] ?? '');
            $descripcion = trim($input['descripcion'] ?? '');
            $prioridad = $input['prioridad'] ?? 'Media';
            $foto = !empty($input['foto']) ? $input['foto'] : null;
            $usuario = $input['usuario'] ?? 'Comunidad Escolar';

            $folio = "FUG-" . rand(100, 999) . "-" . date("is");
            insertDynamic($pdo, 'fugas', [
                'folio' => $folio,
                'ubicacion' => $ubicacion,
                'descripcion' => $descripcion,
                'fotografia' => $foto,
                'foto' => $foto,
                'prioridad' => $prioridad,
                'estado' => 'Pendiente'
            ]);

            logBitacora($pdo, $usuario, "Reportó fuga {$folio} en {$ubicacion}");
            echo json_encode(["ok" => true, "folio" => $folio]);
            break;

        case 'estado_fuga':
            $folioRaw = trim((string)($input['folio'] ?? ''));
            $estado = $input['estado'] ?? 'Pendiente';
            $usuario = $input['usuario'] ?? 'Mantenimiento';
            $fechaAtencion = ($estado === 'Reparada') ? date('Y-m-d H:i:s') : null;

            $colEstado = findColumn($pdo, 'fugas', ['estado']);
            $colFecha = findColumn($pdo, 'fugas', ['fecha_atencion']);
            $colFolio = findColumn($pdo, 'fugas', ['folio']);
            $colId = findColumn($pdo, 'fugas', ['id_fuga', 'id']);

            if ($colEstado && $folioRaw !== '') {
                $setParts = ["`{$colEstado}` = ?"];
                $params = [$estado];

                if ($colFecha) {
                    $setParts[] = "`{$colFecha}` = ?";
                    $params[] = $fechaAtencion;
                }

                $whereSql = "";
                if ($colFolio && strpos($folioRaw, 'FUG-') === 0) {
                    $whereSql = "`{$colFolio}` = ?";
                    $params[] = $folioRaw;
                } elseif ($colId) {
                    $idNum = preg_replace('/\D+/', '', $folioRaw);
                    $whereSql = "`{$colId}` = ?";
                    $params[] = intval($idNum ?: $folioRaw);
                } elseif ($colFolio) {
                    $whereSql = "`{$colFolio}` = ?";
                    $params[] = $folioRaw;
                }

                if ($whereSql !== '') {
                    $pdo->prepare("UPDATE `fugas` SET " . implode(", ", $setParts) . " WHERE {$whereSql}")
                        ->execute($params);
                }
            }

            logBitacora($pdo, $usuario, "Fuga {$folioRaw} cambió a {$estado}");
            echo json_encode(["ok" => true]);
            break;

        case 'guardar_meta':
            $objetivo = intval($input['consumo_objetivo'] ?? 18000);
            $usuario = $input['usuario'] ?? 'Administrador';

            insertDynamic($pdo, 'metas', [
                'periodo' => 'diario',
                'porcentaje_reduccion' => 15,
                'consumo_objetivo' => $objetivo
            ]);

            logBitacora($pdo, $usuario, "Actualizó meta diaria a {$objetivo} L");
            echo json_encode(["ok" => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(["ok" => false, "error" => "Acción no válida"]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}
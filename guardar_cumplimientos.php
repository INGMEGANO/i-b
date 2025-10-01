<?php
include("conexion_cumplimientos.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $numero_do = $_POST['numero_do'] ?? null;

    if ($numero_do) {
        // Verificamos si ya existe el registro
        $check = $conn_cumplimientos->prepare("SELECT numero_do FROM cumplimientos WHERE numero_do = ?");
        $check->bind_param("s", $numero_do);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;

        // Inicializamos SQL dinámico
        $updates = [];
        $params = [];
        $types  = "";

        // --- Reembolso ---
        if (isset($_POST['fecha'])) {
            $updates[] = "fecha_reembolso = ?";
            $params[]  = $_POST['fecha'];
            $types    .= "s";
        }


        if (isset($_POST['cumple_precosteo'])) {
            $updates[] = "cumplio_precosteo = ?";
            $params[]  = $_POST['cumple_precosteo'];
            $types    .= "s";
        }

        if (isset($_POST['cumplio_reembolso'])) {
            $updates[] = "cumplio_reembolso = ?";
            $params[]  = $_POST['cumplio_reembolso'];
            $types    .= "s";
        }

        if (isset($_POST['cumple'])) {
            $updates[] = "cumplio_nac = ?";
            $params[]  = $_POST['cumple'];
            $types    .= "s";
        }

        // --- Mercancía en tránsito ---
        if (isset($_POST['fecha_merca_transito'])) {
            $updates[] = "fecha_merca_transito = ?";
            $params[]  = $_POST['fecha_merca_transito'];
            $types    .= "s";
        }

        if (isset($_POST['cumple_merca'])) {
            $updates[] = "cumplio_merca_transito = ?";
            $params[]  = $_POST['cumple_merca'];
            $types    .= "s";
        }

        // --- Precosteo ---
        if (isset($_POST['fecha_precosteo'])) {
            $updates[] = "fecha_precosteo = ?";
            $params[]  = $_POST['fecha_precosteo'];
            $types    .= "s";
        }

        // --- Observaciones ---
        if (isset($_POST['observaciones'])) {
            $updates[] = "observaciones = ?";
            $params[]  = $_POST['observaciones'];
            $types    .= "s";
        }

        if (isset($_POST['dias_merca'])) {
            $updates[] = "dias_merca = ?";
            $params[]  = $_POST['dias_merca'];
            $types    .= "s";
        }
        if (isset($_POST['dias_precosteo'])) {
            $updates[] = "dias_precosteo = ?";
            $params[]  = $_POST['dias_precosteo'];
            $types    .= "s";
        }
        if (isset($_POST['dias_reembolso'])) {
            $updates[] = "dias_reembolso = ?";
            $params[]  = $_POST['dias_reembolso'];
            $types    .= "s";
        }

        // --- Ejecutar SQL ---
        if (!empty($updates)) {
            //var_dump($updates, $params, $types); // 👈 debug temporal
            if ($exists) {
                // UPDATE solo de los campos enviados
                $sql = "UPDATE cumplimientos SET " . implode(", ", $updates) . " WHERE numero_do = ?";
                var_dump($sql);
                $params[] = $numero_do;
                $types   .= "s";
            } else {
                // INSERT nuevo con solo los campos enviados
                $cols = "numero_do, " . implode(", ", array_map(function($u){ return explode("=", $u)[0]; }, $updates));
                $placeholders = rtrim(str_repeat("?, ", count($params)+1), ", ");
                $sql = "INSERT INTO cumplimientos ($cols) VALUES ($placeholders)";
                array_unshift($params, $numero_do);
                $types = "s" . $types;
            }

            $stmt = $conn_cumplimientos->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();

            echo "OK";
        } else {
            echo "Nada que actualizar";
        }
    } else {
        echo "ERROR: Falta numero_do";
    }
}

<?php
/**
 * ARCHIVO DE FUNCIONES GLOBALES - SIRCIP-PDVAL
 */

// 1. Limpiar datos de entrada (Evita inyecciones y espacios en blanco)
if (!function_exists('limpiar')) {
    function limpiar($data) {
        if (is_array($data)) {
            return array_map('limpiar', $data);
        }
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

// 2. Redireccionar a una ruta interna del sistema
if (!function_exists('redirect')) {
    function redirect($url) {
        // Si la URL no empieza con http, asumimos que es una ruta interna
        if (strpos($url, 'http') !== 0) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header("Location: " . $url);
        exit();
    }
}

// 3. Escapar salidas (Alias rápido para htmlspecialchars)
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// 4. Validar Token CSRF (Seguridad en formularios)
if (!function_exists('validar_csrf')) {
    function validar_csrf($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            die("Error de seguridad: Token CSRF inválido o expirado. Por favor, recargue la página.");
        }
    }
}

// 5. Generar Documentos (Correlativos para constancias PDF/Word)
if (!function_exists('generar_documento')) {
    function generar_documento($conn, $tipo, $registro_id, $codigo_registro) {
        // Prefijos según el tipo de documento
        $prefijos = [
            'casa' => 'CAS',
            'responsable' => 'RES',
            'solicitud' => 'SOL',
            'revision' => 'REV',
            'eleccion' => 'ELEC',
            'comunidad' => 'COM',
            'comuna' => 'CMN',
            'mision' => 'MIS',
            'institucion' => 'INS'
        ];
        
        $prefijo = $prefijos[$tipo] ?? 'GEN';
        $anio = date('Y');
        
        // Buscar el último correlativo registrado para este tipo en el año actual
        $sql = "SELECT correlativo FROM documentos_emitidos 
                WHERE correlativo LIKE 'PDVAL-$prefijo-$anio-%' 
                ORDER BY id DESC LIMIT 1";
        $res = $conn->query($sql);
        
        if ($res && $res->num_rows > 0) {
            $ultimo = $res->fetch_assoc()['correlativo'];
            $partes = explode('-', $ultimo);
            $ultimo_num = intval(end($partes));
            $nuevo_num = $ultimo_num + 1;
        } else {
            $nuevo_num = 1;
        }
        
        // Formato: PDVAL-PREFIJO-AÑO-00001
        $num_control = "PDVAL-$prefijo-$anio-" . str_pad($nuevo_num, 5, '0', STR_PAD_LEFT);
        
        // Código de validación único (Hash)
        $codigo_validacion = strtoupper(substr(md5($num_control . $codigo_registro . time()), 0, 10));
        
        // Guardar en la base de datos
        $stmt = $conn->prepare("INSERT INTO documentos_emitidos (tipo, registro_id, correlativo, codigo, fecha_emision) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("siss", $tipo, $registro_id, $num_control, $codigo_validacion);
            $stmt->execute();
            $stmt->close();
        }
        
        return [
            'num_control' => $num_control,
            'codigo' => $codigo_validacion
        ];
    }
}

// =========================================================================
// 6. VERIFICAR STOCK DEL ALMACÉN (GLOBAL)
// =========================================================================
if (!function_exists('verificar_stock')) {
    function verificar_stock($conn, $req_p, $req_c, $req_g, $req_h) {
        // 1. Obtener el stock actual del almacén (siempre es el ID 1)
        $res = $conn->query("SELECT * FROM almacen_stock WHERE id = 1");
        if ($res->num_rows == 0) {
            return "Error: No se encontró la tabla de stock del Almacén. Contacte al administrador.";
        }
        $stock = $res->fetch_assoc();

        // 2. Comparar lo solicitado con el stock disponible
        // Usamos + 0.01 para evitar falsos negativos por decimales (Ej: 0.999999 > 1)
        if ($req_p > ($stock['ton_proteina'] + 0.01)) {
            return "¡Stock Insuficiente de Proteína! Solicitó: $req_p Ton | En Almacén: " . number_format($stock['ton_proteina'], 2, ',', '.') . " Ton.";
        }
        if ($req_c > ($stock['ton_carbohidratos'] + 0.01)) {
            return "¡Stock Insuficiente de Carbohidratos! Solicitó: $req_c Ton | En Almacén: " . number_format($stock['ton_carbohidratos'], 2, ',', '.') . " Ton.";
        }
        if ($req_g > ($stock['ton_granos'] + 0.01)) {
            return "¡Stock Insuficiente de Granos! Solicitó: $req_g Ton | En Almacén: " . number_format($stock['ton_granos'], 2, ',', '.') . " Ton.";
        }
        if ($req_h > ($stock['ton_hipercalorico'] + 0.01)) {
            return "¡Stock Insuficiente de Hipercalórico! Solicitó: $req_h Ton | En Almacén: " . number_format($stock['ton_hipercalorico'], 2, ',', '.') . " Ton.";
        }

        return true; // Todo está OK, hay stock suficiente
    }
}

// =========================================================================
// 7. DESCONTAR STOCK DEL ALMACÉN
// =========================================================================
if (!function_exists('descontar_stock')) {
    function descontar_stock($conn, $p, $c, $g, $h) {
        // Restamos lo despachado. GREATEST(0, ...) asegura que nunca baje de 0.
        $sql = "UPDATE almacen_stock SET 
            ton_proteina = GREATEST(0, ton_proteina - $p),
            ton_carbohidratos = GREATEST(0, ton_carbohidratos - $c),
            ton_granos = GREATEST(0, ton_granos - $g),
            ton_hipercalorico = GREATEST(0, ton_hipercalorico - $h)
            WHERE id = 1";
            
        $conn->query($sql);
    }
}
?>
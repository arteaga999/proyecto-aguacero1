<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gota-Cero - CBTis 166</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f9; color: #222; }
        header { background: #0284c7; color: #fff; padding: 15px 20px; }
        nav { background: #e2e8f0; padding: 10px 20px; }
        nav button { padding: 8px 14px; margin-right: 6px; margin-bottom: 4px; cursor: pointer; background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; font-weight: bold; }
        nav button:hover { background: #f8fafc; }
        main { padding: 20px; max-width: 1050px; margin: auto; }
        .caja { background: #fff; padding: 16px; margin-bottom: 16px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .fila { display: flex; gap: 15px; flex-wrap: wrap; }
        .col { flex: 1; min-width: 230px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 12px; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box; }
        button.btn { background: #0284c7; color: #fff; border: none; padding: 10px 16px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button.btn-rojo { background: #dc2626; }
        button.btn-verde { background: #16a34a; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #f1f5f9; }
        .barra-fondo { background: #e2e8f0; height: 18px; border-radius: 4px; overflow: hidden; margin: 5px 0 10px; }
        .barra-relleno { background: #0284c7; height: 100%; transition: width 0.3s; }
        .alerta { background: #fef2f2; border-left: 4px solid #dc2626; padding: 10px; margin-bottom: 10px; color: #991b1b; font-size: 14px; }
        .error-login { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 8px; border-radius: 4px; font-size: 13px; margin-bottom: 10px; }
        .oculto { display: none !important; }
        img.preview { max-width: 200px; display: block; margin: 8px 0; border-radius: 4px; border: 1px solid #cbd5e1; }
        .grafica-box { position: relative; height: 280px; width: 100%; }
    </style>
</head>
<body>
     <div id="pantalla-login" style="position: fixed; inset: 0; background: #0369a1; display: flex; align-items: center; justify-content: center; padding: 15px; z-index: 100;">
        <div class="caja" style="max-width: 380px; width: 100%;">
            <h2 style="margin-top: 0; color: #0369a1;">Proyecto Gota-Cero</h2>
            <p style="color: #555; font-size: 14px;">CBTis No. 166 • Monitoreo de Agua Escolar</p>
            <div id="error-login" class="error-login oculto"></div>
            <form onsubmit="entrar(event)">
                <label>Rol</label>
                <select id="rol-login">
                    <option value="admin">Administrador / Dirección</option>
                    <option value="mantenimiento">Personal de Mantenimiento</option>
                    <option value="alumno">Alumno / Docente</option>
                </select>
                <label>Nombre</label>
                <input type="text" id="usuario-login" value="Usuario CBTis 166" required>
                <label>Clave de acceso</label>
                <input type="password" id="clave-login" placeholder=" Toca para escribir" required>
                <button type="submit" class="btn" style="width: 100%;">Entrar al Sistema</button>
            </form>
        </div>
    </div>

    <header>
        <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1050px; margin: auto;">
            <div>
                <strong>GOTA-CERO</strong> - CBTis 166 <span style="font-size: 12px; background: #0369a1; padding: 2px 8px; border-radius: 10px; margin-left: 6px;">MySQL Conectado</span>
            </div>
            <div>
                <span id="info-usuario" style="font-size: 14px;"></span>
                <button onclick="salir()" style="background: #fff; color: #222; border: none; padding: 5px 10px; border-radius: 4px; margin-left: 10px; cursor: pointer;">Salir</button>
            </div>
        </div>
    </header>

    <nav>
        <div style="max-width: 1050px; margin: auto;">
            <button onclick="verSeccion('inicio')">Dashboard</button>
            <button onclick="verSeccion('consumo')" id="btn-consumo">Consumo y Cisternas</button>
            <button onclick="verSeccion('fugas')">Reportar y Ver Fugas</button>
            <button onclick="verSeccion('ajustes')" id="btn-ajustes">Metas y Bitácora</button>
        </div>
    </nav>

    <main>
        <div id="alertas"></div>

        <!-- 1. DASHBOARD -->
        <section id="sec-inicio">
            <div class="fila">
                <div class="caja col">
                    <div style="font-size: 13px; color: #555;">Nivel Total Cisternas</div>
                    <h2 id="kpi-nivel" style="margin: 6px 0;">0%</h2>
                    <div id="kpi-litros" style="font-size: 13px;">0 / 0 L</div>
                </div>
                <div class="caja col">
                    <div style="font-size: 13px; color: #555;">Último Consumo Diario</div>
                    <h2 id="kpi-consumo" style="margin: 6px 0;">0 L</h2>
                    <div id="kpi-meta" style="font-size: 13px;">Meta: 18,000 L</div>
                </div>
                <div class="caja col">
                    <div style="font-size: 13px; color: #555;">Litros por Persona / Día</div>
                    <h2 id="kpi-persona" style="margin: 6px 0;">0 L</h2>
                    <div style="font-size: 13px;">Población: <span id="kpi-pob">1320</span></div>
                </div>
                <div class="caja col">
                    <div style="font-size: 13px; color: #555;">Fugas Activas</div>
                    <h2 id="kpi-fugas-count" style="margin: 6px 0; color: #dc2626;">0</h2>
                    <div style="font-size: 13px;">Pendientes o en proceso</div>
                </div>
            </div>

            <div class="caja">
                <h3 style="margin-top: 0;">Disponibilidad por Cisterna</h3>
                <div id="lista-cisternas"></div>
            </div>

            <div class="caja">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <h3 style="margin: 0;">Historial de Consumos vs. Meta Diaria</h3>
                    <button onclick="exportarCSV()" class="btn">Descargar Reporte CSV</button>
                </div>
                <div class="grafica-box" style="margin-top: 15px;">
                    <canvas id="graficaConsumo"></canvas>
                </div>
            </div>

            <div class="caja">
                <h3 style="margin-top: 0;">Estado de Fugas Reportadas</h3>
                <div class="grafica-box">
                    <canvas id="graficaFugas"></canvas>
                </div>
            </div>
        </section>

        <!-- 2. CONSUMO Y CISTERNAS -->
        <section id="sec-consumo" class="oculto">
            <div class="fila">
                <div class="caja col">
                    <h3>Registrar Consumo Diario</h3>
                    <form onsubmit="guardarConsumo(event)">
                        <label>Fecha</label>
                        <input type="date" id="c-fecha" required>
                        <label>Cisterna</label>
                        <select id="c-cisterna"></select>
                        <label>Lectura Inicial (L)</label>
                        <input type="number" id="c-inicial" oninput="calcularDiff()" required>
                        <label>Lectura Final (L)</label>
                        <input type="number" id="c-final" oninput="calcularDiff()" required>
                        <label>Consumo Calculado (L)</label>
                        <input type="text" id="c-total" value="0" readonly style="background: #f1f5f9; font-weight: bold;">
                        <label>Observaciones</label>
                        <input type="text" id="c-obs" placeholder="Ej. Jornada normal, limpieza...">
                        <button type="submit" class="btn">Guardar en MySQL</button>
                    </form>
                </div>

                <div class="caja col">
                    <h3>Actualizar Nivel de Cisterna</h3>
                    <form onsubmit="actualizarNivel(event)">
                        <label>Cisterna</label>
                        <select id="n-cisterna"></select>
                        <label>Porcentaje actual (0 a 100)</label>
                        <input type="number" id="n-pct" min="0" max="100" value="75" required>
                        <button type="submit" class="btn btn-verde">Actualizar Nivel</button>
                    </form>
                </div>
            </div>

            <div class="caja" style="overflow-x: auto;">
                <h3>Historial de Lecturas y Consumo</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cisterna</th>
                            <th>Inicial</th>
                            <th>Final</th>
                            <th>Consumo</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-consumos"></tbody>
                </table>
            </div>
        </section>

        <!-- 3. FUGAS -->
        <section id="sec-fugas" class="oculto">
            <div class="fila">
                <div class="caja col">
                    <h3>Reportar Fuga</h3>
                    <form onsubmit="guardarFuga(event)">
                        <label>Ubicación</label>
                        <select id="f-ubicacion">
                            <option>Sanitarios Edificio A</option>
                            <option>Sanitarios Edificio B</option>
                            <option>Bebederos Plaza Cívica</option>
                            <option>Talleres y Laboratorios</option>
                            <option>Jardines / Riego</option>
                        </select>
                        <label>Prioridad</label>
                        <select id="f-prioridad">
                            <option>Baja</option>
                            <option selected>Media</option>
                            <option>Alta</option>
                        </select>
                        <label>Descripción</label>
                        <textarea id="f-desc" rows="2" placeholder="Describe el problema..." required></textarea>
                        <label>Fotografía (Opcional)</label>
                        <input type="file" id="f-foto" accept="image/*" capture="environment" onchange="leerFoto(event)">
                        <img id="f-preview" class="preview oculto" alt="Vista previa">
                        <button type="submit" class="btn btn-rojo">Enviar Reporte</button>
                    </form>
                </div>

                <div class="caja col" style="flex: 2;">
                    <h3>Fugas Reportadas</h3>
                    <select id="f-filtro" onchange="pintarFugas()" style="max-width: 180px;">
                        <option value="Todas">Todas</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En proceso">En proceso</option>
                        <option value="Reparada">Reparada</option>
                    </select>
                    <div id="lista-fugas"></div>
                </div>
            </div>
        </section>

        <!-- 4. AJUSTES -->
        <section id="sec-ajustes" class="oculto">
            <div class="fila">
                <div class="caja col">
                    <h3>Configurar Meta Diaria</h3>
                    <form onsubmit="guardarMeta(event)">
                        <label>Meta Máxima Diaria (Litros)</label>
                        <input type="number" id="m-litros" required>
                        <label>Población Escolar (Alumnos + Trabajadores)</label>
                        <input type="number" id="m-pob" value="1320" required>
                        <button type="submit" class="btn btn-verde">Guardar Meta</button>
                    </form>
                </div>
                <div class="caja col">
                    <h3>Bitácora de Auditoría (MySQL)</h3>
                    <div id="lista-bitacora" style="max-height: 240px; overflow-y: auto; font-size: 13px;"></div>
                </div>
            </div>
        </section>
    </main>

    <script>
        var clavesAcceso = {
            admin: "admin123",
            mantenimiento: "mant123",
            alumno: "cbtis166"
        };

        var db = {
            metaLitros: 18000,
            poblacion: 1320,
            cisternas: [],
            consumos: [],
            fugas: [],
            bitacora: []
        };

        var usuarioActual = null;
        var fotoTemporal = "";
        var chartConsumo = null;
        var chartFugas = null;

        async function apiCall(action, payload) {
            var options = { method: payload ? "POST" : "GET" };
            if (payload) {
                options.headers = { "Content-Type": "application/json" };
                options.body = JSON.stringify(payload);
            }
            var res = await fetch("api.php?action=" + action, options);
            var data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.error || "Error en servidor");
            }
            return data;
        }

        async function cargarDatosMySQL() {
            try {
                var data = await apiCall("estado");
                db.cisternas = data.cisternas || [];
                db.consumos = data.consumos || [];
                db.fugas = data.fugas || [];
                db.bitacora = data.bitacora || [];
                if (data.meta && data.meta.consumo_objetivo) {
                    db.metaLitros = Number(data.meta.consumo_objetivo);
                }
                document.getElementById("m-litros").value = db.metaLitros;
                pintarTodo();
            } catch (err) {
                alert("No se pudo conectar con api.php / MySQL: " + err.message);
            }
        }

        async function entrar(e) {
            e.preventDefault();
            var rol = document.getElementById("rol-login").value;
            var nombre = document.getElementById("usuario-login").value.trim() || "Usuario CBTis 166";
            var clave = document.getElementById("clave-login").value;
            var errEl = document.getElementById("error-login");

            if (clave !== clavesAcceso[rol]) {
                errEl.innerText = "Clave de acceso incorrecta para este rol.";
                errEl.classList.remove("oculto");
                return;
            }

            errEl.classList.add("oculto");
            document.getElementById("clave-login").value = "";
            usuarioActual = { rol: rol, nombre: nombre };

            document.getElementById("pantalla-login").classList.add("oculto");
            document.getElementById("info-usuario").innerText = nombre + " (" + rol + ")";

            document.getElementById("btn-consumo").classList.remove("oculto");
            document.getElementById("btn-ajustes").classList.remove("oculto");

            if (rol === "alumno") {
                document.getElementById("btn-consumo").classList.add("oculto");
                document.getElementById("btn-ajustes").classList.add("oculto");
            } else if (rol === "mantenimiento") {
                document.getElementById("btn-ajustes").classList.add("oculto");
            }

            var hoy = new Date().toISOString().split("T")[0];
            document.getElementById("c-fecha").value = hoy;

            verSeccion("inicio");
            await cargarDatosMySQL();
        }

        function salir() {
            usuarioActual = null;
            document.getElementById("pantalla-login").classList.remove("oculto");
        }

        function verSeccion(nombre) {
            ["inicio", "consumo", "fugas", "ajustes"].forEach(function(s) {
                document.getElementById("sec-" + s).classList.add("oculto");
            });
            document.getElementById("sec-" + nombre).classList.remove("oculto");
        }

        function calcularDiff() {
            var ini = Number(document.getElementById("c-inicial").value) || 0;
            var fin = Number(document.getElementById("c-final").value) || 0;
            document.getElementById("c-total").value = Math.max(0, ini - fin);
        }

        async function guardarConsumo(e) {
            e.preventDefault();
            var ini = Number(document.getElementById("c-inicial").value);
            var fin = Number(document.getElementById("c-final").value);
            if (fin > ini) {
                alert("La lectura final no puede ser mayor a la inicial.");
                return;
            }
            try {
                await apiCall("registrar_consumo", {
                    fecha: document.getElementById("c-fecha").value,
                    id_cisterna: document.getElementById("c-cisterna").value,
                    lectura_inicial: ini,
                    lectura_final: fin,
                    observaciones: document.getElementById("c-obs").value,
                    usuario: usuarioActual.nombre
                });
                e.target.reset();
                document.getElementById("c-fecha").value = new Date().toISOString().split("T")[0];
                document.getElementById("c-total").value = "0";
                await cargarDatosMySQL();
                alert("Consumo guardado en MySQL.");
            } catch (err) {
                alert(err.message);
            }
        }

        async function actualizarNivel(e) {
            e.preventDefault();
            try {
                await apiCall("nivel_cisterna", {
                    id_cisterna: document.getElementById("n-cisterna").value,
                    porcentaje: document.getElementById("n-pct").value,
                    usuario: usuarioActual.nombre
                });
                await cargarDatosMySQL();
                alert("Nivel de cisterna actualizado en MySQL.");
            } catch (err) {
                alert(err.message);
            }
        }

        function leerFoto(e) {
            var archivo = e.target.files[0];
            if (!archivo) return;
            var lector = new FileReader();
            lector.onload = function(ev) {
                var img = new Image();
                img.onload = function() {
                    var canvas = document.createElement("canvas");
                    var maxW = 600;
                    var escala = img.width > maxW ? maxW / img.width : 1;
                    canvas.width = img.width * escala;
                    canvas.height = img.height * escala;
                    canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
                    fotoTemporal = canvas.toDataURL("image/jpeg", 0.7);
                    var prev = document.getElementById("f-preview");
                    prev.src = fotoTemporal;
                    prev.classList.remove("oculto");
                };
                img.src = ev.target.result;
            };
            lector.readAsDataURL(archivo);
        }

        async function guardarFuga(e) {
            e.preventDefault();
            try {
                var res = await apiCall("reportar_fuga", {
                    ubicacion: document.getElementById("f-ubicacion").value,
                    prioridad: document.getElementById("f-prioridad").value,
                    descripcion: document.getElementById("f-desc").value,
                    foto: fotoTemporal,
                    usuario: usuarioActual.nombre
                });
                fotoTemporal = "";
                document.getElementById("f-preview").classList.add("oculto");
                e.target.reset();
                await cargarDatosMySQL();
                alert("Reporte guardado en MySQL. Folio: " + (res.folio || "OK"));
            } catch (err) {
                alert(err.message);
            }
        }

        async function cambiarEstado(folio, nuevoEstado) {
            try {
                await apiCall("estado_fuga", {
                    folio: folio,
                    estado: nuevoEstado,
                    usuario: usuarioActual.nombre
                });
                await cargarDatosMySQL();
            } catch (err) {
                alert(err.message);
            }
        }

        async function guardarMeta(e) {
            e.preventDefault();
            db.poblacion = Number(document.getElementById("m-pob").value) || 1320;
            try {
                await apiCall("guardar_meta", {
                    consumo_objetivo: document.getElementById("m-litros").value,
                    usuario: usuarioActual.nombre
                });
                await cargarDatosMySQL();
                alert("Meta actualizada en MySQL.");
            } catch (err) {
                alert(err.message);
            }
        }

        function renderizarGraficas(ultimosConsumos) {
            if (typeof Chart === "undefined") return;

            var labelsConsumo = ultimosConsumos.map(function(u) { return u.fecha || "Sin fecha"; });
            var valoresConsumo = ultimosConsumos.map(function(u) { return Number(u.litros) || 0; });
            var coloresConsumo = valoresConsumo.map(function(v) {
                return v > db.metaLitros ? "#dc2626" : "#0284c7";
            });
            var lineaMeta = labelsConsumo.map(function() { return db.metaLitros; });

            var ctxConsumo = document.getElementById("graficaConsumo").getContext("2d");
            if (chartConsumo) chartConsumo.destroy();
            chartConsumo = new Chart(ctxConsumo, {
                type: "bar",
                data: {
                    labels: labelsConsumo,
                    datasets: [
                        {
                            label: "Consumo (L)",
                            data: valoresConsumo,
                            backgroundColor: coloresConsumo,
                            borderRadius: 4
                        },
                        {
                            type: "line",
                            label: "Meta Máxima (L)",
                            data: lineaMeta,
                            borderColor: "#16a34a",
                            borderWidth: 2,
                            borderDash: [6, 4],
                            pointRadius: 0,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

            var conteoFugas = { Pendiente: 0, "En proceso": 0, Reparada: 0 };
            db.fugas.forEach(function(f) {
                var est = f.estado || "Pendiente";
                if (conteoFugas[est] !== undefined) {
                    conteoFugas[est]++;
                } else {
                    conteoFugas.Pendiente++;
                }
            });

            var ctxFugas = document.getElementById("graficaFugas").getContext("2d");
            if (chartFugas) chartFugas.destroy();
            chartFugas = new Chart(ctxFugas, {
                type: "doughnut",
                data: {
                    labels: ["Pendiente", "En proceso", "Reparada"],
                    datasets: [{
                        data: [conteoFugas.Pendiente, conteoFugas["En proceso"], conteoFugas.Reparada],
                        backgroundColor: ["#dc2626", "#f59e0b", "#16a34a"]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        function pintarTodo() {
            var s1 = document.getElementById("c-cisterna");
            var s2 = document.getElementById("n-cisterna");
            s1.innerHTML = "";
            s2.innerHTML = "";

            var capTotal = 0, actTotal = 0;
            var htmlCisternas = "", htmlAlertas = "";

            db.cisternas.forEach(function(c) {
                var cap = Number(c.capacidad);
                var act = Number(c.nivel_actual);
                var cisId = c.id_cisterna || c.id || "";
                capTotal += cap;
                actTotal += act;
                var pct = cap > 0 ? Math.round((act / cap) * 100) : 0;

                s1.innerHTML += '<option value="' + cisId + '">' + c.nombre + '</option>';
                s2.innerHTML += '<option value="' + cisId + '">' + c.nombre + '</option>';

                if (pct <= 25) {
                    htmlAlertas += '<div class="alerta"><strong>ALERTA NIVEL BAJO:</strong> ' + c.nombre + ' está al ' + pct + '% (' + act + ' L).</div>';
                }

                htmlCisternas += '<div>' + c.nombre + ': <strong>' + pct + '%</strong> (' + act.toLocaleString() + ' / ' + cap.toLocaleString() + ' L)</div>';
                htmlCisternas += '<div class="barra-fondo"><div class="barra-relleno" style="width:' + pct + '%; background:' + (pct <= 25 ? '#dc2626' : '#0284c7') + ';"></div></div>';
            });

            var pctTotal = capTotal > 0 ? Math.round((actTotal / capTotal) * 100) : 0;
            document.getElementById("kpi-nivel").innerText = pctTotal + "%";
            document.getElementById("kpi-litros").innerText = actTotal.toLocaleString() + " / " + capTotal.toLocaleString() + " L";
            document.getElementById("lista-cisternas").innerHTML = htmlCisternas;

            var ultimo = db.consumos[db.consumos.length - 1];
            var ultLitros = ultimo ? Number(ultimo.litros) : 0;
            document.getElementById("kpi-consumo").innerText = ultLitros.toLocaleString() + " L";
            document.getElementById("kpi-meta").innerText = "Meta: < " + db.metaLitros.toLocaleString() + " L";
            document.getElementById("kpi-pob").innerText = db.poblacion;
            document.getElementById("kpi-persona").innerText = (db.poblacion > 0 ? (ultLitros / db.poblacion).toFixed(1) : 0) + " L";

            if (ultLitros > db.metaLitros) {
                htmlAlertas += '<div class="alerta"><strong>CONSUMO ANORMAL:</strong> El último consumo (' + ultLitros.toLocaleString() + ' L) superó la meta diaria.</div>';
            }

            var pendientes = db.fugas.filter(function(f) { return f.estado !== "Reparada"; }).length;
            document.getElementById("kpi-fugas-count").innerText = pendientes;
            document.getElementById("alertas").innerHTML = htmlAlertas;

            // Tabla consumos
            document.getElementById("tabla-consumos").innerHTML = db.consumos.slice().reverse().map(function(item) {
                return '<tr><td>' + item.fecha + '</td><td>' + (item.nombre_cisterna || 'General') + '</td><td>' + item.lectura_inicial + '</td><td>' + item.lectura_final + '</td><td><strong>' + item.litros + ' L</strong></td><td>' + (item.observaciones || '-') + '</td></tr>';
            }).join("");

            // Gráficas en Dashboard
            renderizarGraficas(db.consumos.slice(-8));

            // Bitácora
            document.getElementById("lista-bitacora").innerHTML = db.bitacora.map(function(b) {
                return '<div style="padding:6px 0;border-bottom:1px solid #e2e8f0;"><strong>' + b.usuario + ':</strong> ' + b.accion + ' <span style="color:#777;">(' + b.fecha + ')</span></div>';
            }).join("");

            pintarFugas();
        }

        function pintarFugas() {
            var filtro = document.getElementById("f-filtro").value;
            var puedeEditar = usuarioActual && (usuarioActual.rol === "admin" || usuarioActual.rol === "mantenimiento");

            var html = db.fugas.filter(function(f) {
                return filtro === "Todas" || f.estado === filtro;
            }).map(function(f) {
                var folioTxt = f.folio || ("FUG-" + (f.id_fuga || f.id || ""));
                var out = '<div class="caja" style="margin-top:10px;">';
                out += '<div><strong>' + folioTxt + ' • ' + f.ubicacion + '</strong> | Prioridad: ' + f.prioridad + ' | Estado: <strong>' + f.estado + '</strong></div>';
                out += '<div style="margin:6px 0;font-size:14px;">' + f.descripcion + '</div>';
                out += '<div style="font-size:12px;color:#666;">Reportado: ' + (f.fecha_reporte || '') + '</div>';
                if (f.fotografia) {
                    out += '<img src="' + f.fotografia + '" class="preview" alt="Evidencia">';
                }
                if (puedeEditar) {
                    out += '<select onchange="cambiarEstado(\'' + folioTxt + '\', this.value)" style="max-width:170px;margin-top:8px;">';
                    out += '<option value="Pendiente"' + (f.estado === "Pendiente" ? " selected" : "") + '>Pendiente</option>';
                    out += '<option value="En proceso"' + (f.estado === "En proceso" ? " selected" : "") + '>En proceso</option>';
                    out += '<option value="Reparada"' + (f.estado === "Reparada" ? " selected" : "") + '>Reparada</option>';
                    out += '</select>';
                }
                out += '</div>';
                return out;
            }).join("");

            document.getElementById("lista-fugas").innerHTML = html || '<p style="color:#666;">No hay fugas registradas.</p>';
        }

        function exportarCSV() {
            var csv = "Fecha,Cisterna,Inicial,Final,Consumo,Observaciones\n";
            db.consumos.forEach(function(c) {
                csv += c.fecha + ',"' + (c.nombre_cisterna || 'General') + '",' + c.lectura_inicial + "," + c.lectura_final + "," + c.litros + ',"' + (c.observaciones || '') + '"\n';
            });
            var blob = new Blob([csv], { type: "text/csv" });
            var a = document.createElement("a");
            a.href = URL.createObjectURL(blob);
            a.download = "reporte_gota_cero_cbtis166.csv";
            a.click();
        }
    </script>
</body>
</html>
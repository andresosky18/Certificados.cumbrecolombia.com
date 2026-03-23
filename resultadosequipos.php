<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Equipos - Cumbre</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="icon" type="/IMG/favicon.ico" href="/IMG/favicon.ico">
    <style>
        .blinking { animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
        .whatsapp-float { transition: all 0.3s ease; }
        .whatsapp-float:hover .tooltip { opacity: 1; }
    </style>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen items-center p-4 pt-28 pb-20">

      <header id="main-header" class="fixed top-0 left-0 w-full z-50 transition-all duration-300">
  <nav class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
    
    <a href="index.html" class="flex items-center">
      <img id="logo" src="" class="h-20 w-auto transition-all duration-300" alt="">
    </a>

    <div class="hidden md:flex items-center bg-white rounded-full shadow-lg p-2 space-x-2">

      <ul id="nav-links" class="flex items-center space-x-1 font-medium text-gray-800 px-2 mb-0">
        
        <li class="relative group list-none">
            <a href="https://cumbrecolombia.com/" class="flex items-center px-3 py-2 hover:text-orange-500 transition-colors">Inicio</a>
        </li>
        
      <li class="relative group list-none">
  <a href="#" class="flex items-center px-3 py-2 hover:text-orange-500 transition-colors cursor-pointer">
    Certificados <i data-lucide="chevron-down" class="w-4 h-4 ml-1"></i>
  </a>
  
  <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-56">
    <ul class="bg-white text-gray-800 shadow-md rounded-md border border-gray-100 overflow-hidden pl-0">
      <li class="list-none">
        <a href="https://certificados.cumbrecolombia.com/public/" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Cursos</a>
      </li>
      <li class="list-none">
        <a href="https://certificados.cumbrecolombia.com/examenes" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Exámenes</a>
      </li>
      <li class="list-none">
        <a href="https://certificados.cumbrecolombia.com/anclajes" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Anclajes</a>
      </li>
      <li class="list-none">
        <a href="https://certificados.cumbrecolombia.com/equipos" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Equipos</a>
      </li>
    </ul>
  </div>
</li>

        <li class="relative group list-none">
          <a href="#" class="flex items-center px-3 py-2 hover:text-orange-500 transition-colors cursor-pointer">
            Nuestros Servicios <i data-lucide="chevron-down" class="w-4 h-4 ml-1"></i>
          </a>
          <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-56">
             <ul class="bg-white text-gray-800 shadow-md rounded-md border border-gray-100 overflow-hidden pl-0">
                <li class="list-none"><a href="https://cumbrecolombia.com/Examenes.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Exámenes Médicos</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Alturas.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Curso en Alturas</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Confinados.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Espacios Confinados</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Equipos.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Inspección de Equipos</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Anclajes.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Anclajes y Líneas de Vida</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/bienestar.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Bienestar Empresarial</a></li>
             </ul>
          </div>
        </li>

        <li class="relative group list-none">
            <a href="https://cumbrecolombia.com/Instructores.html" class="flex items-center px-3 py-2 hover:text-orange-500 transition-colors">Instructores</a>
        </li>

        <li class="relative group list-none">
          <a href="#" class="flex items-center px-3 py-2 hover:text-orange-500 transition-colors cursor-pointer">
            Clientes <i data-lucide="chevron-down" class="w-4 h-4 ml-1"></i>
          </a>
          <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-56">
             <ul class="bg-white text-gray-800 shadow-md rounded-md border border-gray-100 overflow-hidden pl-0">
                <li class="list-none"><a href="https://cumbrecolombia.com/contacto.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Contáctanos</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Portafolio.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Portafolio</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/Encuesta.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">Encuesta de Satisfacción</a></li>
                <li class="list-none"><a href="https://cumbrecolombia.com/pqryf.html" class="block px-4 py-2 hover:bg-orange-50 hover:text-orange-600">PQRSyF</a></li>
             </ul>
          </div>
        </li>
      </ul>

      <div id="nav-buttons">
        <a href="http://somos.cumbrecolombia.com/login.html" 
           class="px-6 py-2.5 rounded-full bg-orange-500 text-white font-semibold hover:bg-orange-600 transition-colors duration-300 shadow-md hover:shadow-lg no-underline inline-block">
           Iniciar sesión
        </a>
      </div>

    </div> 
  </nav>
</header>

    <a href="#" class="whatsapp-float fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 shadow-xl animate-bounce-pulse">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="w-8 h-8">
        <div class="absolute -top-10 right-0 bg-gray-800 text-white text-xs rounded px-2 py-1 opacity-0 tooltip transition duration-300 pointer-events-none whitespace-nowrap">¿Necesitas ayuda?</div>
    </a>

    <div class="help-window fixed bottom-24 right-6 w-80 max-w-full bg-white rounded-2xl shadow-2xl p-5 border border-gray-200 hidden z-50">
        <div class="flex items-center justify-between mb-4 border-b pb-2">
            <p class="text-lg font-semibold text-gray-800">¿En qué podemos ayudarte?</p>
            <button class="close-window text-gray-500 hover:text-red-500 text-xl font-bold">&times;</button>
        </div>
        <ul class="space-y-2">
            <li><a href="https://wa.me/573224064354?text=Info%20Examen" target="_blank" class="block text-sm text-blue-600 hover:bg-blue-50 p-2 rounded transition">1. Examen Médico</a></li>
            <li><a href="https://wa.me/573224064354?text=Info%20Alturas" target="_blank" class="block text-sm text-blue-600 hover:bg-blue-50 p-2 rounded transition">2. Curso en Alturas</a></li>
            <li><a href="https://wa.me/573224064354?text=Info%20Equipos" target="_blank" class="block text-sm text-blue-600 hover:bg-blue-50 p-2 rounded transition">3. Inspección de Equipos</a></li>
        </ul>
    </div>

    <div class="w-full max-w-lg flex justify-center mt-4">
        <img src="/IMG/logon_caribe.png" alt="Logo Caribe" class="h-20 object-contain">
    </div>

    <div class="menu flex justify-center gap-2 mt-6 text-base flex-wrap md:flex-nowrap md:text-sm">
        <a href="https://certificados.cumbrecolombia.com/examenes" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition shadow-sm">Exámenes</a>
        <a href="https://certificados.cumbrecolombia.com/public/" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition shadow-sm">Alturas</a>
        <a href="https://certificados.cumbrecolombia.com/anclajes" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition shadow-sm">Anclajes</a>
        <a href="https://certificados.cumbrecolombia.com/equipos" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition shadow-sm ring-4 ring-red-200">Equipos</a>
    </div>

    <div class="mt-6 w-full max-w-7xl bg-white shadow-xl rounded-2xl p-4 overflow-hidden mb-10 border border-gray-100">
        <div class="flex items-center justify-between p-4 border-b">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="shield-check" class="text-red-500"></i> Inspección Técnica de Equipos
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-red-500 text-white uppercase text-xs font-bold tracking-wider">
                        <th class="p-4">Código</th>
                        <th class="p-4">Empresa</th>
                        <th class="p-4">Fecha Insp.</th>
                        <th class="p-4">Equipo / Marca</th>
                        <th class="p-4">Serie / Lote</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Vigencia</th>
                        <th class="p-4">Acción</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    <?php
                    include 'database.php';
                    if (isset($_GET['codigo'])) {
                        $codigo = $_GET['codigo'];
                        $stmt = $conn->prepare("SELECT CODIGO, EMPRESA, inspeccion, nombre_de_equipo, marca_del_equipo, SERIE, LOTE, autoriza_su_uso, VIGENCIA, LINK FROM equipos WHERE CODIGO = ?");
                        $stmt->bind_param("s", $codigo);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $statusColor = (strtoupper($row['autoriza_su_uso']) == 'SI') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                                echo "<tr class='border-b hover:bg-red-50/30 transition'>";
                                echo "<td class='p-4 font-bold text-gray-900'>{$row['CODIGO']}</td>";
                                echo "<td class='p-4'>{$row['EMPRESA']}</td>";
                                echo "<td class='p-4'>{$row['inspeccion']}</td>";
                                echo "<td class='p-4 font-medium'>{$row['nombre_de_equipo']}<br><span class='text-xs text-gray-500'>{$row['marca_del_equipo']}</span></td>";
                                echo "<td class='p-4 text-xs font-mono'>S: {$row['SERIE']}<br>L: {$row['LOTE']}</td>";
                                echo "<td class='p-4'><span class='px-2 py-1 rounded-full text-[10px] font-bold {$statusColor}'>{$row['autoriza_su_uso']}</span></td>";
                                echo "<td class='p-4 text-red-600 font-bold'>{$row['VIGENCIA']}</td>";
                                echo "<td class='p-4'>";
                                if ($row['LINK']) {
                                    echo "<a href='{$row['LINK']}' target='_blank' class='bg-gray-800 text-white px-3 py-2 rounded-lg hover:bg-black transition flex items-center gap-1 text-xs w-fit shadow-sm'>
                                            <i data-lucide='download' class='w-3 h-3'></i> PDF
                                          </a>";
                                } else {
                                    echo "<span class='text-gray-400 italic text-xs'>Sin Link</span>";
                                }
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center p-10 text-gray-400'>No se encontró ningún equipo con el código: <b class='text-gray-600'>$codigo</b></td></tr>";
                        }
                        $stmt->close();
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 w-full max-w-lg justify-center px-4">
        <a href="equipos.php" class="w-full">
            <button class="w-full bg-red-500 text-white px-6 py-4 rounded-2xl font-bold hover:bg-red-600 transition shadow-lg transform hover:-translate-y-1">
                Realizar otra consulta
            </button>
        </a>
    </div>

    <div class="sidebar fixed bottom-4 left-1/2 -translate-x-1/2 bg-gray-100/90 backdrop-blur-md p-2 rounded-2xl shadow-xl flex gap-2 border border-white z-40">
        <a href="https://certificados.cumbrecolombia.com/public/" class="flex flex-col items-center p-2 text-gray-700 hover:text-red-500 transition"><i data-lucide="home"></i><span class="text-[10px]">Inicio</span></a>
        <a href="#" onclick="openModal('certificados')" class="flex flex-col items-center p-2 text-gray-700 hover:text-red-500 transition"><i data-lucide="graduation-cap"></i><span class="text-[10px]">Certificados</span></a>
        <a href="https://cumbrecolombia.com/" class="flex flex-col items-center p-2 text-gray-700 hover:text-red-500 transition"><i data-lucide="log-in"></i><span class="text-[10px]">Regresar</span></a>
    </div>

    <div id="modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex justify-center items-center p-4">
        <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-md">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4 text-center text-gray-800"></h2>
            <ul id="modalList" class="space-y-3"></ul>
            <div class="flex justify-center mt-6">
                <button onclick="closeModal()" class="bg-red-500 text-white py-2 px-10 rounded-full font-bold hover:bg-red-600 transition shadow-md">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // WhatsApp Logic
        const whatsappButton = document.querySelector('.whatsapp-float');
        const helpWindow = document.querySelector('.help-window');
        const closeHelp = document.querySelector('.close-window');

        whatsappButton.addEventListener('click', (e) => {
            e.preventDefault();
            helpWindow.classList.toggle('hidden');
        });

        closeHelp.addEventListener('click', () => helpWindow.classList.add('hidden'));

        // Modal Logic
        function openModal(type) {
            const modal = document.getElementById("modal");
            const modalTitle = document.getElementById("modalTitle");
            const modalList = document.getElementById("modalList");
            if (type === "certificados") {
                modalTitle.textContent = "Certificados";
                modalList.innerHTML = `
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/public/" class="block p-3 bg-gray-50 rounded-xl hover:bg-red-50 text-red-600 font-medium">Cursos Alturas</a></li>
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/anclajes" class="block p-3 bg-gray-50 rounded-xl hover:bg-red-50 text-red-600 font-medium">Anclajes</a></li>
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/equipos" class="block p-3 bg-gray-50 rounded-xl hover:bg-red-50 text-red-600 font-medium">Equipos</a></li>
                `;
            }
            modal.classList.remove("hidden");
        }

        function closeModal() { document.getElementById("modal").classList.add("hidden"); }
    </script>
</body>
</html>
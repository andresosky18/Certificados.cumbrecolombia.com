<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de la Consulta - Cursos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="icon" type="/IMG/favicon.ico" href="/IMG/favicon.ico">
    <style>
        .blinking {
            animation: blinker 1.5s linear infinite;
        }
        @keyframes blinker {
            50% { opacity: 0; }
        }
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

    <div class="w-full max-w-lg flex justify-center mt-4">
        <img src="/IMG/logon_caribe.png" alt="Logo Caribe" class="h-20 object-contain">
    </div>
  
    <div class="menu flex justify-center gap-2 mt-6 text-base flex-wrap md:flex-nowrap md:text-sm">
        <a href="https://certificados.cumbrecolombia.com/examenes" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition">Exámenes</a>
        <a href="https://certificados.cumbrecolombia.com/public/" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition">Alturas</a>
        <a href="https://certificados.cumbrecolombia.com/public/" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition">Confinados</a>
        <a href="https://certificados.cumbrecolombia.com/equipos" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition">Equipos</a>
        <a href="https://certificados.cumbrecolombia.com/anclajes" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:scale-110 transition">Anclajes</a>
    </div>
            
    <div class="mt-6 w-full max-w-6xl bg-white shadow-lg rounded-2xl p-4 overflow-hidden mb-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-800 p-4 border-b flex items-center gap-2">
            <i data-lucide="search" class="text-orange-500"></i> Resultados De Tus Cursos
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-orange-500 text-white uppercase text-sm tracking-wider">
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Identificación</th>
                        <th class="p-4">Empresa</th>
                        <th class="p-4">Curso</th>
                        <th class="p-4">Fechas</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    <?php
                    include 'database.php';
                    
                    if (isset($_GET['cedula'])) {
                        $cedula = $_GET['cedula'];
                        $stmt = $conn->prepare("SELECT nombre_alumno, identidad_alumno, empresa, nombre_certificado, CONCAT(fecha_de_inicio, ' - ', fecha_de_fin) AS fechas, url FROM certificados WHERE identidad_alumno = ?");
                        $stmt->bind_param("s", $cedula);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='border-b hover:bg-gray-50 transition'>";
                                echo "<td class='p-4 font-medium'>{$row['nombre_alumno']}</td>";
                                echo "<td class='p-4 font-mono'>{$row['identidad_alumno']}</td>";
                                echo "<td class='p-4'>{$row['empresa']}</td>";
                                echo "<td class='p-4'>{$row['nombre_certificado']}</td>";
                                echo "<td class='p-4'>{$row['fechas']}</td>";
                                echo "<td class='p-4'>";
                                if ($row['url']) {
                                    echo "<a href='{$row['url']}' target='_blank' class='bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition flex items-center justify-center gap-2 w-fit'>
                                            <i data-lucide='download' class='w-4 h-4'></i> Descargar
                                          </a>";
                                } else {
                                    echo "<span class='text-red-500 font-semibold blinking'>Certificado en proceso...</span>";
                                }
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center p-8 text-gray-500'>No se encontraron certificados para el documento ingresado.</td></tr>";
                        }
                        $stmt->close();
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 w-full max-w-lg justify-center">
        <a href="index.php" class="w-full">
            <button class="w-full bg-orange-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                Realizar otra consulta
            </button>
        </a>
        <button onclick="mostrarConsulta()" class="w-full bg-blue-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-blue-600 transition shadow-md flex items-center justify-center gap-2">
            <i data-lucide="external-link" class="w-5 h-5"></i> Ministerio de Trabajo
        </button>
    </div>

    <div id="consultaFrame" class="mt-8 hidden w-full max-w-6xl h-[700px] border-4 border-white bg-white rounded-2xl overflow-hidden shadow-2xl relative">
        <button onclick="cerrarConsulta()" class="absolute top-2 right-2 bg-red-500 text-white p-2 rounded-full z-10 shadow-lg">
            <i data-lucide="x"></i>
        </button>
        <iframe id="iframeConsulta" src="" class="w-full h-full border-none"></iframe>
    </div>

    <div class="sidebar fixed bottom-4 left-1/2 -translate-x-1/2 bg-gray-100/90 backdrop-blur-md p-2 rounded-2xl shadow-xl flex gap-2 border border-white z-40">
        <a href="https://certificados.cumbrecolombia.com/public/" class="flex flex-col items-center p-2 text-gray-700 hover:text-orange-500 transition"><i data-lucide="home"></i><span class="text-[10px]">Inicio</span></a>
        <a href="#" onclick="openModal('certificados')" class="flex flex-col items-center p-2 text-gray-700 hover:text-orange-500 transition"><i data-lucide="graduation-cap"></i><span class="text-[10px]">Certificados</span></a>
        <a href="#" onclick="openModal('servicios')" class="flex flex-col items-center p-2 text-gray-700 hover:text-orange-500 transition"><i data-lucide="settings"></i><span class="text-[10px]">Servicios</span></a>
        <a href="https://migestor.cumbrecolombia.com/gestion/" class="flex flex-col items-center p-2 text-gray-700 hover:text-orange-500 transition"><i data-lucide="briefcase"></i><span class="text-[10px]">Login</span></a>
        <a href="https://cumbrecolombia.com/" class="flex flex-col items-center p-2 text-gray-700 hover:text-orange-500 transition"><i data-lucide="log-in"></i><span class="text-[10px]">Regresar</span></a>
    </div>

    <div id="modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] flex justify-center items-center p-4">
        <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-md">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4 text-center text-gray-800"></h2>
            <ul id="modalList" class="space-y-3"></ul>
            <div class="flex justify-center mt-6">
                <button onclick="closeModal()" class="bg-red-500 text-white py-2 px-8 rounded-full font-bold hover:bg-red-600 transition">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function mostrarConsulta() {
            document.getElementById("iframeConsulta").src = "https://app2.mintrabajo.gov.co/CentrosEntrenamiento/consulta_ext.aspx";
            document.getElementById("consultaFrame").classList.remove("hidden");
            window.scrollTo({ top: document.getElementById("consultaFrame").offsetTop - 100, behavior: 'smooth' });
        }

        function cerrarConsulta() {
            document.getElementById("consultaFrame").classList.add("hidden");
            document.getElementById("iframeConsulta").src = "";
        }

        function openModal(type) {
            const modal = document.getElementById("modal");
            const modalTitle = document.getElementById("modalTitle");
            const modalList = document.getElementById("modalList");

            if (type === "certificados") {
                modalTitle.textContent = "Certificados";
                modalList.innerHTML = `
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/public/" class="block p-3 bg-gray-50 rounded-xl hover:bg-blue-50 text-blue-600 font-medium">Cursos de Alturas</a></li>
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/examenes" class="block p-3 bg-gray-50 rounded-xl hover:bg-blue-50 text-blue-600 font-medium">Exámenes Médicos</a></li>
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/anclajes" class="block p-3 bg-gray-50 rounded-xl hover:bg-blue-50 text-blue-600 font-medium">Anclajes</a></li>
                    <li class="list-none"><a href="https://certificados.cumbrecolombia.com/equipos" class="block p-3 bg-gray-50 rounded-xl hover:bg-blue-50 text-blue-600 font-medium">Equipos</a></li>
                `;
            } else if (type === "servicios") {
                modalTitle.textContent = "Nuestros Servicios";
                modalList.innerHTML = `
                    <li class="list-none"><a href="https://cumbrecolombia.com/Examenes.html" class="block p-3 bg-gray-50 rounded-xl hover:bg-orange-50 text-orange-600 font-medium">Exámenes Médicos</a></li>
                    <li class="list-none"><a href="https://cumbrecolombia.com/Confinados.html" class="block p-3 bg-gray-50 rounded-xl hover:bg-orange-50 text-orange-600 font-medium">Cursos Espacios Confinados</a></li>
                    <li class="list-none"><a href="https://cumbrecolombia.com/Alturas.html" class="block p-3 bg-gray-50 rounded-xl hover:bg-orange-50 text-orange-600 font-medium">Cursos de Alturas</a></li>
                `;
            }
            modal.classList.remove("hidden");
        }

        function closeModal() {
            document.getElementById("modal").classList.add("hidden");
        }
    </script>
</body>
</html>
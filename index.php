<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificados Cumbre - Validación</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/css/main.css">
    <link rel="icon" type="/IMG/favicon.ico" href="/IMG/favicon.ico">
    <style>
        /* Bloqueo de scroll global para mantener diseño de una sola pantalla */
        body, html {
            overflow: hidden;
            height: 100%;
        }

        /* Sidebar Inferior Estilizado */
        .sidebar {
            position: fixed;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(238, 236, 238, 0.9);
            backdrop-filter: blur(8px);
            padding: 8px 12px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: row;
            gap: 10px;
            width: auto;
            z-index: 100;
            transition: all 0.3s ease-in-out;
        }

        .sidebar a {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            font-size: 10px;
            color: #333;
            text-decoration: none;
            padding: 6px;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
            width: 55px;
        }

        .sidebar a i {
            font-size: 20px;
            margin-bottom: 3px;
        }

        .sidebar a:hover {
            background: #4d464e;
            color: white;
            transform: scale(1.08);
        }

        /* Animación para el botón de WhatsApp */
        .animate-bounce-pulse {
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(-5%); }
            50% { transform: none; }
        }

        @media (max-width: 768px) {
            .sidebar { width: 90%; justify-content: space-around; }
            .menu { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; width: 90%; margin: 0 auto; }
        }
    </style>
</head>

<body class="bg-white flex flex-col h-screen">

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

    <main class="flex flex-1 overflow-hidden relative">
        <div class="flex-1 px-8 py-4 flex flex-col justify-center overflow-y-auto">
            <div class="flex justify-center mb-4">
                <img src="/IMG/logon_caribe.png" alt="Logo Grupo Cumbre" class="h-16">
            </div>

            <div class="menu flex justify-center gap-2 mb-6 flex-wrap">
                <a href="https://certificados.cumbrecolombia.com/examenes" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-bold hover:scale-105 transition text-xs shadow-md">Exámenes</a>
                <a href="https://certificados.cumbrecolombia.com/public/" class="bg-orange-500 text-white px-4 py-2 rounded-lg font-bold hover:scale-105 transition text-xs shadow-md">Alturas</a>
                <a href="https://certificados.cumbrecolombia.com/public/" class="bg-green-500 text-white px-4 py-2 rounded-lg font-bold hover:scale-105 transition text-xs shadow-md">Confinados</a>
                <a href="https://certificados.cumbrecolombia.com/equipos" class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold hover:scale-105 transition text-xs shadow-md">Equipos</a>
                <a href="https://certificados.cumbrecolombia.com/anclajes" class="bg-yellow-500 text-white px-4 py-2 rounded-lg font-bold hover:scale-105 transition text-xs shadow-md">Anclajes</a>
            </div>

            <h1 class="text-center text-2xl font-black text-gray-800 uppercase mb-6 tracking-tighter">Validación de Certificados</h1>

            <form action="resultados.php" method="GET" class="max-w-lg mx-auto w-full mb-16">
                <div class="bg-white shadow-2xl rounded-3xl p-10 border border-gray-100">
                    <div class="mb-6">
                        <label class="block font-bold mb-2 text-gray-700">Tipo de Documento</label>
                        <div class="relative">
                            <img src="/IMG/user.png" class="absolute left-4 top-3.5 h-5 opacity-60">
                            <select name="tipo" class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none bg-gray-50 text-base" required>
                                <option value="CC">CC</option>
                                <option value="CE">CE</option>
                                <option value="PPT">PPT</option>
                                <option value="PEP">PEP</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-8">
                        <label class="block font-bold mb-2 text-gray-700">Número</label>
                        <div class="relative">
                            <img src="/IMG/numeroo.png" class="absolute left-4 top-3.5 h-5 opacity-60">
                            <input type="number" name="cedula" class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none bg-gray-50 text-base" placeholder="Número" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-orange-500 text-white font-black py-4 rounded-2xl hover:bg-orange-600 shadow-lg transition-all text-base uppercase tracking-widest">
                        CONSULTAR
                    </button>
                </div>
            </form>
        </div>

        <div class="hidden md:flex flex-1 h-full">
            <img src="/IMG/Group13.png" class="object-cover w-full h-full opacity-90">
        </div>
    </main>

    <div class="sidebar">
        <a href="https://certificados.cumbrecolombia.com/public/"><i data-lucide="home"></i> <span>Inicio</span></a>
        <a href="#" onclick="openModal('certificados')"><i data-lucide="graduation-cap"></i> <span>Certificados</span></a>
        <a href="#" onclick="openModal('servicios')"><i data-lucide="settings"></i> <span>Servicios</span></a>
        <a href="https://migestor.cumbrecolombia.com/gestion/"><i data-lucide="briefcase"></i> <span>Login</span></a>
        <a href="https://cumbrecolombia.com/"><i data-lucide="log-in"></i> <span>Regresar</span></a>
    </div>

    <a href="https://wa.me/573224064354" class="animate-bounce-pulse fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 shadow-2xl transition hover:scale-110">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="w-8 h-8">
    </a>

    <div id="modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center z-[200]">
        <div class="bg-white p-6 rounded-lg shadow-lg w-11/12 md:w-1/2">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4 text-center"></h2>
            <ul id="modalList" class="space-y-3"></ul>
            <div class="flex justify-center mt-4">
                <button onclick="closeModal()" class="bg-red-500 text-white py-2 px-4 rounded-full">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function openModal(type) {
            const modal = document.getElementById("modal");
            const modalTitle = document.getElementById("modalTitle");
            const modalList = document.getElementById("modalList");

            if (type === "certificados") {
                modalTitle.textContent = "Certificados";
                modalList.innerHTML = `
                    <li><a href="https://certificados.cumbrecolombia.com/public/" class="text-blue-500 hover:underline">Cursos de Alturas</a></li>
                    <li><a href="https://certificados.cumbrecolombia.com/examenes" class="text-blue-500 hover:underline">Exámenes Médicos</a></li>
                    <li><a href="https://certificados.cumbrecolombia.com/anclajes" class="text-blue-500 hover:underline">Anclajes</a></li>
                    <li><a href="https://certificados.cumbrecolombia.com/equipos" class="text-blue-500 hover:underline">Equipos</a></li>
                `;
            } else if (type === "servicios") {
                modalTitle.textContent = "Servicios";
                modalList.innerHTML = `
                    <li><a href="https://cumbrecolombia.com/Examenes.html" class="text-blue-500 hover:underline">Exámenes Médicos</a></li>
                    <li><a href="https://cumbrecolombia.com/Confinados.html" class="text-blue-500 hover:underline">Curso en Espacios Confinados</a></li>
                    <li><a href="https://cumbrecolombia.com/Alturas.html" class="text-blue-500 hover:underline">Cursos de Alturas</a></li>
                    <li><a href="https://cumbrecolombia.com/Anclajes.html" class="text-blue-500 hover:underline">Puntos de Anclajes</a></li>
                    <li><a href="https://cumbrecolombia.com/Equipos.html" class="text-blue-500 hover:underline">Inspección de Equipos</a></li>
                `;
            }
            modal.classList.remove("hidden");
        }

        function closeModal() {
            document.getElementById("modal").classList.add("hidden");
        }

        window.onclick = function(event) {
            const modal = document.getElementById("modal");
            if (event.target == modal) closeModal();
        }
    </script>
</body>
</html>
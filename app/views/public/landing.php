<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompla Insumos | Para un campo más productivo</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#173901',
                            green: '#2e6b01',
                            light: '#4ade80',
                            yellow: '#FFCE00',
                            bg: '#fbfdf8',
                            banner: '#eef8eb'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        heading: ['Montserrat', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fbfdf8; color: #333; }
        h1, h2, h3, h4 { font-family: 'Montserrat', sans-serif; }
        .hero-bg {
            background-image: linear-gradient(to right, rgba(251,253,248, 0.95) 0%, rgba(251,253,248, 0.8) 50%, rgba(251,253,248, 0) 100%), url('/images/landing/hero.png');
            background-size: cover;
            background-position: center right;
        }
        @media (max-width: 768px) {
            .hero-bg {
                background-image: linear-gradient(to bottom, rgba(251,253,248, 0.95) 0%, rgba(251,253,248, 0.85) 60%, rgba(251,253,248, 0.4) 100%), url('/images/landing/hero.png');
            }
        }
        .section-title {
            position: relative;
            display: inline-block;
            color: #173901;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2rem;
            text-align: center;
            width: 100%;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Top Logo area -->
    <div class="w-full text-center py-6 bg-transparent relative z-10">
        <img src="/images/logo.png" alt="Dompla Insumos" class="h-20 mx-auto drop-shadow-md">
    </div>

    <!-- Hero Section -->
    <section class="hero-bg min-h-[600px] flex items-center relative z-0 mt-[-100px] pt-[120px] pb-16">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="max-w-2xl">
                <h1 class="text-4xl lg:text-5xl font-black text-brand-dark leading-tight mb-2">
                    INSUMOS DE CALIDAD
                </h1>
                <h2 class="text-3xl lg:text-4xl font-black text-brand-green leading-tight mb-6">
                    PARA UN CAMPO MÁS PRODUCTIVO
                </h2>
                
                <p class="text-lg lg:text-xl font-medium text-gray-700 mb-10 max-w-xl">
                    En Dompla Insumos te ofrecemos productos de calidad, asesoría técnica y abastecimiento confiable para que tus cultivos produzcan más y mejor.
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10 text-center md:text-left">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-2">
                        <i class="fa-solid fa-seedling text-brand-green text-2xl"></i>
                        <span class="text-sm font-semibold text-brand-dark leading-tight">Productos de calidad</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-2">
                        <i class="fa-solid fa-user-tie text-brand-green text-2xl"></i>
                        <span class="text-sm font-semibold text-brand-dark leading-tight">Asesoría técnica personalizada</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-2">
                        <i class="fa-solid fa-truck-fast text-brand-green text-2xl"></i>
                        <span class="text-sm font-semibold text-brand-dark leading-tight">Abastecimiento confiable</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-2">
                        <i class="fa-solid fa-handshake-angle text-brand-green text-2xl"></i>
                        <span class="text-sm font-semibold text-brand-dark leading-tight">Comprometidos con el campo</span>
                    </div>
                </div>

                <a href="https://wa.me/584227797152" class="inline-flex items-center gap-3 bg-brand-green text-white font-bold text-lg px-8 py-4 rounded-full shadow-lg hover:bg-brand-dark transition transform hover:scale-105">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                    Escríbenos por WhatsApp
                    <div class="bg-brand-yellow text-brand-dark w-8 h-8 rounded-full flex items-center justify-center ml-2">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Problemas Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="section-title text-2xl md:text-3xl">¿TU CULTIVO NO ESTÁ RINDIENDO COMO DEBERÍA?</h2>
            <p class="text-center text-gray-600 mb-12 font-medium">Muchos productores enfrentan los mismos problemas:</p>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 text-center max-w-5xl mx-auto mb-12">
                <div class="flex flex-col items-center">
                    <div class="text-brand-green text-4xl mb-4"><i class="fa-solid fa-arrow-trend-down"></i></div>
                    <p class="font-semibold text-sm">Bajo rendimiento en la cosecha</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brand-green text-4xl mb-4"><i class="fa-solid fa-box-open"></i></div>
                    <p class="font-semibold text-sm">Insumos que no generan resultados reales</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brand-green text-4xl mb-4"><i class="fa-solid fa-person-circle-question"></i></div>
                    <p class="font-semibold text-sm">Falta de asesoría técnica confiable</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brand-green text-4xl mb-4"><i class="fa-solid fa-circle-dollar-to-slot"></i></div>
                    <p class="font-semibold text-sm">Pérdida de dinero en aplicaciones incorrectas</p>
                </div>
                <div class="flex flex-col items-center col-span-2 md:col-span-1">
                    <div class="text-brand-green text-4xl mb-4"><i class="fa-solid fa-plant-wilt"></i></div>
                    <p class="font-semibold text-sm">El suelo se desgasta más rápido</p>
                </div>
            </div>

            <div class="bg-brand-banner border border-brand-green rounded-xl py-4 px-6 max-w-4xl mx-auto text-center flex items-center justify-center gap-4 shadow-sm">
                <i class="fa-solid fa-leaf text-brand-green text-2xl"></i>
                <p class="text-brand-dark font-bold text-lg md:text-xl">El problema no es tu trabajo... es lo que estás usando en tu campo.</p>
            </div>
        </div>
    </section>

    <!-- Por qué elegirnos Section -->
    <section class="py-16 bg-brand-bg">
        <div class="container mx-auto px-6">
            <h2 class="section-title text-2xl md:text-3xl">¿POR QUÉ ELEGIR DOMPLA INSUMOS?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 max-w-6xl mx-auto mt-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="font-bold text-brand-dark mb-2">PRODUCTOS SELECCIONADOS</h3>
                    <p class="text-xs text-gray-600">Trabajamos con marcas reconocidas y productos de alto desempeño.</p>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-spa"></i>
                    </div>
                    <h3 class="font-bold text-brand-dark mb-2">ASESORÍA TÉCNICA</h3>
                    <p class="text-xs text-gray-600">Te orientamos para usar el insumo adecuado en cada etapa del cultivo.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h3 class="font-bold text-brand-dark mb-2">MEJORES RESULTADOS</h3>
                    <p class="text-xs text-gray-600">Más rendimiento, mayor calidad y cosechas rentables.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                    <h3 class="font-bold text-brand-dark mb-2">ABASTECIMIENTO CONFIABLE</h3>
                    <p class="text-xs text-gray-600">Entregas oportunas para productores y proyectos agrícolas.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3 class="font-bold text-brand-dark mb-2">COMPROMISO CON EL CAMPO</h3>
                    <p class="text-xs text-gray-600">No solo le vendemos insumos, acompañamos su crecimiento y desarrollo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Catálogo Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-center gap-4 mb-10">
                <i class="fa-solid fa-leaf text-brand-green"></i>
                <h2 class="text-2xl md:text-3xl font-black text-brand-dark uppercase text-center m-0">TODO LO QUE NECESITAS PARA TU CAMPO EN UN SOLO LUGAR</h2>
                <i class="fa-solid fa-leaf text-brand-green"></i>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 max-w-6xl mx-auto mb-12">
                <!-- Semillas -->
                <div class="bg-brand-bg rounded-2xl overflow-hidden shadow-sm border border-gray-100 text-center pb-6 hover:shadow-md transition">
                    <div class="h-40 bg-gray-200 w-full mb-4 overflow-hidden">
                        <img src="/images/landing/semillas.png" alt="Semillas" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-brand-dark px-4 mb-2 uppercase text-sm">SEMILLAS<br>DE CALIDAD</h3>
                    <p class="text-xs text-gray-600 px-4">Alto poder germinativo y variedades de alto rendimiento.</p>
                </div>
                
                <!-- Fertilizantes -->
                <div class="bg-brand-bg rounded-2xl overflow-hidden shadow-sm border border-gray-100 text-center pb-6 hover:shadow-md transition">
                    <div class="h-40 bg-gray-200 w-full mb-4 overflow-hidden">
                        <img src="/images/landing/fertilizantes.png" alt="Fertilizantes" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-brand-dark px-4 mb-2 uppercase text-sm">FERTILIZANTES<br>GRANULADOS Y LÍQUIDOS</h3>
                    <p class="text-xs text-gray-600 px-4">Nutrición completa para cada etapa del cultivo.</p>
                </div>

                <!-- Fungicidas -->
                <div class="bg-brand-bg rounded-2xl overflow-hidden shadow-sm border border-gray-100 text-center pb-6 hover:shadow-md transition">
                    <div class="h-40 bg-gray-200 w-full mb-4 overflow-hidden">
                        <img src="/images/landing/fungicidas.png" alt="Fungicidas" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-brand-dark px-4 mb-2 uppercase text-sm">FUNGICIDAS E<br>INSECTICIDAS</h3>
                    <p class="text-xs text-gray-600 px-4">Protección efectiva contra plagas y enfermedades.</p>
                </div>

                <!-- Bioestimulantes -->
                <div class="bg-brand-bg rounded-2xl overflow-hidden shadow-sm border border-gray-100 text-center pb-6 hover:shadow-md transition">
                    <div class="h-40 bg-gray-200 w-full mb-4 overflow-hidden">
                        <img src="/images/landing/bioestimulantes.png" alt="Bioestimulantes" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-brand-dark px-4 mb-2 uppercase text-sm">BIOESTIMULANTES Y<br>NUTRICIÓN FOLIAR</h3>
                    <p class="text-xs text-gray-600 px-4">Mayor desarrollo, vigor y productividad.</p>
                </div>

                <!-- Enmiendas -->
                <div class="bg-brand-bg rounded-2xl overflow-hidden shadow-sm border border-gray-100 text-center pb-6 hover:shadow-md transition">
                    <div class="h-40 bg-gray-200 w-full mb-4 overflow-hidden">
                        <img src="/images/landing/enmiendas.png" alt="Enmiendas orgánicas" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-brand-dark px-4 mb-2 uppercase text-sm">ENMIENDAS<br>ORGÁNICAS</h3>
                    <p class="text-xs text-gray-600 px-4">Mejora la estructura del suelo y su fertilidad.</p>
                </div>
            </div>

            <div class="bg-brand-banner rounded-lg py-4 px-6 max-w-4xl mx-auto text-center flex items-center justify-center gap-3">
                <i class="fa-solid fa-truck text-brand-green text-xl"></i>
                <p class="text-brand-dark font-medium md:text-lg">Abastecimiento directo para productores y proyectos agrícolas.</p>
            </div>
        </div>
    </section>

    <!-- Aliados Section -->
    <section class="py-12 bg-white border-t border-gray-100 w-full">
        <div class="container mx-auto px-4 md:px-6 max-w-7xl">
            <div class="w-full relative rounded-2xl overflow-hidden shadow-lg border border-gray-100 transition-transform duration-500 hover:shadow-xl">
                <img src="/images/landing/BannerAliadosDomplaInsumos.png" alt="Nuestras Casas Comerciales Aliadas" class="w-full h-auto object-cover">
            </div>
        </div>
    </section>

    <!-- Cómo empezar Section -->
    <section class="py-16 bg-brand-bg">
        <div class="container mx-auto px-6">
            <h2 class="section-title text-2xl md:text-3xl">¿CÓMO EMPEZAR?</h2>
            
            <div class="flex flex-col md:flex-row justify-center items-start gap-8 max-w-5xl mx-auto mt-10 relative">
                <!-- Line connector for desktop -->
                <div class="hidden md:block absolute top-8 left-[10%] right-[10%] h-0.5 border-t-2 border-dashed border-brand-green z-0"></div>

                <div class="flex flex-col items-center text-center relative z-10 w-full md:w-1/4">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mb-4 relative">
                        <i class="fa-brands fa-whatsapp"></i>
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-brand-yellow text-brand-dark rounded-full text-xs font-bold flex items-center justify-center border-2 border-white">1</div>
                    </div>
                    <p class="font-bold text-sm text-brand-dark">Escríbenos<br>por WhatsApp</p>
                </div>

                <div class="flex flex-col items-center text-center relative z-10 w-full md:w-1/4">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mb-4 relative">
                        <i class="fa-solid fa-seedling"></i>
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-brand-yellow text-brand-dark rounded-full text-xs font-bold flex items-center justify-center border-2 border-white">2</div>
                    </div>
                    <p class="font-bold text-sm text-brand-dark">Cuéntanos qué<br>estás cultivando</p>
                </div>

                <div class="flex flex-col items-center text-center relative z-10 w-full md:w-1/4">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mb-4 relative">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-brand-yellow text-brand-dark rounded-full text-xs font-bold flex items-center justify-center border-2 border-white">3</div>
                    </div>
                    <p class="font-bold text-sm text-brand-dark">Te recomendamos<br>el insumo adecuado</p>
                </div>

                <div class="flex flex-col items-center text-center relative z-10 w-full md:w-1/4">
                    <div class="w-16 h-16 bg-brand-dark text-white rounded-full flex items-center justify-center text-2xl mb-4 relative">
                        <i class="fa-solid fa-box"></i>
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-brand-yellow text-brand-dark rounded-full text-xs font-bold flex items-center justify-center border-2 border-white">4</div>
                    </div>
                    <p class="font-bold text-sm text-brand-dark">Recibes cotización<br>y disponibilidad</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Action -->
    <section class="bg-brand-dark py-12 border-t-[16px] border-brand-green">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between max-w-5xl mx-auto">
                <div class="md:w-1/2 mb-8 md:mb-0 text-center md:text-left text-white">
                    <h2 class="text-3xl md:text-4xl font-black mb-2 leading-tight">TU CAMPO PUEDE PRODUCIR MÁS...</h2>
                    <h3 class="text-2xl md:text-3xl font-black text-brand-yellow mb-4 leading-tight">CON LOS INSUMOS CORRECTOS</h3>
                    <p class="text-gray-300 mb-8 max-w-md mx-auto md:mx-0">No sigas dependiendo de productos genéricos. Da el siguiente paso con asesoría y abastecimiento confiable.</p>
                    
                    <a href="https://wa.me/584227797152" class="inline-flex items-center gap-3 bg-brand-yellow text-brand-dark font-black text-lg px-8 py-4 rounded-full shadow-lg hover:bg-white transition transform hover:scale-105">
                        <i class="fa-brands fa-whatsapp text-2xl"></i>
                        HABLAR CON DOMPLA INSUMOS
                    </a>
                    
                    <div class="mt-6 flex items-center justify-center md:justify-start gap-2 text-sm text-gray-300">
                        <i class="fa-solid fa-shield-halved text-brand-light"></i>
                        <span>Asesoría personalizada y atención rápida</span>
                    </div>
                </div>
                
                <div class="md:w-1/2 relative flex justify-center">
                    <!-- Placeholder para la imagen de los productos amontonados del mockup -->
                    <div class="bg-white/10 p-8 rounded-3xl backdrop-blur-sm border border-white/20 shadow-2xl relative w-full max-w-md">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white rounded-lg p-4 flex flex-col items-center justify-center text-center h-32 transform -rotate-2 shadow-lg">
                                <i class="fa-solid fa-sack-dollar text-3xl text-brand-green mb-2"></i>
                                <span class="font-bold text-xs">FERTILIZANTE<br>GRANULADO</span>
                            </div>
                            <div class="bg-white rounded-lg p-4 flex flex-col items-center justify-center text-center h-32 transform rotate-3 shadow-lg">
                                <i class="fa-solid fa-seedling text-3xl text-brand-green mb-2"></i>
                                <span class="font-bold text-xs">SEMILLAS</span>
                            </div>
                            <div class="bg-white rounded-lg p-4 flex flex-col items-center justify-center text-center h-32 transform rotate-1 shadow-lg">
                                <i class="fa-solid fa-flask text-3xl text-brand-green mb-2"></i>
                                <span class="font-bold text-xs">BIOESTIMULANTE</span>
                            </div>
                            <div class="bg-white rounded-lg p-4 flex flex-col items-center justify-center text-center h-32 transform -rotate-1 shadow-lg">
                                <i class="fa-solid fa-leaf text-3xl text-brand-green mb-2"></i>
                                <span class="font-bold text-xs">ENMIENDA<br>ORGÁNICA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Very Bottom Footer -->
    <footer class="bg-white py-6 border-t border-gray-200">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 gap-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-leaf text-brand-green"></i>
                    <span class="font-bold text-brand-dark">Dompla Insumos &copy; <?php echo date('Y'); ?></span>
                </div>
                <div class="flex gap-6">
                    <a href="/login" class="hover:text-brand-green font-medium">Acceso Privado</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chat Widget IA -->
    <link rel="stylesheet" href="/css/chat-widget.css">
    <script src="/js/chat-widget.js"></script>
</body>
</html>

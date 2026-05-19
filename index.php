<?php include 'includes/header.php'; ?>

<div class="container">
    <aside class="glass-card">
        <div class="profile-header">
            <img src="asset/img/spiterman.jpg" alt="Kevin Alexander Diaz Curco" class="profile-img">
            <h1 class="name">Kevin Alexander<br>Diaz Curco</h1> 
            <p class="title" data-key="Estudiante">Software Developer Student</p> 
        </div>

        <div class="info-list">
            <div class="info-item">
    <span class="info-label">Email</span>
    <span id="user-email">Kevin2006534@gmail.com</span> 
    <button onclick="copiarEmail()" style="margin-left:10px; cursor:pointer; font-size: 0.8rem;">Copiar</button>
</div>
            <div class="info-item">
                <span class="info-label">Teléfono</span>
                <span>+593 97 983 6775</span> 
            </div>
            <div class="info-item">
                <span class="info-label">Ubicación</span>
                <span>Calle w, La Leticia</span> 
            </div>
            <div class="info-item">
                <span class="info-label">Identificación</span>
                <span>1756271050</span> 
            </div>
        </div>

        <div class="info-list">
            <div class="info-item">
                <span class="info-label">Idiomas</span>
                <span>Español (Nativo)</span> 
                <span>Inglés (Estudiante)</span> 
            </div>
        </div>
    </aside>

    <main class="main-section">
        
        <section class="content-card">
            <h2>Perfil Profesional</h2> 
            <p>
                Estudiante de desarrollo de software enfocado en la construcción de soluciones eficientes. 
                Cuento con formación sólida en <strong>Java</strong> y <strong>JavaScript</strong>, con capacidad para integrar 
                lógica de bases de datos con interfaces funcionales y audaces. 
            </p>
        </section>

        <section class="content-card">
            <h2>Stack Tecnológico</h2> 
            <div class="tech-grid">
                <div class="tech-badge">Java SE</div> 
                <div class="tech-badge">JavaScript</div> 
                <div class="tech-badge">HTML5/CSS3</div> 
                <div class="tech-badge">SQL Bases de Datos</div> 
                <div class="tech-badge">Lógica de Backend</div> 
                <div class="tech-badge">UI/UX Interactivo</div> 
            </div>
        </section>

        <section class="content-card">
            <h2>Experiencia Destacada</h2> 
            <div class="timeline-item">
                <div class="timeline-date">2025</div> 
                <div class="timeline-title">Proyectos Académicos</div> 
                <ul>
                    <li>Sistemas de gestión de inventario desarrollados en Java con menús dinámicos. </li>
                    <li>Creación de interfaces con efectos visuales y alta interactividad mediante JavaScript. </li>
                </ul>
            </div>
        </section>

        <section class="content-card">
            <h2>Formación Académica</h2> 
            <div class="timeline-item">
                <div class="timeline-date">2024</div> 
                <div class="timeline-title">Bachillerato Técnico en Informática</div> 
                <p style="color: var(--text-dim); font-size: 0.9rem;">Unidad Educativa Patrimonio de la Humanidad</p> 
            </div>
        </section>

        <section class="content-card">
            <h2>Habilidades Blandas</h2> 
            <div class="tech-grid">
                <div class="tech-badge" style="color: var(--texto)">Liderazgo</div> 
                <div class="tech-badge" style="color: var(--texto)">Comunicación</div> 
                <div class="tech-badge" style="color: var(--texto)">Gestión del Tiempo</div> 
                <div class="tech-badge" style="color: var(--texto)">Trabajo en Equipo</div> 
            </div>
        </section>

        <section class="content-card">
            <h2>Referencias</h2> 
            <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 12px;">
                <p><strong>FRANCISCO DIAZ</strong> - Ensigna</p> 
                <p style="color: var(--secondary);">+593 99 833 3434</p> 
            </div>
        </section>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEMA - Contatos</title>
    <link rel="stylesheet" href="../css/contacts2.css">
    <link rel="icon" href="../images/icon-site.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  </head>
  <body>
    <?php
    session_start();
    include '../server.php';

    // Variáveis default
    $profile_photo_url = null; 
    $img_style_header = "style='width: 38px; height: 38px; border-radius: 50%; object-fit: cover; vertical-align: middle;'";

    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
      $username = $_SESSION['username'];
      $sql = mysql_query("SELECT profile_picture_url FROM tb_register WHERE username = '$username'"); 
      
      if ($sql && $linha = mysql_fetch_assoc($sql)) {
        $db_photo_url = $linha['profile_picture_url'];
        
        if (isset($db_photo_url) && !empty($db_photo_url) && strpos($db_photo_url, 'uploads/') !== false) {
          $profile_photo_url = '../' . $db_photo_url; 
        } 
      }
    }
  ?>
           
    <div class="header">
      <div class="left">
        <a href="../index.php">
          <img class="icon" src="../images/sema.png" alt="icon">
        </a>
      </div>

      <div class="right">
        <!-- Botão de alternância de tema -->
        <button class="theme-toggle" id="themeToggle" aria-label="Alternar tema">
          <i class="fas fa-sun"></i>
          <i class="fas fa-moon"></i>
        </button>
        
        <a class="areas-text" href="../index.php">                    
          <i class="fas fa-house-user"></i>                   
          HOME                     
        </a>

        <a class="areas-text" href="location.php">
          <i class="fas fa-map-marker-alt"></i>
          LOCALIZAÇÃO
        </a>

        <a class="areas-text" href="orientations.php">
          <i class="fas fa-book-open"></i>
          ORIENTAÇÕES
        </a>

        <a class="areas-text" href="contacts.php">
          <i class="fas fa-phone-alt"></i>
          CONTATOS
        </a>

        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
          <a class="areas-text" href="profile.php">
            <?php if ($profile_photo_url !== null): ?>
              <img 
                src="<?php echo htmlspecialchars($profile_photo_url); ?>" 
                alt="Foto de Perfil" 
                <?php echo $img_style_header; ?>
              >
            <?php else: ?>
              <i class="fas fa-user-circle"></i>
            <?php endif; ?>
            PERFIL
          </a> 
        <?php else: ?>
          <a class="areas-text" href="login.php">
            <i class='fas fa-sign-in-alt' id="login-size"></i>
          </a>
        <?php endif; ?>
      </div>
    </div>  

    <!---------------------------------->

    <div class="main-ctt">
      <div class="center">
        <div class="content-contacts"> 
          <div class="align-title">
            <h1 class="contact-text">
              CONTATOS DE EMERGÊNCIA 
              <i class="fas fa-phone-alt" style="font-size:32px;"> </i>
            </h1>
          </div>

          <p class="content-text-description">
            Ter a disposição contatos de emergência é de extrema importância 
            para uma resposta rápida e eficaz em uma situação de risco 
          </p>
          
          <!-- Barra de Pesquisa -->
          <div class="search-container">
            <input type="text" class="search-box" id="searchBox" placeholder="Buscar serviço de emergência... (ex: bombeiro, polícia, samu)">
          </div>
          
          <!-- Resultado da Pesquisa -->
          <div class="search-result" id="searchResult">
            <p class="result-service" id="resultService"></p>
            <p class="result-number" id="resultNumber"></p>
            <button id="modern-copy-btn" class="copy-result-btn">Copiar Número</button>
          </div>
          
          <p id="top-margin" class="content-text-description">
            <i>Clique ou pressione em cima do número desejado para copiar!</i>
          </p>

          <div class="numbers-contact">
            <div class="name-number">
              <p>Polícia Militar</p>
              <button class="modern-copy-btn" data-number="190">
                <p><span>190</span></p>
              </button>
            </div>
            
            <div class="name-number">
              <p>Polícia Civil</p>
              <button class="modern-copy-btn" data-number="197">
                <p><span>197</span></p>
              </button>
            </div>
            
            <div class="name-number">
              <p>Defesa Civil</p>
              <button class="modern-copy-btn" data-number="199">
                <p><span>199</span></p>
              </button>
            </div>
            
            <div class="name-number">
              <p>Polícia Rodoviária Federal</p>
              <button class="modern-copy-btn" data-number="191">
                <p><span>191</span></p>
              </button>
            </div>
            
            <div class="name-number">             
              <p>SAMU</p>
              <button class="modern-copy-btn" data-number="192">
                <p><span>192</span></p>  
              </button>            
            </div>
            
            <div class="name-number">
              <p>Corpo de Bombeiros</p>
              <button class="modern-copy-btn" data-number="193">
                <p><span>193</span></p>
              </button>
            </div>

            <div class="name-number">
              <p>Central de atendimento à Mulher</p>
              <button class="modern-copy-btn" data-number="180">
                <p><span>180</span></p>
              </button>
            </div>
          </div>

          <p class="content-text-description">
            Além desses contatos é recomendado sempre 
            a utilização de um número correspondente à 
            alguma pessoa de sua confiança para 
            eventuais contatações de urgência.
          </p>
        </div> 
        
        <div class="content-exemples">
          <ul>
            <b class="exemples-titles">Exemplos:</b>
            <div class="exemples">
              <li> Número de algum responsável (se de menor); </li>
              <li> Número de seu(sua) parceiro(a); </li>
              <li> Número de algum amigo próximo; </li>
              <li> Número de algum parente próximo. </li>
            </div>
          </ul>
        </div>
      </div>
    </div>

    <!---------------------------------->

    <div class="footer">
      <div class="staff-information">
        <p>Ainda não nos conhece?</p>
        <a class="central-link" href="sub_links/about_us.php">sobre nós</a>
      </div>

      <div class="social_midias">
        <p class="staff-information">Nossas redes sociais</p>

        <div class="icons">
          <a href="https://www.instagram.com/elobos.acolhe?igsh=ZDE5N2F5ODVoY2pj">
            <img id="images" src="../images/icons/INSTA.webp" alt="Instagram">
          </a>

          <a href="https://x.com/ellobos675443">
            <img id="images" src="../images/icons/xTWT.avif" alt="Twitter">
          </a>

          <a href="https://www.youtube.com/@ellobos-n8n">
            <img id="images2" src="../images/icons/YOUYOU2.png" alt="YouTube">      
          </a>
        </div>
      </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
    <script>
      // ===== SISTEMA DE TEMA CLARO/ESCURO =====
      const themeToggle = document.getElementById('themeToggle');
      const body = document.body;
      
      function getThemePreference() {
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
          return savedTheme;
        }
        
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
          return 'dark';
        }
        
        return 'light';
      }
      
      function applyTheme(theme) {
        if (theme === 'dark') {
          body.setAttribute('data-theme', 'dark');
        } else {
          body.removeAttribute('data-theme');
        }
      }
      
      function toggleTheme() {
        const currentTheme = body.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        applyTheme(newTheme);
        localStorage.setItem('theme', newTheme);
      }
      
      function initTheme() {
        const theme = getThemePreference();
        applyTheme(theme);
        
        themeToggle.addEventListener('click', toggleTheme);
        
        if (window.matchMedia) {
          window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
            if (!localStorage.getItem('theme')) {
              applyTheme(e.matches ? 'dark' : 'light');
            }
          });
        }
      }
      
      // ===== SISTEMA DE BARRA DE PESQUISA =====
      const searchBox = document.getElementById('searchBox');
      const searchResult = document.getElementById('searchResult');
      const resultService = document.getElementById('resultService');
      const resultNumber = document.getElementById('resultNumber');
      const copyResultBtn = document.querySelector('.copy-result-btn');
      
      // Base de dados dos serviços de emergência
      const emergencyServices = [
        { name: 'Polícia Militar', number: '190', keywords: ['polícia militar', 'policia militar', 'pm', 'polícia', 'policia'] },
        { name: 'Polícia Civil', number: '197', keywords: ['polícia civil', 'policia civil', 'pc', 'civil'] },
        { name: 'Corpo de Bombeiros', number: '193', keywords: ['bombeiros', 'bombeiro', 'incêndio', 'incendio', 'fogo'] },
        { name: 'Defesa Civil', number: '199', keywords: ['defesa civil', 'desastre', 'enchente', 'alagamento'] },
        { name: 'Polícia Rodoviária Federal', number: '191', keywords: ['polícia rodoviária', 'policia rodoviaria', 'estrada', 'rodovia'] },
        { name: 'SAMU', number: '192', keywords: ['samu', 'ambulância', 'ambulancia', 'médico', 'medico', 'saúde', 'saude'] },
        { name: 'Central de Atendimento à Mulher', number: '180', keywords: ['mulher', 'violência', 'violencia', 'gênero', 'genero'] }
      ];
      
      // Função de busca
      function searchEmergencyService(query) {
        const normalizedQuery = query.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        
        for (const service of emergencyServices) {
          for (const keyword of service.keywords) {
            if (normalizedQuery.includes(keyword)) {
              return service;
            }
          }
        }
        return null;
      }
      
      // Evento de input na barra de pesquisa
      searchBox.addEventListener('input', function() {
        const query = this.value.trim();
        
        if (query.length > 2) {
          const result = searchEmergencyService(query);
          
          if (result) {
            resultService.textContent = result.name;
            resultNumber.textContent = result.number;
            searchResult.classList.add('active');
            
            // Atualizar o botão de copiar com o número correto
            copyResultBtn.setAttribute('data-number', result.number);
          } else {
            searchResult.classList.remove('active');
          }
        } else {
          searchResult.classList.remove('active');
        }
      });
      
      // ===== SISTEMA DE COPIAR NÚMEROS =====
      async function copyToClipboard(text) {
        try {
          await navigator.clipboard.writeText(text);
          alert(`Número ${text} copiado com sucesso!`);
        } catch (err) {
          console.error("Falha ao copiar: ", err);
          // Fallback para navegadores mais antigos
          const textArea = document.createElement('textarea');
          textArea.value = text;
          document.body.appendChild(textArea);
          textArea.select();
          document.execCommand('copy');
          document.body.removeChild(textArea);
          alert(`Número ${text} copiado com sucesso!`);
        }
      }
      
      // Adicionar eventos de clique para todos os botões de copiar
      document.querySelectorAll('.modern-copy-btn').forEach(button => {
        button.addEventListener('click', function() {
          const number = this.getAttribute('data-number');
          copyToClipboard(number);
        });
      });
      
      // Evento para o botão de copiar no resultado da pesquisa
      copyResultBtn.addEventListener('click', function() {
        const number = this.getAttribute('data-number');
        if (number) {
          copyToClipboard(number);
        }
      });
      
      // Inicializar quando o DOM estiver carregado
      document.addEventListener('DOMContentLoaded', function() {
        initTheme();
      });
    </script>
  </body>
</html>


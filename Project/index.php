<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Adaptive Learning</title>

<link rel="stylesheet" href="style.css?v=11">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="data/Knowledge_Base.js?v=3"></script>
<script src="AI.js?v=11" defer></script>

</head>

<body>

<aside id="appSidebar" class="sidebar" style="display:none">
 <div class="brand-block">
  <div class="brand-mark">AI</div>
  <div>
   <strong>Adaptive Learning</strong>
   <span>E-learning analytics</span>
  </div>
 </div>

 <nav class="side-nav">
  <button data-page="dashboard" onclick="showPage('dashboard')">Dashboard</button>
  <button data-page="lessons" onclick="showPage('lessons')">Lectii</button>
  <button data-page="practice" onclick="showPage('practice')">Practice</button>
  <button data-page="tests" onclick="showPage('tests')">Teste</button>
  <button data-page="assignments" onclick="showPage('assignments')">Atribuiri</button>
  <button data-page="reports" onclick="showPage('reports')">Rapoarte</button>
  <button data-page="testResult" onclick="showPage('testResult')">Rezultate</button>
  <button id="teacherNavBtn" data-page="teacher" style="display:none" onclick="location.href='admin/teacher_panel.php'">Teacher</button>
 </nav>

 <div class="sidebar-footer">
  <button class="ghost-btn" onclick="toggleTheme()">Dark mode</button>
  <button class="ghost-btn" onclick="logout()">Logout</button>
 </div>
</aside>

<div id="loginPage" class="page auth-page">
 <button class="theme-login-btn" onclick="toggleTheme()">Dark mode</button>
 <h1>AI Adaptive Learning</h1>
 <p class="muted">Invatare adaptiva calculata cu formule matematice: scor, theta, trend si topicuri slabe.</p>

 <div class="auth-shell">
  <section id="loginPanel" class="auth-card auth-card-primary">
   <h2>Login</h2>
   <input id="loginEmail" placeholder="Email">
   <input id="loginPass" type="password" placeholder="Password">
   <button onclick="login()">Login</button>
   <div class="auth-switch">
    <button class="secondary" onclick="showAuthPanel('registerPanel')">Inregistrare</button>
    <button class="secondary" onclick="showAuthPanel('resetPanel')">Restabilire parola</button>
   </div>
  </section>

  <section id="registerPanel" class="auth-card auth-extra" style="display:none">
   <h2>Inregistrare</h2>
   <input id="regName" placeholder="Nume">
   <input id="regEmail" placeholder="Email">
   <input id="regPass" type="password" placeholder="Parola">
   <button onclick="register()">Creeaza cont</button>
   <button class="secondary" onclick="showAuthPanel('loginPanel')">Inapoi la login</button>
  </section>

  <section id="verifyPanel" class="auth-card auth-extra" style="display:none">
   <h2>Confirmare email</h2>
   <input id="verifyEmail" placeholder="Email">
   <input id="verifyCode" placeholder="Cod confirmare">
   <button onclick="verifyEmailCode()">Confirma email</button>
   <button class="secondary" onclick="showAuthPanel('loginPanel')">Inapoi la login</button>
  </section>

  <section id="resetPanel" class="auth-card auth-extra" style="display:none">
   <h2>Restabilire parola</h2>
   <input id="resetEmail" placeholder="Email">
   <input id="resetCode" placeholder="Cod resetare">
   <input id="resetNewPass" type="password" placeholder="Parola noua">
   <button onclick="requestPasswordReset()">Genereaza cod</button>
   <button class="secondary" onclick="resetPassword()">Schimba parola</button>
   <button class="secondary" onclick="showAuthPanel('loginPanel')">Inapoi la login</button>
  </section>
 </div>
</div>

<main id="appMain">
 <div id="dashboard" class="page dashboard-page" style="display:none">
  <section class="hero-panel">
   <div>
    <p class="eyebrow">Dashboard personal</p>
    <h1 id="welcomeTitle">Bun venit</h1>
    <p id="nextStepText" class="muted">Urmatorul pas va aparea dupa primele rezultate.</p>
   </div>
   <div class="hero-actions">
    <button onclick="showPage('lessons')">Continua lectiile</button>
    <button class="secondary" onclick="showPage('tests')">Test adaptiv</button>
   </div>
  </section>

  <div class="stats-grid">
   <div class="stat-card" id="clusterBox">Nivel: fara date</div>
   <div class="stat-card" id="prediction">Trend: fara date</div>
   <div class="stat-card" id="weakness">Topic slab: fara date</div>
   <div class="stat-card" id="badgeBox">Badges: niciun badge inca</div>
  </div>

  <section class="section-block">
   <div class="section-heading">
    <div>
     <h2>Materii</h2>
     <p class="muted">Carduri cu scor mediu, nivel si progres.</p>
    </div>
   </div>
   <div id="subjectProgress" class="subject-grid"></div>
  </section>

  <section class="section-block two-column">
   <div>
    <h2>Plan recomandat</h2>
    <div id="planBox" class="panel"></div>
   </div>
   <div>
    <h2>Teste atribuite</h2>
    <div id="assignmentsBox" class="panel assignment-list"></div>
   </div>
  </section>

  <section class="section-block two-column">
   <div>
    <h2>Badges</h2>
    <div id="visualBadges" class="panel badge-panel"></div>
   </div>
   <div>
    <h2>Rapoarte si certificate</h2>
    <div id="reportsBox" class="panel"></div>
   </div>
  </section>

  <section class="section-block">
   <h2>Progres theta</h2>
   <div class="chart-box">
    <canvas id="abilityChart"></canvas>
   </div>
  </section>

  <section class="section-block two-column">
   <div>
    <h2>Weak Topics Heatmap</h2>
    <div id="heatmap" class="panel heatmap-panel"></div>
   </div>
   <div>
    <h2>Timeline teste</h2>
    <div id="historyTable" class="panel timeline"></div>
   </div>
  </section>
 </div>

 <div id="lessons" class="page" style="display:none">
  <div class="topbar">
   <div>
    <p class="eyebrow">Biblioteca</p>
    <h1>Lectii</h1>
    <p class="muted">Citeste teoria pe capitole, apoi exerseaza sau porneste testul.</p>
   </div>
  </div>
  <div id="lessonSubjects" class="toolbar"></div>
  <div id="lessonList" class="lesson-list"></div>
  <div id="lessonContent" class="lesson-content"></div>
 </div>

 <div id="practice" class="page" style="display:none">
  <div class="topbar">
   <div>
    <p class="eyebrow">Antrenament</p>
    <h1>Practice Mode</h1>
    <p class="muted">Exersare fara cronometru. Primesti explicatia imediat si rezultatul nu se salveaza ca test oficial.</p>
   </div>
  </div>
  <div id="practiceSubjects" class="subject-grid"></div>
 </div>

 <div id="tests" class="page" style="display:none">
  <div class="topbar">
   <div>
    <p class="eyebrow">Evaluare adaptiva</p>
    <h1>Teste adaptive</h1>
    <p class="muted">Intrebarile sunt alese dupa nivelul tau estimat theta.</p>
   </div>
  </div>
  <div id="testSubjects" class="subject-grid"></div>
 </div>

 <div id="assignments" class="page" style="display:none">
  <div class="topbar">
   <div>
    <p class="eyebrow">Teste atribuite</p>
    <h1>Atribuiri de la profesor</h1>
    <p class="muted">Aici apar testele publicate pentru grupa ta.</p>
   </div>
  </div>
  <div id="assignmentPageList" class="panel assignment-list"></div>
 </div>

 <div id="reports" class="page" style="display:none">
  <div class="topbar">
   <div>
    <p class="eyebrow">Documente</p>
    <h1>Rapoarte si certificate</h1>
    <p class="muted">Rapoartele si certificatele se pot exporta PDF din fereastra de print.</p>
   </div>
  </div>
  <div id="reportsPageBox" class="panel"></div>
 </div>

 <div id="quiz" class="page quiz-page" style="display:none">
  <div class="quiz-meta">
   <span id="modeLabel"></span>
   <span id="questionCounter"></span>
   <span id="timeBox">Time: <strong id="time"></strong></span>
  </div>

  <h2 id="question"></h2>
  <button class="answer-btn" id="a0"></button>
  <button class="answer-btn" id="a1"></button>
  <button class="answer-btn" id="a2"></button>

  <div id="shortAnswerBlock" class="short-answer-block" style="display:none">
   <input id="shortAnswerInput" placeholder="Scrie raspunsul scurt">
   <button id="submitShortAnswer">Trimite raspuns</button>
  </div>

  <div id="feedback" class="feedback" style="display:none"></div>

  <div class="toolbar">
   <button id="nextQuestionBtn" onclick="nextQuestion()" style="display:none">Next</button>
   <button class="secondary" onclick="cancelQuiz()">Exit</button>
  </div>
 </div>

 <div id="testResult" class="page" style="display:none">
  <p class="eyebrow">Raport instant</p>
  <h1>Rezultat</h1>
  <div id="resultSummary" class="panel"></div>
  <h2>Greseli si explicatii</h2>
  <div id="resultMistakes" class="panel"></div>
  <h2>Urmatorul pas</h2>
  <div id="resultPlan" class="panel"></div>
  <div class="toolbar">
   <button onclick="showPage('dashboard'); loadAnalytics();">Dashboard</button>
   <button class="secondary" onclick="showPage('tests')">Alt test</button>
  </div>
 </div>
</main>
<footer class="site-footer">
 <span>Data accesarii: <?php echo (new DateTime('now', new DateTimeZone('Europe/Chisinau')))->format('d.m.Y'); ?></span>
 <strong>&copy; <?php echo date('Y'); ?> Rusu Ianus. Toate drepturile rezervate.</strong>
</footer>
</body>
</html>
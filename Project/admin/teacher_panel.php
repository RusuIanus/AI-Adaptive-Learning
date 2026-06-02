<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'teacher') {
 die("Access denied");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Panel</title>
<link rel="stylesheet" href="../style.css?v=10">
<script src="teacher.js?v=8" defer></script>
</head>

<body class="app-active teacher-body">

<aside class="sidebar">
 <div class="brand-block">
  <div class="brand-mark">TP</div>
  <div>
   <strong>Teacher Panel</strong>
   <span>Analytics & questions</span>
  </div>
 </div>
 <nav class="side-nav">
  <button class="active" onclick="location.href='#overview'">Overview</button>
  <button onclick="location.href='#students'">Studenti</button>
  <button onclick="location.href='#groups-block'">Grupe</button>
  <button onclick="location.href='#assignments-block'">Atribuiri</button>
  <button onclick="location.href='#knowledge-block'">Baza cunostinte</button>
  <button onclick="location.href='#questions-block'">Intrebari</button>
  <button onclick="location.href='#analytics-block'">Analiza intrebari</button>
  <button onclick="location.href='../index.php'">Student App</button>
 </nav>
 <div class="sidebar-footer">
  <button class="ghost-btn" onclick="toggleTheme()">Dark mode</button>
 </div>
</aside>

<main class="page teacher-page">
 <div class="hero-panel" id="overview">
  <div>
   <p class="eyebrow">Teacher analytics</p>
   <h1>Teacher Panel</h1>
   <p class="muted">Monitorizare progres, topicuri slabe si administrare intrebari.</p>
  </div>
  <button class="secondary" onclick="location.href='../index.php'">Back</button>
 </div>

 <h2>Overview</h2>
 <div id="teacherSummary" class="stats-grid"></div>

 <section id="students" class="section-block">
  <h2>Studenti</h2>
  <div id="studentsTable" class="panel"></div>
 </section>

 <section class="section-block two-column">
  <div>
   <h2>Topicuri slabe in grupa</h2>
   <div id="weakTopicsTeacher" class="panel heatmap-panel"></div>
  </div>
  <div>
   <h2>Rezultate recente</h2>
   <div id="results" class="panel"></div>
  </div>
 </section>

 <section id="groups-block" class="section-block">
  <h2>Grupe / clase</h2>
  <div class="panel admin-builder">
   <h3>Creeaza grupa</h3>
   <div class="form-grid">
    <input id="groupName" placeholder="Nume grupa, ex: TI-231">
    <input id="groupDescription" placeholder="Descriere optionala">
   </div>
   <button onclick="createGroup()">Creeaza grupa</button>
  </div>
  <div class="panel admin-builder">
   <h3>Adauga student in grupa</h3>
   <select id="groupSelect"></select>
   <input id="studentEmail" placeholder="Email student">
   <button onclick="addStudentToGroup()">Adauga student</button>
  </div>
  <div id="groupsList" class="group-list"></div>
 </section>

 <section id="assignments-block" class="section-block">
  <h2>Teste atribuite</h2>
  <div class="panel admin-builder">
   <h3>Creeaza test pentru grupa</h3>
   <div class="form-grid">
    <select id="assignmentGroup"></select>
    <select id="assignmentSubject"></select>
    <input id="assignmentTitle" placeholder="Titlu test">
    <input id="assignmentDue" type="datetime-local">
    <input id="assignmentTime" type="number" value="120" min="30" placeholder="Timp secunde">
    <input id="assignmentCount" type="number" value="10" min="1" max="50" placeholder="Numar intrebari">
   </div>
   <button onclick="createAssignment()">Publica test</button>
  </div>
  <div id="assignmentsList" class="panel"></div>
 </section>

 <section id="knowledge-block" class="section-block">
  <h2>Baza de cunostinte</h2>
  <p class="muted">Profesorii pot crea obiecte noi, module si submodule. Studentii le vad automat in Lectii, Practice si Teste.</p>

  <div class="panel admin-builder">
   <h3>Adauga obiect nou</h3>
   <div class="form-grid">
    <input id="newSubjectTitle" placeholder="Nume obiect, ex: Python">
    <input id="newSubjectSlug" placeholder="Cod URL optional, ex: python">
    <input id="newSubjectCode" placeholder="Cod scurt, ex: PY">
    <input id="newSubjectDescription" placeholder="Descriere obiect">
   </div>
   <button onclick="addSubject()">Adauga obiect</button>
  </div>

  <div class="panel admin-builder">
   <h3>Module si submodule</h3>
   <select id="kbSubjectSelect" onchange="loadKnowledgeForTeacher()"></select>
   <div class="form-grid">
    <input id="newModuleTitle" placeholder="Nume modul, ex: Variabile">
    <button onclick="addModule()">Adauga modul</button>
   </div>
   <select id="moduleSelect"></select>
   <textarea id="newSubmoduleTitle" placeholder="Titlu submodul, ex: Tipuri de date"></textarea>
   <textarea id="newSubmoduleContent" placeholder="Continut teoretic pentru submodul"></textarea>
   <button onclick="addSubmodule()">Adauga submodul</button>
   <div id="knowledgePreview" class="knowledge-preview"></div>
  </div>
 </section>
 <section id="questions-block" class="section-block">
  <h2>Intrebari</h2>
  <select id="subjectFilter" onchange="loadQuestions()"></select>

  <div id="questions" class="panel"></div>
 </section>

 <h2>Adauga intrebare</h2>
 <div class="form-grid">
  <input id="newQ" placeholder="Question">
  <input id="newA1" placeholder="Answer 1">
  <input id="newA2" placeholder="Answer 2">
  <input id="newA3" placeholder="Answer 3">
  <select id="newQuestionType">
   <option value="single">Alegere unica</option>
   <option value="true_false">Adevarat / Fals</option>
   <option value="short">Raspuns scurt</option>
  </select>
  <input id="newCorrect" placeholder="Correct index: 0, 1 sau 2">
  <input id="newAcceptableAnswers" placeholder="Raspunsuri scurte acceptate, separate cu |">
  <input id="newTopic" placeholder="Topic">
  <input id="newExplanation" placeholder="Explanation">
  <select id="newDiff">
   <option>easy</option>
   <option>medium</option>
   <option>hard</option>
  </select>
 </div>
 <button onclick="addQuestion()">Add</button>

 <section id="analytics-block" class="section-block">
  <h2>Analiza calitatii intrebarilor</h2>
  <p class="muted">Rata de succes ajuta profesorul sa vada daca o intrebare este prea grea, prea usoara sau neclara.</p>
  <select id="analyticsSubject" onchange="loadQuestionAnalytics()"></select>
  <div id="questionAnalytics" class="panel"></div>
 </section>
</main>
<footer class="site-footer">
 <span>Data accesarii: <?php echo (new DateTime('now', new DateTimeZone('Europe/Chisinau')))->format('d.m.Y'); ?></span>
 <strong>&copy; <?php echo date('Y'); ?> Rusu Ianus. Toate drepturile rezervate.</strong>
</footer>
</body>
</html>
const DEFAULT_SUBJECTS = [
    { id: "frontend", label: "Frontend", code: "FE" },
    { id: "backend", label: "Backend", code: "BE" },
    { id: "java", label: "Java", code: "JV" },
    { id: "c", label: "C", code: "C" },
    { id: "cpp", label: "C++", code: "C+" },
    { id: "sql", label: "SQL", code: "DB" }
];

let SUBJECTS = [...DEFAULT_SUBJECTS];
let KNOWLEDGE_BASE = window.LESSONS || {};

const THETA_MIN = -3;
const THETA_MAX = 3;
const THETA_START = -0.5;

function clampTheta(value, fallback = THETA_START) {
    const number = Number(value);
    if (!Number.isFinite(number)) return fallback;
    return Math.max(THETA_MIN, Math.min(THETA_MAX, number));
}

let USER_ROLE = null;
let USER_ID = null;
let USER_NAME = "Student";
let USER_EMAIL = "";
let ability = { frontend: THETA_START, backend: THETA_START, java: THETA_START, c: THETA_START, cpp: THETA_START, sql: THETA_START };
let currentSkill = null;
let currentQuestions = [];
let currentMistakes = [];
let currentAttempts = [];
let currentAssignment = null;
let lastResultId = null;
let qIndex = 0;
let correctAnswers = 0;
let quizMode = "test";
let timer = null;
let timeLeft = 120;
let chart = null;
let lastAnalytics = null;
let answeredCurrentQuestion = false;

window.onload = async () => {
    initTheme();
    showAuthPanel("loginPanel");
    await loadCatalog();
    renderSubjectEntrypoints();
    renderLessons(SUBJECTS[0]?.id || "frontend");
    restoreSession();
};

async function loadCatalog() {
    try {
        const subjectsRes = await fetch("api/get_subjects.php");
        if (subjectsRes.ok) {
            const subjects = await subjectsRes.json();
            if (subjects.length) {
                SUBJECTS = subjects.map(subject => ({
                    id: subject.id,
                    label: subject.label,
                    code: subject.code || subject.label.substring(0, 2).toUpperCase(),
                    description: subject.description || ""
                }));
            }
        }

        const knowledgeRes = await fetch("api/get_knowledge_base.php");
        if (knowledgeRes.ok) {
            const knowledge = await knowledgeRes.json();
            if (knowledge && Object.keys(knowledge).length) {
                KNOWLEDGE_BASE = knowledge;
            }
        }
    } catch {
        SUBJECTS = [...DEFAULT_SUBJECTS];
        KNOWLEDGE_BASE = window.LESSONS || {};
    }

    SUBJECTS.forEach(subject => {
        if (ability[subject.id] === undefined) {
            ability[subject.id] = THETA_START;
        }
    });
}

function showAuthPanel(panelId) {
    ["loginPanel", "registerPanel", "verifyPanel", "resetPanel"].forEach(id => {
        const panel = document.getElementById(id);
        if (panel) panel.style.display = id === panelId ? "block" : "none";
    });
}

async function restoreSession() {
    try {
        const res = await fetch("api/me.php");
        const data = await res.json();

        if (!data) {
            showPage("loginPage");
            return;
        }

        applyUser(data);
        showPage("dashboard");
        await loadAnalytics();
    } catch {
        showPage("loginPage");
    }
}

function applyUser(data) {
    USER_ROLE = data.role;
    USER_ID = data.id;
    USER_NAME = data.name || "Student";
    USER_EMAIL = data.email || "";

    if (USER_ROLE === "teacher" && document.getElementById("teacherNavBtn")) {
        teacherNavBtn.style.display = "block";
    }
}

async function login() {
    const res = await fetch("api/login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            email: loginEmail.value,
            password: loginPass.value
        })
    });
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
        alert(data.message || "Login failed");
        if (data.error === "email_not_verified") {
            verifyEmail.value = loginEmail.value;
            showAuthPanel("verifyPanel");
        }
        return;
    }

    applyUser(data);
    showPage("dashboard");
    await loadAnalytics();
}

async function register() {
    const res = await fetch("api/register.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            name: regName.value,
            email: regEmail.value,
            password: regPass.value
        })
    });
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
        alert(data.message || "Register failed");
        return;
    }

    if (data.requires_verification) {
        verifyEmail.value = regEmail.value;
        verifyCode.value = data.verification_code || "";
        showAuthPanel("verifyPanel");
    } else {
        showAuthPanel("loginPanel");
    }

    alert(data.message || "Profilul a fost creat. Acum poti face login.");
}

async function verifyEmailCode() {
    const res = await fetch("api/verify_email.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            email: verifyEmail.value,
            code: verifyCode.value
        })
    });
    const data = await res.json().catch(() => ({}));
    if (res.ok) showAuthPanel("loginPanel");
    alert(data.message || (res.ok ? "Email confirmat." : "Cod invalid."));
}

async function requestPasswordReset() {
    const res = await fetch("api/request_password_reset.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ email: resetEmail.value })
    });
    const data = await res.json().catch(() => ({}));
    if (data.reset_code) resetCode.value = data.reset_code;
    alert(data.message || "Cerere trimisa.");
}

async function resetPassword() {
    const res = await fetch("api/reset_password.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            email: resetEmail.value,
            code: resetCode.value,
            password: resetNewPass.value
        })
    });
    const data = await res.json().catch(() => ({}));
    if (res.ok) showAuthPanel("loginPanel");
    alert(data.message || (res.ok ? "Parola schimbata." : "Nu am putut schimba parola."));
}

async function logout() {
    await fetch("api/logout.php");
    location.reload();
}

function showPage(id) {
    clearInterval(timer);
    document.querySelectorAll(".page").forEach(page => page.style.display = "none");
    document.getElementById(id).style.display = "block";

    const isAppPage = id !== "loginPage";
    document.body.classList.toggle("app-active", isAppPage);

    if (appSidebar) {
        appSidebar.style.display = isAppPage ? "flex" : "none";
    }

    setActiveNav(id);
    if (id === "assignments") loadAssignmentsPage();
    if (id === "reports") renderReports(lastAnalytics || {});
}

function setActiveNav(id) {
    document.querySelectorAll(".side-nav button").forEach(button => button.classList.remove("active"));
    const navId = id === "quiz" ? (quizMode === "practice" ? "practice" : "tests") : id;
    const active = document.querySelector(`.side-nav button[data-page="${navId}"]`);
    if (active) active.classList.add("active");
}

function initTheme() {
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
    }
}

function toggleTheme() {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
    if (lastAnalytics) buildChart(lastAnalytics.results || []);
}

function renderSubjectEntrypoints() {
    renderSubjectButtons("practiceSubjects", "startPractice");
    renderSubjectButtons("testSubjects", "startTest");
    renderLessonSubjects();
}

function renderSubjectButtons(targetId, actionName) {
    const target = document.getElementById(targetId);
    if (!target) return;

    target.innerHTML = SUBJECTS.map(subject => `
        <button class="subject-card action-card" onclick="${actionName}('${subject.id}')">
            <span class="subject-code">${subject.code}</span>
            <strong>${subject.label}</strong>
            <small>${actionName === "startTest" ? "Test adaptiv" : "Exersare cu feedback"}</small>
        </button>
    `).join("");
}

function renderLessonSubjects() {
    lessonSubjects.innerHTML = SUBJECTS.map(subject => `
        <button class="chip-btn" onclick="renderLessons('${subject.id}')">${subject.label}</button>
    `).join("");
}

function renderLessons(subjectId) {
    const lessons = KNOWLEDGE_BASE[subjectId] || [];
    const subject = subjectLabel(subjectId);

    lessonList.innerHTML = lessons.map((lesson, index) => `
        <button class="lesson-pill" onclick="openLesson('${subjectId}', ${index})">${lesson.title}</button>
    `).join("");

    lessonContent.innerHTML = `
        <h2>${subject}</h2>
        <p class="muted">Alege un capitol pentru a vedea teoria. Dupa lectura poti exersa sau porni testul.</p>
        <div class="toolbar">
            <button onclick="startPractice('${subjectId}')">Practice ${subject}</button>
            <button class="secondary" onclick="startTest('${subjectId}')">Test ${subject}</button>
        </div>
    `;

    if (lessons.length > 0) {
        openLesson(subjectId, 0);
    }
}

function openLesson(subjectId, lessonIndex) {
    const lesson = KNOWLEDGE_BASE[subjectId][lessonIndex];
    lessonContent.innerHTML = `
        <h2>${lesson.title}</h2>
        <div class="lesson-topic-grid">
            ${lesson.topics.map(topic => `
                <article class="lesson-card">
                    <span class="topic-tag">${escapeHtml(topic.name)}</span>
                    <p>${escapeHtml(topic.content)}</p>
                </article>
            `).join("")}
        </div>
        <div class="toolbar">
            <button onclick="startPractice('${subjectId}')">Practice</button>
            <button class="secondary" onclick="startTest('${subjectId}')">Test adaptiv</button>
        </div>
    `;
}

function goToLesson(subjectId) {
    renderLessons(subjectId || currentSkill || "frontend");
    showPage("lessons");
}

function probability(theta, d) {
    return 1 / (1 + Math.exp(-(theta - d)));
}

function updateAbility(skill, d, correct) {
    const theta = clampTheta(ability[skill]);
    const P = probability(theta, d);
    ability[skill] = clampTheta(theta + 0.4 * ((correct ? 1 : 0) - P));
}

async function loadQuestions(skill) {
    const res = await fetch("api/get_questions.php?subject=" + encodeURIComponent(skill));
    if (!res.ok) return [];
    return await res.json();
}

async function selectAdaptive(skill, size = 10) {
    const bank = await loadQuestions(skill);
    const theta = clampTheta(ability[skill]);

    bank.forEach(q => q.d = difficultyValue(q.difficulty));
    bank.sort((a, b) => Math.abs(a.d - theta) - Math.abs(b.d - theta));
    return shuffle(bank).slice(0, size);
}

async function startTest(skill) {
    quizMode = "test";
    currentAssignment = null;
    currentSkill = skill;
    currentQuestions = await selectAdaptive(skill, 10);
    beginQuiz();
}

async function startPractice(skill) {
    quizMode = "practice";
    currentAssignment = null;
    currentSkill = skill;
    const bank = await loadQuestions(skill);
    bank.forEach(q => q.d = difficultyValue(q.difficulty));
    currentQuestions = shuffle(bank).slice(0, 6);
    beginQuiz();
}

async function startAssignedTest(assignmentId) {
    const res = await fetch("api/get_assignment_questions.php?assignment_id=" + encodeURIComponent(assignmentId));
    const data = await res.json().catch(() => ({}));
    if (!res.ok || !data.questions || data.questions.length === 0) {
        alert("Nu exista intrebari pentru acest test atribuit.");
        return;
    }

    quizMode = "assignment";
    currentAssignment = data.assignment;
    currentSkill = data.assignment.subject;
    timeLeft = Number(data.assignment.time_limit || 120);
    currentQuestions = data.questions.map(q => ({ ...q, d: difficultyValue(q.difficulty) }));
    beginQuiz();
}

function beginQuiz() {
    if (currentQuestions.length === 0) {
        alert("Nu exista intrebari pentru aceasta materie.");
        return;
    }

    qIndex = 0;
    correctAnswers = 0;
    currentMistakes = [];
    currentAttempts = [];
    lastResultId = null;
    showPage("quiz");
    loadQuestion();
}

function loadQuestion() {
    clearInterval(timer);
    answeredCurrentQuestion = false;

    if (qIndex >= currentQuestions.length) {
        finishQuiz();
        return;
    }

    const q = currentQuestions[qIndex];
    const type = q.question_type || "single";
    modeLabel.innerText = quizMode === "assignment" ? `Test atribuit: ${currentAssignment.title}` : (quizMode === "test" ? "Test adaptiv" : "Practice");
    questionCounter.innerText = `Intrebarea ${qIndex + 1}/${currentQuestions.length}`;
    question.innerText = q.question;

    feedback.style.display = "none";
    feedback.innerHTML = "";
    nextQuestionBtn.style.display = "none";
    shortAnswerBlock.style.display = type === "short" ? "block" : "none";
    shortAnswerInput.value = "";

    const choices = getQuestionChoices(q);
    [a0, a1, a2].forEach((btn, index) => {
        if (type === "short" || choices[index] === undefined || choices[index] === "") {
            btn.style.display = "none";
            return;
        }

        btn.style.display = "block";
        btn.innerText = choices[index];
        btn.disabled = false;
        btn.className = "answer-btn";
        btn.onclick = () => answer(index, q);
    });

    submitShortAnswer.onclick = () => answer(shortAnswerInput.value, q);

    if (quizMode === "test" || quizMode === "assignment") {
        timeBox.style.display = "inline-block";
        timeLeft = quizMode === "assignment" ? Number(currentAssignment.time_limit || 120) : 120;
        time.innerText = timeLeft;
        startTimer();
    } else {
        timeBox.style.display = "none";
    }
}

function answer(value, q, timedOut = false) {
    if (answeredCurrentQuestion) return;
    answeredCurrentQuestion = true;
    clearInterval(timer);

    const type = q.question_type || "single";
    const isCorrect = timedOut ? false : evaluateAnswer(value, q);
    const selectedAnswer = type === "short" ? String(value || "") : (getQuestionChoices(q)[Number(value)] || "Fara raspuns");

    if (isCorrect) {
        correctAnswers++;
    } else {
        currentMistakes.push({
            topic: q.topic || "General",
            question: q.question,
            correct: getCorrectAnswer(q),
            explanation: q.explanation || "Revizuieste lectia pentru acest topic."
        });
    }

    currentAttempts.push({
        question_id: q.id || null,
        selected_answer: selectedAnswer,
        is_correct: isCorrect ? 1 : 0
    });

    updateAbility(currentSkill, q.d ?? difficultyValue(q.difficulty), isCorrect);
    markAnswers(type === "short" ? null : Number(value), Number(q.correct), type);
    showFeedback(isCorrect, timedOut, q);
    nextQuestionBtn.style.display = "inline-block";
}

function markAnswers(selectedIndex, correctIndex, type = "single") {
    [a0, a1, a2].forEach((btn, index) => {
        if (btn.style.display === "none") return;
        btn.disabled = true;
        if (type !== "short" && index === correctIndex) btn.classList.add("correct");
        if (type !== "short" && index === selectedIndex && selectedIndex !== correctIndex) btn.classList.add("wrong");
    });
    if (type === "short") {
        submitShortAnswer.disabled = true;
        shortAnswerInput.disabled = true;
    } else {
        submitShortAnswer.disabled = false;
        shortAnswerInput.disabled = false;
    }
}

function showFeedback(isCorrect, timedOut, q) {
    const correctAnswer = getCorrectAnswer(q);
    const status = timedOut ? "Timp expirat" : (isCorrect ? "Corect" : "Gresit");
    const topic = q.topic || "General";

    feedback.className = "feedback " + (isCorrect ? "good" : "bad");
    feedback.style.display = "block";
    feedback.innerHTML = `
        <div class="feedback-head">
            <strong>${status}</strong>
            <span>${escapeHtml(topic)}</span>
        </div>
        <p>Raspuns corect: ${escapeHtml(correctAnswer)}</p>
        <p>${escapeHtml(q.explanation || "Explicatia nu este completata pentru aceasta intrebare.")}</p>
        <button class="secondary small-btn" onclick="goToLesson('${currentSkill}')">Vezi lectia</button>
    `;
}

function nextQuestion() {
    shortAnswerInput.disabled = false;
    submitShortAnswer.disabled = false;
    qIndex++;
    loadQuestion();
}

function cancelQuiz() {
    clearInterval(timer);
    showPage("dashboard");
}

function startTimer() {
    clearInterval(timer);
    timer = setInterval(() => {
        timeLeft--;
        time.innerText = timeLeft;
        if (timeLeft <= 0) {
            answer("", currentQuestions[qIndex], true);
        }
    }, 1000);
}

async function finishQuiz() {
    clearInterval(timer);
    const score = correctAnswers / currentQuestions.length;

    if (quizMode === "test" || quizMode === "assignment") {
        const saveRes = await fetch("api/save_results.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                subject: currentSkill,
                theta: clampTheta(ability[currentSkill]),
                score: score,
                mode: "test",
                total_questions: currentQuestions.length,
                correct_answers: correctAnswers,
                assignment_id: currentAssignment?.id || "",
                mistakes: JSON.stringify(currentMistakes),
                attempts: JSON.stringify(currentAttempts)
            })
        });
        const saved = await saveRes.json().catch(() => ({}));
        lastResultId = saved.result_id || null;
    }

    renderResult(score);
    showPage("testResult");
    if (quizMode === "test" || quizMode === "assignment") {
        await loadAnalytics(false);
    }
}

function renderResult(score) {
    const percent = Math.round(score * 100);
    const theta = clampTheta(ability[currentSkill]);
    const level = abilityLabel(theta);

    resultSummary.innerHTML = `
        <div class="result-grid">
            <div><strong>Materie</strong><span>${subjectLabel(currentSkill)}</span></div>
            <div><strong>Scor</strong><span>${percent}%</span></div>
            <div><strong>Theta</strong><span>${theta.toFixed(2)}</span></div>
            <div><strong>Nivel</strong><span>${level}</span></div>
        </div>
        <div class="toolbar">
            ${lastResultId ? `<button onclick="openReport(${lastResultId})">Raport PDF</button>` : ""}
            ${percent >= 80 ? `<button class="secondary" onclick="openCertificate('${currentSkill}')">Certificat</button>` : ""}
        </div>
    `;

    resultMistakes.innerHTML = currentMistakes.length
        ? currentMistakes.map(m => `
            <article class="mistake-card">
                <strong>${escapeHtml(m.topic)}</strong>
                <p>${escapeHtml(m.question)}</p>
                <p>Corect: ${escapeHtml(m.correct)}</p>
                <small>${escapeHtml(m.explanation)}</small>
                <button class="secondary small-btn" onclick="goToLesson('${currentSkill}')">Vezi lectia</button>
            </article>
        `).join("")
        : "<p>Foarte bine. Nu ai greseli in acest set.</p>";

    resultPlan.innerHTML = buildLocalPlan();
}

function buildLocalPlan() {
    if (currentMistakes.length === 0) {
        return `<p>Continua cu un test mai greu la ${subjectLabel(currentSkill)} sau incearca o materie noua.</p>`;
    }

    const counts = {};
    currentMistakes.forEach(m => counts[m.topic] = (counts[m.topic] || 0) + 1);
    const weak = Object.entries(counts).sort((a, b) => b[1] - a[1]).slice(0, 3);

    return `
        <ol>
            ${weak.map(([topic, count]) => `<li>Repeta ${escapeHtml(topic)}: ${count} greseli.</li>`).join("")}
            <li>Deschide lectiile pentru ${subjectLabel(currentSkill)} si reia Practice Mode.</li>
            <li>Dupa practice, repeta testul adaptiv.</li>
        </ol>
    `;
}

async function loadAnalytics(refreshPage = true) {
    const res = await fetch("api/get_full_analytics.php");
    if (!res.ok) return;

    const analytics = await res.json();
    lastAnalytics = analytics;

    hydrateAbilityFromAnalytics(analytics);
    renderDashboard(analytics);

    if (refreshPage) {
        renderSubjectEntrypoints();
    }
}

function hydrateAbilityFromAnalytics(analytics) {
    SUBJECTS.forEach(subject => {
        const latest = [...(analytics.results || [])].reverse().find(r => r.subject === subject.id);
        ability[subject.id] = latest ? clampTheta(latest.theta) : THETA_START;
    });
}

function renderDashboard(analytics) {
    const results = analytics.results || [];
    const weakTopics = analytics.weak_topics || [];

    renderWelcome(analytics);
    renderSubjectProgress(analytics.subject_summary || []);
    renderPlan(analytics.plan || []);
    renderBadges(analytics.badges || []);
    renderAssignments(analytics.assignments || []);
    renderReports(analytics);
    renderHistory(results);
    buildHeatmap(weakTopics);
    buildChart(results);
    buildCluster(results);
    predict(results);
    detectWeakness(weakTopics);
}

function renderWelcome(analytics) {
    const plan = analytics.plan || [];
    welcomeTitle.innerText = `Bun venit, ${USER_NAME}`;
    nextStepText.innerText = plan.length ? `Urmatorul pas: ${plan[0]}` : "Urmatorul pas: incepe cu o lectie si primul test adaptiv.";
}

function renderSubjectProgress(summary) {
    const bySubject = Object.fromEntries(summary.map(row => [row.subject, row]));

    subjectProgress.innerHTML = SUBJECTS.map(subject => {
        const row = bySubject[subject.id];
        const score = row ? Math.round(Number(row.avg_score) * 100) : 0;
        const tests = row ? Number(row.tests) : 0;
        const thetaValue = row ? clampTheta(row.avg_theta) : THETA_START;
        const theta = thetaValue.toFixed(2);
        const level = abilityLabel(thetaValue);
        return `
            <article class="subject-card static-card">
                <div class="subject-card-head">
                    <span class="subject-code">${subject.code}</span>
                    <strong>${subject.label}</strong>
                </div>
                <span>${tests} teste</span>
                <div class="progress"><span style="width:${score}%"></span></div>
                <small>Scor mediu: ${score}% | theta: ${theta}</small>
                <span class="level-pill">${level}</span>
            </article>
        `;
    }).join("");
}

function renderPlan(plan) {
    planBox.innerHTML = plan.length
        ? `<ol class="plan-list">${plan.map(item => `<li>${escapeHtml(item)}</li>`).join("")}</ol>`
        : "<p>Fa primul test pentru a primi un plan personalizat.</p>";
}

function renderBadges(badges) {
    const html = badges.length
        ? badges.map((badge, index) => `<span class="badge visual-badge"><strong>${index + 1}</strong>${escapeHtml(badge)}</span>`).join("")
        : "<p>Finalizeaza primul test ca sa primesti primul badge.</p>";

    badgeBox.innerHTML = badges.length ? `${badges.length} badges obtinute` : "Badges: niciun badge inca";
    if (visualBadges) visualBadges.innerHTML = html;
}

function renderAssignments(assignments) {
    const pending = assignments.filter(row => !row.result_id);
    const html = pending.length
        ? pending.map(row => `
            <article class="assignment-card">
                <div>
                    <strong>${escapeHtml(row.title)}</strong>
                    <p>${subjectLabel(row.subject)} вЂў ${escapeHtml(row.group_name || "")}</p>
                    <small>Deadline: ${escapeHtml(row.due_at || "fara deadline")} вЂў ${Number(row.question_count)} intrebari</small>
                </div>
                <button onclick="startAssignedTest(${Number(row.id)})">Start</button>
            </article>
        `).join("")
        : "<p>Nu ai teste atribuite active.</p>";

    if (assignmentsBox) assignmentsBox.innerHTML = html;
    if (assignmentPageList) assignmentPageList.innerHTML = assignments.length ? assignments.map(row => `
        <article class="assignment-card ${row.result_id ? "is-complete" : ""}">
            <div>
                <strong>${escapeHtml(row.title)}</strong>
                <p>${subjectLabel(row.subject)} вЂў ${escapeHtml(row.group_name || "")}</p>
                <small>${row.result_id ? `Finalizat: ${Math.round(Number(row.score) * 100)}%` : `Deadline: ${escapeHtml(row.due_at || "fara deadline")}`}</small>
            </div>
            ${row.result_id ? `<button class="secondary" onclick="openReport(${Number(row.result_id)})">Raport</button>` : `<button onclick="startAssignedTest(${Number(row.id)})">Start</button>`}
        </article>
    `).join("") : html;
}

async function loadAssignmentsPage() {
    const res = await fetch("api/get_assignments.php");
    const data = res.ok ? await res.json() : [];
    renderAssignments(data);
}

function renderReports(analytics) {
    const results = analytics.results || [];
    const certificates = analytics.certificates || [];
    const latest = results.slice().reverse().slice(0, 5);
    const html = `
        <div class="report-actions">
            <div>
                <h3>Rapoarte recente</h3>
                ${latest.length ? latest.map(row => `
                    <div class="report-row">
                        <span>${subjectLabel(row.subject)} - ${Math.round(Number(row.score) * 100)}%</span>
                        <button class="secondary small-btn" onclick="openReport(${Number(row.id)})">PDF</button>
                    </div>
                `).join("") : "<p>Nu exista rapoarte inca.</p>"}
            </div>
            <div>
                <h3>Certificate disponibile</h3>
                ${certificates.length ? certificates.map(row => `
                    <div class="report-row">
                        <span>${subjectLabel(row.subject)} - ${Math.round(Number(row.avg_score) * 100)}%</span>
                        <button class="secondary small-btn" onclick="openCertificate('${row.subject}')">Certificat</button>
                    </div>
                `).join("") : "<p>Media peste 80% deblocheaza certificatul.</p>"}
            </div>
        </div>
    `;

    const dashboardTarget = document.getElementById("reportsBox");
    const pageTarget = document.getElementById("reportsPageBox");
    if (dashboardTarget) dashboardTarget.innerHTML = html;
    if (pageTarget) pageTarget.innerHTML = html;
}

function openReport(resultId) {
    window.open(`report.php?result_id=${encodeURIComponent(resultId)}`, "_blank");
}

function openCertificate(subject) {
    window.open(`certificate.php?subject=${encodeURIComponent(subject)}`, "_blank");
}

function renderHistory(results) {
    if (!results.length) {
        historyTable.innerHTML = "<p>Nu exista teste salvate inca.</p>";
        return;
    }

    historyTable.innerHTML = results.slice().reverse().map(r => `
        <article class="timeline-item">
            <span class="timeline-dot"></span>
            <div>
                <strong>${subjectLabel(r.subject)} - ${Math.round(Number(r.score) * 100)}%</strong>
                <p>${escapeHtml(r.created_at)} | theta ${clampTheta(r.theta).toFixed(2)} | ${Number(r.correct_answers || 0)}/${Number(r.total_questions || 0)} corecte</p>
                <button class="secondary small-btn" onclick="openReport(${Number(r.id)})">Raport</button>
            </div>
        </article>
    `).join("");
}

function buildChart(results) {
    if (!window.Chart || !abilityChart) return;

    const labels = results.map(d => d.created_at);
    const values = results.map(d => clampTheta(d.theta));
    const dark = document.body.classList.contains("dark");

    if (chart) chart.destroy();

    chart = new Chart(abilityChart, {
        type: "line",
        data: {
            labels,
            datasets: [{
                label: "Theta",
                data: values,
                borderColor: dark ? "#7dd3fc" : "#1c5ed6",
                backgroundColor: dark ? "rgba(125, 211, 252, 0.14)" : "rgba(28, 94, 214, 0.12)",
                tension: 0.25
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            resizeDelay: 0,
            plugins: {
                legend: {
                    labels: { color: dark ? "#e5e7eb" : "#1f2937" }
                }
            },
            scales: {
                x: { ticks: { color: dark ? "#cbd5e1" : "#526175" }, grid: { color: dark ? "#263241" : "#e6ebf3" } },
                y: {
                    min: THETA_MIN,
                    max: THETA_MAX,
                    ticks: { stepSize: 1, color: dark ? "#cbd5e1" : "#526175" },
                    grid: { color: dark ? "#263241" : "#e6ebf3" }
                }
            }
        }
    });
}

function buildCluster(results) {
    if (!results.length) {
        clusterBox.innerText = "Nivel: fara date";
        return;
    }

    const avg = results.reduce((sum, row) => sum + clampTheta(row.theta), 0) / results.length;
    clusterBox.innerHTML = `<span>Nivel general</span><strong>${abilityLabel(avg)}</strong><small>theta mediu ${avg.toFixed(2)}</small>`;
}

function buildHeatmap(weakTopics) {
    if (!weakTopics.length) {
        heatmap.innerHTML = "<p>Nu exista greseli salvate inca.</p>";
        return;
    }

    const max = Math.max(...weakTopics.map(row => Number(row.total)));
    heatmap.innerHTML = weakTopics.map(row => {
        const total = Number(row.total);
        const width = Math.max(18, Math.round((total / max) * 100));
        const heatClass = heatIntensity(total, max);
        return `
            <div class="heat-tile ${heatClass}">
                <div>
                    <strong>${subjectLabel(row.subject)}</strong>
                    <span>${escapeHtml(row.topic)}</span>
                </div>
                <b>${total}</b>
                <div class="heat-bar"><span style="width:${width}%"></span></div>
            </div>
        `;
    }).join("");
}

function predict(results) {
    if (results.length < 3) {
        prediction.innerText = "Trend: ai nevoie de cel putin 3 teste";
        return;
    }

    const latestTheta = clampTheta(results[results.length - 1].theta);
    const previousTheta = clampTheta(results[results.length - 3].theta);
    const trend = latestTheta - previousTheta;
    let text = "Stable";
    if (trend > 0.3) text = "Growth";
    if (trend < -0.3) text = "Risk";
    prediction.innerHTML = `<span>Trend</span><strong>${text}</strong><small>${trend.toFixed(2)} in ultimele 3 teste</small>`;
}

function detectWeakness(weakTopics) {
    if (!weakTopics.length) {
        weakness.innerText = "Topic slab: fara date";
        return;
    }

    const first = weakTopics[0];
    weakness.innerHTML = `<span>Topic slab</span><strong>${subjectLabel(first.subject)}</strong><small>${escapeHtml(first.topic)}</small>`;
}

function heatIntensity(total, max) {
    if (max <= 1 || total / max < 0.34) return "heat-low";
    if (total / max < 0.67) return "heat-medium";
    return "heat-high";
}

function getQuestionChoices(q) {
    if ((q.question_type || "single") === "true_false") {
        return [q.a1 || "Adevarat", q.a2 || "Fals"];
    }
    return [q.a1, q.a2, q.a3];
}

function getCorrectAnswer(q) {
    if ((q.question_type || "single") === "short") {
        return q.acceptable_answers || q.a1 || "Raspuns scurt";
    }
    return getQuestionChoices(q)[Number(q.correct)] || "";
}

function evaluateAnswer(value, q) {
    const type = q.question_type || "single";
    if (type === "short") {
        const answers = String(q.acceptable_answers || q.a1 || "")
            .split("|")
            .map(normalizeAnswer)
            .filter(Boolean);
        return answers.includes(normalizeAnswer(value));
    }
    return Number(value) === Number(q.correct);
}

function normalizeAnswer(value) {
    return String(value || "").trim().toLowerCase().replace(/\s+/g, " ");
}

function difficultyValue(difficulty) {
    if (difficulty === "easy") return -1;
    if (difficulty === "medium") return 0;
    return 1;
}

function abilityLabel(theta) {
    const levelTheta = clampTheta(theta);
    if (levelTheta > 0.5) return "Advanced";
    if (levelTheta > -0.2) return "Intermediate";
    return "Beginner";
}

function subjectLabel(id) {
    const subject = SUBJECTS.find(item => item.id === id);
    return subject ? subject.label : id;
}

function shuffle(array) {
    return array.sort(() => Math.random() - 0.5);
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
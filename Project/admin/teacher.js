let SUBJECT_LABELS = {};
let TEACHER_SUBJECTS = [];
let TEACHER_KNOWLEDGE = {};

function initTheme() {
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
    }
}

function toggleTheme() {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

function escapeAttr(value) {
    return String(value ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll('"', "&quot;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;");
}

function subjectLabel(subject) {
    return SUBJECT_LABELS[subject] || subject;
}

function heatIntensity(total, max) {
    if (max <= 1 || total / max < 0.34) return "heat-low";
    if (total / max < 0.67) return "heat-medium";
    return "heat-high";
}

async function loadSubjects() {
    const res = await fetch("../api/get_subjects.php");
    TEACHER_SUBJECTS = res.ok ? await res.json() : [];
    SUBJECT_LABELS = Object.fromEntries(TEACHER_SUBJECTS.map(subject => [subject.id, subject.label]));

    const options = TEACHER_SUBJECTS.map(subject => `<option value="${escapeAttr(subject.id)}">${escapeHtml(subject.label)}</option>`).join("");
    subjectFilter.innerHTML = options;
    kbSubjectSelect.innerHTML = options;
}

async function loadKnowledgeForTeacher() {
    const subject = kbSubjectSelect.value;
    const res = await fetch("../api/get_knowledge_base.php?subject=" + encodeURIComponent(subject));
    const modules = res.ok ? await res.json() : [];
    TEACHER_KNOWLEDGE[subject] = modules;

    moduleSelect.innerHTML = modules.map(module => `<option value="${module.id}">${escapeHtml(module.title)}</option>`).join("");
    knowledgePreview.innerHTML = modules.length
        ? modules.map(module => `
            <article class="knowledge-admin-card">
                <h4>${escapeHtml(module.title)}</h4>
                ${module.topics.length ? module.topics.map(topic => `
                    <div class="submodule-preview">
                        <strong>${escapeHtml(topic.name)}</strong>
                        <p>${escapeHtml(topic.content)}</p>
                    </div>
                `).join("") : "<p class='muted'>Modul fara submodule.</p>"}
            </article>
        `).join("")
        : "<p>Nu exista module pentru acest obiect.</p>";
}

async function addSubject() {
    const res = await fetch("../api/add_subject.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            title: newSubjectTitle.value,
            slug: newSubjectSlug.value,
            code: newSubjectCode.value,
            description: newSubjectDescription.value
        })
    });

    if (!res.ok) {
        alert("Obiectul exista deja sau datele sunt incomplete.");
        return;
    }

    newSubjectTitle.value = "";
    newSubjectSlug.value = "";
    newSubjectCode.value = "";
    newSubjectDescription.value = "";
    await loadSubjects();
    await loadKnowledgeForTeacher();
    await loadQuestions();
    alert("Obiect adaugat.");
}

async function addModule() {
    const res = await fetch("../api/add_module.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            subject: kbSubjectSelect.value,
            title: newModuleTitle.value
        })
    });

    if (!res.ok) {
        alert("Completeaza numele modulului.");
        return;
    }

    newModuleTitle.value = "";
    await loadKnowledgeForTeacher();
}

async function addSubmodule() {
    const res = await fetch("../api/add_submodule.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            module_id: moduleSelect.value,
            title: newSubmoduleTitle.value,
            content: newSubmoduleContent.value
        })
    });

    if (!res.ok) {
        alert("Alege modulul si completeaza titlul + continutul.");
        return;
    }

    newSubmoduleTitle.value = "";
    newSubmoduleContent.value = "";
    await loadKnowledgeForTeacher();
}

async function loadTeacherSummary() {
    const res = await fetch("../api/get_teacher_summary.php");
    if (!res.ok) return;

    const data = await res.json();
    renderOverview(data);
    renderStudents(data.students || []);
    renderWeakTopics(data.weak_topics || []);
}

function renderOverview(data) {
    const students = data.students || [];
    const subjects = data.subjects || [];
    const totalTests = subjects.reduce((sum, row) => sum + Number(row.tests), 0);
    const avgScore = subjects.length
        ? subjects.reduce((sum, row) => sum + Number(row.avg_score), 0) / subjects.length
        : 0;

    teacherSummary.innerHTML = `
        <div class="stat-card"><span>Studenti</span><strong>${students.length}</strong></div>
        <div class="stat-card"><span>Teste totale</span><strong>${totalTests}</strong></div>
        <div class="stat-card"><span>Scor mediu</span><strong>${Math.round(avgScore * 100)}%</strong></div>
        <div class="stat-card"><span>Obiecte</span><strong>${TEACHER_SUBJECTS.length}</strong></div>
    `;
}

function renderStudents(students) {
    if (!students.length) {
        studentsTable.innerHTML = "<p>Nu exista studenti inca.</p>";
        return;
    }

    studentsTable.innerHTML = `
        <table>
            <thead>
                <tr><th>Nume</th><th>Email</th><th>Teste</th><th>Scor mediu</th><th>Theta mediu</th><th>Ultimul test</th></tr>
            </thead>
            <tbody>
                ${students.map(student => `
                    <tr>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${Number(student.tests)}</td>
                        <td>${Math.round(Number(student.avg_score) * 100)}%</td>
                        <td>${Number(student.avg_theta).toFixed(2)}</td>
                        <td>${escapeHtml(student.last_test || "-")}</td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
    `;
}

function renderWeakTopics(topics) {
    if (!topics.length) {
        weakTopicsTeacher.innerHTML = "<p>Nu exista greseli salvate inca.</p>";
        return;
    }

    const max = Math.max(...topics.map(topic => Number(topic.total)));
    weakTopicsTeacher.innerHTML = topics.map(topic => {
        const total = Number(topic.total);
        const width = Math.max(18, Math.round((total / max) * 100));
        return `
            <div class="heat-tile ${heatIntensity(total, max)}">
                <div>
                    <strong>${subjectLabel(topic.subject)}</strong>
                    <span>${escapeHtml(topic.topic)}</span>
                </div>
                <b>${total}</b>
                <div class="heat-bar"><span style="width:${width}%"></span></div>
            </div>
        `;
    }).join("");
}

async function loadResults() {
    const res = await fetch("../api/get_users_results.php");

    if (!res.ok) {
        results.innerText = "Results could not be loaded.";
        return;
    }

    const data = await res.json();

    if (!data.length) {
        results.innerHTML = "<p>No results yet.</p>";
        return;
    }

    results.innerHTML = `
        <table>
            <thead>
                <tr><th>Student</th><th>Email</th><th>Materie</th><th>Scor</th><th>Corecte</th><th>Theta</th><th>Data</th></tr>
            </thead>
            <tbody>
                ${data.map(r => `
                    <tr>
                        <td>${escapeHtml(r.name)}</td>
                        <td>${escapeHtml(r.email)}</td>
                        <td>${subjectLabel(r.subject)}</td>
                        <td>${Math.round(Number(r.score) * 100)}%</td>
                        <td>${Number(r.correct_answers || 0)}/${Number(r.total_questions || 0)}</td>
                        <td>${Number(r.theta).toFixed(2)}</td>
                        <td>${escapeHtml(r.created_at)}</td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
    `;
}

async function loadQuestions() {
    const subject = subjectFilter.value;
    const res = await fetch("../api/get_questions.php?subject=" + encodeURIComponent(subject));

    if (!res.ok) {
        questions.innerText = "Questions could not be loaded.";
        return;
    }

    const data = await res.json();

    questions.innerHTML = data.length
        ? data.map(q => `
            <div class="question-admin-row">
                <input value="${escapeAttr(q.question)}" id="q${q.id}">
                <button onclick="updateQ(${q.id})">Save</button>
                <button class="secondary" onclick="deleteQ(${q.id})">Delete</button>
            </div>
        `).join("")
        : "<p>No questions for this subject. Adauga intrebari mai jos pentru a crea testul.</p>";
}

async function updateQ(id) {
    const question = document.getElementById("q" + id).value;

    await fetch("../api/update_questions.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ id, question })
    });

    alert("Updated");
}

async function deleteQ(id) {
    await fetch("../api/delete_question.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ id })
    });

    loadQuestions();
}

async function addQuestion() {
    const subject = subjectFilter.value;
    const q = newQ.value;
    const a1 = newA1.value;
    const a2 = newA2.value;
    const a3 = newA3.value;
    const c = newCorrect.value;
    const topic = newTopic.value;
    const diff = newDiff.value;
    const explanation = newExplanation.value;

    await fetch("../api/add_question.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            subject,
            question: q,
            a1,
            a2,
            a3,
            correct: c,
            topic,
            difficulty: diff,
            explanation
        })
    });

    newQ.value = "";
    newA1.value = "";
    newA2.value = "";
    newA3.value = "";
    newCorrect.value = "";
    newTopic.value = "";
    newExplanation.value = "";

    loadQuestions();
}

document.addEventListener("DOMContentLoaded", async () => {
    initTheme();
    await loadSubjects();
    await loadKnowledgeForTeacher();
    await loadTeacherSummary();
    await loadResults();
    await loadQuestions();
});
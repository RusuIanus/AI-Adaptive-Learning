let SUBJECT_LABELS = {};
let TEACHER_SUBJECTS = [];
let TEACHER_KNOWLEDGE = {};
let TEACHER_GROUPS = [];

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

function toast(message) {
    alert(message);
}

async function loadSubjects() {
    const res = await fetch("../api/get_subjects.php");
    TEACHER_SUBJECTS = res.ok ? await res.json() : [];
    SUBJECT_LABELS = Object.fromEntries(TEACHER_SUBJECTS.map(subject => [subject.id, subject.label]));

    const options = TEACHER_SUBJECTS.map(subject => `<option value="${escapeAttr(subject.id)}">${escapeHtml(subject.label)}</option>`).join("");
    subjectFilter.innerHTML = options;
    kbSubjectSelect.innerHTML = options;
    assignmentSubject.innerHTML = options;
    analyticsSubject.innerHTML = `<option value="">Toate materiile</option>${options}`;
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
        toast("Obiectul exista deja sau datele sunt incomplete.");
        return;
    }

    newSubjectTitle.value = "";
    newSubjectSlug.value = "";
    newSubjectCode.value = "";
    newSubjectDescription.value = "";
    await loadSubjects();
    await loadKnowledgeForTeacher();
    await loadQuestions();
    toast("Obiect adaugat.");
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
        toast("Completeaza numele modulului.");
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
        toast("Alege modulul si completeaza titlul + continutul.");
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
        <div class="stat-card"><span>Grupe</span><strong>${TEACHER_GROUPS.length}</strong></div>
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

async function loadGroups() {
    const res = await fetch("../api/get_groups.php");
    TEACHER_GROUPS = res.ok ? await res.json() : [];
    renderGroups();
    renderGroupOptions();
}

function renderGroupOptions() {
    const options = TEACHER_GROUPS.map(group => `<option value="${group.id}">${escapeHtml(group.name)}</option>`).join("");
    groupSelect.innerHTML = options;
    assignmentGroup.innerHTML = options;
}

function renderGroups() {
    if (!TEACHER_GROUPS.length) {
        groupsList.innerHTML = "<p>Nu exista grupe inca.</p>";
        return;
    }

    groupsList.innerHTML = TEACHER_GROUPS.map(group => `
        <article class="group-card">
            <div>
                <strong>${escapeHtml(group.name)}</strong>
                <p>${escapeHtml(group.description || "Fara descriere")}</p>
            </div>
            <span class="level-pill">${group.students.length} studenti</span>
            <div class="student-chips">
                ${group.students.length ? group.students.map(student => `<span>${escapeHtml(student.name)} (${escapeHtml(student.email)})</span>`).join("") : "<small>Adauga studenti dupa email.</small>"}
            </div>
        </article>
    `).join("");
}

async function createGroup() {
    const res = await fetch("../api/create_group.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            name: groupName.value,
            description: groupDescription.value
        })
    });

    if (!res.ok) {
        toast("Completeaza numele grupei.");
        return;
    }

    groupName.value = "";
    groupDescription.value = "";
    await loadGroups();
    await loadTeacherSummary();
}

async function addStudentToGroup() {
    const res = await fetch("../api/add_group_student.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            group_id: groupSelect.value,
            email: studentEmail.value
        })
    });
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
        toast(data.message || "Nu am putut adauga studentul.");
        return;
    }

    studentEmail.value = "";
    await loadGroups();
}

async function createAssignment() {
    const res = await fetch("../api/create_assignment.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            group_id: assignmentGroup.value,
            subject: assignmentSubject.value,
            title: assignmentTitle.value,
            due_at: assignmentDue.value,
            time_limit: assignmentTime.value,
            question_count: assignmentCount.value
        })
    });

    if (!res.ok) {
        toast("Completeaza grupa, materia si titlul testului.");
        return;
    }

    assignmentTitle.value = "";
    assignmentDue.value = "";
    await loadAssignments();
}

async function loadAssignments() {
    const res = await fetch("../api/get_assignments.php");
    const data = res.ok ? await res.json() : [];

    assignmentsList.innerHTML = data.length ? `
        <table>
            <thead>
                <tr><th>Titlu</th><th>Grupa</th><th>Materie</th><th>Deadline</th><th>Intrebari</th><th>Completari</th></tr>
            </thead>
            <tbody>
                ${data.map(row => `
                    <tr>
                        <td>${escapeHtml(row.title)}</td>
                        <td>${escapeHtml(row.group_name)}</td>
                        <td>${subjectLabel(row.subject)}</td>
                        <td>${escapeHtml(row.due_at || "-")}</td>
                        <td>${Number(row.question_count)}</td>
                        <td>${Number(row.completed_count || 0)}/${Number(row.student_count || 0)}</td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
    ` : "<p>Nu exista teste atribuite.</p>";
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
                <span class="level-pill">${escapeHtml(q.question_type || "single")}</span>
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

    toast("Updated");
}

async function deleteQ(id) {
    await fetch("../api/delete_question.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ id })
    });

    loadQuestions();
    loadQuestionAnalytics();
}

async function addQuestion() {
    const subject = subjectFilter.value;

    await fetch("../api/add_question.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            subject,
            question: newQ.value,
            a1: newA1.value,
            a2: newA2.value,
            a3: newA3.value,
            correct: newCorrect.value,
            topic: newTopic.value,
            difficulty: newDiff.value,
            explanation: newExplanation.value,
            question_type: newQuestionType.value,
            acceptable_answers: newAcceptableAnswers.value
        })
    });

    [newQ, newA1, newA2, newA3, newCorrect, newTopic, newExplanation, newAcceptableAnswers].forEach(input => input.value = "");

    await loadQuestions();
    await loadQuestionAnalytics();
}

async function loadQuestionAnalytics() {
    const subject = analyticsSubject.value;
    const res = await fetch("../api/get_question_analytics.php?subject=" + encodeURIComponent(subject));
    const data = res.ok ? await res.json() : [];

    if (!data.length) {
        questionAnalytics.innerHTML = "<p>Nu exista incercari pe intrebari inca.</p>";
        return;
    }

    questionAnalytics.innerHTML = `
        <table>
            <thead>
                <tr><th>Materie</th><th>Tip</th><th>Intrebare</th><th>Incercari</th><th>Corecte</th><th>Rata succes</th><th>Interpretare</th></tr>
            </thead>
            <tbody>
                ${data.map(row => {
                    const attempts = Number(row.attempts);
                    const rate = row.success_rate === null ? null : Number(row.success_rate);
                    const label = attempts === 0 ? "Fara date" : (rate < 0.35 ? "Prea grea / neclara" : (rate > 0.9 ? "Prea usoara" : "Echilibrata"));
                    return `
                        <tr>
                            <td>${subjectLabel(row.subject)}</td>
                            <td>${escapeHtml(row.question_type)}</td>
                            <td>${escapeHtml(row.question)}</td>
                            <td>${attempts}</td>
                            <td>${Number(row.correct_count)}</td>
                            <td>${rate === null ? "-" : Math.round(rate * 100) + "%"}</td>
                            <td><span class="level-pill">${label}</span></td>
                        </tr>
                    `;
                }).join("")}
            </tbody>
        </table>
    `;
}

document.addEventListener("DOMContentLoaded", async () => {
    initTheme();
    await loadSubjects();
    await loadGroups();
    await loadKnowledgeForTeacher();
    await loadTeacherSummary();
    await loadResults();
    await loadAssignments();
    await loadQuestions();
    await loadQuestionAnalytics();
});
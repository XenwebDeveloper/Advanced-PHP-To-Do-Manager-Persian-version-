function ajaxPost(url, dataObj) {
    const form = new URLSearchParams();
    for (const k in dataObj) form.append(k, dataObj[k]);
    return fetch(url, { method: "POST", body: form }).then(r => r.text());
}

function register() {
    const u = document.getElementById("regUser").value.trim();
    const p = document.getElementById("regPass").value;
    ajaxPost("register.php", { username: u, password: p }).then(res => {
        if (res.trim() === "success") window.location = "index.php";
        else alert("Register failed: " + res);
    }).catch(err => alert(err));
}

function login() {
    const u = document.getElementById("loginUser").value.trim();
    const p = document.getElementById("loginPass").value;
    ajaxPost("login.php", { username: u, password: p }).then(res => {
        if (res.trim() === "success") window.location = "index.php";
        else alert("Login failed: " + res);
    }).catch(err => alert(err));
}

function logout() {
    fetch("logout.php").then(() => window.location = "auth.php");
}

/* existing task functions */
function loadTasks() {
    fetch("get_tasks.php").then(r => r.json()).then(tasks => {
        const list = document.getElementById("taskList");
        list.innerHTML = "";
        tasks.forEach(t => {
            const div = document.createElement('div');
            div.className = 'task';
            div.innerHTML = `<div class="task-text"><h3>${escapeHtml(t.title)}</h3><p>${escapeHtml(t.description)}</p></div>
                             <button onclick="deleteTask(${t.id})">Delete</button>`;
            list.appendChild(div);
        });
    });
}

function createTask() {
    const title = document.getElementById("taskTitle").value.trim();
    const desc = document.getElementById("taskDescription").value.trim();
    ajaxPost("create_task.php", { title: title, description: desc }).then(res => {
        if (res.trim() === "success") {
            document.getElementById("taskTitle").value = "";
            document.getElementById("taskDescription").value = "";
            loadTasks();
        } else {
            alert("Create failed: " + res);
            if (res.indexOf("not_logged_in") >= 0) window.location = "auth.php";
        }
    });
}

function deleteTask(id) {
    fetch("delete_task.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    })
        .then(r => r.text())
        .then(res => {
            if (res.trim() === "success") {
                loadTasks();
            } else {
                alert("Delete failed: " + res);
            }
        });
}


function escapeHtml(s) { if (!s) return ''; return s.replace(/[&<>\"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

window.addEventListener('load', function () {
    // if on index page, load tasks
    if (document.getElementById('taskList')) loadTasks();
});
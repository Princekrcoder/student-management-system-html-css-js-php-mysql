(function () {
  "use strict";

  // 🎨 UI Helpers
  const toast = document.getElementById("toast");
  const modal = document.getElementById("modal");
  const modalTitle = document.getElementById("modalTitle");
  const modalContent = document.getElementById("modalContent");

  const showToast = (msg) => {
    toast.textContent = msg;
    toast.style.display = "block";
    setTimeout(() => (toast.style.display = "none"), 2500);
  };

  const openModal = (title, contentHTML) => {
    modalTitle.textContent = title;
    modalContent.innerHTML = contentHTML;
    modal.style.display = "flex";
  };

  const closeModal = () => {
    modal.style.display = "none";
    modalContent.innerHTML = "";
  };

  document.getElementById("modalClose").addEventListener("click", closeModal);
  modal.addEventListener("click", (e) => {
    if (e.target === modal) closeModal();
  });

  // 🌐 API Helper
  async function api(url, method = "GET", body = null) {
    try {
      const options = { method };
      if (body) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(body);
      }
      const res = await fetch(url, options);
      return await res.json();
    } catch (err) {
      console.error("API Error:", err);
      showToast("⚠️ Server not responding");
      return { error: true };
    }
  }

  // Helper to normalize API data format
  const normalize = (res) => (Array.isArray(res) ? res : res.data || []);

  // 📦 Loaders
  async function loadStudents() {
    const result = await api("../php/students.php?action=list");
    const data = normalize(result);
    const tbody = document.querySelector("#studentsTable tbody");
    tbody.innerHTML = data.length
      ? data
          .map(
            (s) => `
        <tr>
          <td>${s.roll_no}</td>
          <td>${s.name}</td>
          <td>${s.class_name}</td>
          <td>${s.section_name}</td>
          <td>${s.email}</td>
          <td>Yes</td>
          <td><button class="btn btn--small delete-student" data-id="${s.id}">Delete</button></td>
        </tr>`
          )
          .join("")
      : `<tr><td colspan="7" style="text-align:center;">No students found</td></tr>`;
  }

  async function loadTeachers() {
    const result = await api("../php/teachers.php?action=list");
    const data = normalize(result);
    const tbody = document.querySelector("#teachersTable tbody");
    tbody.innerHTML = data.length
      ? data
          .map(
            (t) => `
        <tr>
          <td>${t.emp_no}</td>
          <td>${t.name}</td>
          <td>${t.email}</td>
          <td>Yes</td>
          <td><button class="btn btn--small delete-teacher" data-id="${t.id}">Delete</button></td>
        </tr>`
          )
          .join("")
      : `<tr><td colspan="5" style="text-align:center;">No teachers found</td></tr>`;
  }

  async function loadClasses() {
    const result = await api("../php/classes.php?action=list");
    const data = normalize(result);
    const tbody = document.querySelector("#classTable tbody");
    tbody.innerHTML = data.length
      ? data
          .map(
            (c) => `
        <tr>
          <td>${c.class_name}</td>
          <td>${c.section_name}</td>
          <td><button class="btn btn--small delete-class" data-id="${c.id}">Delete</button></td>
        </tr>`
          )
          .join("")
      : `<tr><td colspan="3" style="text-align:center;">No classes found</td></tr>`;
  }

  async function loadSubjects() {
    const result = await api("../php/subjects.php?action=list");
    const data = normalize(result);
    const tbody = document.querySelector("#subjectsTable tbody");
    tbody.innerHTML = data.length
      ? data
          .map(
            (s) => `
        <tr>
          <td>${s.subject_name}</td>
          <td><button class="btn btn--small delete-subject" data-id="${s.id}">Delete</button></td>
        </tr>`
          )
          .join("")
      : `<tr><td colspan="2" style="text-align:center;">No subjects found</td></tr>`;
  }

  async function renderAll() {
    await loadStudents();
    await loadTeachers();
    await loadClasses();
    await loadSubjects();
  }

  // ➕ Add Student
  document.getElementById("addStudentBtn").addEventListener("click", () => {
    openModal(
      "Add Student",
      `
      <form id="addStudentForm" class="form form--stacked">
        <input type="text" id="stuName" placeholder="Full Name" required />
        <input type="text" id="stuRoll" placeholder="Roll No" required />
        <input type="email" id="stuEmail" placeholder="Email" required />
        <input type="text" id="stuClass" placeholder="Class Name" required />
        <input type="text" id="stuSection" placeholder="Section" required />
        <input type="password" id="stuPassword" placeholder="Password" required />
        <button class="btn" type="submit">Save</button>
      </form>`
    );

    document
      .getElementById("addStudentForm")
      .addEventListener("submit", async (e) => {
        e.preventDefault();
        const payload = {
          name: stuName.value.trim(),
          roll_no: stuRoll.value.trim(),
          email: stuEmail.value.trim(),
          class_name: stuClass.value.trim(),
          section_name: stuSection.value.trim(),
          password: stuPassword.value,
        };
        if (!payload.name || !payload.roll_no || !payload.email)
          return showToast("⚠️ Please fill all fields");

        const res = await api("../php/students.php?action=add", "POST", payload);
        if (res.success) {
          showToast("✅ Student added");
          closeModal();
          loadStudents();
        } else showToast(res.error || "❌ Failed to add student");
      });
  });

  // ➕ Add Teacher
  document.getElementById("addTeacherBtn").addEventListener("click", () => {
    openModal(
      "Add Teacher",
      `
      <form id="addTeacherForm" class="form form--stacked">
        <input type="text" id="teachName" placeholder="Full Name" required />
        <input type="text" id="teachEmp" placeholder="Employee No" required />
        <input type="email" id="teachEmail" placeholder="Email" required />
        <input type="password" id="teachPassword" placeholder="Password" required />
        <button class="btn" type="submit">Save</button>
      </form>`
    );

    document
      .getElementById("addTeacherForm")
      .addEventListener("submit", async (e) => {
        e.preventDefault();
        const payload = {
          name: teachName.value.trim(),
          emp_no: teachEmp.value.trim(),
          email: teachEmail.value.trim(),
          password: teachPassword.value,
        };
        if (!payload.name || !payload.emp_no || !payload.email)
          return showToast("⚠️ Please fill all fields");

        const res = await api("../php/teachers.php?action=add", "POST", payload);
        if (res.success) {
          showToast("✅ Teacher added");
          closeModal();
          loadTeachers();
        } else showToast(res.error || "❌ Failed to add teacher");
      });
  });

  // ➕ Add Class
  document.getElementById("classForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const payload = {
      class_name: document.getElementById("className").value.trim(),
      section_name: document.getElementById("sectionName").value.trim(),
    };
    if (!payload.class_name || !payload.section_name)
      return showToast("⚠️ Enter both fields");

    const res = await api("../php/classes.php?action=add", "POST", payload);
    if (res.success) {
      showToast("✅ Class added");
      e.target.reset();
      loadClasses();
    } else showToast(res.error || "❌ Failed to add class");
  });

  // ➕ Add Subject
  document.getElementById("subjectForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const payload = {
      subject_name: document.getElementById("subjectName").value.trim(),
    };
    if (!payload.subject_name) return showToast("⚠️ Enter subject name");

    const res = await api("../php/subjects.php?action=add", "POST", payload);
    if (res.success) {
      showToast("✅ Subject added");
      e.target.reset();
      loadSubjects();
    } else showToast(res.error || "❌ Failed to add subject");
  });

  // 🗑️ Delete Handlers
  document.body.addEventListener("click", async (e) => {
    if (e.target.classList.contains("delete-student")) {
      if (!confirm("Delete this student?")) return;
      await api("../php/students.php?action=delete", "POST", { id: e.target.dataset.id });
      loadStudents();
    }
    if (e.target.classList.contains("delete-teacher")) {
      if (!confirm("Delete this teacher?")) return;
      await api("../php/teachers.php?action=delete", "POST", { id: e.target.dataset.id });
      loadTeachers();
    }
    if (e.target.classList.contains("delete-class")) {
      if (!confirm("Delete this class?")) return;
      await api("../php/classes.php?action=delete", "POST", { id: e.target.dataset.id });
      loadClasses();
    }
    if (e.target.classList.contains("delete-subject")) {
      if (!confirm("Delete this subject?")) return;
      await api("../php/subjects.php?action=delete", "POST", { id: e.target.dataset.id });
      loadSubjects();
    }
  });

  // 🌐 Navigation / Logout
  document.querySelectorAll(".nav__item").forEach((b) =>
    b.addEventListener("click", () => {
      document.querySelectorAll(".nav__item").forEach((x) =>
        x.classList.remove("is-active")
      );
      b.classList.add("is-active");
      const target = b.dataset.target;
      document.querySelectorAll(".section").forEach((s) =>
        s.classList.toggle("is-visible", s.id === `section-${target}`)
      );
      document.getElementById("section-title").textContent = b.textContent;
    })
  );

  document.querySelectorAll(".tab").forEach((t) =>
    t.addEventListener("click", () => {
      t.parentNode
        .querySelectorAll(".tab")
        .forEach((x) => x.classList.remove("is-active"));
      t.classList.add("is-active");
      const name = t.dataset.tab;
      const sec = t.closest(".section");
      sec.querySelectorAll(".tab-panel").forEach((p) =>
        p.classList.toggle("is-visible", p.id === `tab-${name}`)
      );
    })
  );

  document.getElementById("logoutBtn").addEventListener("click", () => {
    window.location.href = "../php/logout.php";
  });

  // 🚀 Init
  document.addEventListener("DOMContentLoaded", async () => {
    await renderAll();
    showToast("✅ Dashboard loaded successfully");
  });
})();

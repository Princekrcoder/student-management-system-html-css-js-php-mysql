<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>School Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="brand">Admin</div>
      <nav class="nav">
        <button class="nav__item is-active" data-target="users">User Management</button>
        <button class="nav__item" data-target="classes">Class & Section</button>
        <button class="nav__item" data-target="subjects">Subject Management</button>
      </nav>
    </aside>

    <!-- Main -->
    <main class="main">
      <header class="header">
        <h1 id="section-title">User Management</h1>
        <div class="header__actions">
          <form action="logout.php" method="POST">
            <button id="logoutBtn" class="btn btn--secondary" type="submit">Logout</button>
          </form>
        </div>
      </header>

      <!-- ========== USER SECTION ========== -->
      <section id="section-users" class="section is-visible">
        <div class="tabs">
          <button class="tab is-active" data-tab="students">Students</button>
          <button class="tab" data-tab="teachers">Teachers</button>
        </div>

        <!-- Students -->
        <div id="tab-students" class="tab-panel is-visible">
          <div class="panel__header">
            <h2>Students</h2>
            <button id="addStudentBtn" class="btn">Add Student</button>
          </div>
          <div class="filters">
            <input id="studentSearch" type="text" placeholder="Search students by name or roll no..." />
          </div>
          <div class="table-wrap">
            <table id="studentsTable">
              <thead>
                <tr>
                  <th>Roll No</th>
                  <th>Name</th>
                  <th>Class</th>
                  <th>Section</th>
                  <th>Email</th>
                  <th>Login</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <!-- Teachers -->
        <div id="tab-teachers" class="tab-panel">
          <div class="panel__header">
            <h2>Teachers</h2>
            <button id="addTeacherBtn" class="btn">Add Teacher</button>
          </div>
          <div class="filters">
            <input id="teacherSearch" type="text" placeholder="Search teachers by name or emp no..." />
          </div>
          <div class="table-wrap">
            <table id="teachersTable">
              <thead>
                <tr>
                  <th>Emp No</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Login</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ========== CLASS SECTION ========== -->
      <section id="section-classes" class="section">
        <div class="grid grid--2">
          <!-- Class creation -->
          <div class="card">
            <div class="card__header"><h2>Classes & Sections</h2></div>
            <div class="card__content">
              <form id="classForm" class="form form--inline">
                <input type="text" id="className" placeholder="Class name (e.g., 10th)" required />
                <input type="text" id="sectionName" placeholder="Section (e.g., A)" required />
                <button class="btn" type="submit">Create</button>
              </form>
              <div class="table-wrap">
                <table id="classTable">
                  <thead>
                    <tr>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Assign teacher -->
          <div class="card">
            <div class="card__header"><h2>Assign Subject Teacher</h2></div>
            <div class="card__content">
              <form id="assignTeacherForm" class="form form--stacked">
                <select id="assignClass" required></select>
                <select id="assignSubject" required></select>
                <select id="assignTeacher" required></select>
                <button class="btn" type="submit">Assign</button>
              </form>
              <div class="table-wrap">
                <table id="teacherAssignmentsTable">
                  <thead>
                    <tr>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Subject</th>
                      <th>Teacher</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== SUBJECT SECTION ========== -->
      <section id="section-subjects" class="section">
        <div class="grid grid--2">
          <div class="card">
            <div class="card__header"><h2>Subjects</h2></div>
            <div class="card__content">
              <form id="subjectForm" class="form form--inline">
                <input type="text" id="subjectName" placeholder="Subject name" required />
                <button class="btn" type="submit">Add</button>
              </form>
              <div class="table-wrap">
                <table id="subjectsTable">
                  <thead>
                    <tr><th>Subject</th><th>Actions</th></tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card__header"><h2>Allocate Subjects to Classes</h2></div>
            <div class="card__content">
              <form id="allocateSubjectForm" class="form form--stacked">
                <select id="allocClass" required></select>
                <select id="allocSubject" required></select>
                <button class="btn" type="submit">Allocate</button>
              </form>
              <div class="table-wrap">
                <table id="classSubjectsTable">
                  <thead>
                    <tr>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Subject</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- ========== MODAL (Add/Edit Forms) ========== -->
  <div id="modal" class="modal">
    <div class="modal__dialog">
      <div class="modal__header">
        <h3 id="modalTitle">Modal</h3>
        <button id="modalClose" class="icon-btn" aria-label="Close">×</button>
      </div>
      <div class="modal__content" id="modalContent">
        <!-- Dynamic form injected by app.js -->
      </div>
    </div>
  </div>

  <div id="loader" class="loader" style="display:none;">Loading...</div>
  <div id="toast" class="toast" style="display:none;"></div>
  <div id="errorBox" class="error-box" style="display:none;"></div>

  <!-- JS -->
  <script src="app.js"></script>
</body>
</html>

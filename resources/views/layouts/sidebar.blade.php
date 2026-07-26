  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
      <div class="logo-text">
        <h6>EduPrime</h6>
        <small>Admin Panel</small>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-section-title">Modules List</div>

      <a href="{{ route('appsetup.index') }}" class="nav-item-dash active" data-page="appsetups">
        <span class="nav-icon"><i class="bi bi-grid-fill"></i></span>
        <span class="nav-label">Application Setup</span>
      </a>
      <a href="students.html" class="nav-item-dash" data-page="students.html">
        <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
        <span class="nav-label">Students</span>
        <span class="nav-badge">124</span>
      </a>
      <a href="classes.html" class="nav-item-dash" data-page="classes.html">
        <span class="nav-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
        <span class="nav-label">Class Management</span>
      </a>
      <a href="notices.html" class="nav-item-dash" data-page="notices.html">
        <span class="nav-icon"><i class="bi bi-bell-fill"></i></span>
        <span class="nav-label">Notice Board</span>
        <span class="nav-badge">6</span>
      </a>

      <div class="sidebar-section-title">Academic</div>

      <div class="nav-item-parent">
        <span class="nav-icon"><i class="bi bi-person-badge-fill"></i></span>
        <span class="nav-label">Teachers</span>
        <i class="bi bi-chevron-right nav-arrow"></i>
      </div>
      <div class="nav-submenu">
        <a href="teachers.html" class="nav-sub-item" data-page="teachers.html"><span class="sub-dot"></span>All Teachers</a>
        <a href="teachers.html#add" class="nav-sub-item" data-page="teachers-add.html"><span class="sub-dot"></span>Add New Teacher</a>
        <a href="teachers.html#departments" class="nav-sub-item" data-page="teachers-dept.html"><span class="sub-dot"></span>By Department</a>
      </div>

      <div class="nav-item-parent">
        <span class="nav-icon"><i class="bi bi-calendar3"></i></span>
        <span class="nav-label">Exam Schedule</span>
        <i class="bi bi-chevron-right nav-arrow"></i>
      </div>
      <div class="nav-submenu">
        <a href="exams.html" class="nav-sub-item" data-page="exams.html"><span class="sub-dot"></span>Schedule List</a>
        <a href="exams.html#add" class="nav-sub-item" data-page="exams-add.html"><span class="sub-dot"></span>Add New Exam</a>
        <a href="exams.html#upcoming" class="nav-sub-item" data-page="exams-upcoming.html"><span class="sub-dot"></span>Upcoming Exams</a>
        <a href="exams.html#archive" class="nav-sub-item" data-page="exams-archive.html"><span class="sub-dot"></span>Archive</a>
      </div>

      <div class="nav-item-parent">
        <span class="nav-icon"><i class="bi bi-file-earmark-text-fill"></i></span>
        <span class="nav-label">Results Management</span>
        <i class="bi bi-chevron-right nav-arrow"></i>
      </div>
      <div class="nav-submenu">
        <a href="results.html" class="nav-sub-item" data-page="results.html"><span class="sub-dot"></span>Results List</a>
        <a href="results.html#publish" class="nav-sub-item" data-page="results-publish.html"><span class="sub-dot"></span>Publish Results</a>
        <a href="results.html#marksheet" class="nav-sub-item" data-page="results-marksheet.html"><span class="sub-dot"></span>Marksheet</a>
        <a href="results.html#transcript" class="nav-sub-item" data-page="results-transcript.html"><span class="sub-dot"></span>Transcript</a>
      </div>

      <div class="nav-item-parent">
        <span class="nav-icon"><i class="bi bi-cash-coin"></i></span>
        <span class="nav-label">Fee Management</span>
        <i class="bi bi-chevron-right nav-arrow"></i>
      </div>
      <div class="nav-submenu">
        <a href="fees.html" class="nav-sub-item" data-page="fees.html"><span class="sub-dot"></span>Fee List</a>
        <a href="fees-collect.html" class="nav-sub-item" data-page="fees-collect.html"><span class="sub-dot"></span>Fee Collection</a>
        <a href="fees-pending.html" class="nav-sub-item" data-page="fees-pending.html"><span class="sub-dot"></span>Pending Fees</a>
        <a href="fees-history.html" class="nav-sub-item" data-page="fees-history.html"><span class="sub-dot"></span>Payment History</a>
        <a href="fees-report.html" class="nav-sub-item" data-page="fees-report.html"><span class="sub-dot"></span>Financial Report</a>
      </div>

      <div class="sidebar-section-title">Settings</div>

      <a href="#" class="nav-item-dash">
        <span class="nav-icon"><i class="bi bi-gear-fill"></i></span>
        <span class="nav-label">General Settings</span>
      </a>
      <a href="../index.html" class="nav-item-dash">
        <span class="nav-icon"><i class="bi bi-house-fill"></i></span>
        <span class="nav-label">Main Website</span>
      </a>
      {{--<a href="{{ route('logout') }}" class="nav-item-dash" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>
        <span class="nav-label">Log Out</span>
      </a>--}}
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <img src="https://randomuser.me/api/portraits/men/60.jpg" alt="Admin" />
        <div class="user-info">
          <h6>Prof. Dr. Rafiq</h6>
          <small>Super Admin</small>
        </div>
      </div>
    </div>
  </aside>
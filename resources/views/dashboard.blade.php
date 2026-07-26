<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard — EduPrime Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="{{asset('admin/css/dashboard.css')}}" />
</head>
<body>

<div class="sidebar-overlay"></div>

<div class="dash-wrapper">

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
      <div class="sidebar-section-title">Main Menu</div>

      <a href="index.html" class="nav-item-dash active" data-page="index.html">
        <span class="nav-icon"><i class="bi bi-grid-fill"></i></span>
        <span class="nav-label">Dashboard</span>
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

      <!-- Teachers -->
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

      <!-- Exam Schedule -->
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

      <!-- Results Management -->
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

      <!-- Fee Management -->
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
      <a href="#" class="nav-item-dash">
        <span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>
        <span class="nav-label">Log Out</span>
      </a>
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

  <!-- ===== MAIN AREA ===== -->
  <div class="main-area" id="mainArea">

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="topbar-left">
        <button id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="topbar-breadcrumb">
          Admin / <span>Dashboard</span>
        </div>
      </div>
      <div class="topbar-right">
        <button class="topbar-icon-btn"><i class="bi bi-search"></i></button>
        <button class="topbar-icon-btn">
          <i class="bi bi-bell-fill"></i>
          <span class="notif-dot"></span>
        </button>
        <button class="topbar-icon-btn"><i class="bi bi-envelope-fill"></i></button>
        <img src="https://randomuser.me/api/portraits/men/60.jpg" alt="Admin" class="topbar-avatar" />
      </div>
    </header>

    <!-- PAGE CONTENT -->
    <div class="page-content">

      <!-- Page header -->
      <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
          <h4><i class="bi bi-grid-fill me-2 text-primary"></i>Dashboard</h4>
          <p>Welcome, Prof. Dr. Rafiq — here is today's summary.</p>
        </div>
        <div class="d-flex gap-2">
          <span class="badge bg-success px-3 py-2"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>System Active</span>
          <button class="btn btn-sm btn-primary px-3"><i class="bi bi-download me-1"></i>Report</button>
        </div>
      </div>

      <!-- ===== STAT CARDS ===== -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="stat-card" style="--sc-color:#0d6efd">
            <div class="stat-icon-wrap" style="background:#dbeafe">
              <i class="bi bi-people-fill text-primary"></i>
            </div>
            <div class="stat-info">
              <h3 class="stat-count" data-target="1240">0</h3>
              <p>Total Students</p>
            </div>
            <div class="stat-trend">
              <div class="trend-val trend-up"><i class="bi bi-arrow-up-short"></i>8.2%</div>
              <small>vs. last month</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card" style="--sc-color:#198754">
            <div class="stat-icon-wrap" style="background:#dcfce7">
              <i class="bi bi-person-badge-fill text-success"></i>
            </div>
            <div class="stat-info">
              <h3 class="stat-count" data-target="48">0</h3>
              <p>Active Teachers</p>
            </div>
            <div class="stat-trend">
              <div class="trend-val trend-up"><i class="bi bi-arrow-up-short"></i>2 new</div>
              <small>this semester</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card" style="--sc-color:#ffc107">
            <div class="stat-icon-wrap" style="background:#fef9c3">
              <i class="bi bi-journal-bookmark-fill text-warning"></i>
            </div>
            <div class="stat-info">
              <h3 class="stat-count" data-target="32">0</h3>
              <p>Active Classes</p>
            </div>
            <div class="stat-trend">
              <div class="trend-val trend-up"><i class="bi bi-arrow-up-short"></i>4 new</div>
              <small>this semester</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card" style="--sc-color:#dc3545">
            <div class="stat-icon-wrap" style="background:#fee2e2">
              <i class="bi bi-cash-coin text-danger"></i>
            </div>
            <div class="stat-info">
              <h3 class="stat-count" data-target="96">0</h3>
              <p>% Fee Collection</p>
            </div>
            <div class="stat-trend">
              <div class="trend-val trend-down"><i class="bi bi-arrow-down-short"></i>1.5%</div>
              <small>vs. last month</small>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== CHARTS ROW ===== -->
      <div class="row g-3 mb-4">

        <!-- Bar chart -->
        <div class="col-lg-8">
          <div class="dash-card h-100">
            <div class="dash-card-header">
              <h6><i class="bi bi-bar-chart-fill"></i> Monthly Admissions (2026)</h6>
              <select class="form-select form-select-sm" style="width:auto">
                <option>2026</option>
                <option>2025</option>
              </select>
            </div>
            <div class="dash-card-body">
              <div class="chart-wrap" id="barChart">
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="80" data-val="80"></div><span class="bar-label">Jan</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="110" data-val="110"></div><span class="bar-label">Feb</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#ffc107;height:0" data-h="160" data-val="160"></div><span class="bar-label">Mar</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="130" data-val="130"></div><span class="bar-label">Apr</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="90"  data-val="90"></div><span class="bar-label">May</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="70"  data-val="70"></div><span class="bar-label">Jun</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#198754;height:0" data-h="185" data-val="185"></div><span class="bar-label">Jul</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="140" data-val="140"></div><span class="bar-label">Aug</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="120" data-val="120"></div><span class="bar-label">Sep</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="100" data-val="100"></div><span class="bar-label">Oct</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="60"  data-val="60"></div><span class="bar-label">Nov</span></div>
                <div class="bar-group"><div class="bar-fill" style="background:#0d6efd;height:0" data-h="50"  data-val="50"></div><span class="bar-label">Dec</span></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Donut chart -->
        <div class="col-lg-4">
          <div class="dash-card h-100">
            <div class="dash-card-header">
              <h6><i class="bi bi-pie-chart-fill"></i> By Department</h6>
            </div>
            <div class="dash-card-body text-center">
              <div class="donut-wrap mb-3">
                <svg id="donutSvg" viewBox="0 0 160 160"></svg>
                <div class="donut-center">
                  <h5>1240</h5>
                  <small>Total</small>
                </div>
              </div>
              <div class="d-flex flex-column gap-1 text-start" style="font-size:.78rem">
                <div class="d-flex justify-content-between"><span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#0d6efd"></span>Computer Science</span><strong>45%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#198754"></span>Business Administration</span><strong>25%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#ffc107"></span>Engineering</span><strong>18%</strong></div>
                <div class="d-flex justify-content-between"><span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#dc3545"></span>Others</span><strong>12%</strong></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== RECENT STUDENTS + ACTIVITY ===== -->
      <div class="row g-3">

        <!-- Recent admissions table -->
        <div class="col-lg-8">
          <div class="dash-card">
            <div class="dash-card-header">
              <h6><i class="bi bi-person-plus-fill"></i> Recent Admissions</h6>
              <a href="students.html" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="dash-card-body p-0">
              <table class="dash-table">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Roll</th>
                    <th>Department</th>
                    <th>Admission Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="https://randomuser.me/api/portraits/men/10.jpg" width="32" height="32" class="rounded-circle" />
                        <span class="fw-semibold">Arif Hossen</span>
                      </div>
                    </td>
                    <td class="text-muted">EDP-001</td>
                    <td><span class="tag tag-primary">Computer Science</span></td>
                    <td class="text-muted">Jul 15, 2026</td>
                    <td><span class="tag tag-success">Active</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="https://randomuser.me/api/portraits/women/12.jpg" width="32" height="32" class="rounded-circle" />
                        <span class="fw-semibold">Mim Akter</span>
                      </div>
                    </td>
                    <td class="text-muted">EDP-002</td>
                    <td><span class="tag tag-success">Business Administration</span></td>
                    <td class="text-muted">Jul 14, 2026</td>
                    <td><span class="tag tag-success">Active</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="https://randomuser.me/api/portraits/men/18.jpg" width="32" height="32" class="rounded-circle" />
                        <span class="fw-semibold">Tanvir Ahmed</span>
                      </div>
                    </td>
                    <td class="text-muted">EDP-003</td>
                    <td><span class="tag tag-danger">Engineering</span></td>
                    <td class="text-muted">Jul 13, 2026</td>
                    <td><span class="tag tag-warning">Pending</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="https://randomuser.me/api/portraits/women/25.jpg" width="32" height="32" class="rounded-circle" />
                        <span class="fw-semibold">Sumaiya Khanam</span>
                      </div>
                    </td>
                    <td class="text-muted">EDP-004</td>
                    <td><span class="tag tag-primary">Computer Science</span></td>
                    <td class="text-muted">Jul 12, 2026</td>
                    <td><span class="tag tag-success">Active</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="https://randomuser.me/api/portraits/men/33.jpg" width="32" height="32" class="rounded-circle" />
                        <span class="fw-semibold">Rakib Hasan</span>
                      </div>
                    </td>
                    <td class="text-muted">EDP-005</td>
                    <td><span class="tag tag-dark">Social Sciences</span></td>
                    <td class="text-muted">Jul 10, 2026</td>
                    <td><span class="tag tag-danger">Cancelled</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Activity feed -->
        <div class="col-lg-4">
          <div class="dash-card h-100">
            <div class="dash-card-header">
              <h6><i class="bi bi-activity"></i> Recent Activity</h6>
            </div>
            <div class="dash-card-body">
              <ul class="activity-feed">
                <li class="activity-item">
                  <div class="activity-dot" style="background:#0d6efd"></div>
                  <div>
                    <p>New notice published <strong>"Admissions Open 2026"</strong></p>
                    <small>10 minutes ago</small>
                  </div>
                </li>
                <li class="activity-item">
                  <div class="activity-dot" style="background:#198754"></div>
                  <div>
                    <p><strong>Arif Hossen</strong> has been newly enrolled</p>
                    <small>30 minutes ago</small>
                  </div>
                </li>
                <li class="activity-item">
                  <div class="activity-dot" style="background:#ffc107"></div>
                  <div>
                    <p>Exam schedule has been updated</p>
                    <small>2 hours ago</small>
                  </div>
                </li>
                <li class="activity-item">
                  <div class="activity-dot" style="background:#dc3545"></div>
                  <div>
                    <p><strong>Rakib Hasan</strong>'s enrollment has been cancelled</p>
                    <small>3 hours ago</small>
                  </div>
                </li>
                <li class="activity-item">
                  <div class="activity-dot" style="background:#0dcaf0"></div>
                  <div>
                    <p>New seats added to AI class</p>
                    <small>5 hours ago</small>
                  </div>
                </li>
                <li class="activity-item">
                  <div class="activity-dot" style="background:#6f42c1"></div>
                  <div>
                    <p>Merit scholarship evaluation completed</p>
                    <small>Yesterday</small>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>

      </div><!-- /row -->
    </div><!-- /page-content -->
  </div><!-- /main-area -->
</div><!-- /dash-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="{{asset('admin/js/dashboard.js')}}"></script>
</body>
</html>

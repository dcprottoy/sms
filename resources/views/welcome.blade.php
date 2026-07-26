@extends('layouts.main')
@section('content')
<!-- PAGE CONTENT -->
    <div class="page-content">

      <!-- Page header -->
      <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
          <h4><i class="bi bi-grid-fill me-2 text-primary"></i>Application Setup</h4>
          <p>Welcome, Prof. Dr. Rafiq — manage your application settings.</p>
        </div>
        <div class="d-flex gap-2">
          <span class="badge bg-success px-3 py-2"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>System Active</span>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="quick-stats mb-4">
        <div class="quick-stat">
          <div class="qs-icon" style="background:#dbeafe;color:#0d6efd">
            <i class="bi bi-people-fill"></i>
          </div>
          <div class="qs-info">
            <h5 data-target="1240">0</h5>
            <small>Total Students</small>
          </div>
        </div>
        <div class="quick-stat">
          <div class="qs-icon" style="background:#dcfce7;color:#198754">
            <i class="bi bi-person-badge-fill"></i>
          </div>
          <div class="qs-info">
            <h5 data-target="48">0</h5>
            <small>Active Teachers</small>
          </div>
        </div>
        <div class="quick-stat">
          <div class="qs-icon" style="background:#fef9c3;color:#ffc107">
            <i class="bi bi-journal-bookmark-fill"></i>
          </div>
          <div class="qs-info">
            <h5 data-target="32">0</h5>
            <small>Active Classes</small>
          </div>
        </div>
        <div class="quick-stat">
          <div class="qs-icon" style="background:#fee2e2;color:#dc3545">
            <i class="bi bi-cash-coin"></i>
          </div>
          <div class="qs-info">
            <h5 data-target="96">0</h5>
            <small>% Fee Collection</small>
          </div>
        </div>
      </div>

      <!-- ===== MODULE SELECTION GRID ===== -->
      <div class="module-section">
        <div class="module-section-title">
          <i class="bi bi-app"></i> All Modules
        </div>
        <div class="module-grid">

          <!-- Dashboard -->
          <a href="#" class="module-card mc-primary">
            <div class="mc-icon-wrap"><i class="bi bi-grid-fill"></i></div>
            <h6>Dashboard</h6>
            <p class="mc-desc">View overall system overview, statistics and recent activity.</p>
            <div class="mc-meta">
              <span class="mc-count">1240</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Students -->
          <a href="students.html" class="module-card mc-success">
            <div class="mc-icon-wrap"><i class="bi bi-people-fill"></i></div>
            <h6>Student Management</h6>
            <p class="mc-desc">Manage student enrollment, lists, profiles and activity.</p>
            <div class="mc-meta">
              <span class="mc-count">124</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Classes -->
          <a href="classes.html" class="module-card mc-info">
            <div class="mc-icon-wrap"><i class="bi bi-journal-bookmark-fill"></i></div>
            <h6>Class Management</h6>
            <p class="mc-desc">Class creation, curriculum management and class-based reports.</p>
            <div class="mc-meta">
              <span class="mc-count">32</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Notice Board -->
          <a href="notices.html" class="module-card mc-warning">
            <div class="mc-icon-wrap"><i class="bi bi-bell-fill"></i></div>
            <h6>Notice Board</h6>
            <p class="mc-desc">Manage all notices, announcements and updates.</p>
            <div class="mc-meta">
              <span class="mc-count">6</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Teachers -->
          <a href="teachers.html" class="module-card mc-teal">
            <div class="mc-icon-wrap"><i class="bi bi-person-badge-fill"></i></div>
            <h6>Teachers</h6>
            <p class="mc-desc">Teacher information, class assignments and management.</p>
            <div class="mc-meta">
              <span class="mc-count">48</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Exams -->
          <a href="exams.html" class="module-card mc-danger">
            <div class="mc-icon-wrap"><i class="bi bi-calendar3"></i></div>
            <h6>Exam Schedule</h6>
            <p class="mc-desc">Create, manage and archive exam schedules.</p>
            <div class="mc-meta">
              <span class="mc-count">N/A</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Results -->
          <a href="results.html" class="module-card mc-purple">
            <div class="mc-icon-wrap"><i class="bi bi-file-earmark-text-fill"></i></div>
            <h6>Results Management</h6>
            <p class="mc-desc">Publish results, create marksheets and transcripts.</p>
            <div class="mc-meta">
              <span class="mc-count">N/A</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

          <!-- Fees -->
          <a href="fees.html" class="module-card mc-orange">
            <div class="mc-icon-wrap"><i class="bi bi-cash-coin"></i></div>
            <h6>Fee Management</h6>
            <p class="mc-desc">Fee list, collection, pending fees and financial reports.</p>
            <div class="mc-meta">
              <span class="mc-count">96%</span>
              <span class="mc-arrow"><i class="bi bi-arrow-right"></i></span>
            </div>
          </a>

        </div>
      </div>

      <!-- ===== RECENT ACTIVITY ===== -->
      <div class="module-section">
        <div class="module-section-title">
          <i class="bi bi-activity"></i> Recent Activity
        </div>
        <div class="dash-card">
          <div class="dash-card-body p-0">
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
            </ul>
          </div>
        </div>
      </div>

    </div><!-- /page-content -->
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #4361ee;
      --secondary-color: #3f37c9;
      --accent-color: #4895ef;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --success-color: #4cc9f0;
      --warning-color: #f8961e;
      --danger-color: #f72585;
      --info-color: #560bad;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      color: var(--dark-color);
    }
    
    /* Sidebar Styles */
    .sidebar {
      height: 100vh;
      width: 280px;
      position: fixed;
      top: 0;
      left: -280px;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
      z-index: 1050;
      overflow-y: auto;
      box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
    }
    
    .sidebar.open {
      left: 0;
      box-shadow: 10px 0 30px rgba(0, 0, 0, 0.15);
    }
    
    .sidebar-header {
      padding: 25px;
      background-color: rgba(0, 0, 0, 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-header h5 {
      font-weight: 600;
      margin: 0;
      font-size: 1.2rem;
    }
    
    .sidebar-menu {
      padding: 0;
      list-style: none;
    }
    
    .sidebar-menu li {
      padding: 12px 25px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      transition: all 0.3s ease;
    }
    
    .sidebar-menu li a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      display: block;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .sidebar-menu li:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-menu li:hover a {
      color: white;
      transform: translateX(5px);
    }
    
    .sidebar-menu li.active {
      background-color: rgba(255, 255, 255, 0.2);
      border-left: 4px solid white;
    }
    
    .sidebar-menu li.active a {
      color: white;
    }
    
    .sidebar-menu li i {
      margin-right: 12px;
      width: 20px;
      text-align: center;
      font-size: 1.1rem;
    }
    
    .sidebar-toggle {
      background: none;
      border: none;
      color: white;
      font-size: 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .sidebar-toggle:hover {
      transform: scale(1.1);
    }
    
    .main-content {
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
      margin-left: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    
    .main-content.sidebar-open {
      margin-left: 280px;
    }
    
    /* Navbar Styles */
    .navbar {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      box-shadow: 0 4px 20px rgba(67, 97, 238, 0.3);
      padding: 15px 0;
      z-index: 1030;
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      letter-spacing: 0.5px;
      color: white !important;
    }
    
    /* Profile Card */
    .profile-card {
      border-radius: 15px;
      border: none;
      box-shadow: 0 10px 30px rgba(67, 97, 238, 0.1);
      overflow: hidden;
      transition: all 0.3s ease;
      background: white;
      position: relative;
    }
    
    .profile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(67, 97, 238, 0.2);
    }
    
    .profile-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 120px;
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      z-index: 1;
    }
    
    .profile-card-body {
      position: relative;
      z-index: 2;
      padding-top: 70px;
    }
    
    .profile-img-container {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 4px solid white;
      overflow: hidden;
      margin: -70px auto 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      background-color: white;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .profile-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .profile-name {
      font-weight: 700;
      font-size: 1.4rem;
      color: var(--dark-color);
      margin-bottom: 5px;
    }
    
    .profile-detail {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 5px;
    }
    
    .profile-rollno {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800;
      font-size: 1.8rem;
      margin: 15px 0;
    }
    
    .status-badge {
      position: absolute;
      top: 20px;
      right: 20px;
      z-index: 3;
      font-weight: 600;
      letter-spacing: 0.5px;
      padding: 5px 15px;
      border-radius: 50px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    /* Info Cards */
    .info-card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      background: white;
      padding: 20px;
      height: 100%;
    }
    
    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .info-card-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: white;
    }
    
    .info-card-program .info-card-icon {
      background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
    }
    
    .info-card-shift .info-card-icon {
      background: linear-gradient(45deg, var(--warning-color), #f9c74f);
    }
    
    .info-card-title {
      font-weight: 600;
      font-size: 1rem;
      color: #6c757d;
      margin-bottom: 5px;
    }
    
    .info-card-value {
      font-weight: 700;
      font-size: 1.2rem;
      color: var(--dark-color);
    }
    
    /* Course Cards */
    .course-card {
      border-radius: 15px;
      border: none;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
      background: white;
      height: 100%;
      overflow: hidden;
    }
    
    .course-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .course-card-header {
      padding: 20px;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      position: relative;
      overflow: hidden;
    }
    
    .course-card-header::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
      background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
    }
    
    .course-card-title {
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 5px;
      color: var(--dark-color);
    }
    
    .course-card-code {
      font-size: 0.85rem;
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 5px;
    }
    
    .course-card-instructor {
      font-size: 0.9rem;
      color: #6c757d;
      margin-bottom: 0;
    }
    
    .course-card-body {
      padding: 20px;
    }
    
    .course-status-badge {
      font-weight: 600;
      font-size: 0.75rem;
      padding: 5px 12px;
      border-radius: 50px;
      letter-spacing: 0.5px;
    }
    
    .course-card-footer {
      padding: 15px 20px;
      background-color: rgba(248, 249, 250, 0.7);
      border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .course-btn {
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.8rem;
      padding: 8px 12px;
      transition: all 0.3s ease;
      border: none;
      box-shadow: none;
    }
    
    .course-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }
    
    .course-btn i {
      margin-right: 5px;
    }
    
    /* Loading Animation */
    .loading-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 300px;
    }
    
    .spinner {
      width: 50px;
      height: 50px;
      border: 4px solid rgba(67, 97, 238, 0.1);
      border-top: 4px solid var(--primary-color);
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-bottom: 20px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 50px 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }
    
    .empty-state-icon {
      font-size: 4rem;
      color: rgba(67, 97, 238, 0.2);
      margin-bottom: 20px;
    }
    
    /* Footer */
    .footer {
      background: white;
      padding: 20px 0;
      margin-top: auto;
      box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.02);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
      .sidebar {
        width: 250px;
        left: -250px;
      }
      
      .main-content.sidebar-open {
        margin-left: 250px;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar {
        width: 240px;
        left: -240px;
      }
      
      .main-content.sidebar-open {
        margin-left: 0;
      }
      
      .profile-card-body {
        padding-top: 60px;
      }
      
      .profile-img-container {
        width: 80px;
        height: 80px;
        margin: -60px auto 15px;
      }
    }
    
    /* Animation Classes */
    .animate-pop-in {
      animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }
    
    @keyframes popIn {
      0% {
        opacity: 0;
        transform: scale(0.8);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }
    
    .delay-1 {
      animation-delay: 0.1s;
    }
    
    .delay-2 {
      animation-delay: 0.2s;
    }
    
    .delay-3 {
      animation-delay: 0.3s;
    }
    
    .delay-4 {
      animation-delay: 0.4s;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <h5><i class="fas fa-graduation-cap me-2"></i> Student Portal</h5>
      <button id="closeSidebar" class="sidebar-toggle">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <ul class="sidebar-menu">
      <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="#"><i class="fas fa-star"></i> Grades</a></li>
      <li><a href="#"><i class="fas fa-calendar-check"></i> Attendance</a></li>
      <li><a href="#"><i class="fas fa-chart-line"></i> Results</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <button class="sidebar-toggle me-3" id="sidebarToggle">
          <i class="fas fa-bars"></i>
        </button>
        <a class="navbar-brand" href="#">Student Portal System</a>
        <div class="ms-auto d-flex align-items-center">
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
              <span id="navbar-student-name">Student Name</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
              <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i> Sign out</a></li>
            </ul>
          </div>
        </div>
      </div>
    </nav>

    <!-- Content Area -->
    <div class="container py-4 flex-grow-1">
      <!-- Student Profile Card -->
      <div class="row mb-4 animate__animated animate__fadeIn">
        <div class="col-12">
          <div class="profile-card">
            <span class="status-badge bg-success">Active</span>
            <div class="profile-card-body text-center">
              <div class="profile-img-container">
                <img src="https://via.placeholder.com/100" class="profile-img" />
              </div>
              <h3 class="profile-name" id="info-student-name">Student Name</h3>
              <p class="profile-detail"><i class="fas fa-user me-1"></i> Father: <span id="info-father-name">Father's Name</span></p>
              <div class="profile-rollno" id="info-rollno">BSITF22M25</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Program & Shift Info Cards -->
      <div class="row mb-4 animate__animated animate__fadeIn animate__delay-1s">
        <div class="col-md-6 mb-3">
          <div class="info-card info-card-program">
            <div class="info-card-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <h6 class="info-card-title">PROGRAM</h6>
            <h4 class="info-card-value" id="info-program">BS Information Technology</h4>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="info-card info-card-shift">
            <div class="info-card-icon">
              <i class="fas fa-clock"></i>
            </div>
            <h6 class="info-card-title">SHIFT</h6>
            <h4 class="info-card-value" id="info-shift">Morning</h4>
          </div>
        </div>
      </div>

      <!-- Courses Section -->
      <div class="row mb-3 animate__animated animate__fadeIn animate__delay-2s">
        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="fas fa-book-open me-2 text-primary"></i> My Courses</h3>
            <span class="badge bg-primary rounded-pill" id="course-count">0 courses</span>
          </div>
          <hr class="mt-2" />
        </div>
      </div>

      <!-- Loading State -->
      <div id="loading-courses" class="row">
        <div class="col-12">
          <div class="loading-container">
            <div class="spinner"></div>
            <p class="text-muted">Loading your courses...</p>
          </div>
        </div>
      </div>

      <!-- Courses Grid -->
      <div id="courses-container" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" style="display: none;">
        <!-- Courses will be inserted here by JavaScript -->
      </div>

      <!-- Empty State -->
      <div id="no-courses" class="row" style="display: none;">
        <div class="col-12">
          <div class="empty-state animate-pop-in">
            <div class="empty-state-icon">
              <i class="fas fa-book-open"></i>
            </div>
            <h4 class="mb-3">No courses found</h4>
            <p class="text-muted mb-4">You are not enrolled in any courses yet.</p>
            <a href="#" class="btn btn-primary px-4">
              <i class="fas fa-search me-2"></i> Browse Courses
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="container text-center">
        <p class="text-muted mb-0">&copy; 2025 Student Portal. All rights reserved.</p>
      </div>
    </footer>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
      // Sidebar toggle functionality
      $('#sidebarToggle').click(function () {
        $('#sidebar').addClass('open');
        $('#mainContent').addClass('sidebar-open');
        $('body').addClass('sidebar-open');
      });

      $('#closeSidebar').click(function () {
        $('#sidebar').removeClass('open');
        $('#mainContent').removeClass('sidebar-open');
        $('body').removeClass('sidebar-open');
      });

      // Close sidebar when clicking outside on mobile
      $(document).on('click', function (e) {
        if ($(window).width() <= 768) {
          if (!$(e.target).closest('#sidebar').length && !$(e.target).is('#sidebarToggle')) {
            $('#sidebar').removeClass('open');
            $('#mainContent').removeClass('sidebar-open');
          }
        }
      });
   
      // Fetch student courses data
      fetchStudentCourses();

      function fetchStudentCourses() {
        $.ajax({
          url: 'https://bgnuerp.online/api/get_my_courses',
          method: 'GET',
          dataType: 'json',
          success: function (response) {
            $('#loading-courses').hide();

            if (response && response.length > 0) {
              // Update student info from API response if needed
              if (response[0].student_name) {
                updateStudentInfo(response[0]);
              }
              displayCourses(response);
              $('#courses-container').fadeIn(500);
              $('#course-count').text(response.length + ' courses');
            } else {
              $('#no-courses').fadeIn(500);
            }
          },
          error: function () {
            $('#loading-courses').hide();
            $('#no-courses').fadeIn(500).find('h4').text('Error loading courses');
          }
        });
      }

      function updateStudentInfo(student) {
        $('#info-student-name').text(student.student_name);
        $('#navbar-student-name').text(student.student_name);
        $('#info-father-name').text(student.father_name);
        $('#info-rollno').text(student.rollno);
        $('#info-program').text(student.program_name);
        $('#info-shift').text(student.shift_name);
      }

      function displayCourses(courses) {
        const container = $('#courses-container');
        container.empty();

        courses.forEach((course, index) => {
          const card = `
            <div class="col animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
              <div class="course-card">
                <div class="course-card-header">
                  <h5 class="course-card-title">${course.course_name}</h5>
                  <p class="course-card-code">${course.course_code}</p>
                  <p class="course-card-instructor"><i class="fas fa-chalkboard-teacher me-1"></i> ${course.faculty_name}</p>
                </div>
                <div class="course-card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="course-status-badge ${course.feedback_status === '1' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'}">
                      <i class="fas ${course.feedback_status === '1' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-1"></i>
                      ${course.feedback_status === '1' ? 'Feedback Open' : 'Feedback Closed'}
                    </span>
                    <span class="course-status-badge ${course.feedback_submit === '1' ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary'}">
                      <i class="fas ${course.feedback_submit === '1' ? 'fa-check' : 'fa-clock'} me-1"></i>
                      ${course.feedback_submit === '1' ? 'Submitted' : 'Pending'}
                    </span>
                  </div>
                </div>
                <div class="course-card-footer">
                  <div class="d-flex flex-wrap gap-2">
                    <button class="course-btn btn btn-primary btn-sm flex-grow-1">
                      <i class="fas fa-book me-1"></i> Lectures
                    </button>
                    <button class="course-btn btn btn-info btn-sm flex-grow-1">
                      <i class="fas fa-marker me-1"></i> Marks
                    </button>
                    ${course.feedback_status === '1' && course.feedback_submit === '0' ? 
                      `<button class="course-btn btn btn-success btn-sm flex-grow-1">
                        <i class="fas fa-check-circle me-1"></i> Feedback
                      </button>` : ''
                    }
                  </div>
                </div>
              </div>
            </div>
          `;
          container.append(card);
        });
      }
    });
  </script>
</body>
</html>
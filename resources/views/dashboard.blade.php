<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nami Soft Task </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .loading-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 9999;
      justify-content: center;
      align-items: center;
    }
    .loading-overlay.active {
      display: flex;
    }
  </style>
</head>
<body>
  <div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-border text-light" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>

  <div class="container py-4">
    <h1 class="mb-4">Nami Soft Task </h1>

    <div class="row g-3 align-items-center mb-4">
      <div class="col-sm-6 col-md-4">
        <label for="tableSelect" class="form-label">Choose Project to display</label>
        <select id="tableSelect" class="form-select" aria-label="Select table">
          <option value="" selected>Choose</option>
          <option value="all">All Projects</option>
        </select>
      </div>

      <div class="col-auto">
        <label class="form-label d-block mb-1">&nbsp;</label>
        <button id="applyBtn" class="btn btn-primary">Apply</button>
      </div>

      <div class="col-12 col-md-4 align-self-end">
        <small class="text-muted">Tip: choose a table and click <strong>Apply</strong> to show it.</small>
      </div>
    </div>

    <!-- Tables -->
    <div id="tablesContainer" class="row gy-4">
      <!-- Table 1 - Employees -->
      <div id="t1" class="col-12" style="display: none;">
        <div class="card shadow-sm">
          <div class="card-header">
            <strong>Table 1 — Employees</strong>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Salary</th>
                    <th>Hour Cost</th>
                  </tr>
                </thead>
                <tbody id="employeesTableBody">
                  <tr>
                    <td colspan="4" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Table 2 - Projects -->
      <div id="t2" class="col-12" style="display: none;">
        <div class="card shadow-sm">
          <div class="card-header">
            <strong>Table 2 — Projects</strong>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Project ID</th>
                    <th>Project Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Days</th>
                    <th>Total Employees</th>
                    <th>Total Project Cost</th>
                  </tr>
                </thead>
                <tbody id="projectsTableBody">
                  <tr>
                    <td colspan="7" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Table 3 - Time Logs -->
      <div id="t3" class="col-12" style="display: none;">
        <div class="card shadow-sm">
          <div class="card-header">
            <strong>Table 3 — Time Logs</strong>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Project</th>
                    <th>Hours</th>
                    <th>Module</th>
                  </tr>
                </thead>
                <tbody id="workTimesTableBody">
                  <tr>
                    <td colspan="5" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Table 4 - Modules -->
      <div id="t4" class="col-12" style="display: none;">
        <div class="card shadow-sm">
          <div class="card-header">
            <strong>Table 4 — Modules</strong>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Employee</th>
                    <th>Module Name</th>
                    <th>Project</th>
                    <th>Hours</th>
                  </tr>
                </thead>
                <tbody id="modulesTableBody">
                  <tr>
                    <td colspan="4" class="text-center">No data available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="mt-4">
      <small class="text-muted">Example layout — Bootstrap 5</small>
    </footer>

    
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <script>
    $(document).ready(function () {
      loadProjects();

      $('#applyBtn').click(function () {
        let value = $('#tableSelect').val();
        
        if (!value) {
          alert('Please select a project');
          return;
        }

        loadDashboardData(value);
      });
    });

    function loadProjects() {
      $.ajax({
        url: '/api/dashboard/data?project=all',
        method: 'GET',
        success: function(response) {
          if (response.projects && response.projects.length > 0) {
            response.projects.forEach(function(project) {
              $('#tableSelect').append(
                `<option value="${project.id}">${project.name}</option>`
              );
            });
          }
        },
        error: function(xhr, status, error) {
          console.error('Error loading projects:', error);
        }
      });
    }

    function loadDashboardData(projectValue) {
      $('#loadingOverlay').addClass('active');

      $.ajax({
        url: '/api/dashboard/data',
        method: 'GET',
        data: { project: projectValue },
        success: function(response) {
          $('#tablesContainer > div').hide();

          if (response.employees && response.employees.length > 0) {
            let employeesHtml = '';
            response.employees.forEach(function(emp) {
              employeesHtml += `
                <tr>
                  <td>${emp.id}</td>
                  <td>${emp.name}</td>
                  <td>${emp.salary}</td>
                  <td>${emp.hour_cost}</td>
                </tr>
              `;
            });
            $('#employeesTableBody').html(employeesHtml);
            $('#t1').show();
          } else {
            $('#employeesTableBody').html('<tr><td colspan="4" class="text-center">No data available</td></tr>');
          }

          if (response.projects && response.projects.length > 0) {
            let projectsHtml = '';
            response.projects.forEach(function(proj) {
              projectsHtml += `
                <tr>
                  <td>${proj.id}</td>
                  <td>${proj.name}</td>
                  <td>${proj.start_date}</td>
                  <td>${proj.end_date}</td>
                  <td>${proj.total_days}</td>
                  <td>${proj.total_employees}</td>
                  <td>${proj.total_cost}</td>
                </tr>
              `;
            });
            $('#projectsTableBody').html(projectsHtml);
            $('#t2').show();
          } else {
            $('#projectsTableBody').html('<tr><td colspan="7" class="text-center">No data available</td></tr>');
          }

          if (response.workTimes && response.workTimes.length > 0) {
            let workTimesHtml = '';
            response.workTimes.forEach(function(wt) {
              workTimesHtml += `
                <tr>
                  <td>${wt.date}</td>
                  <td>${wt.employee}</td>
                  <td>${wt.project}</td>
                  <td>${wt.hours}</td>
                  <td>${wt.modul}</td>
                </tr>
              `;
            });
            $('#workTimesTableBody').html(workTimesHtml);
            $('#t3').show();
          } else {
            $('#workTimesTableBody').html('<tr><td colspan="5" class="text-center">No data available</td></tr>');
          }

          if (response.modules && response.modules.length > 0) {
            let modulesHtml = '';
            response.modules.forEach(function(mod) {
              modulesHtml += `
                <tr>
                  <td>${mod.employee}</td>
                  <td>${mod.modul_name}</td>
                  <td>${mod.project}</td>
                  <td>${mod.hours}</td>
                </tr>
              `;
            });
            $('#modulesTableBody').html(modulesHtml);
            $('#t4').show();
          } else {
            $('#modulesTableBody').html('<tr><td colspan="4" class="text-center">No data available</td></tr>');
          }

          $('#loadingOverlay').removeClass('active');
        },
        error: function(xhr, status, error) {
          console.error('Error loading dashboard data:', error);
          alert('Error loading data. Please try again.');
          $('#loadingOverlay').removeClass('active');
        }
      });
    }
  </script>

<script>
console.log('Dashboard loaded');
console.log('Token:', localStorage.getItem('admin_token'));

if (!localStorage.getItem('admin_token')) {
    console.log('NO TOKEN → redirect to login');
    window.location.href = '/login';
}
</script>

</body>
</html>

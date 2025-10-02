<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Summary Cards -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill me-2"></i>Total Students</h5>
                    <p class="card-text fs-4"><?php echo $stats['student_count'] ?? 0; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-video3 me-2"></i>Total Teachers</h5>
                    <p class="card-text fs-4"><?php echo $stats['teacher_count'] ?? 0; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-check-circle-fill me-2"></i>Attendance Today</h5>
                    <p class="card-text fs-4"><?php echo $stats['attendance_percentage'] ?? 0; ?>%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-exclamation-triangle-fill me-2"></i>Absentees Today</h5>
                    <p class="card-text fs-4"><?php echo $stats['absentee_count'] ?? 0; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Recent Attendance Activity
                </div>
                <div class="card-body">
                    <p>Attendance tracking will be shown here.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Quick Links
                </div>
                <div class="list-group list-group-flush">
                    <a href="/admin/students/add" class="list-group-item list-group-item-action">Add New Student</a>
                    <a href="/admin/attendance/take" class="list-group-item list-group-item-action">Take Attendance</a>
                    <a href="/admin/reports/view" class="list-group-item list-group-item-action">View Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
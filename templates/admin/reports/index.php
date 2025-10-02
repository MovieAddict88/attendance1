<?php require_once __DIR__ . '/../../partials/header.php'; ?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><?php echo $title; ?></h5>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form action="/admin/reports" method="GET" class="mb-4 p-3 border rounded">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="class_id" class="form-label">Filter by Class</label>
                        <select class="form-select" id="class_id" name="class_id">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo $class['id']; ?>" <?php echo (isset($filters['class_id']) && $filters['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($class['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>

            <!-- Report Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reportData)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No attendance records found for the selected filters.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reportData as $record): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['attendance_date']); ?></td>
                                    <td><?php echo htmlspecialchars($record['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($record['first_name'] . ' ' . $record['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['class_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php
                                            switch ($record['status']) {
                                                case 'present': echo 'success'; break;
                                                case 'absent': echo 'danger'; break;
                                                case 'late': echo 'warning'; break;
                                                case 'excused': echo 'info'; break;
                                                default: echo 'secondary';
                                            }
                                        ?>"><?php echo ucfirst(htmlspecialchars($record['status'])); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
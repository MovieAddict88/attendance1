<?php require_once __DIR__ . '/../../partials/header.php'; ?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><?php echo $title; ?></h5>
        </div>
        <div class="card-body">
            <h6 class="card-title">Please select a class to take attendance for:</h6>
            <?php if (empty($classes)): ?>
                <div class="alert alert-warning">
                    No classes have been created yet. Please <a href="/admin/classes/create">add a class</a> first.
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($classes as $class): ?>
                        <a href="/admin/attendance/take?class_id=<?php echo $class['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($class['name']); ?></h6>
                                <small class="text-muted">Teacher: <?php echo htmlspecialchars($class['teacher_email'] ?? 'N/A'); ?></small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
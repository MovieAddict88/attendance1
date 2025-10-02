<?php require_once __DIR__ . '/../../partials/header.php'; ?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><?php echo $title; ?></h5>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Failed to update class. Please try again.</div>
            <?php endif; ?>

            <form action="/admin/classes/update" method="POST">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($class['id']); ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Class Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($class['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="teacher_id" class="form-label">Assign Teacher</label>
                    <select class="form-select" id="teacher_id" name="teacher_id">
                        <option value="">-- Select a Teacher --</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo $teacher['id']; ?>" <?php echo ($class['teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($teacher['email']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <a href="/admin/classes" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Class</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
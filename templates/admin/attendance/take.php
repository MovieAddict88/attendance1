<?php require_once __DIR__ . '/../../partials/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- QR Code Scanner -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-qr-code-scan me-2"></i>QR Code Scanner</h5>
                </div>
                <div class="card-body text-center">
                    <div id="qr-reader" style="width: 100%;"></div>
                    <div id="qr-reader-results" class="mt-3"></div>
                </div>
            </div>
        </div>

        <!-- Manual Attendance Roster -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><?php echo $title; ?></h5>
                </div>
                <div class="card-body">
                    <form id="attendance-form" action="/admin/attendance/save" method="POST">
                        <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                        <input type="hidden" name="attendance_date" value="<?php echo date('Y-m-d'); ?>">

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student Name</th>
                                        <th class="text-center">Present</th>
                                        <th class="text-center">Absent</th>
                                        <th class="text-center">Late</th>
                                    </tr>
                                </thead>
                                <tbody id="student-list">
                                    <?php foreach ($students as $student): ?>
                                        <tr id="student-row-<?php echo htmlspecialchars($student['student_id']); ?>">
                                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="radio" name="status[<?php echo $student['id']; ?>]" value="present" checked>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="radio" name="status[<?php echo $student['id']; ?>]" value="absent">
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="radio" name="status[<?php echo $student['id']; ?>]" value="late">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Manual Attendance</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../partials/footer.php'; ?>

<!-- QR Code Scanner Script -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Handle the scanned code.
        console.log(`Code matched = ${decodedText}`, decodedResult);

        // Highlight the student row
        const studentRow = document.getElementById(`student-row-${decodedText}`);
        if (studentRow) {
            // Mark the 'present' radio button for the scanned student
            const presentRadio = studentRow.querySelector('input[value="present"]');
            if(presentRadio) {
                presentRadio.checked = true;
            }

            // Add a visual indicator
            studentRow.classList.add('table-success');
            setTimeout(() => {
                studentRow.classList.remove('table-success');
            }, 2000); // Remove highlight after 2 seconds
        }

        // NOTE: The code below is a placeholder for future real-time attendance saving.
        // Currently, scanning a QR code only updates the UI. The teacher must still
        // click the "Save Manual Attendance" button to submit all records.
        // To implement auto-saving, this fetch call would be enabled and would
        // point to a dedicated API endpoint (e.g., /api/attendance/mark).
        /*
        fetch('/api/attendance/mark', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: decodedText, class_id: <?php echo $class['id']; ?>, status: 'present' })
        }).then(response => response.json()).then(data => console.log(data));
        */

        const resultsDiv = document.getElementById('qr-reader-results');
        resultsDiv.innerText = `Scanned: ${decodedText}`;
        resultsDiv.className = 'alert alert-success';
    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // console.warn(`Code scan error = ${error}`);
    }

    document.addEventListener('DOMContentLoaded', (event) => {
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    });
</script>
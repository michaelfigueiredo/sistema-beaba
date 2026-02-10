<tr>
    <td><?= $report->classroom; ?></td>
    <td><?= $report->total_students; ?></td>
    <td>
        <div class="progress progress-sm">
            <div class="progress-bar bg-info" style="width: <?= $report->progress_avg; ?>%"></div>
        </div>
        <small>
            <span class="material-icons md-18 text-info">trending_up</span>
            <?= $report->progress_avg; ?>%
        </small>
    </td>
    <td>
        <span class="badge badge-success">
            <span class="material-icons md-18">check_circle</span>
            <?= $report->exams_passed; ?>
        </span>
    </td>
</tr>

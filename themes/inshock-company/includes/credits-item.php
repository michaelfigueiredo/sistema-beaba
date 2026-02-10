<tr>
    <td><?= date("d/m/Y H:i", strtotime($row->created_at)); ?></td>
    <td><?= $row->student_name; ?></td>
    <td>
        <span class="badge badge-success">
            <span class="material-icons md-18">add</span>
            <?= $row->amount; ?>
        </span>
    </td>
    <td><?= $row->manager_name; ?></td>
</tr>

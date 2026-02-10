<tr>
    <td><?= $mission->title; ?></td>
    <td>
        <span class="badge badge-success">
            <span class="material-icons md-18">paid</span>
            <?= $mission->reward_ds; ?>
        </span>
    </td>
    <td>
        <?php if ($mission->weekly): ?>
            <span class="badge badge-info">
                <span class="material-icons md-18">repeat</span> Sim
            </span>
        <?php else: ?>
            <span class="badge badge-secondary">Não</span>
        <?php endif; ?>
    </td>
    <td>
        <?php if ($mission->status === "active"): ?>
            <span class="badge badge-success">
                <span class="material-icons md-18">check_circle</span> Ativa
            </span>
        <?php else: ?>
            <span class="badge badge-secondary">
                <span class="material-icons md-18">pause_circle</span> Inativa
            </span>
        <?php endif; ?>
    </td>
    <td><?= date("d/m/Y H:i", strtotime($mission->created_at)); ?></td>
    <td>
        <a class="edit-mission" data-id="<?= $mission->id; ?>">
            <span class="material-icons">edit</span>
        </a>
        <a class="delete-mission" data-id="<?= $mission->id; ?>" data-title="<?= $mission->title; ?>">
            <span class="material-icons">delete</span>
        </a>
    </td>
</tr>

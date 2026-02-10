<tr>
    <td>
        <a href="<?= url("/storage/reports/{$export->file}"); ?>" target="_blank">
            <span class="material-icons md-18">picture_as_pdf</span> <?= $export->file; ?>
        </a>
    </td>
    <td><?= $export->type; ?></td>
    <td><?= date("d/m/Y H:i", strtotime($export->created_at)); ?></td>
</tr>

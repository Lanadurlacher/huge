<div class="container">
    <h1>Benutzerliste</h1>

    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <div>
            Liste aller Benutzer mit ihrer Gruppe (nur Ansicht).
        </div>
        <div>
            <table id="userTable" class="display">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Gruppe</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <tr>
                        <td><?= $user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>"/>
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= ($user->group_name !== null ? $user->group_name : 'unbekannt'); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // jQuery and DataTables are loaded in the footer (after this view),
    // so we wait for DOMContentLoaded before using $
    document.addEventListener('DOMContentLoaded', function () {
        $(document).ready(function () {
            $('#userTable').DataTable();
        });
    });
</script>

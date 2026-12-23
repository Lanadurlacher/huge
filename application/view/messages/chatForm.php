<div class="container">
    <h1>Chat Form</h1>
    <h1>You are chatting with: <?= $this->user->user_name; ?></h1>
    <div class="box">

        <?php $this->renderFeedbackMessages(); ?>


        <?php if ($this->user) { ?>
            <div>
                <table>
                    <thead>
                    <tr>
                        
                        <td>Avatar</td>
                        <td>Username</td>
                        
                    </tr>
                    </thead>
                    <tbody>
                        <tr class="<?= ($this->user->user_active == 0 ? 'inactive' : 'active'); ?>">
                            <td><?= $this->user->user_id; ?></td>
                            <td class="avatar">
                                <?php if (isset($this->user->user_avatar_link)) { ?>
                                    <img src="<?= $this->user->user_avatar_link; ?>" />
                                <?php } ?>
                            </td>
                            <td><?= $this->user->user_name; ?></td>
                            
                            
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php } ?>

    </div>
</div>

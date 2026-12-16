<div class="container">
    <h1>IndexController/index</h1>
    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <h3>What happens here ?</h3>
        <p>
            This is the homepage. As no real URL-route (like /register/index) is provided, the app uses the default
            controller and the default action, defined in application/config/config.php, by default it's
            IndexController and index()-method. So, the app will load application/controller/IndexController.php and
            run index() from that file. Easy. That index()-method (= the action) has just one line of code inside
            ($this->view->render('index/index');) that loads application/view/index/index.php, which is basically
            this text you are reading right now.
        </p>

        <h3>DataTables-Test</h3>
        <table id="testTabelle" class="display">
            <thead>
                <tr><th>Name</th><th>Stadt</th><th>Alter</th></tr>
            </thead>
            <tbody>
                <tr><td>Anna</td><td>Berlin</td><td>28</td></tr>
                <tr><td>Ben</td><td>Hamburg</td><td>35</td></tr>
                <tr><td>Clara</td><td>München</td><td>22</td></tr>
                <tr><td>David</td><td>Köln</td><td>41</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    // jQuery wird erst im Footer geladen. Dieser Code steht weiter oben auf der Seite,
    // deshalb warten wir auf DOMContentLoaded – erst dann ist $ verfügbar.
    document.addEventListener('DOMContentLoaded', function () {
        $(document).ready(function(){ $('#testTabelle').DataTable(); });
    });
</script>

<?php

if ($this->errorMsg) { ?>
  <div class="alert alert-danger" role="alert">
    <?= $this->errorMsg ?>
  </div>
<?php } ?>

<?php

if ($this->successMsg) { ?>
  <div class="alert alert-success" role="alert">
    <?= $this->successMsg ?>
  </div>
<?php } ?>
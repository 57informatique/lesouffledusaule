<?php
require __DIR__ . '/../app/core/image_optimizer.php';
io_run_image_optimization();
echo 'Optimisation images OK';
